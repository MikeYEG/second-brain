---
type: meeting
date: 2026-09-30
time: "15:00"
attendees: ["Mike Alexander", "Janna - Superfly"]
project: 
source: granola
granola_id: 3e77132b-c6b0-460d-b366-94ea1d702949
granola_url: https://notes.granola.ai/d/3e77132b-c6b0-460d-b366-94ea1d702949
granola_updated: 2026-10-01T12:58:44.618-06:00
updated: 2026-11-23
tags: [meeting]
---
# Mike & Janna - Weekly Monday Session

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-09-30 15:00 · [open in Granola](https://notes.granola.ai/d/3e77132b-c6b0-460d-b366-94ea1d702949)
> **Attendees:** Mike Alexander (mike@40two.ca), Janna - Superfly (janna@superfly.fishing)

## Summary

### Context and Priorities

- First weekly session; confirmed as weekly cadence, flexible duration
- Janna’s immediate need: AI-assisted productivity rescue, not long-term planning
- Long-term goal: transition to new software (on hold until operations stabilize)
- Trade show season in full swing: Canadian Tire (Toronto, last weekend), Winnipeg and Edmonton upcoming
- Bass Pro chasing outstanding POs

### Sell Sheet Automation with Claude

- Core problem: 197-product sell sheet in InDesign needs updating; 128 items discontinued, 8 missing from original
- Janna’s manual workaround: export InDesign to PDF, convert to Excel, cross-reference master list
- Approach taken:
  - Prompt 1: fed PDF + master Excel to Claude, asked it to extract species data and fill missing fields
  - Claude returned updated file in seconds, flagged the 8 unresolved items cleanly
  - VLOOKUP survived the round-trip; Janna’s reaction: “my world is rocked”
- Prompt 2: asked Claude to reformat the Excel to match the InDesign layout
  - Data Merge ruled out (wrong tool for table-based sell sheet structure)
  - Claude rebuilt the workbook with only the 197 active products
  - Output: Excel file, 4 pages with section headers, “continued” labels, and manageable margins
  - Janna preferred Excel over InDesign: easier to massage page breaks and column layout

### Prompting Principles Covered

- Use new chats for distinct tasks: context window confusion is real (Excel vs. InDesign = different “people”)
- Prompt style: direct commands (“can you do X”) outperform logic queries (“how do I do X”)
- Iterative mindset: first output is a draft, not a final; treat Claude like an intern
- Build a prompt library: save prompts that work and refine them over time
- Parallel vs. serial work: Claude is still being used serially; goal is to offload tasks and walk away (the dishwasher analogy)

### Claude Training Plan

- Janna committed to 30 minutes/day of Claude practice
- Suggested approach: ask Claude to design a personalized course based on her learning style
  - Ask questions one at a time, not a list of 15 at once
  - Build for the 90% case; handle exceptions as they come
- Claude’s own academy flagged as a starting resource
- Scheduled tasks demo’d as a productivity multiplier:
  - Mike uses scheduled tasks for AR reports from QuickBooks, morning email briefs, calendar prep, and deal-hunting for DeWalt batteries
  - Janna can set up similar automations once comfortable

### Candidate Search (Paused)

- Janna reached out to Jeff to set up a call after Mike’s last visit; no response, left it
- Both agreed: candidate is not the right fit
  - Questions were shallow, document had errors
- Decision: pause the search, keep their info on file

### Next Session

- Same time next week; Mike available for a longer session if needed
- Topic queued: Shopify image formatting
  - Janna uploaded a product photo that doesn’t match existing image dimensions/format on the site
  - Plan: use Claude + Photoshop to match formatting

### Next Steps

- **Send "pausing our search" email to the candidate** (Mike)

  Politely decline for now, keep their info on file for future consideration.
- **Fill in the 8 unresolved species items in the master Excel file** (Janna)

  Claude flagged these; source data may require a call or manual lookup.
- **Complete the Claude onboarding chat and answer its intake questions** (Janna)

  Chat is open and waiting; answers will shape the personalized 30-min/day training plan.
- **Investigate why "Mark as Unread" is missing from Janna's Claude sidebar** (Mike)

## My notes

_None_

## Transcript

[15:02:38] Microphone: Hello! Oh, you are muted in Teams, or is it me? Can't yet. Oh, I can't get the microphone to work. Okay.

[15:03:09] Microphone: Are you on your computer or the accounting computer? Hello.

[15:05:37] System audio (Janna - Superfly External unfamiliar): Not working, Mike.

[15:05:40] Microphone: I hear you. Yeah.

[15:05:41] System audio (Janna - Superfly External unfamiliar): Oh, you hear me?

[15:05:43] Microphone: Yeah.

[15:05:44] System audio (Janna - Superfly External unfamiliar): Oh, okay.

[15:05:46] System audio (Janna - Superfly External unfamiliar): I didn't think it was working. All right.

[15:05:49] System audio (Janna - Superfly External unfamiliar): Hi, Mike.

[15:05:50] Microphone: Hi, Janna. How are you?

[15:05:52] System audio (Janna - Superfly External unfamiliar): Good. Are those all your toys behind you?

[15:05:54] Microphone: They are. Yeah, I got— so I got the Star Trek Enterprise here.

[15:05:59] System audio (Janna - Superfly External unfamiliar): Holy.

[15:06:00] Microphone: I know it's a biggie and I got the one, the ones Owen and I worked on together. I got this little love you dad thing here.

[15:06:04] System audio (Janna - Superfly External unfamiliar): Whoa.

[15:06:07] Microphone: And then I got my motorbike. This is my motorbike, but in Lego form.

[15:06:13] System audio (Janna - Superfly External unfamiliar): Oh

[15:06:13] System audio (Janna - Superfly External unfamiliar): really? Is, is that a replica of the actual bike you got?

[15:06:16] Microphone: It is. Yeah.

[15:06:17] System audio (Janna - Superfly External unfamiliar): Fabulous.

[15:06:18] Microphone: It is, yeah.

[15:06:21] Microphone: That's my, uh, my Lego walkthrough here.

[15:06:24] Microphone: So I got dusted a bit. It's on my list. Okay.

[15:06:26] System audio (Janna - Superfly External unfamiliar): It's awesome.

[15:06:27] Microphone: Hi, hi, how are you?

[15:06:28] System audio (Janna - Superfly External unfamiliar): Awesome, awesome, awesome.

[15:06:30] System audio (Janna - Superfly External unfamiliar): Oh God, it's been crazy.

[15:06:35] System audio (Janna - Superfly External unfamiliar): But it's all okay.

[15:06:36] Microphone: Yeah.

[15:06:37] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:06:37] Microphone: Okay.

[15:06:37] System audio (Janna - Superfly External unfamiliar): Yeah, it's, uh, I had lots going on.

[15:06:42] System audio (Janna - Superfly External unfamiliar): Since you left, I can't even believe— I have no clue what's— I've just had my head down. We've been so busy with orders. I mean, it's— I can't complain.

[15:06:53] System audio (Janna - Superfly External unfamiliar): But yeah, it's trade show time. We did the Canadian Tire Show in Toronto was last weekend. And then starting this weekend is set up for a new distributor's Trade show in Winnipeg, and then following that there's actually the one in Edmonton. But I mean, it's just— and we've got a gazillion orders, and just as I was about to get prepped For our call, I got a text from Bass Pro asking where their POs are. So I'm just like, ah, anyway, but I have, I mean, this will be our first session and I, are you guys working today? Is it a stat there?

[15:07:05] Microphone: Oh wow.

[15:07:21] Microphone: Oh.

[15:07:27] Microphone: Yes.

[15:07:31] Microphone: It's a weird stat. Like all the schools closed, the kids are home.

[15:07:37] System audio: Uh-huh.

[15:07:37] Microphone: So it's been a little bit hairy, but pretty much everyone in Alberta is kind of a— today's a working day. Everyone's getting stuff done. The bird away.

[15:07:44] System audio: Uh-huh.

[15:07:46] System audio (Janna - Superfly External unfamiliar): Okay.

[15:07:49] Microphone: But all the governments is closed and whatnot. So.

[15:07:52] System audio (Janna - Superfly External unfamiliar): Okay.

[15:07:53] Microphone: Yeah.

[15:07:54] System audio (Janna - Superfly External unfamiliar): So, you know, one of the things I wanted to do was sort of establish what these weekly— is it weekly or biweekly? I can't even remember. Did we set it up?

[15:08:03] Microphone: Currently weekly. Yeah. Currently weekly. Just, just to even just to touch base, we don't have to We can just chat for 10 minutes or 2 hours. The time's there and, and just to kind of keep things moving forward.

[15:08:06] System audio (Janna - Superfly External unfamiliar): Okay.

[15:08:07] System audio (Janna - Superfly External unfamiliar): Sure.

[15:08:13] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:08:17] System audio (Janna - Superfly External unfamiliar): Yeah, well,

[15:08:18] System audio (Janna - Superfly External unfamiliar): there's— yeah, so that's great because one of the things that I really wanted— I mean, I need to know that there is a plan down the road For a transition to new software because I am so swamped and can't really bring any help in until we get things figured out.

[15:08:38] Microphone: Yeah.

[15:08:40] System audio (Janna - Superfly External unfamiliar): So that's important. But also, at the same time, I recognize that I can really, um, I can really maximize my time with the assistance of AI, and that's what you and I started talking about, but we didn't have time to get into it. You know, we, we, we bought the subscription to Claude, which I've never used, and We've got it in the Adobe Suite. And, and so if it's okay with you, just because I'm under the gun today, can you— I have a perfect example.

[15:09:10] Microphone: Yeah. Yep.

[15:09:16] System audio (Janna - Superfly External unfamiliar): Of a.

[15:09:17] System audio (Janna - Superfly External unfamiliar): challenging task that would be perfect for AI. So is that, is that okay if we do that today?

[15:09:23] Microphone: Perfect. Yeah.

[15:09:27] Microphone: 100%.

[15:09:28] System audio (Janna - Superfly External unfamiliar): Okay.

[15:09:30] System audio (Janna - Superfly External unfamiliar): And again, you know, I don't want to lose track of the long-term fix, but I need a short-term rescue today.

[15:09:38] Microphone: Oh, definitely. Let's do it.

[15:09:41] System audio (Janna - Superfly External unfamiliar): Okay.

[15:09:42] System audio (Janna - Superfly External unfamiliar): Okay, so I will show you. So let me just, I guess I'm gonna share this screen.

[15:09:50] System audio (Janna - Superfly External unfamiliar): And okay, so I'm sharing this screen going to the Janna office computer.

[15:10:01] System audio (Janna - Superfly External unfamiliar): Janna office computer. Okay.

[15:10:04] System audio (Janna - Superfly External unfamiliar): Um.

[15:10:08] System audio (Janna - Superfly External unfamiliar): So.

[15:10:08] System audio (Janna - Superfly External unfamiliar): This is a cell sheet.

[15:10:10] Microphone: Mm-hmm.

[15:10:11] System audio (Janna - Superfly External unfamiliar): In.

[15:10:12] System audio (Janna - Superfly External unfamiliar): Adobe.

[15:10:12] Microphone: InDesign. Yep.

[15:10:13] System audio (Janna - Superfly External unfamiliar): InDesign.

[15:10:15] System audio (Janna - Superfly External unfamiliar): That has a bunch of products. Basically, I need to update this sheet.

[15:10:22] System audio (Janna - Superfly External unfamiliar): With.

[15:10:23] System audio (Janna - Superfly External unfamiliar): Current products. There's a lot of stuff on here that's discontinued, and so this is what I started doing.

[15:10:29] System audio (Janna - Superfly External unfamiliar): Was I took this.

[15:10:31] System audio (Janna - Superfly External unfamiliar): I saved it as a PDF. I then converted the PDF to Excel, which is nasty.

