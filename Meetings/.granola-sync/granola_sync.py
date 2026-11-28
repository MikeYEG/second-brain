#!/usr/bin/env python3
"""Write Granola meetings into the vault's Meetings/ folder.

Usage: python3 granola_sync.py <inbox_dir> [--finish]
       python3 granola_sync.py --missing        (list notes that have no transcript yet)

inbox_dir holds, per meeting:
  <id>.json              {id, title, meeting_at, updated_at, url, participants: [{name, email}]}
  <id>.summary.md        Granola AI summary, verbatim
  <id>.notes.md          private notes (optional)
  <id>.transcript.md     transcript, verbatim (optional)
  <id>.transcript.chars  Granola's total_chars for that transcript (optional). When present,
                         a transcript file much shorter than this is treated as incomplete
                         and is NOT written into the note.
Writing the .md parts with quoted heredocs avoids JSON escaping.

Each meeting becomes Meetings/YYYY-MM-DD HHMM Title.md. Only the block between
the granola:start / granola:end markers is rewritten on later runs, so anything
Mike adds below it (or the `project:` field) survives. State lives in state.json
next to this script: granola id -> file name, plus last_sync.

A note is rewritten only when Granola's updated_at is newer than the note's
granola_updated, or when the inbox holds a transcript that differs from the one
in the note. A transcript already in a note is never dropped: if the inbox has
none, the note's existing transcript is kept.
--finish stamps last_sync with the current UTC time after a successful run.
"""
import json, re, sys, datetime, os, html

HERE = os.path.dirname(os.path.abspath(__file__))
MEET_DIR = os.path.dirname(HERE)
STATE = os.path.join(HERE, "state.json")
START = "<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->"
END = "<!-- granola:end -->"
TR_HEAD = "## Transcript"
NO_TRANSCRIPT = "_No transcript backed up yet._"
PLACEHOLDERS = (
    NO_TRANSCRIPT,
    "_Not backed up: the Granola MCP connection is on the free plan, which doesn't expose transcripts._",
)


def parse(ts):
    return datetime.datetime.fromisoformat(ts.replace("Z", "+00:00"))


def load_state():
    if os.path.exists(STATE):
        with open(STATE, encoding="utf-8") as f:
            return json.load(f)
    return {"last_sync": None, "files": {}}


def save_state(s):
    with open(STATE, "w", encoding="utf-8") as f:
        json.dump(s, f, indent=1, sort_keys=True)


def clean_title(t):
    t = t or "Untitled"
    t = re.sub(r"[\U0001F000-\U0001FFFF☀-➿️]", "", t)  # emoji
    t = re.sub(r'[\\/:*?"<>|#^\[\]]', "-", t)
    t = re.sub(r"\s+", " ", t).strip(" .-")
    return t[:90] or "Meeting"


def yaml_str(s):
    return '"' + (s or "").replace("\\", "\\\\").replace('"', '\\"') + '"'


def demote(md):
    # Granola summaries use # headings; nest them under "## Summary".
    return re.sub(r"^(#{1,4}) ", lambda m: "#" * min(len(m.group(1)) + 2, 6) + " ", md.strip(), flags=re.M)


def existing_transcript(text):
    """Transcript currently stored in a note's Granola block ('' when none)."""
    if START not in text or END not in text:
        return ""
    blk = text[text.index(START):text.index(END)]
    i = blk.rfind("\n" + TR_HEAD + "\n")
    if i < 0:
        return ""
    tr = blk[i + len(TR_HEAD) + 2:].strip()
    return "" if tr in PLACEHOLDERS else tr


def block(m, dt):
    people = m.get("participants") or []
    att = ", ".join(f"{p.get('name') or p.get('email')}" + (f" ({p['email']})" if p.get("email") and p.get("name") and p.get("name") != p.get("email") else "") for p in people) or "_none listed_"
    notes = (m.get("private_notes") or "").strip() or "_None_"
    summ = demote(m.get("summary") or "") or "_No summary_"
    tr = (m.get("transcript") or "").strip() or NO_TRANSCRIPT
    return "\n".join([
        START,
        f"> [!info] Granola: {dt:%Y-%m-%d %H:%M} · [open in Granola]({m.get('url','')})",
        f"> **Attendees:** {att}",
        "",
        "## Summary",
        "", summ, "",
        "## My notes",
        "", notes, "",
        TR_HEAD,
        "", tr, "",
        END,
    ])


def missing():
    state = load_state()
    out = []
    for gid, fname in state["files"].items():
        path = os.path.join(MEET_DIR, fname)
        if not os.path.exists(path):
            continue
        with open(path, encoding="utf-8") as f:
            if not existing_transcript(f.read()):
                out.append({"id": gid, "file": fname})
    out.sort(key=lambda x: x["file"])
    print(json.dumps({"total_notes": len(state["files"]), "missing_count": len(out), "missing": out}, indent=1))


