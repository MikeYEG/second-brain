---
type: meeting
date: 2026-11-25
time: "15:00"
attendees: ["Mike Alexander", "Janna - Superfly"]
project: 
source: granola
granola_id: 75701e8f-29ec-45cf-8621-ad895b2e4aa8
granola_url: https://notes.granola.ai/d/75701e8f-29ec-45cf-8621-ad895b2e4aa8?utm_source=mcp
granola_updated: 2026-11-25T16:49:43.552-06:00
updated: 2026-11-26
tags: [meeting]
---
# Mike & Janna - Weekly Monday Session

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-11-25 15:00 · [open in Granola](https://notes.granola.ai/d/75701e8f-29ec-45cf-8621-ad895b2e4aa8?utm_source=mcp)
> **Attendees:** Mike Alexander (mike@40two.ca), Janna - Superfly (janna@superfly.fishing)

## Summary

### GoDaddy Domain Renewal (Context)

- Lost \~3 hours to GoDaddy verification issues: two-step auth, no picture ID (license surrendered for renewal), ultimately required a transfer
- Domain renewed for 5 years; receipt in hand
- Still showing as expiring Nov 27, normal for GoDaddy to wait until the last day to update

### Accurate IT Contract

- Contract received: nothing written about upgrades or forced changes
- Morgan confirmed: onboarding assessment will come with recommendations, but he’ll push to keep them off Janna’s back until after busy season
- Plan: sign it (30-day termination clause), treat as temporary
- Accurate has adopted 40Two’s full stack, so migration will be minimal when the time comes
- If Accurate pressures for anything, move to a less rigid provider
- Once cloud migration is planned, can go to tender as a completely different scope than the September ask

### Fly Buying Calc Walkthrough

- Current sheet: “Fly Buying Calc 2026 for Mike.xlsx,” built by Arlene with ODBC connectors pulling from SQL
  - IPR tab: 134 active finished-goods items (down from \~800); tracks QOH, QSO, YTD, LY, YTD quantity not shipped, average monthly sales, demand forecast
  - Bulk Order Suggestion tab: generates purchase order suggestions by fly code, BOM usage, assortment vs. package demand, and ceiling rounding (e.g., CEILING formula rounding up to multiples of 24)
  - Weighting toggle: 0% sales history / 100% customer forecast vs. 100% sales history / 0% forecast; changes order suggestions significantly
- Fly code structure:
  - Bulk code: fly code + size, no trailing alpha
  - Packaged: ends in P; UPC (discontinued): ends in U; assortment: prefix FLYAST
- Key pain point: one bulk fly used across multiple BOMs (packaged + assortment); packaged items are always first priority, assortments can substitute
- 512 dozen of FLY1009-12 (Nymph-BH Hare’s Ear #12) on order across 4 POs (96 due Jan, balance Feb/Mar); no in-stock date visibility in the current tool
- Sheet is partially broken: deleted rows repopulate on refresh due to ODBC connector; QPO toggle not working correctly in cleaned-up version
- Lost Sales report exists in Crystal Reports (FY2017, 7,001 records filtered to non-UPC = 1,139 records, $8,279.82); partially broken but useful concept
  - Canadian Tire holds orders open as standing orders, so “lost sales” there are often filled on the next batch, making it more of a cash-flow issue than a true lost sale
  - Other distributors: PO expires, no second chance

### Forecasting Module Requirements

- Every column header and KPI needs an i icon explaining where the number comes from
- Min/Max/Reorder Point model: standard ERP approach; Janna hasn’t used it due to cash constraints historically, but ready to adopt it now
- “Time to Reorder” metric: need to analyze and define the formula
- Ordering logic: Superfly batches by vendor (fewer than 10 key vendors); trigger is visual/intuitive today
  - Desired: “I’m ordering from this vendor, what else should I order from them?” ad hoc report
- Suggested cadence: weekly finished-goods shortage report (what to build or buy), with a secondary layer for bulk purchasing
  - Weekly: am I short any packaged fly or assortment?
  - Secondary: do I need to buy bulk to build those?
- Drawer UI: clicking a forecast number slides in a panel showing last 12 months, lead time, open orders, buffer, and recommended order quantity
  - Challenge: drawer needs to aggregate all BOM demand on a single bulk item, not just one-to-one

### Operational Forms Review

- Pick Slip (internal): handwritten quantities, box numbers, master pack math, size grouping; left-column = full fill, right-column circled = partial ship
  - Partial ships require manual invoice adjustment (system defaults to ship-all)
  - Janna sends the pick slip to the customer as a packing list substitute, which she dislikes (shows total value)
- Packing List: should be generated from the invoice, quantities only, no costs; currently does not exist as a separate document
- Invoice: straightforward; spacing/pagination should match the pick slip and packing list line-for-line
- Assembly Order (MO): barcodes lost when exported to PDF; barcode used to scan and post the assembly in FLYNET
  - Bill of materials lists all components and quantities; packager validates UPC against the insert
  - Manual tracking log for MOs sent out for home packaging (assembly number, date, recipient, expected return)
  - Need to be able to bulk print assembly orders
- Purchase Order: no expected arrival date field (vendor dictates timing on OEM production); should include a “need by” date field
- Receiving Slip: generated from Crystal Reports; Sage running as administrator causes folder-path issues preventing printing

### Reports Module

- Lost Sales: lost revenue on unfilled customer sales orders before the PO expired; report exists but is broken/outdated
- Unique QR code per document and report for quick lookups from a phone or tablet
- Standardized table layout and spacing across all documents to make comparison easy

### Data and System Notes

- MCP connection planned: natural language interface to Claude to update BOMs, pricing, etc. (e.g., “add 5% to every item for 2027”)
- Ivan’s workflow has shifted from writing code to writing specs and letting agents execute
- Sage permission issue: runs as administrator, which creates a different folder context and blocks some functions; temporary workaround for now
- BarTender label files located at S:\\SUPERFLY\\Resources\\Labels\\Bartender Labels\\Label Formats (539 files, \~152 MB); goal is to ingest these and eventually replace BarTender

### Next Steps

- **Send fly buying calc, completed MO, and BarTender label samples to Mike** (Janna)

  Send the cleaned-up "Fly Buying Calc 2026 for Mike.xlsx," a scanned completed assembly order, and a sample of active BarTender label files (zip and email).
- **Request a copy of the Superfly SQL database from Janna/Morgan** (Mike)

  Needed to build a discovery script, plan the data migration, and show Janna real data in the mock-ups.
- **Email Janna on Friday 27th November with a progress update and pre-holiday goals** (Mike)

  Two Wednesdays left before the holiday break; agree on what to accomplish before then.
- **Call new accountant about software** (Janna)

  On Janna's list for Thursday 26th November.
- **Continue mock-up work and schedule a review session** (Mike)

  Build out skeleton UI, then iterate together on layout and formatting before locking in form styles.

## My notes

Forcasting module:

- Every column header and KPI needs an i icon that can be clicked on to explain where that number comes from
- Min/Max/Reorder forecasting
- Need to analyze when the "Time to Reorder" metric
  - Need to review what the formula is
- "I'm going to be ordering this from this vendor, what else should I order from them?"
- 

Reports Module

- Lost sales - Lost revenue before the Purchase Order expired

Pick Slip - Internal Picking Slip for picking and packing

Packing List - Based on the invoice and what was packed

Standardized table layout and spacing, making it easy to compare

Unique QR code per document and report, allowing for quicker lookups from a phone/tablet

Need to be able to bulk print assembly orders

## Transcript

[15:06:09] System audio (Accounting Superfly External unfamiliar): Can you hear me now?

[15:06:10] System audio (Accounting Superfly External unfamiliar): Can you hear me now?

[15:06:08] Microphone: I Hi. Can't hear you. Uh-oh. Testing. Testing. This is a test.

[15:06:13] System audio (Accounting Superfly External unfamiliar): Oh, but I can't hear you. Hang on.

[15:06:16] System audio (Accounting Superfly External unfamiliar): Let's try this.

[15:06:21] System audio (Accounting Superfly External unfamiliar): Nope. Still can't hear you.

[15:06:24] Microphone: Testing. Testing.

[15:06:27] System audio (Accounting Superfly External unfamiliar): No audio device is installed. Yes. There is an audio device

[15:06:30] System audio (Accounting Superfly External unfamiliar): installed... Device installed.

[15:06:30] Microphone: Testing. Testing.

[15:06:32] Microphone: Yeah.

[15:06:34] System audio (Accounting Superfly External unfamiliar): Okay. So let me go back.

[15:06:49] System audio (Accounting Superfly External unfamiliar): So I just

[15:06:49] System audio (Accounting Superfly External unfamiliar): muted you, and now I'm trying to unmute you.

[15:06:52] System audio (Accounting Superfly External unfamiliar): And that didn't work.

[15:06:52] Microphone: Testing

[15:06:54] System audio (Accounting Superfly External unfamiliar): Nope.

[15:06:53] Microphone: Testing. Testing.

[15:06:58] System audio (Accounting Superfly External unfamiliar): Okay.

[15:07:02] System audio (Accounting Superfly External unfamiliar): I'm at the accounting computer.

[15:07:07] System audio (Accounting Superfly External unfamiliar): I'm gonna hang up and rejoin, and then I can test before I start.

[15:16:27] Microphone: So let's pause.

[15:16:30] System audio (Accounting Superfly External unfamiliar): I can I can hear you? Now you can hear me.

[15:16:30] Microphone: Positive. Yay.

[15:16:34] System audio (Accounting Superfly External unfamiliar): Oh my gosh.

[15:16:34] Microphone: All good. All good.

[15:16:35] System audio (Accounting Superfly External unfamiliar): Sorry about that.

[15:16:42] System audio (Accounting Superfly External unfamiliar): Yeah.

[15:16:43] System audio (Accounting Superfly External unfamiliar): Yesterday, my day went quite sideways with the whole GoDaddy thing.

[15:16:50] System audio (Accounting Superfly External unfamiliar): And and all for nothing.

[15:16:55] System audio (Accounting Superfly External unfamiliar): Because it was a simple anyway, it's very frustrating.

[15:16:59] Microphone: I'm sorry?

[15:17:04] System audio (Accounting Superfly External unfamiliar): Well, what happened was they couldn't figure out... We couldn't figure out who the authorization went to.

[15:17:11] System audio (Accounting Superfly External unfamiliar): The verification, and it was

[15:17:10] Microphone: Yep.

[15:17:14] System audio (Accounting Superfly External unfamiliar): two step. And so they wouldn't let me do anything, and then I had to do a transfer. But then needed government ID, and I relinquished my driver's license for renewal, so I didn't have picture ID.

[15:17:25] System audio (Accounting Superfly External unfamiliar): I mean, it was just... It's about three hours of my time.

[15:17:28] Microphone: Oh, no.

[15:17:29] System audio (Accounting Superfly External unfamiliar): All for Carter to have had it sitting right there in their account.

[15:17:35] System audio (Accounting Superfly External unfamiliar): Got it.

[15:17:35] System audio (Accounting Superfly External unfamiliar): Right between

[15:17:36] System audio (Accounting Superfly External unfamiliar): the eyes. Shoot to kill.

[15:17:39] System audio (Accounting Superfly External unfamiliar): Anyway, Morgan apologize.

[15:17:43] Microphone: I hope so. Yep. That's

[15:17:44] System audio (Accounting Superfly External unfamiliar): Get ready. Yeah. They'll be with you shortly. Yeah. Anyway, I sorry to... I shouldn't have dumped, but any... Oh, you know, yes, was a brutal day. I didn't get my stuff to you because, again, I lost

[15:17:55] Microphone: Yeah.

[15:17:56] System audio (Accounting Superfly External unfamiliar): a whole bunch of time.

[15:17:57] Microphone: It's okay.

[15:17:57] System audio (Accounting Superfly External unfamiliar): The other thing that's... So I did renew it for five years, and I did get a receipt.

[15:18:02] Microphone: Okay.

[15:18:02] System audio (Accounting Superfly External unfamiliar): But it's still showing when I sign on today. It's... Well, we've now... It's in my account because we transferred it.

[15:18:07] Microphone: Mhmm.

[15:18:08] System audio (Accounting Superfly External unfamiliar): But it's still showing that it expires.

[15:18:12] System audio (Accounting Superfly External unfamiliar): The twenty seventh. Does it take time for it to

[15:18:15] Microphone: Yes. Yeah. They normally, like, wait until the last

[15:18:15] System audio (Accounting Superfly External unfamiliar): kinda okay.

[15:18:18] Microphone: Kinda day.

[15:18:19] System audio (Accounting Superfly External unfamiliar): Overclock says it's time to kill

[15:18:19] Microphone: And then yeah, it's it's a it's an archaic

[15:18:22] System audio: I'm

[15:18:24] Microphone: Process.

[15:18:25] System audio (Accounting Superfly External unfamiliar): I'm

[15:18:25] System audio (Accounting Superfly External unfamiliar): gonna kill you all. Okay. That's fine as long as... I mean, I have the receipt.

[15:18:26] Microphone: So

[15:18:29] System audio (Accounting Superfly External unfamiliar): Because yesterday, I kind of panicked. I'm like, oh my god. What if I lose the domain? And then I have to redo all my packaging, and then we have to oh, man. It was just... It was stupid. My anxiety is at this it is right now, and it was like that. I just didn't need that anyhow. We got it.

[15:18:45] Microphone: Yeah. That's not not positive. Not an yeah.

[15:18:47] System audio (Accounting Superfly External unfamiliar): Well... And then and then I called ICBC, and they said that they mailed it out over a month ago. And then I thought, oh my god. My driver's license has been stolen.

[15:18:58] System audio (Accounting Superfly External unfamiliar): Just... It was a bad all of It was a bad day. I wish I drank because I really could've used a drink yesterday afterwards. Position so it can land.

[15:19:04] Microphone: There. There.

[15:19:07] System audio (Accounting Superfly External unfamiliar): Anyhow, it's, it's done.

[15:19:10] System audio (Accounting Superfly External unfamiliar): Oh, yeah. Now end before we get into our stuff. So I did get the

[15:19:14] Microphone: K.

[15:19:15] System audio (Accounting Superfly External unfamiliar): contract from Accurate.

[15:19:18] System audio (Accounting Superfly External unfamiliar): And there is nothing written in it about upgrading or anything. I mean, Morgan did say that I can expect they're gonna you know, as part of the onboarding process,

[15:19:28] Microphone: Yes.

[15:19:30] System audio (Accounting Superfly External unfamiliar): they're gonna an assessment, and they're gonna make recommendations, and they're gonna say that they're not gonna support us.

[15:19:35] System audio (Accounting Superfly External unfamiliar): Because of blah blah blah blah blah blah. But in the meantime, I'm okay with that because it's temporary.

[15:19:42] System audio (Accounting Superfly External unfamiliar): And so I'm just gonna go ahead and sign it. It's a thirty day termination, and yeah,

[15:19:50] Microphone: Yeah.

[15:19:51] Microphone: I I think it makes sense. Even if we can't get flow live, the time they kinda do their process.

[15:20:01] System audio (Accounting Superfly External unfamiliar): Well, based on my experience over the last couple weeks, they can't fucking get anything done. So I I don't think

[15:20:07] Microphone: No.

[15:20:11] System audio (Accounting Superfly External unfamiliar): sorry, Mike.

[15:20:11] Microphone: No. It's it's it's... Honestly, it's just, like, two weeks in a row of like, our the shift's biggest customer texted me last night going, hey, Mike. Can we go for a pint? I need to pick your brain. And I'm just like, yep.

[15:20:29] Microphone: Let's go for a pint. Let's go for lunch. And then, like, even Morgan's sister.

[15:20:35] Microphone: She's, she's a customer, and she's quite frustrated. So in the grand scheme of things, I think it's good right now. Stay with Accurate.

[15:20:45] Microphone: But as soon as they push or pressure you for anything, we'll get you into someone who's less rigid and and actually can sort them... Like, you you call once a month maybe?

[15:20:50] System audio: Well,

[15:20:54] System audio (Accounting Superfly External unfamiliar): for sure.

[15:20:59] System audio (Accounting Superfly External unfamiliar): It's Typically, not even. And it's

[15:20:59] Microphone: Like, like,

[15:21:02] System audio (Accounting Superfly External unfamiliar): usually yeah. I mean, I'm kind of a pretty hands off

[15:21:06] Microphone: Yeah.

[15:21:07] System audio (Accounting Superfly External unfamiliar): client.

[15:21:08] System audio (Accounting Superfly External unfamiliar): You know, we we don't make a lot of changes.

[15:21:12] System audio (Accounting Superfly External unfamiliar): You know, I I think you know, once once we get our plan figured out and what we're doing, going to the cloud and doing all that stuff, I mean, we can... We... Oops. Sorry. I hit my watch.

[15:21:28] System audio (Accounting Superfly External unfamiliar): We can also put it out for tender because it's a completely different request than what we're looking for with the that you and I were looking at you know, in September. You know? Now it's about someone

[15:21:38] Microphone: Yeah.

[15:21:43] System audio (Accounting Superfly External unfamiliar): that can manage you know, all of the stuff that you and I can't do on our own, and it's all current, and there's no legacy issues. And it's a completely different it's a completely different

[15:21:57] Microphone: Beast.

[15:21:59] System audio (Accounting Superfly External unfamiliar): yeah.

[15:21:59] Microphone: Environment. Yep.

[15:22:00] System audio (Accounting Superfly External unfamiliar): Totally. So... Yeah. Okay. So I'll just sign it. I'll get that done. We'll get them off my back.

[15:22:05] System audio (Accounting Superfly External unfamiliar): Tell them you know, there's no priority for us to do anything, and in a Morgan sort of although he said, you know, he's he has a voice, he's not the ultimate voice, but he would do what he could to kinda get them to back off until we're ready.

[15:22:25] Microphone: Yeah.

[15:22:25] System audio (Accounting Superfly External unfamiliar): So

[15:22:27] Microphone: Yeah. He he called me. Was it last night? He's like, what's the deal with Superfly? And I'm like, alright. Well, and I chatted.

[15:22:35] Microphone: Yeah, on Monday, and and we're gonna try and build something fun and exciting for for her. And he's like, okay.

[15:22:43] Microphone: So my feedback to you is just, like, tell them you're in the busy season.

[15:22:48] Microphone: You're affected... Like, so the great thing we've done or we had done at shift, we got accurate to adopt all of our tools.

[15:22:56] Microphone: We, the seven person company or six person company, got the person company to realize all their tools were dated.

[15:23:03] System audio (Accounting Superfly External unfamiliar): So they're using your stuff. Yep.

[15:23:05] Microphone: So all of our... Like, our stack was primo and light and efficient, which is great because then it the migration will be very minimal for them.

[15:23:17] Microphone: Really, it just comes down to supportability.

[15:23:19] Microphone: And if you're like, hey. I call in once a month. Just leave me alone until after my busy season.

[15:23:25] Microphone: I think that's a a completely valid and reasonable ask.

[15:23:32] Microphone: So yeah. So we're on it. We'll, we'll we'll get something built here and yeah.

[15:23:40] System audio (Accounting Superfly External unfamiliar): The Okay.

[15:23:46] System audio (Accounting Superfly External unfamiliar): So what... The things that I had to follow-up with you was the fly buying calc and some of the, PDF

[15:23:55] Microphone: Mhmm.

[15:23:56] System audio (Accounting Superfly External unfamiliar): forms.

[15:23:58] System audio (Accounting Superfly External unfamiliar): And I kinda wanted to walk you through the fly buying calc just because there's some stuff in the background. I kept trying to delete obsolete information and discontinued items, but anytime I refreshed, it kept repopulating them. So Arlene's got something built

[15:24:14] Microphone: Yep.

[15:24:18] System audio (Accounting Superfly External unfamiliar): that yeah.

[15:24:20] Microphone: The ODBC connectors are in the SQL query. Yeah.

[15:24:20] System audio (Accounting Superfly External unfamiliar): I mean, if yeah.

[15:24:23] Microphone: Yep.

[15:24:23] System audio (Accounting Superfly External unfamiliar): I mean in in some reports, she doesn't use the ODBC connector because they're too heavy.

[15:24:31] System audio (Accounting Superfly External unfamiliar): And so that's why we are copying and pasting.

[15:24:33] System audio (Accounting Superfly External unfamiliar): This one, it appears that even though I've deleted the sheets, I've deleted a lot of the stuff I can't get it cleaned up. So but again, just in terms of building a similar tool, this might just you know, AI doesn't care.

[15:24:55] System audio (Accounting Superfly External unfamiliar): How many items or what we're building. It's all the same thing.

[15:24:58] System audio (Accounting Superfly External unfamiliar): So once the process is is understood and established,

[15:25:02] Microphone: Yep.

[15:25:02] System audio (Accounting Superfly External unfamiliar): then it doesn't matter. So, you want me to walk you through the sheet?

[15:25:06] Microphone: Yes, please. That'd be amazing.

[15:25:07] System audio (Accounting Superfly External unfamiliar): K.

[15:25:09] System audio (Accounting Superfly External unfamiliar): So NVV there. Okay. So you can see... So this is so the original sheet, we were buying bulk and UPC flies.

[15:25:25] Microphone: For the GPC,

[15:25:26] System audio (Accounting Superfly External unfamiliar): And so so we had bulk flies that go into multiple... They go into... We package them here.

[15:25:34] Microphone: Mhmm.

[15:25:35] System audio (Accounting Superfly External unfamiliar): We buy them in full dozens. And then when they come here, we break them down into... They either go into single packs or a two pack, or they go into an assortment.

[15:25:45] Microphone: Okay.

[15:25:45] System audio (Accounting Superfly External unfamiliar): And the u... UPC flies were flies that we bought from the factory with individual UPC tags on the actual fly.

[15:25:54] System audio (Accounting Superfly External unfamiliar): And those we we didn't touch. Those just came in and went out the door, and those are what you see in the bulk fly bins at Bass Pro and Cabela's, but that we're not going forward with that business.

[15:26:06] Microphone: Mhmm.

[15:26:08] System audio (Accounting Superfly External unfamiliar): But that's still in here, and part of all the calculations. So basically, the IPR is the inventory position report.

[15:26:18] System audio (Accounting Superfly External unfamiliar): That's this tab here. So I cleaned this up I think these are all active items.

[15:26:25] System audio (Accounting Superfly External unfamiliar): 134.

[15:26:26] System audio (Accounting Superfly External unfamiliar): 134 versus versus, like, 800.

[15:26:29] System audio (Accounting Superfly External unfamiliar): So it's way better.

[15:26:32] System audio (Accounting Superfly External unfamiliar): So this is the item the finished good, the finished item.

[15:26:37] System audio (Accounting Superfly External unfamiliar): And description, the group is... We have now... We just have package and assortments.

[15:26:43] System audio (Accounting Superfly External unfamiliar): We no longer have UPCs on here.

[15:26:48] System audio (Accounting Superfly External unfamiliar): Why we have blanks.

[15:26:50] System audio (Accounting Superfly External unfamiliar): Oh, that's just okay.

[15:26:54] System audio (Accounting Superfly External unfamiliar): That's an assortment.

[15:26:56] System audio (Accounting Superfly External unfamiliar): Do that.

[15:26:59] System audio (Accounting Superfly External unfamiliar): That's an odd one. That one thing. So it tells us the quantity on hand and the quantity on sales order.

[15:27:07] System audio (Accounting Superfly External unfamiliar): And, again, this is finished goods.

[15:27:09] System audio (Accounting Superfly External unfamiliar): That we assemble in house And so there is no quantity on PO here because we don't buy this item in it and completed.

[15:27:21] System audio (Accounting Superfly External unfamiliar): Form.

[15:27:22] System audio (Accounting Superfly External unfamiliar): It gives me my sales history, year to date, last year.

[15:27:28] System audio (Accounting Superfly External unfamiliar): Quantity not shipped.

[15:27:29] System audio (Accounting Superfly External unfamiliar): This includes quantities that are on sales orders, so open orders, as well as orders you know, back orders that have been closed where we shipped less than what was ordered.

[15:27:45] System audio (Accounting Superfly External unfamiliar): Again, lot of these numbers were for my manual calculations.

[15:27:51] System audio (Accounting Superfly External unfamiliar): And a lot of them, I don't even know what they are because they were Arlene's. So you know, we've got some history here.

[15:27:58] System audio (Accounting Superfly External unfamiliar): Basically, it's just a snapshot and we were able to look at forecasts man, based on customer forecast and waiting number above months.

[15:28:14] System audio (Accounting Superfly External unfamiliar): So this is telling us what we need in the next five months, but it is not correct.

[15:28:22] System audio (Accounting Superfly External unfamiliar): Because if we only sold a thousand in the year, I don't know why this is like that. So some some of the some of the math doesn't work This is kind of a little bit of a broken sheet.

[15:28:32] System audio (Accounting Superfly External unfamiliar): But this is a snapshot of the finished goods And then the trend is also in here.

[15:28:42] System audio (Accounting Superfly External unfamiliar): But all of this feeds into this bulk order suggestion sheet. So this is what we use to generate a purchase order.

[15:28:50] System audio (Accounting Superfly External unfamiliar): So this is telling us of, you know, all the flies that we list in bulk and how many bill of materials it's used in, for example.

[15:29:06] System audio (Accounting Superfly External unfamiliar): I'm not sure why.

[15:29:09] System audio (Accounting Superfly External unfamiliar): This is... Let me save this.

[15:29:15] System audio (Accounting Superfly External unfamiliar): I don't know where the filter is. Oh, there.

[15:29:19] System audio (Accounting Superfly External unfamiliar): Okay.

[15:29:22] System audio (Accounting Superfly External unfamiliar): Oh, I see. There's just there's just some formula errors that are making everything error out, so that's why I filtered them up. Okay.

[15:29:29] System audio (Accounting Superfly External unfamiliar): So, for example, this fly that we buy, and this is the code we buy it under, it's used in three different bill of materials.

[15:29:37] System audio (Accounting Superfly External unfamiliar): So at this point, we don't need any because I've bought so many. I've got so many on order.

[15:29:43] System audio (Accounting Superfly External unfamiliar): Like, you can see I've never bought this many flies in my life, Mike.

[15:29:48] System audio (Accounting Superfly External unfamiliar): I've ordered 512 dozen.

[15:29:49] Microphone: A 512 dozen. Wow. K.

[15:29:51] System audio (Accounting Superfly External unfamiliar): Yes.

[15:29:55] System audio (Accounting Superfly External unfamiliar): Like, I... This is more flies.

[15:29:58] System audio (Accounting Superfly External unfamiliar): Than I've bought in the last, probably, three years altogether.

[15:30:04] System audio (Accounting Superfly External unfamiliar): Of these flies because we ran out and we were supposed to have a new distributor who's now bankrupt.

[15:30:12] System audio (Accounting Superfly External unfamiliar): And I didn't know what was gonna happen. Our lead time on flies is a hundred and twenty to a hundred and fifty days.

[15:30:19] System audio (Accounting Superfly External unfamiliar): And so I didn't wanna take a chance. So I ordered these back in August.

[15:30:25] Microphone: Wow.

[15:30:27] System audio (Accounting Superfly External unfamiliar): But what this doesn't tell us is when these flies are coming.

[15:30:31] System audio (Accounting Superfly External unfamiliar): They're not I would have probably had this fly here, let me just tell you.

[15:30:48] System audio (Accounting Superfly External unfamiliar): Just put this over here.

[15:31:08] System audio (Accounting Superfly External unfamiliar): It didn't come over long. One think it was.

[15:31:12] System audio (Accounting Superfly External unfamiliar): Oops.

[15:31:16] System audio (Accounting Superfly External unfamiliar): So,

[15:31:16] System audio (Accounting Superfly External unfamiliar): yeah, so I've got this on four different POs.

[15:31:20] System audio (Accounting Superfly External unfamiliar): So these 96 are supposed to be here in January, some in February, and some in March.

[15:31:20] Microphone: K.

[15:31:27] Microphone: K.

[15:31:29] System audio (Accounting Superfly External unfamiliar): And so this is when I, like, when I was saying on Monday that it it really doesn't... I don't have a way an efficient way to look at an in stock date for an item.

[15:31:48] System audio (Accounting Superfly External unfamiliar): So I know, like,

[15:31:52] System audio (Accounting Superfly External unfamiliar): there

[15:31:53] System audio (Accounting Superfly External unfamiliar): were ways in mices where you could look up the finished item and it would bring in all the information you know, saying you can make this many could could be available by this date. Like, so this 96 dozen, this fly in particular, we do in a two pack.

[15:32:16] System audio (Accounting Superfly External unfamiliar): So we can make 576 up this item on theoretically, on January 29. When these 96 come in, we could make 576 finished units.

[15:32:32] System audio (Accounting Superfly External unfamiliar): However, that... Those 96 flies the 96 doesn't flies. There are three different products that use those flies.

[15:32:44] System audio (Accounting Superfly External unfamiliar): So this is where it gets this is the part that hurts my head.

[15:32:51] System audio (Accounting Superfly External unfamiliar): Just see that.

[15:32:52] Microphone: K.

[15:32:54] System audio (Accounting Superfly External unfamiliar): And so we have in the bill of materials, So these are the three products.

[15:33:11] System audio (Accounting Superfly External unfamiliar): That use that fly. So one so if it ends... If they all the the code... The the fly code ends with p.

[15:33:22] System audio (Accounting Superfly External unfamiliar): It's the package code.

[15:33:24] System audio (Accounting Superfly External unfamiliar): It's the individual fly in a one per pack or two per pack.

[15:33:30] System audio (Accounting Superfly External unfamiliar): If it ends with a u, that would have been used for UPC flies.

[15:33:36] System audio (Accounting Superfly External unfamiliar): And, again, this particular sheet is the one that refreshes, and it put all the flies back in.

[15:33:42] Microphone: K.

[15:33:45] System audio (Accounting Superfly External unfamiliar): And so... And then it's also in the bill of materials for this fly assortment.

[15:33:51] System audio (Accounting Superfly External unfamiliar): If the code starts with fly asked, it's a fly assortment.

[15:33:56] System audio (Accounting Superfly External unfamiliar): And there's a bill of materials for each of these. So so it's saying that these three products are that one fly we were looking at is a component of these three products.

[15:34:06] System audio (Accounting Superfly External unfamiliar): Well, again, the one that ends in u doesn't count.

[15:34:11] System audio (Accounting Superfly External unfamiliar): Because that's not a go forward item. So it's only used in two. Then I have to look at the demand

[15:34:13] Microphone: Yep.

[15:34:17] System audio (Accounting Superfly External unfamiliar): for this item.

[15:34:19] System audio (Accounting Superfly External unfamiliar): In the individual pack as well as the demand for it as a component of this assortment.

[15:34:27] Microphone: K.

[15:34:35] System audio (Accounting Superfly External unfamiliar): So the way that Arly's built this sheet you know, and I'm just gonna delete this.

[15:34:44] System audio (Accounting Superfly External unfamiliar): Oh, it didn't help me.

[15:34:51] System audio (Accounting Superfly External unfamiliar): Let's just see.

[15:34:52] System audio (Accounting Superfly External unfamiliar): An item that's in both Okay. Hang on a second.

[15:34:59] System audio (Accounting Superfly External unfamiliar): Q and E packaged only.

[15:35:03] System audio (Accounting Superfly External unfamiliar): That's off.

[15:35:05] System audio (Accounting Superfly External unfamiliar): There's a whole bunch of... We just kept adding weird and weird and weird stuff. Oh, I can do it here.

[15:35:11] System audio (Accounting Superfly External unfamiliar): Clonium on PO, I can turn it off.

[15:35:15] System audio (Accounting Superfly External unfamiliar): And then it should tell me all the things I need to buy, but it's not.

[15:35:32] System audio (Accounting Superfly External unfamiliar): Sure why.

[15:35:38] System audio (Accounting Superfly External unfamiliar): I might have deleted something that was a key to this working.

[15:35:46] Microphone: K.

[15:35:47] System audio (Accounting Superfly External unfamiliar): Maybe.

[15:35:57] System audio (Accounting Superfly External unfamiliar): Because it's saying that I don't need If I've turned off the quantity on PO, so the quantity on PO incoming should have been deleted It should should should not be taken into consideration.

[15:36:13] System audio (Accounting Superfly External unfamiliar): In any of the calculations and it should be telling me I need a whole bunch of stuff.

[15:36:18] Microphone: Mhmm.

[15:36:23] System audio (Accounting Superfly External unfamiliar): You know what? Let me go back.

[15:36:27] System audio (Accounting Superfly External unfamiliar): And let me open up one of the ones before I started messing around with it.

[15:37:02] System audio (Accounting Superfly External unfamiliar): Okay.

[15:37:03] System audio (Accounting Superfly External unfamiliar): So this... We're gonna turn the PO quantity off.

[15:37:16] System audio (Accounting Superfly External unfamiliar): So now So now... Yeah. So, obviously, I did something because you can see all of this

[15:37:17] Microphone: Mhmm.

[15:37:21] System audio (Accounting Superfly External unfamiliar): is populating now.

[15:37:23] Microphone: Well... Yep.

[15:37:27] System audio (Accounting Superfly External unfamiliar): So, like, that one fly that we were looking at, the I'm not sure why this isn't in.

[15:37:36] System audio (Accounting Superfly External unfamiliar): The one double o nine twelve, it's saying I need 32 dozen for assortments.

[15:37:40] Microphone: Mhmm.

[15:37:41] System audio (Accounting Superfly External unfamiliar): And I need 64 dozen for packaged.

[15:37:46] System audio (Accounting Superfly External unfamiliar): And that's the total there. And, again, I've set this as a a ceiling we typically buy 16 dozen at a time.

[15:37:52] Microphone: K.

[15:37:56] System audio (Accounting Superfly External unfamiliar): But I can change this number but typically it's 16.

[15:38:00] System audio (Accounting Superfly External unfamiliar): And so it's saying, I need 96 dozen based on this Five months. I'm gonna change this to 12.

[15:38:19] System audio (Accounting Superfly External unfamiliar): And this to 12.

[15:38:22] System audio (Accounting Superfly External unfamiliar): The other thing it we have weighting, is based on forecast versus actual sales history.

[15:38:29] System audio (Accounting Superfly External unfamiliar): Anyway, so we've come back here now.

[15:38:32] System audio (Accounting Superfly External unfamiliar): It didn't change anything.

[15:38:33] System audio (Accounting Superfly External unfamiliar): But... Okay.

[15:38:35] System audio (Accounting Superfly External unfamiliar): So it's telling me that this is what I need.

[15:38:41] System audio (Accounting Superfly External unfamiliar): For whatever the period of time is that I can't not sure why this isn't changing. But, anyway, based on what I have on hand, I'm short 61.

[15:38:51] System audio (Accounting Superfly External unfamiliar): So and with the ceiling of 16, it's saying I should be ordering 72.

[15:38:59] System audio (Accounting Superfly External unfamiliar): And then

[15:39:05] System audio (Accounting Superfly External unfamiliar): on it's not urgent because I don't know where I don't know where the date part is on this. It it's saying it's not urgent.

[15:39:14] System audio (Accounting Superfly External unfamiliar): And it's telling me to order 96.

[15:39:18] System audio (Accounting Superfly External unfamiliar): Because I wonder if I have wonder if I have another ceiling in here of 32. Yeah. So in this formula, which you can't see, because it's on the other screen, Hang on a second.

[15:39:34] System audio (Accounting Superfly External unfamiliar): Let me just do that.

[15:39:39] System audio (Accounting Superfly External unfamiliar): So there's a anyway, in this formula at the end, it's rounding up to 32.

[15:39:43] Microphone: Okay.

[15:39:47] Microphone: Okay.

[15:39:49] System audio (Accounting Superfly External unfamiliar): So, yeah, anyway, okay. So basically, then what I would do is I would come over here, and I would look at this and decide if I wanted to go ahead and order that.

[15:40:13] System audio (Accounting Superfly External unfamiliar): And again, based on my knowledge, I would adjust some of these numbers.

[15:40:22] System audio (Accounting Superfly External unfamiliar): So it's saying urgent new, like, we need to order these all right away for either what's on sales order or what is required based on average monthly for the upcoming time, whatever.

[15:40:39] System audio (Accounting Superfly External unfamiliar): And then it also gives an order suggestion for future order.

[15:40:45] Microphone: For a feature order just to maintain previous sales history?

[15:40:53] System audio (Accounting Superfly External unfamiliar): I... Yeah. And, again, so it's it's weighted here, but it doesn't seem to be... So second.

[15:41:15] System audio (Accounting Superfly External unfamiliar): Number

[15:41:15] System audio (Accounting Superfly External unfamiliar): Number

[15:41:15] System audio (Accounting Superfly External unfamiliar): of future months forecast.

[15:41:19] System audio (Accounting Superfly External unfamiliar): And then demand based on customer forecast.

[15:41:22] System audio (Accounting Superfly External unfamiliar): And waiting number of months above So we are not We're not taking any sales history into account.

[15:41:34] System audio (Accounting Superfly External unfamiliar): So if I switch these around and go a 100% sales history, 0% of the forecast come back over here, and now it looked it's changed based... It's saying it's way higher. Right?

[15:41:49] Microphone: Yeah.

[15:41:52] System audio (Accounting Superfly External unfamiliar): That's a different item. Hang on a second.

[15:41:56] System audio (Accounting Superfly External unfamiliar): Where's one double o nine? Sorry that I'm not doing a good job of driving this sheet.

[15:42:09] Microphone: Don't be. Don't be. It's there's a lot of data and a lot of moving parts here. So

[15:42:18] System audio (Accounting Superfly External unfamiliar): But it also is

[15:42:17] Microphone: No

[15:42:19] System audio (Accounting Superfly External unfamiliar): why this is my biggest pain point in the entire organization.

[15:42:22] Microphone: Mhmm.

[15:42:24] System audio (Accounting Superfly External unfamiliar): Is this process.

[15:42:27] System audio (Accounting Superfly External unfamiliar): Which is further complicated because the factory there are so many variables that impact their delivery timing.

[15:42:40] System audio (Accounting Superfly External unfamiliar): I'm not sure.

[15:42:43] System audio (Accounting Superfly External unfamiliar): Where my filter is. Oh, I know because I took out the one with the values.

[15:42:48] Microphone: Four for helping with forecasting.

[15:42:53] Microphone: Would do you wanna be able to see where the math is coming from? Like,

[15:43:03] System audio (Accounting Superfly External unfamiliar): Initially, yeah.

[15:43:03] Microphone: Yeah. Okay.

[15:43:04] System audio (Accounting Superfly External unfamiliar): I mean, we gotta validate it all for sure.

[15:43:08] System audio (Accounting Superfly External unfamiliar): Yeah. I'll have to... There's there would have to be you know, Okay. So can I just ask for whatever I want, and you tell me what I can have?

[15:43:16] Microphone: Let's let's try. Yeah.

[15:43:19] System audio (Accounting Superfly External unfamiliar): Because if if I'm given a number, then it would be great to just be able to have a drop down or something that shows the calculation.

[15:43:34] System audio (Accounting Superfly External unfamiliar): But not just the formula, but the actual maybe numbers. I don't know. I'm just talking off the top of my head.

[15:43:39] Microphone: I'm envisioning a... They call it a drawer.

[15:43:44] System audio (Accounting Superfly External unfamiliar): K.

[15:43:43] Microphone: So a drawer slides in from the right hand side. So you click a button on a number from a forecasting perspective. The drawer kinda pushes in.

[15:43:52] Microphone: And it gives you a walk through or a, a kind of a... An ex... A yeah.

[15:43:59] Microphone: Walks you through kinda last twelve months,

[15:44:01] System audio (Accounting Superfly External unfamiliar): Sure.

[15:44:02] System audio (Accounting Superfly External unfamiliar): Sure.

[15:44:02] Microphone: This is this is what the lead time is.

[15:44:06] Microphone: This is what you're asking for.

[15:44:07] Microphone: This is what orders we have, and here's a buffer Here's what we think you should order.

[15:44:14] System audio (Accounting Superfly External unfamiliar): Fantastic. I mean, yeah, that's great.

[15:44:16] System audio (Accounting Superfly External unfamiliar): The challenge I mean, that's great on a one to one relationship.

[15:44:20] System audio (Accounting Superfly External unfamiliar): The challenge comes in for me is considering all of the different demands on that one bulk item.

[15:44:31] Microphone: Mhmm.

[15:44:31] System audio (Accounting Superfly External unfamiliar): And I'm not sure why, but the sheet doesn't seem to be working anymore.

[15:44:36] System audio (Accounting Superfly External unfamiliar): I don't know why I so it says there's no filters on, but I can't get the other lines, and I don't know what I've done.

[15:44:46] Microphone: What's missing? Oh, Oh,

[15:44:52] System audio: There.

[15:44:53] System audio (Accounting Superfly External unfamiliar): Now it's back. Sorry.

[15:44:57] System audio (Accounting Superfly External unfamiliar): I have no idea.

[15:45:01] System audio (Accounting Superfly External unfamiliar): Yeah. So there's 48... So so, basically, there's 48 dozen that I need for the assortments, 96 for the package, I got these 35 on hand.

[15:45:11] System audio (Accounting Superfly External unfamiliar): So with these 35 that I have on hand,

[15:45:19] System audio (Accounting Superfly External unfamiliar): The

[15:45:19] System audio (Accounting Superfly External unfamiliar): package needs a can't substitute anything.

[15:45:23] System audio (Accounting Superfly External unfamiliar): This this item is sold You know, it is this bead head hairs ear size twelve. In a package that's labeled feed head hair zier size twelve. It must be that. I can't substitute anything. So

[15:45:38] Microphone: Mhmm.

[15:45:40] System audio (Accounting Superfly External unfamiliar): that's always the priority.

[15:45:42] System audio (Accounting Superfly External unfamiliar): That drives the usage of the item.

[15:45:45] System audio (Accounting Superfly External unfamiliar): With the assortments, we we don't have a content list.

[15:45:53] System audio (Accounting Superfly External unfamiliar): We don't advertise it.

[15:45:55] System audio (Accounting Superfly External unfamiliar): We don't say anything on the actual package.

[15:45:58] System audio (Accounting Superfly External unfamiliar): So I can, for example, substitute the size fourteen for the size twelve. If I don't have enough? Like, if I need these thirty five that I have on hand, to go into this package,

[15:46:09] Microphone: Mhmm.

[15:46:10] System audio (Accounting Superfly External unfamiliar): I can find something else to go into the assortment.

[15:46:13] System audio (Accounting Superfly External unfamiliar): And that's what we were talking about where you had said if there was kind of a matrix of what to substitute, how to substitute kinda thing.

[15:46:18] Microphone: Yeah.

[15:46:22] System audio (Accounting Superfly External unfamiliar): Because that's really you know... And it gets it gets tricky with you know, where these items are used in six and eight different products.

[15:46:35] Microphone: Mhmm.

[15:46:40] Microphone: K.

[15:46:41] System audio: And so

[15:46:42] System audio (Accounting Superfly External unfamiliar): but, again, the package needs those cannot be substituted. That must be the first priority.

[15:46:49] System audio (Accounting Superfly External unfamiliar): For the use of that bulk fly.

[15:46:50] Microphone: Mhmm.

[15:46:52] System audio (Accounting Superfly External unfamiliar): And the bulk fly code so the fly code this is the first the

[15:47:00] System audio (Accounting Superfly External unfamiliar): first

[15:47:02] System audio (Accounting Superfly External unfamiliar): section is the fly code the after the dash, is the size of the fly.

[15:47:12] System audio (Accounting Superfly External unfamiliar): And then at the end if it has a p, it means it's packaged.

[15:47:18] Microphone: K.

[15:47:19] System audio (Accounting Superfly External unfamiliar): If it doesn't have any alpha character at the end, that's the bulk code.

[15:47:23] Microphone: Okay.

[15:47:25] System audio (Accounting Superfly External unfamiliar): So the finish code of this fly is O8P.

[15:47:29] Microphone: Mhmm.

[15:47:31] Microphone: In a in a package. Yeah. Okay.

[15:47:34] System audio (Accounting Superfly External unfamiliar): In a package. Yep.

[15:47:36] System audio (Accounting Superfly External unfamiliar): Yep.

[15:47:39] System audio (Accounting Superfly External unfamiliar): So this

[15:47:41] Microphone: How often do you do this process?

[15:47:46] System audio (Accounting Superfly External unfamiliar): Try not to try not to do very often.

[15:47:50] System audio (Accounting Superfly External unfamiliar): You know, if I've... If the customers are giving me good forecasts, and I've looked at the sales history and you know, I mean, I I I I I it would be great if I only had to do it a couple times a year.

[15:48:11] System audio (Accounting Superfly External unfamiliar): But what happens is if we run out of a fly, and I'm gonna place another order with the factory.

[15:48:18] System audio (Accounting Superfly External unfamiliar): I will look at everything all over again.

[15:48:21] System audio (Accounting Superfly External unfamiliar): Because I'm placing a new order, I might as well patch what other ones were were our demand is greater than availability.

[15:48:31] System audio (Accounting Superfly External unfamiliar): No.

[15:48:30] Microphone: Weekly? Monthly? Okay. Yeah. That's what I'm trying to understand. It's like... Because, like,

[15:48:32] System audio (Accounting Superfly External unfamiliar): Monthly, maybe.

[15:48:34] System audio (Accounting Superfly External unfamiliar): Yeah.

[15:48:36] Microphone: This running this computation, I'm just wondering if this is almost something I should run a a weekly math, like, analysis and have it ready for you. And then

[15:48:49] System audio (Accounting Superfly External unfamiliar): So

[15:48:52] Microphone: If you choose to act on it, then you can you can have that.

[15:48:56] System audio (Accounting Superfly External unfamiliar): So this would be... So what should be run on a weekly basis? Is looking at the finished goods inventory and what we need to buy or make.

[15:49:06] Microphone: Mhmm.

[15:49:07] System audio (Accounting Superfly External unfamiliar): Because on a weekly basis, depending... You know, I mean, right now, we don't mean, I would imagine that our orders will become our customer orders will ship more frequently.

[15:49:20] System audio (Accounting Superfly External unfamiliar): And so weekly would be good.

[15:49:23] System audio (Accounting Superfly External unfamiliar): And at the weekly, the weekly report, excuse me, it would tell me not that I need to buy this bulk fly, but it would tell me that I'm short this packaged fly.

[15:49:37] System audio (Accounting Superfly External unfamiliar): Or I'm short this assortment.

[15:49:40] System audio (Accounting Superfly External unfamiliar): And then from there, it would be the... A secondary about whether to buy or build.

[15:49:47] Microphone: K.

[15:49:48] System audio (Accounting Superfly External unfamiliar): Does that make sense?

[15:49:50] Microphone: Think so. Yep.

[15:49:52] System audio (Accounting Superfly External unfamiliar): Yeah. Like, if we look at oh, I closed everything to restart.

[15:49:58] System audio (Accounting Superfly External unfamiliar): Just give me one sec.

[15:50:00] Microphone: No worries.

[15:50:06] System audio (Accounting Superfly External unfamiliar): They've been drilling for the last two days.

[15:50:09] Microphone: Oh, no.

[15:50:11] Microphone: Is it sewer or or electrical or

[15:50:13] System audio (Accounting Superfly External unfamiliar): You know, I can't tell. Well, there's a... There's construction across the street.

[15:50:19] System audio (Accounting Superfly External unfamiliar): And but I I don't know if they're ripping up concrete. I have no idea what they're doing, but it's just so awful.

[15:50:29] System audio (Accounting Superfly External unfamiliar): Okay.

[15:50:30] System audio (Accounting Superfly External unfamiliar): So in the current in the current world.

[15:50:39] System audio (Accounting Superfly External unfamiliar): I would be coming in and looking at what I'm short.

[15:50:44] System audio (Accounting Superfly External unfamiliar): For orders.

[15:50:44] Microphone: Mhmm.

[15:50:46] System audio (Accounting Superfly External unfamiliar): And so this, I do almost on a daily basis, but and then from here, you know, it's saying, that so we've got these orders.

[15:50:59] System audio (Accounting Superfly External unfamiliar): We're short.

[15:51:00] System audio (Accounting Superfly External unfamiliar): 222.

[15:51:07] System audio (Accounting Superfly External unfamiliar): I have nothing in bulk.

[15:51:10] System audio (Accounting Superfly External unfamiliar): So I can't build them.

[15:51:12] System audio (Accounting Superfly External unfamiliar): So I have to buy them.

[15:51:13] System audio (Accounting Superfly External unfamiliar): Have this 460 on PO.

[15:51:18] System audio (Accounting Superfly External unfamiliar): Which just to give you an idea in terms of making the numbers real, So 416 So I'm short 222 packages.

[15:51:30] System audio (Accounting Superfly External unfamiliar): Oh my god.

[15:51:29] Microphone: Yep.

[15:51:31] System audio (Accounting Superfly External unfamiliar): Just work. Hang on a second.

[15:51:35] System audio (Accounting Superfly External unfamiliar): I've got the overhead light off, so my light sensitive calculator doesn't work.

[15:51:44] System audio (Accounting Superfly External unfamiliar): So there's 400 and it test... That tells me right there. So I can make 2,496 packages.

[15:51:51] Microphone: Mhmm.

[15:51:53] System audio (Accounting Superfly External unfamiliar): But I

[15:51:53] System audio (Accounting Superfly External unfamiliar): don't

[15:51:54] System audio (Accounting Superfly External unfamiliar): know when those are coming in.

[15:51:57] System audio (Accounting Superfly External unfamiliar): I don't know the breakdown, and I don't know how many I need to use because this particular item

[15:52:07] System audio (Accounting Superfly External unfamiliar): Okay.

[15:52:08] System audio (Accounting Superfly External unfamiliar): It's used in this assortment.

[15:52:10] System audio (Accounting Superfly External unfamiliar): So there's there's the finished goods, of this item, this two pack.

[15:52:18] System audio (Accounting Superfly External unfamiliar): And then there's an assortment.

[15:52:20] System audio (Accounting Superfly External unfamiliar): And if I wanted to look at the assortment.

[15:52:27] System audio (Accounting Superfly External unfamiliar): So this is how I would do it manually, Mike. I'll just give you an example. So I would look at this and I would say, okay. So we sold 1,400.

[15:52:34] System audio (Accounting Superfly External unfamiliar): Let's say I had all those flies or some of those flies available.

[15:52:38] System audio (Accounting Superfly External unfamiliar): Let's say, you know, we sold 1,400.

[15:52:40] System audio (Accounting Superfly External unfamiliar): Let's bill at least ninety days worth just because it's not worth the time.

[15:52:45] System audio (Accounting Superfly External unfamiliar): To go through the printing and everything so manual to build these and send them out and have them come back and do the same thing monthly. We don't wanna do that.

[15:52:54] System audio (Accounting Superfly External unfamiliar): Right now, we've got more money than time, and we're we've had such a good year last year. So I'm okay to be holding you know, more than eight weeks inventory or six weeks inventory.

[15:53:04] Microphone: Mhmm.

[15:53:07] System audio (Accounting Superfly External unfamiliar): But so there's 1,476 of those.

[15:53:12] System audio (Accounting Superfly External unfamiliar): Then I would just divide that by okay.

[15:53:19] System audio (Accounting Superfly External unfamiliar): Just let me go back for a second. So so there's that, and then there is also the o one. And oh, because I'm on I don't have the sales information in there.

[15:53:52] System audio (Accounting Superfly External unfamiliar): I'm going down a rabbit hole.

[15:53:54] System audio (Accounting Superfly External unfamiliar): Let's forget about what we're just doing.

[15:53:56] Microphone: Okay.

[15:54:04] System audio (Accounting Superfly External unfamiliar): Yeah. On a

[15:54:05] System audio (Accounting Superfly External unfamiliar): on a daily slash weekly basis, I need to see what were short we're short for orders.

[15:54:12] Microphone: Yep.

[15:54:13] System audio (Accounting Superfly External unfamiliar): Is... It's already too late by the time we have order and we don't have the inventory in the bin.

[15:54:15] Microphone: Yep.

[15:54:18] System audio (Accounting Superfly External unfamiliar): We're trying to get away from that. Then the next would be based on the forecast and sales history and whatever waiting we decide to use for that.

[15:54:30] System audio (Accounting Superfly External unfamiliar): You know, what do I need to build so that I'm ready for when those orders come through? And then the next would be in order to build those what do I have to buy?

[15:54:40] Microphone: Yep.

[15:54:42] System audio (Accounting Superfly External unfamiliar): So

[15:54:42] System audio (Accounting Superfly External unfamiliar): we we theoretically have some cushion if we've got bulk inventory on hand.

[15:54:50] Microphone: And is there is there an amount that you always wanna make sure you have, like a threshold? You always wanna have

[15:55:00] System audio (Accounting Superfly External unfamiliar): So we don't use min max

[15:55:00] Microphone: Three months.

[15:55:02] Microphone: Okay.

[15:55:03] System audio (Accounting Superfly External unfamiliar): don't have a min max min max levels.

[15:55:08] System audio (Accounting Superfly External unfamiliar): Does the business was changing so quickly, you know, between our distributors going bankrupt, Walmart dropping the product, adding new distributors,

[15:55:17] Microphone: Mhmm.

[15:55:18] System audio (Accounting Superfly External unfamiliar): now not having a distributor.

[15:55:20] System audio (Accounting Superfly External unfamiliar): One... The one that we were going forward with that was supposed to be you know, sort of the next big customer.

[15:55:29] System audio (Accounting Superfly External unfamiliar): Is not happening.

[15:55:32] System audio (Accounting Superfly External unfamiliar): So we could I'm not confident our data is meaningful right now because we backorder so many flies.

[15:55:50] Microphone: Yep.

[15:55:51] System audio (Accounting Superfly External unfamiliar): Last year.

[15:55:53] Microphone: Okay.

[15:55:55] System audio (Accounting Superfly External unfamiliar): You

[15:55:55] System audio (Accounting Superfly External unfamiliar): know, I've got I've got

[15:55:54] Microphone: Okay. No. That's fair.

[15:55:57] System audio (Accounting Superfly External unfamiliar): let's just go back to Max for one second. So we back ordered flies and we also started to force not we started, Canadian Tire started to force their dealers to buy in Masterpaks.

[15:56:15] Microphone: Yep.

[15:56:16] System audio (Accounting Superfly External unfamiliar): So where they would be buying one or two units, now they have to buy six. And so that's how we ran out of product because potentially on some items, it was six times the volume.

[15:56:29] Microphone: Wow.

[15:56:32] System audio (Accounting Superfly External unfamiliar): But I've got backorders going back to September.

[15:56:36] System audio (Accounting Superfly External unfamiliar): Of flies that I... You know, September October that I didn't ship.

[15:56:38] Microphone: Mhmm.

[15:56:43] System audio (Accounting Superfly External unfamiliar): Now I do have that number.

[15:56:48] System audio (Accounting Superfly External unfamiliar): Because, again, when we when we close a sales order, the quantity notch shift is tracked.

[15:57:01] Microphone: K.

[15:57:07] System audio (Accounting Superfly External unfamiliar): Thought it was in here, but maybe not.

[15:57:12] System audio (Accounting Superfly External unfamiliar): So

[15:57:12] System audio (Accounting Superfly External unfamiliar): I don't think

[15:57:13] System audio (Accounting Superfly External unfamiliar): it's in max, but it's here. So this is the back in the IPR.

[15:57:20] System audio (Accounting Superfly External unfamiliar): It tells us what we didn't ship.

[15:57:24] System audio (Accounting Superfly External unfamiliar): Like, if this is correct, I didn't ship 10,000 units.

[15:57:26] Microphone: Wow.

[15:57:30] System audio (Accounting Superfly External unfamiliar): I don't

[15:57:31] System audio (Accounting Superfly External unfamiliar): think that's correct.

[15:57:32] System audio (Accounting Superfly External unfamiliar): Oh, you know why? That is correct, but that's with UPC's in here.

[15:57:44] System audio (Accounting Superfly External unfamiliar): Yeah. That's probably likely.

[15:57:48] Microphone: So the order came in and you

[15:57:52] System audio (Accounting Superfly External unfamiliar): Couldn't feel it.

[15:57:51] Microphone: And is that still... Like, you still have the opportunity to fill it?

[15:57:57] System audio (Accounting Superfly External unfamiliar): For a certain amount of time, but you know, we're already into next year's season. So let me just go here for one second because this this is the one I've cleaned up.

[15:58:07] System audio (Accounting Superfly External unfamiliar): Yeah. So based on this... So, again, this is think I'm lying. Because I thought quantity not shipped included what was on open orders, but it doesn't.

[15:58:30] System audio (Accounting Superfly External unfamiliar): Gonna lift 12.

[15:58:31] System audio (Accounting Superfly External unfamiliar): Two sixty four. I'm not sure.

[15:58:38] System audio: Based on this, it's saying

[15:58:40] System audio (Accounting Superfly External unfamiliar): I didn't ship this.

[15:58:42] Microphone: K.

[15:58:43] System audio (Accounting Superfly External unfamiliar): And they would have potentially reordered it So there's also... I have an old, old report.

[15:58:50] System audio (Accounting Superfly External unfamiliar): Let's just check this.

[15:58:53] System audio (Accounting Superfly External unfamiliar): And tell me if I'm going down a rabbit hole.

[15:59:05] System audio (Accounting Superfly External unfamiliar): I have... We have a report called lost sales.

[15:59:08] Microphone: Okay.

[15:59:12] System audio (Accounting Superfly External unfamiliar): And

[15:59:12] System audio (Accounting Superfly External unfamiliar): lost sales is where we can see Reports.

[15:59:22] System audio (Accounting Superfly External unfamiliar): Sales, You know, because it's just been me, and I've been doing all this in my head, I haven't looked at any of these reports for a very, very long time.

[15:59:41] System audio (Accounting Superfly External unfamiliar): But something

[15:59:42] System audio (Accounting Superfly External unfamiliar): like this, So this is this is old.

[15:59:47] System audio (Accounting Superfly External unfamiliar): But, you know, they ordered 14 of this.

[15:59:50] System audio (Accounting Superfly External unfamiliar): We only shipped 10. Four back ordered. It's supposed to give us the amount that... Of lost sales.

[15:59:56] System audio (Accounting Superfly External unfamiliar): This is all UPC flies, so this doesn't even I know what this is.

[16:00:01] System audio (Accounting Superfly External unfamiliar): Oakland.

[16:00:16] Microphone: Look at you doing SQL queries.

[16:00:22] System audio (Accounting Superfly External unfamiliar): I'm self taught, so I don't know how they're supposed to work.

[16:00:25] System audio (Accounting Superfly External unfamiliar): And, Yeah. So this is probably more realistic.

[16:00:31] Microphone: Okay.

[16:00:34] System audio (Accounting Superfly External unfamiliar): It's seven page This is all the UPC flies because we had to cancel so many orders.

[16:00:41] System audio (Accounting Superfly External unfamiliar): Let me just actually... I'm curious.

[16:00:46] System audio (Accounting Superfly External unfamiliar): So this is the category of fly.

[16:00:50] System audio (Accounting Superfly External unfamiliar): Let's look at the item number.

[16:00:55] Microphone: Top one there.

[16:00:57] Microphone: There you Not like

[16:01:06] System audio (Accounting Superfly External unfamiliar): Is not like you, I guess.

[16:01:08] System audio (Accounting Superfly External unfamiliar): Staryu? Ken.

[16:01:10] Microphone: Yeah.

[16:01:12] System audio (Accounting Superfly External unfamiliar): Or

[16:01:12] Microphone: Yep.

[16:01:12] System audio (Accounting Superfly External unfamiliar): yeah? Okay. So that's not bad. It's still showing the total for

[16:01:31] Microphone: Everything. Yeah.

[16:01:31] System audio (Accounting Superfly External unfamiliar): Yeah.

[16:01:33] System audio (Accounting Superfly External unfamiliar): I mean, the report's completely broken.

[16:01:36] System audio (Accounting Superfly External unfamiliar): But this would be important to see in terms loss purchase where... I mean, sorry, customer sales orders where we were unable to fulfill the order, and that is considered a lost sales.

[16:01:54] System audio (Accounting Superfly External unfamiliar): Now with Canadian Tire, those it it moves into what they call a standing order.

[16:02:04] System audio (Accounting Superfly External unfamiliar): Where they will hold it. Their dealers will hold those orders open.

[16:02:09] System audio (Accounting Superfly External unfamiliar): So it's likely that we filled this on a future order.

[16:02:13] Microphone: Oh, it doesn't take it into account.

[16:02:17] System audio (Accounting Superfly External unfamiliar): No. Because

[16:02:18] System audio (Accounting Superfly External unfamiliar): we wouldn't know So, like, these 42 may be part of another 96 that were on the next batch of orders.

[16:02:20] Microphone: Yep.

[16:02:30] Microphone: Oh, so it's mainly a cash flow conversation and and less about a like, we still delivered it.

[16:02:32] System audio (Accounting Superfly External unfamiliar): So... But

[16:02:40] System audio (Accounting Superfly External unfamiliar): Yeah. Because

[16:02:41] System audio (Accounting Superfly External unfamiliar): now that I think about it, yeah,

[16:02:38] Microphone: But not when the customer wanted.

[16:02:42] System audio (Accounting Superfly External unfamiliar): because with... But, again, that's Canadian Tire. With the other customers, the other distributors, and the dealer business.

[16:02:50] Microphone: Yeah. Purchase order would expire.

[16:02:50] System audio (Accounting Superfly External unfamiliar): We don't get I probably wouldn't get a second chance. And I don't...

[16:02:55] System audio (Accounting Superfly External unfamiliar): Yeah. They would just yeah. I mean, Canadian Tire, because we're the exclusive vendor for this item, they will continue to order it.

[16:03:06] Microphone: Okay.

[16:03:08] System audio (Accounting Superfly External unfamiliar): No.

[16:03:11] System audio (Accounting Superfly External unfamiliar): Okay. So do you have any about this?

[16:03:19] Microphone: The forecasting module In an In an ideal world, where we're aiming for the future, We're aiming for you're not doing every hat and you've got an operations manager You talked about a min max or what was the other word, lean? On demand ordering.

[16:03:49] Microphone: Is there is there a methodology that you'd like to follow? Do want the option to choose? Do you want the option to kinda

[16:03:57] System audio (Accounting Superfly External unfamiliar): Yeah. I think I think for

[16:04:05] System audio (Accounting Superfly External unfamiliar): So, again,

[16:04:09] System audio (Accounting Superfly External unfamiliar): in most

[16:04:10] System audio (Accounting Superfly External unfamiliar): inventory control... In most ERP systems and MRP systems that min max and so you see... There's three considerations. So there's the minimum stock level, there's a maximum stock level, and there's a reorder point. And so

[16:04:20] Microphone: Mhmm.

[16:04:22] Microphone: Mhmm.

[16:04:27] System audio (Accounting Superfly External unfamiliar): I

[16:04:28] System audio (Accounting Superfly External unfamiliar): mean, the whole world

[16:04:28] System audio (Accounting Superfly External unfamiliar): does it that way.

[16:04:30] System audio (Accounting Superfly External unfamiliar): So we should probably do it that way.

[16:04:32] System audio (Accounting Superfly External unfamiliar): I've just never well, we've never had the cash.

[16:04:38] System audio (Accounting Superfly External unfamiliar): To buy excess inventory that... And be able to afford to hold it.

[16:04:41] Microphone: Mhmm.

[16:04:46] System audio (Accounting Superfly External unfamiliar): And so we never really put that... I mean, I was always just trying to figure out where what we needed.

[16:04:56] System audio (Accounting Superfly External unfamiliar): And, you know, kind of work around that. But I think now that it would make sense to have those levels as one of the criteria that we look at.

[16:05:16] System audio (Accounting Superfly External unfamiliar): Order

[16:05:16] Microphone: K.

[16:05:17] System audio (Accounting Superfly External unfamiliar): ing.

[16:05:19] System audio (Accounting Superfly External unfamiliar): I'm not sure if I I don't know how to I don't know how to set I don't know what triggers the time to reorder.

[16:05:32] System audio (Accounting Superfly External unfamiliar): Because we kind of have to batch order if it makes sense. So I... Like, if I'm out of a single item, from a vendor, I will look at everything I buy from that vendor, and top up even if we don't need it.

[16:05:50] System audio (Accounting Superfly External unfamiliar): I'm placing an order. It's coming by sea. Or, you know, I've got production time at the factory.

[16:05:56] System audio (Accounting Superfly External unfamiliar): Like, I will look at everything I try to order from our main overseas suppliers, only a couple times a year.

[16:06:08] System audio (Accounting Superfly External unfamiliar): And so we're not ordering on a monthly basis.

[16:06:13] System audio (Accounting Superfly External unfamiliar): There are some you know, I've gotten into the habit of ordering six months at a time for most things because it just saves me from having to do this whole very convoluted process so often.

[16:06:29] Microphone: Yep.

[16:06:31] System audio (Accounting Superfly External unfamiliar): But there are vendors that have a two week lead time.

[16:06:35] System audio (Accounting Superfly External unfamiliar): And, let's say, a two week transit time.

[16:06:38] System audio (Accounting Superfly External unfamiliar): So theoretically, know, I could be ordering more often. However, there's also volume discounts. So, for example, the flies... All these flies that we're talking about get packaged in these little clam packs.

[16:06:50] Microphone: Mhmm.

[16:06:53] System audio (Accounting Superfly External unfamiliar): So I order that usually couple times a year.

[16:06:58] System audio (Accounting Superfly External unfamiliar): Know, as we start to run out. And I, again, I use that sort of the lean manufacturing visual. I've got two skids of these palettes.

[16:07:10] System audio (Accounting Superfly External unfamiliar): And as one skid gets down pretty low, then I know it's time to reorder, and then I'll top up

[16:07:15] Microphone: Mhmm.

[16:07:15] System audio (Accounting Superfly External unfamiliar): everything we get from that vendor.

[16:07:18] System audio (Accounting Superfly External unfamiliar): To be efficient with our and our volume discounts.

[16:07:24] Microphone: So maybe a report is or an analysis, an ad hoc one will be... I'm I'm ordering this item from this vendor. What else should I do?

[16:07:37] System audio (Accounting Superfly External unfamiliar): 100%.

[16:07:38] System audio (Accounting Superfly External unfamiliar): 100%.

[16:07:39] System audio (Accounting Superfly External unfamiliar): Yes.

[16:07:43] System audio (Accounting Superfly External unfamiliar): I mean, what what triggers an order right now is I just see that we're running low on an item or or I just know or I visually see something.

[16:07:56] System audio (Accounting Superfly External unfamiliar): Then I'll do the analysis on everything we buy from that vendor. And we only buy from like, in terms of the majority of our inventory, we only buy from, like, less than 10 vendors.

[16:08:06] Microphone: Mhmm.

[16:08:08] System audio (Accounting Superfly External unfamiliar): You know? So it's lots of product, but it's all coming from you know, very few

[16:08:13] Microphone: Okay. K.

[16:08:14] System audio (Accounting Superfly External unfamiliar): sources.

[16:08:20] Microphone: I think that answers my main question there.

[16:08:23] Microphone: Just trying to

[16:08:26] System audio (Accounting Superfly External unfamiliar): And

[16:08:26] System audio (Accounting Superfly External unfamiliar): I think I think there's I think we can again, I'm self taught.

[16:08:33] System audio (Accounting Superfly External unfamiliar): Using a system that was self designed.

[16:08:33] Microphone: Yeah.

[16:08:38] System audio (Accounting Superfly External unfamiliar): So I know that there are standard, like, you know, that's where I've been I mean, Ivan would know how to what all the the right way of doing things. I'm just telling you how we do it.

[16:08:48] Microphone: Yep.

[16:08:49] Microphone: Yes.

[16:08:51] System audio (Accounting Superfly External unfamiliar): And you know what? It's not... We don't even... I mean, I guess Ivan is obsolete now that you have Claude.

[16:08:57] Microphone: Yeah. It's... He's he's pretty busy, but I know he's his... What did he say? His day to day has changed from writing code to writing specs.

[16:09:11] Microphone: So he he writes an outcome. He writes a a series of expectations that he gets from me me and then he writes them in a technical way with the corresponding tests and and and then he has his agents go and do their things.

[16:09:31] System audio: Wow.

[16:09:31] Microphone: So...

[16:09:33] System audio (Accounting Superfly External unfamiliar): Well, that's good.

[16:09:33] Microphone: Yeah, it's a different world.

[16:09:35] System audio (Accounting Superfly External unfamiliar): Yep. Yeah. It's a totally different world.

[16:09:35] Microphone: Yep.

[16:09:36] Microphone: So I have someone just come into my door. Are you ready if I just take a couple minutes here?

[16:09:46] System audio (Accounting Superfly External unfamiliar): Yeah. Yeah. You

[16:09:47] Microphone: Okay. I'll I'll be right back.

[16:09:48] System audio (Accounting Superfly External unfamiliar): You go. I'll be here.

[16:12:44] System audio (Accounting Superfly External unfamiliar): No worries.

[16:12:41] Microphone: Hello. Sorry about that.

[16:12:47] System audio (Accounting Superfly External unfamiliar): I just sent you some of the forms.

[16:12:53] System audio (Accounting Superfly External unfamiliar): And I can walk you through those real

[16:12:51] Microphone: Okay.

[16:12:55] System audio (Accounting Superfly External unfamiliar): quick. Are we so I'm... I don't know where we are now.

[16:13:01] Microphone: We are me open my document here.

[16:13:07] Microphone: So we went through the process, scanner mock ups.

[16:13:15] Microphone: Arlene calc.

[16:13:20] Microphone: Forecasting, planning, purchase order, inbound freight, receiving, building, ready in bins. Orders are in, pick and pack, Shipping.

[16:13:31] Microphone: And then invoice and accounting.

[16:13:35] System audio (Accounting Superfly External unfamiliar): Okay. Well, you know what? Here, let's... I... Let's

[16:13:34] Microphone: For right. That's

[16:13:38] System audio (Accounting Superfly External unfamiliar): we can look at just I'll give you these are the forms I sent you. I can just walk you through them.

[16:13:44] Microphone: Sure. That'd be great.

[16:13:46] System audio (Accounting Superfly External unfamiliar): So this is a Pixlip.

[16:13:46] Microphone: Okay.

[16:13:48] System audio (Accounting Superfly External unfamiliar): Again, we do everything manual.

[16:13:51] System audio (Accounting Superfly External unfamiliar): So this is you know, once the order is entered into the system... Or, typically, it's imported from a from a customer.

[16:14:00] System audio (Accounting Superfly External unfamiliar): Or a PDF.

[16:14:02] System audio (Accounting Superfly External unfamiliar): And then we manually pick the quantity and identify what box number it goes in.

[16:14:10] Microphone: Mhmm.

[16:14:12] System audio (Accounting Superfly External unfamiliar): This information, this is what I was talking about on Monday about gives us... It tells us the account set.

[16:14:18] System audio (Accounting Superfly External unfamiliar): In other words, the sort of the category of the product Mhmm. It's... I don't know if it's necessary to be on there anymore because we used to have, like, it would... This would also tell us where in the warehouse these items were, but I mean, we have upstairs and downstairs.

[16:14:35] System audio (Accounting Superfly External unfamiliar): But we don't have upstairs anymore after we have one Bass Pro order left.

[16:14:40] Microphone: Yeah.

[16:14:40] System audio (Accounting Superfly External unfamiliar): And then that 's no more upstairs.

[16:14:43] System audio (Accounting Superfly External unfamiliar): So that's... That doesn't even need to be on this document anymore.

[16:14:47] System audio (Accounting Superfly External unfamiliar): But, basically, this tells us the account set, the on hand quantity. So we have 203 on hand in the bin.

[16:14:55] System audio (Accounting Superfly External unfamiliar): We're picking 72.

[16:14:57] System audio (Accounting Superfly External unfamiliar): The 72 is what's on sales order, so we know that there isn't another order for this.

[16:15:01] System audio (Accounting Superfly External unfamiliar): Line item.

[16:15:03] System audio (Accounting Superfly External unfamiliar): The master packs are of six And so in order to fulfill that 72, we're gonna pick 12 master packs.

[16:15:11] System audio (Accounting Superfly External unfamiliar): So just

[16:15:11] Microphone: Okay.

[16:15:12] System audio (Accounting Superfly External unfamiliar): saves us from thinking.

[16:15:13] Microphone: Mathing. Yep.

[16:15:14] System audio (Accounting Superfly External unfamiliar): And it limit... Eliminates a lot... Reduces a lot of mistakes.

[16:15:19] System audio (Accounting Superfly External unfamiliar): And then this is the size so that when we're packing in cases, you know, it... It's easy to put, like, all the small flies together.

[16:15:29] System audio (Accounting Superfly External unfamiliar): I know this because I... This is my handwriting. I picked this order when all of me was on on vacation. So you know, like, I'll go through... That's why in box one, it all these box ones are mostly all the small ones.

[16:15:41] Microphone: Oh, okay.

[16:15:44] System audio (Accounting Superfly External unfamiliar): And so it just helps to at least in my brain,

[16:15:47] Microphone: Everything small together. Yep.

[16:15:49] System audio (Accounting Superfly External unfamiliar): Yep.

[16:15:50] System audio (Accounting Superfly External unfamiliar): And so we identify if it's written on the left hand side, of the column it's a... It's filled the line completely.

[16:15:58] System audio (Accounting Superfly External unfamiliar): It's on the right hand side and circled, it means that we are shipping less than this.

[16:16:03] System audio (Accounting Superfly External unfamiliar): And the reason we do that is when it comes to invoicing, this has to manually be adjusted.

[16:16:08] System audio (Accounting Superfly External unfamiliar): Because the invoice defaults to a ship all.

[16:16:11] Microphone: Yep.

[16:16:11] System audio (Accounting Superfly External unfamiliar): So then we have to go back in and change that to zero. So that is the pick slip

[16:16:15] Microphone: Okay.

[16:16:19] System audio (Accounting Superfly External unfamiliar): Yeah. So this one, they ordered 66. But we only shipped 60.

[16:16:23] System audio (Accounting Superfly External unfamiliar): So we have 64 on hand.

[16:16:26] System audio (Accounting Superfly External unfamiliar): But we can't break master packs.

[16:16:26] Microphone: Yep.

[16:16:28] System audio (Accounting Superfly External unfamiliar): So we could only ship 60.

[16:16:31] System audio (Accounting Superfly External unfamiliar): So, again, it's... Makes it easy for the manual invoicing to be able to see what

[16:16:38] Microphone: Okay.

[16:16:39] System audio (Accounting Superfly External unfamiliar): is different.

[16:16:43] System audio (Accounting Superfly External unfamiliar): And then we keep track of the boxes, the size of the box, the weight, and this went on to a skid.

[16:16:53] System audio (Accounting Superfly External unfamiliar): That had multiple POs on it. So and then the invoice for that

[16:17:00] Microphone: How what?

[16:17:02] System audio (Accounting Superfly External unfamiliar): order... And so I I hate sending this to the customer.

[16:17:05] System audio (Accounting Superfly External unfamiliar): And we do. We we take a photocopy of it, and we attach it.

[16:17:08] System audio (Accounting Superfly External unfamiliar): And I hate sending it because it's got the total value on it.

[16:17:12] System audio (Accounting Superfly External unfamiliar): And it like,

[16:17:13] Microphone: Mhmm.

[16:17:14] System audio (Accounting Superfly External unfamiliar): I don't have a proper packing list.

[16:17:14] Microphone: Okay.

[16:17:17] System audio (Accounting Superfly External unfamiliar): So, ideally,

[16:17:17] Microphone: So picks up versus a packing list is a nice to have. Yep.

[16:17:21] System audio (Accounting Superfly External unfamiliar): yeah, Yeah. So so the PIC slip is what we use in and then it's been... We... Like any other normal company, we should be able to generate an invoice and a packing list, and the packing list is based on the invoice.

[16:17:36] System audio (Accounting Superfly External unfamiliar): It's everything that's been invoiced the quantities,

[16:17:40] Microphone: Yeah.

[16:17:40] System audio (Accounting Superfly External unfamiliar): but it just doesn't have any of the costs.

[16:17:43] System audio (Accounting Superfly External unfamiliar): And that's such an easy thing to do, and it just never happened.

[16:17:51] System audio (Accounting Superfly External unfamiliar): And, typically, we we keep this breakdown of the what goes in each box so that if there's a box goes missing, we know

[16:18:00] Microphone: Mhmm.

[16:18:00] System audio (Accounting Superfly External unfamiliar): what was in it.

[16:18:02] System audio (Accounting Superfly External unfamiliar): The customer doesn't need this information to receive it.

[16:18:02] Microphone: No. Okay.

[16:18:08] System audio (Accounting Superfly External unfamiliar): So, and then here's the invoice.

[16:18:10] System audio (Accounting Superfly External unfamiliar): For that order.

[16:18:12] System audio (Accounting Superfly External unfamiliar): The other thing I don't like about that is... So this pick slip is on three pages.

[16:18:18] System audio (Accounting Superfly External unfamiliar): Because the spacing of the pick slip and the spacing of the invoice is different. So in my mind, it would make sense that however many lines we have here on page one, the invoice would match it.

[16:18:34] System audio (Accounting Superfly External unfamiliar): I

[16:18:34] Microphone: Gotcha. Yeah. Yeah. Just to make the formatting and spacing the same.

[16:18:35] System audio (Accounting Superfly External unfamiliar): And the packing list yeah. And and the packing list would match it.

[16:18:38] Microphone: Yep.

[16:18:40] Microphone: Mhmm.

[16:18:42] System audio (Accounting Superfly External unfamiliar): And so, again, we just it's pretty standard quantity ordered, quantity shipped.

[16:18:47] System audio (Accounting Superfly External unfamiliar): All the information there.

[16:18:50] System audio (Accounting Superfly External unfamiliar): And then a total at the bottom with GST or HSD, whatever it is.

[16:18:56] System audio (Accounting Superfly External unfamiliar): So that's that's very straightforward. So that's the pick slip to the invoice.

[16:19:02] System audio (Accounting Superfly External unfamiliar): And then when it comes to making stuff, this is the MO, and I... I've emailed you these.

[16:19:05] Microphone: Mhmm.

[16:19:09] System audio (Accounting Superfly External unfamiliar): So for some reason, when I save this to a PDF, we lost all of the barcoding that's on here.

[16:19:16] System audio (Accounting Superfly External unfamiliar): So there are barcodes that we use to scan in This just allows us to post faster.

[16:19:25] System audio (Accounting Superfly External unfamiliar): So once this is once this is complete, we would go into the system, scan this. It would bring up this assembly.

[16:19:36] System audio (Accounting Superfly External unfamiliar): And we would post whatever we made.

[16:19:41] System audio (Accounting Superfly External unfamiliar): And so this... The only the only data entry it this point is the quantity.

[16:19:46] System audio (Accounting Superfly External unfamiliar): If it's changed, and if it's not changed, then it just gets posted.

[16:19:52] System audio (Accounting Superfly External unfamiliar): And maybe I'll show you this.

[16:19:53] Microphone: Is there an... A comparison or some sort of checks and balance to make sure what was sent is what returned or

[16:20:03] System audio (Accounting Superfly External unfamiliar): Manual, really.

[16:20:04] Microphone: Okay.

[16:20:10] System audio (Accounting Superfly External unfamiliar): Yeah. We don't so it's it's done... It's on here.

[16:20:14] System audio (Accounting Superfly External unfamiliar): This is where we receive it. So we know I think I did I not, I can send you a copy of one that's been completed.

[16:20:33] Microphone: Perfect. Thank you.

[16:20:36] System audio (Accounting Superfly External unfamiliar): Yep. I should have done that.

[16:20:39] System audio (Accounting Superfly External unfamiliar): Because what we do is we when this is picked, the person who's putting together the assembly, They write down and

[16:20:53] System audio (Accounting Superfly External unfamiliar): hang

[16:20:53] System audio (Accounting Superfly External unfamiliar): on a second. I did send it.

[16:20:54] Microphone: So there's a, there's a place that has a list of the... All the assembly orders that are out out for build.

[16:21:08] System audio (Accounting Superfly External unfamiliar): Again, the ones that leave the building, we keep just a manual list. We just write down the assembly number.

[16:21:14] System audio (Accounting Superfly External unfamiliar): The date it went out, who it went to, and the expected return date.

[16:21:17] Microphone: Okay.

[16:21:18] System audio (Accounting Superfly External unfamiliar): It's just manual.

[16:21:19] Microphone: Okay.

[16:21:20] System audio (Accounting Superfly External unfamiliar): Yep.

[16:21:23] System audio (Accounting Superfly External unfamiliar): In Edmonton, we had lots of home packagers. We were sending out, like, hundreds of these a week.

[16:21:29] System audio (Accounting Superfly External unfamiliar): To, you know, between ten and sometimes up to twenty people. And so it was a much more... It was all done in a spreadsheet We just do it manually now.

[16:21:43] System audio (Accounting Superfly External unfamiliar): But... Yeah. So we will record you know... So in order to make this is a one this is a Yep. Okay. So this is, yeah, this is two flies in a pack.

[16:22:00] System audio (Accounting Superfly External unfamiliar): So we're making 384. So it tells us we need and this is all in the bill of materials.

[16:22:07] System audio (Accounting Superfly External unfamiliar): So it tells us the different components we need and how many.

[16:22:10] System audio (Accounting Superfly External unfamiliar): So in order to make 384, we need 64 dozen flies.

[16:22:15] System audio (Accounting Superfly External unfamiliar): And so whoever's putting this together will write down the quantities check marks, They'll also validate the UPC.

[16:22:24] System audio (Accounting Superfly External unfamiliar): So when we when we have this insert, this is the insert that has the product data on it.

[16:22:31] Microphone: Mhmm.

[16:22:32] System audio (Accounting Superfly External unfamiliar): It has the UPC. We'll make sure that the UPC matches. That's the most important thing.

[16:22:35] Microphone: K.

[16:22:38] System audio (Accounting Superfly External unfamiliar): When it comes back, we record the master packs. So in this case, there would be whatever it is. Because you have master packs of six. So 32 master packs or... No. 64 master packs.

[16:22:56] System audio (Accounting Superfly External unfamiliar): My math, I'm tired today.

[16:22:57] System audio (Accounting Superfly External unfamiliar): Anyhow, so we will record the number of master packs

[16:23:00] Microphone: Mhmm.

[16:23:01] System audio (Accounting Superfly External unfamiliar): how many per... The quantity, in each. Make sure that this total received is three eighty four that matches that.

[16:23:08] System audio (Accounting Superfly External unfamiliar): That's the check-in balance.

[16:23:08] Microphone: Okay.

[16:23:11] Microphone: Is there any concerns or any issues with that process?

[16:23:17] System audio (Accounting Superfly External unfamiliar): No. Not really.

[16:23:19] System audio (Accounting Superfly External unfamiliar): Some of our bill of materials are not up to date.

[16:23:22] System audio (Accounting Superfly External unfamiliar): So that is an issue.

[16:23:25] System audio (Accounting Superfly External unfamiliar): I was thinking about how we were gonna be able to get that cleaned up because yeah.

[16:23:35] System audio (Accounting Superfly External unfamiliar): I I try to yeah. They... So so one of the tasks will be to validate the bill of materials.

[16:23:45] Microphone: K. Yeah. We can, one of the things I'm gonna do is build what's called an MCP connection. So you could actually talk with Claude and have a conversation and actually have it, if you want, go in and update these things if you say, hey. I want you to add 5% to every

[16:24:01] System audio (Accounting Superfly External unfamiliar): Oh

[16:24:03] Microphone: Item for 2027.

[16:24:07] Microphone: You, with that permission, could go and do that.

[16:24:11] Microphone: In a natural language format.

[16:24:17] System audio (Accounting Superfly External unfamiliar): That'd be

[16:24:17] System audio (Accounting Superfly External unfamiliar): amazing.

[16:24:21] System audio (Accounting Superfly External unfamiliar): Yeah. Wow.

[16:24:23] System audio (Accounting Superfly External unfamiliar): So in terms of the barcodes, what we use it for, so when we so this was the task that we talked about way back when in Max where I said, okay. So now we know we need to

[16:24:38] Microphone: Mhmm.

[16:24:40] System audio (Accounting Superfly External unfamiliar): make this.

[16:24:41] System audio (Accounting Superfly External unfamiliar): So then I manually have to enter this into the system.

[16:24:47] Microphone: Mhmm.

[16:24:47] System audio (Accounting Superfly External unfamiliar): And then manually print this.

[16:24:51] System audio (Accounting Superfly External unfamiliar): And then when Hongmei is putting the packaging together, she'll she knows well, I can I can show you exactly? So I did this just today.

[16:25:13] System audio (Accounting Superfly External unfamiliar): So these are flies that we needed to that we had the inventory on hand to make today.

[16:25:18] Microphone: Mhmm.

[16:25:19] System audio (Accounting Superfly External unfamiliar): A lot of them you know, were short.

[16:25:24] System audio (Accounting Superfly External unfamiliar): And I was able to... So what happens is this is, like, the critical situation where we actually have an order for it.

[16:25:37] Microphone: Mhmm.

[16:25:38] System audio (Accounting Superfly External unfamiliar): And we don't have enough to fill it.

[16:25:38] Microphone: Yep.

[16:25:41] System audio (Accounting Superfly External unfamiliar): Once I've oh, yeah. We talked about all this.

[16:25:44] System audio (Accounting Superfly External unfamiliar): Once I've once we've... So I'll create these individual assemblies.

[16:25:54] System audio (Accounting Superfly External unfamiliar): You know, figure out how many that we need did the assembly, and then I have to go into

[16:26:00] Microphone: Mhmm.

[16:26:01] System audio (Accounting Superfly External unfamiliar): Crystal and print them one at a time.

[16:26:06] System audio (Accounting Superfly External unfamiliar): And that so I'm just copying and copying and pasting this number into this one at a time.

[16:26:20] System audio (Accounting Superfly External unfamiliar): And then printing.

[16:26:21] System audio (Accounting Superfly External unfamiliar): So then Hongmei would get this.

[16:26:24] System audio (Accounting Superfly External unfamiliar): She would actually, hang on a second.

[16:26:31] System audio (Accounting Superfly External unfamiliar): For her to prepare all of these, what I did for her today, was I took this information, and I put it into this spreadsheet.

[16:26:45] System audio (Accounting Superfly External unfamiliar): So

[16:26:45] System audio (Accounting Superfly External unfamiliar): that

[16:26:49] System audio (Accounting Superfly External unfamiliar): by she goes into each of these bins and physically picks a sample.

[16:26:55] System audio (Accounting Superfly External unfamiliar): Of the finished good that we send out for packaging. That's a double check so the packager knows exactly what the finished good is supposed to look like.

[16:27:04] System audio (Accounting Superfly External unfamiliar): What it it gives us a double check on the UPC code.

[16:27:10] System audio (Accounting Superfly External unfamiliar): That we've picked the right bulk. And so she'll go through the a to zed stacks, and pull all these samples.

[16:27:17] System audio (Accounting Superfly External unfamiliar): And put them in individual bags to go out as packages.

[16:27:22] System audio (Accounting Superfly External unfamiliar): Then we sort it by the insert, and she'll start running these through the printer.

[16:27:32] System audio (Accounting Superfly External unfamiliar): So this at every change, in this packaging insert, she has to physically change the media that's going through it.

[16:27:41] Microphone: Yep.

[16:27:45] System audio (Accounting Superfly External unfamiliar): And that's

[16:27:46] System audio (Accounting Superfly External unfamiliar): where we talked about back

[16:27:43] Microphone: K.

[16:27:45] Microphone: Mhmm.

[16:27:47] System audio (Accounting Superfly External unfamiliar): and having this all mean, that would be incredible. So she does that in the way that she does that right now.

[16:27:55] System audio (Accounting Superfly External unfamiliar): And it may all be for naught.

[16:27:59] System audio (Accounting Superfly External unfamiliar): Is she'll scan she'll scan this in that will populate the insert to print.

[16:28:12] System audio (Accounting Superfly External unfamiliar): So she knows she has to print 384, so she opens up the program in bartender.

[16:28:17] System audio (Accounting Superfly External unfamiliar): Scans the item, tells it to print 384, hits enter, and it does its thing.

[16:28:23] System audio (Accounting Superfly External unfamiliar): When it comes back and it's finished, I use this barcode to bring up the assembly to post to finish it. And that

[16:28:43] System audio (Accounting Superfly External unfamiliar): So these

[16:28:43] System audio (Accounting Superfly External unfamiliar): are the ones that I did today.

[16:28:48] System audio (Accounting Superfly External unfamiliar): And

[16:28:48] System audio (Accounting Superfly External unfamiliar): so

[16:28:49] System audio (Accounting Superfly External unfamiliar): I will scan this in. It'll bring up this.

[16:28:54] System audio (Accounting Superfly External unfamiliar): I double check the quantity completed, which Hongmei writes down.

[16:28:59] System audio (Accounting Superfly External unfamiliar): To make sure that it's correct. I double check this to this.

[16:29:03] System audio (Accounting Superfly External unfamiliar): And then I just hit post.

[16:29:05] Microphone: K.

[16:29:10] Microphone: Okay.

[16:29:18] Microphone: K.

[16:29:20] System audio (Accounting Superfly External unfamiliar): So that was... Yeah.

[16:29:24] System audio (Accounting Superfly External unfamiliar): So back back to forms.

[16:29:25] System audio (Accounting Superfly External unfamiliar): Of what I sent you. So that's the MO assembly. Yeah.

[16:29:29] System audio (Accounting Superfly External unfamiliar): And then the the other form I sent you was just this purchase order.

[16:29:32] Microphone: Mhmm.

[16:29:34] System audio (Accounting Superfly External unfamiliar): Which again, is very straightforward.

[16:29:36] System audio (Accounting Superfly External unfamiliar): It's basically

[16:29:39] Microphone: But no expected arrival date.

[16:29:42] System audio (Accounting Superfly External unfamiliar): Well, that's because I don't know.

[16:29:43] Microphone: Okay.

[16:29:46] System audio (Accounting Superfly External unfamiliar): And we should be telling the vendor when we need it by.

[16:29:52] System audio (Accounting Superfly External unfamiliar): But nine times out of 10, telling us when we can have it.

[16:29:57] System audio (Accounting Superfly External unfamiliar): Because most of this stuff

[16:29:55] Microphone: Yeah.

[16:29:56] Microphone: Okay.

[16:30:00] System audio (Accounting Superfly External unfamiliar): is OEM.

[16:30:04] System audio (Accounting Superfly External unfamiliar): You know, their producing product for me with my name on it.

[16:30:07] Microphone: Mhmm.

[16:30:08] System audio (Accounting Superfly External unfamiliar): And it's going into a production. It's not like they have it on the shelf, and they can

[16:30:12] Microphone: Mhmm. Yep.

[16:30:13] System audio (Accounting Superfly External unfamiliar): ship it right away.

[16:30:19] Microphone: While I'm thinking about... Can you send me the fly buying calc?

[16:30:25] System audio (Accounting Superfly External unfamiliar): Even though it's a big mess,

[16:30:26] Microphone: Yes. Yeah.

[16:30:28] Microphone: I love messes.

[16:30:31] Microphone: Dig into it and see what's going on.

[16:30:34] Microphone: Try and... So the the reason I'm asking, there's a lot of queries in the background.

[16:30:39] System audio (Accounting Superfly External unfamiliar): Lots.

[16:30:39] Microphone: And what I'm starting to build is I need to give you or I need to get access to your server to kinda build, like, a discovery SQL script? Or, like, a copy of your SQL database.

[16:30:56] Microphone: To start preparing, like, the data migration excluding all of the data that you don't want.

[16:31:05] Microphone: Just kinda, like, interfacing that. So that's why I asked for the the flyby and calc and in its raw form.

[16:31:18] System audio (Accounting Superfly External unfamiliar): So, yeah,

[16:31:18] System audio (Accounting Superfly External unfamiliar): So,

[16:31:18] System audio (Accounting Superfly External unfamiliar): yeah, I'm gonna send you the one that I tried to clean up.

[16:31:22] Microphone: Okay.

[16:31:24] System audio (Accounting Superfly External unfamiliar): But, again, it it's got the refresh that every time I deleted the lines, they came back up.

[16:31:34] Microphone: Yep.

[16:31:36] Microphone: Okay.

[16:31:39] System audio (Accounting Superfly External unfamiliar): Okay. And then

[16:31:40] System audio (Accounting Superfly External unfamiliar): I'm gonna send you a scanned MO that has been written on.

[16:31:44] Microphone: Yes, please. Yep.

[16:31:46] System audio (Accounting Superfly External unfamiliar): And is there anything else?

[16:31:51] Microphone: Is there a receiving slip or something when you're receiving that would be great as well.

[16:32:00] Microphone: From from, like, a... From your vendor.

[16:32:06] System audio (Accounting Superfly External unfamiliar): So from the vent... So we generate nine three one two. We generate a slip One.

[16:32:42] System audio (Accounting Superfly External unfamiliar): Sorry.

[16:32:41] Microphone: That's okay.

[16:32:50] System audio (Accounting Superfly External unfamiliar): So sometimes oh, you know what? Because it's closed.

[16:33:27] System audio (Accounting Superfly External unfamiliar): Maybe I can't.

[16:33:34] System audio (Accounting Superfly External unfamiliar): I don't know why it's not, working.

[16:33:40] Microphone: And your inserts are directly onto the card and not, like, laid out and cut.

[16:33:53] Microphone: Yeah.

[16:33:54] System audio (Accounting Superfly External unfamiliar): Correct. They're all preprinted and precut.

[16:34:03] System audio (Accounting Superfly External unfamiliar): No

[16:34:00] Microphone: And that's what's a heat transfer? No.

[16:34:02] Microphone: Thermode.

[16:34:03] System audio (Accounting Superfly External unfamiliar): Note the thermal transfer.

[16:34:05] System audio (Accounting Superfly External unfamiliar): Is the fly inserts.

[16:34:07] Microphone: Okay.

[16:34:09] System audio (Accounting Superfly External unfamiliar): So the only thing do you wanna I can show you if we wanna go to the website, to the Shopify I can show you how how what's what? Or you don't need that kind of detail at this point. Yep.

[16:34:31] Microphone: No. I don't need that detail.

[16:34:33] System audio (Accounting Superfly External unfamiliar): Yeah. So the basically, the if the bill of material Nowhere do we say

[16:34:58] System audio: Whether

[16:34:59] System audio (Accounting Superfly External unfamiliar): any printing needs to be done for an insert We haven't captured that data anywhere.

[16:35:06] Microphone: Okay.

[16:35:07] System audio (Accounting Superfly External unfamiliar): We just know Like, when we when the MO says a certain insert, we know if it's printed or not printed.

[16:35:18] System audio (Accounting Superfly External unfamiliar): I can't get this receiving slip to print, but I will.

[16:35:24] System audio (Accounting Superfly External unfamiliar): Most of the time, we oh, no. It's not most of the time. Like, with flies, we get an Excel spreadsheet from the vendor that we use and just circle the the

[16:35:39] System audio (Accounting Superfly External unfamiliar): oh,

[16:35:40] System audio (Accounting Superfly External unfamiliar): maybe that's why it's not working.

[16:35:44] System audio (Accounting Superfly External unfamiliar): It's like

[16:35:58] Microphone: Okay.

[16:36:13] System audio (Accounting Superfly External unfamiliar): You know what? Remember when we... Okay.

[16:36:16] System audio (Accounting Superfly External unfamiliar): Remember we... I talked to you about recent places.

[16:36:18] Microphone: Mhmm.

[16:36:19] System audio (Accounting Superfly External unfamiliar): And I don't know why this still so I'm trying to say this.

[16:36:23] System audio (Accounting Superfly External unfamiliar): I was just in there.

[16:36:26] System audio (Accounting Superfly External unfamiliar): And how do I see it again?

[16:36:36] Microphone: So there was a place where we repin Add recent places.

[16:36:48] Microphone: So if you type in sorry. Go to... And type the Windows button and the letter e Alright. And then the

[16:37:05] System audio (Accounting Superfly External unfamiliar): Frequent folders.

[16:37:05] Microphone: And then the address bar Oh, no. There it is there. So it's recent items under 2027 home packaging.

[16:37:13] Microphone: So let's see if it's under your Sage.

[16:37:23] Microphone: I think the issue is so open the Sage again.

[16:37:29] System audio (Accounting Superfly External unfamiliar): Sorry. Open... Oh, OpenSage.

[16:37:30] Microphone: Yeah. So the issue is... I I know the issue.

[16:37:33] System audio (Accounting Superfly External unfamiliar): I see.

[16:37:34] Microphone: Your Sage had to run as administrator.

[16:37:40] Microphone: Which gets a different set of folders than everyone else.

[16:37:45] System audio (Accounting Superfly External unfamiliar): It's fine. It's temporary.

[16:37:49] System audio (Accounting Superfly External unfamiliar): No problem.

[16:37:49] Microphone: Okay.

[16:37:51] System audio (Accounting Superfly External unfamiliar): Yeah. No. I just... Yeah. That that would make sense why Sage doesn't let me do certain things.

[16:37:58] Microphone: Yep.

[16:38:01] System audio (Accounting Superfly External unfamiliar): Okay.

[16:37:59] Microphone: Yep.

[16:38:23] Microphone: Are you sending me something?

[16:38:27] System audio (Accounting Superfly External unfamiliar): Right now, no, but I can.

[16:38:27] Microphone: Okay. If you can, can you send me the bartender labels or the bartender files?

[16:38:36] System audio (Accounting Superfly External unfamiliar): I would love to.

[16:38:39] System audio (Accounting Superfly External unfamiliar): Can we just have a quick look at

[16:38:43] System audio (Accounting Superfly External unfamiliar): what that

[16:38:44] System audio (Accounting Superfly External unfamiliar): would look like because I think we probably have to upload it somewhere.

[16:39:01] System audio: Resources.

[16:39:14] Microphone: Top one, bartender labels.

[16:39:23] System audio (Accounting Superfly External unfamiliar): Done.

[16:39:23] System audio (Accounting Superfly External unfamiliar): So it's this... Basically, folder minus the UPC flies.

[16:39:30] Microphone: How big is that?

[16:39:35] System audio (Accounting Superfly External unfamiliar): Sorry.

[16:39:39] Microphone: That is That escalated quickly. There's something in there.

[16:39:46] Microphone: Yeah. That'd be great.

[16:39:47] System audio (Accounting Superfly External unfamiliar): I

[16:39:47] System audio (Accounting Superfly External unfamiliar): can just send you some sampling of it.

[16:39:49] Microphone: Yeah. That'd be great. Yes, please.

[16:39:52] System audio (Accounting Superfly External unfamiliar): Because I don't know that Oh, actually, you know what? It would be this.

[16:39:59] System audio (Accounting Superfly External unfamiliar): It's not the whole thing.

[16:40:02] System audio (Accounting Superfly External unfamiliar): Yes.

[16:40:04] Microphone: Perfect. Yeah. If you can,

[16:40:05] System audio (Accounting Superfly External unfamiliar): Yeah.

[16:40:07] Microphone: Email that or zip it and then send it over. Yeah. That'd be amazing.

[16:40:19] System audio (Accounting Superfly External unfamiliar): A lot of them are not in use.

[16:40:23] Microphone: Okay.

[16:40:25] System audio (Accounting Superfly External unfamiliar): I can see all that right now.

[16:40:28] System audio (Accounting Superfly External unfamiliar): So you know what I'm gonna do? I'm not... I'm gonna cancel this.

[16:40:31] System audio (Accounting Superfly External unfamiliar): I'm gonna... I'll send you just what we use.

[16:40:32] Microphone: Perfect. That'd be amazing. Thank you.

[16:40:35] System audio (Accounting Superfly External unfamiliar): Or just just some samples.

[16:40:38] System audio (Accounting Superfly External unfamiliar): Or you want everything?

[16:40:39] Microphone: No. Just some samples. I just wanna start

[16:40:39] System audio (Accounting Superfly External unfamiliar): Bartender.

[16:40:42] Microphone: Preparing to ingest those and so we can get rid of bartender maybe.

[16:40:50] System audio (Accounting Superfly External unfamiliar): Mike, I'm just... My brain... I said to Morgan when I was on the phone with him yesterday, I said, you know, it's not just Superfly two point o, it's Janna two point o. Like, I have to really get my head around some of this stuff.

[16:41:04] System audio (Accounting Superfly External unfamiliar): Yep.

[16:41:03] Microphone: Yeah. It's a wild world.

[16:41:09] System audio (Accounting Superfly External unfamiliar): Okay.

[16:41:14] System audio (Accounting Superfly External unfamiliar): Anything else?

[16:41:16] Microphone: Not right now. Nope.

[16:41:19] Microphone: No. If you can send me those, I can, I? I'm working through some more mock ups.

[16:41:25] Microphone: And making sure all the pages match and the forms are all the same kinda styling. So

[16:41:42] System audio (Accounting Superfly External unfamiliar): And, again, that will that's an easy global change.

[16:41:49] System audio (Accounting Superfly External unfamiliar): If we did... If because we haven't really talked about that.

[16:41:53] System audio (Accounting Superfly External unfamiliar): You know, I was thinking about the dashboard and why I get confused when I look at it.

[16:41:59] System audio (Accounting Superfly External unfamiliar): But that's all really easy to change. Right? The

[16:42:02] Microphone: Yeah.

[16:42:03] System audio (Accounting Superfly External unfamiliar): not the data, but the format.

[16:42:05] Microphone: The format. Yeah. And that's what most of the time goes into is formatting.

[16:42:13] Microphone: Data is pretty easy to manipulate these days.

[16:42:15] Microphone: I can I can massage it and and pull it pretty pretty

[16:42:22] System audio (Accounting Superfly External unfamiliar): But

[16:42:20] Microphone: Cut and dry? So

[16:42:23] System audio (Accounting Superfly External unfamiliar): so I guess that would be where I would say before you spend a bunch of time formatting things,

[16:42:27] Microphone: Okay. Sure. Yeah. I can

[16:42:29] System audio (Accounting Superfly External unfamiliar): we should talk about it.

[16:42:32] System audio (Accounting Superfly External unfamiliar): Because my brain like, I was looking at oh, I closed all my windows.

[16:42:43] System audio (Accounting Superfly External unfamiliar): I was looking at, dashboard samples.

[16:42:47] System audio (Accounting Superfly External unfamiliar): No. I think it's on my other computer.

[16:42:50] System audio (Accounting Superfly External unfamiliar): Just because I couldn't whenever you sort of flashed me the that

[16:42:56] Microphone: Mhmm.

[16:42:57] System audio (Accounting Superfly External unfamiliar): the dashboard, I get overwhelmed And so I was trying to think of ways that I could compartmentalize some of that or reverse text or color or charts or not. Like, I just didn't know how So, again, before well, it's kinda like with the website.

[16:43:17] System audio (Accounting Superfly External unfamiliar): You know, with the Shopify website. Like, you got all the info up there, and then we just kind of worked together to make it

[16:43:23] Microphone: Yeah.

[16:43:24] System audio (Accounting Superfly External unfamiliar): work. Do know what I mean?

[16:43:26] Microphone: I I I need to, like, give it something to build on.

[16:43:30] System audio (Accounting Superfly External unfamiliar): For sure.

[16:43:31] Microphone: And

[16:43:31] System audio (Accounting Superfly External unfamiliar): For sure. No. And I don't I don't wanna sacrifice any of the function for the form.

[16:43:36] System audio (Accounting Superfly External unfamiliar): Form is the last part.

[16:43:38] System audio (Accounting Superfly External unfamiliar): Yeah.

[16:43:38] Microphone: Yeah. So I... I'll give it something. I'll get it to build

[16:43:38] System audio (Accounting Superfly External unfamiliar): Yeah.

[16:43:41] Microphone: The the bones, the skeleton.

[16:43:46] Microphone: And then we can make it look pretty.

[16:43:46] System audio: Yep.

[16:43:49] Microphone: And then I'm hoping to get that sheet from you. I'll be able to then send a request to you. You can send it to Morgan to give me a copy maybe of just your entire database.

[16:44:01] Microphone: If you're okay that.

[16:44:02] System audio (Accounting Superfly External unfamiliar): What's she what's she to me?

[16:44:03] Microphone: The flyby and calc.

[16:44:04] System audio (Accounting Superfly External unfamiliar): I mean, what what oh, I think I... Didn't I hit send already?

[16:44:08] Microphone: Nothing in yet.

[16:44:09] System audio (Accounting Superfly External unfamiliar): Nope.

[16:44:10] System audio (Accounting Superfly External unfamiliar): No. I... Oh, you know why? Because I was gonna look for the manual.

[16:44:13] System audio (Accounting Superfly External unfamiliar): Or do you just want it?

[16:44:14] Microphone: Just send it over. Yep.

[16:44:16] System audio: You got it.

[16:44:17] Microphone: And then if I can get a copy of the database, I can start kinda poking through it.

[16:44:24] Microphone: To, to start planning for the the migration, and then I can actually show you data that is your data that's not made up, and then maybe that'll help your mind a of seeing things that are yours.

[16:44:41] Microphone: And not seeing things that are just made up.

[16:44:45] System audio (Accounting Superfly External unfamiliar): Yeah. I just I have to learn how to use it.

[16:44:51] System audio (Accounting Superfly External unfamiliar): And it has to work with the way my brain works. I mean, I guess

[16:44:53] Microphone: Mhmm.

[16:44:56] System audio (Accounting Superfly External unfamiliar): everybody gets to customize their own dashboard. Right? I mean, it's not sort of the new software that lets everybody do whatever

[16:45:00] Microphone: Choose your own adventure.

[16:45:03] System audio (Accounting Superfly External unfamiliar): Yes.

[16:45:04] Microphone: Yeah. Goosebumps all over again.

[16:45:07] System audio (Accounting Superfly External unfamiliar): Oh my god.

[16:45:11] System audio (Accounting Superfly External unfamiliar): Yeah.

[16:45:11] System audio (Accounting Superfly External unfamiliar): Okay.

[16:45:13] System audio (Accounting Superfly External unfamiliar): Okay.

[16:45:17] System audio (Accounting Superfly External unfamiliar): So I have the info.

[16:45:23] System audio (Accounting Superfly External unfamiliar): To send you then you'll let me know if there's anything else that you need. And I'm gonna do this right now before I get up the... Off the desk.

[16:45:33] Microphone: K.

[16:45:35] System audio (Accounting Superfly External unfamiliar): And then yeah, you'll let me know if there's anything else.

[16:45:41] System audio (Accounting Superfly External unfamiliar): That you need, I guess.

[16:45:41] Microphone: Yep.

[16:45:48] System audio (Accounting Superfly External unfamiliar): Anything I need to think about?

[16:45:52] Microphone: Which functions you wanna tackle next?

[16:45:57] System audio (Accounting Superfly External unfamiliar): I I have got a call with the on my list for tomorrow is the new accountant.

[16:46:04] Microphone: Perfect.

[16:46:04] System audio (Accounting Superfly External unfamiliar): To talk about getting the software because I think that's well, obviously, it's key.

[16:46:13] System audio (Accounting Superfly External unfamiliar): But... Yeah. And in terms of functions,

[16:46:20] System audio: I don't know

[16:46:29] System audio (Accounting Superfly External unfamiliar): I'm not really sure. I mean, I don't know if you know, we've kind of got the the the key things

[16:46:37] Microphone: Mhmm.

[16:46:37] System audio (Accounting Superfly External unfamiliar): to get us up and running. And then phase two, we get into some of the more automation and you know, like, I... Right now, we're gonna still be picking manually.

[16:46:52] System audio (Accounting Superfly External unfamiliar): Know? But yeah, I don't I don't

[16:46:54] Microphone: Okay. No.

[16:46:54] System audio (Accounting Superfly External unfamiliar): don't know.

[16:46:55] System audio (Accounting Superfly External unfamiliar): You you you tell me. I don't know what

[16:46:57] Microphone: Send it over. Let me figure out where we're at from a data perspective I'll keep working on some mock ups, and then maybe we can just do a review session.

[16:47:05] Microphone: Where I, go through it and iterate a bit.

[16:47:12] System audio (Accounting Superfly External unfamiliar): Yeah. Because, basically, we have one, two... We only got two more Wednesdays before you're done. Or is is the sixteenth the last one or the sixteenth is canceled? I can't remember.

[16:47:23] Microphone: Hi.

[16:47:25] Microphone: I only have one meeting a week, it's fine.

[16:47:26] System audio (Accounting Superfly External unfamiliar): I think that

[16:47:27] Microphone: Alright. Sixteenth on there. Yep.

[16:47:30] System audio (Accounting Superfly External unfamiliar): Okay. So oh my... Can you imagine that's only one, two, three weeks away?

[16:47:36] Microphone: I know. It's crazy.

[16:47:40] System audio (Accounting Superfly External unfamiliar): Yeah.

[16:47:40] System audio (Accounting Superfly External unfamiliar): But, so I think what I would like to do is and I don't mind making more time, Mike, if we need more time.

[16:47:48] System audio (Accounting Superfly External unfamiliar): But I think we should kind of set a goal for what we wanna have accomplished before we break for the holiday.

[16:47:55] Microphone: Okay.

[16:47:58] System audio (Accounting Superfly External unfamiliar): And then that will help me focus because I can get as you just saw today, way off like,

[16:48:05] Microphone: K.

[16:48:06] Microphone: Let me, let me review what I got I'll get back to you. Maybe I can email you on, on Friday and just say

[16:48:09] System audio: Yes.

[16:48:12] System audio (Accounting Superfly External unfamiliar): Sure.

[16:48:14] Microphone: Janna where we are at.

[16:48:18] Microphone: Done.

[16:48:21] System audio (Accounting Superfly External unfamiliar): Very good.

[16:48:22] System audio (Accounting Superfly External unfamiliar): Alright. So I will send you some stuff now, and wait to hear from you on Friday or before beforehand if

[16:48:28] Microphone: Perfect. Sounds good to me.

[16:48:29] System audio (Accounting Superfly External unfamiliar): you need anything else.

[16:48:31] System audio (Accounting Superfly External unfamiliar): Okay. Thank you very much.

[16:48:31] Microphone: Thanks, Janna. Bye for now.

[16:48:33] System audio (Accounting Superfly External unfamiliar): This is way too much fun. I'm a little nervous, but I'm optimist... Cautiously optimist

[16:48:38] Microphone: It's it's a good time. Yeah.

[16:48:40] System audio (Accounting Superfly External unfamiliar): Okay. Thank you, Ike.

[16:48:42] Microphone: Welcome. Bye for now.

[16:48:43] System audio (Accounting Superfly External unfamiliar): Take care.

[16:48:44] System audio (Accounting Superfly External unfamiliar): Bye.

<!-- granola:end -->

## Follow-up