[15:10:38] Microphone: Yeah.

[15:10:40] System audio (Janna - Superfly External unfamiliar): Because this is the only way I know how to do it.

[15:10:41] Microphone: Mm-hmm.

[15:10:43] System audio (Janna - Superfly External unfamiliar): And then bounced it against an actual— so this is the product that's actually in the program.

[15:10:54] System audio (Janna - Superfly External unfamiliar): And so I bounced that.

[15:10:57] System audio (Janna - Superfly External unfamiliar): Excel.

[15:10:58] System audio (Janna - Superfly External unfamiliar): Sorry, I bounced the Excel export.

[15:11:02] System audio (Janna - Superfly External unfamiliar): Against the actual master list of what should be there.

[15:11:06] System audio (Janna - Superfly External unfamiliar): To make sure. And so there's 197 products on the list.

[15:11:11] System audio (Janna - Superfly External unfamiliar): That Excel spreadsheet.

[15:11:13] System audio (Janna - Superfly External unfamiliar): There's 189 because there are 8 items that weren't on the original.

[15:11:20] System audio (Janna - Superfly External unfamiliar): Sell sheet.

[15:11:21] System audio (Janna - Superfly External unfamiliar): But then there's 128 that have to come off. So it's a big mess.

[15:11:30] Microphone: Mm-hmm.

[15:11:31] System audio (Janna - Superfly External unfamiliar): So basically, if without knowing anything about AI or which tool to use, I would like to say Whoever, Claude or whoever.

[15:11:41] System audio (Janna - Superfly External unfamiliar): Take this master list.

[15:11:43] System audio (Janna - Superfly External unfamiliar): And format it.

[15:11:45] System audio (Janna - Superfly External unfamiliar): To look like.

[15:11:47] System audio (Janna - Superfly External unfamiliar): The PDF or this, whichever one.

[15:11:51] Microphone: I would, so I would Instead recommend you look at it the other way.

[15:11:57] System audio (Janna - Superfly External unfamiliar): Yep.

[15:12:00] Microphone: Um, because it can do this, but it's going to go cell by cell by cell by cell. I would suggest, I'm just, I started writing out the prompt. I'm going to say we should make you a, and you called it a cell sheet.

[15:12:00] System audio (Janna - Superfly External unfamiliar): Okay.

[15:12:14] Microphone: A cell sheet, we should make a cell sheet template.

[15:12:15] System audio (Janna - Superfly External unfamiliar): S-S-E-L-L, not C-E-L, but yes, S-E-L-L. Yeah.

[15:12:18] Microphone: Yep.

[15:12:21] Microphone: Yep. Yeah. Cell sheet.

[15:12:24] Microphone: Um, template.

[15:12:26] System audio: Okay.

[15:12:26] Microphone: And then what we'll ask Claude to do is to make you a script.

[15:12:33] Microphone: An InDesign script to give— you give it an Excel sheet.

[15:12:37] Microphone: And it gives you InDesign files.

[15:12:41] System audio (Janna - Superfly External unfamiliar): Okay.

[15:12:42] Microphone: What are your thoughts on that? Is that from a process perspective? Then you can change your template in any way you want.

[15:12:43] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:12:51] Microphone: Um, but

[15:12:51] System audio (Janna - Superfly External unfamiliar): And it'll

[15:12:51] System audio (Janna - Superfly External unfamiliar): just populate it with whatever's in the sheet. Yeah, I mean, again, so this is where I don't really know.

[15:12:54] Microphone: Yeah.

[15:13:01] System audio (Janna - Superfly External unfamiliar): The law— I don't understand the logic or the, the way to do it, but I will show you for example.

[15:13:07] System audio (Janna - Superfly External unfamiliar): Um.

[15:13:10] System audio (Janna - Superfly External unfamiliar): So I I manually

[15:13:16] Microphone: I can't see that other screen. There it is. Perfect.

[15:13:17] System audio (Janna - Superfly External unfamiliar): Yeah, no, I'm bringing it over. So I manually did this for Canadian Tire. So, but it was a lot easier because all I had to do was There were very few edits because the Canadian Tire program is much smaller.

[15:13:23] Microphone: Okay.

[15:13:35] System audio (Janna - Superfly External unfamiliar): And so, you know, this is basically the same sell sheet, but it's just got a different header with Canadian Tire, Canadian Tire logo. So I use this for a lot of different things, you know, and this has a Canadian Tire number.

[15:13:48] System audio (Janna - Superfly External unfamiliar): Whereas on the one that we're going to do today is a generic Superfly 2027 program.

[15:13:57] Microphone: So where does this title come from, this Superfly Program by Species?

[15:14:03] System audio (Janna - Superfly External unfamiliar): Um.

[15:14:05] Microphone: Does— is that anywhere in the Excel sheet?

[15:14:07] System audio (Janna - Superfly External unfamiliar): No, but I can do it right now, so I can— yeah, no. And so we'll call it 2027 Superfly. Program by species.

[15:14:09] Microphone: I'm just curious. Yeah. Okay, perfect. Yeah, row 1.

[15:14:25] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:14:28] System audio (Janna - Superfly External unfamiliar): So it's there, and then I do have the section headers here that I put in.

[15:14:35] System audio (Janna - Superfly External unfamiliar): Um.

[15:14:38] System audio (Janna - Superfly External unfamiliar): And let's just, let me just grab that other.

[15:14:41] System audio (Janna - Superfly External unfamiliar): So these section headers I've got beside each line item.

[15:14:45] System audio (Janna - Superfly External unfamiliar): Um.

[15:14:46] System audio (Janna - Superfly External unfamiliar): And then the only thing is about what I don't have.

[15:14:51] System audio (Janna - Superfly External unfamiliar): Is I don't have this information.

[15:14:53] Microphone: Okay, where does that information come from?

[15:14:54] System audio (Janna - Superfly External unfamiliar): It's— that's the problem.

[15:14:59] System audio (Janna - Superfly External unfamiliar): I don't— I couldn't find— I know it's somewhere in a spreadsheet.

[15:15:03] System audio (Janna - Superfly External unfamiliar): But for now, the only place it is is in the InDesign file.

[15:15:07] Microphone: Okay, so what we should do is export this to PDF. So step 1 is we're going to give that— then we're going to give that PDF to Claude and ask it to fill out the missing X's.

[15:15:12] System audio (Janna - Superfly External unfamiliar): Okay,

[15:15:13] System audio (Janna - Superfly External unfamiliar): I

[15:15:13] System audio (Janna - Superfly External unfamiliar): did. Yeah.

[15:15:15] System audio (Janna - Superfly External unfamiliar): Yeah, I did that.

[15:15:18] System audio (Janna - Superfly External unfamiliar): Okay.

[15:15:22] System audio (Janna - Superfly External unfamiliar): Yes.

[15:15:23] Microphone: Species information.

[15:15:26] Microphone: Okay, so, so prompt 1 was going to be, here's a PDF that I can't find The source 2, can you please take the X's Species.

[15:15:44] Microphone: Information from this PDF and put it into this Excel sheet.

[15:15:54] Microphone: Cool. I think this should be the first prompt.

[15:15:57] System audio: Okay.

[15:15:58] Microphone: Um, go ahead.

[15:15:58] System audio (Janna - Superfly External unfamiliar): Um, so, and am I— oh, I'm gonna do this.

[15:16:02] Microphone: Mm-hmm.

[15:16:04] System audio (Janna - Superfly External unfamiliar): Okay.

[15:16:04] Microphone: That's the best way to learn. I, uh, I, and I, and I think that's one thing I'm trying to get people to start doing is, is like creating a prompt library like this, these prompts that we make.

[15:16:05] System audio (Janna - Superfly External unfamiliar): Okay.

[15:16:06] System audio (Janna - Superfly External unfamiliar): Okay.

[15:16:16] Microphone: Should be iterated on as much as AI is good, but there's, there's definitely some value in you learning to do this and you thinking about like why. Um, so, uh, go ahead, let's open Claude. Uh, is it on your desktop?

[15:16:28] System audio (Janna - Superfly External unfamiliar): Sure.

[15:16:36] System audio (Janna - Superfly External unfamiliar): I don't—

[15:16:37] System audio (Janna - Superfly External unfamiliar): I've not— I don't know where it is. So this is my desktop at the office.

[15:16:39] Microphone: Okay.

[15:16:46] System audio (Janna - Superfly External unfamiliar): What I noticed was I have it here, it's in Excel.

[15:16:50] Microphone: Mm-hmm.

[15:16:52] System audio (Janna - Superfly External unfamiliar): But I don't know where it lives.

[15:16:55] System audio (Janna - Superfly External unfamiliar): Like, I think we did it on my laptop as a standalone thing. So I guess we need to put that here in my— like, this is attached to my Microsoft subscription, but I don't know where it goes.

[15:17:03] Microphone: Yeah.

[15:17:08] Microphone: Sure. Let's just, uh, let's go to, uh, Chrome and let's download it.

[15:17:14] System audio (Janna - Superfly External unfamiliar): Chrome?

[15:17:14] Microphone: Yep.

[15:17:15] System audio (Janna - Superfly External unfamiliar): Does it matter?

[15:17:16] Microphone: Does not matter. Pick your, pick your poison, your web browser of choice.

[15:17:16] System audio (Janna - Superfly External unfamiliar): Okay.

[15:17:24] System audio (Janna - Superfly External unfamiliar): Mike,

[15:17:25] System audio (Janna - Superfly External unfamiliar): thanks so much for doing this. This is exciting for me.

[15:17:28] Microphone: You're very welcome. Yeah.

[15:17:30] System audio (Janna - Superfly External unfamiliar): So simple.

[15:17:32] Microphone: Yep.

[15:17:34] System audio (Janna - Superfly External unfamiliar): Now, does it matter if we're running 32-bit? No.

[15:17:38] Microphone: No.

[15:17:40] Microphone: Nope.

[15:17:41] System audio (Janna - Superfly External unfamiliar): Okay.

[15:17:42] Microphone: No, only software made in the 1990s really cares about that.

[15:17:46] System audio (Janna - Superfly External unfamiliar): And

[15:17:46] System audio (Janna - Superfly External unfamiliar): exactly what are you saying?

[15:17:51] Microphone: Uh, yeah, there we go. Uh, so Settings, Update and Security. Hold on.

[15:17:59] Microphone: All right.

[15:18:01] Microphone: All right, so, uh, go to the Start menu, type in Settings, or go, I guess, hit Yes. Yeah, Settings.

[15:18:09] Microphone: And then Update and Security, bottom left.

[15:18:14] Microphone: And then click For Developers, second from the bottom on the left.

[15:18:19] Microphone: And then turn on sideload apps. So under Developer, It was the second from the top.

[15:18:26] System audio (Janna - Superfly External unfamiliar): Oh,

[15:18:27] System audio (Janna - Superfly External unfamiliar): sorry.

[15:18:27] Microphone: It's okay. So go ahead and click Turn on Developer Mode. Uh, there we go.

[15:18:34] Microphone: And go yes.

[15:18:36] Microphone: Perfect. And let's go back to that app and hit Yes again.

[15:18:41] Microphone: Uh, it's still open in your, in your system, your taskbar there. Perfect.

[15:18:42] System audio (Janna - Superfly External unfamiliar): Oh.

[15:18:48] System audio (Janna - Superfly External unfamiliar): Sorry, I've

[15:18:49] System audio (Janna - Superfly External unfamiliar): lost it now.

[15:18:50] Microphone: No worries, it's, uh, the, the icon second from the right on your taskbar. Perfect, go yes.

[15:18:51] System audio (Janna - Superfly External unfamiliar): So I'm here.

[15:18:58] Microphone: All right, and now let's open the Downloads folder and try and rerun it again.

[15:19:08] System audio (Janna - Superfly External unfamiliar): And then

