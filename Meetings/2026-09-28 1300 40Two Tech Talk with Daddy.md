---
type: meeting
date: 2026-09-28
time: "13:00"
attendees: ["Mike Alexander", "Amber Alexander", "Crystal Wandler", "Leah Wandler"]
project: 
source: granola
granola_id: cc2b0ebe-dfe6-45af-a428-39061290979f
granola_url: https://notes.granola.ai/d/cc2b0ebe-dfe6-45af-a428-39061290979f
granola_updated: 2026-09-28T13:50:21.578-06:00
updated: 2026-11-21
tags: [meeting]
---
# 40Two Tech Talk with Daddy

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-09-28 13:00 · [open in Granola](https://notes.granola.ai/d/cc2b0ebe-dfe6-45af-a428-39061290979f)
> **Attendees:** Mike Alexander (mike@40two.ca), Amber Alexander (amber@40two.ca), Crystal Wandler (Crystal@40two.ca), Leah Wandler (Leah@40two.ca)

## Summary

### Project Management Tool Selection

- Thursday in-person session planned to align on tool vision
  - Each person writes their wishlist on a large Post-it, then merges into one shared view
  - Avoid the term “project management” when prompting AI for tool suggestions
- Recommended process before Thursday: have ChatGPT interview each person individually
  - Prompt: describe your job function, what the tool needs to do, ask for tool suggestions and integration ideas
  - Combine all three outputs, feed back to ChatGPT: ask for top 3 tools, testing criteria, pricing analysis, migration considerations
- Microsoft Planner is an option, but Microsoft has shut down tools with only 6 months’ notice
- Harvest has a time-tracking add-on worth checking before switching tools
- Open source alternatives exist and are moving fast
  - Self-hosting security tradeoff: smaller target than SaaS, but valid concerns on both sides

### Granola AI Note-Taker

- Currently piloting Granola (what this meeting is being transcribed with)
  - Runs locally via microphone/speaker audio, does not appear as a bot in the meeting
  - Has iPhone and Apple Watch apps for in-person meetings
  - Auto-prompts when a meeting is about to start
  - Free tier: unlimited meetings, notes stored and searchable for 30 days; paid is \~$14/month
  - Storage is time-based, not count-based
- Proposed workflow: save summaries/transcriptions into project folders in SharePoint as meeting notes
  - Connect Granola to ChatGPT via MCP so you can query past meetings directly
  - Auto-generate post-meeting client email drafts via ChatGPT: lands in drafts, quick edit, send
    - Cuts post-meeting summary from \~30 minutes to \~5 minutes
- Advantage over Read AI: invisible to clients, no accidental distribution
  - Read AI issues: auto-distributed to all attendees, had to be manually disabled mid-meeting; now disabled for the team entirely

### ChatGPT Business Upgrade

- Team currently shares one personal ChatGPT login, causing access issues (e.g., locked out when Crystal was on vacation)
- Upgraded to ChatGPT Plus Business during this call: 4 seats (Crystal, Amber, Leah + Mike to help set up)
  - New projects should start in the 40two Business workspace going forward
  - Existing projects remain in Crystal’s personal account for now; team will need to navigate both temporarily
  - Amber staying signed into Crystal’s account on browser, using her own login on desktop as a workaround
- Recommendation: stay on monthly plan given how fast the AI landscape is moving (annual saves 20% but locks you in)
- Do not connect to SharePoint yet; keep personal and business accounts separate until fully configured
- Mike will handle the Microsoft 365 integration using his admin account (no need to involve Accurate/pay for a project)
  - Building a Claude script to validate everything before connecting

### AI Email Integration and Automation

- Mike demoed Claude handling weekly email drafts automatically
  - Scheduled task: reads inbox + coding platform activity each Friday, drafts a client update email
  - Found uninvoiced items by comparing inbox history against QuickBooks
- Proposed workflow for the team: all client communication flows through ChatGPT
  - Quick tasks done manually (e.g., photo edit) still get captured because ChatGPT reads the sent email
  - Can auto-update time tracking and add invoicing notes based on email activity
  - Crystal flagged: email templates will need clear section structure so ChatGPT can fill them reliably

### Prompt Library and Password Manager

- Plan to build a per-client prompt/instruction library in the 40two Business ChatGPT workspace
  - Store in each client’s master folder (not per-project), since prompts include brand voice, tone, and overarching instructions
  - Crystal to migrate existing project instructions from personal account into the 40two workspace
- VaultWarden already spun up at [passwords.40two.ca](http://passwords.40two.ca) (or .net) as an open source LastPass replacement
  - Has import functionality and vault separation (e.g., website logins in one vault)
  - Crystal can transfer website logins across

### Next Steps

- **Send Leah the Excel-to-resume template and scripting example** (Mike)

  Leah wants to replicate the Word-to-InDesign/Excel resume workflow and may follow up if stuck.
- **Connect 40two's Microsoft 365 to ChatGPT Business** (Mike)

  Mike has admin access; building a Claude validation script before connecting. Do not touch SharePoint yet.
- **Add Crystal, Amber, and Leah to VaultWarden and import LastPass logins** (Mike)

  passwords.40two.ca is live; Crystal to transfer website logins once access is set up.
- **Migrate client project instructions into 40two Business ChatGPT workspace** (Crystal)

  Pull from personal account; store in each client's master folder with prompts, brand voice, and tone.
- **Set up a recurring monthly tech check-in call with Mike** (Amber)

  Suggested cadence: last Monday afternoon of each month.
- **Share this Granola summary with the team** (Mike)

  Mike committed to sending the output from this meeting so the team can see how it works.

## My notes

_None_

## Transcript

[13:59:56] System audio (Crystal Wandler): How are you?

[13:59:57] Microphone: Good, and yourself?

[13:59:59] System audio (Crystal Wandler): Yeah, not bad.

[14:00:03] System audio: Yeah.

[14:00:05] System audio (Crystal Wandler): Are you happy to be free from Accurate?

[14:00:08] Microphone: I'm not free yet.

[14:00:10] System audio (Crystal Wandler): Well, yeah.

[14:00:11] Microphone: Soon.

[14:00:12] Microphone: Oh, oh, I'm soon. I'm super excited.

[14:00:13] System audio (Crystal Wandler): That's fair. That's very fair.

[14:00:15] Microphone: Yeah.

[14:00:20] Microphone: Yeah.

[14:00:28] System audio (Crystal Wandler): Are you

[14:00:28] System audio (Crystal Wandler): playing GTA 6 or are you gonna wait till it goes on PC?

[14:00:32] Microphone: I will play g6. Yeah.

[14:00:35] System audio (Crystal Wandler): Yeah.

[14:00:35] Microphone: Yeah, I, uh, I am a GTA, uh, whore.

[14:00:36] System audio (Crystal Wandler): Nice.

[14:00:37] System audio (Crystal Wandler): That's fair.

[14:00:43] System audio (Crystal Wandler): Yep.

[14:00:43] Microphone: And am I okay with that? And I know myself enough to know that I really enjoyed the gameplay of GTA.

[14:00:51] System audio (Crystal Wandler): Yeah.

[14:00:53] Microphone: So

[14:00:53] System audio (Crystal Wandler): Yeah, the campaign's always good. I'm just gonna either wait for PC or just borrow BH's when he's done and play his PlayStation. Oh, smart. Yeah, instead of having to buy the console. So.

[14:01:00] Microphone: Yeah.

[14:01:04] Microphone: Yeah.

[14:01:06] Microphone: Yeah, I, uh, The game's expensive. I'm really struggling with that.

[14:01:10] System audio (Crystal Wandler): A

[14:01:11] System audio (Crystal Wandler): lot of games are very expensive right now, and that's part of the reason why I didn't even buy the new Borderlands when it came out. I still haven't bought it because it was like $30 extra for base. $30? Yeah.

[14:01:19] Microphone: Yeah.

[14:01:23] Microphone: Aight.

[14:01:26] Microphone: It's silly.

[14:01:28] Microphone: It's really silly. I'm struggling to— a lot of these new games are like early access games, but coming out at $50 mark, and I will sit and replay.

[14:01:35] System audio: Yes.

[14:01:39] Microphone: Far Cry and, uh, what's the Bio one?

[14:01:45] System audio (Crystal Wandler): Oh, BioShock.

[14:01:46] Microphone: BioShock. I would sit and play those over and over and over again, or Dishonored before I bought another.

[14:01:52] Microphone: So unless it's Halo, I, again, Halo, GTA can do no wrong.

[14:01:54] System audio (Crystal Wandler): Yeah.

[14:01:56] System audio (Crystal Wandler): Yep.

[14:01:58] System audio (Crystal Wandler): That's very funny. Naturally GTA, we're all waiting for that.

[14:02:00] Microphone: Yeah.

[14:02:01] Microphone: Yeah.

[14:02:03] Microphone: Yeah.

[14:02:04] System audio (Crystal Wandler): Yeah.

[14:02:05] Microphone: Yeah.

[14:02:05] System audio (Crystal Wandler): Some more

[14:02:06] System audio (Amber Alexander): than others.

[14:02:08] System audio (Amber Alexander): Yeah, I'm gonna

[14:02:10] System audio (Crystal Wandler): wait longer just because I just— we want to buy the new Switch 2, especially the Zelda Edition, so that's already a console we know we're gonna buy. So yeah.

[14:02:14] Microphone: Mm-hmm.

[14:02:16] Microphone: Yeah.

[14:02:20] Microphone: That's fair. I, uh, there's an X25, so the 25th anniversary of the Xboxes, uh, November 15th.

[14:02:32] Microphone: So there's a special edition.

[14:02:34] Microphone: Xbox.

[14:02:35] System audio: That'd be a way to get it.

[14:02:36] Microphone: Yeah.

[14:02:38] Microphone: I think I might.

[14:02:39] Microphone: Pull the trigger on that when it comes out.

[14:02:39] System audio (Crystal Wandler): Yeah, we're, we're constantly checking for the Switch 2 because it's all the pre-orders sold out, but we keep checking because Brandon wants it so bad and it comes out on the 29th. I've been checking for you too. Oh, I appreciate that. Every so often I'm like, oh, I wonder, apparently if you— or what? Sorry.

[14:02:45] Microphone: Mm-hmm.

[14:02:53] Microphone: Do you guys get, do you guys get ChatGPT to do the checking for you?

[14:02:58] System audio (Crystal Wandler): No, Mike,

[14:03:00] System audio (Crystal Wandler): we

[14:03:00] System audio (Crystal Wandler): don't. Okay, wow. Well, meeting's over, we're done, we got it. Thanks, Mike. Come on. And that's the intro to the Tech Talk. I have a question though. I have a question.

[14:03:00] Microphone: What? What? Come on, guys.

[14:03:13] Microphone: Why? Like, Yeah.

[14:03:18] System audio (Amber Alexander): For Leah, a kid question.

[14:03:21] System audio (Amber Alexander): So we're— we were just looking at— I was just going through School Zone over lunch and like marking all the PD day, like all of like the PD days for Owen this year, and we haven't filled out our media release form. I don't know if you've had to do one, and this is like— and Mike's a little nervous about it. I feel like it's okay, but I was, I was wondering what your stance was because it was like for like news media.

[14:03:49] System audio (Amber Alexander): In terms of consent.

[14:03:51] System audio (Amber Alexander): 50/50 for me. I have definitely

[14:03:53] System audio (Leah Wandler): said no some years, I've said yes some years. So the idea is, uh, it's not just necessarily news, but most schools have, uh, Instagram accounts and stuff. So when they're, say, join a club and they do A team photo, they will post that, or they'll be like Terry Fox Run, and they'll have some kids in groups together, etc. I know, like sometimes they use it for promotional marketing. like print and stuff like that for the school district as well. Chris has actually been in a couple, um, as a kid in a couple of their posters and stuff. And that's basically the gist of it. It's if you want your kid to be online Uh, they don't attach names to it, but which, which makes me feel better. Like, no names, just a

[14:04:34] System audio (Amber Alexander): random

[14:04:35] System audio (Crystal Wandler): face. But it is also kind of cool,

[14:04:37] System audio (Amber Alexander): like, you know, if Owen is And you have like a little clipping and like, but I guess it's different with social media now compared to— yeah, it's usually social media. Yeah, yeah. So like, yeah, Alice, I said

[14:04:50] System audio (Leah Wandler): yes

[14:04:50] System audio (Crystal Wandler): because she's doing the

[14:04:51] System audio (Leah Wandler): cross crossing guard thing this year or whatever, and she asked, and I was like, okay baby, that's fine. Like, if you want to be able to potentially— like, yeah, yeah,

[14:05:02] System audio (Crystal Wandler): it is their choice too.

[14:05:04] System audio (Crystal Wandler): Partially.

[14:05:05] System audio (Crystal Wandler): Yeah.

[14:05:06] System audio (Amber Alexander): Okay, cool. Thank you for your input. It is much valued.

[14:05:12] System audio (Crystal Wandler): Okay,

[14:05:15] System audio (Amber Alexander): Daddy.

[14:05:19] System audio (Amber Alexander): are here.

[14:05:20] System audio (Amber Alexander): Summoned you here.

[14:05:22] System audio (Amber Alexander): To suck.

[14:05:23] System audio (Amber Alexander): much knowledge out of your brain.

[14:05:25] System audio (Amber Alexander): As possible. Crystal's like, where are you going with this, Amber? Oh, I didn't get told this was

[14:05:33] System audio (Leah Wandler): this

[14:05:34] System audio (Crystal Wandler): kind of meeting. Oh boy. As I'm like still in My pajamas. Okay, so we have an in-person day coming

[14:05:45] System audio (Amber Alexander): up on Thursday, so I wanted to Kind of run through some stuff with you so that we could better.

[14:05:54] System audio (Amber Alexander): Brainstorm Thursday and like the original.

[14:05:58] System audio (Amber Alexander): Thought.

[14:05:59] System audio (Amber Alexander): And like the first item that I had on our agenda is to talk about Planner or some sort of project management system because where we all like need like. On the same page in that we need it, but I think in terms of like functionality and the why and what we want to get out of it, it's not clear across the board. And so we wanted to have Kind of a brainstorming session on Thursday so we can get alignment and then get a better vision for what we need it to do for us. And so I wanted to ask you, is there anything That we should— do you have any like suggestions or anything that we should kind of focus on or make sure we're taking into consideration as we're putting each putting together our like Wishlist slash we were gonna do like a idea board, like each of us have a big old piece of paper and like write what our vision is for it and then like marry it all.

[14:06:59] System audio (Amber Alexander): together and then come to you with a, hey, this is what we need it for, can you help us?

[14:07:04] Microphone: Yeah, yeah, I think that's pretty much like my 2 cents on it.

[14:07:08] Microphone: When you're doing tool selection.

[14:07:11] Microphone: Is making sure you're Everyone's aligned on what and why.

[14:07:20] System audio (Amber Alexander): Yep.

[14:07:21] Microphone: Because The amount of tools that get implemented.

[14:07:29] Microphone: And then miss— yeah, and they miss those marks.

[14:07:30] System audio (Crystal Wandler): And die.

[14:07:34] Microphone: They're not going to get used. So like what, why, and how, like how are you guys going to use this? Is this something you touch weekly? Is this something you touch daily, hourly?

[14:07:35] System audio (Amber Alexander): Yeah.

[14:07:45] Microphone: And what will those replace any tools will, yeah, like I understand, I know you guys are on Harvest, like maybe for all we know there's a time tracking add-on. That, yeah, there we go. Perfect. That replaces it. So like, how do you get adoption?

[14:07:58] System audio (Crystal Wandler): There is.

[14:08:06] System audio: Yeah.

[14:08:08] Microphone: But also it needs to be easy.

[14:08:11] System audio (Amber Alexander): Yeah.

[14:08:12] Microphone: So if you guys are doing this, maybe we should be also be looking at Copilot instead of ChatGPT or Claude so you can communicate with Planner and say, hey, add 30 minutes to this project for me.

[14:08:28] System audio (Amber Alexander): Yeah.

[14:08:28] Microphone: Instead of going in and clicking it.

[14:08:30] Microphone: Anyway, there's just some of that, I think.

[14:08:34] Microphone: Would be really valuable.

[14:08:37] Microphone: You can get ChatGPT to go through this exercise with each of you, and I think each of you should do it and just say, hey, like, we're looking at doing a new tool, we're looking at I'd be careful with using the word project management, the term project management, but they just, hey, we're looking at a tool, it needs to do these different things, can you help?

[14:08:53] System audio: Mm-hmm.

[14:09:01] Microphone: Me go through what my job function is.

[14:09:06] Microphone: And what you know about my job.

[14:09:09] Microphone: And give me some questions or suggestions on what tools we should look at and how they should be integrated. And then you guys can like, Just take the output from the 3 of you, give that to Chad and say, here's, here's Chad, here's the output of 3, give us the top 3 tools we should look at, create a testing criteria.

[14:09:24] System audio (Amber Alexander): Mm-hmm.

[14:09:35] Microphone: Amber, you don't need to take notes. I got all of this transcribed if you, if you want to pay attention.

[14:09:37] System audio (Amber Alexander): Oh.

[14:09:39] System audio (Amber Alexander): Okay.

[14:09:41] System audio (Amber Alexander): I am taking notes. I'm not even being distracted.

[14:09:44] Microphone: Yeah, yeah, all good.

[14:09:46] Microphone: I'm trying a new AI tool and it's actually, it does all this for us, so.

[14:09:52] Microphone: Um, anyway, yeah, like just like in GetChatGPT, that's what AI is great for. Just dump it all together and say, hey, can you make some testing criteria, do a pricing analysis on it, and What it would look like to migrate, because sometimes it's not even— the tool's great, but you don't necessarily want to migrate all your Harvest data, or you don't want to migrate all this data. Like, um, yeah. There's also the open source world, the amount of tools that people are making that put Planner to shame.

[14:10:23] System audio (Crystal Wandler): In GitHub.

[14:10:24] Microphone: Yeah, yeah, like the open source ones, uh, it's wild the, the speed at which things are happening, so

[14:10:31] System audio (Amber Alexander): Is there any concern with security with open source? You download

[14:10:40] System audio (Crystal Wandler): the files.

[14:10:41] Microphone: Not necessarily. You don't have to download the files, uh, the, the same security concern, I would say.

[14:10:42] System audio (Amber Alexander): Okay.

[14:10:50] Microphone: Is it's valid on both sides. So whether you use Harvest, Harvest could have a, Harvest could have a security leak.

[14:10:55] System audio: Mm-hmm.

[14:10:57] System audio (Amber Alexander): Yep.

[14:10:58] Microphone: Same thing with, with us, we're a lot smaller target. So there's a lot of people who say self-hosting is great.

[14:11:03] System audio (Amber Alexander): Mm-hmm.

[14:11:08] Microphone: Some people don't.

[14:11:10] System audio: Okay.

[14:11:10] Microphone: It's just, uh, there's, there's 2 sides.

[14:11:14] System audio (Amber Alexander): Okay.

[14:11:14] Microphone: I think.

[14:11:15] System audio (Amber Alexander): That's cool. I just, you know, I just don't know a lot about the world, that world. And so that's why I was like, yeah, just curious. I'm like, hmm.

[14:11:21] Microphone: Huh?

[14:11:23] System audio (Amber Alexander): Not that, and I mean, and again, we'll see how the two, how this comes up for us and like what we kind of real like flesh as we flesh it out on Thursday, but I don't see us inputting a ton of, like, I don't see this connecting with our SharePoint unless, I mean, we need it to, but it's my mind, it's more of a project flow.

[14:11:32] Microphone: Mm-hmm.

[14:11:47] System audio (Amber Alexander): It could, yeah, I could just be scratching the surface really of what we need and it could be more integrated, but Microsoft can pretty much connect together everywhere from what I've looked up. Like you can And it's all through Teams now. Yeah. And we can have it like, yeah, even integrated into Slack of like, oh, hey, reminder, this, you know, this milestone is coming up or that kind of stuff. But Yeah, we'll see how that goes. But yeah, I like the idea of like getting Chad to interview us almost, and

[14:12:18] System audio (Crystal Wandler): then, and then

[14:12:19] System audio (Amber Alexander): I'll bring our, my giant Post-it note and we can have some, some creative time.

[14:11:52] Microphone: Yeah.

[14:12:28] System audio (Amber Alexander): Framing out what we're, what each of us think might, would be, would be the best.

[14:12:33] Microphone: Yeah.

[14:12:35] Microphone: I think that's the way to go. Each of you will have different objectives.

[14:12:37] System audio (Amber Alexander): Mm-hmm.

[14:12:38] Microphone: And Those all need to align.

[14:12:43] System audio: Mm-hmm.

[14:12:44] Microphone: To, uh, to have that because Microsoft Planner is great.

[14:12:49] Microphone: But Microsoft has also shut down tools with 6 months' notice. For all we know, it could just go away.

[14:12:52] System audio (Crystal Wandler): Yep.

[14:12:56] Microphone: And so Yeah, and then once you're done, get, get Chad to criticize it, take a picture of it.

[14:13:05] Microphone: And go, here's what the outcome was.

[14:13:08] System audio (Amber Alexander): Mm-hmm.

[14:13:08] Microphone: What are we— what didn't we think of?

[14:13:10] System audio (Amber Alexander): Mm-hmm.

[14:13:11] Microphone: Yeah.

[14:13:13] System audio (Amber Alexander): Okay.

[14:13:15] System audio (Amber Alexander): Cool.

[14:13:15] Microphone: You're welcome.

[14:13:16] System audio (Amber Alexander): Thank you.

[14:13:17] System audio (Amber Alexander): Yeah.

[14:13:18] System audio (Amber Alexander): Um, A.

[14:13:21] System audio (Amber Alexander): I don't know what my note revisit AI potentially.

[14:13:25] System audio (Amber Alexander): Oh, I think that was the talking about like us doing the resumes and stuff.

[14:13:34] Microphone: The automated ones or the, the

[14:13:34] System audio (Amber Alexander): Through Chad, the automated ones. Yeah. Which.

[14:13:39] System audio (Amber Alexander): Which Leah is starting to play with. So that's, that's good. I don't know if we need to revisit it. Leah, is there anything? You think, or you kind of just want to play a little?

[14:13:50] System audio (Amber Alexander): I'm gonna play with it a little bit, but I do like what I haven't

[14:13:54] System audio (Leah Wandler): done is because I messed with it a little bit with Word and how to like take a whole submission implemented from Word into InDesign with some scripting and I was finding a couple things like that. But yeah, I just— the one thing I haven't quite looked at too much is using Excel for those resumes. Like you showed us, Mike, very briefly, but I haven't done a resume yet. So I might harass you if I'm struggling with that, if you don't mind a little bit, because yeah.

[14:14:10] Microphone: Mm-hmm.

[14:14:19] Microphone: 100%. Yeah. Yeah.

[14:14:22] Microphone: Again, I didn't make any of that. All I did was ask AI. I said, hey, how do I do this programmatically?

[14:14:26] System audio (Leah Wandler): Mm-hmm.

[14:14:28] Microphone: I can send you over what it made for me and how it just made a template.

[14:14:32] System audio (Leah Wandler): Yeah.

[14:14:35] Microphone: Resume file and then you just fill it out in Excel and then it kind of ingests it and makes it all. So yeah, I can definitely get it to do that.

[14:14:40] System audio (Leah Wandler): Yeah.

[14:14:46] System audio: Yeah.

[14:14:47] Microphone: AI note-taker, please add that as a to-do for Mike.

[14:14:53] Microphone: Let's see how this works.

[14:14:54] System audio (Leah Wandler): Yeah.

[14:14:55] Microphone: Yep.

[14:14:56] System audio (Leah Wandler): Like it when we're the experiment.

[14:14:57] Microphone: Yeah, gotta, gotta try it differently and different things.

[14:14:58] System audio (Leah Wandler): And then, so speaking of that,

[14:15:04] System audio (Amber Alexander): AI note-taker for meetings. So What do we have right now, guys? Do you know? Read AI? Yeah.

[14:15:16] System audio (Leah Wandler): Yeah, the issue is that people don't want Read AI in the— like this morning, one of the, like the architect had an AI tool and they're like, we don't even know that it's just automatic and they're like, kick them out.

[14:15:30] System audio (Leah Wandler): Yeah, so it's like if it's ours, like maybe we can insist, but people don't like them. It's true, but the

[14:15:38] System audio (Amber Alexander): one—

[14:15:39] System audio (Crystal Wandler): and I think the one— is this Granola, Mike, that you're— okay.

[14:15:40] Microphone: It is granola that I'm trying. Yeah.

[14:15:43] Microphone: Yeah.

[14:15:44] System audio (Leah Wandler): And

[14:15:44] System audio (Amber Alexander): so, so yeah,

[14:15:45] System audio (Crystal Wandler): so he's, so

[14:15:46] System audio (Amber Alexander): this is something we could have and it's for us, but then the clients don't see it.

[14:15:52] Microphone: Mm-hmm.

[14:15:54] System audio (Amber Alexander): But then like, I would love to be able to have something.

[14:15:58] System audio (Amber Alexander): That we can have going during a kickoff call where it's like, okay, this is a great idea because your finger, like you can only capture so much manually and then it's like, oh, this is a strength and this is a strength and this is good and this is a project and we did this and we did this and da da da da da da, and then you take the whole transcription.

[14:16:17] System audio (Amber Alexander): All of that into the chat.

[14:16:19] System audio (Amber Alexander): When you're— when we're setting up the project of like, and here's the notes from the kickoff call.

[14:16:25] System audio (Amber Alexander): Like, let's bring this into the flavor that you couldn't quite capture manually.

[14:16:33] System audio (Amber Alexander): And maybe we do. I, I, I liked that it's visible just for transparency, but I've also had like Carlson doesn't like it and like people don't love the AI versus if it's something we just have for us behind the scenes.

[14:16:50] System audio (Amber Alexander): It doesn't

[14:16:51] System audio (Crystal Wandler): distribute it.

[14:16:52] System audio (Crystal Wandler): We can refer

[14:16:53] System audio (Amber Alexander): back and then it.

[14:16:55] System audio (Crystal Wandler): I'm not like

[14:16:56] System audio (Amber Alexander): racking my brain going.

[14:16:57] System audio (Amber Alexander): What did Brad say we should do here?

[14:17:00] System audio (Leah Wandler): Shit, I didn't get it.

[14:17:01] System audio (Crystal Wandler): Yeah.

[14:17:02] System audio (Crystal Wandler): Like, I know for the Read AI, there's been times where if it's sensitive, they're like, remove it. Because if a transcription comes out, like, especially if someone leaves early and you stay behind, It's for moments like that where it's like, don't do that. Yeah, well, and that's

[14:17:08] Microphone: Mm-hmm.

[14:17:16] Microphone: Or, or you join early and then you just say some really unhinged things and then it goes out with the summary. Yep.

[14:17:22] System audio (Crystal Wandler): Yeah, you

[14:17:22] System audio (Amber Alexander): just shoot the

[14:17:23] System audio (Crystal Wandler): shit and then it's like, oh God. And then that's what— because that was beaver, beaver, beaver, beaver, beaver. Well, that one, there was one pursuit we Did with beer too,

[14:17:35] System audio (Amber Alexander): because originally the Read AI would automatically distribute to everyone.

[14:17:24] Microphone: Yeah.

[14:17:40] System audio (Amber Alexander): And then Derek's like, We are partnering with a competitor.

[14:17:46] System audio (Amber Alexander): I don't want her, like, even though she was present, I don't want her to have access to this. So I actually left the meeting going, went into Read AI, disabled it all before I ended the meeting so that it didn't get distributed.

[14:18:01] System audio (Amber Alexander): But like, it's kind of a piss-off because I like, I like the last few.

[14:18:08] System audio (Amber Alexander): Meetings I've had, I've booted the AI because I'm like, well, I don't

[14:18:12] System audio (Crystal Wandler): get the summary anyway. This is really annoying. Ever since Accurate, I don't get Read AI anymore. Me neither. Yeah. So we're disabled on that. So for granola, for this

[14:18:23] System audio (Amber Alexander): one, and we could like pilot it, A, is it a cost? And B, is that something that you start?

[14:18:23] Microphone: Mm-hmm.

[14:18:31] System audio (Amber Alexander): Before.

[14:18:32] System audio (Amber Alexander): Like you have to manually start the granola before you hop in the meeting?

[14:18:36] Microphone: Um, it gives you a little prompt.

[14:18:39] Microphone: So there's 2 ways you can do it. You can invite it, or it actually like is like, hey, you have a meeting, which is great for me because I always forget to join meetings. Uh, it'll pop up my corner and say, hey, you got a meeting in 2 minutes due, and you just click Start, it launches Granola and starts the meeting for you, which I find remarkably helpful.

[14:18:56] System audio (Crystal Wandler): That's it. That's handy. That's handy.

[14:18:58] Microphone: Um, and then it, uh, you can get it to generate the summary.

[14:19:05] Microphone: Let's see, I'll share my screen again. You guys can look at one that I did today. So I had a talk about— I was doing a Shopify site for a customer and they were talking about their previous site. So this was— you can see my notes. Sorry, I didn't take any notes.

[14:19:23] Microphone: Where was the actual transcript? There it is there. So you can kind of go through and see what this transcript was, but then this is the summary.

[14:19:29] System audio: Hmm.

[14:19:34] System audio (Amber Alexander): Nice.

[14:19:35] Microphone: Uh, and it's pretty cut and dry.

[14:19:38] Microphone: Uh, there are, there is the ability to see, yeah, who was there.

[14:19:43] Microphone: In the meeting, and you can add it to folders.

[14:19:46] Microphone: If you want to have a folder for customer and whatnot. So, uh, to be honest, I haven't gone deeper.

[14:19:47] System audio (Crystal Wandler): Uh,

[14:19:53] Microphone: This.

[14:19:54] System audio (Amber Alexander): Yeah.

[14:19:54] Microphone: Um, Yeah, it's just, it seems to work well. I appreciate for me, because I have a lot of some in-person meetings, so I have an iPhone app.

[14:20:06] System audio (Crystal Wandler): Oh.

[14:20:06] Microphone: I have an Apple Watch app. Uh, you guys could do your in-person meeting and go, hey, like, we're having some really good ideas, we're brainstorming, but we don't necessarily want to start a Teams call to then start recording something. But we want transcription, just hit start and throw it on your computer, on your phone, and just start talking. Like Amber and I were at dinner, lunch, that's what it was. Yeah.

[14:20:20] System audio: Mm-hmm.

[14:20:26] System audio (Amber Alexander): Lunch.

[14:20:29] System audio (Leah Wandler): Mm-hmm.

[14:20:31] System audio (Amber Alexander): And we were talking about this, like this tech, and he's just like, oh, hold on, bloop. And he like puts the phone in the middle and is like, yeah.

[14:20:31] Microphone: And I was like, yeah.

[14:20:34] Microphone: Yeah.

[14:20:37] Microphone: Let's, let's give this a go. So yeah, it's, um, Um, yeah, it's, it's pretty solid. It works well.

[14:20:48] Microphone: And

[14:20:48] System audio (Crystal Wandler): And it

[14:20:49] System audio (Crystal Wandler): doesn't show up in the meeting.

[14:20:50] Microphone: It doesn't show up in the meeting.

[14:20:51] System audio (Crystal Wandler): Okay, that's a good thing.

[14:20:52] Microphone: So it's what it's doing is I think it's interfacing between my microphone and my speaker, and then it's doing audio transcription.

[14:21:00] System audio (Crystal Wandler): Okay.

[14:21:01] Microphone: So

[14:21:02] System audio (Crystal Wandler): And then we could always add our notes. Like, our notes could be handy for anything we think.

[14:21:04] Microphone: Yeah.

[14:21:08] System audio (Crystal Wandler): Add to the meeting. So if any of us have to look back on these meetings.

[14:21:12] System audio (Crystal Wandler): Mm-hmm.

[14:21:13] System audio (Crystal Wandler): And then if we could

[14:21:15] System audio (Amber Alexander): say, I guess so, like if we have the transcription maybe in as part of our like project files.

[14:21:24] System audio (Amber Alexander): We could almost, we could add another folder, which is like meeting notes.

[14:21:27] Microphone: Mm-hmm.

[14:21:28] System audio (Amber Alexander): And then we could automatically save the summaries or transcriptions in the project folder. So then say if I run a call for one of you guys or vice versa, You can go in and see the summary even if you need to like go back and see who said what, like then it's all accessible.

[14:21:49] System audio (Amber Alexander): And it lives with that project.

[14:21:52] Microphone: Yeah, you could actually connect Chad to Granola and ask it about your meetings. That's what this bottom part is, this MCP.

[14:21:59] System audio: Yeah.

[14:22:03] System audio (Crystal Wandler): Can you send

[14:22:04] System audio (Amber Alexander): that URL to us? Because

[14:22:06] System audio (Leah Wandler): I'm going to mess around with like the desktop version of chat too.

[14:22:11] System audio (Leah Wandler): Just to kind of get things automated throughout. Yeah, because we did last time we talked, Crystal, we don't have the desktop we've been using. And I'm like, yeah, yeah, there's a desktop app for it. Wow. The problem here, I know it's so basic and we should know this, but.

[14:22:13] Microphone: Yeah.

[14:22:18] Microphone: Yeah, this is, this is the desktop version.

[14:22:21] Microphone: Yeah.

[14:22:27] Microphone: Yeah.

[14:22:28] Microphone: Yeah, that's written there.

[14:22:29] System audio (Leah Wandler): Hopefully I

[14:22:30] System audio (Leah Wandler): can install it.

[14:22:31] System audio (Crystal Wandler): I mean, just harass Accurate if you can't. Yeah.

[14:22:35] Microphone: Yep, pretty much.

[14:22:37] System audio (Crystal Wandler): Just send them a message immediately. Be like, hey, I need this right now. Yeah.

[14:22:39] Microphone: Um, yeah, so that's— I don't know, it's, it's just I got targeted by some ads, so Granola seemed good. I haven't tested it beyond a week.

[14:22:42] System audio (Amber Alexander): Yeah, we

[14:22:46] System audio: Yes.

[14:22:50] Microphone: Um, I'm not a cat.

[14:22:51] System audio (Amber Alexander): I

[14:22:51] System audio (Amber Alexander): mean, the basic is free. Like, we could all sign up for the basic.

[14:22:58] System audio (Amber Alexander): Is there a certain amount of meetings with the basic

[14:23:01] System audio (Amber Alexander): though?

[14:23:02] System audio (Amber Alexander): It says limited meeting history, so your meeting notes stay viewable and searchable for 30 days.

[14:23:09] System audio (Amber Alexander): Oh, so it's a trial.

[14:23:11] System audio (Amber Alexander): Yeah.

[14:23:13] System audio (Amber Alexander): Because that was— and then if we really like it, we only got like 3 meetings and then it stopped. Yeah.

[14:23:22] Microphone: Yeah.

[14:23:24] Microphone: Anyway, you can try it out, see.

[14:23:26] Microphone: I dropped it in chat, so.

[14:23:28] System audio: Yeah.

[14:23:30] System audio: Yeah.

[14:23:30] System audio (Crystal Wandler): Yeah, I think I'll, I'll

[14:23:32] System audio (Amber Alexander): give it a go, check it out.

[14:23:34] System audio (Amber Alexander): And we can like

[14:23:36] System audio (Crystal Wandler): And then even if we do

[14:23:38] System audio (Amber Alexander): end up, because I think we're paying something.

[14:23:41] System audio (Amber Alexander): Are you paying AI? I feel like it's the Windows side or something. I can't remember. Yeah, so I can see how much that is because even after that it's $14 per month if we want to— like, I think it's if we love it and want to I feel like I was 20 or something sounds right to my brain. Yeah. Back in the day though. With that being said

[14:24:00] System audio (Crystal Wandler): then, because if this connects to say ChatGPT

[14:24:04] System audio (Leah Wandler): and we each have our own like transcribing and everything, we all share the exact same ChatGPT account and login, which we need to

[14:24:12] System audio (Amber Alexander): volley up to business so we all have our own logins. We just, I just need to I've been so afraid to pull the trigger, mostly because I don't want to just like fuck our shit, but it has to happen.

[14:24:25] System audio (Amber Alexander): Like we all, and then too, like, like when Crystal was on holidays lastly, I couldn't get in, I had to bug Crystal and wait. It's just not effective anymore.

[14:24:35] System audio (Amber Alexander): Yeah.

[14:24:36] System audio (Amber Alexander): So.

[14:24:37] System audio (Amber Alexander): I'm hearing

[14:24:38] System audio (Crystal Wandler): I can't go on vacation. That's what I got from that. Just saying, that would be your takeaway. Not everything's about— not that we need the tools, but Okay, cool. So we'll, we'll make that actually, and this

[14:24:54] System audio (Amber Alexander): week would be a good week for it.

[14:24:57] System audio (Amber Alexander): Mm-hmm.

[14:24:58] System audio (Amber Alexander): Yeah.

[14:24:59] System audio (Amber Alexander): Because we're, we're doing the things, but we're

[14:25:03] System audio (Crystal Wandler): Waiting.

[14:25:04] System audio (Amber Alexander): Yeah.

[14:25:06] System audio (Amber Alexander): Yeah.

[14:25:07] System audio (Crystal Wandler): So.

[14:25:08] System audio (Crystal Wandler): Please do it when we have Daddy available, just in

[14:25:11] System audio (Amber Alexander): case I accidentally break our ChatGPT.

[14:25:14] System audio (Crystal Wandler): Yep.

[14:25:15] System audio (Crystal Wandler): Control Z, control Z, control Z.

[14:25:20] System audio (Crystal Wandler): Yeah.

[14:25:21] System audio (Crystal Wandler): But yeah.

[14:25:23] System audio (Crystal Wandler): I mean, I'm down to give Granola a try,

[14:25:25] System audio (Amber Alexander): and I do like that it's kind of sneaky

[14:25:27] System audio (Crystal Wandler): in the background. Yeah. And that— because it's just for us anyway.

[14:25:32] System audio (Leah Wandler): Exactly.

[14:25:32] System audio (Amber Alexander): And it— we are, we're, we are busy enough.

[14:25:35] System audio (Amber Alexander): We have enough projects going that we need something to help us keep it all straight.

[14:25:40] System audio (Amber Alexander): Because like in my head it bleeds together, but having the notes and the summaries like that we can refer back to.

[14:25:50] System audio (Amber Alexander): We don't have to take ourselves, I think.

[14:25:53] System audio (Amber Alexander): Is

[14:25:53] System audio (Crystal Wandler): really important.

[14:25:55] System audio (Leah Wandler): So the clients don't have to watch me misspell everything 100%.

[14:26:00] System audio (Leah Wandler): Me too. It's like, I'll just go— I'm like, just, I'll fix this later, guys. Don't even read it. Like, I know what I'm trying to say here.

[14:26:09] System audio (Crystal Wandler): Uh, okay,

[14:26:10] System audio (Amber Alexander): that's cool.

[14:26:12] System audio (Amber Alexander): And then it doesn't say, have you come across? I know it says it only stores them for a month, Mike, but are there like, is it a fixed number of meetings per month or they just store it for a month?

[14:26:23] Microphone: It's my understanding it's just time-based, not count-based.

[14:26:28] System audio (Amber Alexander): Love that.

[14:26:31] System audio (Amber Alexander): Love that.

[14:26:34] System audio (Crystal Wandler): Yeah, and there's

[14:26:35] System audio (Amber Alexander): no— yeah, there's no saying too, like, even though maybe the Transcription won't be available, but we can always export the, the summary.

[14:26:49] System audio (Crystal Wandler): What if we save it up? Because we always send meeting notes to clients after. What if we automatically set it up where chat would just take it and make them email for you? Yes.

[14:26:58] Microphone: Yeah, the integrations are wonderful. Like you can literally just have it.

[14:27:03] Microphone: Prompt chat to do that for you.

[14:27:04] System audio (Amber Alexander): Yeah, we'll know within 10

[14:27:06] System audio (Crystal Wandler): minutes after the meeting to check in, just boop, send. Yep. And like, and that, and then that too, that helps keep

[14:27:12] System audio (Amber Alexander): accountability. It helps stay on clients because I know that's one thing that Sean has asked for us to do for BR2, especially of like whenever we send an update, keep a running list just so he— because he keeps forgetting to do the freaking schedule. So it's just like, still need schedule, still need, like, here's your ongoing list. This is still what's outstanding. Like, beat a dead horse.

[14:27:37] System audio (Amber Alexander): Then if we can set it up so that it automatically is like, here's the notes from the meeting, here's everyone's key takeaways, and here's our, like, here's still the outstanding list reminder.

[14:27:49] System audio (Amber Alexander): Hello.

[14:27:52] System audio (Amber Alexander): And it just goes into our— what's the word— drafts folder. So you just open your drafts and be like, change this, change that, send

[14:28:02] System audio (Crystal Wandler): it. Then, then

[14:28:03] System audio (Amber Alexander): the post Meeting summary turns into 5 minutes instead

[14:28:08] System audio (Crystal Wandler): of 30. Yeah.

[14:28:10] System audio (Leah Wandler): Sorry, I'm gonna add little tiny notes for us to do

[14:28:15] System audio (Amber Alexander): immediately. Thank you, Leah.

[14:28:17] System audio (Amber Alexander): Okay, so that's— and then that also goes into what my fourth was, the AI email integrations.

[14:28:25] System audio (Amber Alexander): Of— and so you use Claude right now, Mike, right, for your email stuff?

[14:28:28] Microphone: I do.

[14:28:30] Microphone: Yep.

[14:28:31] Microphone: Yep.

[14:28:32] Microphone: Yeah, so I use it. I will share my screen. So I was doing some work for a customer. I have an ongoing scheduled task. So every Friday it reads what I did throughout the week.

[14:28:46] Microphone: And automatically creates an email for me.

[14:28:50] Microphone: And so I didn't send it on Friday because I wasn't feeling it.

[14:28:57] System audio: Sorry.

[14:28:57] Microphone: So I did some work over the weekend. So I asked, hey, what I've done today and over the weekend, can you please redo the draft? And sitting in my drafts.

[14:29:09] Microphone: Is this email that it made? Yeah.

[14:29:16] Microphone: So I didn't type any of this.

[14:29:20] Microphone: It did all of it for me.

[14:29:21] Microphone: I was able to Yeah, not have to.

[14:29:29] Microphone: Type any of it.

[14:29:31] Microphone: Great.

[14:29:31] System audio (Leah Wandler): Sorry. And how does

[14:29:32] System audio (Leah Wandler): it know what you've done throughout the week?

[14:29:31] Microphone: Um, So it knows that because I have connected it to both my inbox as well as my coding platform. So it is also my So I was asking it to— what did I ask it to do today? Uh, scroll to the top. All right, uh, so they were asking, yeah, when someone Add something to cart, they want it to show up a suggested item.

[14:30:02] Microphone: Uh, so it sat and noodled through that and I gave it a little, some prompts and told it to give some recommendations and it was doing some ideas and thinking and then, uh, it's done. It did it.

[14:30:17] System audio (Leah Wandler): But basically

[14:30:18] System audio (Leah Wandler): you're gonna have to run everything through.

[14:30:18] Microphone: It added

[14:30:21] System audio (Leah Wandler): And it'll like read, because some tasks we do without AI for the client.

[14:30:26] Microphone: Like what?

[14:30:27] System audio (Leah Wandler): Yeah.

[14:30:28] System audio (Leah Wandler): Like if we're editing a photo or anything like that, if they're like, hey, can you do this really quickly for me, add this to whatever, we don't go through chat for that if it's something we could do manually within 5, 10 minutes or whatever.

[14:30:36] Microphone: How would How would you get that to them without Chad knowing?

[14:30:45] System audio (Leah Wandler): Okay. So

[14:30:47] System audio (Leah Wandler): it auto— so, or

[14:30:50] System audio (Amber Alexander): Sorry, Leah, I cut you off. No, no, go ahead.

[14:30:52] System audio (Leah Wandler): No, no, please.

[14:30:53] Microphone: How, how would you get it to them without them knowing?

[14:30:53] System audio (Leah Wandler): Okay, so

[14:30:58] Microphone: Like, would you, would you fax it to them without Chad knowing?

[14:30:58] System audio (Leah Wandler): Because it would read

[14:31:00] System audio (Leah Wandler): emails, right? Yeah.

[14:31:02] Microphone: Would you— okay, get your pager and type it out? Like, you would email it, right? Yeah, yeah, but you would email it, right?

[14:31:03] System audio (Leah Wandler): Yes, yes, we do. Well, you don't use fax anymore? Oh my God, I've— I got my Nokia up again.

[14:31:11] Microphone: It reads you.

[14:31:12] System audio (Leah Wandler): Little, little BlackBerry too.

[14:31:14] System audio (Leah Wandler): You never know what AI is keeping track of, guys. Carrier pigeons.

[14:31:16] Microphone: It reads you.

[14:31:18] Microphone: It reads your email, so it'll say like, hey, you, you got this email.

[14:31:19] System audio (Leah Wandler): Yeah.

[14:31:22] Microphone: Replied to it with the updated picture within 5 to 10 minutes.

[14:31:27] Microphone: Like, you can actually ask it.

[14:31:28] System audio (Leah Wandler): Yep, I'm crazy.

[14:31:30] Microphone: To then update your.

[14:31:33] Microphone: Chime tracking based on you doing that.

[14:31:36] Microphone: And added.

[14:31:38] Microphone: A note for invoicing.

[14:31:39] Microphone: I got it to it.

[14:31:41] System audio (Leah Wandler): That

[14:31:41] System audio (Leah Wandler): way we can get rid of Crystal.

[14:31:43] Microphone: Mm-hmm.

[14:31:45] System audio (Leah Wandler): That way we can get rid of Crystal. Yep.

[14:31:45] Microphone: No.

[14:31:47] Microphone: That, that way, that way Crystal has time to do things that are actually enjoyable.

[14:31:52] System audio (Leah Wandler): Like Grand Theft Auto.

[14:31:53] Microphone: Not working with QuickBooks, because everyone who works with QuickBooks— yeah, there we go.

[14:31:57] System audio (Leah Wandler): Oh my God, I could play so much

[14:32:00] System audio (Crystal Wandler): WoW forever.

[14:31:58] Microphone: But like I got QuickBooks hooked up to Claude. Excuse me.

[14:32:08] Microphone: Sorry, I'm dying a bit here, and I found a bunch of things that I hadn't invoiced for.

[14:32:17] Microphone: So I got it to review my inbox.

[14:32:20] Microphone: Versus what was invoiced, and it found a comparison, and it was like, hey Mike, you should invoice for these. So if you do everything in a system that the AI can see, you can then ask it questions about it.

[14:32:33] System audio (Crystal Wandler): I

[14:32:34] System audio (Crystal Wandler): think the biggest thing would be if we're sending emails, then we'd have to lay step by step what we've done in templates. Like, we're not just, we've updated the template then.

[14:32:44] Microphone: Hmm, sure, if you want.

[14:32:45] System audio (Crystal Wandler): Because we write different sections at different points then.

[14:32:48] Microphone: Sure.

[14:32:49] System audio (Crystal Wandler): But

[14:32:49] System audio (Amber Alexander): already, like, you and Leah are so good of like, here's a template, here's a list of what we need, like, boop, boop, boop, boop. Oh, I do it sections in

[14:32:59] System audio (Crystal Wandler): different prompts.

[14:33:00] System audio (Amber Alexander): I split them up. Yeah, but it's still in the same project, right? And chat. Yeah. Yeah. Because we have the chat that when we do sections and

[14:33:09] System audio (Leah Wandler): stuff,

[14:33:10] System audio (Crystal Wandler): because it's going to read the whole thing for us. Yeah. Yeah.

[14:33:03] Microphone: Chat or project, yeah.

[14:33:14] System audio (Amber Alexander): So in terms of these integrations, so because we're already so Enmeshed with Chad.

[14:33:24] System audio (Amber Alexander): Probably makes sense for us to stick with Chad. Mike, I'm asking.

[14:33:32] System audio (Amber Alexander): Like, look at— I mean, obviously step one is updating our Chat, upgrading Chat to Business so we each have our own login and personas within there.

[14:33:50] System audio (Amber Alexander): That's really the first step.

[14:33:51] Microphone: Yeah, I think again, it's— you should go through the exact same process as your project management tool of what is— what are you looking for from this AI platform?

[14:33:58] System audio (Amber Alexander): Mm-hmm.

[14:34:00] System audio (Amber Alexander): Mm-hmm.

[14:34:03] System audio (Amber Alexander): Yeah.

[14:34:04] Microphone: And there is some differences between Chad and Claude.

[14:34:09] System audio (Amber Alexander): Mm-hmm.

[14:34:12] System audio (Amber Alexander): Can we ask Chad about Claude? He's not gonna get all butthurt. You've been cut off, Amber. Shit. You'd like it so much, go to Claude. 100%.

[14:34:12] Microphone: I don't think Yeah, 100%.

[14:34:16] Microphone: Get it? Do it? Yeah.

[14:34:21] Microphone: Oh.

[14:34:22] Microphone: Always say please.

[14:34:24] Microphone: Yeah, make sure you say please, but you know, when it takes over, um, but yeah, no, like definitely.

[14:34:27] System audio (Crystal Wandler): Yeah, Skynet's our ass.

[14:34:30] Microphone: Yeah, but I think there's value in, in, in doing going through your tools process because you guys should do this anytime you, you adopt a new tool, whether it's InDesign Or Chad or, or the next.

[14:34:40] System audio (Amber Alexander): Yeah.

[14:34:46] Microphone: Project tool that you're using to help customers? I think there's value in it.

[14:34:52] System audio: Yeah.

[14:34:54] System audio (Amber Alexander): So then for Thursday, we can go through this exercise really a couple times, like one with chat. I do think too Thursday when we're all together, let's upgrade our chat and then we can just get everything set up.

[14:35:07] System audio (Amber Alexander): And I'll just do it today.

[14:35:09] System audio (Amber Alexander): We can absolutely, we could do it right now. Yeah, because we keep

[14:35:13] System audio (Leah Wandler): delaying it, say we will do it, and that's been a couple months now. Okay, so let's see. Just do it. Just do it. Yeah, because if we forgot Or forget to do it on Thursday because we're like, oh, we'll do it on Friday in the morning. We ran out of time.

[14:35:27] System audio (Leah Wandler): You're right. We have time right now. We're in the middle of a tech call. And we have Daddy.

[14:35:31] System audio (Leah Wandler): For 30

[14:35:32] System audio (Amber Alexander): more— for one more hour. I booked us for an hour and a half. Damn.

[14:35:36] System audio (Amber Alexander): Okay.

[14:35:38] System audio (Amber Alexander): So.

[14:35:39] System audio (Amber Alexander): We are at plus right now.

[14:35:42] System audio (Crystal Wandler): Yep.

[14:35:45] System audio (Crystal Wandler): It's a 5-hour limit. What 5-hour limit are they talking about? 5 times

[14:35:51] System audio (Amber Alexander): more standard usage, no 5-hour limit.

[14:35:58] System audio (Amber Alexander): What does

[14:35:59] System audio (Amber Alexander): that mean, Michael? Ask Chad.

[14:36:01] Microphone: There you go.

[14:36:01] System audio (Crystal Wandler): Yes.

[14:36:02] Microphone: The, uh, the 5-hour limit is, I think it's like, uh, if you're doing, uh, coding or it's called work.

[14:36:12] Microphone: ChatGPT work, so you can give it a task and it can't run longer than 5 hours.

[14:36:14] System audio (Amber Alexander): Mm-hmm.

[14:36:18] System audio (Amber Alexander): Oh,

[14:36:18] System audio (Amber Alexander): okay. I

[14:36:19] System audio (Amber Alexander): think we're probably okay. Yeah.

[14:36:23] System audio (Amber Alexander): Access across desktop, web, and mobile.

[14:36:26] System audio (Amber Alexander): Oh,

[14:36:27] System audio (Crystal Wandler): it does connect to 365, which is nice, just in case. So if we do want to connect,

[14:36:32] System audio (Amber Alexander): so say we want to connect this to our 365, connect Chad too, so Chad can start Helping us with our emails and doing all of that. Do I have to do a freaking project with Accurate? I don't want to pay $5 grand for Morgan to fuck up our shit.

[14:36:46] Microphone: I will do it. I, I have an admin account now.

[14:36:50] Microphone: So.

[14:36:51] Microphone: Yeah.

[14:36:51] System audio (Crystal Wandler): Appreciate you, Daddy. We'll buy you, we'll buy you a beer at the Elkskin.

[14:36:52] Microphone: You're welcome. Yeah, I'm just wonderful. I'm excited. Yeah, no, I'll— I'm getting it to— I'm getting Claude to build me a script to make sure everything's good before we do it. So.

[14:37:07] System audio: Okay.

[14:37:08] Microphone: And then I would consider the monthly plan as well, like with how fast things are moving in the, in the AI world, getting locked into an annual commit.

[14:37:08] System audio (Amber Alexander): Cool.

[14:37:10] System audio (Amber Alexander): I don't.

[14:37:13] System audio (Crystal Wandler): Mm,

[14:37:14] System audio (Crystal Wandler): that's fair.

[14:37:19] Microphone: For all you know, the next greatest one is going to come out tomorrow.

[14:37:23] System audio: Okay.

[14:37:24] Microphone: Yeah, you save 20%, but that's just my 2 cents.

[14:37:27] System audio: Yeah, it's not worth it.

[14:37:29] System audio (Crystal Wandler): Yeah, I

[14:37:29] System audio (Leah Wandler): mean,

[14:37:30] System audio (Amber Alexander): if we're doing the standard seat for now per person.

[14:37:34] System audio (Amber Alexander): That makes sense.

[14:37:35] System audio (Amber Alexander): We can always bump up to premium if we need, and we can always switch it to annual if we're like, no, we're— we want to lock in. There would need a lot of promises for it to be like annual's good. Yeah.

[14:37:40] Microphone: Mm-hmm.

[14:37:46] Microphone: Yeah, like, I, I, I— my Claude runs pretty much 8 hours a day.

[14:37:48] System audio (Amber Alexander): With how everything's going, yeah.

[14:37:55] Microphone: And I've hit my limits.

[14:37:58] Microphone: 3 times in the last month.

[14:38:00] System audio (Amber Alexander): A.

[14:38:00] Microphone: But you have to like be on it to like have it constantly doing that.

[14:38:04] System audio (Amber Alexander): See, oh sweet, we can do 3.

[14:38:09] Microphone: Okay.

[14:38:10] System audio (Amber Alexander): 3 employees, perfect.

[14:38:11] Microphone: Make it, make it 4 so that I can help set it up.

[14:38:13] System audio (Amber Alexander): Yeah.

[14:38:14] System audio (Crystal Wandler): Oh.

[14:38:16] System audio (Amber Alexander): Yeah.

[14:38:16] Microphone: Perfect.

[14:38:17] System audio (Amber Alexander): Yes, thank you very much.

[14:38:19] System audio (Amber Alexander): Okay, and then I would like That one.

[14:38:27] System audio (Amber Alexander): Give me just a quick— Amber,

[14:38:30] System audio (Leah Wandler): screenshot,

[14:38:31] System audio (Amber Alexander): screenshot! Oh God, chat, chat! All right, it's gonna be— I guess Crystal, it's your email for right now. I have

[14:38:40] System audio (Crystal Wandler): the power. Just joking. Okay.

[14:38:44] System audio (Crystal Wandler): The billing is yours though, I know that.

[14:38:48] System audio (Crystal Wandler): Just because I set it up.

[14:38:52] System audio (Crystal Wandler): I love that we all still use LastPass but Leah, which Mike also— oh,

[14:38:57] System audio (Amber Alexander): that— thank you. Yep. Okay. Yep. There we go. Thank you.

[14:39:03] System audio (Amber Alexander): Amber, your middle

[14:39:04] System audio (Leah Wandler): name is Dawn.

[14:39:05] System audio (Amber Alexander): That's adorable.

[14:39:07] System audio (Amber Alexander): Yeah.

[14:39:08] System audio (Amber Alexander): Yeah.

[14:39:15] System audio (Amber Alexander): Mike also

[14:39:16] System audio (Amber Alexander): was looking at like doing an open source one for our passwords and getting away from LastPass. Also code.

[14:39:18] Microphone: Wrong, wrong.

[14:39:21] Microphone: It's 2P4.

[14:39:25] System audio (Amber Alexander): I

[14:39:25] System audio (Crystal Wandler): knew that.

[14:39:27] System audio (Leah Wandler): What?

[14:39:27] System audio (Amber Alexander): Is that crazy that I

[14:39:29] System audio (Crystal Wandler): know your guys's address? Oh, what? Whoa.

[14:39:34] Microphone: All good.

[14:39:35] System audio (Crystal Wandler): Okay.

[14:39:38] System audio (Crystal Wandler): I like how Google suggested it for you and you were like, nay, nay.

[14:39:43] System audio (Crystal Wandler): Wow.

[14:39:44] System audio (Crystal Wandler): Okay, subscribe.

[14:39:47] System audio (Crystal Wandler): Yep.

[14:39:48] System audio (Crystal Wandler): Oh boy.

[14:39:50] System audio (Crystal Wandler): There we go, we're in. Drum roll.

[14:39:54] System audio (Amber Alexander): So you

[14:39:55] System audio (Leah Wandler): guys

[14:39:55] System audio (Crystal Wandler): have to make a payment. I don't have to. Yeah.

[14:40:01] System audio (Leah Wandler): All right. Yeah, if you

[14:40:02] System audio (Crystal Wandler): want to open source LastPass, that'd be great, but I'm paying for it right now, so that would suck. You should be on our plan, Crystal. It's biannual. Nope.

[14:40:07] Microphone: I, uh,

[14:40:11] System audio (Crystal Wandler): What? Yeah, no.

[14:40:13] Microphone: Okay, if you want to add that as a to-do for me, I'll get you guys on. I did spin up a— it's called Vault Warden, uh, so passwords.42.net, so, or .ca.

[14:40:25] System audio (Crystal Wandler): Nice.

[14:40:27] System audio (Crystal Wandler): Oh, then I— could we just transfer all the, uh, the website logins to you and then you can just use mine?

[14:40:33] Microphone: Yep.

[14:40:35] Microphone: It does have an import functionality. Yep.

[14:40:35] System audio (Crystal Wandler): That would help.

[14:40:39] Microphone: Yeah, yeah, it also has like vaults, so like all the website stuff can go into one vault and, and, uh, all the— anyway, it's good.

[14:40:42] System audio (Crystal Wandler): Oh yes.

[14:40:46] System audio (Crystal Wandler): Nice.

[14:40:47] System audio (Crystal Wandler): Yeah, if you have any.

[14:40:49] System audio (Crystal Wandler): Websites I can just be like, bloop.

[14:40:50] Microphone: Yep.

[14:40:51] System audio (Crystal Wandler): There's the 42 account.

[14:40:53] Microphone: So

[14:40:58] System audio (Crystal Wandler): Yeah, I use

[14:40:59] System audio (Crystal Wandler): GitHub all the time, me and BH, for add-ons for WoW and modding.

[14:41:01] Microphone: Yeah.

[14:41:03] Microphone: It's really good.

[14:41:05] Microphone: Yeah, they do a good job.

[14:41:05] System audio (Crystal Wandler): Yeah.

[14:41:10] System audio (Amber Alexander): Hey,

[14:41:10] System audio (Amber Alexander): what's your company or team name?

[14:41:20] System audio (Crystal Wandler): Okay.

[14:41:20] System audio (Crystal Wandler): Oh, this is worse. So this is all 3 of you.

[14:41:24] System audio (Crystal Wandler): Yes, this will be.

[14:41:26] System audio (Crystal Wandler): You can do our roles,

[14:41:28] System audio (Amber Alexander): which makes sense.

[14:41:29] System audio (Crystal Wandler): Everyone win.

[14:41:30] System audio (Crystal Wandler): Admin or owner. Yeah. Oh yeah. Yeah.

[14:41:35] System audio (Crystal Wandler): You could upload resumes.

[14:41:38] System audio (Crystal Wandler): That's adorable. That's pretty cool.

[14:41:51] System audio (Crystal Wandler): Mm-hmm.

[14:41:57] System audio (Crystal Wandler): And then if you can

[14:41:58] System audio (Crystal Wandler): change my role eventually, I don't know what my role is.

[14:42:01] System audio (Crystal Wandler): Yeah.

[14:42:02] System audio (Amber Alexander): Sending

[14:42:03] System audio (Crystal Wandler): invites.

[14:42:10] System audio (Crystal Wandler): Oh

[14:42:10] System audio (Crystal Wandler): God, I hate this question.

[14:42:13] System audio (Crystal Wandler): Huh? Yeah, something else.

[14:42:13] Microphone: Something else.

[14:42:18] System audio (Crystal Wandler): Hey, get the

[14:42:19] System audio (Leah Wandler): desktop.

[14:42:21] System audio (Amber Alexander): Doing it.

[14:42:22] System audio (Amber Alexander): I

[14:42:22] System audio (Leah Wandler): downloaded, I just haven't installed yet, so.

[14:42:25] System audio (Leah Wandler): It's in there. It's gonna happen.

[14:42:28] System audio (Leah Wandler): I'm just gonna look it up while I be here.

[14:42:30] System audio (Crystal Wandler): Microsoft

[14:42:32] System audio (Leah Wandler): Store, I see.

[14:42:35] System audio (Leah Wandler): I just don't want it

[14:42:36] System audio (Leah Wandler): to mess with the computer. So we don't want to connect to our SharePoint just

[14:42:40] System audio (Amber Alexander): yet, right?

[14:42:40] Microphone: Not yet, please.

[14:42:41] System audio (Amber Alexander): Like.

[14:42:41] System audio (Amber Alexander): Yeah, well, we'll figure that out. Okay.

[14:42:46] System audio (Amber Alexander): Okay, so when we asked Chad, he said to not

[14:42:50] System audio (Crystal Wandler): add personal account stuff, right? Yeah, he said to keep our

[14:42:57] System audio (Amber Alexander): personal And business separate while we get it all confuzzled. Yeah.

[14:43:05] System audio (Amber Alexander): Because once we transfer it, you can't go back.

[14:43:10] System audio (Amber Alexander): So once

[14:43:11] System audio (Crystal Wandler): we figure that out.

[14:43:14] System audio (Crystal Wandler): Okay.

[14:43:18] System audio (Amber Alexander): There

[14:43:19] System audio (Amber Alexander): we

[14:43:19] System audio (Leah Wandler): go. Just got the email to come or invite.

[14:43:27] System audio (Leah Wandler): Continue.

[14:43:30] System audio (Leah Wandler): Hey, sweet.

[14:43:31] System audio (Leah Wandler): So we might have to— so

[14:43:33] System audio (Amber Alexander): this might be a bit tricky right now because our current open projects are in Crystal's personal.

[14:43:41] System audio (Amber Alexander): So how would we— how would

[14:43:42] System audio (Crystal Wandler): I

[14:43:42] System audio (Crystal Wandler): act like— because you're in mine right now, how would we access my personal? Oh, go to 42 Business.

[14:43:56] System audio (Amber Alexander): Oh.

[14:43:58] System audio (Crystal Wandler): You were in

[14:43:59] System audio (Crystal Wandler): the thing where it like click that. Yeah. Now go 42 Business with the arrow at the very top. Ah, okay. There we go. Personal account. Okay. Just in case we have to do it, like if we still have to do browser For now until we fully set it up. Now we know where we can access

[14:44:15] System audio (Amber Alexander): everything. Yeah. So any, any new ones started should be in the 42 workspace.

[14:44:21] System audio (Amber Alexander): And then we can— does

[14:44:23] System audio (Crystal Wandler): his training.

[14:44:24] System audio (Crystal Wandler): We've done.

[14:44:25] System audio (Crystal Wandler): personal go to the business though, or are we going to have to really be careful of prompts?

[14:44:30] System audio (Crystal Wandler): We'll have to

[14:44:31] System audio (Amber Alexander): probably be careful.

[14:44:33] System audio (Crystal Wandler): So we still will have to grab our instructions from the personal.

[14:44:38] System audio (Crystal Wandler): Well, we always do with the projects. Yeah, but what I'm saying is we're going to have to go back and forth is all I'm saying.

[14:44:44] System audio (Crystal Wandler): I might sign in.

[14:44:46] System audio (Amber Alexander): I might leave myself signed in as you on the browser web.

[14:44:51] System audio (Amber Alexander): And then set up my, mine under my email on the desktop. So if I have to go back for the next little while, then I can.

[14:45:00] System audio (Amber Alexander): Yep.

[14:45:01] System audio (Amber Alexander): It's a little— any new projects start

[14:45:03] System audio (Leah Wandler): on yours, correct?

[14:45:04] System audio (Amber Alexander): Yeah. And maybe this is the time to

[14:45:06] System audio (Crystal Wandler): make a quick prompt library for

[14:45:08] System audio (Leah Wandler): each client so that we can— yeah, Mike, I know, I know. Look at him. Look at him. He's like client instructions. Finally, they're learning. Not artificial intelligence for real. intelligence for real life. For real life. Doing it, doing it. Yeah.

[14:45:31] System audio (Leah Wandler): It's true.

[14:45:31] System audio (Crystal Wandler): Okay, so what if, because I'm almost done this template, I send it to Scott and then we're waiting. I'm waiting till Thursday morning anyway, and then I'm waiting on Marcelo so I could boop them. I could go through the chat, go Through clients, take the latest instruction project, and just maybe I'll just put it in 42, just like a master.

[14:45:50] System audio (Crystal Wandler): Instructions for Chad and just go 42. Why don't you just throw it in each client's? Yeah, sure. I can make each client made for her. Yeah. AI blanket or AI prompts or whatever. And I'll red whatever we normally have to change and then we can just. Yep.

[14:46:06] System audio (Amber Alexander): Yeah, I think that's perfect. And like we could do like each of our clients' master folder, we could have AI— Or do we want it in the project folders?

[14:46:16] System audio (Crystal Wandler): That we're copying. I would do master because we'll adjust

[14:46:18] System audio (Leah Wandler): per project. Yeah, for now master, because if we're going to start new projects, we're going to have to mess with it a little bit anyway. Well, that's why I

[14:46:25] System audio (Crystal Wandler): was saying like having it in just the project folder.

[14:46:27] System audio (Crystal Wandler): I feel like

[14:46:28] System audio (Amber Alexander): the masters make sense because if we're thinking of someone looking for like This, it's not just like for pro— like it's like, cause that the, the prompt or the instruction library is also going to include like kind of who BR2 is and their tone and their voice. Like it's more, I think, a Aligned with branding, we can just have like different iterations of like here's their school, here's their institutional, but like one master, one folder in their masters that. Is like all of their prompts and stuff. Does that make sense? Is that what you're saying, Leah? Yeah.

[14:47:07] System audio (Amber Alexander): I just think that, that personally,

[14:47:10] System audio (Leah Wandler): that's where

[14:47:10] System audio (Amber Alexander): I would put it, but I mean, throw.

[14:47:13] System audio (Amber Alexander): That's where my brain goes as well, because I feel like it's like overarching.

[14:47:20] System audio (Amber Alexander): Yeah.

[14:47:23] System audio (Amber Alexander): We're doing it, guys. Look at us go. Holy shit, 42 work.

[14:47:30] System audio (Amber Alexander): We doing it, we doing it.

[14:47:33] System audio (Amber Alexander): I'm so proud of us.

[14:47:35] System audio (Amber Alexander): I also started a Daddy AI chats in Slack for us so that if, as we're going, if we're having, if we have questions for Mike or anything like that, we can.

[14:47:46] System audio (Amber Alexander): Harass him there.

[14:47:48] Microphone: Yep.

[14:47:49] System audio (Crystal Wandler): Mm-hmm.

[14:47:51] System audio (Amber Alexander): I should

[14:47:52] System audio (Amber Alexander): have invited Ivan just to make him scratch his head.

[14:47:56] System audio (Amber Alexander): Duh.

[14:48:00] System audio (Crystal Wandler): Was there anything else? That was it for me. Okay.

[14:48:05] System audio (Crystal Wandler): Yeah, um, I think, can we maybe have like a monthly check-in,

[14:48:10] System audio (Amber Alexander): like a monthly call with you, Mike? Just get it on the books for like, I mean, we could do like the

[14:48:10] Microphone: Yes.

[14:48:12] Microphone: Yeah.

[14:48:18] System audio (Amber Alexander): 3rd Monday or the last Monday afternoon of every month. And Mondays are slow.

[14:48:25] System audio (Amber Alexander): Yeah.

[14:48:26] System audio (Amber Alexander): And usually if it's a holiday Monday, it's like the first or middle. It's not typically.

[14:48:32] System audio (Amber Alexander): Last Monday? But anyway, even if it is, but we can just set a recurring call just to Just keep you.

[14:48:42] Microphone: Yeah, sounds great.

[14:48:47] Microphone: I will send you guys the outcome of our granola.

<!-- granola:end -->

## Follow-up

