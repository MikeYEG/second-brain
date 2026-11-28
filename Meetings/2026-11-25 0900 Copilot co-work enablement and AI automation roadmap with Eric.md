---
type: meeting
date: 2026-11-25
time: "09:00"
attendees: ["Mike Alexander", "Eric Frey", "Connor Boucher", "Cody Tarrant"]
project: 
source: granola
granola_id: 05cad550-7a3b-4444-912e-4298be581ad2
granola_url: https://notes.granola.ai/d/05cad550-7a3b-4444-912e-4298be581ad2?utm_source=mcp
granola_updated: 2026-11-25T10:03:53.120-06:00
updated: 2026-11-26
tags: [meeting]
---
# Copilot co-work enablement and AI automation roadmap with Eric

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-11-25 09:00 · [open in Granola](https://notes.granola.ai/d/05cad550-7a3b-4444-912e-4298be581ad2?utm_source=mcp)
> **Attendees:** Mike Alexander (mike@40two.ca), Eric Frey (EFrey@krpgroup.com), Connor Boucher (CBoucher@krpgroup.com), Cody Tarrant (CTarrant@krpgroup.com)

## Summary

### Attendees

- Mike Alexander (40two), Ivan Filippov (40two)
- Eric Frey, Director of IT (KRP)
- Brechin Piper, consultant (KRP, 6 months, process/SharePoint/Power Automate focus)
- Connor Boucher, support team (KRP, tier 2.5, escalations + project work)
- Cody Tarrant, partner, assurance and advisory (KRP, co-lead on innovation committee)

### KRP Copilot Rollout to Date

- Pilot started \~early 2026 with managers, directors, principals, partners through tax season
- Rolled out to all \~200 full-time staff after tax season
- Launch was self-guided with minimal structure: “here’s the tool, have fun”
- Copilot Studio (CoWork) currently fully disabled across the org
- Staff increasingly comparing Copilot to Claude and ChatGPT, pushing for more capable tools
- Some power users already experimenting outside approved tools, creating data risk

### Pain Points and Use Cases

- Printing finals: biggest near-term opportunity
  - 3,000 engagements per year, each requiring 7-12 documents printed across CaseWare and tax prep (via Docket virtual printer)
  - Documents must be renamed, moved, and assembled manually: \~45 min per engagement if done slowly, \~15 min for experienced staff
  - Errors require reprinting, adding more time
  - Cody flagged this as high-visibility win: “people would be celebrating that they never have to do printing finals ever again”
- New client onboarding: \~8 hours of data entry across 9 systems per new client
  - Example: husband, wife, 4 small businesses, 1 holding company = 8 entities x 9 systems
- Workflow visibility for managers: new managers go from 2-3 files to 30+ overnight
  - Cody currently gets a printed Monday morning report from his EA showing job status, WIP, and timing
- Service catalog access: partners unaware of offerings in other practice areas
  - Example: SOC 2 audit capability not known across the firm
- Prospecting: LinkedIn research and relationship mapping currently done manually

### RPA vs. CoWork vs. AI Agents

- Eric’s framing: not RPA or AI, it’s “and both,” matched to the right problem
- Ivan’s key point: AI is repeatable 99/100 times, but that 1 failure is unacceptable for accounting deliverables
  - Better to use Claude/AI to build RPA tools than to run processes directly
  - “I don’t know of any company blindly taking Claude’s output and shipping it to customers”
- Printing finals: strong RPA candidate given its repetitive, unchanging nature
  - CoWork computer use (or Claude’s computer use) viable as a stop-gap while RPA is developed
  - CoWork Studio (Copilot) and Claude CoWork both support screen-click automation
- New client onboarding: more complex due to crossing many systems, longer path
- KRP guiding principle: every AI output reviewed by a human before it leaves the building

### CoWork Enablement Plan

- Goal: safely enable CoWork for a pilot cohort by January 2027
- Governance first: define controls, then extend access via M365 user groups (consistent with existing access model)
- Skill files (.md): text-based prompts that standardize how CoWork executes a process
  - Skills can be packaged into M365 plugins and centrally deployed
  - Prevents skill drift: users can’t modify their own version
  - Per-team or per-person variants possible while maintaining IT control
- Pilot rollout approach (Ivan’s recommendation):
  - Start with 5 users, monitor costs after week 1
  - Add 5 more, check costs again, then scale to 25-30
- Cost controls:
  - Eric’s rough budget: $100-200/user/month, overall cap \~$1,000/month for initial pilot of \~5 users
  - M365 allows both per-user and overall monthly spend caps simultaneously
  - Mike dropped a screenshot of the cost management panel in chat
- CoWork limitation: no native API access to CaseWare, tax prep, or Docket; still relies on screen automation
  - Longer-term path: CaseWare Cloud would make data API-accessible; Trillion already used for some audit automation

### Training and Change Management

- One enablement session planned at CoWork launch for innovation committee or power users
- Content: what CoWork does and doesn’t do, setting expectations
- Mike used a KRP-branded deck built with Claude (skills + branding colors) as a live demo of consistent output
- Key distinction to communicate: Copilot has a “hidden layer” restricting creativity for consistency; Claude and ChatGPT do not
- System prompt governance needed: CoWork currently pushes back on working with financial/PII data without explicit permission

### Next Steps

- **Deliver meeting summary and next steps to KRP** (Mike)

  Recap of today's discussion, agreed timelines, and CoWork enablement plan.
- **Confirm pilot user list and M365 user group structure** (Eric)

  Identify power users (e.g. Warren, Nathan) for initial CoWork pilot cohort.
- **Schedule deeper RPA and in-house tooling call with Eric** (Mike)

  Separate conversation to scope printing finals automation and other RPA candidates once CoWork enablement is underway.
- **Target CoWork pilot launch by end of January 2027** (Mike, Eric)

  Enablement + one training session for pilot cohort; timelines not to shift without mutual agreement.

## My notes

_None_

## Transcript

[08:59:09] System audio: Morning, gents.

[08:59:11] System audio (Eric Frey External unfamiliar): Good morning.

[08:59:12] Microphone: Hello. Good morning.

[08:59:14] System audio (Brechin Piper External unfamiliar): How's everybody doing?

[08:59:18] Microphone: Still struggling with this dark. I I don't know.

[08:59:23] System audio (Eric Frey External unfamiliar): I hear you, man.

[08:59:22] Microphone: I

[08:59:23] System audio (Eric Frey External unfamiliar): I hear you, man. It's

[08:59:23] Microphone: Yeah.

[08:59:25] System audio (Eric Frey External unfamiliar): an adjustment.

[08:59:26] Microphone: Getting two kids out of bed at getting them rolling too. They're it's it's a battle. So I'm, don't know.

[08:59:37] System audio (Brechin Piper External unfamiliar): I'm also on team.

[08:59:39] System audio (Brechin Piper External unfamiliar): You know, changing clocks is stupid, but we settled on the wrong time to stay in.

[08:59:45] System audio (Brechin Piper External unfamiliar): Didn't

[08:59:45] System audio (Eric Frey External unfamiliar): we literally have a referendum on this and decided that we wanted to go the other way? That's

[08:59:50] System audio (Brechin Piper External unfamiliar): the best part. They're all nonbinding, so it doesn't matter what we think.

[08:59:55] Microphone: We lost Eric. He's just can't even.

[09:00:05] Microphone: And he's back.

[09:00:09] System audio (Eric Frey External unfamiliar): That was weird.

[09:00:11] System audio (Eric Frey External unfamiliar): Maybe.

[09:00:17] System audio (Eric Frey External unfamiliar): That was super weird.

[09:00:19] Microphone: Teams just said, I can't even. I I I don't wanna deal with time zones.

[09:00:24] System audio (Eric Frey External unfamiliar): Yeah. Well, it... The the weird thing is it popped up and it was, like, Brecken started the meeting. But I I think what actually happened I heard the little ding, is Ivan came into the lobby and for some reason then it decided to boot me.

[09:00:37] System audio (Eric Frey External unfamiliar): I guess there could only be two awesome three, four awesome bearded dudes on the call.

[09:00:44] System audio (Eric Frey External unfamiliar): Yeah.

[09:00:46] System audio (Eric Frey External unfamiliar): K. Let's do a quick round of introductions, and then we can kinda kick things off I did invite Cody, but I don't know if he's coming or not.

[09:00:56] System audio (Eric Frey External unfamiliar): Brecken, maybe I can get you to introduce yourself and your role at KRP.

[09:01:02] System audio (Brechin Piper External unfamiliar): Sure.

[09:01:05] System audio (Brechin Piper External unfamiliar): The camera is in use by another application. Okay. So you won't get to see my awesome beard, but trust me, I have one. I'm also an ex consultant or contractor helping out with, right now, SharePoint and Power Automate. I'd say my happy place and where I bring a lot of value is talking to people and figuring out operational processes, and then looking at the software and realizing, hey.

[09:01:29] System audio (Brechin Piper External unfamiliar): This software is great, but it's not great for what you do.

[09:01:31] System audio (Brechin Piper External unfamiliar): We we should bend or tweak or migrate you to something that works the way you wanna work instead of know, square peg round hole.

[09:01:41] System audio (Eric Frey External unfamiliar): Thanks, Brecken. Yeah. Mike, I think I had mentioned Brecken joined us about six months ago, part time consulting as well.

[09:01:52] System audio (Eric Frey External unfamiliar): He has a background with the Canadian Forces.

[09:01:56] System audio (Eric Frey External unfamiliar): And so he's been really helpful bringing a skill set to the team that we didn't naturally possess. I would say he he has more detail orientation and some good process insights that the rest of us are just kinda running around and winging things some of the times. So with that, Connor, maybe you can kinda introduce yourself.

[09:02:16] System audio (Eric Frey External unfamiliar): Sure. So my name is

[09:02:17] System audio (Connor Boucher External unfamiliar): Connor. I am on the support team at at, KRB.

[09:02:21] System audio (Connor Boucher External unfamiliar): I kinda sit in a in a bit of a 2.5 tier role. So escalations from our other technician where needed. And I'm also involved with some of the long term or project oriented stuff, so, like, it... Like, into implementations, of our firewalling projects or security stuff. So kinda in that in that middle role of longer term stuff and then the day to day support where where it's needed.

[09:02:44] System audio (Connor Boucher External unfamiliar): Yeah.

[09:02:45] System audio (Connor Boucher External unfamiliar): I'll introduce

[09:02:47] System audio (Eric Frey External unfamiliar): myself to you, Ivan, because we haven't had a chance to meet

[09:02:50] System audio (Eric Frey External unfamiliar): before. Eric Fry, director of IT with KRP, me and Mike go a little ways back in in the Edmonton Tech community.

[09:02:57] System audio (Eric Frey External unfamiliar): So pretty excited to have you guys on board helping us out with this project. Cody, maybe I'll just get you to do a quick introduction.

[09:03:07] System audio (Eric Frey External unfamiliar): Yeah. Sure.

[09:03:08] System audio (Cody Tarrant External unfamiliar): Hi, everyone. I'm not the IT guy in the room.

[09:03:11] System audio (Cody Tarrant External unfamiliar): I'm a partner in the assurance and advisory practice here at KRP.

[09:03:14] System audio (Cody Tarrant External unfamiliar): And I've been working really closely with Eric over the last year or so just with our innovation committee and just changing how we're doing things. So I'm here more from an operational perspective.

[09:03:24] System audio (Cody Tarrant External unfamiliar): And how we're going to use technology to make my job easier. So look forward to hearing what you have to say today.

[09:03:30] System audio (Cody Tarrant External unfamiliar): So

[09:03:31] System audio (Eric Frey External unfamiliar): Mike Cody is is, I would say, one of the partners

[09:03:34] System audio (Eric Frey External unfamiliar): really driving technology at at Carope. He's my co lead on the innovation committee. And, yeah, a really good perspective to have at the table.

[09:03:42] System audio (Eric Frey External unfamiliar): Maybe I'll let you guys do some quick introductions, and then we can

[09:03:44] Microphone: Sure. Ivan, go for it.

[09:03:46] System audio (Eric Frey External unfamiliar): dive in.

[09:03:50] System audio (Ivan Filippov): Sure.

[09:03:52] System audio (Ivan Filippov): I'm Ivan. I work with Mike on a whole bunch of various different projects A lot of them technology related, some not.

[09:04:03] System audio (Ivan Filippov): And, yeah, my background is in enterprise IT.

[09:04:08] System audio (Ivan Filippov): I did that for fifteen years and wanted something different.

[09:04:14] System audio (Ivan Filippov): So I left enterprise IT and started doing consulting.

[09:04:20] System audio (Ivan Filippov): Where I help companies do more with the technology that they usually already have.

[09:04:30] System audio (Ivan Filippov): Either by building tools around it, utilizing it better, or getting new tools.

[09:04:39] System audio (Eric Frey External unfamiliar): So

[09:04:38] Microphone: Awesome.

[09:04:39] Microphone: Hi. My name is Mike. I like long walks in the forest.

[09:04:43] Microphone: I am a... I I come from the MS world, the outsourced IT world.

[09:04:49] Microphone: Where I met Eric.

[09:04:52] Microphone: What I do right now is generally considered consulting or or fractional CTO support where I I help businesses use technology better. My job is sometimes to just say yes or to say yes, but.

[09:05:07] Microphone: And then Ivan will ring me in in the background and say, this is actually what we can and can't do, or this is what we should do.

[09:05:15] Microphone: And I can generally understand you guys ever watch Office Space? Office Space, the guy who takes the stuff from the customers and gives it to the engineers? That's what I've been I've been generally labeled as. So that's my, my role.

[09:05:32] System audio (Eric Frey External unfamiliar): don't know if

[09:05:33] System audio (Eric Frey External unfamiliar): that's the most flattering comparison I would make for you, but

[09:05:34] Microphone: What? I think it I think it works. I think it works.

[09:05:36] System audio (Eric Frey External unfamiliar): fair enough.

[09:05:42] System audio (Eric Frey External unfamiliar): Okay. And I I figured out what's going on with my technology, my team's fired on my local machine, so that's what... That's why I jumped But I think the next thing you had, Mike, is just to kinda cover or, I guess, did did you wanna

[09:05:55] Microphone: Mhmm.

[09:05:55] System audio (Eric Frey External unfamiliar): know, what we want out of the engagement? At a high level, what I would say is there's two aspects to this. One is how do we keep driving innovation forward at at KRP It was an ask from the innovation committee, how do we safely enable co work? And the other word I would highlight there is the safely part of it.

[09:06:17] System audio (Eric Frey External unfamiliar): The agentic side of CoPilot is a little scary from the standpoint of if we don't have the right governance either security or cost could blow up on us in a big way.

[09:06:29] System audio (Eric Frey External unfamiliar): So largely that's that's what we're here to do. From there I see it as more opening a door which kind of leads us to the next level of capabilities. But it starts with how do we how do we extend these tools to the user base in in a safe way.

[09:06:47] Microphone: Okay.

[09:06:50] System audio (Eric Frey External unfamiliar): Anybody else have any other thoughts there?

[09:06:50] Microphone: Okay.

[09:06:56] System audio (Eric Frey External unfamiliar): Okay.

[09:06:58] System audio (Eric Frey External unfamiliar): Sounds like we're all aligned.

[09:07:02] Microphone: How how was how was how was Copilot? So I I think... I believe you... Last time we chatted, you were adding some Copilot licensing

[09:07:03] System audio (Eric Frey External unfamiliar): Questions?

[09:07:10] Microphone: Justin, it's just limited to chat.

[09:07:14] Microphone: How are you guys liking it?

[09:07:16] System audio (Eric Frey External unfamiliar): Well, that was that was potentially a year ago. So I can tell you about

[09:07:17] Microphone: Yeah.

[09:07:21] System audio (Eric Frey External unfamiliar): the kind of state of Copilot in the organization, and then I'll actually... If okay with it, Cody, turn things over to you just to kind of talk about how you see people using it in the organization. So let's say this time last year, Landon and myself, Landon's our CEO, were we're two people testing it. We wanted... I wanted to get his perspective on how how people were using it at KRP. I think Cody jumped on shortly thereafter.

[09:07:46] System audio (Eric Frey External unfamiliar): But in early twenty twenty six, we extended a pilot out to don't remember who the original group was, but let's say that it it got extended out to, managers and ops. So managers, directors, principals, partners, and that group had it through tax season.

[09:08:07] System audio (Eric Frey External unfamiliar): By and large went well, but it was just from a change management and a launch perspective, it's not the way I would plan to do it. It was basically, here's the tool.

[09:08:16] System audio (Eric Frey External unfamiliar): Have fun, figure it out, You know, some of that was already had some personal tools in use, so it was kind of more steering people towards here's our approved tool. You know, this keeps your your data within the tenant.

[09:08:31] System audio (Eric Frey External unfamiliar): And then there was sort of self guided learning, with with some assistance.

[09:08:37] System audio (Eric Frey External unfamiliar): But as as we came out of tax season, and and and the team got a little bit of bandwidth back which I mean the larger KRP team.

[09:08:46] System audio (Eric Frey External unfamiliar): We focused a little bit more on training. We rolled the tools out to the rest of the organization. So now all full time staff at KRP have have copilot. So about just over 200 people By and large, I would say it's been successful at what we wanted as far as extending out tools to the the team that allow them to find some efficiencies in their day and, again, coming back to the safe aspect of it.

[09:09:13] System audio (Eric Frey External unfamiliar): You know, steers them into the Microsoft ecosystem where the rest of our data already is, keeps everything within kind of those four walls because obviously for an accounting firm, we have access to a lot of PII and that's critical to everything we do, keeping that safe.

[09:09:30] System audio (Eric Frey External unfamiliar): But yeah, I guess Cody, maybe you can kinda take things from there as far as what you see as as far as your colleagues kind of working with the tool.

[09:09:40] System audio (Cody Tarrant External unfamiliar): Yeah. So, I mean, after the rollout, moved out to our... All of our staff, a low manager, we started to see a little bit more traction with people because they're using the approved tool, not necessarily trying for lack of a better term hide what they're doing.

[09:09:58] System audio (Cody Tarrant External unfamiliar): And we started to see that that kind of ripple effect into our file work, which was really positive.

[09:10:05] System audio (Cody Tarrant External unfamiliar): Staff are challenging a lot more around how we're doing the work. We've used standard templates and and documents in our case where engagement files for many, many years.

[09:10:14] System audio (Cody Tarrant External unfamiliar): But staff are finding ways to do it a lot more efficiently and take a lot of that manual process out, which has been really, really positive.

[09:10:21] System audio (Cody Tarrant External unfamiliar): We've kinda starting to take it another step of of actually kind of reevaluating those templates and processes that we previously had.

[09:10:29] System audio (Cody Tarrant External unfamiliar): Almost feels like we're going backwards. So all those things started with Excel.

[09:10:32] System audio (Cody Tarrant External unfamiliar): And then we kinda built really restrictive items that could be edited in case wherein in case view. And now we're looking at those going, well, this is this is no good. Let's throw this away and use Excel again.

[09:10:44] System audio (Cody Tarrant External unfamiliar): Because now we can leverage the power of Copilot and specific... Specifically, OPUS 5.5, the integration in there has just been exceptional for being able to process transactions and aggregate data.

[09:10:57] System audio (Cody Tarrant External unfamiliar): And do a lot of things with it. So we're starting to see more and more, and we're trying to be more intentional in how we're using it in our practice. And I think that's really just kinda where we're going with this call and and our future planning is where can we there's still certain things that we need to make sure has lot of consistency in the office. That's the that's the challenge we're finding with it right now is great.

[09:11:17] System audio (Cody Tarrant External unfamiliar): 10 staff are doing something, and they're they're getting to the same general result, but everything looks different. So it'd be nice able to kinda standardize some of that either with coworker or with building agents, running scripts.

[09:11:30] System audio (Cody Tarrant External unfamiliar): In that nature just to get a lot more consistency in the outputs in the office.

[09:11:36] System audio (Cody Tarrant External unfamiliar): Thanks,

[09:11:37] System audio (Eric Frey External unfamiliar): Cody. Brecon, anything you would wanna add? You had done some

[09:11:40] System audio (Eric Frey External unfamiliar): stakeholder interviews this fall, and I know you were kinda chatting with people about various tool sets at KRP. Anything you'd want to add that that hasn't been said so far?

[09:11:55] System audio (Brechin Piper External unfamiliar): I think I can I can probably add some numbers to, like, some different what I'd say is very manual heavy task? Where I think either RPA or AI or or something can change.

[09:12:08] System audio (Brechin Piper External unfamiliar): So favorite example, if you're, an executive assistant at KRP and your partner lands a new client, let's say it's a husband and wife, they've got four small businesses and one holding company.

[09:12:19] System audio (Brechin Piper External unfamiliar): That's eight things to enter in the computer system.

[09:12:22] System audio (Brechin Piper External unfamiliar): And there's nine computer systems that they have to get entered in.

[09:12:25] System audio (Brechin Piper External unfamiliar): So that takes an EA about eight hours to enter that new client into all the systems before anyone can do work on it.

[09:12:32] System audio (Brechin Piper External unfamiliar): Should it take eight hours? Probably not.

[09:12:35] System audio (Brechin Piper External unfamiliar): Should it be nine different systems they need to get entered in? Yeah. Ideally not.

[09:12:38] System audio (Brechin Piper External unfamiliar): But that's that's where it's at now.

[09:12:41] System audio (Brechin Piper External unfamiliar): So there's lots of things like that where it's just know, older software or stable or best of breed software.

[09:12:49] System audio (Brechin Piper External unfamiliar): That can be time intensive. So same thing once you're done a case where engagement, I guess, printing the working files and working paper is something that needs to be done.

[09:13:00] System audio (Brechin Piper External unfamiliar): It sounds like it's the same buttons every time, maybe.

[09:13:03] System audio (Brechin Piper External unfamiliar): But it takes ten or fifteen minutes of, you know, precious accounting time that could be getting billed elsewhere. So there's lots of little little spots like that where could get accelerated.

[09:13:15] System audio (Brechin Piper External unfamiliar): And, occasionally, people are trying them on their own.

[09:13:18] System audio (Brechin Piper External unfamiliar): Not always with the best results. I know, one of the other managers was asking Copilot to sign in engagements in a custom SharePoint tracker they use, and the Power Automate flows did not like that. They liked things going slow, and they didn't like it going fast. So now his engagements are all mildly cursed, I guess.

[09:13:40] System audio (Eric Frey External unfamiliar): So I think that's that's sorry.

[09:13:43] System audio (Eric Frey External unfamiliar): Yeah. Go ahead.

[09:13:44] System audio (Brechin Piper External unfamiliar): I

[09:13:44] System audio (Eric Frey External unfamiliar): I was gonna say, think that's a good kind of transition point to, like, I would say is for most of the year... Like, it's been successful at finding billable resources fifteen minutes a day back in their tasks in different places, you stack enough of those small wins, and that's a good thing for KRP. But I would say we are now looking to take the next steps, and we're looking to borrow from something that Cody said.

[09:14:14] System audio (Eric Frey External unfamiliar): To to make things a little bit more repeatable.

[09:14:17] System audio (Eric Frey External unfamiliar): To have the outcomes a little bit more reliable be one way of saying it, but, like, more predictable because to Cody's comment, what what happens today is everybody has their own way of doing things and they may all be aiming for the same thing, but if I word my prompt slightly different than Cody does, we could get two different outcomes. And so we're seeing some inconsistencies there. And I think that was probably some of what Cody was referencing around just things look a little different. The other thing that we are seeing that Brecken kind of referenced is there are some power users now who have had access the tool, but they're also, obviously, really still... Or everybody's using AI in their personal lives.

[09:15:02] System audio (Eric Frey External unfamiliar): Too. They're pushing the envelope a little bit in terms of you know, what does Copilot do well or not so well compared to other tools like Claude and things like that.

[09:15:16] System audio (Eric Frey External unfamiliar): So I'd gotten a little bit of perspective from from you, Mike, and and done some analysis internally. We're gonna stay with with Copilot for the next year at least. But I do think we need to enable some tools like co work for for a couple reasons. Number one, it allows us to extend those tools out to our power users and and give them another level of functionality that they feel is not as far along as it could be.

[09:15:45] System audio (Eric Frey External unfamiliar): Number two, to the comments of both Brecken and Cody, it allows us to potentially, as we start moving towards AI agents, and and we've been gathering use cases across the organization, to try to come up with a little bit more standardized way of serving those requests that I'll say the end user doesn't have to invent themselves every time as far as how I interact with with an LLM.

[09:16:15] System audio (Eric Frey External unfamiliar): Does that give you a decent picture questions about anything that was said anywhere.

[09:16:23] System audio (Eric Frey External unfamiliar): Connor, anything you'd wanna add?

[09:16:26] System audio (Connor Boucher External unfamiliar): Nothing jumps up.

[09:16:27] System audio (Connor Boucher External unfamiliar): For me. That all lines lines up with my understanding of how being used right now and what the what the goals are.

[09:16:34] Microphone: Okay. Yeah. I'm just... I I I know, Eric, when we chatted, I'm I'm still struggling to see Maybe maybe Cody can help answer this.

[09:16:46] Microphone: In in the the use cases that you guys are have looked at so far and have have built What creativity is needed? Like like like, what what

[09:16:59] System audio (Eric Frey External unfamiliar): Would it would it be helpful to have an example of of some of the use cases that we're currently looking at? And I I don't think we've necessarily solved them yet.

[09:17:06] Microphone: Sure. Yeah. I'm just... Like, you guys have gone through and and and looked at the use case, and you understand the process.

[09:17:13] Microphone: What... Where where is why why co work? As a solution versus an RPA, like a robotic process automation?

[09:17:23] System audio (Eric Frey External unfamiliar): I think that's our I think that's our excellent, excellent, excellent question. I... The... I'll give you the easy answer and then I'll tell you why I don't think it's the right answer.

[09:17:30] Microphone: Okay.

[09:17:32] System audio (Eric Frey External unfamiliar): The easy answer is because with the possible exception of one or two people at KRP, we are not coders.

[09:17:43] System audio (Eric Frey External unfamiliar): The solution then has been, let's give this tool to an AI agent and allow it to formulate

[09:17:50] Microphone: Mhmm.

[09:17:51] System audio (Eric Frey External unfamiliar): an outcome.

[09:17:52] System audio (Eric Frey External unfamiliar): So because we can't kind of, we can identify this is the need we have to solve, Using AI, we can kinda get to an outcome whether it's the right one all the time let's set aside for the moment, but it's the gap in between.

[09:18:06] System audio (Eric Frey External unfamiliar): With the skill sets. So really plainly, and Brecken kind of alluded to this when he was talking about onboarding new clients. I think two of the use cases that we have, and I would say the use case that Brecken identified is impactful as far as the amount of time that it would save for our admin staff. Probably the biggest opportunity we have out in front of us is actually a process where we print our final packages.

[09:18:36] System audio (Eric Frey External unfamiliar): Cody could probably explain this more

[09:18:37] System audio (Cody Tarrant External unfamiliar): elegantly, but at the end of

[09:18:40] System audio (Eric Frey External unfamiliar): an engagement, there's a process, and we have let's say, 3,000 engagements over the course of a year, There's a process where we print a final print package that takes approximately forty five minutes and it's it's like I print this and I have to watch it.

[09:18:56] System audio (Eric Frey External unfamiliar): And then I print this and I have to watch it and it from what it's been explained to me, it is time that somebody sits in front of the screen for forty five minutes.

[09:19:08] System audio (Eric Frey External unfamiliar): Times 3,000 by 45 by you know, however many accountants.

[09:19:16] System audio (Eric Frey External unfamiliar): I guess the 3,000 is gonna be divided by the accountants, we can just use that number. But that's a measurable ROI

[09:19:22] System audio (Cody Tarrant External unfamiliar): in front of us right now. That's also a pain

[09:19:24] System audio (Eric Frey External unfamiliar): point as far as

[09:19:26] System audio (Eric Frey External unfamiliar): forty five minutes that that accountant isn't able to use their professional skills, they're not adding value They're just sitting and watching something print and then combining them.

[09:19:39] System audio (Eric Frey External unfamiliar): Is that anything else to add there, Cody?

[09:19:42] System audio (Cody Tarrant External unfamiliar): No. That that is really the process. I mean, when there's one offs and you have one to do, it's not such a big deal, but there can be days where I'm finalizing a group of of eight or nine different engagements. And for me to go through the process, it... It's... It is quite time consuming. And then you know, in the confidentiality of this call, Very frustrating when you open one of the documents and you find that there's an error.

[09:20:06] System audio (Cody Tarrant External unfamiliar): And then you need to redo it and then reprint it. So it's not always just the first instance when you go through. That's great.

[09:20:12] System audio (Cody Tarrant External unfamiliar): On the assumption that everything that I then look at when it's been prepared for me is correct.

[09:20:17] System audio (Cody Tarrant External unfamiliar): Sometimes things get missed. We're all humans. We make mistakes.

[09:20:21] System audio (Cody Tarrant External unfamiliar): And then we have to go through edit change and then reprint those particular documents.

[09:20:26] System audio (Cody Tarrant External unfamiliar): This this is the one that I brought to Eric as an early example.

[09:20:30] System audio (Cody Tarrant External unfamiliar): A little bit selfishly also because it's... It it would just be one of those things that from a firm perspective, when we talk about AI and innovation and and something that's impactful, people would view this as being a game It's not necessarily a complex process to your question, Mike. It's very repeatable.

[09:20:46] Microphone: Yeah.

[09:20:48] System audio (Cody Tarrant External unfamiliar): Does it require a lot of creativity? No. I know what I want the end objective to be. I know what we're doing now. I have no idea about the part middle. That's where we need that help from a firm perspective.

[09:20:57] Microphone: Yep.

[09:20:59] System audio (Cody Tarrant External unfamiliar): To say, how do we put that RPA in place? Is the RPA the way you're go? Is co work the way to go? I have no idea. That's what I need you to tell me, Mike. And if

[09:21:07] Microphone: Yep.

[09:21:09] System audio (Cody Tarrant External unfamiliar): we can figure out how to get from a to b, I'm gonna have people like, just celebrating that they never have to... It's called printing finals ever again.

[09:21:17] Microphone: Interesting.

[09:21:18] System audio (Eric Frey External unfamiliar): So I think we... I I think there's there's kind of my job and what I looked at for most of this year is the the goal was get enough ideas in the pipeline where we created a problem that now we have an execution issue. And we need some help from people like yourselves and Ivan.

[09:21:37] System audio (Eric Frey External unfamiliar): We're there where we at least have enough ideas in the pipeline that there's few things out in front of us that we can start tackling.

[09:21:43] System audio (Eric Frey External unfamiliar): What I'd... My real answer to your question is it's not a case of RPA or

[09:21:49] Microphone: Mhmm.

[09:21:49] System audio (Eric Frey External unfamiliar): AI.

[09:21:50] System audio (Eric Frey External unfamiliar): It's a case of and both. And and know, taking those ideas and then overlaying what is the best tool to solve the problem

[09:21:51] Microphone: Yep.

[09:21:58] System audio (Eric Frey External unfamiliar): But what I'm looking for is challenges for the KRP team as well as outcomes wanna influence. And then we'll we'll find the smart people to help us bridge that build that bridge.

[09:22:10] Microphone: Awesome.

[09:22:11] System audio (Eric Frey External unfamiliar): So coming back to to the copilot p... Or the co work piece, and then I'll leave it there.

[09:22:16] System audio (Eric Frey External unfamiliar): I think it really is about two things, is one is a little bit of a if I can enable co work and give it to a few people on the team, I believe that that furthers my goals as far as having them continue to work in the k... Within the KRP infrastructure.

[09:22:37] System audio (Eric Frey External unfamiliar): I think if I don't give them a tool like co work, and everybody here has worked with with co pilot, Copilot's come a long way, but there's just certain things where it's seen today as a little bit behind. CoWork is a tool I can give them that will keep them away from some of their personal tools and and the temptation to kinda take it outside of the care p ecosystem, which is just dangerous for our data, right?

[09:23:01] Microphone: Mhmm.

[09:23:05] System audio (Eric Frey External unfamiliar): The the last

[09:23:05] System audio (Eric Frey External unfamiliar): the

[09:23:03] Microphone: Sounds good?

[09:23:05] System audio (Eric Frey External unfamiliar): The

[09:23:05] System audio (Eric Frey External unfamiliar): last one I'll give you for my use case, and this is a little loftier, But this would be squarely in CoWorks.

[09:23:14] System audio (Eric Frey External unfamiliar): Wheelhouse, is when Brecken went out and was chatting with a number of both partners and managers at KRP, you'd be shocked that nobody has a surplus of time in their day. Everybody has a lot of balls to keep up in the air, And like all of us, like, at this stage of your career, you've probably gotten decent at triaging your workflow and things like that. It doesn't mean that it's always the funnest having five balls in the back of your head that I don't remember that one, it could drop.

[09:23:46] System audio (Eric Frey External unfamiliar): Trying to systemize that a little bit more and help people triage their, you know, to do list is something that's not exclusively a co work task, but I do think there's the opportunity to build, like, some personal assistance or something like that. That extends out beyond just I'm I'm borrowing a little bit from a meeting I had with CDW earlier this year as well as with another company recently, and they were telling me about some of the ways that they're using Cowork.

[09:24:17] System audio (Eric Frey External unfamiliar): At CDW, they use it to extend out, I know it's a challenge at KRP too, here is our catalog of services that we offer.

[09:24:26] System audio (Eric Frey External unfamiliar): You know, if Cody doesn't just know that somebody in another area of the practice has an offering, I'll just use an example of something that I emailed you about yesterday, where where potentially they're gonna be able to do a SOC two audit for a client.

[09:24:42] System audio (Eric Frey External unfamiliar): When he's talking to his client, you know, how can he have some access to that information? So the the catalog just kind of standardizing access to some of those KRP resources, I think there's some opportunity there with sort of that digital assistant scenario as well as frankly prospecting.

[09:25:03] System audio (Eric Frey External unfamiliar): You know, if if you're working and you're trying to figure out how you're connected to somebody on LinkedIn, you can go and spend three hours crawling through it and trying to figure out all the the points and, you know, what's important to them. That was another example that somebody brought back of how they're using co work to kind of automate some things for them. It's not that it's going to replace what we do, but if it can do some of the the busy work.

[09:25:31] System audio (Eric Frey External unfamiliar): That's what I think co work can help us with.

[09:25:34] System audio (Cody Tarrant External unfamiliar): Eric, I'd love to add to that.

[09:25:36] System audio (Cody Tarrant External unfamiliar): Just also from just an operational perspective, especially for our managers.

[09:25:41] System audio (Cody Tarrant External unfamiliar): Specifically, like, new managers that are still kind of finding their way and trying to determine how to go from being a a staff member that's booked on an engagement they work on, you know, two, maybe three things at a time. Then they move into a manager chair, and suddenly they have 30 files.

[09:25:56] System audio (Cody Tarrant External unfamiliar): That they're kind of overseeing at at one time. And what we really see and and people struggle with how to manage and kinda have that dashboard, that visual of k, what do I have on the goal? What's coming next? When's that gonna be on my desk? How long is it gonna take? You know, all of that's... And and that continues directly even in my role. I have a I have a printout on my desk every Monday morning from my executive assistant.

[09:26:22] System audio (Cody Tarrant External unfamiliar): That says, here's all the jobs that are in the office. This is how long they've been there. Here's what the time and the whip looks like in those engagements. So I think there's more opportunity with co work to kinda streamline those processes of just managing workflows and keeping on top of things at various levels of the firm.

[09:26:41] System audio (Cody Tarrant External unfamiliar): Now I

[09:26:41] System audio (Cody Tarrant External unfamiliar): think that one's a

[09:26:42] System audio (Eric Frey External unfamiliar): little further out.

[09:26:43] System audio (Eric Frey External unfamiliar): If you need a more... I'm shoot... I'm

[09:26:45] System audio (Cody Tarrant External unfamiliar): shooting out here, guys.

[09:26:46] System audio (Eric Frey External unfamiliar): Like, let's

[09:26:45] Microphone: Yeah. Yeah. I I love it.

[09:26:46] System audio (Eric Frey External unfamiliar): If if you need a more granular answer finals? I wanna make PDFs.

[09:26:50] System audio (Cody Tarrant External unfamiliar): Sure. That's important. That's down here.

[09:26:52] System audio (Cody Tarrant External unfamiliar): I want you to run my practice.

[09:26:54] System audio (Cody Tarrant External unfamiliar): Up here.

[09:26:55] System audio (Cody Tarrant External unfamiliar): Let's see if we can fall in the middle. And and

[09:26:58] System audio (Eric Frey External unfamiliar): the the more granular immediate practice

[09:27:00] System audio (Eric Frey External unfamiliar): answer is, I want co work so that I can tell Warren I'm... No, I'm not gonna acquire SaneBox for you and install another piece of software on my Citrix VDI and and and and. So pick your goal within those, and and we're good.

[09:27:13] Microphone: Sounds good.

[09:27:17] Microphone: That... That's wonderful. Thank you, guys. I appreciate that. Ivan, do you have any questions before I get into the PowerPoint portion of, this meeting?

[09:27:26] System audio (Ivan Filippov): I do.

[09:27:26] System audio (Ivan Filippov): I do. I do.

[09:27:29] System audio (Ivan Filippov): Everybody hear me okay? Yep.

[09:27:31] System audio (Ivan Filippov): Excellent. Just a clarification for me.

[09:27:34] System audio (Ivan Filippov): Because I haven't had an introduction to your organization before. When you are talking about co work, you're talking about copilot co work or Claude? Co worker? Copilot

[09:27:44] System audio (Eric Frey External unfamiliar): co work.

[09:27:45] System audio (Ivan Filippov): So, yeah, we've we've got the license

[09:27:46] System audio (Ivan Filippov): licensing.

[09:27:47] System audio (Eric Frey External unfamiliar): All of our users are licensed with Copilot... Sorry, the m three sixty five business premium plus Copilot bundle. Mhmm. Today, we have Copilot completely turned off. Sorry. We have co work completely turned off.

[09:28:03] System audio (Eric Frey External unfamiliar): And that's what we're talking about, looking to enable safely.

[09:28:07] System audio (Eric Frey External unfamiliar): Gotcha. Yeah. The... The goal would kinda be to do a pilot with with a small group of users.

[09:28:12] System audio (Eric Frey External unfamiliar): But know, obviously starts with can we do it.

[09:28:16] System audio (Ivan Filippov): Absolutely. Yeah. The the copilot co work is built in collaboration with Claude like, with Anthropic, the company behind Claude. So it works really well, but it is fairly limited.

[09:28:31] System audio (Ivan Filippov): The big advantage to it, especially for an organization like yours, is that it automatically goes through all of your data protection policies that you already have set up in your Microsoft three six five tenant.

[09:28:44] System audio (Ivan Filippov): So your concerns around you know, PII and confidentiality and things like that, are already handled.

[09:28:53] System audio (Ivan Filippov): If you're already comfortable with your Microsoft three six five policies and you know, in SharePoint and Teams and Outlook and that So that's a fantastic choice.

[09:29:02] System audio (Ivan Filippov): The I just wanted to make a comment about making everything consistent.

[09:29:11] System audio (Ivan Filippov): That's fairly easy to do.

[09:29:12] System audio (Ivan Filippov): With with Copilot and co work.

[09:29:15] System audio (Ivan Filippov): We can talk about that. It's more of a technical discussion, but there are definitely easy ways to do that.

[09:29:24] System audio (Ivan Filippov): One of the things that you you mentioned was making things predictable and repeatable.

[09:29:31] System audio (Ivan Filippov): The problem with AI is that it will be repeatable and predictable.

[09:29:36] System audio (Ivan Filippov): 99 times out of a 100.

[09:29:38] System audio (Ivan Filippov): And then that one time it won't be.

[09:29:40] System audio (Ivan Filippov): And a lot of the use cases that you guys are talking about do sound like they're be better served by RPA.

[09:29:48] System audio (Ivan Filippov): And other automations.

[09:29:50] System audio (Ivan Filippov): And I know that the things you said is, you know, you don't have the the skill set internally in a necessarily to develop that. But I think that's where that's where Claude comes in anyway.

[09:30:02] System audio (Ivan Filippov): You know, you don't have to say, cloud, we don't know how to do this process, do it for us. You can say, Cloud, we need a tool to do this process, build us a tool.

[09:30:09] System audio (Ivan Filippov): And that tool could be Microsoft Flow or or Power Automate or whatever it is. It can build those workflows for you.

[09:30:22] System audio (Ivan Filippov): It'll give you that artifact, that workflow that you look at and and do those automations.

[09:30:29] System audio (Ivan Filippov): I think in the in the end run, it will be a lot more reliable for you.

[09:30:35] System audio (Ivan Filippov): Using Cloud to build tools.

[09:30:37] System audio (Ivan Filippov): Rather than using Claude to run your processes.

[09:30:41] System audio (Ivan Filippov): Because I don't know of any company out there right now that's just blindly taking what cloud outputs and shipping it to customers. That would be a little scary in my mind.

[09:30:51] System audio (Eric Frey External unfamiliar): And and that's one of our guiding principles with AI, is that at the end of the day, like, not the least of which is because people like Cody have have liability tied to signing off on everything that comes across their desk.

[09:31:02] System audio (Eric Frey External unfamiliar): Is every output has to be reviewed by a human before it before it exits the door. Right? Like, we've all seen the horror stories and if companies like the big four accounting firms can ship, you know, reports based on hallucinations. I assure you, it can happen at KRP too. So... Yeah.

[09:31:23] System audio (Ivan Filippov): Yeah. Well, the the big four are way more likely to ship hallucinated hallucinated reports than anybody else having had worked with them fairly closely on annual audits. I I know that even before AI, got reports of hallucinations in them.

[09:31:42] System audio (Ivan Filippov): As well. I had a quick question about that process you were talking about the the the print print season.

[09:31:48] System audio (Ivan Filippov): Or print for, like, the the 3,000 processes. Why why does somebody watch it? Like, why can't they just hit print and and go away until it's done and do work on something else? I'm gonna let you explain that

[09:32:00] System audio (Eric Frey External unfamiliar): one, Cody. My understanding is not just one time. Right?

[09:32:03] System audio (Eric Frey External unfamiliar): Yeah. So what happens

[09:32:04] System audio (Cody Tarrant External unfamiliar): is it's it's really just the final deliverable package to give you just that that visual idea. It's financial statements tax return. We have a correspondence letter.

[09:32:11] System audio (Cody Tarrant External unfamiliar): Trial balance adjusting entries. So most of that most of it I'd say $50.50. Half of it comes from our casework file.

[09:32:18] System audio (Cody Tarrant External unfamiliar): Of it comes from our tax prep prep program.

[09:32:21] System audio (Cody Tarrant External unfamiliar): Tax prep has to print it through our virtual printer, which is docket.

[09:32:25] System audio (Cody Tarrant External unfamiliar): So we'll go into our tax prep print the tax return, print t one eighty threes, feeds it into docket, We have to rename the documents, then put them into the case where file.

[09:32:35] System audio (Cody Tarrant External unfamiliar): Then make sure that the naming conventions, everything is still correct.

[09:32:39] System audio (Cody Tarrant External unfamiliar): Because ultimately, that's what the client's gonna see. We don't want it to say, you know, attachment one two three dot pdf, and client opens it up and, like, what is this thing? So there's more standardization of the process. We can print it in case where... And it'll convert the document directly into a PDF in the program.

[09:32:54] System audio (Cody Tarrant External unfamiliar): It just takes time of, k. We gotta print one, and then it's gotta run through docket.

[09:32:58] System audio (Cody Tarrant External unfamiliar): And then, okay, then we'll print the next one, and then, okay, that finally comes and shows up through Docket, and then we gotta move it over here. So it's just the... There's typically, I'd say, average, seven documents to 12 documents per engagement file that would need to kinda go through that process. So

[09:33:18] System audio (Cody Tarrant External unfamiliar): you're

[09:33:18] System audio (Eric Frey External unfamiliar): really, really good at them.

[09:33:20] System audio (Eric Frey External unfamiliar): We individually

[09:33:22] System audio (Cody Tarrant External unfamiliar): name them financial statements, here's tax

[09:33:24] System audio (Cody Tarrant External unfamiliar): return. Here's correspondence. And we have to get everything ready for assembly team, which then sent to the client for signatures on documents that that are needed. So it just takes a little while for each step. Now somebody just does one and then they change the name and they move it and then they go to the next one and change the name and move it over, that's the fifteen minutes.

[09:33:44] System audio (Cody Tarrant External unfamiliar): I can do it in five. Because I know... Okay. I know the lag on docket.

[09:33:49] System audio (Cody Tarrant External unfamiliar): So then while I print one and I'm waiting for docket to catch up, I flip over CaseWare, and then I can print another one. By the time I'm done, that one docket's done. I could do the next one, so I can be quicker. But the reality is lots of people probably just sitting there going, print.

[09:34:03] System audio (Cody Tarrant External unfamiliar): Wait.

[09:34:04] System audio (Cody Tarrant External unfamiliar): Print, wait. So it's it's not a complex process.

[09:34:12] System audio (Cody Tarrant External unfamiliar): It's just takes time times 3,000.

[09:34:16] System audio (Cody Tarrant External unfamiliar): Gotcha.

[09:34:17] System audio (Ivan Filippov): Gotcha. Gotcha.

[09:34:20] System audio (Ivan Filippov): Interesting. The... There there is some again, I I... I'm I'm in... A fan of of RPA and and things like that, but there are some advancements in computer use technology, both on the co work side for Claude and on the co work side for Copilot. Claude co work definitely does a better job, but you can you can tell it to click buttons on your screen for you.

[09:34:46] System audio (Ivan Filippov): You know, switch between docket and caseware, do all those prints, in a folder, then do an audit on the folder to to figure that out. Now that's better served by RPA, but to develop that process until you're comfortable with it, that's definitely a tool for... Copilot does that through CoWork Studio, I believe is what they're calling the application.

[09:35:10] System audio (Ivan Filippov): Claude just has their Claude cowork computer use feature to to do that same stuff for you. So you could use that as a stop gap until your RPAs are developed.

[09:35:24] System audio (Ivan Filippov): Or use that as the model for developing those RPAs that'll do that for you.

[09:35:31] System audio (Eric Frey External unfamiliar): And I think that's a good thought. Like, the nice thing about that process is it really doesn't change all that much.

[09:35:38] System audio (Eric Frey External unfamiliar): So I do think it's a good candidate for RPA.

[09:35:42] System audio (Eric Frey External unfamiliar): As is the one that Brecken mentioned about automating some of the new client onboarding but that's one that we'll have to dig into a little bit more just because it's it's crossing a lot more systems than this one's lower hanging fruit that probably isn't all that Well, gonna say it's not challenging to figure out. I'm sure there will be challenges, but we believe it can be done without too, too much trouble.

[09:36:08] Microphone: Awesome. Thanks, Ivan. I gotta

[09:36:10] System audio (Ivan Filippov): That's all I had, Mike.

[09:36:11] Microphone: Oh, thank you. Appreciate you.

[09:36:13] Microphone: I'm gonna some PowerPoint. It's my favorite part of a meeting is when Zoom brings up PowerPoint slides. So if anybody has any questions, let me know. It just kinda helps helps keep me aligned on, on the objectives we we set out here. So I'm gonna share my screen. I'm gonna ask the obligatory. Can everyone see my screen?

[09:36:34] System audio (Eric Frey External unfamiliar): We can see your screen.

[09:36:34] Microphone: Perfect. I love it. I'm a big fan of not doing the, the presentation mode just so can everyone can set the expectation.

[09:36:42] Microphone: This isn't 50 slides long.

[09:36:44] Microphone: And and you know kinda what you're getting into here.

[09:36:47] Microphone: Dira, I I, I took I got Claude, to make him a skill because I figured I'd be making a bunch of of documents for KRP, and I got it to help with some branding.

[09:37:00] Microphone: So this is, this was made with the KRP branding colors, in mind, and that kind of speaks to Cody's comment about consistent output, is the use of something like a skill to to make sure it it always looks the same standardized fonts. Again, I I I didn't spend a human... Huge amount of time on finding your exact font. But if you guys had a a style, a font, you want... Was wanna make sure your logo is shown a skill can do that.

[09:37:29] Microphone: Talking about what Copilot is and isn't.

[09:37:33] Microphone: This is straight from Microsoft. Chat gives answers. Copilot gets work done. Trademark.

[09:37:38] Microphone: This is this is exactly what it is, like Ivan said, built with Anthropic.

[09:37:43] Microphone: Inside your tenant and build by usage. So that's one thing I did wanna highlight.

[09:37:50] Microphone: It does, does need Copilot credits.

[09:37:55] Microphone: Awesome.

[09:37:56] Microphone: I I like this slide. I took it at PacSeat beyond last... Took this photo. Sorry. I didn't, didn't get Claude to remake this yet, but I did wanna highlight some of the the the output of the the gist of the slide. The same thing exists with with Claude from OpenAI.

[09:38:15] Microphone: That the the items you're working with within Copilot come from a large language model, And then they they get put through this hidden layer. I'll just kinda see if I can zoom in here.

[09:38:32] Microphone: Hidden layer and and a the idea there and the difference that a lot of people experience between Copilot and something like Claude or Chad GPT is CoPilot is designed be given to an organization and a thousand people ask at the same question, and like Ivan said, 99.9% of the time, it should give the same answer.

[09:38:58] Microphone: Chad GPT, Claude, Claude don't have this hidden layer. This hidden this hidden system prompt, this additional layer of restricting creativity.

[09:39:11] Microphone: Copilot does have its creativity restricted and managed so that everyone can get... You know, 99% of the time, you get the same output. So I just wanna highlight this. This is a a... An important difference when someone's comparing a personal plan from a copilot plan or from a Claude. Expecting the same output is is is gonna fail.

[09:39:37] Microphone: So when someone talks about this, I I bring this out.

[09:39:42] Microphone: It looks like nice little, nice little picture here.

[09:39:48] Microphone: We got the co work button.

[09:39:51] Microphone: Yeah. The daily briefing is wonderful.

[09:39:54] Microphone: Highly highly recommend that for everyone to go through and get that set up. That's phenomenal.

[09:39:59] Microphone: How it works, describe the problem, goes through and plans step by step and then asks questions.

[09:40:10] Microphone: So that's that's kind of a a part of it, a little bit different again from the chat world.

[09:40:15] Microphone: Ask a chat, it gives you an output.

[09:40:18] Microphone: Cowork and agents will ask for clarifications and then, again, have a little bit more free rein.

[09:40:26] Microphone: It can work across Outlook, Teams, SharePoint, OneDrive, I've actually got it working across, InDesign.

[09:40:35] Microphone: So InDesign, Adobe InDesign, has a a markup language for a file format.

[09:40:41] Microphone: Which is wonderful to kinda get creative of, bulk processing InDesign files that... So you have a a 100 resumes that just need data pulled in from an Excel file into a standardized template, in can do that that way.

[09:40:58] Microphone: Looking for approval. So it does look for approval before action.

[09:41:05] Microphone: By default.

[09:41:07] Microphone: And it'll deliver the documents.

[09:41:09] Microphone: So that is that. What it can reach everything in the Microsoft ecosystem.

[09:41:20] Microphone: And if IT allows it, it can use a browser.

[09:41:23] Microphone: Something you guys can decide.

[09:41:27] Microphone: If you want to do.

[09:41:31] Microphone: Right now, out of reach, as of today was laptop, desktop files, unless explicitly uploaded.

[09:41:39] Microphone: Encrypted files. I'm not sure if you have BitLocker, enabled across the

[09:41:46] System audio (Eric Frey External unfamiliar): We do on local workstations, but

[09:41:45] Microphone: Go ahead, Eric.

[09:41:48] System audio (Eric Frey External unfamiliar): for the purposes of this, it wouldn't be relevant because those wouldn't be accessible anyways.

[09:41:50] Microphone: Perfect.

[09:41:52] Microphone: And then just some of the I was researching how Cowork would handle personal information and and maybe some some sensitive information where it could be you know, there was some liability concerns from a from a Microsoft or or coworker perspective. So it is something we'll wanna push on is establishing a good system.

[09:42:17] Microphone: Prompt to say, hey. We... You are allowed to work inside this this financial data because when I was working on it, it was actually pushing back pretty hard to say it's, it's not allowed

[09:42:31] System audio (Eric Frey External unfamiliar): Okay.

[09:42:29] Microphone: To. So okay.

[09:42:33] Microphone: Some use cases.

[09:42:34] Microphone: You guys already provided some. I was kinda looking through some ideas as well.

[09:42:40] Microphone: I kinda fit it across four categories that I had.

[09:42:45] Microphone: But, Eric, you may say, hey. This is, I had an extra one. Some client facing ones, the engagement teams, partners and managers, and firm operations.

[09:42:59] System audio (Eric Frey External unfamiliar): Yeah. That that would Yeah. That that would be a good one. Brecken currently is working with the team.

[09:43:03] System audio (Eric Frey External unfamiliar): I can't remember if we showed you our SharePoint job tracking system. It's it's not really the the UI is in SharePoint, but then the Power Automate is actually kinda how things progress on the back end. He's adding a pre staging

[09:43:15] Microphone: Mhmm.

[09:43:18] System audio (Eric Frey External unfamiliar): point, which is one of the challenges for KRP which you probably heard Landon talk about is ensuring that everything is actually here ready when we have it in our schedule to start the job.

[09:43:30] System audio (Eric Frey External unfamiliar): So anything that we can do to automate that you know, if if we could kind of tie those processes together to some extent would be hugely impactful for our and partners just as far as not having to chase all those things themselves.

[09:43:47] Microphone: Yeah.

[09:43:48] System audio (Eric Frey External unfamiliar): So it's a good flag.

[09:43:49] Microphone: Yeah.

[09:43:51] Microphone: Yeah.

[09:43:53] Microphone: Where was that? There was the doc... Client document chasing.

[09:43:58] Microphone: So it could be, an interesting idea of of how to get that built.

[09:44:06] Microphone: So partner weekly briefing. Cody, your EA might might like that or not like that.

[09:44:13] Microphone: Depending on they're happy with that... Like that.

[09:44:18] Microphone: So that's that's kind of the use cases Any questions? I'm just gonna stop sharing.

[09:44:26] Microphone: Give someone... Everyone a break from PowerPoint.

[09:44:29] Microphone: No?

[09:44:30] System audio (Eric Frey External unfamiliar): Not so far. I mean, I think kind of where I had envisioned, but obviously we're looking from guidance from you guys, is know, if we can agree on what I'll say the box is that we put around co work as far as number one, controls, but number two, who do we extend it to, and and just do we have a repeatable process to do that? So for the most part, the rest of our access is all governed by user groups at KRP. It would be ideal to leverage a similar methodology here.

[09:45:03] System audio (Eric Frey External unfamiliar): Just so that we don't have to manage, you know, okay, I'm gonna add another individual user, individual user.

[09:45:10] System audio (Eric Frey External unfamiliar): At that point, then we would probably owe you

[09:45:13] Microphone: Mhmm.

[09:45:13] System audio (Eric Frey External unfamiliar): who we want to extend co work to.

[09:45:17] System audio (Eric Frey External unfamiliar): Which shouldn't take very long.

[09:45:20] System audio (Eric Frey External unfamiliar): So the... Yeah. The the initial part of it, I is what do we need to do around the governance? Extend that access out to a group of power users to let them

[09:45:30] System audio (Eric Frey External unfamiliar): I'll say, play safely because that's that's one piece of the goal.

[09:45:34] System audio (Eric Frey External unfamiliar): And then from there, which

[09:45:36] System audio (Eric Frey External unfamiliar): is probably not part of the initial engagement and if we can go further, that would be absolutely fantastic.

[09:45:41] Microphone: Yeah.

[09:45:44] System audio (Eric Frey External unfamiliar): Then we would wanna dive into some of those use cases, and and probably starting with the the print one because that's our our big one that if if we could solve sooner than later to Cody's comment, really get us some traction. The other piece that I mentioned to you, but in between those more than likely would just be at the point that we actually launch an extend co workout.

[09:46:09] System audio (Eric Frey External unfamiliar): It doesn't have to be much more than what you just shared there, but you know, with either the innovation committee or some of those power users, just one session of this is kinda co work. This is what it does and doesn't do.

[09:46:20] Microphone: Yep.

[09:46:20] System audio (Eric Frey External unfamiliar): And and potentially, we already have some people out in front of us there but just ensuring that we have some consistency.

[09:46:27] Microphone: Perfect.

[09:46:28] Microphone: Love it.

[09:46:30] Microphone: Okay. Yeah. How it gets...

[09:46:34] System audio (Connor Boucher External unfamiliar): Sorry. I I had a question just with... Listening

[09:46:32] Microphone: Go ahead, Eric.

[09:46:34] Microphone: Eric, Connor.

[09:46:36] System audio (Connor Boucher External unfamiliar): to you guys go back and forth for use cases and stuff like that. I'm imagining sort of or my question, I guess, is about when we're past our pilot phase and we're into actually, like, like, deploying some of this stuff out to the broader staff.

[09:46:52] System audio (Connor Boucher External unfamiliar): Can co work do some form of, like, somebody in the organization has built a process to do x. Let's say it's this printing example, and then we make that process available.

[09:47:04] System audio (Connor Boucher External unfamiliar): Just for everybody else to start using. So I'm imagining a world where somebody on our staff wants to use the automation for print issue we've been talking about as an example, But isn't really interested or doesn't feel comfortable interacting with co work directly.

[09:47:20] System audio (Connor Boucher External unfamiliar): Like, does this build out as packages that we can just hand to somebody to run? Or if... Is it set up in such a way that if somebody wants to interact with the end result, they have to do it through co work in some format.

[09:47:34] Microphone: They will have to interact with co work.

[09:47:37] Microphone: But we have skill files, a skill dot m d file. That allows coworker to interact and and work through those So effectively just a a text file giving a very very specific prompt on how, how a process will go and and what output to deliver it in. So...

[09:47:54] System audio (Connor Boucher External unfamiliar): Yep.

[09:48:00] System audio (Connor Boucher External unfamiliar): Yeah.

[09:48:01] System audio (Connor Boucher External unfamiliar): Because I'm thinking my... The source of this question is from the support perspective. We're six months into this We've got some skill files that work, and they they accomplish this printing goal or whatever it is.

[09:48:12] System audio (Connor Boucher External unfamiliar): And we get a ticket in saying, the co work printing doesn't work.

[09:48:16] System audio (Connor Boucher External unfamiliar): Now that's a problem we have to interact with helping somebody who doesn't really know or care about the co work part of it, but just knows that the automation for fixing their printing problem isn't working anymore. And so where... What is our role in in resolving that question? So as long as that's a thing that can answered and we've got some information about how that works, then that's fine on our side.

[09:48:37] System audio (Connor Boucher External unfamiliar): I can give a little bit more

[09:48:39] System audio (Ivan Filippov): detail on that.

[09:48:40] System audio (Ivan Filippov): The skills that Mike is talking about, once they're once they're developed, they can be packaged into a plug in which can be IT controlled.

[09:48:53] System audio (Ivan Filippov): And that plug in can be deployed to users through m three six five. Couple benefits to that. Obviously, if someone develops it, then it makes it really easy to roll out to multiple people. But it also keeps consistency.

[09:49:08] System audio (Ivan Filippov): Because if you... If you're just sharing skills across users, a user can modify their skill All of a sudden, you've got 10 users with 10 unique skills that have their own little fixes and their own little adjustments, the process breaks down.

[09:49:21] System audio (Ivan Filippov): But if you have a good skill that works that gives you the output that you want, you package it into a plug in and you roll it out centrally.

[09:49:29] System audio (Ivan Filippov): And then everybody is using the exact same version all the time.

[09:49:33] System audio (Ivan Filippov): And you do that fully within three sixty five's toolset, not something that you have to do, you know, outside of co work.

[09:49:41] System audio (Ivan Filippov): It's something that's inside of your three sixty five console.

[09:49:44] System audio (Ivan Filippov): So, yes, absolutely. Once someone develops something that works, for a majority of the organization, you package it up as a as a co work plugin, and then you can push it out to your user base.

[09:49:54] System audio (Connor Boucher External unfamiliar): That sounds awesome. The other piece, Conor, that I think we'll get into at

[09:49:58] System audio (Eric Frey External unfamiliar): some point, but it's it's almost like

[09:50:00] System audio (Eric Frey External unfamiliar): with all these things, there's so many possibilities that, like, we have to narrow it down to where do we wanna start.

[09:50:05] System audio (Eric Frey External unfamiliar): At some point, I think we'll wanna get into publishing agents, but I think that's a little further down the road. So, you know, on the support side of things, you and I have talked about how it's a little bit clunky.

[09:50:15] System audio (Eric Frey External unfamiliar): To have a staff member enter a support ticket.

[09:50:19] System audio (Eric Frey External unfamiliar): We could have an agent named... I'll borrow from a friend, Pacey, and, you know, you can ask Pacey, and Pacey will go and it'll have access to the knowledge base, and maybe it'll be able to respond some... To return some responses as far as self-service kind of stuff. But then if it doesn't resolve it, it can enter that ticket on your behalf. So, like, there's a few different ways that we can come at it, but this is kind of the door I I think I think this...

[09:50:46] System audio (Connor Boucher External unfamiliar): Like, Ivan, you

[09:50:47] System audio (Connor Boucher External unfamiliar): centralized exactly what my concern was is I I worry about supporting an environment where there are eight different agents all doing something that's kind of close to the same, but they're all a little bit different.

[09:50:58] System audio (Connor Boucher External unfamiliar): Or there is 12 different skills that are all pub...

[09:51:02] System audio (Connor Boucher External unfamiliar): Doing this print function, but they're all a little bit different in different ways. And now we have to worry fixing all of the different versions or whatever. Yeah. I like and publish out from 360 Then we can kinda iterate on that and making it better for everybody. Now whether we can

[09:51:14] System audio (Connor Boucher External unfamiliar): do that,

[09:51:15] System audio (Eric Frey External unfamiliar): because maybe Cody is gonna want something different from his digital assistant than Landon does or Rob Herron does. But, you know, hopefully, we can get it down to as consistent an experience as possible.

[09:51:26] System audio (Eric Frey External unfamiliar): As long as we have the ability to

[09:51:27] System audio (Connor Boucher External unfamiliar): at least try to control that stuff, then that's that's fine.

[09:51:31] System audio (Connor Boucher External unfamiliar): The the

[09:51:32] System audio (Ivan Filippov): the beauty of AI is that you can use AI to improve AI.

[09:51:37] System audio (Ivan Filippov): Right? So you build a skill

[09:51:40] System audio (Ivan Filippov): and everybody's mostly happy with it. Cody's really happy with it.

[09:51:44] System audio (Ivan Filippov): Then you have another partner for another vertical that says, I want my process to be slightly different.

[09:51:50] System audio (Ivan Filippov): 95% the same. Well, you tell AI what you wanted to change in the skill, you repackage it, and you and you publish it to a different team.

[09:51:59] System audio (Ivan Filippov): So you have, you know, Cody dash skills as the skill that does printing for Cody, and then you have Ivan dash skills for skills that Ivan uses to to to print. And they can be unique, they can be pushed to specific user bases, based on what team they're on.

[09:52:17] System audio (Ivan Filippov): Everybody can have everything, and they just know which skill to use as part of their process. The the big part is the decentralized control It's rolling out updates making sure things are consistent.

[09:52:30] System audio (Ivan Filippov): Just the standard IT management stuff. But in terms of, like, having unique processes per team or per person, absolutely doable.

[09:52:39] System audio (Ivan Filippov): While still maintaining that control that IT needs to to make it supportable too.

[09:52:45] System audio (Ivan Filippov): So at the end of the day, you don't wanna blow up your IT organization because you can't support this stuff because everybody has their own little process.

[09:52:53] System audio (Ivan Filippov): Reckon,

[09:52:54] System audio (Eric Frey External unfamiliar): I think I saw your hand at one point.

[09:52:58] System audio (Brechin Piper External unfamiliar): Yeah. One one loose thought rattling around after the, presentation and and listening to all this is how is Cowork at at managing all the random I'll say, one off applications for lack of a better term. So, like, when I initially sat down and was talking with Eric, I thought there'd be more information in Microsoft Enterprise like tools.

[09:53:25] System audio (Brechin Piper External unfamiliar): But most of the things that the accountants care about is in a case where a locked file shared with a tax prep and then fed through a docket, and none of them have friendly open APIs for some reason.

[09:53:38] System audio (Brechin Piper External unfamiliar): I know you could, like, you know, script an RPA and just push buttons on the screen, but I'm wondering, does CoWork help access or or bring things across or help sync across applications that that that test each other.

[09:53:53] Microphone: The answer I've seen is is no. It definitely does the clicky clicky.

[09:53:57] Microphone: On the screen. There have been a lot of reverse engineering.

[09:54:00] Microphone: Efforts going on to expose you know, what what goes into a case or file and how to actually access that programmatically.

[09:54:09] Microphone: In a in a repeatable way, but no, it's still very much clicking on a screen, take a screenshot, Click on the screen.

[09:54:18] Microphone: Iterate through the process.

[09:54:22] System audio (Brechin Piper External unfamiliar): And it... It's

[09:54:20] Microphone: As needed.

[09:54:22] System audio (Brechin Piper External unfamiliar): And it's it's not gonna

[09:54:24] System audio (Eric Frey External unfamiliar): change all the work that we have to do around like, data accessibility and and governance.

[09:54:31] System audio (Eric Frey External unfamiliar): I can't remember the last time we chatted at a deeper level, Brecken. You know about the case where cloud trial, but those are some of the things that Cody and I are kind of working on with the larger group of just you know, some of the data that's locked up in a silo today, how do we whether it's casework cloud or another tool, how do we make it a little bit more accessible? So using the example of CaseWare Cloud, at least then the data is API accessible. We're using another tool today for called Trillion for, some audit automation.

[09:55:02] System audio (Eric Frey External unfamiliar): That would then at least make the data accessible there.

[09:55:05] System audio (Eric Frey External unfamiliar): Start to connect those pieces together so that they're a little bit more accessible to AI and other things. But that's a long path.

[09:55:16] System audio (Eric Frey External unfamiliar): Mike, I want to be respectful here. We've got five minutes there's a couple things you would hope to get to that we haven't yet, you know, in terms of prioritizing what we need to accomplish before the end of the meeting, what's... What do you need?

[09:55:25] Microphone: Yeah. I was just gonna thanks, Eric. Just wanna make sure this was kind of the same timeline that you and I had talked about and and make sure we're all on the same page for is this reasonable? Is this knowing you're going into your, not not busy season, but just what did Landon call it? Consistent consistent, effort season or something like that. It was, it's not not the busy season.

[09:55:55] Microphone: How how does this work? Is is, is January and, getting feedback from people reasonable?

[09:56:04] System audio (Eric Frey External unfamiliar): I think so. I think well, in terms of if we do the preparation let's say my goal would be to have co work extended as as you've highlighted in in January 2027.

[09:56:19] System audio (Eric Frey External unfamiliar): For... Just for the the pilot cohort.

[09:56:24] System audio (Eric Frey External unfamiliar): I think everything there looks good.

[09:56:28] System audio (Eric Frey External unfamiliar): The... It becomes a little foggier for me from from there.

[09:56:32] System audio (Eric Frey External unfamiliar): Due to a couple factors you mentioned. One is, you know, for the I can't put too much on the accounting group that they are obviously disappearing into head down busy work and that's what pays for all this. So that's pretty important.

[09:56:47] System audio (Eric Frey External unfamiliar): Number two, we may choose to either ramp up extending access out further, within that, or I I can't answer what I don't know about, you know, where we're at by the end of tech season as far as how how well are things going? Do we wanna go faster? Do we wanna go slower? But as far as a target rather than a defined

[09:57:15] Microphone: Yeah.

[09:57:15] System audio (Eric Frey External unfamiliar): know, stage gates for for three and four, Looks reasonable to me.

[09:57:21] System audio (Eric Frey External unfamiliar): Cody, do you see anything there that that you would have any questions about?

[09:57:26] System audio (Cody Tarrant External unfamiliar): No. I I would much rather move forward with things.

[09:57:30] System audio (Cody Tarrant External unfamiliar): We're busy. We're always busy.

[09:57:31] System audio (Cody Tarrant External unfamiliar): There's never a good time.

[09:57:33] System audio (Cody Tarrant External unfamiliar): So I've stopped caring about that, and I just go, let's just do it.

[09:57:37] System audio (Cody Tarrant External unfamiliar): And let's move forward because I'd rather make prog... Slower progress today versus trying to catch up.

[09:57:42] System audio (Cody Tarrant External unfamiliar): Six months from now, particularly with how fast the space is changing.

[09:57:46] System audio (Cody Tarrant External unfamiliar): We just need to get get things going.

[09:57:50] System audio (Cody Tarrant External unfamiliar): Despite all of this and and what co work looks like and whether we're using RPAs or not, My my hope would be we can deliver something in a short time frame, like January by the end of January where we can go, hey. We've built this RPA and now we don't have to do this anymore and give somebody something to be excited about going into our busy season, tax season, consistent effort season, however you wanna label it.

[09:58:19] System audio (Cody Tarrant External unfamiliar): So

[09:58:19] System audio (Cody Tarrant External unfamiliar): that

[09:58:20] System audio (Eric Frey External unfamiliar): that that would probably be the ask is, like, depending on your and Ivan's availability, like, this looks good as far as what I'll call the enablement of co work.

[09:58:26] Microphone: Mhmm.

[09:58:28] System audio (Eric Frey External unfamiliar): You know, is there an opportunity to slipstream another automation for one of those particular use cases alongside You guys don't have to answer that on the call right now, but maybe that's something that we can can loop back on.

[09:58:41] System audio (Eric Frey External unfamiliar): And and the other thing is I'll say is I won't change the timelines that you've identified there without

[09:58:40] Microphone: I think there's there's value. Yeah.

[09:58:45] System audio (Eric Frey External unfamiliar): talking to you. So as far as us agreeing on those timelines,

[09:58:46] Microphone: Yeah.

[09:58:48] System audio (Eric Frey External unfamiliar): yeah, that works. That's that's reasonable.

[09:58:51] System audio (Eric Frey External unfamiliar): The only wiggle room I'll I'll give is we might wanna extend out the pilot group

[09:58:53] Microphone: Mhmm.

[09:58:55] System audio (Eric Frey External unfamiliar): but we won't, like, change the goalpost.

[09:58:59] Microphone: Yeah. I just, I'd love to have another deeper conversation around the RPA as well as the the the, in house tools maybe with you, Eric, and we can have another call around that just to make sure we're we're hitting the the right using the right tool for the job. Oh, I just wanna make sure we're not

[09:59:21] System audio: Yep.

[09:59:23] Microphone: We're not gonna

[09:59:24] System audio (Eric Frey External unfamiliar): Like...

[09:59:24] Microphone: Yeah.

[09:59:24] System audio (Eric Frey External unfamiliar): Rather than muddying the waters, let's start with this piece of it.

[09:59:27] Microphone: Yes.

[09:59:28] System audio (Eric Frey External unfamiliar): And then, like, once we feel that this is rolling and we've got track and we're we're safely gonna hit those timelines, then absolutely, you let me know that can be tomorrow when you have bandwidth conversation and and we'll do it.

[09:59:36] Microphone: Yep.

[09:59:39] Microphone: Yes.

[09:59:41] Microphone: Perfect.

[09:59:43] Microphone: Yes. That sounds good. I will... I'll deliver a an output from this meeting, just a summary of what we talked about and some next steps.

[09:59:51] System audio (Eric Frey External unfamiliar): Sounds good. On cost controls, the one thing I'll give you is, who we talked about, and we we have to, to some extent, still confirm, like, if we're talking about one big pool and one user could consume all of it, Or do we have an overriding pool and then, like, Cody can have access to a tenth of it or whatever that is? What we kinda talked about and transparently I'm stretching what Landon told me a little bit, is like a 100 to $200 a user. But like, per month.

[10:00:23] System audio (Eric Frey External unfamiliar): But what I need some input on is is that actually reasonable and does that actually allow us to move things forward to let them do testing? What does reasonable look like? Overall, I would say is is if we landed probably let's set a thousand dollars as the overall cap to start if it was a group of, five five people. It's just... I'm doing the math.

[10:00:50] System audio (Eric Frey External unfamiliar): It's my real big accounting brain math.

[10:00:56] System audio (Eric Frey External unfamiliar): But then what, you know, and and we may not know until we have them playing in it is know, some power users like Warren and then another one of our managers, Nathan, how much do they actually consume? I don't think anybody necessarily is gonna have that answer right away. What I don't wanna do is blow $5,000 a month on just playing.

[10:01:13] System audio (Eric Frey External unfamiliar): Like, if we find the right use case, we'll open the gates up if if it provides value for KRP.

[10:01:18] System audio (Eric Frey External unfamiliar): But what I don't wanna do is just have the gates too wide open for we're just playing and we don't know if we're producing value.

[10:01:26] System audio (Ivan Filippov): That give you a little bit something to think about?

[10:01:27] Microphone: Yes.

[10:01:30] System audio (Eric Frey External unfamiliar): Once

[10:01:30] System audio (Ivan Filippov): you have your your processes defined and your skills defined, you can can guesstimate your costs and say, hey.

[10:01:39] System audio (Ivan Filippov): Have this printing skill, and we use it 500 times a month.

[10:01:44] System audio (Ivan Filippov): It costs about this many credits. You can estimate that. But I think the main purpose of the pilot would be to to get an idea of how people use it and what the cost would be.

[10:01:55] System audio (Ivan Filippov): And it also makes sense to limit how big your pilot gets initially. So the first week, maybe five users, look at the costs. After that week, add another five users, look at the costs, then start expanding it to 25 users or 30 users or however big your pilot is gonna be at the end of it.

[10:02:15] System audio (Ivan Filippov): Because I don't think that there's a good honest way to estimate that usage.

[10:02:22] System audio (Ivan Filippov): No. And that's

[10:02:23] System audio (Eric Frey External unfamiliar): that's a really good answer.

[10:02:25] System audio (Eric Frey External unfamiliar): So I think if we start a little bit, you know, more controlled and then can open it up as we find that we're running into the limits of that, that would be good.

[10:02:32] Microphone: Yeah. It's

[10:02:33] System audio (Eric Frey External unfamiliar): But

[10:02:33] System audio (Ivan Filippov): in terms of the limits, can set an overall monthly spend, and you can send a per user spend at the same time.

[10:02:41] System audio (Ivan Filippov): That's either or, it's an end.

[10:02:44] System audio (Ivan Filippov): Cool.

[10:02:44] System audio (Ivan Filippov): Is

[10:02:45] System audio (Eric Frey External unfamiliar): what I was kinda hoping.

[10:02:45] Microphone: Yeah. I just dropped the screenshot in chat from the, from the cost manage panel. So... But we'll, we'll dig into that later.

[10:02:52] System audio (Eric Frey External unfamiliar): Beautiful.

[10:02:55] System audio (Eric Frey External unfamiliar): Let you take this away, kinda digest it, and then get back to us. Is there anything else

[10:02:58] Microphone: All good right now. Thank you very much.

[10:02:59] System audio (Eric Frey External unfamiliar): you need? Okay. Thanks, guys.

[10:03:03] Microphone: Alright. Thank you for your time, everybody. Have a good rest of your day.

[10:03:06] System audio (Cody Tarrant External unfamiliar): Yeah. Nice to meet you. Thanks, guys. Nice to meet you. Have a good rest Thank you very much.

<!-- granola:end -->

## Follow-up