[15:19:09] System audio (Janna - Superfly External unfamiliar): once this is done, do I go back and turn off developer mode?

[15:19:13] Microphone: No.

[15:19:15] Microphone: No, it's, uh, it's just because it's moving so quickly.

[15:19:16] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:19:20] Microphone: And you're giving it a lot extra— a lot of extra permissions than normal apps.

[15:19:27] Microphone: Um, It— that's the reason it needs that.

[15:19:32] System audio (Janna - Superfly External unfamiliar): And am I

[15:19:33] System audio (Janna - Superfly External unfamiliar): assuming that I can't customize it or it's gonna change how I, how this gets used?

[15:19:40] Microphone: Yeah, I just hit accept. Unfortunately, we're, we're into that world.

[15:19:45] System audio: Yeah.

[15:19:52] System audio (Janna - Superfly External unfamiliar): And did we— do you know if we did superflyintl.com? Because normally

[15:19:58] Microphone: I believe we did to match your sign-in.

[15:20:01] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:20:03] System audio (Janna - Superfly External unfamiliar): That's right.

[15:20:33] System audio (Janna - Superfly External unfamiliar): It's weird, this— oh, because I'm not there.

[15:20:36] System audio (Janna - Superfly External unfamiliar): That's right.

[15:20:45] System audio (Janna - Superfly External unfamiliar): So

[15:20:46] System audio (Janna - Superfly External unfamiliar): just wants to open this application, open Chrome. Okay.

[15:20:57] System audio (Janna - Superfly External unfamiliar): Okay.

[15:20:59] System audio (Janna - Superfly External unfamiliar): So, hmm.

[15:21:03] System audio (Janna - Superfly External unfamiliar): Is this where I take the thing that you asked me?

[15:21:07] Microphone: Yeah, yeah, let's take the Open Teams, open the chat. Let's put that in there. We're going to dump the InDesign file in there, or the PDF. And then the Excel sheet.

[15:21:31] System audio (Janna - Superfly External unfamiliar): Okay, so can I just close this? Can I close this?

[15:21:35] Microphone: Uh, yep, yep, go ahead.

[15:21:35] System audio (Janna - Superfly External unfamiliar): The Claude window? Okay, I can close that. I can minimize that.

[15:21:42] System audio (Janna - Superfly External unfamiliar): I want to get— I just— it's just a little bit too much going on here for my brain. Alright.

[15:21:46] Microphone: No worries.

[15:21:49] System audio (Janna - Superfly External unfamiliar): Let me see.

[15:21:52] System audio (Janna - Superfly External unfamiliar): Information from this PDF.

[15:21:55] System audio (Janna - Superfly External unfamiliar): Okay, and so do I attach the PDF?

[15:21:58] Microphone: Yeah, so if you want to just drag it in there, go for it.

[15:22:06] System audio (Janna - Superfly External unfamiliar): Okay.

[15:22:18] System audio (Janna - Superfly External unfamiliar): Okay, hang on a second. I just have to think about this. So what I'm telling it Okay, this title is— okay, we're not there yet, right? We're, we're still at the beginning.

[15:22:29] Microphone: Yeah, we're trying to backfill the data before we can, we can get it to

[15:22:31] System audio (Janna - Superfly External unfamiliar): So what? Can you please take the axis species information from this PDF and put it into this Excel spreadsheet? So it doesn't matter if the titles are different or anything like that.

[15:22:44] Microphone: Nope.

[15:22:45] System audio (Janna - Superfly External unfamiliar): Okay, so this is— so I'm going to just drag this into here.

[15:22:49] Microphone: Mm-hmm.

[15:22:50] System audio (Janna - Superfly External unfamiliar): So that's the PDF.

[15:22:51] Microphone: Yep.

[15:22:53] System audio (Janna - Superfly External unfamiliar): And then the Master list by species.

[15:23:02] System audio (Janna - Superfly External unfamiliar): Is here. So I'm going to put this one in there too.

[15:23:05] Microphone: Yes, please.

[15:23:11] System audio (Janna - Superfly External unfamiliar): And then

[15:23:12] System audio (Janna - Superfly External unfamiliar): upload.

[15:23:13] Microphone: Yeah, just hit go.

[15:23:15] System audio (Janna - Superfly External unfamiliar): That's go.

[15:23:16] Microphone: Let's go.

[15:23:19] Microphone: Let's see what it does.

[15:23:23] System audio (Janna - Superfly External unfamiliar): Oh my goodness.

[15:23:31] Microphone: All right, what else can we do in the meantime?

[15:23:33] System audio (Janna - Superfly External unfamiliar): Um.

[15:23:36] System audio (Janna - Superfly External unfamiliar): Okay, well, let's, uh, Sorry, I had my brain on this. I didn't— what? Did you talk to Ivan about if he's interested in working with us?

[15:23:51] Microphone: He is interested. I did talk with him. He is interested.

[15:23:57] Microphone: I still, yeah, he works for me, so he's good to go. Him and I chatted about it. We got a list of questions we wanted to ask you about kind of, again, just doing the needs analysis first making sure we're really set on Exactly what you're looking for from a needs and wants and the difference between the two.

[15:24:00] System audio: Okay.

[15:24:24] Microphone: Um, so I got a whole bunch of questions. If you want, I can ask you, or we can just sit and watch this if you're— it's almost done. Look at that, perfect.

[15:24:34] Microphone: Uh, so let's, let's maximize this and let's read the output of this Claude sheet.

[15:24:41] System audio (Janna - Superfly External unfamiliar): And so

[15:24:41] System audio (Janna - Superfly External unfamiliar): this is the output.

[15:24:43] Microphone: Uh, let's, let's read it first. So let's maximize and let's, let's scroll to the top.

[15:24:44] System audio (Janna - Superfly External unfamiliar): No.

[15:24:49] Microphone: Perfect. Let's scroll up. All right, filled in.

[15:24:52] System audio (Janna - Superfly External unfamiliar): Oh my God, Mike, it's so smart.

[15:24:57] Microphone: Yeah, it's crazy.

[15:24:59] Microphone: This is Really crazy. So here's— yeah, it told you it, and then I gave you a list of things to do. So things that it couldn't find, it gave you the 8 items.

[15:25:08] System audio (Janna - Superfly External unfamiliar): Yeah, and

[15:25:09] System audio (Janna - Superfly External unfamiliar): there's, and there's the 8 items.

[15:25:10] Microphone: Yeah.

[15:25:13] Microphone: Uh, so let's go ahead and scroll down.

[15:25:20] Microphone: Uh, the updated file is— can you click on that master species list?

[15:25:22] System audio (Janna - Superfly External unfamiliar): This.

[15:25:26] Microphone: Where is it? Where did they— if you click on the top right, do you see outputs?

[15:25:27] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:25:32] System audio (Janna - Superfly External unfamiliar): Yes.

[15:25:32] Microphone: Can you highlight that?

[15:25:34] System audio (Janna - Superfly External unfamiliar): Nothing.

[15:25:35] Microphone: Can you just type— ask it where it— where is the file?

[15:25:37] System audio (Janna - Superfly External unfamiliar): Well, you know what, let me just, um, why don't I open up the file and see if he put it right back in there?

[15:25:44] Microphone: Sure.

[15:25:46] System audio (Janna - Superfly External unfamiliar): So that means that it's been— no, that means that it's been accessed on my server. Don't save.

[15:25:53] Microphone: I don't think it would have accessed it. That's why I want to ask it where is the file, because it normally has to ask you— it tell you.

[15:25:54] System audio (Janna - Superfly External unfamiliar): Oops.

[15:25:54] System audio (Janna - Superfly External unfamiliar): Okay.

[15:26:00] System audio (Janna - Superfly External unfamiliar): Okay, so then I say thanks.

[15:26:01] Microphone: Yeah, thank you. Where, where is the file located now? Perfect.

[15:26:16] Microphone: Yeah, this is your, your assistant, right? This is a person. Just think of it as a person and let's, let's ask it questions. There you go. Perfect.

[15:26:25] Microphone: So let's download and open.

[15:26:26] System audio (Janna - Superfly External unfamiliar): So I,

[15:26:27] System audio (Janna - Superfly External unfamiliar): I can open it right here. Oh my God.

[15:26:28] Microphone: Mm-hmm.

[15:26:32] Microphone: And then yes.

[15:26:37] Microphone: Perfect. Where did it go?

[15:26:40] System audio (Janna - Superfly External unfamiliar): It's

[15:26:41] System audio (Janna - Superfly External unfamiliar): there.

[15:26:41] Microphone: Is that— how's— how does that feel?

[15:26:42] System audio (Janna - Superfly External unfamiliar): That's it.

[15:26:45] System audio (Janna - Superfly External unfamiliar): I'm— my world is rocked.

[15:26:47] Microphone: All right, now save over your original file and let's, uh, let's move on to the next step.

[15:26:55] System audio (Janna - Superfly External unfamiliar): Yeah. So

[15:26:56] System audio (Janna - Superfly External unfamiliar): these are the ones that I still have to fill in. So I'm gonna just— I'm gonna

[15:26:59] Microphone: Sure.

[15:27:02] Microphone: Do those now and then you'll have a completed file.

[15:27:07] System audio (Janna - Superfly External unfamiliar): Except I don't know

[15:27:08] System audio (Janna - Superfly External unfamiliar): the answers, but that's okay. And the validation— okay, so it lost the VLOOKUP, which is fine. That was my validation, but I don't think I really need it. Everything else is there.

[15:27:16] Microphone: Mm-hmm.

[15:27:22] System audio (Janna - Superfly External unfamiliar): And, uh, Wow.

[15:27:26] System audio (Janna - Superfly External unfamiliar): I'm blown away.

[15:27:29] Microphone: Didn't that just save like an hour? Isn't that crazy?

[15:27:30] System audio (Janna - Superfly External unfamiliar): More.

[15:27:33] Microphone: Yeah.

[15:27:35] System audio (Janna - Superfly External unfamiliar): That's why, you know,

[15:27:44] Microphone: Moving.

[15:27:45] System audio (Janna - Superfly External unfamiliar): Oh, so this was

[15:27:46] System audio (Janna - Superfly External unfamiliar): probably the VLOOKUP that I had in there that was live.

[15:27:49] Microphone: Yeah.

[15:27:51] System audio (Janna - Superfly External unfamiliar): So it can— okay, so I can just close this.

[15:27:54] Microphone: Yep.

[15:27:56] System audio (Janna - Superfly External unfamiliar): Enable.

[15:27:57] System audio (Janna - Superfly External unfamiliar): Oh no.

[15:27:58] Microphone: Yeah, I think it was able to repair it.

[15:28:01] Microphone: It struggled and then it was like, Yeah, I think Excel just struggled with it and then it was like, tried to repair it and did the, did the thing.

[15:28:01] System audio (Janna - Superfly External unfamiliar): Oh yeah,

[15:28:02] System audio (Janna - Superfly External unfamiliar): because now the

[15:28:03] System audio (Janna - Superfly External unfamiliar): VLOOKUP is there.

[15:28:22] System audio (Janna - Superfly External unfamiliar): Unbelievable.

[15:28:32] System audio (Janna - Superfly External unfamiliar): $197, that's correct.

[15:28:36] System audio (Janna - Superfly External unfamiliar): No NA. Oh, we got it. Then those NAs would be the 8, and there we have the 8. Unbelievable.

[15:28:47] System audio (Janna - Superfly External unfamiliar): Man, man.

[15:28:50] System audio (Janna - Superfly External unfamiliar): Do you feel like a wizard?

[15:28:53] Microphone: I, Morgan and I went for lunch today and we were talking about, I'm remarkably conflicted. I'm using it every day. I'm very successful with it.

[15:29:05] Microphone: Uh, very like passionate about its value to businesses.