def main():
    if len(sys.argv) < 2:
        sys.exit(__doc__)
    if sys.argv[1] == "--missing":
        return missing()
    inbox = sys.argv[1]
    meetings, incomplete = [], []
    for fn in sorted(os.listdir(inbox)):
        if not fn.endswith(".json"):
            continue
        with open(os.path.join(inbox, fn), encoding="utf-8") as f:
            m = json.load(f)
        for key, ext in (("summary", "summary"), ("private_notes", "notes"), ("transcript", "transcript")):
            fp = os.path.join(inbox, f"{m['id']}.{ext}.md")
            if os.path.exists(fp):
                with open(fp, encoding="utf-8") as f:
                    raw = f.read()
                if key == "transcript":
                    cp = os.path.join(inbox, f"{m['id']}.transcript.chars")
                    if os.path.exists(cp):
                        try:
                            with open(cp, encoding="utf-8") as f:
                                want = int(f.read().strip())
                        except ValueError:
                            want = 0
                        if want and len(raw.encode("utf-8")) < 0.95 * want:
                            incomplete.append({"id": m["id"], "have": len(raw.encode("utf-8")), "expected": want})
                            continue
                m[key] = html.unescape(raw)
        m["title"] = html.unescape(m.get("title") or "")
        meetings.append(m)
    state = load_state()
    today = datetime.date.today().isoformat()
    created, updated, unchanged, tr_added = [], [], [], []
    for m in meetings:
        dt = datetime.datetime.fromisoformat(m["meeting_at"].replace("Z", "+00:00"))
        fname = state["files"].get(m["id"])
        path = os.path.join(MEET_DIR, fname) if fname else None
        if not path or not os.path.exists(path):
            base = f"{dt:%Y-%m-%d %H%M} {clean_title(m.get('title'))}"
            fname, n = base + ".md", 2
            while os.path.exists(os.path.join(MEET_DIR, fname)):
                fname = f"{base} ({n}).md"; n += 1
            path = os.path.join(MEET_DIR, fname)
            names = [p.get("name") or p.get("email") for p in (m.get("participants") or [])]
            fm = "\n".join([
                "---", "type: meeting", f"date: {dt:%Y-%m-%d}", f"time: \"{dt:%H:%M}\"",
                "attendees: [" + ", ".join(yaml_str(x) for x in names) + "]",
                "project: ", "source: granola", f"granola_id: {m['id']}",
                f"granola_url: {m.get('url','')}", f"granola_updated: {m.get('updated_at','')}",
                f"updated: {today}", "tags: [meeting]", "---", "",
            ])
            body = f"# {m.get('title') or 'Untitled'}\n\n{block(m, dt)}\n\n## Follow-up\n\n"
            with open(path, "w", encoding="utf-8", newline="\n") as f:
                f.write(fm + body)
            state["files"][m["id"]] = fname
            created.append(fname)
            if (m.get("transcript") or "").strip():
                tr_added.append(fname)
            continue
        with open(path, encoding="utf-8") as f:
            text = f.read()
        old_tr = existing_transcript(text)
        new_tr = (m.get("transcript") or "").strip()
        if not new_tr and old_tr:
            m["transcript"] = new_tr = old_tr  # never drop a transcript already backed up
        newer = True
        cur = re.search(r"^granola_updated: (.+)$", text, re.M)
        if cur and m.get("updated_at"):
            try:
                newer = parse(m["updated_at"]) > parse(cur.group(1).strip())
            except ValueError:
                newer = cur.group(1).strip() != m["updated_at"]
        if not newer and new_tr == old_tr:
            unchanged.append(fname); continue
        new = block(m, dt)
        if START in text and END in text:
            text = text[:text.index(START)] + new + text[text.index(END) + len(END):]
        else:
            text = text.rstrip() + "\n\n" + new + "\n"
        if newer:
            text = re.sub(r"^granola_updated: .*$", f"granola_updated: {m.get('updated_at','')}", text, count=1, flags=re.M)
        text = re.sub(r"^updated: .*$", f"updated: {today}", text, count=1, flags=re.M)
        with open(path, "w", encoding="utf-8", newline="\n") as f:
            f.write(text)
        updated.append(fname)
        if new_tr and not old_tr:
            tr_added.append(fname)
    if "--finish" in sys.argv:
        state["last_sync"] = datetime.datetime.now(datetime.timezone.utc).isoformat(timespec="seconds")
    save_state(state)
    print(json.dumps({"created": created, "updated": updated, "unchanged": len(unchanged),
                      "transcripts_added": tr_added, "incomplete_transcripts": incomplete,
                      "last_sync": state["last_sync"]}, indent=1))


if __name__ == "__main__":
    main()
