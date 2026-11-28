---
type: meeting
date: 2026-10-07
time: "10:54"
attendees: ["Mike Alexander"]
project: 
source: granola
granola_id: fca66065-b062-49fd-a634-df1b4855bc84
granola_url: https://notes.granola.ai/d/fca66065-b062-49fd-a634-df1b4855bc84
granola_updated: 2026-10-07T11:01:49.860-06:00
updated: 2026-11-25
tags: [meeting]
---
# Bird feeder social media posting tool demo and backend work

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-10-07 10:54 · [open in Granola](https://notes.granola.ai/d/fca66065-b062-49fd-a634-df1b4855bc84)
> **Attendees:** Mike Alexander (mike@40two.ca)

## Summary

### Bird Feeder Tool Demo

- Slack-first interface posting to a dedicated dev channel
- Three content variants per post, sized to platform character limits:
  - X (Twitter)
  - Bluesky
  - Reddit
- Intent links prefill the native post composer for each platform, ready to edit
- Archive action syncs across Slack and web interface simultaneously
  - Undo restores the item in both views
- Supports multiple users working concurrently without crossover conflicts
- SSO via Better Collective Slack for web login

### Current State and Gaps

- Core functionality is working and demonstrable
- Not yet production-ready: backend items and testing still outstanding
- Reddit and Bluesky intents untested (no accounts available to test with)
- Admin users (identified by Slack user ID) can manage feeds and subreddit mappings

### Migration Dispute

- Marco raised a migration question 3 days into the season
- Pushback: should have been raised during the summer when usage was low, not now

### Demo Timeline

- Could demo as early as Friday (9th October)
- Target locked: Thursday 15th October at 10 AM

### Next Steps

- **Finalize Bird Feeder for demo on 15th October**

  Complete outstanding backend work and testing before the Thursday 10 AM slot.
- **Test Reddit and Bluesky intents**

  Requires someone with active accounts on both platforms.

## My notes

_None_

## Transcript

[10:54:46] System audio: Yeah.

[10:54:49] System audio: As I do.

[10:54:51] System audio: Did you see the chat that I had with the team in the service layer dev?

[10:54:59] System audio: Channel.

[10:55:01] System audio: Okay.

[10:55:03] System audio: I still have not received an email or a request for any of that stuff, so.

[10:55:11] System audio: I guess I will just keep, keep waiting.

[10:55:14] System audio: As soon as Marco's like, oh, are we going to migrate this? I'm like, no, we're not. No, no, fuck off, bud.

[10:55:20] System audio: Go away.

[10:55:25] System audio: You should have talked to me about this during the summer when, when, when nobody was using it.

[10:55:31] System audio: Instead of now, like 3 days after the start of the fucking season.

[10:56:16] System audio: They, they, they, they, they don't.

[10:56:19] System audio: They do via hopes and dreams.

[10:56:35] System audio: Yep, yep, yep, yep, yep. Okay, so the other thing that I wanted to show you

[10:56:42] System audio: is

[10:56:46] System audio: Uh, where are you? Share.

[10:56:52] System audio: Yeah.

[10:56:54] System audio: Screen 2. Okay.

[10:56:57] System audio: Uh-oh.

[10:56:59] System audio: You can see my Slack.

[10:57:04] System audio: Yeah.

[10:57:06] System audio: So.

[10:57:08] System audio: We've got it going to Slack to a little dev channel that I set up.

[10:57:15] System audio: You've still got your intents. So like if I click the— I'll show you that in a sec actually, because I got to switch browsers for that. You've got 3 different varieties which take into account the character limits for each one.

[10:57:31] System audio: So if you want to post to X, you do that. If you want to post to Bluesky, you do that. You want to hit Reddit, it'll give you all of that stuff so you can copy paste.

[10:57:40] System audio: It does have intents, so if you click on this, it'll actually open up that subreddit with the new post selected, everything prefilled, and you can modify it at that point. You can archive it. So that it disappears out of the Slack. There is a web interface, but that's not the primary interaction method.

[10:57:58] System audio: So if you click on open a bird feeder, I went a little cheeky and set up single sign-on with Better Collective Slack. So it, oh shit, sorry, I gotta do that in my Better Collective session. So let me make this browser.

[10:58:14] System audio: Fresh.

[10:58:16] System audio: And then if I go to bird feeder.

[10:58:19] System audio: Yeah, cheeky, cheeky single sign-on.

[10:58:25] System audio: And yeah, you can do the same thing from here. You can copy-pasta or use the intents. So

[10:58:34] System audio: The intent here would have to work in a window where I'm actually signed in to Twitter. So if I click here, we get the intent. I don't have a Reddit account.

[10:58:47] System audio: I refuse.

[10:58:48] System audio: So I can't test that. Someone else will have to.

[10:58:52] System audio: I also believe I have a Bluesky account, but I don't remember what it is because I've only logged in once.

[10:58:58] System audio: So I can't test that either, but the intents are all the same across them. So it should be, should be okay.

[10:59:04] System audio: Um, yeah, and, uh, everything is sort of live. It's kind of, it's kind of slick.

[10:59:13] System audio: So like when I, what is this? Panthers seem to do what holds first.

[10:59:19] System audio: The only 6 teams. Okay. So if I, if I click archive here and go archive.

[10:59:25] System audio: This thing says, oh, I got archived.

[10:59:26] System audio: In Slack.

[10:59:27] System audio: And it does the same thing on both sides.

[10:59:30] System audio: And if you undo something, it will pop it down back in the list here as well on the site.

[10:59:38] System audio: So we could have multiple people working on this at the same time.

[10:59:41] System audio: time without.

[10:59:43] System audio: Hopefully too much.

[10:59:45] System audio: Crosswork.

[10:59:46] System audio: Yeah.

[10:59:47] System audio: Is that sort of what was— what, what?

[10:59:52] System audio: Look like G wanted.

[10:59:54] System audio: Okay.

[11:00:08] System audio: Um.

[11:00:12] System audio: There's a bunch of backend stuff that I gotta figure out on this yet, so it's not quite ready in terms of like basic functionality. It's there so we could show him that, but it's not quite ready for primetime.

[11:00:24] System audio: There's still some stuff that I got to do to it and some couple things that I got to test.

[11:00:30] System audio: Yeah, yeah, absolutely. We could probably demo it Friday, honestly, Friday onwards.

[11:00:40] System audio: Fair.

[11:00:42] System audio: That's fair.

[11:00:44] System audio: Yeah, yeah, yeah.

[11:00:47] System audio: Oh, well, sorry, I say yeah, yeah.

[11:00:50] System audio: Let me look at my BC calendar here.

[11:00:54] System audio: Yeah, I think— what do we have there? That's probably our lunch date.

[11:00:59] System audio: Thursday the 15th.

[11:01:03] System audio: Yeah, 10 AM is fine.

[11:01:05] System audio: So I will get this thing figured out by then so that it's perfect.

[11:01:11] System audio: But yeah.

[11:01:13] System audio: If you're an admin, which is based on your Slack user ID, you can add feeds and shit like that. And each feed has its own suggested subreddits. So in the Slack, we've got

[11:01:28] System audio: Oh yeah, yeah, all good.

[11:01:31] System audio: Enjoy. Chat soon.

[11:01:32] System audio: Bye.

<!-- granola:end -->

## Follow-up