[15:29:12] Microphone: Uh, but then I stare at my son who's 5 and I'm kind of like, what is he gonna do? For work.

[15:29:19] System audio (Janna - Superfly External unfamiliar): You

[15:29:20] System audio (Janna - Superfly External unfamiliar): know, it's really, it's, it's really interesting.

[15:29:28] System audio (Janna - Superfly External unfamiliar): Yeah, what's he going to do for work and what's his schooling going to look like?

[15:29:31] Microphone: Mm-hmm.

[15:29:33] System audio (Janna - Superfly External unfamiliar): You know, one of my home packagers, so he's in grade 11, he just came down with mono, and so he has to stay home and isolate until whatever, he's past his contagious point, and he's not allowed to be doing anything remotely.

[15:29:56] System audio (Janna - Superfly External unfamiliar): Because they don't trust that students won't use AI. So he has to physically, um, he has to physically go into school.

[15:30:00] Microphone: Mm-hmm.

[15:30:10] System audio (Janna - Superfly External unfamiliar): Um, to do whatever it is that they need him to do.

[15:30:16] System audio (Janna - Superfly External unfamiliar): Because of AI, you know.

[15:30:18] Microphone: Yeah.

[15:30:19] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:30:20] Microphone: Yeah, it's wild.

[15:30:21] System audio (Janna - Superfly External unfamiliar): Okay, so Okay, you know what, I don't need to do this because I know the answer. So what we're gonna do now, second part of this.

[15:30:33] System audio (Janna - Superfly External unfamiliar): So now we have this done correctly.

[15:30:36] System audio (Janna - Superfly External unfamiliar): And I can always go back.

[15:30:40] System audio (Janna - Superfly External unfamiliar): And redo these. I'm just guessing. I don't know the answer, to be honest.

[15:30:44] Microphone: Sure.

[15:30:46] Microphone: Yeah.

[15:30:47] System audio (Janna - Superfly External unfamiliar): But I think for now we'll just— well, hey.

[15:30:49] Microphone: You could ask it.

[15:30:51] System audio (Janna - Superfly External unfamiliar): Oh, Mike! Oh my God.

[15:30:57] System audio (Janna - Superfly External unfamiliar): But then I would have to tell it what's in the— okay.

[15:31:00] Microphone: I don't know, you could ask it to compare, uh, based on what's online or look at your shop or

[15:31:10] System audio (Janna - Superfly External unfamiliar): Okay, well,

[15:31:11] System audio (Janna - Superfly External unfamiliar): you know what, for now— well, I should learn how to do this.

[15:31:12] Microphone: Yeah.

[15:31:18] System audio (Janna - Superfly External unfamiliar): Yeah, I mean, I was gonna call.

[15:31:23] System audio (Janna - Superfly External unfamiliar): Somebody I know.

[15:31:24] System audio (Janna - Superfly External unfamiliar): That would be able to answer it, but I don't know that without— well, let's just try it. Okay, so And so where would I go to do that? Like, would I just

[15:31:34] Microphone: So just go, go to the chat window again and just say, I, I need help filling in these other 8 items. What information do you need from me? Or can you Find online to

[15:31:37] System audio (Janna - Superfly External unfamiliar): Yes.

[15:31:50] Microphone: To fill this in.

[15:31:53] System audio (Janna - Superfly External unfamiliar): And that's really what— that's all you have to do.

[15:31:55] Microphone: Mm-hmm.

[15:31:56] System audio (Janna - Superfly External unfamiliar): Okay.

[15:31:57] Microphone: So close this file because we're gonna, we're gonna, it's gonna make a new one for us.

[15:32:01] System audio (Janna - Superfly External unfamiliar): Well,

[15:32:02] System audio (Janna - Superfly External unfamiliar): let me just, let me just check a couple things here. So, so I want to just Eastern Trout, Western Trout.

[15:32:18] System audio (Janna - Superfly External unfamiliar): Reach.

[15:32:21] System audio (Janna - Superfly External unfamiliar): Oh, I see. So I did these.

[15:32:24] System audio (Janna - Superfly External unfamiliar): You know what, I think we'll leave that for now.

[15:32:26] Microphone: Sure.

[15:32:27] System audio (Janna - Superfly External unfamiliar): Uh,

[15:32:35] System audio: Okay.

[15:32:40] System audio (Janna - Superfly External unfamiliar): You know what? I'm just gonna put this for now.

[15:32:43] System audio (Janna - Superfly External unfamiliar): Just make it Ultra because I know that isn't wrong.

[15:32:46] System audio (Janna - Superfly External unfamiliar): And then I can do that.

[15:32:49] System audio (Janna - Superfly External unfamiliar): After, let's just check this.

[15:32:52] System audio (Janna - Superfly External unfamiliar): Let's see.

[15:32:56] System audio (Janna - Superfly External unfamiliar): Okay.

[15:32:57] System audio (Janna - Superfly External unfamiliar): So I'm saving this.

[15:33:00] System audio (Janna - Superfly External unfamiliar): And then really what I need to do is delete this.

[15:33:05] System audio (Janna - Superfly External unfamiliar): column.

[15:33:06] System audio (Janna - Superfly External unfamiliar): Because I don't want that in the In the finished.

[15:33:13] Microphone: Excel sheet. Yep.

[15:33:13] System audio (Janna - Superfly External unfamiliar): Sheet.

[15:33:15] Microphone: Mm-hmm.

[15:33:15] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:33:16] System audio (Janna - Superfly External unfamiliar): And I don't need this information.

[15:33:21] System audio (Janna - Superfly External unfamiliar): Okay, so basically everything here.

[15:33:24] Microphone: You did need row 1 for the title.

[15:33:29] System audio (Janna - Superfly External unfamiliar): I

[15:33:30] System audio (Janna - Superfly External unfamiliar): see.

[15:33:30] Microphone: Is what the— if you don't, if you want the— if you wanted to like ask it, or you can leave it blank or ask it to put like lorem ipsum in there, you can. Um, it's just

[15:33:31] System audio (Janna - Superfly External unfamiliar): Well, I'll just check.

[15:33:41] System audio (Janna - Superfly External unfamiliar): No, we'll do— no, we can. This is easy. Superfly.

[15:33:46] System audio (Janna - Superfly External unfamiliar): Go home.

[15:33:47] System audio (Janna - Superfly External unfamiliar): 2027 Superfly program.

[15:33:53] System audio (Janna - Superfly External unfamiliar): By species.

[15:34:02] System audio (Janna - Superfly External unfamiliar): Okay, and so now I'm asking it. I'm going to go back to what you've got here. Whoops, where are you? Please take my InDesign file, create an InDesign template. So take my Excel file.

[15:34:18] Microphone: Um.

[15:34:22] Microphone: So no, we're gonna give it an InDesign file with kind of a base layout.

[15:34:23] System audio: No.

[15:34:29] Microphone: And we're gonna give it— we're gonna ask it to make that into a template.

[15:34:35] System audio: Right.

[15:34:36] Microphone: And then the output for it will be a script that then you give that Excel sheet to.

[15:34:44] Microphone: So it might ask you for the Excel sheet, um, for how to read it properly if you— yeah.

[15:34:50] Microphone: Sure, might as well. Here's, uh, here's the Excel sheet as well. Uh, actually, I had that in the very bottom.

[15:34:58] System audio (Janna - Superfly External unfamiliar): Okay, hang on a second.

[15:35:01] System audio (Janna - Superfly External unfamiliar): All right.

[15:35:11] System audio (Janna - Superfly External unfamiliar): So now.

[15:35:21] System audio (Janna - Superfly External unfamiliar): Moves it

[15:35:21] System audio (Janna - Superfly External unfamiliar): straight to a folder on your computer if you connect one in the Cloud Desktop app.

[15:35:27] System audio (Janna - Superfly External unfamiliar): Should I be connecting?

[15:35:28] Microphone: Let's leave it for now. Let's just make it, make it give you all the files. So

[15:35:30] System audio (Janna - Superfly External unfamiliar): Oh.

[15:35:31] System audio (Janna - Superfly External unfamiliar): Okay.

[15:35:32] System audio (Janna - Superfly External unfamiliar): Yeah, I think so. Can you please take my InDesign file? Create an InDesign template.

[15:35:37] Microphone: So let's make a new chat. So this is— there's something called a context window.

[15:35:43] Microphone: So when we're doing these bigger tasks or when we're kind of working through these, I normally suggest people do new chats just so that things don't get confused.

[15:35:52] System audio: Yep.

[15:35:54] System audio (Janna - Superfly External unfamiliar): Makes sense because they're— yep.

[15:35:56] Microphone: It's 2 kind of different tasks, right? If you were to give it to a person versus you give the first one to an assistant and your second one to your InDesign designer.

[15:36:03] System audio (Janna - Superfly External unfamiliar): I was gonna say, yeah, I mean, the Excel and InDesign are not usually, yeah.

[15:36:10] Microphone: Different, different people, different, different mindsets. So go ahead and just drop that prompt into there.

[15:36:11] System audio (Janna - Superfly External unfamiliar): Okay.

[15:36:17] System audio (Janna - Superfly External unfamiliar): Okay, can

[15:36:18] System audio (Janna - Superfly External unfamiliar): you please take my InDesign file, create an InDesign template for me that I can then give to an Excel sheet and have it create InDesign?

[15:36:29] Microphone: Sure.

[15:36:29] System audio (Janna - Superfly External unfamiliar): I'm just gonna read this, and if I was doing it in my head, can you please take— create InDesign template.

[15:36:32] Microphone: Yep.

[15:36:39] Microphone: If you want to give it more explanation, you can say the goal is to

[15:36:40] System audio (Janna - Superfly External unfamiliar): All right.

[15:36:45] Microphone: Ingest an Excel sheet and output a completed Formatted.

[15:36:53] Microphone: InDesign file.

[15:36:53] System audio (Janna - Superfly External unfamiliar): If I

[15:36:53] System audio (Janna - Superfly External unfamiliar): hit, if I hit enter, will it go? Will it return the?

[15:36:58] Microphone: I'll try it. I think, I think it's a— it'll just make another space.

[15:36:59] System audio (Janna - Superfly External unfamiliar): Like in Okay.

[15:37:08] System audio (Janna - Superfly External unfamiliar): Oh yeah, no, I don't want to do that.

[15:37:10] Microphone: That's okay. Just hit, just hit stop at the bottom right.

[15:37:11] System audio (Janna - Superfly External unfamiliar): Can I delete it? Bottom right, stop.

[15:37:15] Microphone: This with it, with an, with an icon, a circle around it.

[15:37:16] System audio (Janna - Superfly External unfamiliar): I don't see bottom right.

[15:37:20] Microphone: Perfect. All right, so you can click Edit Prompt. Yeah.

[15:37:25] Microphone: And then try Shift+Enter.

[15:37:25] System audio (Janna - Superfly External unfamiliar): Okay.

[15:37:27] System audio (Janna - Superfly External unfamiliar): Shift+Enter will give me a new line as opposed to sending it. Okay.

[15:37:32] System audio (Janna - Superfly External unfamiliar): InDesign file, green InDesign template.

[15:37:40] System audio (Janna - Superfly External unfamiliar): It went into design file.

[15:37:44] System audio (Janna - Superfly External unfamiliar): Can you please take my InDesign file and create an InDesign template? I can.

[15:37:54] System audio (Janna - Superfly External unfamiliar): 10:20, import.

[15:37:59] System audio (Janna - Superfly External unfamiliar): Jada.

[15:38:06] System audio (Janna - Superfly External unfamiliar): Excel sheet.

[15:38:27] System audio (Janna - Superfly External unfamiliar): Why am I telling it—

[15:38:28] System audio (Janna - Superfly External unfamiliar): like, I wouldn't know to tell it it needs to create an InDesign script for this.

