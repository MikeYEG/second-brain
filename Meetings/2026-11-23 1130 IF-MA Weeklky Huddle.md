---
type: meeting
date: 2026-11-23
time: "11:30"
attendees: ["Mike Alexander", "Ivan Filippov"]
project: 
source: granola
granola_id: 0a39dc46-f20e-4d00-bd0b-2213cb0393e6
granola_url: https://notes.granola.ai/d/0a39dc46-f20e-4d00-bd0b-2213cb0393e6
granola_updated: 2026-11-23T12:09:17.053-06:00
updated: 2026-11-24
tags: [meeting]
---
# IF/MA Weeklky Huddle

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-11-23 11:30 · [open in Granola](https://notes.granola.ai/d/0a39dc46-f20e-4d00-bd0b-2213cb0393e6)
> **Attendees:** Mike Alexander (mike@40two.ca), Ivan Filippov (Ivan@40two.ca)

## Summary

### DFO/Team Sites Redesign: CMS and Multi-Site Architecture

- New consolidated implementation combines team sites and DFO into one repo
  - Shared components across all sites: one change propagates everywhere, no copy-paste
  - Vercel supports up to 150 projects per repo, easily covering all 32 teams plus DFO
- CMS replicates the WordPress editing experience
  - Stories, scheduling, embeds, headings, lists all supported
  - WordPress post converter included
  - Publish checklist flags warnings (missing team/player tags) vs. errors (missing excerpt, dek, cover image)
  - API lookup for auto-tagging: tag a team or player and content surfaces on their hub page
- Media library supports cross-tenant image sharing
  - Upload on DFO, make available to team sites
  - Better tagging on upload would reduce redundant uploads
- CMS also handles menu/URL management
  - Teams can add or highlight pages in the main nav without dev work; regenerates all pages using that menu
- Ad slots pass still to come across the new implementation

### Multi-Sport, Cross-Posting, and DFO City Expansion

- Non-hockey sites handled via sport-specific packages in the model repo
  - DFO hockey package exists; DFO baseball and basketball packages to be added
  - Blue Jays site (and RR) would be standardized the same way; baseball stats pulled from Core API directly (not stored in 40two’s API)
- Cross-posting: stories can be published to multiple sites simultaneously
  - Canonical URL rules need to be defined if cross-posting is used
  - Enables prefilling new DFO city sites with team schedule, line combos, rosters, and content on day one
- DFO city expansion strategy
  - Launch remaining DFO city sites, backlink from DFO and existing team sites as teams play each other for domain authority
  - Per-team unique stub content required: 32 copies of identical stub text would be penalized by Google
  - Plan: write one strong stub, pass to Claude to localize for each market with city history and context
  - Local schema markup could help Google serve these as local results
  - Target: February, aligned with the rebrand go-live
- LPB (La Page Bleue): Mike g wants it as a media page for Playmaker HQ for now, not a full site

### Rebrand, KRP/Copilot Call, and SOAR

- Rebrand (logo swap + metadata/SEO update on existing sites)
  - Ivan to use Claude to make the changes; has all new logos
  - Will produce a before/after document of SEO meta tags for Mike to share in meetings
  - Preview URL to be ready by Thursday (27th November)
  - No firm NHL requirements list exists; goal is to show due diligence: updated logo, correct SEO descriptions referencing the rebrand (e.g. “Daily FaceOff, formerly Oilers Nation”)
  - Go-live timing misaligned: Amy thought December, Mike g thought mid-January, Mike thought early January; Augustine confirmed only Q1 for Glide migration
  - Ivan’s preference: go live in February to avoid a long-lived branch with merge conflicts
- KRP/Copilot call: Wednesday morning with Eric Fay
  - Ivan to listen, chime in, and ask questions
  - Focus: understanding their use cases for agents and Claude
  - Ivan to send his questions to Mike tomorrow so they can consolidate before the call
- SOAR (internal project name, “faster than Glide”)
  - Ivan wants to finish current features but not invest heavily without confirmation it’s moving forward
  - End goal: publish DFO and a team site plus the API on dev URLs for the team to explore
  - New Cloudflare domains added by Mike: Ivan to go live with placeholder pages and link back to DFO and team sites
  - Add a sitemap to placeholder pages for Google crawlability
- Herdr (tool demo)
  - Manages Claude Code sessions across multiple machines seamlessly
  - Sessions persist if connection drops or machine switches; replaces manual TMux workflow
  - Ivan runs 4 main sessions that fan out into sub-agents, with strict worktree rules (no edits to main, unique ports per worktree for end-to-end tests)

### Next Steps

- **Deliver rebrand preview URL and before/after SEO meta doc** (Ivan)

  Target: Thursday 27th November, ahead of Mike's weekly check-in with Mike g.
- **Send consolidated question list to Mike before Wednesday's KRP/Copilot call** (Ivan)

  Combine with Mike's questions so the call runs efficiently.
- **Go live with placeholder Cloudflare domains and link to DFO and team sites** (Ivan)

  Include a sitemap on each placeholder page for Google crawlability.
- **Implement fuel/hockey fights feature flagged by Mike g** (Ivan)

  Small field feedback item; part of the near-term work queue.

## My notes

_None_

## Transcript

[11:31:17] System audio: I am

[11:31:20] System audio (Ivan Filippov): I am doing

[11:31:21] System audio (Ivan Filippov): well. And you? That is excellent.

[11:31:26] Microphone: I am doing well. Oh, Why does this always default? To this fucking input? Goddamn it. I hate this.

[11:31:42] Microphone: Can you still hear me?

[11:31:45] System audio (Ivan Filippov): I can.

[11:31:45] Microphone: Okay. Weird. I I gotta... There must be... I think there's, like, NVIDIA broadcast or something on here. I gotta uninstall that because it's just steel series. Yeah.

[11:32:00] Microphone: Might just do a wipe this this year. Jesus.

[11:32:04] Microphone: So frustrating.

[11:32:06] System audio (Ivan Filippov): Well, you did say that you were gonna try to try to take a good chunk of December off. Right?

[11:32:13] Microphone: I did. I did. Yeah. I I that's still the plan.

[11:32:19] Microphone: Just gotta finish a couple projects here.

[11:32:24] Microphone: So So... Yeah. How are you doing? How was the weekend? How was Athabasco?

[11:32:32] System audio (Ivan Filippov): It was good. It was a it was a good Was good. It was a it was a good visit.

[11:32:34] System audio (Ivan Filippov): Ended up taking care of the little ones. We've got the three year old, and we've got a six month old, I guess.

[11:32:45] Microphone: Okay.

[11:32:49] System audio (Ivan Filippov): So I was I was building blocks and towers.

[11:32:52] System audio (Ivan Filippov): I got real real drunk, so I was actually incredibly fun for hours on end.

[11:32:57] Microphone: Nice.

[11:33:03] System audio (Ivan Filippov): Yeah.

[11:33:03] System audio (Ivan Filippov): That was that was that was that. And then it was Kevin's mom's birthday yesterday, so we went out for some Greek.

[11:33:12] System audio (Ivan Filippov): Had some fun there.

[11:33:18] System audio (Ivan Filippov): I worked a little bit on

[11:33:19] System audio (Ivan Filippov): the new DFO team site redesign site stuff.

[11:33:25] System audio (Ivan Filippov): Yesterday, and, that's about it.

[11:33:24] Microphone: Three.

[11:33:28] Microphone: Cool.

[11:33:31] Microphone: Fair enough. Fair enough.

[11:33:34] System audio (Ivan Filippov): Yeah.

[11:33:37] Microphone: How was the how was the stumble doing?

[11:33:43] System audio (Ivan Filippov): I have not touched Stumble. I

[11:33:45] Microphone: Oh, okay.

[11:33:47] System audio (Ivan Filippov): I'm working on the new sort of

[11:33:50] Microphone: CMS side.

[11:33:53] System audio (Ivan Filippov): CMS, I guess, but the consolidated design for team sites and DFO all in one in addition to the CMS.

[11:34:07] System audio (Ivan Filippov): Altogether.

[11:34:09] System audio (Ivan Filippov): The design stays the same. So visually, it'll look the same. It's just the back end's gonna be slightly different. I'll I'll show you in just a sec, actually.

[11:34:17] Microphone: Okay.

[11:34:30] System audio (Ivan Filippov): Share.

[11:34:33] System audio (Ivan Filippov): Screen.

[11:34:37] System audio (Ivan Filippov): To share

[11:34:41] System audio (Ivan Filippov): Can you see my screen?

[11:34:42] Microphone: I see myself

[11:34:45] System audio (Ivan Filippov): Excellent.

[11:34:44] Microphone: Good.

[11:34:50] System audio (Ivan Filippov): So we've got our daily face off.

[11:34:55] System audio (Ivan Filippov): Here. We've got all the same stuff on this new implementation of it.

[11:34:58] Microphone: Yep.

[11:35:00] System audio (Ivan Filippov): I I haven't plastered it with with ad slots yet, but that is coming.

[11:35:04] Microphone: Good.

[11:35:06] System audio (Ivan Filippov): Got the schedule endpoint now with printable schedule.

[11:35:15] System audio (Ivan Filippov): That's pretty slick.

[11:35:17] System audio (Ivan Filippov): What else did I add on there? A lot of this you've already seen on the stumble one. We've got our wine combinations, both the condensed and the Jersey view.

[11:35:30] System audio (Ivan Filippov): We've got our schedule in point now.

[11:35:34] System audio (Ivan Filippov): For the monthly and the weekly schedule.

[11:35:36] Microphone: Eyes.

[11:35:39] System audio (Ivan Filippov): And then we have was Well, there's nation.

[11:35:47] System audio (Ivan Filippov): In the same style with the same functionality. The the venues aren't fully there yet.

[11:35:53] System audio (Ivan Filippov): But that is on the go.

[11:35:58] System audio (Ivan Filippov): We've got the same components shared across the site. So one change affects all of them. We don't have to weird bullshit copy paste between the the different the different sites now, which is great.

[11:36:11] Microphone: Okay.

[11:36:16] System audio (Ivan Filippov): Yeah.

[11:36:17] System audio (Ivan Filippov): And then the CMS is right here.

[11:36:18] Microphone: Oh, snap.

[11:36:20] System audio (Ivan Filippov): So we've got our dashboard for all of them.

[11:36:30] System audio (Ivan Filippov): And then I've replicated the WordPress editing experience for the most part.

[11:36:34] System audio (Ivan Filippov): So you can go to stories, and you can create a new story.

[11:36:43] System audio (Ivan Filippov): Fill it up with stuff, add in embeds, lists, headings, everything else. There's a converter for WordPress posts.

[11:36:51] Microphone: I guess.

[11:36:53] System audio (Ivan Filippov): Sections are your categories.

[11:36:56] System audio (Ivan Filippov): I've got scheduling in so that you can schedule stuff for a future time.

[11:37:02] System audio (Ivan Filippov): There's also API lookup for appropriate tagging, so you can tag Abbott's nullers here, and a lot of that can show up in the

[11:37:12] Microphone: Oh,

[11:37:12] System audio (Ivan Filippov): Oilers' homepage.

[11:37:14] System audio (Ivan Filippov): You can also search up a player and it'll show up on that player's news thing.

[11:37:22] System audio (Ivan Filippov): Automagically.

[11:37:22] Microphone: Yep.

[11:37:26] System audio (Ivan Filippov): Yeah. So it replicates the WordPress experience.

[11:37:29] System audio (Ivan Filippov): Pretty much identically, and there's a a checklist too.

[11:37:33] System audio (Ivan Filippov): So once you once you hit publish, it'll give you stuff that's missing.

[11:37:35] Microphone: Nice.

[11:37:40] System audio (Ivan Filippov): If you haven't tagged it, and some are warnings and some are errors. So, like, if you haven't tagged the team or a player, that's a warning.

[11:37:43] Microphone: Mhmm.

[11:37:47] System audio (Ivan Filippov): But if you haven't added the the excerpt, then it is an error.

[11:37:58] System audio (Ivan Filippov): And it works for each site.

[11:38:03] System audio (Ivan Filippov): There's also a media section where you can upload your covered images or whatever.

[11:38:08] Microphone: Mhmm. Mhmm.

[11:38:10] System audio (Ivan Filippov): But I haven't really finalized how this is gonna work.

[11:38:15] System audio (Ivan Filippov): But you can also you can share images across tenants.

[11:38:22] System audio (Ivan Filippov): So upload something on TFO, can make it available to the team sites as well.

[11:38:29] System audio (Ivan Filippov): So that we can we can share images across the sites.

[11:38:35] System audio (Ivan Filippov): I think if we had a a more robust tagging system that forces people to tag stuff

[11:38:40] Microphone: Yep.

[11:38:41] System audio (Ivan Filippov): when when they're uploading it.

[11:38:43] System audio (Ivan Filippov): It would make it so that we have to upload less images when we're writing stories and things like that.

[11:38:55] System audio (Ivan Filippov): Yeah.

[11:38:57] System audio (Ivan Filippov): And there's also some other functionality here too.

[11:39:03] System audio (Ivan Filippov): So some of the stuff that we do for the team is we add URLs for them that they want, so you can actually change those on the site.

[11:39:09] Microphone: Cool.

[11:39:13] System audio (Ivan Filippov): And that is quote, unquote, live.

[11:39:16] System audio (Ivan Filippov): So you can add menu items here for a preexisting page, obviously, if it's a new page you still have to do dev work, but it's a preexisting page or we wanna highlight a specific post in the main menu nav,

[11:39:30] Microphone: Mhmm.

[11:39:30] System audio (Ivan Filippov): they can just add that here, and it'll regenerate the the home page and all the pages that use the main menu.

[11:39:38] System audio (Ivan Filippov): So that makes it easy.

[11:39:43] System audio (Ivan Filippov): And then the advert section, I'm gonna do a whole adverts pass across the site once I'm got the functionality over.

[11:39:50] Microphone: Sweet.

[11:39:53] System audio (Ivan Filippov): Yeah. So it's it's it's coming along.

[11:39:58] System audio (Ivan Filippov): Works pretty well, I think.

[11:39:59] Microphone: Yep.

[11:40:03] System audio (Ivan Filippov): If you if you wanted to to demo any of it to Mike g as... Kinda like we discussed last week, feel free to demo the stumble version because visually, it'll all look the same.

[11:40:13] Microphone: Yep.

[11:40:15] System audio (Ivan Filippov): It's just the the back end's gonna be a little bit different.

[11:40:18] Microphone: Cool.

[11:40:23] System audio (Ivan Filippov): Yeah. And I just... I need... Like I said last I need a little bit of guidance on how exactly some things are gonna be handled.

[11:40:31] System audio (Ivan Filippov): Like, how likely are we going to have unique functionality that only exists on Oilers Nation but not on but not on you know, Wingstation or or DFO or something like that.

[11:40:43] Microphone: Yeah.

[11:40:46] System audio (Ivan Filippov): The stuff that I already am aware of For example, language differences. I'm setting it up so that language differences are really easy.

[11:40:54] System audio (Ivan Filippov): So Euler's station DE is handled immediately.

[11:40:57] Microphone: Mhmm.

[11:40:57] System audio (Ivan Filippov): And, technically, we can put Lapage Blur into into this repo as well with just a a little command and some repointing of DNS records.

[11:41:08] Microphone: Yeah. Mike g and I chatted about LPB last week, and and he wants it actually to be more of, like, a media page for now, somewhere to

[11:41:11] System audio (Ivan Filippov): At

[11:41:19] Microphone: Playmaker HQ.

[11:41:23] System audio: Okay.

[11:41:23] Microphone: So I said

[11:41:24] System audio (Ivan Filippov): That's easy enough.

[11:41:28] Microphone: Anything's possible. We just need to get told.

[11:41:29] System audio: Yep.

[11:41:31] Microphone: So...

[11:41:32] System audio (Ivan Filippov): That's it.

[11:41:37] System audio (Ivan Filippov): Yeah. So it it really just depends on on the differences in between the sites And if there's any plans for that, I can take that into consideration when building it. But the idea is that as much as possible is shared across all of the sites so that making code changes is easy, but the most important part is adding functionality is easy. So you know, we add line combos. We already have them, but let's say we add line combos to DFO. We we add them

[11:42:08] Microphone: Mhmm.

[11:42:09] System audio (Ivan Filippov): all the sites in one go.

[11:42:11] System audio (Ivan Filippov): And that makes it

[11:42:11] Microphone: Yeah.

[11:42:12] System audio (Ivan Filippov): really, really easy and straightforward to do.

[11:42:16] Microphone: Except for other non hockey sites.

[11:42:22] System audio (Ivan Filippov): Yes. Taking that into consideration as well. Right now, the only one that I can I think, of off the top of my head would be the the j's? So there will be a baseball aspect of a team site where it will do baseball things instead of hockey things.

[11:42:37] Microphone: Mhmm.

[11:42:39] System audio (Ivan Filippov): So that request email from David q, it will pull baseball stats. Now we don't store that in our API, so we'll have to call core directly from our next front ends.

[11:42:50] Microphone: Okay.

[11:42:52] System audio (Ivan Filippov): Probably not a big deal because again, it's all cached, so it sounds like we'll be hammering them.

[11:42:57] System audio (Ivan Filippov): But yes, that that is that is part of my thinking. I just haven't gotten so far as looking at the j's

[11:43:06] Microphone: Cool.

[11:43:09] System audio (Ivan Filippov): uniqueness yet.

[11:43:09] Microphone: Cool. Because it'll also be RR as well.

[11:43:14] Microphone: If this goes through, we could get rid of and standardize too. So

[11:43:21] System audio (Ivan Filippov): Yes. RR would be very easy to standardize with this as well. The way that it's set up is there's multiple packages inside the model repo, so there's, like, a a DFO hockey package.

[11:43:33] System audio (Ivan Filippov): So we would just add a DFO baseball and DFO basketball package.

[11:43:33] Microphone: Mhmm.

[11:43:36] Microphone: K.

[11:43:37] System audio (Ivan Filippov): And then it just exposes a whole bunch of functions to each front end to pull whatever stats of data it needs depending on the type of the site is configured to be.

[11:43:47] System audio (Ivan Filippov): Baseball, hockey, basketball,

[11:43:48] Microphone: Yep.

[11:43:49] Microphone: Interesting.

[11:43:53] System audio (Ivan Filippov): What they also allows us to do I don't have this functionality exposed in the UI now.

[11:43:59] System audio (Ivan Filippov): But these stories there's a... Are gonna be a cross posting thing here. You can actually select

[11:44:06] Microphone: Yep.

[11:44:07] System audio (Ivan Filippov): multiple

[11:44:08] Microphone: Oh, sites.

[11:44:08] System audio (Ivan Filippov): pages or multiple sites

[11:44:12] Microphone: Yep.

[11:44:12] System audio (Ivan Filippov): to be able to cross post. We'd have to define the rules for where the canonical show up if we if we wanna do that.

[11:44:18] Microphone: Yep.

[11:44:19] System audio (Ivan Filippov): But what that means is if we want to launch the rest of the DFO cities, that we don't currently have sites

[11:44:27] Microphone: Mhmm.

[11:44:28] System audio (Ivan Filippov): for? We can, and we can prefill them with all of the same information that team sites have now. So line combos, schedule, rosters, all that other fun stuff.

[11:44:40] System audio (Ivan Filippov): And then we can prefill them with content on day one.

[11:44:45] System audio (Ivan Filippov): Just

[11:44:41] Microphone: We'll

[11:44:46] System audio (Ivan Filippov): based on based on I mean, we don't need the new design to do that.

[11:44:51] Microphone: No.

[11:44:52] System audio (Ivan Filippov): The new design just makes it easy.

[11:44:54] Microphone: Yeah. Exactly. I think that's that is one of the maybe the values We just gotta weigh if we're cannibalizing our own traffic at all.

[11:45:03] System audio (Ivan Filippov): Yeah.

[11:45:11] System audio (Ivan Filippov): We probably are.

[11:45:16] System audio (Ivan Filippov): But I don't know. I think it I think it opens up possibility for more traffic.

[11:45:25] Microphone: Yeah. Especially if we're using some of the schema to talk about being local.

[11:45:31] Microphone: Google seems to wanna serve local stuff more.

[11:45:33] System audio (Ivan Filippov): Yeah.

[11:45:37] System audio (Ivan Filippov): Yeah. So, anyway,

[11:45:37] Microphone: So

[11:45:38] System audio (Ivan Filippov): very, very doable Vercel supports up to a 150 projects per repo.

[11:45:48] System audio (Ivan Filippov): So our master repo there can support all 32 teams plus DFO a very easily.

[11:46:01] System audio (Ivan Filippov): And yeah, adding that'll be very, very simple. And then when people post stuff, they just have to select the correct the correct site to cross post to or multiple sites. Let's say they're they're doing a post game thing, and it's Eulers versus Saint Louis Blues, well, they can post it to both.

[11:46:21] Microphone: Yeah. It'd be like an anchor site and then auxiliary sites.

[11:46:26] System audio (Ivan Filippov): That's right.

[11:46:25] Microphone: Yep.

[11:46:30] System audio (Ivan Filippov): Sorry. Think about

[11:46:27] Microphone: Alright.

[11:46:30] System audio (Ivan Filippov): Sorry. Think about that, but we could do that sort of almost day one.

[11:46:38] System audio (Ivan Filippov): And the the cool thing is those local markets get immediate access to team schedule and line combinations and things like that, we would have to be semi careful is we would have to have per team site unique stub content.

[11:47:02] Microphone: Yep.

[11:47:04] System audio (Ivan Filippov): Because if we post 32 copies of the same stub paragraph,

[11:47:03] Microphone: Exactly.

[11:47:07] Microphone: No.

[11:47:08] System audio (Ivan Filippov): Google will see that and say, no bueno.

[11:47:10] Microphone: No. No. Yeah. No. That's fair.

[11:47:10] System audio (Ivan Filippov): Yep.

[11:47:15] Microphone: K.

[11:47:19] System audio (Ivan Filippov): And

[11:47:17] Microphone: Cool.

[11:47:19] System audio (Ivan Filippov): And this this sub content, we get... We can just pass the cloth, like, right... Like, write one really good copy for one site.

[11:47:26] System audio (Ivan Filippov): Pass it to Claude and say, hey. We we we like this.

[11:47:29] System audio (Ivan Filippov): Change it up a little bit so that it's more relevant to this mark... These 32 markets.

[11:47:34] System audio (Ivan Filippov): I think that'll be fairly safe.

[11:47:36] Microphone: Yeah. We could, yeah, get it to rate.

[11:47:40] Microphone: Information with the city and the history of this sport in the city and

[11:47:45] System audio (Ivan Filippov): Yeah. Exactly.

[11:47:48] Microphone: Yeah, Yeah. Okay. Cool.

[11:47:52] System audio (Ivan Filippov): And because we have fairly significant authorita what we can do is, we backlink to the new sites from DFO and we backlink to the new sites

[11:48:04] Microphone: Yep.

[11:48:08] System audio (Ivan Filippov): from the existing sites as our existing teams play them.

[11:48:13] System audio (Ivan Filippov): And that'll give us some nice domain juice to, promote those to Google.

[11:48:22] System audio (Ivan Filippov): Alright.

[11:48:19] Microphone: Yeah. Exactly.

[11:48:22] System audio (Ivan Filippov): That... I was I was thinking about that.

[11:48:25] System audio (Ivan Filippov): Pass that along if they wanna do it.

[11:48:27] System audio (Ivan Filippov): Then we should absolutely look at doing that in February or whenever. We're gonna go live with this... With the rebrand.

[11:48:36] Microphone: Cool.

[11:48:44] Microphone: The rebrand and the new logos on the existing sites

[11:48:52] System audio (Ivan Filippov): Mhmm.

[11:48:52] Microphone: And updating the metadata and the all the kinda the things the NHL is looking for.

[11:49:05] Microphone: Thoughts on pivoting Thoughts on pivoting away from stumble for a couple days and getting that ready?

[11:49:16] System audio (Ivan Filippov): I can.

[11:49:20] System audio (Ivan Filippov): I don't really want to

[11:49:22] Microphone: K.

[11:49:25] System audio (Ivan Filippov): because then it'll be a branch that sort of sits unused for, you know, two months.

[11:49:32] System audio (Ivan Filippov): That will just have merge conflicts then, and it's such a quick and easy change.

[11:49:36] System audio (Ivan Filippov): Unless they really wanna demo what it'll look like, which... I mean, then we can.

[11:49:40] System audio (Ivan Filippov): A plot will fix any sort of merge conflict, but I just... I know that anytime we make a branch, we let it sit for two months. It's just a merge conflict waiting to happen.

[11:49:48] Microphone: Yeah. It's was really hoping just to leave it with them for give it to Jay and be like, hey, Jay, Mike, you guys have a month with it. Like, if they're saying the first week of January, then we could do that.

[11:50:08] Microphone: And just say, here it is.

[11:50:12] Microphone: And then again, I I was just trying to think of things to get off done off the plate before December.

[11:50:20] System audio (Ivan Filippov): Yeah. Yeah. Your call. Like, I I... Like I said, I can I can do it? I just don't wanna leave it. I think going in January is probably not the best idea. February is better. But

[11:50:27] Microphone: I know.

[11:50:30] System audio (Ivan Filippov): during the whatever, the world junior, whatever we decided was there was gonna be a a break

[11:50:35] Microphone: Yeah. No. I... I've expressed that to Amy.

[11:50:40] Microphone: I've expressed that to Mike g. I've expressed that to Jay.

[11:50:47] Microphone: And Amy thought it was happening in December.

[11:50:55] Microphone: Mike g thought it was happening in middle of January, and I thought it was happening early January. So

[11:51:06] System audio (Ivan Filippov): Looks like everybody's on the same page.

[11:51:05] Microphone: I will yeah. Yeah. Exactly. I talked with Augustine.

[11:51:11] Microphone: On Friday. He doesn't know when we are slated for... All he knows is q one for Wind Glide, wants to move or the Glide team wants to move us.

[11:51:24] System audio (Ivan Filippov): Mhmm.

[11:51:25] Microphone: And I just wanna make sure we're ready to be, like, hey, This is ready. Don't we need two months after this date... After this goes live.

[11:51:44] Microphone: I wanna be able to have a preview or I'll just say, hey. Like, this is ready. We've we've gone through the work and done it.

[11:51:49] System audio: Mhmm.

[11:51:51] Microphone: Without it, I don't think anybody would actually look and see what the code changes are. But

[11:51:56] System audio (Ivan Filippov): Well, no... Nobody's gonna look at the code changes, and I guarantee you that Mike, g, and Jay are gonna look at the site homepage, see the new logo, and go, yep.

[11:52:04] System audio (Ivan Filippov): And then the day before they go live, they're gonna actually look at it and go, oh my god. This is wrong, and this needs changing, and this needs updating.

[11:52:11] Microphone: Yes. I agree.

[11:52:14] Microphone: Yep.

[11:52:18] System audio (Ivan Filippov): Oh, anyway, yeah, I I can I can do it? So, yeah, I mean, it's not gonna take

[11:52:17] Microphone: Yes.

[11:52:21] System audio (Ivan Filippov): too long. I'll just set Claude on it. I have all the all the new logos.

[11:52:28] System audio (Ivan Filippov): And then we would just have to I can take a first pass at the SEO descriptions and shit like that, but we would probably have to have somebody like, look at it to make sure it fits whatever the NHL... Because I've never seen what the NHL wants.

[11:52:46] Microphone: We don't have a list.

[11:52:49] System audio (Ivan Filippov): Okay.

[11:52:50] Microphone: We don't have a this is what they want. We have a we have... They want to see the logo change.

[11:52:59] Microphone: From there, we just need to do what's right from an SEO perspective to say, like, hey. This is daily face off.

[11:53:07] Microphone: Edmonton, the former home of Oilers Nation.

[11:53:10] System audio (Ivan Filippov): Right.

[11:53:10] Microphone: And or formerly, or there's nation depending on the length.

[11:53:19] Microphone: Yeah. Just to kinda say, that we've done our due diligence.

[11:53:27] System audio (Ivan Filippov): Mhmm.

[11:53:27] Microphone: I don't know I don't know how Jay has explained this. Like, Jay has literally said this is such a monumental lift. It can't happen until January.

[11:53:38] System audio (Ivan Filippov): Right.

[11:53:37] Microphone: And the NHL believes that.

[11:53:41] System audio (Ivan Filippov): Alright.

[11:53:42] Microphone: So if you wouldn't mind sticking Claude on it for a little bit, and I could have that ready to show them next week,

[11:53:55] System audio (Ivan Filippov): Yeah. I'll have it done in the in the next couple days for you, and do you want me to

[11:53:54] Microphone: Next week,

[11:54:04] System audio (Ivan Filippov): build a little

[11:54:04] Microphone: Next week, Thursday.

[11:54:05] Microphone: Yep.

[11:54:07] System audio (Ivan Filippov): do want me to make the changes, give you the preview URL, but also build you a little like, document with, like, before and afters.

[11:54:16] System audio (Ivan Filippov): Of all of the, like, SEO meta tags and things like that?

[11:54:21] Microphone: Yeah. That'd be amazing.

[11:54:21] System audio (Ivan Filippov): Might be helpful for you to share?

[11:54:23] Microphone: Yep.

[11:54:23] System audio (Ivan Filippov): They'll probably ignore that, but at least you can open it in a meeting and and go through it quickly.

[11:54:27] Microphone: Yeah. Exactly. Mike g and I have now standing half hour check ins.

[11:54:33] Microphone: Weekly to talk about this.

[11:54:36] Microphone: And I would like to cancel those meetings going forward. So if we could just

[11:54:36] System audio: Mhmm.

[11:54:41] Microphone: Have it done, that'd be great.

[11:54:44] System audio (Ivan Filippov): Yep. I can I can do that?

[11:54:46] Microphone: Cool.

[11:54:47] System audio (Ivan Filippov): That sounds good. The other thing I gotta do is just gonna implement our fuel on hockey fights, I believe Mike g said these.

[11:54:56] System audio (Ivan Filippov): Another small piece of our field feedback, so I gotta look at that.

[11:55:01] System audio (Ivan Filippov): And then do we... We probably wanna do the baseball shit.

[11:55:09] System audio (Ivan Filippov): Like, roster and stuff like that.

[11:55:13] System audio (Ivan Filippov): Sooner than than a potential redesign?

[11:55:19] Microphone: Yeah. It's up to you.

[11:55:21] Microphone: It's

[11:55:22] System audio (Ivan Filippov): It'll it'll it'll be it'll be easy enough. It's it's like, I just I I I I just have the the Swagger doc for all the APIs that we access.

[11:55:34] Microphone: Mhmm.

[11:55:36] System audio (Ivan Filippov): A little repo.

[11:55:38] System audio (Ivan Filippov): And then I I tell Claude to look at the Swagger doc and then tell me how to best implement that and then write me a prompt for a specific repo.

[11:55:51] Microphone: Yep.

[11:55:52] System audio (Ivan Filippov): And then I just copy past that into a different agent.

[11:55:55] System audio (Ivan Filippov): And it it does all the work.

[11:55:58] System audio (Ivan Filippov): So I have the Swagger doc for the... With BD API and the Swagger doc for the core API.

[11:56:05] System audio (Ivan Filippov): And then things just sort of happen. So it's really simple. Just tell it, like, I want the same stats that we have on on hockey sites, but for baseball.

[11:56:13] System audio (Ivan Filippov): And it'll figure itself out.

[11:56:15] System audio (Ivan Filippov): It's it's pretty straightforward. There's actually a cool tool This might not look great because I have I don't know what your workflow is.

[11:56:27] System audio (Ivan Filippov): For I gotta share my other screen, so it's gonna look a little wacky because it's such a big resolution.

[11:56:36] System audio (Ivan Filippov): So I'm using a tool called Herder.

[11:56:40] System audio (Ivan Filippov): I don't know if you've played around with it yet.

[11:56:42] Microphone: I the... Yeah. Yeah. I saw that. Yep.

[11:56:49] System audio (Ivan Filippov): Yeah. So what it does is it allows you to connect all of your machines to it.

[11:56:54] System audio (Ivan Filippov): So all of... I know you... It's probably hard to see with with the... This... Actually, you know, let me move it to my other screen.

[11:56:58] Microphone: Yeah. All good. All good. Okay.

[11:57:00] System audio (Ivan Filippov): Let me Okay.

[11:57:07] System audio (Ivan Filippov): Can you see that?

[11:57:07] Microphone: Yes.

[11:57:09] System audio (Ivan Filippov): Okay. So I have I just started using this yesterday. So I... Basically, what it does is it runs your the biggest functionality for me is it runs your cloud sessions inside of a wrapper.

[11:57:24] System audio (Ivan Filippov): So I used to use TMux for that. So I would start... I would have cloud set up Sorry.

[11:57:29] System audio (Ivan Filippov): Versus Code set up that whenever I launched a Claude session, it would it in a TMX. So if I ever lost connection or something like that to my dev host or

[11:57:36] Microphone: Mhmm.

[11:57:37] System audio (Ivan Filippov): WSL or whatever, it would keep running.

[11:57:40] System audio (Ivan Filippov): But the other benefit is if I opened up my laptop on my couch, I could reconnect to that session without having to

[11:57:47] Microphone: Yep.

[11:57:47] System audio (Ivan Filippov): to worry about it. So what Her does is it does that automatically.

[11:57:48] Microphone: Yeah. Yeah.

[11:57:51] System audio (Ivan Filippov): You install Herder on whatever console machine you have. So my laptop, my MacBook, my desktop machine. I had all my remote computers on to here. So I have my Ruby host for DFO API work. I have my WSL for all my other work. I also have a couple of dev boxes that I use for running servers and things like that, and it automatically enumerates all of the cloud sessions running on those machines.

[11:58:16] System audio (Ivan Filippov): And then gives you a little doc when they're waiting for for stuff.

[11:58:19] Microphone: Yep.

[11:58:19] System audio (Ivan Filippov): But you have these workspaces that you can you know, split in whatever way you want.

[11:58:23] Microphone: Yep.

[11:58:26] System audio (Ivan Filippov): Have multiple clouds running, have just a standard a standard console on that host.

[11:58:33] System audio (Ivan Filippov): And these all stay live if you lose connection or if you launch Herder on a different machine, like, on your laptop. And they have mobile phones too if you wanna use your phone or whatever.

[11:58:41] Microphone: Yep.

[11:58:44] System audio (Ivan Filippov): So it's been really nice.

[11:58:48] System audio (Ivan Filippov): I've been very happy with it.

[11:58:48] Microphone: Ivan Ivan at retirement plan. I like it.

[11:58:55] System audio (Ivan Filippov): That is my PC. It's because it's because I spent so much fucking money on this machine that it was it was pretty close to our retirement plan.

[11:59:09] Microphone: There.

[11:59:14] System audio (Ivan Filippov): Yeah. Anyway, try it out.

[11:59:14] Microphone: Nice. Yeah.

[11:59:15] System audio (Ivan Filippov): Hurt her. Fantastic. I I I but before, with T Box, it worked okay. I'd started my work machine, then I moved to the couch, plugged my laptop. I'd reconnect to all the TMuxes.

[11:59:25] Microphone: Yep.

[11:59:27] System audio (Ivan Filippov): I could continue doing stuff. Fantastic. I closed my laptop. None of my cloud sessions would

[11:59:30] Microphone: Mhmm.

[11:59:30] System audio (Ivan Filippov): Terminator or anything like that.

[11:59:32] System audio (Ivan Filippov): This just makes that seamless. I literally just launch herder on on my work machine... On my main machine, do my stuff, go to the couch, launch Hurter on my MacBook, I'm in the same sessions.

[11:59:43] Microphone: How does it handle so I really like, actually, the clogged code interface.

[11:59:50] Microphone: It started actually having, like, a helper session and then have it spin out sub sessions.

[11:59:59] System audio (Ivan Filippov): Mhmm.

[12:00:00] Microphone: To keep a new context. Does it have the ability to do that? Like, spin out its own new Claude sessions? Like, you know, you said every new session starts with new context, but does it handle subsessions well?

[12:00:21] System audio (Ivan Filippov): I haven't had any trouble with it.

[12:00:23] Microphone: Okay.

[12:00:24] System audio (Ivan Filippov): I... My workflow's slightly differently. I I usually have, like, four main sessions that I have working on different work, but I always

[12:00:28] Microphone: Mhmm.

[12:00:33] System audio (Ivan Filippov): have them fan out into sub agents.

[12:00:37] Microphone: Okay.

[12:00:40] System audio (Ivan Filippov): And then in the repos that I have, I have very strict rules Like, there's no edits in main. Everything goes into a work tree.

[12:00:49] Microphone: Yep.

[12:00:49] System audio (Ivan Filippov): Every work tree gets its own unique ports for end to end tests and things like that.

[12:00:54] System audio (Ivan Filippov): I can literally run an unlimited number of features at the same time across multiple cloud sessions, I don't have it launch separate cloud sessions. I just have it launch sub agents.

[12:01:07] System audio (Ivan Filippov): That said, in the docs for Herder, there is there is very specific commands for launching new quad sessions, not just sub agents with Herder. I just

[12:01:20] Microphone: Mhmm.

[12:01:21] System audio (Ivan Filippov): I don't use that functionality, so I don't know how well it works. You'd have to you'd have to play around with it.

[12:01:26] Microphone: Okay. Yeah. I will give this a go.

[12:01:29] Microphone: This is

[12:01:34] System audio (Ivan Filippov): And and

[12:01:31] Microphone: Interesting. Yep.

[12:01:34] System audio (Ivan Filippov): It it it is it is a slight upgrade to what I was doing before.

[12:01:39] System audio (Ivan Filippov): From a manual perspective.

[12:01:41] System audio (Ivan Filippov): But I feel like my workflow before was pretty damn slick.

[12:01:45] System audio (Ivan Filippov): Now it's just slick and easier to use.

[12:01:45] Microphone: K.

[12:01:49] Microphone: I will have... I will spend some time on it. I'll figure it out.

[12:01:53] Microphone: It's yeah.

[12:01:55] Microphone: While I watch, to see if GTA six is on PC yet.

[12:02:01] System audio (Ivan Filippov): Yeah. Did you start playing it on your PlayStation?

[12:02:01] Microphone: I did. I still... Only have fifteen minutes. It's

[12:02:07] System audio (Ivan Filippov): Okay.

[12:02:06] Microphone: It's tough to get time in front of a TV where I'm not getting datted while also

[12:02:15] System audio (Ivan Filippov): Why is

[12:02:15] System audio (Ivan Filippov): that you hooked it up to your computer monitor?

[12:02:16] Microphone: No. Not yet.

[12:02:19] System audio (Ivan Filippov): Okay.

[12:02:19] Microphone: I know.

[12:02:20] System audio (Ivan Filippov): Yeah. No. I... I've I've been playing it for a little bit every night.

[12:02:24] System audio (Ivan Filippov): The the wife is keen on it too, so she's been watching me play. It's it's great.

[12:02:29] Microphone: Yeah.

[12:02:29] System audio (Ivan Filippov): Honestly. Like, it's it's fairly different from, like, GTA four. But it's sorta like a mix of GTA five and maybe a little bit of Red Dead Redemption.

[12:02:40] Microphone: Mhmm.

[12:02:42] System audio (Ivan Filippov): Definitely way more... At least in the beginning, I'm only in in chapter two now. Definitely more story than action.

[12:02:51] Microphone: Yeah.

[12:02:53] System audio (Ivan Filippov): But it's great. I'm I'm loving it.

[12:02:55] Microphone: Yeah.

[12:02:56] Microphone: Yeah. The the reviews are just consistent. Yeah. It's amazing. And some fun ways that people are playing it, I've heard, is is not going to get Lucia from jail.

[12:03:06] Microphone: Then just living a peaceful life.

[12:03:09] Microphone: Just going to the beach and fishing and just working on the house and doing all these things and just ignoring her calls.

[12:03:16] System audio (Ivan Filippov): Yeah.

[12:03:18] Microphone: So yeah. Interesting.

[12:03:24] System audio (Ivan Filippov): Yeah.

[12:03:24] System audio (Ivan Filippov): No. It's it's been it's it's been great. Well well, well worth it in my mind. I'm gonna spend quite a bit of time on it, I think.

[12:03:31] Microphone: Yeah.

[12:03:32] Microphone: Yeah. That's my, my December plan. Drop the kids off.

[12:03:38] Microphone: I might even move the p... PlayStation from my bedroom into the into the living room just so it's I struggle with laying in bed when playing it. Otherwise, I'd just fall asleep.

[12:03:49] System audio (Ivan Filippov): Fair.

[12:03:48] Microphone: And so yeah.

[12:03:53] System audio (Ivan Filippov): Other than work on on what I'm calling SOAR.

[12:04:00] System audio (Ivan Filippov): SOAR is faster than glide.

[12:04:08] System audio (Ivan Filippov): Other than a little bit of work on sore, which I I also don't wanna do a lot more than what I've... Like, I I wanna finish a couple of the features that I've got going on.

[12:04:18] Microphone: Yep.

[12:04:18] System audio (Ivan Filippov): But I also don't wanna do a lot without some confirmation that we're actually gonna do something with it.

[12:04:19] Microphone: Yep.

[12:04:24] System audio (Ivan Filippov): Without some work on there, couple hour field fixes, this rebrand. What else do you have going on for me for December? Because I'd like a fairly light December too. I don't think I'm gonna take any time off until the last two weeks.

[12:04:40] System audio (Ivan Filippov): Probably, but

[12:04:41] Microphone: Yeah.

[12:04:41] System audio (Ivan Filippov): also don't wanna do too much work during December.

[12:04:44] Microphone: Yeah.

[12:04:46] Microphone: Yeah. Just some of the quads stuff.

[12:04:49] Microphone: But none of that looked massive.

[12:04:53] Microphone: I'd like some help with the KRP claw...

[12:04:59] System audio (Ivan Filippov): That's tomorrow morning. Right?

[12:04:57] Microphone: A coworker.

[12:05:04] System audio (Ivan Filippov): Wednesday morning.

[12:05:01] Microphone: That is Wednesday morning.

[12:05:05] Microphone: Yep.

[12:05:06] System audio (Ivan Filippov): Yes, sir. You're right.

[12:05:08] System audio (Ivan Filippov): I saw the the summary that Eric Fay sent to us.

[12:05:20] System audio (Ivan Filippov): I wasn't a 100% sure what a couple of things meant too because the the pronouns were a little weird.

[12:05:26] System audio (Ivan Filippov): It said, where CRP stands copilot a year in and where leadership is at on your platform review.

[12:05:33] System audio (Ivan Filippov): I wonder who they meant, and I'm just wondering if they just had Copilot generate that summary for them.

[12:05:37] Microphone: A 100% he did. Yep.

[12:05:39] System audio (Ivan Filippov): Okay. Okay. I just wasn't sure who you're meant.

[12:05:39] Microphone: Yep.

[12:05:40] Microphone: Yeah. He

[12:05:45] System audio (Ivan Filippov): But, yeah, other than that, I I think that's fine. Is there anything specific that you want me to prepare or talk about or more like listen, chime in?

[12:05:54] Microphone: Yeah. Listen. Chime in. Ask questions.

[12:05:58] Microphone: I need to do a bunch of read and co work.

[12:06:00] System audio: Mhmm.

[12:06:01] Microphone: I'm guessing it's just agents and Claude.

[12:06:05] Microphone: Independent actions.

[12:06:08] System audio (Ivan Filippov): Mhmm.

[12:06:08] Microphone: And just understanding heavily their use cases.

[12:06:16] Microphone: And asking a lot lot of questions around those use cases.

[12:06:17] System audio: Right.

[12:06:18] System audio (Ivan Filippov): Right.

[12:06:21] Microphone: So yeah.

[12:06:25] System audio (Ivan Filippov): Good to me. Yeah. I'll I'll I'll prepare some stuff and maybe I'll send you some of my questions over tomorrow so that you can consolidate with yours so we're not sitting there waiting for our own question to to come up.

[12:06:38] Microphone: Yeah. Yeah.

[12:06:40] System audio (Ivan Filippov): But, yeah, otherwise, that was sounds good to me.

[12:06:44] Microphone: Perfect. Sounds good.

[12:06:47] System audio (Ivan Filippov): Cool.

[12:06:48] System audio (Ivan Filippov): And then my final end goal for SOAR would be to publish DFO a team site and the API on some dev URLs.

[12:07:03] System audio (Ivan Filippov): Just so that the team can play around with the with the API side as well.

[12:07:08] Microphone: K.

[12:07:10] System audio (Ivan Filippov): I'll show you the CMS side as well.

[12:07:11] Microphone: The CMS side. Yep.

[12:07:13] System audio (Ivan Filippov): Yeah. I don't know if I'll get that done.

[12:07:17] System audio (Ivan Filippov): Soonish or not.

[12:07:18] System audio (Ivan Filippov): But I... That's sort of my goal for it.

[12:07:19] Microphone: Perfect.

[12:07:22] System audio (Ivan Filippov): And... Yeah. And you said that I'm okay with... I saw that you added a a few domains to Cloudflare.

[12:07:31] Microphone: Yes.

[12:07:32] Microphone: Yep. Yeah.

[12:07:33] System audio (Ivan Filippov): You're okay with going live with those placeholders?

[12:07:35] Microphone: Yep. Yeah. Yeah. If you can go with live with those, and then link them back to the DFO and to the team sites.

[12:07:44] System audio (Ivan Filippov): Yep.

[12:07:45] Microphone: I don't think... Know how much domain juice it'll get it, but anything's better than nothing, I suppose.

[12:07:54] System audio (Ivan Filippov): Your

[12:07:52] Microphone: So let's just

[12:07:54] System audio (Ivan Filippov): you're you're probably right.

[12:07:58] System audio (Ivan Filippov): Yeah. You're probably right.

[12:08:00] System audio (Ivan Filippov): But you're... You... You're probably right both ways.

[12:08:02] System audio (Ivan Filippov): I don't think it's gonna do much, but it can't hurt.

[12:08:03] Microphone: Yeah.

[12:08:06] Microphone: You can just make sure there's, like, a site map or something in there.

[12:08:08] System audio (Ivan Filippov): Mhmm.

[12:08:09] Microphone: With one page, or I guess Google will just crawl it and see there's one page. But

[12:08:14] System audio (Ivan Filippov): Yeah. Google Google will will crawl that and get that figured out.

[12:08:20] Microphone: Yeah.

[12:08:23] Microphone: Yep. That's it for me.

[12:08:24] System audio (Ivan Filippov): Cool.

[12:08:27] System audio (Ivan Filippov): Awesome, pal. Well, you have a a good rest of day. We will chat soon.

[12:08:31] Microphone: Alright. Talk to you later. Bye.

[12:08:33] System audio (Ivan Filippov): Bye.

<!-- granola:end -->

## Follow-up

