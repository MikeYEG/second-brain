---
type: meeting
date: 2026-10-05
time: "10:30"
attendees: ["Mike Alexander", "Ivan Filippov"]
project: 
source: granola
granola_id: 5f8b423c-e486-4f8c-b8ba-17075418037b
granola_url: https://notes.granola.ai/d/5f8b423c-e486-4f8c-b8ba-17075418037b
granola_updated: 2026-10-06T10:30:21.985-06:00
updated: 2026-11-24
tags: [meeting]
---
# IF/MA Weeklky Huddle

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-10-05 10:30 · [open in Granola](https://notes.granola.ai/d/5f8b423c-e486-4f8c-b8ba-17075418037b)
> **Attendees:** Mike Alexander (mike@40two.ca), Ivan Filippov (Ivan@40two.ca)

## Summary

### Team Sites Stats Sync Bug

- Stats stopped syncing after preseason ended Sept 26; regular season started Sept 29, unnoticed for days
- Ivan reran edge and stats syncs manually on the API side, then force-rebuilt the site on Vercel
- Root cause unclear: unknown whether data was missing on the remote side or failed to sync locally
- Cron jobs confirmed running: edge sync daily at 5 AM, player stats sync hourly
- Leaning toward chalking it up as a fluke given it worked during last season’s playoffs

### Alerting for Future Sync Failures

- No clear monitoring solution yet without knowing the root cause
- Proposed approach if it recurs:
  - Record count of changed/created records per sync job
  - Alert if count is zero on a day when games should have been played
  - Caveat: need to account for legitimate breaks (e.g., Four Nations tournament)

### TitanLogix Handover

- Quote approved Wednesday afternoon after a long delay
- Ivan started work ahead of approval to hit the Friday deadline
- New infrastructure live: SQL database restored on a different server
- Meeting with Eric at 11:30 (today) to walk through admin/maintenance documentation
- Claude generated \~5,000 words of documentation; project considered self-sufficient post-handover

### Live Now Page and Audio Streaming

- Mike G’s vision: oilersnation.com/live listing active shows with three options:
  1. Watch on YouTube (redirect)
  2. Watch on site (YouTube embed)
  3. Listen via native audio player (bandwidth-friendly)
- Super Chat revenue is meaningful; embed doesn’t support Super Chats, so a prominent “Go to YouTube to comment” CTA is needed
- Ivan skeptical of the hybrid approach: splitting attention between YouTube and web risks optimizing neither
  - Suggested Puck Doku (Taylor’s project) as a better on-site engagement play
- Audio streaming is the open technical problem:
  - RTSP streams interleave audio and video; can’t strip audio without processing
  - Restream currently outputs to YouTube, Instagram, Twitter, Facebook/Threads; no audio-only destination
  - Acast confirmed post-recorded only, no live support
  - Azuracast/Icecast explored but no RTSP input support found
  - Mixcloud live streaming via Restream flagged as a possible lead
  - Adding a third output stream from vMix/OBS is an option but raises upload bandwidth concerns
  - Ivan wants to avoid hosting more infrastructure if possible
- Ivan to investigate and follow up later today or tomorrow

### DFO App Proof of Concept

- Mike building a proof-of-concept DFO app sourcing data from the DFO API via a Vercel proxy (GraphQL for news content)
- API key kept server-side via Vercel secrets, not embedded in the app
- Ivan’s feedback on mobile app architecture:
  - Needs a middle caching layer between backends and the app
  - Single endpoint aggregating all site data preferred over hitting 11 separate endpoints
  - Handles offline sync, reduces backend load
- Mike to send the POC over for Ivan’s review

### Next Steps

- **Push Genuine player change live on DFO** (Ivan)

  Ivan to action immediately after the call.
- **Investigate audio-only streaming solution** (Ivan)

  Check if Restream can output to an audio-only platform (Mixcloud or similar) for the Live Now audio player; follow up by 6th October.
- **Send DFO app POC to Ivan for review** (Mike)

  Ivan will review architecture and share thoughts on the caching/middleware layer.

## My notes

_None_

## Transcript

[10:30:29] System audio (Ivan Filippov): Hey,

[10:30:29] System audio (Ivan Filippov): pal, how are you? I'm doing well.

[10:30:35] Microphone: Nice. How was the weekend?

[10:30:39] System audio (Ivan Filippov): It was

[10:30:40] System audio (Ivan Filippov): good. Yeah, it was a nice relaxing weekend.

[10:30:45] System audio (Ivan Filippov): How was yours?

[10:30:47] Microphone: It was.

[10:30:49] Microphone: It was good.

[10:30:51] Microphone: I, uh, I did a pulmonary function test on Friday morning.

[10:30:57] System audio (Ivan Filippov): Mm-hmm.

[10:30:57] Microphone: Yeah, and I was pretty wiped out after that. That was, uh, I don't know if you've ever done one, but you're just like

[10:31:00] System audio (Ivan Filippov): Mm-hmm.

[10:31:05] Microphone: Breathing, like running. Like I was just, it felt like I was absolutely winded for the rest of the day. So I, uh, it was a doozy. So I had a pretty quiet Friday and then, uh, Yeah, last week was dumpster fire.

[10:31:11] System audio (Ivan Filippov): Hmm.

[10:31:20] Microphone: Uh, Owen was walking from, we were in Windermere walking from Montana's to Cabela's.

[10:31:28] Microphone: And he was just being a goofball and he would like, was jumping and moving his head and he must've just pinched a nerve in his neck and he was just in screaming pain. So I was at the stallery until about 2 in the morning.

[10:31:39] System audio (Ivan Filippov): Mm-hmm.

[10:31:43] Microphone: Um, yeah, yeah, it was dicey.

[10:31:43] System audio (Ivan Filippov): Jesus.

[10:31:47] Microphone: Yeah, yeah, anyway, um, Yeah, and then Amber left for a week, so it's just me and the kids for a week. She's driving out to BC, so

[10:31:58] System audio (Ivan Filippov): Lucky guy.

[10:32:00] Microphone: Yeah, that should be chill, hopefully chill.

[10:32:04] System audio: Right.

[10:32:07] Microphone: Yeah.

[10:32:07] System audio (Ivan Filippov): Nice.

[10:32:08] Microphone: Uh, thank you for jumping on that. Uh, did you just like rebuild the team sites? Just forced a refresh on Vercel?

[10:32:09] System audio (Ivan Filippov): Nice, nice.

[10:32:17] System audio (Ivan Filippov): Uh,

[10:32:18] System audio (Ivan Filippov): no, uh, I, um, I reran this.

[10:32:24] System audio (Ivan Filippov): I reran the syncs manually.

[10:32:27] System audio (Ivan Filippov): On the API side.

[10:32:29] Microphone: Mm-hmm.

[10:32:30] System audio (Ivan Filippov): Um, and then I rebuilt the site, they would have picked up.

[10:32:34] System audio (Ivan Filippov): On their own within about I think those pages refresh every 24 hours. I just did that to refresh them immediately so the boys could see the fix.

[10:32:47] System audio (Ivan Filippov): I reran the edge sync.

[10:32:52] System audio (Ivan Filippov): The stats sync on the API side.

[10:32:57] System audio (Ivan Filippov): And yeah, that was the fix.

[10:33:06] Microphone: Yeah, that's weird.

[10:33:07] System audio (Ivan Filippov): Yeah.

[10:33:08] Microphone: Has it just not worked since preseason ended?

[10:33:13] System audio (Ivan Filippov): I don't know.

[10:33:18] System audio: Yeah, I don't.

[10:33:20] Microphone: Because like

[10:33:20] System audio: I don't know.

[10:33:22] Microphone: Preseason ended on the 26th. And then regular season started on the 29th. It's just like a long time for no one to notice that's been broken.

[10:33:26] System audio (Ivan Filippov): Yeah, I Yeah, I don't know.

[10:33:37] Microphone: Okay.

[10:33:42] Microphone: Um,

[10:33:43] System audio (Ivan Filippov): But I checked the logs.

[10:33:48] System audio (Ivan Filippov): Today, and it did.

[10:33:51] System audio (Ivan Filippov): Run again and synced new data, so should be okay.

[10:33:55] Microphone: Okay.

[10:33:58] Microphone: Hmm. Cool.

[10:34:00] Microphone: Um, What can we do to like not have that again? Do you know? Is there like alerting or something we should spin up, or

[10:34:25] System audio (Ivan Filippov): I

[10:34:25] System audio (Ivan Filippov): don't know the actual cause of it to monitor it. I don't know if the data wasn't there or if the data was there, like on the remote side, but failed to sync.

[10:34:36] Microphone: Yeah.

[10:34:39] System audio (Ivan Filippov): Like the jobs are running in cron, I can see that.

[10:34:47] Microphone: It's an hourly sync.

[10:34:53] System audio (Ivan Filippov): Edge, I believe, is daily at 5 AM.

[10:34:56] Microphone: Mm-hmm.

[10:34:58] System audio (Ivan Filippov): And

[10:34:59] System audio (Ivan Filippov): the

[10:35:00] System audio (Ivan Filippov): player stats.

[10:35:05] System audio (Ivan Filippov): I think

[10:35:05] System audio (Ivan Filippov): our daily too, I could check, but I think that both are daily.

[10:35:11] System audio (Ivan Filippov): Yeah, so they are running.

[10:35:19] System audio (Ivan Filippov): Yeah, let me think about that one. I don't think there's too much. And last season it did work because we got this functionality pretty late in the last season during the playoffs, but it was syncing the playoffs.

[10:35:34] System audio (Ivan Filippov): Early.

[10:35:35] System audio (Ivan Filippov): So I'm, I'm Leaning towards chalking this up as a, as a fluke.

[10:35:42] Microphone: Okay.

[10:35:43] System audio (Ivan Filippov): And if it happens again, looking into it, but if it happens again, what we could probably do is in the sync job record the number of Changed or created.

[10:35:59] System audio (Ivan Filippov): Records.

[10:35:59] Microphone: Mm-hmm.

[10:36:00] System audio (Ivan Filippov): And then if they are, because something should always change pretty much every day unless it's some sort of break.

[10:36:09] Microphone: Yeah.

[10:36:12] System audio (Ivan Filippov): That's the only thing is there are, there are going to be breaks when there's no games at all.

[10:36:16] System audio (Ivan Filippov): They're pretty rare, but like there'll be big chunks of time, like if they do like a Four Nations or something like that, right? So we just have to take that into account.

[10:36:29] Microphone: Okay.

[10:36:30] System audio (Ivan Filippov): But yeah, let me think about that. I don't think there's too much we can do yet, but if it does happen again, there are a couple of things we can do, like recording the number of new records and changed records.

[10:36:44] System audio (Ivan Filippov): And then if they're zero, then maybe there's something wrong and can send an alert or something like that.

[10:36:51] Microphone: Yeah.

[10:36:53] Microphone: Yeah, thank you. That'd be good.

[10:37:02] Microphone: What else was there? How was— oh.

[10:37:07] System audio (Ivan Filippov): The

[10:37:07] System audio (Ivan Filippov): player stats are synced every hour.

[10:37:11] Microphone: Yeah, okay.

[10:37:17] Microphone: Uh, how did TitanLogix go?

[10:37:21] System audio (Ivan Filippov): Um, good, good. They, they took forever to approve the Quote that I sent over to them, um, they approved it.

[10:37:33] System audio (Ivan Filippov): Wednesday afternoon.

[10:37:36] System audio (Ivan Filippov): Um, I told them I'd start working on it ahead of their approval on the trust that they are going to approve it because otherwise there's zero way that it would get done by Friday. They did approve it. And, um, The new infrastructure is live now. Their SQL database is restored internally onto a different server.

[10:38:05] System audio (Ivan Filippov): Um, I have a meeting with Eric at 11:30 to Um, hand over some documentation.

[10:38:18] System audio (Ivan Filippov): Um, because they, they, they prefer that I do the— that I show them how to like, uh, show them. That I walked them through the publishing of the application on Friday, and then they didn't have enough time to actually go through the, uh, the onboarding for, you know, how do you maintain this thing, how do you administer it, and things like that.

[10:38:41] Microphone: Hmm.

[10:38:43] System audio (Ivan Filippov): So that's happening in half an hour, and then after that it should be done, I think.

[10:38:49] Microphone: Sweet.

[10:38:51] Microphone: Yeah.

[10:38:51] System audio (Ivan Filippov): Because, uh, yeah, I gave them a 30-day warranty on it, but really the thing is sort of self-sufficient, and Claude wrote, uh, 5,000 words worth of documentation for them, so

[10:39:05] Microphone: Sweet.

[10:39:10] System audio: Yeah.

[10:39:14] Microphone: Uh, what else did I have for you? I had, so, um, Mike G and I sat down, we're chatting about the video player for shows and the Live Now button and the evolution of the Live Now button.

[10:39:25] System audio (Ivan Filippov): Mm-hmm.

[10:39:30] System audio (Ivan Filippov): Mm-hmm.

[10:39:34] Microphone: So we got a bit about, a bit more out of Mike on kind of what his brainstorming was.

[10:39:43] Microphone: Um, and it's kind of like the idea of having oilersnation.com/live.

[10:39:43] System audio (Ivan Filippov): Mm-hmm.

[10:39:50] Microphone: And it lists each show that is currently live.

[10:39:50] System audio (Ivan Filippov): Mm-hmm.

[10:39:58] Microphone: And In there, it's got options.

[10:40:04] Microphone: Uh, it's got options for re— for watching on YouTube.

[10:40:11] System audio (Ivan Filippov): Mm-hmm.

[10:40:13] Microphone: Or listening while on the site.

[10:40:17] Microphone: Or watching while on the site with a YouTube embed.

[10:40:21] Microphone: Um,

[10:40:21] System audio (Ivan Filippov): Mm-hmm.

[10:40:24] Microphone: And Um, yeah, so that's kind of the, the, like the outcome that they're looking for.

[10:40:34] System audio (Ivan Filippov): Okay, I

[10:40:35] System audio (Ivan Filippov): mean, we could do whatever they want. It's, uh, It's, it's just not what David asked for initially, but yeah, we can, we can do whatever they want. In terms of options of watching in YouTube or not, that's actually part of the embed. If you embed it on an external site, there's a YouTube button in the player that redirects you to the YouTube.

[10:40:44] Microphone: Yeah.

[10:40:46] Microphone: Um, yeah.

[10:40:57] Microphone: Yeah.

[10:40:57] System audio (Ivan Filippov): Direct link.

[10:40:58] Microphone: Yeah, I think they wanted it to be a little bit more standout because it's like the, this Super Chat. Money comments that they're getting is actually turned into a decent amount of money.

[10:41:13] Microphone: Uh, that where people are commenting and then could just pay to have their comment addressed faster.

[10:41:14] System audio (Ivan Filippov): Mm-hmm.

[10:41:28] System audio (Ivan Filippov): Um, you can't,

[10:41:30] System audio (Ivan Filippov): you can't do Super Chats and embeds.

[10:41:32] Microphone: I know. Yeah, I know. But that's why they want to have like the more of a distinct Click here to comment rather than just using the link that's built into the embed.

[10:41:45] System audio (Ivan Filippov): Oh.

[10:41:49] Microphone: Um,

[10:41:52] System audio (Ivan Filippov): That makes zero sense to me, man.

[10:41:56] System audio (Ivan Filippov): It makes, it makes absolutely zero sense. What is the benefit of having it be on our site?

[10:41:58] Microphone: Yeah.

[10:42:02] Microphone: Uh, the benefit is people staying on the site. Uh, Mike G's trying to artificially inflate time on page. So that when we give these numbers to BC and BC gives it to the public, Uh, we are amazing.

[10:42:10] System audio (Ivan Filippov): Mm-hmm.

[10:42:22] Microphone: Is probably, yeah, it's probably, I don't know if you've seen the BC stock.

[10:42:28] Microphone: In the last couple weeks.

[10:42:28] System audio (Ivan Filippov): Yeah,

[10:42:29] System audio (Ivan Filippov): yeah.

[10:42:31] Microphone: Took a 30% drop.

[10:42:35] Microphone: So.

[10:42:36] System audio (Ivan Filippov): I don't know, man. I think that he's got competing priorities between YouTube and web and He's not going to get the best of either.

[10:42:47] Microphone: No.

[10:42:50] System audio (Ivan Filippov): By, uh, by doing this in this sort of half-assed way. That does not make any sense to me. I understand the pressure on both sides, but I think there's better things we can do on the, on the website side to Maintain people on it. Like, he should really entertain fucking, uh, what's his name, uh, Taylor with his Puck Doku thing. Like, Those games will get people to stay on site. Like, not everybody, not me, but like real hockey nerds, yeah, they'll play the game.

[10:43:13] Microphone: Mm-hmm.

[10:43:21] Microphone: Yep. Yeah. Yeah.

[10:43:22] System audio (Ivan Filippov): Embed, embed a half-completed version of Puck Doku in an article.

[10:43:27] System audio (Ivan Filippov): Um, so that they spend an extra 30 seconds on it before they continue reading. I'm sure that'll have more effect.

[10:43:35] Microphone: Yes.

[10:43:36] System audio (Ivan Filippov): Oh, anyway, uh, can do easy enough.

[10:43:39] System audio (Ivan Filippov): Um, Still want just a basic page with one ad and the show that's currently live and then a button that says Go to YouTube to comment, and then that takes you to the livestream.

[10:43:54] Microphone: Yes. Plus 2 other buttons, one button with a native video player.

[10:44:02] Microphone: Sorry, native audio player so people can Leave it running but not have video for people who are bandwidth challenged.

[10:44:14] System audio (Ivan Filippov): A

[10:44:15] System audio (Ivan Filippov): native audio player.

[10:44:18] System audio (Ivan Filippov): That'll play the YouTube video.

[10:44:19] Microphone: Mm-hmm.

[10:44:21] Microphone: So I was thinking they use something called Restream. And I'm wondering if we should, if there's a way we could have Restream just go to an audio endpoint, which then or an audio player.

[10:44:25] System audio (Ivan Filippov): Okay.

[10:44:37] Microphone: But they would like, yeah, they would like to have Their shows.

[10:44:46] Microphone: Have an option for just audio.

[10:44:50] Microphone: For their video shows.

[10:44:54] Microphone: And I'm not sure there's a way to do that with YouTube without also consuming that bandwidth.

[10:45:04] System audio (Ivan Filippov): Ooh.

[10:45:06] System audio (Ivan Filippov): I will have to investigate that.

[10:45:09] System audio (Ivan Filippov): So this Restream, uh, what does it do? Create multi-stream live video. Okay.

[10:45:16] System audio (Ivan Filippov): Um,

[10:45:21] System audio (Ivan Filippov): So do

[10:45:22] System audio (Ivan Filippov): they, do they restream? Using Restream.

[10:45:28] System audio (Ivan Filippov): Um, To like an Acast or something like that, or? Because they, if they, if they restream their YouTube to an audio-only platform that has an embed, we can use that. Now that doesn't fix the locked screen issue.

[10:45:34] Microphone: Um,

[10:45:45] System audio (Ivan Filippov): Um,

[10:45:49] System audio (Ivan Filippov): So I, I don't

[10:45:50] System audio (Ivan Filippov): think that'll be a perfect solution anyway, but yeah, do they use Restream to go to an audio-only platform that we can use it embed on?

[10:45:59] Microphone: They Do not currently. They go to Instagram. Twitter.

[10:46:07] Microphone: Facebook and Threads or Bluesky, one of the ones that supports live.

[10:46:18] System audio (Ivan Filippov): Okay.

[10:46:19] Microphone: Uh, but I'm not sure there's an audio one.

[10:46:22] Microphone: Only.

[10:46:25] Microphone: Is there no way we can have A native video player, like something built into Next, and, and it just taps and like Taps into the Restream API.

[10:46:42] Microphone: Like

[10:46:43] System audio (Ivan Filippov): What do you mean by a

[10:46:45] System audio (Ivan Filippov): native video player? You said you wanted audio, right?

[10:46:47] Microphone: There, sorry, native audio player. Yeah, just something.

[10:46:52] Microphone: They would like For someone to be able to open our webpage, hit listen.

[10:47:02] Microphone: It launch an audio player.

[10:47:06] Microphone: Open an audio player that is not another tool.

[10:47:13] Microphone: And listen to the show. So I wasn't sure if Restream, we could stream to that.

[10:47:20] Microphone: Or as we're currently doing, and then have the Video or the audio player connect to Restream as an endpoint, I guess. That's probably not gonna work. Restream would have a fuckload of bandwidth.

[10:47:36] System audio (Ivan Filippov): Well, Restream.

[10:47:40] System audio (Ivan Filippov): Has $1,600. One setting is the input stream from OBS or whatever platform that you use to record or produce your video, and it's going to be an RTSP stream, takes that in, and then it has 30 fields for outputs for Facebook, TikTok, YouTube, whatever.

[10:47:52] Microphone: Mm-hmm.

[10:48:02] System audio (Ivan Filippov): While a player can connect to an RTSP stream, Like Restream has to be pointed at a single inbound link.

[10:48:13] Microphone: Yeah, yeah.

[10:48:14] System audio (Ivan Filippov): So like you won't be able to use that. Restream has to like host A.mp4 multipart file.

[10:48:24] System audio (Ivan Filippov): That's live updated.

[10:48:26] System audio (Ivan Filippov): For a player to do it.

[10:48:28] System audio (Ivan Filippov): Now, A native player can connect to Multiple types of streams.

[10:48:38] System audio (Ivan Filippov): But that stream has to be like hosted somewhere. It can't just be like accepted by Restream and pushed. So I don't think Restream is the solution for that.

[10:48:42] Microphone: Yeah.

[10:48:47] System audio (Ivan Filippov): Um,

[10:48:48] Microphone: But like something like Azuracast, which is like an open source Self-hosted web radio tool.

[10:49:01] Microphone: Where could we Restream to there? And then the And we just have radio.donationnetwork.com.

[10:49:13] Microphone: And Yeah, Restream.

[10:49:18] Microphone: Or vMix or OBS or whatever streams to our radio station, and then the video or the audio player on the site connects to that.

[10:49:32] System audio (Ivan Filippov): Let me see. I'm just looking at

[10:49:43] System audio (Ivan Filippov): Azure

[10:49:44] System audio (Ivan Filippov): Cast may not be the right tool because I don't see a way for it to accept them.

[10:49:53] System audio (Ivan Filippov): I get our TSP stream on its document. Oh, streaming software. Here we go.

[10:49:58] System audio (Ivan Filippov): Uh, broadcasting your Icecast. Okay, nope, that won't work.

[10:50:05] System audio (Ivan Filippov): Icecast mode.

[10:50:08] System audio (Ivan Filippov): Icecast mode. Goddamn it.

[10:50:20] System audio (Ivan Filippov): Yeah,

[10:50:20] System audio (Ivan Filippov): no RTSP. Yeah, I think the idea is sound. We can host something that will do that.

[10:50:31] System audio (Ivan Filippov): Um.

[10:50:35] System audio (Ivan Filippov): I think the

[10:50:36] System audio (Ivan Filippov): first step would be to check to see if Restream will stream to an audio-only platform.

[10:50:44] System audio (Ivan Filippov): Um.

[10:50:46] System audio (Ivan Filippov): That'll allow it to just stream the audio thing because like An RTSP stream is interleaved audio and video. It's not like it sends a separate audio and a separate video. It sends the whole thing.

[10:51:02] System audio (Ivan Filippov): So

[10:51:02] System audio (Ivan Filippov): you can't, you

[10:51:03] System audio (Ivan Filippov): can't just like strip that off without doing some sort of processing on it.

[10:51:07] Microphone: Yeah, or

[10:51:08] System audio (Ivan Filippov): Now you can technically do separate streams, but that's not how like most streaming setups work.

[10:51:15] Microphone: Well, right now they're streaming to both YouTube and Restream. Um, from vMix and from OBS.

[10:51:25] System audio (Ivan Filippov): Mm-hmm.

[10:51:26] Microphone: And so if we could add a third one, it just becomes an upload bandwidth issue.

[10:51:31] Microphone: Which yeah.

[10:51:34] System audio (Ivan Filippov): It, well, it's, it's a

[10:51:35] Microphone: We could do Mixcloud.

[10:51:39] Microphone: Mixcloud has radio.

[10:51:58] Microphone: Stream your Mixcloud channel.

[10:52:01] Microphone: How to add your Mixcloud channel to Restream.

[10:52:14] Microphone: Hmm.

[10:52:19] Microphone: Yeah, yeah. Okay.

[10:52:22] System audio (Ivan Filippov): Let me, let

[10:52:24] System audio (Ivan Filippov): me, let me, let me think about this.

[10:52:24] Microphone: Yeah.

[10:52:33] Microphone: Because we don't want— the odds of someone downloading another app is very little.

[10:52:37] System audio (Ivan Filippov): Yeah, no, it would have to be a player on the thing, but we need an audio stream, like Acast is a fantastic example. We have that on the TNN page and it works well, but I think it doesn't do live. It's a post-recorded thing only.

[10:52:55] Microphone: Yeah.

[10:52:56] System audio (Ivan Filippov): Although I haven't really looked. Let's see.

[10:53:03] System audio (Ivan Filippov): No,

[10:53:03] System audio (Ivan Filippov): nothing about Acast is live. Oh, Acast announces live podcast events.

[10:53:09] System audio (Ivan Filippov): 6 years ago and no other mention of it.

[10:53:15] System audio (Ivan Filippov): All right, let me think about that.

[10:53:19] System audio (Ivan Filippov): There's got to be a way to, to do that. I also want to avoid hosting more infrastructure if we can.

[10:53:27] Microphone: Okay.

[10:53:29] System audio (Ivan Filippov): Just because I prefer not to maintain it, but yeah.

[10:53:35] System audio (Ivan Filippov): will need the audio of their stream to go somewhere.

[10:53:41] Microphone: Yes.

[10:53:43] System audio (Ivan Filippov): For us to consume.

[10:53:45] System audio (Ivan Filippov): So let me, let me focus on that and I'll get back to you either later today or tomorrow. I'll see what I can figure out.

[10:53:48] Microphone: Cool.

[10:53:52] Microphone: Perfect.

[10:53:56] Microphone: Um, oh fuck, seriously? Um, okay, I'll send you this.

[10:54:04] Microphone: If you wouldn't mind.

[10:54:05] System audio (Ivan Filippov): What?

[10:54:06] Microphone: Pushing that change live on DFO when you get a chance.

[10:54:12] Microphone: Changing where genuine is.

[10:54:20] System audio (Ivan Filippov): Lovely.

[10:54:23] System audio (Ivan Filippov): Lovely, lovely. I will do that.

[10:54:26] System audio (Ivan Filippov): Right after we get off this call.

[10:54:33] Microphone: Um.

[10:54:40] Microphone: I started working on a DFO app.

[10:54:43] Microphone: Just from a proof of concept.

[10:54:45] Microphone: From a proof of concept perspective.

[10:54:54] Microphone: What is this clown doing? I'd like to send it over to you and get your feedback.

[10:55:01] System audio (Ivan Filippov): Sure, send it over. What, what is the architecture of the app? How does it source its data?

[10:55:09] Microphone: Um.

[10:55:11] Microphone: From the DFO API.

[10:55:18] System audio (Ivan Filippov): Um.

[10:55:22] System audio (Ivan Filippov): Does it like embed our secret key into the app or how does that work? Like the API key?

[10:55:28] Microphone: No.

[10:55:30] Microphone: It is currently just a Vercel app, but Um.

[10:55:36] Microphone: So it's hosted with the Vercel secret, so

[10:55:40] System audio (Ivan Filippov): Right, so,

[10:55:41] System audio (Ivan Filippov): so how does it So it talks.

[10:55:46] System audio (Ivan Filippov): To the Vercel API, and that talks to the Daily Face-Off API. Gotcha.

[10:55:49] Microphone: Yes, I believe so.

[10:55:53] System audio (Ivan Filippov): Gotcha. And then, um, are you sourcing news content as well?

[10:55:58] Microphone: Yes.

[10:56:00] System audio (Ivan Filippov): And you're doing

[10:56:01] System audio (Ivan Filippov): that

[10:56:01] System audio (Ivan Filippov): through that Vercel proxy as well?

[10:56:02] Microphone: Yes.

[10:56:04] System audio (Ivan Filippov): Okay, just through GraphQL.

[10:56:07] Microphone: Mm-hmm.

[10:56:10] Microphone: Yes.

[10:56:13] System audio (Ivan Filippov): Okay,

[10:56:13] System audio (Ivan Filippov): yeah, send it over. I'll take a peek.

[10:56:17] System audio (Ivan Filippov): The big thing about mobile apps, I did a lot of this investigation last year.

[10:56:23] System audio (Ivan Filippov): We need to have like a middle layer between our WordPress and API and the mobile app, something that'll do Gathering of the posts and the data and then doing a bunch of caching on that and stuff like that, because a mobile app is a lot less

[10:56:37] Microphone: Mm-hmm.

[10:56:52] System audio (Ivan Filippov): Nice, I guess, to our backends.

[10:56:53] Microphone: Yeah.

[10:56:56] System audio (Ivan Filippov): Because you never know, like, is it gonna, is it gonna come back up from offline mode and is it gonna sync a bunch of stuff or whatever? So like, there are ways to control that, but it would make sense for it instead of having to hit like, you know, 11 endpoints for all of our sites, it'll hit the one endpoint and sync the data. So anyway, that's what we were thinking of for the endpoint, but send it over, I will take a peek.

[10:57:21] Microphone: Cool, sounds good.

[10:57:22] System audio (Ivan Filippov): And yeah, I will give you some thoughts.

[10:57:29] Microphone: Awesome. Sounds good, bud.

[10:57:31] System audio (Ivan Filippov): Um.

[10:57:33] System audio (Ivan Filippov): Yeah, I'll go do that genuine player change in the next couple minutes here, and then I'll think about the restreaming of audio.

[10:57:49] Microphone: Thank you, appreciate you.

[10:57:50] System audio (Ivan Filippov): From

[10:57:50] System audio (Ivan Filippov): my YouTube stream. Okay.

[10:57:54] Microphone: Yeah, I think we can do it directly from the source. It doesn't have to go out from YouTube, but Yeah.

[10:58:03] System audio (Ivan Filippov): Well, yeah, it

[10:58:04] System audio (Ivan Filippov): just, it has to go from the source to somewhere, right?

[10:58:06] Microphone: Yeah, yeah, I got you.

[10:58:09] System audio (Ivan Filippov): Yeah, anyway, okay, let me, let me think about that and, uh, we'll chat soon.

[10:58:10] Microphone: Cool.

[10:58:15] Microphone: All right, dude, bye for now.

[10:58:18] System audio: That's him. Wait.

<!-- granola:end -->

## Follow-up