[15:38:36] Microphone: Yeah.

[15:38:38] Microphone: You, if you'd like to go through some of like the logic phases.

[15:38:44] Microphone: To say like, hey, this is like, how would I do this? Or I'm trying to be more efficient with making an InDesign file with the data that comes from an Excel sheet. Is there a way of doing this? You can ask it that. If you'd like to kind of like go through the logic process, I'm just, we're just skipping a couple steps here.

[15:39:02] System audio (Janna - Superfly External unfamiliar): Yeah, well,

[15:39:03] System audio (Janna - Superfly External unfamiliar): no, I just, I need, I just want to learn.

[15:39:06] Microphone: Sure.

[15:39:06] System audio (Janna - Superfly External unfamiliar): How to do— so is it— you said Alt+Enter, Alt+Enter lets you Shift+Enter.

[15:39:09] Microphone: Shift+Enter.

[15:39:12] Microphone: Yeah.

[15:39:13] System audio (Janna - Superfly External unfamiliar): Okay, can you please take me into the account, create an InDesign template, then import data from So if I said, instead of saying, can you, I would say, how do I?

[15:39:42] System audio (Janna - Superfly External unfamiliar): Yeah,

[15:39:43] System audio (Janna - Superfly External unfamiliar): because so because I wouldn't know to say any of that stuff.

[15:39:46] Microphone: Yeah, 100%. Let's, let's, let's pivot to 100%. Yeah.

[15:39:48] System audio (Janna - Superfly External unfamiliar): Is that okay? Can I, um,

[15:40:24] System audio (Janna - Superfly External unfamiliar): Can I just ask it

[15:40:26] System audio (Janna - Superfly External unfamiliar): to do it?

[15:40:26] Microphone: Yeah, like, can you do, can you do that for me? Or can you, can I, can you give me step-by-step instructions using an AI? Example files.

[15:40:40] Microphone: Use an example file.

[15:40:44] System audio (Janna - Superfly External unfamiliar): I'm just looking

[15:40:46] System audio (Janna - Superfly External unfamiliar): at this. Yes, we can choose update data source. Yeah, so this is, this is way too much work.

[15:40:52] System audio (Janna - Superfly External unfamiliar): For my brain.

[15:40:54] System audio (Janna - Superfly External unfamiliar): If I was to follow these steps.

[15:40:56] Microphone: I agree.

[15:40:58] System audio (Janna - Superfly External unfamiliar): So.

[15:41:00] System audio (Janna - Superfly External unfamiliar): If I had just asked it the way you asked it, it would have just done it.

[15:41:04] Microphone: Most likely, yeah.

[15:41:06] System audio (Janna - Superfly External unfamiliar): As opposed

[15:41:07] System audio (Janna - Superfly External unfamiliar): to

[15:41:07] System audio (Janna - Superfly External unfamiliar): I'm saying, how do I do it?

[15:41:09] Microphone: Yeah.

[15:41:10] System audio (Janna - Superfly External unfamiliar): I should have said, can you take

[15:41:14] Microphone: Yeah, yeah, you're like, it's gonna sit in logic through how to do it.

[15:41:20] Microphone: Versus you just telling it, I know there's a way of doing it, please build the— build it for me.

[15:41:28] System audio (Janna - Superfly External unfamiliar): I

[15:41:28] System audio (Janna - Superfly External unfamiliar): can't run InDesign, so I can't do the merge itself, but I can handle most of the prep.

[15:41:35] System audio (Janna - Superfly External unfamiliar): So it can't do it then from in InDesign?

[15:41:39] Microphone: Um,

[15:41:39] System audio (Janna - Superfly External unfamiliar): So Adobe must have an anti-Cloud whatever.

[15:41:43] Microphone: It will do— it'll do 90% of it for you. It'll make the file.

[15:41:49] Microphone: The code, what it's saying is it's like, if you would like it to, it can actually drive your computer. You could force it and just say, can you take over my computer and do it for me? I don't

[15:42:00] System audio (Janna - Superfly External unfamiliar): But it says I can't— but it says I can't open InDesign files directly.

[15:42:05] Microphone: It can.

[15:42:06] Microphone: It just, um, again, you're talking with someone who has all of human knowledge.

[15:42:15] Microphone: But a day of life experience.

[15:42:19] System audio (Janna - Superfly External unfamiliar): Hmm.

[15:42:22] Microphone: Right? Like, like that's, that's the mindset you have to be in of like, and, and the, the experience they have is just this conversation.

[15:42:32] Microphone: So you can, you could argue with it. Like my mom actually gets into argument matches with it. She's sitting over next door and she, she starts arguing with it.

[15:42:37] System audio (Janna - Superfly External unfamiliar): Oh, come on.

[15:42:42] Microphone: Um, Or you can just say, I'm, I'm pretty sure you can. Can you control my mouse to do this? But I think there's value in you learning this.

[15:42:51] System audio (Janna - Superfly External unfamiliar): Yeah, okay.

[15:42:52] Microphone: So I would just say, here's the Excel sheet, here's my InDesign file.

[15:43:00] System audio (Janna - Superfly External unfamiliar): Okay.

[15:43:02] System audio (Janna - Superfly External unfamiliar): So then, so what I'm going to do is I'm going to, I am going to say, here's my Excel spreadsheet.

[15:43:14] System audio (Janna - Superfly External unfamiliar): So I'll do just what you said.

[15:43:15] System audio (Janna - Superfly External unfamiliar): Okay, so I can turn it into a merge-ready file. That means clean column headers, the thing to put up. Okay, here is the Excel file.

[15:43:29] System audio (Janna - Superfly External unfamiliar): And can I just drag it in there?

[15:43:31] Microphone: Mm-hmm.

[15:43:49] System audio: Okay.

[15:43:51] System audio (Janna - Superfly External unfamiliar): Do the InDesign file.

[15:43:59] System audio (Janna - Superfly External unfamiliar): And that is

[15:44:07] System audio (Janna - Superfly External unfamiliar): This

[15:44:08] System audio (Janna - Superfly External unfamiliar): is fine.

[15:44:27] System audio (Janna - Superfly External unfamiliar): And

[15:44:27] System audio (Janna - Superfly External unfamiliar): then just hit enter.

[15:44:30] Microphone: Yep.

[15:44:37] System audio (Janna - Superfly External unfamiliar): Okay, and then move some file.

[15:44:42] System audio (Janna - Superfly External unfamiliar): I mean, So I'm not telling it— it's asking what I'm making, but I don't need to do that.

[15:44:48] Microphone: Nope, just, uh, it'll get it from you right there.

[15:44:55] Microphone: If you want to also include a PDF as well, feel free to just add it on and just say, here's an example PDF as well.

[15:45:04] Microphone: It's, uh, imagine it as like an iterative process. You're working with an intern. The first output is probably not going to work.

[15:45:13] System audio (Janna - Superfly External unfamiliar): Okay, no

[15:45:14] System audio (Janna - Superfly External unfamiliar): problem. I just need to send a quick text to let Andrew know that I'm tied up.

[15:45:18] Microphone: Sure.

[15:45:24] Microphone: Your biggest struggle will be finding time.

[15:45:28] Microphone: To play with this.

[15:45:31] Microphone: Because I do think you need to dedicate just time to mess around with it.

[15:45:51] System audio (Janna - Superfly External unfamiliar): Um.

[15:45:53] System audio (Janna - Superfly External unfamiliar): Okay, just a second. I'm just saying I'm gonna conference.

[15:45:57] System audio (Janna - Superfly External unfamiliar): I'm gonna call you in.

[15:46:19] System audio (Janna - Superfly External unfamiliar): Okay, uh, yes, I heard that and I agree. And one of the things I thought I might just do— do you know of, um, any particular AI Instruction, like does the Clode website? Have tutorials and things?

[15:46:37] Microphone: Yeah, they have their own academy.

[15:46:38] System audio (Janna - Superfly External unfamiliar): Okay.

[15:46:39] System audio (Janna - Superfly External unfamiliar): Okay.

[15:46:41] System audio (Janna - Superfly External unfamiliar): Because that's probably where I should start, because the tool I'm using is Clode. And so, um,

[15:46:44] Microphone: Yes.

[15:46:51] Microphone: I'm a big fan of talking with it and just saying, Here's who I am.

[15:46:59] Microphone: Here's the way I work. Can you make me a training Course.

[15:47:09] Microphone: Based on my learning style? And actually getting Claude to teach you how to use Claude.

[15:47:18] System audio (Janna - Superfly External unfamiliar): Um.

[15:47:25] System audio (Janna - Superfly External unfamiliar): Just a second. Teach me how to use— and so How do I define here's who I am and here's my learning style?

[15:47:37] Microphone: Sure, I'll write this prompt.

[15:47:41] Microphone: Hey.

[15:47:43] System audio (Janna - Superfly External unfamiliar): Who

[15:47:44] System audio (Janna - Superfly External unfamiliar): am I, Mike? Yeah, I mean, honestly, this— so this would have taken me quite a long time to do today. So theoretically, I would be able to create more time for myself to do stuff.

[15:48:24] System audio (Janna - Superfly External unfamiliar): A script

[15:48:25] System audio (Janna - Superfly External unfamiliar): that fills the tables in your cell sheet.

[15:48:28] Microphone: So maximize this. You're gonna, you gotta live with maximize. I'm sorry, I know it's not your jam.

[15:48:33] System audio (Janna - Superfly External unfamiliar): No, no,

[15:48:33] System audio (Janna - Superfly External unfamiliar): no, it's okay. I'm totally fine.

[15:48:34] Microphone: Yeah.

[15:48:40] System audio (Janna - Superfly External unfamiliar): Whoops.

[15:48:42] System audio (Janna - Superfly External unfamiliar): Okay, Data Merge turned out to be the wrong tool. Your cell sheet is a series of tables grouped under section headings. Yes, that's true. Data Merge can only place— yes, that's also true.

[15:49:13] System audio (Janna - Superfly External unfamiliar): Okay, so I

[15:49:14] System audio (Janna - Superfly External unfamiliar): should try to do it?

[15:49:16] Microphone: Yeah, let's do this.

[15:49:18] System audio (Janna - Superfly External unfamiliar): Okay, so I'm gonna open up the spreadsheet in InDesign. File, Save As. I'm gonna make a copy and put it In my recent, like, I know we should have recent here.

[15:49:36] System audio (Janna - Superfly External unfamiliar): Like it should say recent and then I don't have to go through all of these things, but okay.

[15:49:38] Microphone: Scroll down. I thought I added it.

[15:49:42] System audio (Janna - Superfly External unfamiliar): It doesn't always show up.

[15:49:45] Microphone: Oh.

[15:49:46] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:49:48] System audio (Janna - Superfly External unfamiliar): It's weird, Mike. Sometimes it's there and sometimes it isn't, and it used to always be there and now it's not always there.

[15:49:54] System audio (Janna - Superfly External unfamiliar): But that's okay.

[15:49:56] System audio (Janna - Superfly External unfamiliar): So marketing.

[15:49:59] System audio (Janna - Superfly External unfamiliar): Because the problem is, is that I don't really, I don't really know enough.

[15:50:04] System audio (Janna - Superfly External unfamiliar): Like, I've got— our filing system is not great.

[15:50:08] Microphone: Yeah.

[15:50:09] System audio (Janna - Superfly External unfamiliar): Like, I don't really know where this guy is, so I have to just go and, well, no, actually, I think I have a window over here.

[15:50:19] System audio (Janna - Superfly External unfamiliar): So I can just take this.

[15:50:50] Microphone: Can I derail you from your task for a minute?

[15:50:53] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:50:54] Microphone: Can you hit the Windows key and the letter I? And then, uh, go to Home.

[15:51:06] Microphone: And then personalization.

[15:51:12] Microphone: And then scroll, uh, go down to Start.

