---
type: meeting
date: 2026-10-26
time: "10:30"
attendees: ["Mike Alexander", "Ivan Filippov"]
project: 
source: granola
granola_id: 0cc9eca7-6ca6-4edd-928a-e73399aabea4
granola_url: https://notes.granola.ai/d/0cc9eca7-6ca6-4edd-928a-e73399aabea4
granola_updated: 2026-10-26T10:58:34.888-06:00
updated: 2026-10-28
tags: [meeting]
---
# IF/MA Weeklky Huddle

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-10-26 10:30 · [open in Granola](https://notes.granola.ai/d/0cc9eca7-6ca6-4edd-928a-e73399aabea4)
> **Attendees:** Mike Alexander (mike@40two.ca), Ivan Filippov (Ivan@40two.ca)

## Summary

### Weekend Catch-up

- Ivan was in Athabasca on Saturday
- Piece of siding unclipped from his house during Friday’s wind
  - Needs to rent a 20-foot ladder from Home Depot (or borrow mom’s)
- Helped Kevin remove and dump an old dishwasher Friday; unexpectedly cold and windy

### Mux Analytics

- Ivan enabled analytics last week, expecting data by Monday
- No data showing, including in real-time view; likely broken
  - Tested fine on Friday when set up, but something has since broken
- Will investigate and fix

### Daily Face-Off V3 Demo

- Ivan to launch the project and verify it still works
  - Sanity trial expired: needs to switch to free tier or start a new trial
- Will do a quick internal review with Mike before showing to Mike Chi
- Target: ready within a day or two

### Brock’s Betting Model

- More complex than expected: requires 20,000 game simulations in Python
  - Ruby lacks the right math libraries; Python needed
- Two options for running Python models:
  1. Bump resources on the DigitalOcean DevOps server
  2. Bump resources on the API server (risk: starving Ruby processes)
- API server concern: running Ubuntu 14; migration to newer Ubuntu, Postgres, and Ruby needed at some point
- Progress slower than anticipated due to moving parts

### Other Updates

- TeamSites 3.0 name and look-and-feel change discussed for January; possible 4.0 in March if Glide migration proceeds
  - Concern: last redesign caused significant user complaints
  - Alternative: Better Collective migrates backend to Glide, team controls frontend
- Autographics news ticker: client went with the in-house solution instead; Ivan noted the back-and-forth from the senior leadership meeting
- Canucks Army article: appeared broken (404) but was simply rescheduled to tomorrow; malformed link caused a local dev crash
- Ivan has a meeting with Silos (insulation) later this week
- PR from developer in for review on TeamSites SEO work; Ivan to review today or tomorrow

### Next Steps

- **Fix Mux analytics** (Ivan)

  Real-time view shows no data; something broke after Friday's setup.
- **Launch Daily Face-Off V3 and resolve Sanity tier** (Ivan)

  Switch to free tier or new trial, verify it works, then book internal review before showing Mike Chi.
- **Review TeamSites SEO PR** (Ivan)

  Developer submitted this morning; target today or tomorrow.

## My notes

_None_

## Transcript

_Not backed up: the Granola MCP connection is on the free plan, which doesn't expose transcripts._

<!-- granola:end -->

## Follow-up

