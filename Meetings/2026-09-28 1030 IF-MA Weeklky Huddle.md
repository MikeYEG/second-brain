---
type: meeting
date: 2026-09-28
time: "10:30"
attendees: ["Mike Alexander", "Ivan Filippov"]
project: 
source: granola
granola_id: 22817b8a-81e0-439c-860e-8ce0109935b2
granola_url: https://notes.granola.ai/d/22817b8a-81e0-439c-860e-8ce0109935b2
granola_updated: 2026-09-28T10:57:45.690-06:00
updated: 2026-11-21
tags: [meeting]
---
# IF/MA Weeklky Huddle

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-09-28 10:30 · [open in Granola](https://notes.granola.ai/d/22817b8a-81e0-439c-860e-8ce0109935b2)
> **Attendees:** Mike Alexander (mike@40two.ca), Ivan Filippov (Ivan@40two.ca)

## Summary

### Weekend Catch-up

- Ivan visited Athabasca Saturday, Asia Fest (Asian night market, Windermere) Sunday
  - \~150 stalls, food and trinkets, runs Fri/Sat/Sun
- Mike attended the racetrack Friday

### TitanLogix Breach Response

- TitanLogix got breached via their ClickOnce deployment server
  - Server was on a separate internet connection but not kept up to date
- Morgan called Ivan to help, asking for two deliverables by October 2nd:
  1. New ClickOnce deployment server on AWS
  2. Rebuild of a SQL Server
- Accurate (Morgan’s team) couldn’t meet the Oct 2nd deadline due to internal process issues, so Ivan is taking both on
- Ivan billing the customer directly, not Accurate
  - Primary contact: Eric (Dan and Rob on email chains)
- Ivan’s approach: fully infrastructure-as-code (Terraform + Ansible)
  - Builds firewall rules, network config, S3 buckets on AWS
  - If breached again: delete everything and rebuild from scratch
- ClickOnce server: deploying on Linux (not Windows IIS) for smaller attack surface
- SQL Server work blocked on Accurate granting network/ESXi access (not yet received)
- Breach investigation underway; unclear if Accurate or an incident response partner is handling it
- Ivan to redirect future Morgan referrals through 40two if preferred

### YouTube Live Now Button and Genuine Player

- Both features ready to go live anytime
- YouTube Statistics API optimized to stay within 10,000 daily call limit
  - Plenty of headroom to add TFO and monitor more shows per site
- Ivan can push both live today

### Dark Mode Feedback

- Ivan did a first pass; mostly good but a few blocks need polish
- Writing up feedback for the developer to fix before it goes to a previewable state

### PuckDoku / Taylor Discussion

- Taylor looking for validation on whether Mike G is genuinely interested in putting PuckDoku on the sites
  - Ivan’s read: Mike G is interested but will want a clear benefit to the Nation Network
  - Suggested angle: first-party data collection as the value exchange
  - Taylor understands that adding it would displace an ad slot or revenue-generating placement
- Ivan told Taylor to go back to Mike G with a concrete proposal on monetization or network benefit
- Outcome pending Mike G’s response

### Next Steps

- **Push YouTube Live Now button and Genuine Player live** (Ivan)

  Both are ready; Ivan confirmed he can do both today.
- **Write up dark mode feedback for developer** (Ivan)

  A few blocks need polish before pushing to a previewable state.
- **Meet with TitanLogix to confirm ClickOnce requirements** (Ivan)

  Previous meeting was canceled; requirements shifted after their internal meeting. Need to confirm before finalizing quote.
- **Chase Accurate for ESXi/network access** (Ivan)

  SQL Server rebuild is blocked until access is granted.

## My notes

_None_

## Transcript

[11:32:05] System audio: Good morning.

[11:32:10] System audio (Ivan Filippov): I'm doing all right, and how are you?

[11:32:21] System audio (Ivan Filippov): It

[11:32:22] System audio (Ivan Filippov): was good.

[11:32:24] System audio (Ivan Filippov): Yeah, it was, uh, it was good.

[11:32:27] System audio (Ivan Filippov): Yeah.

[11:32:28] System audio (Ivan Filippov): Um, Bunch of stuff.

[11:32:33] System audio (Ivan Filippov): Went to, went to Athabasca on Saturday, yesterday did some stuff, went to that Asian night market.

[11:32:42] System audio (Ivan Filippov): In Windermere. That was fun.

[11:32:45] System audio (Ivan Filippov): Oh.

[11:32:48] System audio (Ivan Filippov): Yeah.

[11:32:50] System audio (Ivan Filippov): We've got like 150 stalls.

[11:32:55] System audio (Ivan Filippov): Food.

[11:32:56] System audio (Ivan Filippov): Widgets and trinkets.

[11:32:58] System audio (Ivan Filippov): Asia Fest, I think, is the official name.

[11:33:01] System audio (Ivan Filippov): Yeah, so they run it for 3 nights.

[11:33:06] System audio (Ivan Filippov): Um, Friday, Saturday, Sunday.

[11:33:10] System audio (Ivan Filippov): And, uh, it was good. I got some cool trinkets and wife ate some snacks.

[11:33:16] System audio (Ivan Filippov): So it was good.

[11:33:18] System audio (Ivan Filippov): I heard you made it out to the, to the racetrack. How was that on Friday?

[11:34:29] System audio: This?

[11:34:43] System audio (Ivan Filippov): Uh, if

[11:34:44] System audio (Ivan Filippov): you go to enough of these, you sort of realize that the play is to take the $85 they give you, cash it out immediately.

[11:34:53] System audio (Ivan Filippov): And then go buy yourself a McDonald's on the way home.

[11:35:07] System audio (Ivan Filippov): Mm-hmm.

[11:35:13] System audio: Yeah.

[11:35:15] System audio (Ivan Filippov): No, the, uh, the First year I did that.

[11:35:23] System audio (Ivan Filippov): Probably like 5 years ago or 6 years ago or whenever I did that one first time.

[11:35:29] System audio (Ivan Filippov): They had They had people like standing around the machines that would like give you like tips and tricks.

[11:35:39] System audio (Ivan Filippov): I think the first year, and I don't know if it was just luck or I just got really good tips and tricks, but I think I made like $400 or something like that.

[11:35:48] System audio (Ivan Filippov): And then they, and then they stopped giving tips.

[11:35:52] System audio (Ivan Filippov): Yeah.

[11:35:55] System audio (Ivan Filippov): Yeah.

[11:36:11] System audio: Mm-hmm.

[11:36:16] System audio (Ivan Filippov): Yeah.

[11:36:18] System audio (Ivan Filippov): How was the rest of your weekend? Hmm.

[11:37:12] System audio: Oh.

[11:37:18] System audio (Ivan Filippov): Nice.

[11:37:32] System audio (Ivan Filippov): Oh.

[11:37:41] System audio (Ivan Filippov): Sure.

[11:37:43] System audio (Ivan Filippov): Fair, fair.

[11:37:45] System audio (Ivan Filippov): Yeah.

[11:37:48] System audio (Ivan Filippov): Yeah, it was, it was good.

[11:37:51] System audio (Ivan Filippov): Uh, look.

[11:37:52] System audio (Ivan Filippov): Did a first pass on the.

[11:37:57] System audio (Ivan Filippov): Dark mode.

[11:37:58] System audio (Ivan Filippov): I took a quick look at the end of last week and it's mostly good, but there's a few blocks that don't quite look as nice in dark mode as you'd want them to. So I'm going to write up a bunch of feedback for him to fix, but that's working well.

[11:38:15] System audio (Ivan Filippov): Um, I don't know if you're still keeping up to date with Morgan about the happenings on about Shift customers and stuff, but, uh, last week they, they had a, a bit of a kerfuffle. Morgan called me out of the blue asking for help.

[11:38:31] System audio (Ivan Filippov): Uh, with TitanLogix.

[11:38:33] System audio (Ivan Filippov): So they got breached.

[11:38:37] System audio (Ivan Filippov): Um, their ClickOnce deployment server. I mean, like the way that it was set up, the way Morgan explained it to me, at least it was set up in a clever way where it had its own internet connection. And connected the rest of the network. Like, it was done in as safe a way as possible.

[11:38:54] System audio (Ivan Filippov): But the safer way would have been to keep it up to date, but, you know, it was still done well.

[11:39:00] System audio (Ivan Filippov): Keeping it on a separate internet connection and all that.

[11:39:03] System audio (Ivan Filippov): But anyway, it got breached. So Morgan's calling me and he goes, hey, do you want to build them a new server on AWS to host their ClickOnce connections? And I'm like, yeah, yeah, okay. good. So then I book a meeting with ClickOnce to get the requirements and then they cancel it. And then the next day we get an email from, from them saying, oh yeah, we need you to rebuild a SQL Server for us for this, this thing and then also build this other thing.

[11:39:31] System audio (Ivan Filippov): And I'm like, yeah, no problem. I'll definitely take care of this other thing, the ClickOnce deployment thing, and Morgan will provide an answer for the other thing with his team. Then Morgan calls me a couple hours later. Oh, I'm sorry. And the customer sets an October 2nd deadline.

[11:39:45] System audio (Ivan Filippov): Yeah. So Morgan calls me a couple hours later. He's like, hey, so it's really unrealistic for Accurate to be able to build an SQL Server by October 2nd. Um, so can you take both of those on? And I'm like, why is it unrealistic? And he's like, ah, you know.

[11:40:06] System audio (Ivan Filippov): To be honest with you, Accurate's project management.

[11:40:09] System audio (Ivan Filippov): Process is really ridiculous and we can't get anything done in that amount of time.

[11:40:16] System audio (Ivan Filippov): Hello.

[11:40:17] System audio (Ivan Filippov): I guess I can take both on. That's easy enough.

[11:40:22] System audio (Ivan Filippov): But yeah,

[11:40:23] System audio (Ivan Filippov): no, anyway, so that's, that's all happening. So I'm going to take a couple of days to get those things done.

[11:40:32] System audio (Ivan Filippov): This week.

[11:40:34] System audio (Ivan Filippov): The, um, Um.

[11:40:43] System audio (Ivan Filippov): I'll

[11:40:43] System audio (Ivan Filippov): show you once it's done. I'm doing something different with this deployment. It's going to be fully infrastructure as code.

[11:40:53] System audio (Ivan Filippov): So that you have a little Terraform and Ansible playbook, you run it, it builds out the stuff, the firewall rules, the network stuff, the S3 buckets on AWS, and then it they ever get breached again, it just deletes everything and rebuilds it from scratch.

[11:41:12] System audio (Ivan Filippov): Yeah.

[11:41:13] System audio (Ivan Filippov): So that was, that was the excitement around the end of last week.

[11:41:28] System audio: Yeah.

[11:41:30] System audio (Ivan Filippov): Yeah, that'll be built directly.

[11:41:38] System audio (Ivan Filippov): Why did you want

[11:41:39] System audio (Ivan Filippov): it to go through 42? I'm assuming Morgan would have called you probably if you wanted that.

[11:42:32] System audio (Ivan Filippov): What, uh, what's his issue? Is he, is he mad at you?

[11:42:52] System audio: Mm-hmm.

[11:42:58] System audio: Right.

[11:43:01] System audio (Ivan Filippov): Right.

[11:43:10] System audio (Ivan Filippov): Uh, well, I'm

[11:43:11] System audio (Ivan Filippov): billing the customer directly, not accurate.

[11:43:16] System audio (Ivan Filippov): So I'm

[11:43:17] System audio (Ivan Filippov): gonna, I'm gonna try to be fair. If I was billing accurate, I would have billed a lot.

[11:43:33] System audio (Ivan Filippov): I'm

[11:43:33] System audio (Ivan Filippov): work— I'm working with a gentleman named Eric and a gentleman named Uh, let me look.

[11:43:42] System audio (Ivan Filippov): Eric? And then Dan and Rob are on the email chains, but it's primarily Eric that I'm working with.

[11:43:51] System audio (Ivan Filippov): Yeah.

[11:43:53] System audio (Ivan Filippov): Um, if the next time this comes up, I could redirect Morgan to 42 if you want.

[11:44:22] System audio: All right.

[11:44:24] System audio (Ivan Filippov): Um, yeah, other than that, um, I saw your note about the, um, Ah, brain fart.

[11:44:38] System audio (Ivan Filippov): Uh, yes.

[11:44:41] System audio (Ivan Filippov): Yes, the— no, sorry, the genuine player. I saw your note about the genuine player. I saw Emil's note about the live note button.

[11:44:48] System audio (Ivan Filippov): Um, so those, those can go live.

[11:44:52] System audio (Ivan Filippov): Anytime.

[11:44:54] System audio (Ivan Filippov): I've optimized the— because we only get We only get 10,000 API calls.

[11:45:05] System audio (Ivan Filippov): Google's YouTube API Statistics API per day.

[11:45:10] System audio (Ivan Filippov): Um, which means that, you know, we have so many sites, but we have so many shows per— like, there's like 2 shows per site.

[11:45:20] System audio (Ivan Filippov): And then we want to check every couple minutes and etc., so on and so forth. So anyway, there's a couple clever things in there to save on that API token thing. So we've got lots of headroom if we wanted to add TFO. to it, to a Live Now button, and if we wanted to monitor more shows per site.

[11:45:38] System audio (Ivan Filippov): But yeah.

[11:45:41] System audio (Ivan Filippov): That's fairly optimized. So I'm pretty comfortable with going live with that.

[11:45:46] System audio (Ivan Filippov): Whenever.

[11:45:52] System audio (Ivan Filippov): Yeah, I

[11:45:53] System audio (Ivan Filippov): can, I can do both of those today.

[11:45:58] System audio (Ivan Filippov): Um.

[11:46:01] System audio (Ivan Filippov): Yeah.

[11:46:18] System audio: Mm-hmm.

[11:46:29] System audio (Ivan Filippov): Mm-hmm.

[11:46:34] System audio (Ivan Filippov): Mm-hmm.

[11:46:40] System audio (Ivan Filippov): Yeah, no, that sounds, sounds good to me.

[11:46:45] System audio (Ivan Filippov): Yeah, if you get access to the tool, we can see, uh, We can see what they wanted, and then maybe we can ask them if they're happy with it.

[11:46:57] System audio (Ivan Filippov): Go from there.

[11:47:12] System audio (Ivan Filippov): Yeah.

[11:47:14] System audio (Ivan Filippov): I don't know.

[11:47:18] System audio (Ivan Filippov): I gotta— I'm trying to meet with them this afternoon to get some things before I actually send them a quote, because I, like, Morgan sort of threw me into the middle of it, and then I tried to I think I might have to have a meeting with them to understand like their actual requirements. And then they booked one with me and then they canceled because they had an internal meeting and then the internal meeting changed a bunch of their requirements and they sent it in an email and the email sort Of changed a bunch of the stuff Morgan and I talked about, so I really want to have a meeting with them to understand what they want. Like a ClickOne server is just a web server serving like a couple.m. MSIs and.application files, right? Like it's really straightforward, but I want to make sure that I understand their deployment process too, because I'm going to try to deploy it on Linux as opposed to Windows IIS. Just because it's a much smaller attack surface, a lot easier to harden.

[11:48:11] System audio (Ivan Filippov): So.

[11:48:13] System audio (Ivan Filippov): Anyway, yeah, I'm going to try to have a meeting with them and then depending on the meeting, I'll get it done. But realistically, I already built out all of the scripts to deploy it on AWS. I just need access to their account and deploying that'll be easy. And the SQL Server thing, that all depends on when Accurate gives me access to their network.

[11:48:39] System audio (Ivan Filippov): Which they haven't yet, so.

[11:48:44] System audio (Ivan Filippov): Oh,

[11:48:44] System audio (Ivan Filippov): they were going to give me a backup, but I still need to be able to get into their ESXi host, right, to build a VM.

[11:48:53] System audio (Ivan Filippov): Yeah.

[11:48:57] System audio (Ivan Filippov): Yeah, and apparently there's like a breach investigation. I don't know who's doing that, if they have an incident response partner or Accurate's doing that, but based on what Morgan told me, I wouldn't trust Accurate with shit.

[11:49:26] System audio (Ivan Filippov): Will

[11:49:27] System audio (Ivan Filippov): do, pal.

[11:49:28] System audio (Ivan Filippov): Awesome.

[11:49:30] System audio (Ivan Filippov): Yeah. Oh, sorry. One thing that I forgot to ask and I wanted to, how did your experimentation with your ManageWP Claude automatic stuff? Go.

[11:49:48] System audio (Ivan Filippov): Okay.

[11:49:56] System audio (Ivan Filippov): Mm-hmm.

[11:50:09] System audio (Ivan Filippov): Mm-hmm.

[11:50:15] System audio (Ivan Filippov): Right.

[11:50:26] System audio (Ivan Filippov): Mm-hmm.

[11:50:43] System audio (Ivan Filippov): Sure.

[11:51:01] System audio (Ivan Filippov): Uh,

[11:51:02] System audio (Ivan Filippov): you got it.

[11:51:04] System audio (Ivan Filippov): Uh, yeah.

[11:51:06] System audio (Ivan Filippov): Should be, yeah, first last name as the, uh, As the username.

[11:51:42] System audio: Mm-hmm.

[11:51:45] System audio (Ivan Filippov): Yep.

[11:51:53] System audio: Yes.

[11:51:55] System audio (Ivan Filippov): Nice, nice, nice.

[11:51:58] System audio (Ivan Filippov): Um, okay.

[11:52:02] System audio (Ivan Filippov): Uh, anything that you need me to look at, uh, other than the, uh, the Genuine, the YouTube? And YouTube Live and then get in that dark mode.

[11:52:17] System audio (Ivan Filippov): Pushed to a previewable state.

[11:52:26] System audio (Ivan Filippov): It was good.

[11:52:28] System audio (Ivan Filippov): Um, so we ended up I think Taylor was sort of like looking for validation.

[11:52:38] System audio (Ivan Filippov): Um, he did sort of at the, at the very, at the very, between you and I, uh, at the very end of the call, he's like, so, you know, you worked with Mike more often. Is he just humoring me or do you think he's really interested in like putting this on, on the sites. And I said, he's Probably really interested in putting this on the sites with the thought in the back of his mind of like, how can it benefit us? Like, he's not just going to put it on the site to advertise PuckDoku, right? Like, he's, he's going to want something out of And that's why I suggested using it as an opportunity for data gathering, for like first-party data collection and things like that.

[11:53:16] System audio (Ivan Filippov): Um, and he understood that, like, he knows that, you know, to put that on our site, we'd either have to replace an ad slot or move things down that would otherwise be revenue generating.

[11:53:28] System audio (Ivan Filippov): So he gets that.

[11:53:30] System audio (Ivan Filippov): But he had some good ideas for how he could do that. But I told him, like, from a technical perspective, I don't care. I love adding stuff to the site. Like, we can, we could do it tomorrow.

[11:53:43] System audio (Ivan Filippov): But you really have to go back to Mike G and say, hey, I talked to Ivan, we can do this, this, and this.

[11:53:49] System audio (Ivan Filippov): How do you want to monetize it or how do you want to give it benefit to the Nation Network side? I thought first-party data collection would be a good one.

[11:54:10] System audio (Ivan Filippov): Yeah, I, uh, I don't know.

[11:54:13] System audio (Ivan Filippov): Let's see what Mike G is going to say about that.

[11:54:20] System audio (Ivan Filippov): Yeah.

[11:54:28] System audio (Ivan Filippov): Cool, pal. I will talk to you soon. You have a great rest of your day.

[11:54:33] System audio (Ivan Filippov): Bye.

<!-- granola:end -->

## Follow-up