[15:51:20] Microphone: And then Show recently items in your Start menu.

[15:51:27] System audio (Janna - Superfly External unfamiliar): This

[15:51:28] System audio (Janna - Superfly External unfamiliar): one.

[15:51:32] Microphone: In Firefox, it's turned on.

[15:51:35] Microphone: Okay, well, I will— we'll go keep going through Claude. Sorry, I, I, uh, I'll keep researching.

[15:51:40] System audio (Janna - Superfly External unfamiliar): No,

[15:51:40] System audio (Janna - Superfly External unfamiliar): no, no, it's okay.

[15:51:42] System audio (Janna - Superfly External unfamiliar): Yeah, no, it's okay. So this is— now I'm going to open what Claude did.

[15:51:47] Microphone: Perfect.

[15:51:54] System audio (Janna - Superfly External unfamiliar): Oh,

[15:51:55] System audio (Janna - Superfly External unfamiliar): that's it there.

[15:51:57] System audio (Janna - Superfly External unfamiliar): Okay, I'm gonna close this one.

[15:52:00] System audio (Janna - Superfly External unfamiliar): No.

[15:52:04] System audio (Janna - Superfly External unfamiliar): Oh my God. Okay.

[15:52:12] System audio (Janna - Superfly External unfamiliar): So

[15:52:14] Microphone: Sorry, I looked away for a second. Did it just do it for you?

[15:52:16] System audio (Janna - Superfly External unfamiliar): No, no, it's okay.

[15:52:18] System audio (Janna - Superfly External unfamiliar): Well, I'm not sure. So it's— this has got basically— it took the old sheet.

[15:52:25] Microphone: Mm-hmm.

[15:52:27] System audio (Janna - Superfly External unfamiliar): And so it still has all of the discontinued product in here. So now I have to go back and tell it. So, so open the cell sheet in InDesign, go to Windows Utilities, User Folder.

[15:52:49] System audio (Janna - Superfly External unfamiliar): So right

[15:52:50] System audio (Janna - Superfly External unfamiliar): now that the file from Claude has everything in it.

[15:52:55] Microphone: Oh, because, because the Excel sheet had everything.

[15:52:55] System audio (Janna - Superfly External unfamiliar): It, it, because No, because the original InDesign had everything.

[15:53:02] System audio (Janna - Superfly External unfamiliar): The Excel spreadsheet had only the 197, but this one has more.

[15:53:11] System audio (Janna - Superfly External unfamiliar): But what if I just said, can you turn this Excel sheet into a PDF that looks like this?

[15:53:14] Microphone: Here's the Excel sheet. Yeah.

[15:53:21] Microphone: Yep, let's try.

[15:53:22] System audio (Janna - Superfly External unfamiliar): Can we try that?

[15:53:23] Microphone: Mm-hmm.

[15:53:25] System audio (Janna - Superfly External unfamiliar): Okay.

[15:53:27] System audio (Janna - Superfly External unfamiliar): So.

[15:53:29] System audio (Janna - Superfly External unfamiliar): Um.

[15:53:34] System audio (Janna - Superfly External unfamiliar): Okay.

[15:53:56] System audio (Janna - Superfly External unfamiliar): Do I tell it? Um.

[15:53:59] System audio (Janna - Superfly External unfamiliar): Can you— do I— am I telling it, can you format? Can you format this Excel file?

[15:54:07] Microphone: In the same way.

[15:54:08] System audio (Janna - Superfly External unfamiliar): To look like this PDF, because it can stay in Excel. Can you

[15:54:09] Microphone: Yep.

[15:54:16] System audio (Janna - Superfly External unfamiliar): Can you format this? Spreadsheet.

[15:54:24] System audio (Janna - Superfly External unfamiliar): To look.

[15:54:27] System audio (Janna - Superfly External unfamiliar): Like.

[15:54:28] System audio (Janna - Superfly External unfamiliar): This.

[15:54:29] System audio (Janna - Superfly External unfamiliar): PDF.

[15:54:31] Microphone: Where's the Excel? Or, or you can look like the InDesign file. Yeah.

[15:54:35] System audio (Janna - Superfly External unfamiliar): Because it can, but it can't, it can't.

[15:54:38] System audio (Janna - Superfly External unfamiliar): Can it look at the InDesign file?

[15:54:38] Microphone: It sure can. Yep.

[15:54:40] System audio (Janna - Superfly External unfamiliar): Okay.

[15:54:44] System audio (Janna - Superfly External unfamiliar): You format.

[15:54:45] System audio (Janna - Superfly External unfamiliar): A new spreadsheet.

[15:54:47] System audio (Janna - Superfly External unfamiliar): The spreadsheet to look.

[15:54:53] System audio (Janna - Superfly External unfamiliar): Mike.

[15:54:54] System audio (Janna - Superfly External unfamiliar): New annual design.

[15:54:57] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:54:58] System audio (Janna - Superfly External unfamiliar): That might be easier.

[15:55:03] System audio (Janna - Superfly External unfamiliar): And

[15:55:04] System audio (Janna - Superfly External unfamiliar): I've already uploaded it.

[15:55:06] System audio (Janna - Superfly External unfamiliar): So can you format the spreadsheet to look like the InDesign file?

[15:55:09] Microphone: Yep.

[15:55:10] System audio (Janna - Superfly External unfamiliar): Because it already has all that information.

[15:55:14] System audio (Janna - Superfly External unfamiliar): Right?

[15:55:14] Microphone: Yes.

[15:55:26] System audio (Janna - Superfly External unfamiliar): Recreating

[15:55:27] System audio (Janna - Superfly External unfamiliar): the cell sheet design as a spreadsheet.

[15:55:30] Microphone: Yeah, you might need to give it, or like give it a little more description, say the cell sheet

[15:55:35] System audio (Janna - Superfly External unfamiliar): So with just the data in the Excel spreadsheet.

[15:55:42] Microphone: Yes.

[15:55:59] System audio (Janna - Superfly External unfamiliar): Okay.

[15:56:01] System audio (Janna - Superfly External unfamiliar): Okay, so while it's thinking, where are we? Oh, uh, Teaching me how to— Claude to teach me how to use Claude. That's where we were.

[15:56:16] Microphone: Yeah, here's, here's my, my 2 cents on it.

[15:56:31] System audio (Janna - Superfly External unfamiliar): Oh

[15:56:32] System audio (Janna - Superfly External unfamiliar): yeah, setting up a recurring scheduled task. Michael, I know.

[15:56:35] Microphone: Where it'll do it for you.

[15:56:42] System audio (Janna - Superfly External unfamiliar): Oh, that's a big commitment. It's only 30 minutes a day. Okay.

[15:56:47] System audio (Janna - Superfly External unfamiliar): Notice I said Michael like your mom.

[15:56:47] Microphone: Yeah, it's good. It'll be good.

[15:56:54] System audio (Janna - Superfly External unfamiliar): Okay.

[15:57:03] System audio: Okay.

[15:57:05] System audio (Janna - Superfly External unfamiliar): Well, you know what, I'm, I, I can devote a half an hour a day.

[15:57:09] System audio (Janna - Superfly External unfamiliar): Because this is going to be a game changer for me.

[15:57:14] Microphone: Let's open a new chat and get it working on this.

[15:57:20] System audio (Janna - Superfly External unfamiliar): Like

[15:57:20] System audio (Janna - Superfly External unfamiliar): right now?

[15:57:21] Microphone: Mm-hmm.

[15:57:27] Microphone: If you want.

[15:57:35] System audio (Janna - Superfly External unfamiliar): So it

[15:57:36] System audio (Janna - Superfly External unfamiliar): can have multiple.

[15:57:38] System audio (Janna - Superfly External unfamiliar): How do I see all the chats?

[15:57:39] Microphone: Bottom left or mid-left, you can kind of see the one it's working on is going to be a flashing gray.

[15:57:45] Microphone: Uh, circle and the InDesign template automation down a little bit, or it says InDesign template automation.

[15:57:54] Microphone: Right there. Yep. And then when it is asking for your attention, it'll actually turn to a blue circle.

[15:58:02] System audio (Janna - Superfly External unfamiliar): Oh, so this, your circle on the left, so it says idle.

[15:58:05] Microphone: Yeah. Oh, it might have just finished then as we were walking away from it.

[15:58:09] Microphone: Look at that.

[15:58:10] System audio (Janna - Superfly External unfamiliar): Okay.

[15:58:12] System audio (Janna - Superfly External unfamiliar): Okay, I've redone the workbook so it contains only what's in your Excel file. Yes.

[15:58:17] System audio (Janna - Superfly External unfamiliar): It shows all 197 products.

[15:58:20] Microphone: There we go. And, and then ask it to make that as an InDesign file.

[15:58:26] System audio (Janna - Superfly External unfamiliar): Well, let me just look at it.

[15:58:26] Microphone: Fun.

[15:58:28] Microphone: Sure.

[15:58:29] System audio (Janna - Superfly External unfamiliar): Because honestly, If, if let's see now, Recents might be there. No, it's not.

[15:58:40] System audio (Janna - Superfly External unfamiliar): Um.

[15:58:57] System audio (Janna - Superfly External unfamiliar): Why don't

[15:58:58] System audio (Janna - Superfly External unfamiliar): I have— didn't I have one that was closed before already?

[15:59:02] Microphone: I think you named it updated. It's the, uh, one at 2:42 today.

[15:59:06] System audio (Janna - Superfly External unfamiliar): Oh yeah, and it was the InDesign I labeled closed. Okay.

[15:59:09] Microphone: Mm-hmm.

[15:59:11] System audio (Janna - Superfly External unfamiliar): Claude.

[15:59:12] System audio (Janna - Superfly External unfamiliar): All right.

[15:59:14] System audio (Janna - Superfly External unfamiliar): So let's open this up.

[15:59:19] System audio (Janna - Superfly External unfamiliar): Yeah, it did it. And this is better for me, Mike. This is perfect because I'm in Excel, very comfortable. InDesign is not for me.

[15:59:26] Microphone: Yep.

[15:59:30] System audio (Janna - Superfly External unfamiliar): And, uh, To print it, it's perfect.

[15:59:36] System audio (Janna - Superfly External unfamiliar): So I can just do a little bit of, a little bit of massaging with the

[15:59:48] System audio (Janna - Superfly External unfamiliar): Yeah,

[15:59:48] System audio (Janna - Superfly External unfamiliar): that's brilliant.

[15:59:55] System audio (Janna - Superfly External unfamiliar): Yeah.

[15:59:57] System audio (Janna - Superfly External unfamiliar): Yeah, so I can just do some massaging with the page breaks and stuff, but this is much easier for me in Excel to be able to do this.

[16:00:00] Microphone: Mm-hmm.

[16:00:08] System audio (Janna - Superfly External unfamiliar): You know, and I can move these columns around.

[16:00:12] System audio (Janna - Superfly External unfamiliar): And then really, this is way better for me than an InDesign document.

[16:00:19] Microphone: In, in design file. Yeah, if you want, you could even ask it to do all that for you.

[16:00:21] System audio (Janna - Superfly External unfamiliar): Yeah.

[16:00:22] System audio (Janna - Superfly External unfamiliar): Yeah.

[16:00:25] Microphone: You'd say, I'd like to keep this in Excel, but I would like it to kind of be closer to how the InDesign file looked.

[16:00:32] Microphone: Can you help me with that?

[16:00:36] System audio (Janna - Superfly External unfamiliar): So.

[16:00:39] System audio (Janna - Superfly External unfamiliar): Okay, well, because what I, what I'm asking it to do would be to minimize the number of pages.

[16:00:50] Microphone: Mm-hmm.

[16:00:51] System audio (Janna - Superfly External unfamiliar): By Like, if I— if we go to

[16:01:01] Microphone: Margin management and bleed over. Yeah.

[16:01:03] System audio (Janna - Superfly External unfamiliar): Uh, just a second, I can view.

[16:01:08] System audio (Janna - Superfly External unfamiliar): Page break preview. So right now it is, it is breaking the pages at every section.

[16:01:17] Microphone: Mm-hmm.

[16:01:18] System audio (Janna - Superfly External unfamiliar): But hang on, view, let's just go to normal.

[16:01:27] Microphone: Oh dear.

[16:01:32] System audio (Janna - Superfly External unfamiliar): Like,

[16:01:32] System audio (Janna - Superfly External unfamiliar): it probably— this whole section probably doesn't fit here.

[16:01:38] Microphone: Okay.

[16:01:38] System audio (Janna - Superfly External unfamiliar): But it could wrap to the next page and smaller margins.

[16:01:39] Microphone: Yeah.

[16:01:42] System audio (Janna - Superfly External unfamiliar): To get it— well, I could just ask it to print on 4 pages.

[16:01:45] Microphone: Yeah. Say, hey, I'd like— there's a lot of white space.

[16:01:48] Microphone: Can you try and keep the— can you condense it a bit or keeping the text size? Nice. You got to give it, got to give it praise. You got to say, thank you, this is great, you're doing great work. Please don't take over when, when Skynet goes live. Um, please remember me, I was very kind when Skynet goes live. Yeah.

[16:02:07] System audio (Janna - Superfly External unfamiliar): Yep.

[16:02:08] System audio (Janna - Superfly External unfamiliar): Yep, this looks great.

[16:02:17] System audio (Janna - Superfly External unfamiliar): I'd like.

[16:02:18] System audio (Janna - Superfly External unfamiliar): To the moon.

[16:02:21] System audio (Janna - Superfly External unfamiliar): See.

[16:02:23] System audio (Janna - Superfly External unfamiliar): Makes sense.

[16:02:25] System audio (Janna - Superfly External unfamiliar): White space.

[16:02:26] System audio (Janna - Superfly External unfamiliar): And get the documents.

[16:02:30] System audio (Janna - Superfly External unfamiliar): Down we go.

[16:02:32] System audio (Janna - Superfly External unfamiliar): Only 4 pages.

[16:02:35] System audio (Janna - Superfly External unfamiliar): The sections.

[16:02:39] System audio (Janna - Superfly External unfamiliar): Can wrap.

[16:02:42] System audio (Janna - Superfly External unfamiliar): Over.

[16:02:44] System audio (Janna - Superfly External unfamiliar): Got him.

[16:02:46] System audio (Janna - Superfly External unfamiliar): Page.

[16:02:51] System audio (Janna - Superfly External unfamiliar): By repeating.

[16:02:53] System audio (Janna - Superfly External unfamiliar): The section.

[16:02:57] Microphone: Yeah, perfect.

[16:03:04] Microphone: And again, it's going to do it in a minute. So if you need to just iterate on it, you know, your prompt doesn't have to be perfect.

[16:03:12] Microphone: The one thing I would suggest though, as you're working through this, is to try and like, if I were to ask you to do this task again, what prompt should I give you in the future? And then start, start keeping those prompts.

[16:03:29] Microphone: Because you want to— it'll help you move faster going forward.

[16:03:33] System audio (Janna - Superfly External unfamiliar): And when

[16:03:34] System audio (Janna - Superfly External unfamiliar): you say start keeping those prompts, what you're saying is, is that this is a prompt. Can you format the spreadsheet to look like the InDesign file? That's a prompt.

[16:03:43] Microphone: Yes. Yeah, it's a chat. It's a message. The reason I use prompt is It's a little bit of an older term, again, like a year ago, but there used to be these like large prompts. You'd give a really detailed, like a page-long prompt.

[16:03:58] System audio: Yep.

[16:04:02] Microphone: Which is a set of messages and commands and chats.

[16:04:05] System audio (Janna - Superfly External unfamiliar): Yep.

[16:04:06] Microphone: And it would just do a thing.

[16:04:10] Microphone: Like now this is very conversational, but if you want to start getting like really efficient, giving it a task and then In a file.

[16:04:21] Microphone: And then you go and do something else because right now you're still doing tasks in series.

[16:04:28] Microphone: Right. That doesn't necessarily— it saves you time, but it isn't able— you're not able to complete more tasks at the same time. That's the way my brain works.

[16:04:39] Microphone: Um, yes.

[16:04:39] System audio (Janna - Superfly External unfamiliar): Yeah, because I'm waiting. I'm, I'm not, I'm not walking away and just come back when I'm done. It's like not, it's like, you know, it's, it's not like turning on the dishwasher and walking away and you have clean dishes.

[16:04:51] Microphone: Yeah, yeah, no, it's— and that's a, that's a great analogy. I like that one a lot. I might, might use that.

[16:04:56] System audio (Janna - Superfly External unfamiliar): You're welcome.

[16:04:59] Microphone: Oh.

[16:05:01] Microphone: I might have to break up a domestic here. What's going on?

[16:05:04] System audio (Janna - Superfly External unfamiliar): Okay, no, you know

[16:05:05] System audio (Janna - Superfly External unfamiliar): what, this is fine. And do you want— we can just call it at an hour today if that's okay with you. I mean, if you need to go, that's totally fine.

[16:05:13] System audio (Janna - Superfly External unfamiliar): Let's just have a quick look at this and then we can both go yay.

[16:05:18] System audio (Janna - Superfly External unfamiliar): Um, where did, where did I put it? That's part of the problem.

[16:05:36] System audio (Janna - Superfly External unfamiliar): Okay.

[16:05:38] System audio (Janna - Superfly External unfamiliar): 8 pages. Well, that didn't work.

[16:05:39] Microphone: Did not work. Nope.

[16:05:42] Microphone: But is it— is the font bigger.

[16:05:45] System audio (Janna - Superfly External unfamiliar): This is fine.

[16:05:47] Microphone: Yeah.

[16:05:47] System audio (Janna - Superfly External unfamiliar): Yeah, no, you know what? It— I can just, I can just get the margins down because what it is, it's down to 4 pages, but it wrapped the last column.

[16:05:57] Microphone: Mm-hmm.

[16:05:58] System audio (Janna - Superfly External unfamiliar): So if, if I just went to custom margins.

[16:06:03] System audio (Janna - Superfly External unfamiliar): And I get rid of this 0.5 and 0.5.

[16:06:08] System audio (Janna - Superfly External unfamiliar): Then it's at 4 pages.

[16:06:10] Microphone: Okay, fair enough.

[16:06:11] System audio (Janna - Superfly External unfamiliar): Checkup.

[16:06:13] System audio (Janna - Superfly External unfamiliar): And look, it even put the word continued.

[16:06:14] Microphone: Uh, that's wonderful. I do want to get that scheduled task set up before, before we call it a day though. I, uh,

[16:06:23] System audio (Janna - Superfly External unfamiliar): Okay, do you

[16:06:24] System audio (Janna - Superfly External unfamiliar): need to go take care of children?

[16:06:26] Microphone: I should— they're about to eat each other.

[16:06:27] System audio (Janna - Superfly External unfamiliar): Okay.

[16:06:29] System audio (Janna - Superfly External unfamiliar): Okay, so just, um, I'm gonna— yeah, I'm, I'm here, uh, or you want me just to

[16:06:36] Microphone: Can we do that scheduled? Yeah, let's just try it.

[16:06:39] System audio (Janna - Superfly External unfamiliar): You just want me to do that and then we're done?

[16:06:40] Microphone: Yeah.

[16:06:41] Microphone: Yeah, I think so, if that's okay with you.

[16:06:42] System audio (Janna - Superfly External unfamiliar): Okay.

[16:06:43] System audio (Janna - Superfly External unfamiliar): Okay.

[16:06:44] System audio (Janna - Superfly External unfamiliar): Yeah, species data extraction.

[16:06:46] Microphone: So just a new chat.

[16:06:49] System audio (Janna - Superfly External unfamiliar): Excel toggle.

[16:06:50] System audio (Janna - Superfly External unfamiliar): New chat, new.

[16:06:50] Microphone: New chat.

[16:06:52] System audio (Janna - Superfly External unfamiliar): And let me find your— my task window.

[16:07:00] System audio (Janna - Superfly External unfamiliar): Do I need to go

[16:07:01] System audio (Janna - Superfly External unfamiliar): back and thank it for doing that?

[16:07:03] Microphone: I'll leave that with you.

[16:07:05] System audio (Janna - Superfly External unfamiliar): Okay.

[16:07:07] System audio (Janna - Superfly External unfamiliar): Um, I just got that. I can ask him.

[16:07:26] Microphone: How do you feel about that? How do you feel about that?

[16:07:26] System audio (Janna - Superfly External unfamiliar): Okay.

[16:07:29] System audio (Janna - Superfly External unfamiliar): Um.

[16:07:34] System audio (Janna - Superfly External unfamiliar): So, but

[16:07:35] System audio (Janna - Superfly External unfamiliar): if I didn't know this part.

[16:07:38] Microphone: That's a hack. That's, that's a pretty powerful thing because it, it's, it's trying not to be inconvenient to you.

[16:07:39] System audio (Janna - Superfly External unfamiliar): Hello?

[16:07:48] Microphone: So getting it to ask you as many questions and asking you about yourself is I think it's

[16:07:55] System audio (Janna - Superfly External unfamiliar): But what if I don't

[16:07:56] System audio (Janna - Superfly External unfamiliar): want to answer them? Mike, you know me. I'm like wanting to— I don't want to give all this information. I mean, I know it's helping me and I know I just like, it just like, I would never ever say this to a human.

[16:08:08] Microphone: No, that's fair.

[16:08:08] System audio (Janna - Superfly External unfamiliar): I would just say, you know,

[16:08:10] Microphone: But you might, but you might say to a human, this is how I communicate.

[16:08:17] Microphone: Like, here's my communication style, or

[16:08:19] System audio (Janna - Superfly External unfamiliar): It was, it

[16:08:20] System audio (Janna - Superfly External unfamiliar): was, it was Shift+Enter, right?

[16:08:23] Microphone: Yes. Yep.

[16:08:23] System audio (Janna - Superfly External unfamiliar): To go to a new line.

[16:08:25] System audio (Janna - Superfly External unfamiliar): Um, what do you need? I'm just not gonna tell it to ask me as many questions. What do you need? From me.

[16:08:37] System audio (Janna - Superfly External unfamiliar): To.

[16:08:39] System audio (Janna - Superfly External unfamiliar): Design.

[16:08:42] System audio (Janna - Superfly External unfamiliar): A.

[16:08:45] System audio (Janna - Superfly External unfamiliar): Course.

[16:08:46] Microphone: So

[16:08:46] System audio (Janna - Superfly External unfamiliar): From me, what do you need?

[16:08:51] Microphone: Can I suggest you get it to ask you those questions one at a time?

[16:08:56] System audio (Janna - Superfly External unfamiliar): What do you need

[16:08:57] System audio (Janna - Superfly External unfamiliar): designed first for me? New.

[16:09:05] System audio (Janna - Superfly External unfamiliar): You need design, so please.

[16:09:07] System audio (Janna - Superfly External unfamiliar): I'm sorry.

[16:09:09] System audio (Janna - Superfly External unfamiliar): Nice chance.

[16:09:13] System audio (Janna - Superfly External unfamiliar): Yeah, that's fine.

[16:09:15] Microphone: So the reason I say that is because every time it asks a question, it'll think.

[16:09:22] System audio (Janna - Superfly External unfamiliar): It'll

[16:09:22] System audio (Janna - Superfly External unfamiliar): process that answer and formulate the next question based on the previous answer.

[16:09:26] Microphone: Rather than giving you a list of 15 questions that you just have to like get overwhelmed with. That was something I really struggled with. Getting it to ask one at a time is easier for my brain and a lot of people have also, yeah said that it helps a lot. So.

[16:09:30] System audio (Janna - Superfly External unfamiliar): Yeah.

[16:09:40] System audio (Janna - Superfly External unfamiliar): For

[16:09:41] System audio (Janna - Superfly External unfamiliar): sure.

[16:09:42] System audio (Janna - Superfly External unfamiliar): What can you tell me about your movie? From me.

[16:09:49] System audio (Janna - Superfly External unfamiliar): To design course.

[16:09:51] System audio (Janna - Superfly External unfamiliar): I'm moving also because that's the question from the time.

[16:09:59] System audio (Janna - Superfly External unfamiliar): Then I'm gonna save this part until after.

[16:10:03] Microphone: Are you sure?

[16:10:05] System audio (Janna - Superfly External unfamiliar): Mm-hmm.

[16:10:06] System audio (Janna - Superfly External unfamiliar): Okay, fine.

[16:10:09] System audio (Janna - Superfly External unfamiliar): I see now what you mean.

[16:10:14] System audio (Janna - Superfly External unfamiliar): And you Set of recurring scheduled tasks for each day.

[16:10:22] System audio (Janna - Superfly External unfamiliar): Where's the scheduled task going to be? I don't want it in my calendar.

[16:10:25] Microphone: It's not. It's going to be inside Claude. So on the left-hand side, 4th from the top is Scheduled. And you'll be able to see scheduled things. So for me, I set up a scheduled task to open a browser, my Chrome browser, and look for deals on DeWalt batteries because I'm trying to buy batteries, but I don't want to pay full price. So it goes to Home Depot and Canadian Tire and whatnot and looks for a deal.

[16:10:27] System audio (Janna - Superfly External unfamiliar): Okay.

[16:10:31] System audio (Janna - Superfly External unfamiliar): Got it.

[16:10:46] System audio: Okay.

[16:10:53] Microphone: I do have it reading my email every morning, and it gives me a morning brief and just says, hey, Mike, here's what you got to deal with. And it looks at my calendar and says, hey, you got to— you should spend a half hour before your call with Jana doing some prep.

[16:11:09] Microphone: And then I ask it to make a calendar event.

[16:11:13] Microphone: It does that for me. So just some examples of scheduled tasks. You could have it download. I don't know, like if there's any automated reports coming from Sage, but you could have it ingest those Excel sheets. I have it connected to my QuickBooks where it actually every Monday it sends me a report.

[16:11:34] Microphone: Of accounts receivable and just says, hey, here's where your AR is at. Here's example emails.

[16:11:41] Microphone: If you want to harass people for accounts receivable.

[16:11:45] System audio (Janna - Superfly External unfamiliar): Got it.

[16:11:46] Microphone: So yeah.

[16:11:47] System audio (Janna - Superfly External unfamiliar): So I think Tasks.

[16:11:54] System audio (Janna - Superfly External unfamiliar): Because

[16:11:55] System audio (Janna - Superfly External unfamiliar): some

[16:11:56] System audio (Janna - Superfly External unfamiliar): days I might want to work more than 30. So I guess what I would ask it to lay it out. Once you have what you need, can you

[16:11:57] Microphone: Then just ask it.

[16:12:02] Microphone: Just it.

[16:12:07] System audio (Janna - Superfly External unfamiliar): lay out

[16:12:09] Microphone: Build the process for your 90%.

[16:12:13] Microphone: And then if you have more energy, just say, I have more energy. What's the next, what's the next lesson? But do it in that

[16:12:22] System audio (Janna - Superfly External unfamiliar): So as opposed

[16:12:23] System audio (Janna - Superfly External unfamiliar): to, as opposed to having it set up a month's worth of lessons and I can just work them through at my own speed?

[16:12:30] Microphone: I, in my— I learn by being prompted.

[16:12:35] Microphone: I learn.

[16:12:37] Microphone: That unless I'm getting prompted or I have a deadline, my learning style is that I will not prioritize things.

[16:12:47] Microphone: That is what I

[16:12:47] System audio (Janna - Superfly External unfamiliar): How does this, how

[16:12:48] System audio (Janna - Superfly External unfamiliar): does this prompt you? Does it send you a reminder? Like, how do you know when you have to do something when there's a new lesson?

[16:12:54] Microphone: I, I have, I have Claude open 24/7, so it just shows up as a blue circle that I have to deal with. It can email you if you want.

[16:12:59] System audio (Janna - Superfly External unfamiliar): I see.

[16:13:05] Microphone: Um, But I, I would recommend build the process for your 90% and then handle the exceptions from there.

[16:13:22] System audio (Janna - Superfly External unfamiliar): Okay, so

[16:13:23] System audio (Janna - Superfly External unfamiliar): you're saying just do this and then I can say change it if I want to work more or less or whatever?

[16:13:27] Microphone: Exactly.

[16:13:30] System audio (Janna - Superfly External unfamiliar): Okay.

[16:13:44] System audio: Okay, Mike.

[16:13:46] Microphone: There we go.

[16:13:48] System audio (Janna - Superfly External unfamiliar): Um.

[16:13:52] Microphone: And you see the way it's asking you questions in the app.

[16:13:57] System audio (Janna - Superfly External unfamiliar): Yes.

[16:13:57] Microphone: It's not going to ask you to type it. It's saying this is This is, uh, it's a lot easier when you ask it to ask you those questions one at a time. It can, it can handle it just very, uh, Ad hoc. So you don't have to answer them right now. You can go— let's, let's go and click on your InDesign template automation task on the left.

[16:14:20] Microphone: And now go up one to your Learning Claude Effectively, and you can kind of see those questions are back waiting for you.

[16:14:28] Microphone: On the left-hand side. So you can switch between tasks. It's okay. There's also the 3 dots on the far right of that gray bar that you're highlighted right now where you can mark a conversation unread.

[16:14:31] System audio: Okay.

[16:14:38] System audio (Janna - Superfly External unfamiliar): Yes.

[16:14:41] System audio (Janna - Superfly External unfamiliar): Got it.

[16:14:41] Microphone: Uh, Where did that go? Why don't you see Did they change something on me? Okay, I'll figure out why you don't see Markers unread.

[16:15:05] Microphone: Because you should.

[16:15:10] System audio: No problem.

[16:15:11] Microphone: Okay.

[16:15:12] Microphone: Yeah, I don't know why. Oh, let me, let me figure that out.

[16:15:12] System audio (Janna - Superfly External unfamiliar): Okay, okay, so, um, we're on for next week, same time. This time works for you?

[16:15:19] Microphone: Yeah, definitely. I am, uh, I am bacheloring it next week, so I am, uh, I have all the time in the world. If you want to do longer, you let me know.

[16:15:21] System audio (Janna - Superfly External unfamiliar): Okay.

[16:15:28] System audio: Okay.

[16:15:29] Microphone: And we'll go from there.

[16:15:30] System audio (Janna - Superfly External unfamiliar): Um, okay, and I will, um, yeah, thank you, and if anything else comes up between now and then, I'll let you know, but otherwise, I think, uh, I think we're good. And maybe I'll know more by next week because the next thing I want to look at was, is how to use Photoshop because I uploaded a picture into Shopify But it's not formatted the same as all the other pictures that you formatted, so I couldn't, I couldn't, uh, I couldn't post it.

[16:16:03] Microphone: Okay.

[16:16:03] System audio (Janna - Superfly External unfamiliar): So that would be if you want to just make a note of that for next time, that we— that would be how to match the formatting.

[16:16:15] System audio (Janna - Superfly External unfamiliar): In our Shopify website for images.

[16:16:17] Microphone: I would ask Claude to do that in the future.

[16:16:19] System audio (Janna - Superfly External unfamiliar): Well, we can— that's what I mean. Yeah, we can do that together.

[16:16:21] Microphone: Yeah, cool. Perfect. It's on the list.

[16:16:23] System audio (Janna - Superfly External unfamiliar): Yep, great.

[16:16:25] System audio (Janna - Superfly External unfamiliar): Thank you, Mike. Look forward to it. Thanks again for this opportunity to work with you. I really appreciate it.

[16:16:25] Microphone: Yeah, you're welcome. We'll, uh, we'll chat with you later.

[16:16:30] Microphone: All right.

[16:16:32] Microphone: You're welcome. I'm excited. And, uh, yeah, should be good. Oh, well, before I forget, I did mention to Morgan, um, that you and I chatted and Um, just about AI and that, um, what did I say?

[16:16:35] System audio (Janna - Superfly External unfamiliar): Yeah, it's, it's great.

[16:16:39] System audio (Janna - Superfly External unfamiliar): It's really great. Okay.

[16:16:52] Microphone: That you were having fun with it. And so he might be reaching out with you just to chat about if you're going to look at hooking up to your email and stuff like that, some of the things that from a security perspective that you should do, just FYI.

[16:17:07] System audio (Janna - Superfly External unfamiliar): Yeah,

[16:17:07] System audio (Janna - Superfly External unfamiliar): no problem.

[16:17:09] Microphone: So.

[16:17:09] System audio (Janna - Superfly External unfamiliar): Just FYI, I did reach out to Jeff and asked him to set up a call and I didn't hear back.

[16:17:12] Microphone: Perfect.

[16:17:16] Microphone: Okay.

[16:17:17] System audio (Janna - Superfly External unfamiliar): So I'm not following up. I don't want you to follow up. I don't— I'm just letting you know that I did reach out to him after you left and said, let's set up a call for next, next Friday, which was last And so I just kind of left it.

[16:17:29] Microphone: Okay.

[16:17:35] Microphone: Yeah.

[16:17:36] System audio (Janna - Superfly External unfamiliar): Again, it's kind of on them.

[16:17:37] Microphone: 100%. I like it.

[16:17:38] System audio (Janna - Superfly External unfamiliar): Yeah.

[16:17:40] System audio (Janna - Superfly External unfamiliar): But I'm being responsible and, uh, oh, we didn't talk about how to respond to those guys.

[16:17:41] Microphone: Yep.

[16:17:46] System audio (Janna - Superfly External unfamiliar): Um, I, I don't think they're the right partner for us.

[16:17:48] Microphone: Yeah.

[16:17:50] System audio (Janna - Superfly External unfamiliar): Um,

[16:17:50] Microphone: Let's leave it for now. I'll send an email saying I think we're pausing our search, but we'll, we'll keep their resume on the, on the in file for the future.

[16:17:55] System audio (Janna - Superfly External unfamiliar): Yep.

[16:18:00] System audio (Janna - Superfly External unfamiliar): Yeah, like we're just, we're pausing our search for now, but we'll keep their information and reach out if, you know, when or whenever it— yeah, okay, yeah, that would be Great, because they're just so not thorough. The questions that you asked.

[16:18:01] Microphone: So.

[16:18:09] Microphone: Yep.

[16:18:18] System audio (Janna - Superfly External unfamiliar): And the mistakes that were in that document was just like, no way.

[16:18:22] Microphone: Yeah.

[16:18:23] System audio (Janna - Superfly External unfamiliar): No way.

[16:18:23] Microphone: Yep. That's fair.

[16:18:24] System audio (Janna - Superfly External unfamiliar): Yeah.

[16:18:25] System audio (Janna - Superfly External unfamiliar): Okay, thank you for your follow-up.

[16:18:27] Microphone: You're welcome. We'll, uh, we'll chat with you later. All right. Thanks, Jana. So bye for now.

[16:18:29] System audio (Janna - Superfly External unfamiliar): Talk to you next week.

[16:18:31] System audio (Janna - Superfly External unfamiliar): Okay, I'll let you know what I've learned. Okay, bye.

[16:18:36] System audio (Janna - Superfly External unfamiliar): Bye-bye.

<!-- granola:end -->

## Follow-up

