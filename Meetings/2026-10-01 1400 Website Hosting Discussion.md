---
type: meeting
date: 2026-10-01
time: "14:00"
attendees: ["Mike Alexander", "Disrupt Dial Support", "support@tecwerks.ca"]
project: 
source: granola
granola_id: 2dc88878-9bfa-4036-ad55-dde2356432af
granola_url: https://notes.granola.ai/d/2dc88878-9bfa-4036-ad55-dde2356432af
granola_updated: 2026-10-02T13:06:24.130-06:00
updated: 2026-11-23
tags: [meeting]
---
# Website Hosting Discussion

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-10-01 14:00 · [open in Granola](https://notes.granola.ai/d/2dc88878-9bfa-4036-ad55-dde2356432af)
> **Attendees:** Mike Alexander (mike@40two.ca), Disrupt Dial Support (support@disruptdial.ca), support@tecwerks.ca

## Summary

### Their Setup and Context

- Shaun and Rick run Disrupt Dial / Tecwerks, hosting \~22 WordPress sites on AWS
  - Rick owns 7-8 of those sites
  - Currently: manual AWS installs, Debian VPS, Cloudflare in front
  - Biggest site: [neons.org](http://neons.org) (PHPBB, \~1.25M posts), charged \~$500/year
- Pain point: sites need babysitting now; security/maintenance burden has grown
  - Most sites in “Cloudflare under attack mode” and left there
  - Client cost sensitivity: hard to justify tripling from \~$200/year
- Mix of clients: construction, accounting, construction-adjacent
  - One client mid-rebuild with a new domain, creating DNS/redirect complexity (16 domains in Cloudflare)

### Cloudways Demo and Fit

- Recommended Cloudways (owned by DigitalOcean) as managed WordPress host
  - Toronto data center available for Canadian hosting
  - Example server: 4GB RAM, 80GB disk, \~$55/month
  - One MariaDB instance shared across all apps on a VPS (not per-site instances)
- Key features shown:
  - App deployment: PHP, Laravel, WordPress, WooCommerce options
  - Staging management: pull from staging to prod like a Git deploy
  - PHP version control per application; minor versions auto-update, major versions manual
  - Built-in database manager (phpMyAdmin-style, homegrown fork)
  - Analytics and real-time logs at server and app level
- Scaling notes:
  - Vertical scale up is easy; scale down requires cloning to a lower-resource server
  - MariaDB upgrades affect all sites on the VPS simultaneously
- External DB (AWS RDS) possible but would need to be kludged; Cloudways manages the whole stack more cleanly
- Shaun’s take: comparable to Plesk/VPS manager combo, but more abstracted and user-friendly
  - Cloudways restricts root access; support will run commands on request

### ManageWP for Plugin and Backup Management

- ManageWP recommended for WordPress fleet management
  - Unlimited plan: \~$110/month US
  - À la carte add-ons: backups \~$1.40/site/month
- Key features: scheduled plugin/theme updates, safe-update screenshots before and after, mass push for urgent vulnerabilities, uptime and SEO monitoring
- Shaun’s current backup approach: cron job at 4am, AWS CLI S3 PUT with rsync, 15-day versioning, \~$5/month
- Free self-hosted alternative: MainWP ([mainwp.com](http://mainwp.com)), no backups included
- ManageWP’s value for Mike: covers sites he manages but doesn’t host

### Potential Work Together and Next Steps

- Cloudways referral link sent via Teams chat; Mike to follow up by email with the link ($50 credit for signup)
- Shaun and Rick will evaluate Cloudways directly; Mike available to help with initial setup
- Elementor Pro: Mike has a legacy site license (1,000 seats) and can resell at a good price
- FreeSwitch portal opportunity flagged by Shaun
  - Needs a front-end developer to build a multi-tenant telephony management portal
  - Currently all CLI/bash; wants a GUI to write configs and let Rick deploy/manage sites independently
  - Leaning toward Go or Rust; FreeSwitch is LUA/XML-driven with Python scripting support
  - Mike to look into FreeSwitch; has Asterisk background (10-12 years ago)
  - Note: Asterisk/Sangoma reportedly being acquired by MagicJack’s private equity owner
- WordPress and Shopify development available if clients need new builds or WooCommerce migrations
- In-person meetup proposed for when Shaun is next in Edmonton (\~3 weeks)

### Next Steps

- **Email Cloudways referral link to Shaun** (Mike)

  Link was dropped in Teams chat but Shaun can't retrieve it from there.
- **Review FreeSwitch and assess portal feasibility** (Mike)

  Shaun needs a front-end to manage multi-tenant telephony configs; Mike has Asterisk background but not FreeSwitch.

## My notes

_None_

## Transcript

[13:59:31] Microphone: Hello, good afternoon.

[13:59:43] System audio (Shaun Unverified): You unmuted now?

[13:59:45] Microphone: Is it me? Hmm.

[13:59:47] System audio (Shaun Unverified): No.

[13:59:50] System audio (Shaun Unverified): Are you there?

[13:59:51] Microphone: Testing, testing.

[13:59:55] Microphone: Hmm, Teams says I am speaking.

[14:00:00] Microphone: Maybe it's—

[14:00:03] System audio (Shaun Unverified): Maybe it's me.

[14:00:07] Microphone: Testing, testing.

[14:00:09] Microphone: Testing.

[14:00:12] Microphone: Hmm.

[14:00:15] Microphone: Testing, testing.

[14:00:20] Microphone: Testing, testing.

[14:00:24] Microphone: Testing, testing. Hmm.

[14:00:30] Microphone: Testing, testing.

[14:00:36] Microphone: Testing, testing.

[14:00:42] Microphone: Test.

[14:00:44] Microphone: Test.

[14:00:47] Microphone: Testing, testing.

[14:00:51] Microphone: Testing, testing.

[14:00:55] Microphone: This is a test of the testing system.

[14:00:59] Microphone: Hmm.

[14:01:07] Microphone: Odd.

[14:01:27] Microphone: Testing, testing.

[14:01:32] System audio: Testing, testing.

[14:01:37] Microphone: Oh, Sean, can you hear me now?

[14:01:40] System audio (Shaun Unverified): I can

[14:01:41] System audio (Shaun Unverified): hear you, but this is not working.

[14:01:43] Microphone: Oh, I can, I can hear you now. Yep.

[14:01:44] System audio (Shaun Unverified): Okay.

[14:01:45] System audio (Shaun Unverified): Okay. And you know, okay.

[14:01:46] Microphone: Yeah, there we go.

[14:01:47] System audio (Shaun Unverified): That was weird.

[14:01:48] Microphone: The joys of Teams.

[14:01:48] System audio (Shaun Unverified): Brand new AirPods, never used them before, so

[14:01:53] Microphone: They're wonderful though. They're wonderful. They're, they're amazing when they work.

[14:01:56] System audio (Shaun Unverified): They

[14:01:56] System audio (Shaun Unverified): seem to be when they want to work.

[14:01:58] Microphone: Yeah.

[14:01:59] Microphone: Is it a Mac or PC you're connecting them to?

[14:02:01] System audio (Shaun Unverified): I'm on my iPad.

[14:02:02] Microphone: Oh, okay. Yeah, they should be pretty seamless. I run most of my meetings off an iPad as well when I'm out of the office, so it—

[14:02:10] System audio (Shaun Unverified): It

[14:02:11] System audio (Shaun Unverified): was just weird because I had unmuted, but you couldn't hear me. And then I turned the camera on and suddenly you could hear me. So, oh.

[14:02:18] Microphone: Computers.

[14:02:18] System audio (Shaun Unverified): It's a little bit of an older iOS and there's some quirks, so.

[14:02:20] Microphone: Yeah.

[14:02:24] Microphone: Yeah, that's fair.

[14:02:27] Microphone: Well, hey, it's nice to meet you. Sorry, first of all, I just want to apologize for my tardiness.

[14:02:29] System audio: Yes.

[14:02:35] Microphone: On email responses. I'm normally not I'm pretty good at getting back to people, but I've been fighting a chest infection for about 2 months now that's kind of kicked my butt. And so I've, yeah.

[14:02:46] System audio (Shaun Unverified): No, it's all good.

[14:02:50] Microphone: I've, uh, I got most of it handled. I got a, I got a, some pulmonary function tests to run through and then I can hopefully just don't feel like I have an elephant sitting on my chest anymore. Uh, so.

[14:03:01] System audio (Shaun Unverified): Right.

[14:03:04] Microphone: But yeah, I just wanted to say apologies for that.

[14:03:09] Microphone: Is, uh, is— what was his name again? The other.

[14:03:13] System audio (Shaun Unverified): It's,

[14:03:13] System audio (Shaun Unverified): it's Rick, and I don't know what he's up to today. I haven't talked to him yet. Let me just call him real fast over here.

[14:03:15] Microphone: Rick? Okay.

[14:03:22] Microphone: Sounds good.

[14:03:32] System audio (Shaun Unverified): You're coming? Okay.

[14:03:57] System audio: Okay.

[14:04:02] Microphone: Awesome.

[14:04:02] System audio (Shaun Unverified): He says he's coming.

[14:04:04] Microphone: Awesome.

[14:04:06] Microphone: Sounds good. Hopefully no more audio issues. So how's your week treating you?

[14:04:11] System audio (Shaun Unverified): Uh, well, yesterday was my go to Edmonton day, so it's— I'm a little sluggish today because it's basically 12 hours of driving and shopping. So, well, we live up about By Smokey Lake, so we we only go into this city. Well, I try and only go into the city once every three weeks, but I mean there's always extra stuff in between. But that's our major like a. Appointments and groceries and run around. So, and there's the man.

[14:04:19] Microphone: Oh wow.

[14:04:23] Microphone: Oh, gotcha.

[14:04:36] Microphone: Oh, fair.

[14:04:38] Microphone: Gotcha.

[14:04:40] Microphone: Hey, Rick, nice to meet you.

[14:04:42] System audio (Rick Unverified): Same

[14:04:43] System audio (Rick Unverified): here.

[14:04:45] Microphone: Well,

[14:04:45] System audio (Rick Unverified): All right.

[14:04:48] Microphone: So what are we chatting about? Web hosting, the most fun and exciting and most misunderstood technology besides fax machines.

[14:04:55] System audio (Shaun Unverified): You know, it used to be a pretty straightforward thing until the boom of AI, and suddenly we had to worry about our machines crashing overnight, like

[14:05:10] Microphone: Yeah, yeah, the amount of websites recently that have just gotten hit by crawlers.

[14:05:17] Microphone: Random AI crawlers coming up.

[14:05:20] Microphone: It's interesting. It's a different world now.

[14:05:25] Microphone: I don't know. I still do it. I still like it. I'm weird. So I, yeah.

[14:05:29] System audio (Rick Unverified): Well, I've been doing it for since 2002, uh, if you remember when, uh, CompuSmart first launched Interbon as a dial-up.

[14:05:41] Microphone: Mm-hmm.

[14:05:42] System audio (Rick Unverified): They moved into the CFRN building shortly after that.

[14:05:47] System audio (Rick Unverified): And I dropped a server in there, and that's where I was

[14:05:51] System audio (Shaun Unverified): getting

[14:05:52] System audio (Rick Unverified): my pipe for

[14:05:53] System audio (Shaun Unverified): a few years.

[14:05:54] System audio (Shaun Unverified): And then we trucked it over to Terabyte for a while.

[14:05:58] System audio (Shaun Unverified): And then I went to work for ThinkTel.

[14:06:02] Microphone: Oh, okay.

[14:06:03] System audio (Shaun Unverified): And so I was running the data center there. So I just brought the equipment into there. And then I don't know if you know Steven Olson or not.

[14:06:12] System audio (Shaun Unverified): But he's like, why don't you just put your stuff in AWS? And I'm like,

[14:06:17] System audio (Rick Unverified): new things, okay.

[14:06:19] System audio (Shaun Unverified): In 2012, I started using AWS and never

[14:06:22] System audio (Rick Unverified): looked back.

[14:06:22] Microphone: Oh, fair.

[14:06:24] Microphone: Yeah.

[14:06:25] System audio (Rick Unverified): And I have,

[14:06:26] System audio (Rick Unverified): I

[14:06:26] System audio (Rick Unverified): have no history.

[14:06:27] Microphone: Okay.

[14:06:28] System audio (Rick Unverified): My history is with him.

[14:06:31] Microphone: Fair, fair.

[14:06:33] Microphone: Well, all good. My background, yeah, I kind of was doing the web worlds and multimedia.

[14:06:40] Microphone: Since about 2000, I've been kind of always hosting websites for friends, family, various businesses since then. Recently, I guess 7 years ago, I started working for a large media company. I'm not sure if any of you guys are Oilers fans or hockey fans, but oilernation.com or dailyfaceoff.com or hockeyfights.com. I do the websites for those guys. So we do, we do right now, we're doing about 2 million page views a day. So some big traffic, some fun challenges with that. And on the side, I Also just help people run websites and keep them up to date and managed and maintained. So I use a couple tools to keep plugins up to date with the advent of AI.

[14:07:15] System audio (Shaun Unverified): Well, there you go.

[14:07:40] Microphone: AI and how fast security issues are happening.

[14:07:47] Microphone: A little bit more work lately. I'm just kind of keeping websites up to date on a daily basis versus a weekly basis. But yeah, that's, uh,

[14:07:54] System audio (Shaun Unverified): Yeah,

[14:07:55] System audio (Shaun Unverified): the real turning point is when everybody just kind of started pushing towards CMS. Like when I was doing this around, you know, '08, '09, '10, that kind of thing. And it was like there was Drupal and there was Joomla and WordPress and all of them, they were kind of like vying for who's going to be the thing. And while we know who turned out to be the thing, And now it's nobody builds a website anymore. It's, uh, it, it, it's the Kleenex of the web. It's just everybody assumes WordPress Is how you make a website. I'm like, yeah, okay, well, sure. And then they plug 50 plugins into it and go, why is it so slow? It won't respond. And I'm looking, I'm like, well, you killed your website like, oh, I don't know, 10 times yesterday.

[14:08:17] Microphone: Mm-hmm.

[14:08:24] Microphone: Page builders and yeah.

[14:08:27] Microphone: Yep.

[14:08:51] Microphone: No, I gotcha. Yeah, I, uh, one of my, uh, my, my, my stepmom.

[14:08:57] Microphone: They, they still— they're an older graphic design company that also started doing websites lately, and I've kind of been pushing them to, to get out of it and go, hey, like, the websites you're building are They're heavy. They require a lot of oomph to even perform properly.

[14:09:15] System audio (Shaun Unverified): Yeah.

[14:09:16] Microphone: We got to get away from that.

[14:09:17] System audio (Shaun Unverified): So I mean, I, at one point in the heyday, I mean, I probably had closer to 200 sites when that was really my bread and butter. I was, I was working for the government. I was in the Alberta government for quite a long time and I got my wife in there and she stayed and I didn't. Wasn't my thing.

[14:09:34] Microphone: Hmm.

[14:09:40] System audio (Shaun Unverified): I have a rough edge, let's say, and that doesn't go along with politics very well.

[14:09:48] Microphone: You say, say what's on your mind.

[14:09:48] System audio (Shaun Unverified): And, uh, yeah, well, so I got in on this when we were developing MileNet, which was a municipal affairs portal to all of the municipalities. So it started as an assessment reporting function and it grew to be like all the statistics and fire reporting and all sorts of things. Basically the whole portal, how the Upload all the XML to the government, and my job was the gatekeeper. So not only did I hold on to all the legal agreements, but they were right. Oh God, they wrote the thing in cold. Fusion. It probably still is in ColdFusion too.

[14:10:29] System audio (Shaun Unverified): Uh, I was all the UAT, so it was like, here's test, we rolled this stuff out, and I'm like, okay, I'm gonna go get a bagel, I'm gonna come back and I'm gonna break your site 50 different ways before lunch. Like no problem. Like all the way, usually it's just like put too many characters in the field or, you

[14:10:48] System audio (Rick Unverified): know, they had

[14:10:49] System audio (Shaun Unverified): no error handling at all.

[14:10:51] System audio (Rick Unverified): Fujitsu was

[14:10:52] System audio (Shaun Unverified): programming it. Just, yeah. So I did that for like

[14:10:55] System audio (Rick Unverified): 5 or 6 years

[14:10:56] System audio (Shaun Unverified): and then I

[14:10:57] System audio (Rick Unverified): had to get out. Actually,

[14:10:59] System audio (Shaun Unverified): we went and opened a gaming cafe after that and somehow that was less stressful.

[14:11:01] Microphone: Oh, cool.

[14:11:06] System audio (Rick Unverified): But now I'm

[14:11:08] System audio (Shaun Unverified): down to like, I just do WCL here and I've

[14:11:14] System audio (Rick Unverified): got

[14:11:14] System audio (Shaun Unverified): 22 sites and like I say, like Rick has 7 or 8 of them and they're, they're all WordPress sites. So it was fine when it was, okay, spin up a Debian instance, put Cloudflare in front of it.

[14:11:16] Microphone: Yep.

[14:11:29] Microphone: Mm-hmm.

[14:11:30] System audio (Shaun Unverified): And people upload their websites and just forgot about them and they just paid for— so I mean, it wasn't really a financially or labor-intensive thing. But it's become one of those

[14:11:44] System audio (Rick Unverified): where it has

[14:11:45] System audio (Shaun Unverified): to be babysat. So most of it's just with Cloudflare, just kind of turned on, we're under attack mode and just left it.

[14:11:33] Microphone: Yep.

[14:11:52] Microphone: Mm-hmm.

[14:11:54] Microphone: Yeah.

[14:11:54] System audio (Shaun Unverified): The biggest website I run is actually neons.org for the

[14:11:59] System audio (Rick Unverified): car, and in its heyday,

[14:12:01] System audio (Shaun Unverified): like, oh yeah, we got hit all day every day when bandwidth was

[14:12:06] System audio (Rick Unverified): still expensive

[14:12:07] System audio (Shaun Unverified): now. The—

[14:12:08] System audio (Rick Unverified): we'd sold the

[14:12:09] System audio (Shaun Unverified): domain to one of the parts suppliers who somehow still sees value in keeping it up.

[14:11:59] Microphone: Oh.

[14:12:06] Microphone: Hmm.

[14:12:17] System audio (Shaun Unverified): I mean, I'm charging him like $500 a year and it's just running PHPBB, but I mean, it's got a million, million and a quarter posts. on it. And I took it from a system that took 60 seconds to create a post to— you can

[14:12:36] System audio (Rick Unverified): now search the entire

[14:12:38] System audio (Shaun Unverified): million-post

[14:12:39] System audio (Rick Unverified): database for

[14:12:40] System audio (Shaun Unverified): a keyword in 2 seconds.

[14:12:41] Microphone: Nice.

[14:12:43] System audio (Shaun Unverified): So, you know,

[14:12:44] System audio (Rick Unverified): they were really

[14:12:45] System audio (Shaun Unverified): happy with that, but yeah, it's kind of dead now. So.

[14:12:43] Microphone: Wow.

[14:12:49] System audio (Shaun Unverified): And we got a mix of, there's like a construction guy, there's an accounting firm.

[14:12:57] System audio (Shaun Unverified): There's another construction adjacent company.

[14:13:03] System audio (Shaun Unverified): But yeah, there's another construction adjacent company. It's— that's mostly what's on there. So some of these guys are looking at rebuilding their sites. Some of them are,

[14:13:14] System audio (Rick Unverified): oh, Like the

[14:13:16] System audio (Shaun Unverified): one in WR. Oh my God, that one is so old.

[14:13:19] System audio (Shaun Unverified): But that's kind of what we're looking at. The biggest issue is we recognize what needs to be done in terms of maintenance and security.

[14:13:32] System audio (Shaun Unverified): It's a little bit of a harder sell to our clients to turn around and say, we're taking you from something that costs maybe $200 a year to triple So that's where

[14:13:46] System audio (Rick Unverified): some of

[14:13:46] System audio (Shaun Unverified): the hesitation on our side comes from.

[14:13:50] System audio (Rick Unverified): I mean, we've been

[14:13:51] System audio (Shaun Unverified): looking at a couple of different solutions, but

[14:13:54] System audio (Rick Unverified): there's what it says on the can.

[14:13:57] System audio (Shaun Unverified): And then what are we really getting when we open the can? We don't— we kind of have to take a leap of faith with something in order to figure that out. So that's where we start. With the recommendations first, say, you know, hey, friend says go here, whatever. And, and so that, that, that's kind of why we're here. So, so I guess kind of show us what we can control and how we sell it and then what we're getting for the dollar and then we'll go from there.

[14:14:07] Microphone: There.

[14:14:19] Microphone: Cool.

[14:14:20] Microphone: Cool.

[14:14:29] Microphone: Sure.

[14:14:31] Microphone: Yeah.

[14:14:33] Microphone: So yeah, what I was, what I was recommending on our email is just the use of Cloudways. So it is a managed managed host, web host, where you can have WordPress instances. You can have Joomla if you want. You can have WordPress with WooCommerce installed. You can, you can do a whole bunch of things. Cloudways was recently purchased by DigitalOcean, and most of their servers are still provisioned in DigitalOcean. So DigitalOcean has data centers in Toronto and San Francisco are the closest ones to us. That's normally where I host. If you, if you need Canada, then you would go into Toronto. And yeah, it's just if you guys just end up with your own server.

[14:15:14] System audio (Shaun Unverified): Okay.

[14:15:28] Microphone: I gotta be honest, I'm struggling with it mainly because it's easy. The web hosting is easy. If you guys say, Mike, I want you to take over this and invoice everyone and just kind of drive it, I can.

[14:15:46] Microphone: But they take care of everything. They take care of all the server management.

[14:15:51] Microphone: From like a Ubuntu perspective.

[14:15:55] Microphone: And they, that's where they draw the line.

[14:16:01] System audio (Shaun Unverified): I guess

[14:16:01] System audio (Shaun Unverified): the first question would be is what, what's the value add-on between us going directly to them and pushing it through you as an intermediary?

[14:16:01] Microphone: So if you, if you would, yeah.

[14:16:12] Microphone: Probably just comfortableness with Cloudways. I have 5 or 10 servers with them and across a couple different accounts, and I understand how their support works, but yeah. You're probably not going to get a huge amount of value by going through me if you didn't want. You can still host it. Cloudways makes it really easy. I'll show you the portal.

[14:16:34] System audio: Okay.

[14:16:37] Microphone: This is one of the smaller ones, but it had the Toronto data center in there. So you can kind of see there's one server.

[14:16:48] Microphone: Pretty light from a scaling perspective, currently at 4 gigs of RAM, $55 a month.

[14:16:58] Microphone: 80 gigs of disk space, and it just kind of trucks along. You can do vertical scaling anytime you want.

[14:17:09] Microphone: You know, you're looking to add a site or 2, you can scale it up. Scaling down is tougher. You have to clone it.

[14:17:15] Microphone: And clone it to a lower-resourced server. So if you're slowly decreasing your, your, the amount of sites you're hosting. Just keep that in mind. But again, $50 a month is kind of, kind of tough to argue with.

[14:17:35] Microphone: They do a good job about it. If I want to, you can see kind of what applications are hosted here.

[14:17:42] Microphone: I'll just click on Applications. Let's say I want to add an application.

[14:17:50] Microphone: And go here.

[14:17:53] Microphone: And you can choose what kind of applications you want, whether it's just raw PHP, Laravel if you want.

[14:18:03] Microphone: Which PHP version it's going to be running on, and they have some custom NGINX setups that they've been pushing pretty hard. So, and then just boots up. If you then need to manage an application, you can SSH into it. You can Get full.

[14:18:30] Microphone: Yeah, SFTP if you need, you get some pretty solid staging management as well. So let's say you wanted to spin out a new website for someone.

[14:18:41] Microphone: But don't want to necessarily go through the cumbersome cloning from the staging back over to prod, they have a nice little staging management where you can actually You just have a staging application and then kind of like a Git, you just pull from the staging over to the prod and it deploys it nicely.

[14:19:04] System audio (Shaun Unverified): So

[14:19:04] System audio (Shaun Unverified): would you say that this is pretty similar to like a cPanel or Plesk setup, but it's just, it's got a VPS manager in front of it?

[14:19:04] Microphone: Do you mean, yeah.

[14:19:14] Microphone: I would say it's better than— God, I have a hate on for cPanel. I'll temper myself.

[14:19:19] System audio (Shaun Unverified): I've never actually used cPanel. I, I was using Plesk from

[14:19:21] Microphone: It Okay.

[14:19:26] Microphone: Yeah.

[14:19:28] System audio (Shaun Unverified): Probably about, well, from the beginning of 2002 until about 2010. I, and I really liked Plesk, but it was more, the only reason I got along with it was, and I forget the difference, developer's name, but he had left Plesk like during the buyout or whatever, but he was still writing modules and doing a fork of his own updates on the side.

[14:19:34] Microphone: Yeah.

[14:19:52] Microphone: Oh, cool.

[14:19:54] System audio (Shaun Unverified): It was Art, Art something. And then that's what made Plesk really tolerable because then it was, it was kept more up to date. But Plesk had come out with their Virtuoso product.

[14:19:59] Microphone: Mm-hmm.

[14:20:07] System audio (Shaun Unverified): Which was basically a virtual machine that I had a demo of it, but never really got into. But I guess that, that's what I would say, that this is what this looks like, is there you having like that, a VPS product that you can then run multiple control panels as opposed to just buying one server and only be giving that control panel.

[14:20:16] Microphone: Yeah.

[14:20:21] Microphone: Drill into.

[14:20:27] Microphone: Yeah, yeah, I would say that's a good description.

[14:20:32] Microphone: They do a good job about giving you analytics and logs.

[14:20:39] Microphone: It does, and they'll go and query in real time what's going on on the application as well as on the server side as well. It helps with when you're trying to troubleshoot, you know, what's getting crawled and why and from where for someone who doesn't have Cloudflare. But honestly, like, you guys should probably just move everything here.

[14:21:03] Microphone: Spin up your own server or 2, and the other thing you could try out.

[14:21:09] Microphone: If you're having trouble keeping these sites up to date.

[14:21:12] Microphone: Is.

[14:21:15] Microphone: I use ManageWP.

[14:21:18] Microphone: Um, this is kind of a, uh, WordPress manager. I'm not sure if you guys have seen that, seen something like this. Yeah, yeah.

[14:21:26] System audio (Shaun Unverified): Yeah, kind of like Jetpack.

[14:21:30] Microphone: Yeah.

[14:21:31] Microphone: I like this better because it also includes backups.

[14:21:34] System audio: Okay.

[14:21:35] Microphone: Which I'm a, again, traditional IT guy. I like backups. So let's say I'm gonna pick on this site. It includes backups so I can in real time see backups that have happened recently. And I want to restore it, I can. You can just click Restore Backup and it pushes it directly to the site using the plugin that sits on the site.

[14:21:59] Microphone: You can schedule theme updates. Oh, go ahead.

[14:22:00] System audio (Shaun Unverified): Right.

[14:22:02] System audio (Shaun Unverified): You, you might laugh at this, but I believe for something like that, the simplest is the best. My backups are actually a cron job that runs at 4 o'clock every morning. Calls the AWS CLI and it uses S3 PUT with an rsync and it just copies the entire website.

[14:22:15] Microphone: Oh.

[14:22:17] Microphone: Yeah.

[14:22:24] System audio (Shaun Unverified): S3 and S3 maintains 15 days of versioning and that's it. I mean, it costs me like $5 a month.

[14:22:30] Microphone: I, yeah, I, I went with this one because there's a couple sites that I maintain and support that I don't host.

[14:22:39] Microphone: Um, so that's why I like it because I can still get backups of it and it works pretty well.

[14:22:45] System audio (Shaun Unverified): Yeah.

[14:22:47] Microphone: Does scheduled plugin management. So every day at midnight does a make sure WordPress is up to date, make sure the plugin's up to date, make sure then the plugins came back Online with this safe update, so it'll take a screenshot of the site beforehand and a screenshot afterwards, and make sure that from a visual representation. It looks good. It won't work with Cloudflare under attack sites because all you'll do is get the Cloudflare— yeah, but it does a pretty good job. Um, it's got other, other plugins, add-ons. So you got uptime monitoring.

[14:23:18] System audio (Shaun Unverified): The

[14:23:19] System audio (Shaun Unverified): bot thing. Yeah.

[14:23:30] Microphone: SEO ranking monitoring.

[14:23:33] Microphone: Oh, okay.

[14:23:34] System audio (Rick Unverified): So with the backups and the— or

[14:23:36] System audio (Shaun Unverified): sorry, not the

[14:23:36] System audio (Rick Unverified): backups, with the updating of the themes

[14:23:39] System audio (Shaun Unverified): and the plugins and all that, what would be the difference in this manager versus having just auto updates enabled in the main site?

[14:23:47] Microphone: Um, I haven't seen that for themes, but I normally do.

[14:23:52] Microphone: Um, I do normally have enable auto updates set.

[14:23:55] Microphone: Um, but there are some times where a new vulnerability comes out and it's pretty easy to just go and click all the sites and A mass push and just say, here's an ad hoc rather than sign into.

[14:24:05] System audio (Shaun Unverified): It's

[14:24:06] System audio (Shaun Unverified): just a mass push. Yeah.

[14:24:12] Microphone: 20, 30 sites, I can just, hey, a new version of Elementor came out and it's got a, 'cause the old one had a pretty serious vulnerability that was disclosed.

[14:24:14] System audio (Shaun Unverified): Yeah.

[14:24:22] Microphone: Update now, um, and does a really good job of doing the backup first. So yeah.

[14:24:30] System audio (Shaun Unverified): Yeah, what day of the week do we not get a bloody vulnerability?

[14:24:32] Microphone: I know.

[14:24:34] System audio (Shaun Unverified): Today it's Citrix, Citrix NetScaler appliances. Oops.

[14:24:34] Microphone: It's, it, yeah.

[14:24:37] Microphone: Yeah.

[14:24:39] Microphone: Yeah.

[14:24:41] Microphone: Yeah, so I don't know.

[14:24:44] System audio (Shaun Unverified): And

[14:24:44] System audio (Shaun Unverified): the other one falls out. Jesus.

[14:24:45] Microphone: I, I, uh, I've been pondering the, uh, the over-the-ear AirPods because I got the, I got AirPods 2 and I'm just kind of like

[14:24:56] System audio (Shaun Unverified): Well, I mean,

[14:24:57] System audio (Shaun Unverified): I got Sennheisers for that. I'll just wear them any day of the week.

[14:25:00] Microphone: Yeah.

[14:25:01] Microphone: Yeah.

[14:25:02] Microphone: Yeah.

[14:25:03] Microphone: Anyway, yeah, like I can, I can do this web hosting stuff for you guys. I can, I can help. I'm just— this is the tools I use.

[14:25:11] Microphone: It doesn't take much for me to do it. If you guys want help, I can take these on and we can come to a financial solution, or if you want to do it yourself.

[14:25:23] Microphone: Like I said, I take maybe half hour a day, make sure there's no updates and continue trucking.

[14:25:29] System audio (Shaun Unverified): Yeah.

[14:25:31] System audio (Shaun Unverified): I think it would be valuable in there to maybe get a hand with the initial setup and seeing if we've missed anything because you're familiar with the product. But as you say, unless there was something that You really can do that. We can't do it. Why have an intermediary, right?

[14:25:39] Microphone: Yeah.

[14:25:47] Microphone: Yeah.

[14:25:49] Microphone: Yeah.

[14:25:49] System audio (Shaun Unverified): Just being honest about it.

[14:25:50] Microphone: Yeah, I know. I, that's, I'm like, here, here's what I use. Like I, I, uh, I, I, there are some people who are all secretive. Um, that's not my style. I'm, I'll share knowledge freely. So yeah, if you guys need help setting something up, I'm here to help. I think it works well from a web host.

[14:26:11] Microphone: Time perspective. I don't spend a lot of time on the server or the, the apps these days. I have a site license I'm legacied in for Elementor Pro, so I have like 1,000 licenses. I'm not sure how many people with WordPress you have on it. If you— I can resell that to you at a really good price because I, uh, I locked that in.

[14:26:23] System audio (Rick Unverified): Okay.

[14:26:32] Microphone: Before they, uh, they got rid of that.

[14:26:35] Microphone: Um, yeah.

[14:26:38] System audio (Shaun Unverified): Yeah, most of

[14:26:39] System audio (Shaun Unverified): them are pretty straightforward. We did— we have one person who builds WordPress stuff for us.

[14:26:48] System audio (Shaun Unverified): But the biggest site that was using it, they decided to move away with it. And another local firm is in the process of rebuilding it and they're, they're totally managing it. So we're just like, okay, we don't know what to expect out of it. They just came back and said, hey, we bought another domain. We want you to switch all the web and email to this.

[14:26:59] Microphone: Yeah.

[14:27:07] System audio (Shaun Unverified): Do you really? Do you actually know what that means? Like, you know, it's like, okay, here's 12 questions that now need to be answered in order.

[14:27:10] Microphone: Yeah.

[14:27:18] Microphone: I guess.

[14:27:18] System audio (Shaun Unverified): Before you just go, hey, this is a cool idea, right?

[14:27:20] Microphone: Yeah, really? Or just rebuild it with Cloudflare redirect rules, I guess. Like, oh God, that would be painful.

[14:27:28] System audio (Shaun Unverified): I have 16 domains for them that I'm doing that with Cloudflare right now.

[14:27:36] Microphone: Ouch.

[14:27:36] System audio (Shaun Unverified): Uh, yeah.

[14:27:38] Microphone: There.

[14:27:39] System audio (Shaun Unverified): It's like, yeah.

[14:27:44] System audio (Shaun Unverified): So more of the Cloudways thing than just because of all the integrations with deploying the apps and that versus like what we do with AWS right now, because that's literally just all manual, right? Like it's literally WPS. get wordpress.org/latest-tgz, like unpack it, give it database creds,

[14:28:02] System audio (Rick Unverified): and then install things by hand. So

[14:27:54] Microphone: Mm-hmm.

[14:28:03] Microphone: Yep.

[14:28:04] Microphone: And there's free ones. There's MainWP, I think it was called. Yeah, mainwp.com, which is effectively like if you're a self-hosting guy, You could self-host this WordPress management tool. It doesn't include backups, but like you said, you're, you're, you're, you're doing that with AWS CLI. You could just spin that up. You don't have to get ManageWP, the monthly cost for it.

[14:28:34] Microphone: You don't get backups, but you still— here, I'll share my screen.

[14:28:38] System audio (Shaun Unverified): What is the costing for

[14:28:40] System audio (Shaun Unverified): ManageWP roughly?

[14:28:40] Microphone: Uh, I think I'm on the unlimited plan, so it's $150 a month.

[14:28:49] Microphone: I want to see.

[14:28:50] System audio (Rick Unverified): I guess

[14:28:51] System audio (Shaun Unverified): I should not be lazy and just kind of pull this up on this big computer here in front of me.

[14:28:56] Microphone: $110.

[14:28:59] Microphone: $110 US, that's what it was. Yep.

[14:28:59] System audio (Shaun Unverified): Do they have, they have small or non-unlimited?

[14:29:05] Microphone: Yeah, yeah. So then each add-on has a cost. So let's say the backups is $1.40 a month per website.

[14:29:13] System audio (Shaun Unverified): Oh, it's all moduled. Okay.

[14:29:15] Microphone: Yeah, à la carte from there. So that's why, I don't know.

[14:29:19] Microphone: I like flat, I like predictable costs, and, uh,

[14:29:24] System audio (Shaun Unverified): Does Cloudways itself have a way to export? The databases, like, and it's a little clunkier than having actual

[14:29:34] System audio (Shaun Unverified): WordPress

[14:29:35] System audio (Shaun Unverified): exports, but if you back up the whole database, then

[14:29:35] Microphone: Yeah.

[14:29:37] Microphone: Yeah, yeah, you can, uh, so you can set it at a server level, you get backups.

[14:29:41] Microphone: Um, and then you can SFTP into them to, uh, to download the backup at a server level and then at an application level.

[14:29:51] Microphone: Um, you can set that up.

[14:29:55] Microphone: To back up a TGZ for just the one WordPress application or whatever you'd like. So you could just set up SFTP scripts and Back up the sites. They include it. It does take up more disk space, so then you, you're more likely to get into, uh, some vertical scaling needs, but

[14:30:02] System audio (Shaun Unverified): Okay.

[14:30:15] System audio (Shaun Unverified): Does Cloudways

[14:30:16] System audio (Shaun Unverified): support— well, I guess Cloudways wouldn't have to support it. I was going to say if we, like, if we chose to leave the databasing aspects on Amazon, But run the site out of DO, I mean, we could just point the database creds over there. But if you're launching a managed WordPress out of it, it— how does it connect? to the database? Does it expect it to be local, or do you have to kludge it?

[14:30:42] Microphone: Um, I think you'd have to clutch it. Yeah.

[14:30:46] System audio (Shaun Unverified): Okay.

[14:30:47] Microphone: I just let it manage the whole thing for me.

[14:30:52] Microphone: So it does a pretty good job of database management.

[14:30:54] System audio (Shaun Unverified): And is it MariaDB

[14:30:56] System audio (Shaun Unverified): or are they actually running MySQL?

[14:30:57] Microphone: No.

[14:30:59] Microphone: No, it's MariaDB.

[14:31:00] System audio (Shaun Unverified): Yeah, okay.

[14:31:01] Microphone: Yep.

[14:31:02] System audio (Shaun Unverified): Not that it really makes a difference, as I don't think— does WordPress even support Postgres, or is it only MySQL?

[14:31:09] Microphone: I think it's only MySQL or derivatives.

[14:31:13] Microphone: Yeah, I'm sure there's someone out there who's customized it to have support for it, but I, again, my goal with using the Cloudways one is as standardized as possible just for copy-pasting and support.

[14:31:25] System audio: Yeah.

[14:31:28] System audio (Shaun Unverified): Yeah, it's always been LAMP, right? Linux, Apache, MySQL, PHP. Everybody's like, PHP is dead. I'm like, yeah, I think a few million WordPress sites to disagree with you, but I hear a lot— like, knock on wood— I, I don't hear a lot about PHP exploits in the wild as much as you hear about, you know, anything else.

[14:31:30] Microphone: Yeah. Yeah.

[14:31:33] Microphone: Oh.

[14:31:35] Microphone: Uh, no.

[14:31:41] Microphone: Yeah.

[14:31:51] Microphone: Yeah.

[14:31:52] Microphone: Yeah.

[14:31:54] Microphone: Yeah.

[14:31:55] Microphone: So I don't.

[14:31:57] Microphone: Works well. Like I, I did.

[14:31:59] Microphone: To do PHP changes, let's say you have a new version comes out and you want to, you want to manage that. It's at a server level. You can just click on the server and settings and packages. I think it was under packages here.

[14:32:14] System audio (Rick Unverified): So

[14:32:15] System audio (Rick Unverified): do

[14:32:15] System audio (Shaun Unverified): you have to explicitly say that you want to upgrade those, or will they kind of have rolling upgrades?

[14:32:19] Microphone: Mm-hmm.

[14:32:22] Microphone: Uh, they'll do minor versions, uh, but this is, yeah, from 10.11 to 11.4. I think there'll, there'll come a time where they'll force you to do it, but I, I kind of just go in there once every quarter and do my due diligence and just make sure WordPress works with 11.4, and then I'd do that.

[14:32:40] System audio (Rick Unverified): Okay.

[14:32:41] Microphone: And then at the application level, you set your application settings.

[14:32:50] Microphone: Or did they change this for me? PHP version, there it is.

[14:32:56] System audio (Rick Unverified): So if you are

[14:32:57] System audio (Shaun Unverified): running one VPS, so let's say like we spin out a VPS with 16 gigs of memory and a giant disk or whatever, and then we throw 10 WordPress sites at it, is there 10 MariaDB instances then?

[14:32:57] Microphone: Yeah.

[14:33:12] Microphone: No, it's what?

[14:33:13] System audio (Shaun Unverified): Or is it, it's one instance and just you put all your databases into it?

[14:33:16] Microphone: Yeah, yeah, yeah, it, it does that.

[14:33:18] System audio (Shaun Unverified): Okay.

[14:33:20] System audio (Shaun Unverified): So if you're going to do an upgrade against MariaDB, you have to make sure that all of your sites are going to support that version then.

[14:33:25] Microphone: Yes.

[14:33:28] System audio (Shaun Unverified): Okay.

[14:33:29] System audio (Shaun Unverified): Is there a built-in ability to do phpMyAdmin?

[14:33:35] Microphone: Uh, yeah.

[14:33:38] Microphone: At the.

[14:33:41] Microphone: Ah, Database Manager. It's not phpMyAdmin, it's a different homegrown one that they did.

[14:33:49] Microphone: Popup blocker.

[14:33:53] Microphone: Launch.

[14:33:56] Microphone: Move that down there.

[14:33:59] Microphone: So it's, it's similar. I don't think it's actually phpMyAdmin, but it's pretty close.

[14:34:05] System audio (Rick Unverified): Yeah,

[14:34:06] System audio (Shaun Unverified): they probably forked it off at some point.

[14:34:06] Microphone: Yeah.

[14:34:09] Microphone: Yeah, so yeah.

[14:34:10] System audio (Shaun Unverified): There's a quick way to access database if you need to.

[14:34:12] Microphone: Exactly. Yeah, some plugin update didn't work and you just need to turn it off while you work back the version or something like that. Yeah.

[14:34:18] System audio (Shaun Unverified): Yeah, it's

[14:34:19] System audio (Shaun Unverified): literally that. It's to shut plugins off. You, you know where I'm going with this, or you go in and you, you cut the JSON on up, throw it into Notepad++ and then save an empty blurb.

[14:34:21] Microphone: All right.

[14:34:24] Microphone: Yeah, yeah, yeah, I've been there. Yeah.

[14:34:32] Microphone: Oh God.

[14:34:34] Microphone: Yeah.

[14:34:35] Microphone: Yeah, yeah. Or you're— yeah, someone loses access to the user accounts and deleted all the users, and then you have to add a new user in there. Yeah.

[14:34:43] System audio (Shaun Unverified): Yeah.

[14:34:44] Microphone: So yep, it been there.

[14:34:45] System audio (Shaun Unverified): Okay.

[14:34:48] Microphone: Yeah.

[14:34:48] System audio (Shaun Unverified): Do you have any kind of referral URL for Cloudways if we're going to sign up direct as something we can use?

[14:34:55] Microphone: Boy, do I. I'll do it from a different account. I'll send you a code and, uh, yeah, just everyone gets $50 and, uh, that's kind of the way the referral works. So I'll send it over.

[14:35:06] System audio (Shaun Unverified): Okay.

[14:35:09] Microphone: I have a couple different accounts that I've been asked to manage and take over. So it's just, yeah.

[14:35:17] System audio (Shaun Unverified): Yeah, we know how that goes.

[14:35:18] Microphone: Yeah.

[14:35:20] System audio (Shaun Unverified): Okay.

[14:35:20] Microphone: Yeah, if you guys need any help with anything, let me know.

[14:35:24] Microphone: It's all I do, sit in the web world all day now. So I just sold my, uh, my IT company, so I'm just kind of figuring out what's next. Yeah.

[14:35:32] System audio (Shaun Unverified): Oh.

[14:35:34] System audio (Shaun Unverified): So you still part of Fortwo or the—

[14:35:37] Microphone: 42 is my consulting company, but I just sold— last year I sold my IT company.

[14:35:45] Microphone: I just am tired of users for the moment, but then I got into web, but then I got into web. I don't know what I was thinking because some of the web users are— there's less power bars getting hit. Though, I have to say, with web work, there's just less people going, well, my computer doesn't work. Have you turned the power on? So yeah.

[14:36:06] System audio (Rick Unverified): Oui.

[14:36:07] System audio (Rick Unverified): Literally just had somebody with a power bar issue the other day.

[14:36:12] Microphone: I, I was talking to someone, they're like, Mike, why'd you leave IT? I'm like, do you have any idea how many times someone swears up and down their computer is dead and I crawl on Under their desk and the power bar was off because the vacuum, the cleaner bumped it with their vacuum. And I'm like, I'm into tens. If I'm at tens of something, Like 20 or 30 times, like, I gotta do something different. I can't keep just looking at people and go, power bar was off.

[14:36:13] System audio (Rick Unverified): It's funny you bring that up.

[14:36:42] System audio (Rick Unverified): I had a client plug a vacuum in and blow a breaker a couple days ago. So I'm like, I messaged him and I'm like, did you have a power outage?

[14:36:49] Microphone: Yeah.

[14:36:53] System audio (Rick Unverified): He's like, oh, did you see something? He's like, our vacuum tripped the breaker. I'm like, well, it also

[14:37:00] System audio (Shaun Unverified): took out your modem, your Pi, and your chatbots.

[14:37:02] Microphone: Oh.

[14:37:04] System audio (Shaun Unverified): Like, I'm going to take this opportunity to do a kernel upgrade. And then he shuts the breaker off again during the middle of the kernel upgrade. I'm like, buddy, You better hope that Pi comes back up because I'm not rebuilding it.

[14:37:04] Microphone: Yeah.

[14:37:14] Microphone: No.

[14:37:20] Microphone: Yeah, that's an expensive one.

[14:37:22] System audio (Shaun Unverified): So you're based in Edmonton though?

[14:37:23] Microphone: Yeah.

[14:37:27] Microphone: I am. Yep.

[14:37:29] System audio (Shaun Unverified): Okay.

[14:37:30] Microphone: Yep.

[14:37:30] Microphone: Yep.

[14:37:31] Microphone: Yeah, so if he has anything locally, let me know.

[14:37:35] Microphone: I'm around.

[14:37:37] Microphone: Yeah.

[14:37:38] System audio (Shaun Unverified): Okay.

[14:37:38] Microphone: I just dropped in chat the, uh, my referral link, so

[14:37:43] System audio: Oh.

[14:37:44] System audio (Shaun Unverified): Could you possibly just email that to me? Because I probably won't be

[14:37:51] System audio (Rick Unverified): able to get

[14:37:52] System audio (Shaun Unverified): it out of this Teams. Are you actively Developing WordPress sites if we had a client that wanted a site built.

[14:37:45] Microphone: Will do.

[14:37:48] Microphone: Yep.

[14:37:50] Microphone: No, that's fair. I will do that right now.

[14:38:01] Microphone: Sure.

[14:38:01] System audio (Shaun Unverified): Fixed.

[14:38:02] Microphone: Yeah, I, I have recently got myself into Shopify sites, a couple of e-commerce sites, like moving WooCommerce over to Shopify. So yeah, if someone needs help with that, I can do that. if someone needs WordPress development. I can do that. It's just looking for some new challenges, I guess. I'll just, just to be like looking for something, something fun and exciting. And the Shopify, the e-commerce is a new frontier for me. So I give that a go over the last couple of months.

[14:38:07] System audio (Shaun Unverified): Okay.

[14:38:24] System audio: Yeah.

[14:38:33] System audio (Shaun Unverified): How's

[14:38:33] System audio (Shaun Unverified): your programming background?

[14:38:35] Microphone: I, yeah, PowerShell, C#, C++, like a lot of the Windows side.

[14:38:47] Microphone: Has been my jam.

[14:38:51] Microphone: But I can figure most object-oriented programming out. It's just a time thing. So.

[14:38:58] Microphone: Yeah.

[14:38:58] System audio (Shaun Unverified): I am in the market for a front-end developer that can help me build a portal for my telephone company.

[14:39:07] Microphone: Oh.

[14:39:09] System audio (Shaun Unverified): So something that at the moment it's wide open. I have some thoughts leaning towards maybe Go or Rust. But historically everything I do is managed by me. So it's a lot of SSH and just bash scripts and a little bit of XML editing. Like I can spit up a whole new telephone client by launching a bash script with 4 arguments in it.

[14:39:09] Microphone: Okay.

[14:39:18] Microphone: Yep.

[14:39:30] Microphone: Yep.

[14:39:37] Microphone: Nice. I love it.

[14:39:38] System audio (Shaun Unverified): And coming back in 5 minutes and it's there. But I need— I'm moving more into a model of clustered multi-tenancy setups as opposed to one VPS per client, because now I'm in the boat of, yeah, when I have to go update 40 servers because of a vulnerability.

[14:39:48] Microphone: Mm-hmm.

[14:39:55] Microphone: Yeah.

[14:39:56] System audio (Shaun Unverified): It doesn't scale anymore. Not a lot of people want— they just want something to work. They don't care about— they don't need a control panel or anything. But it would be nice for me to have a control

[14:40:11] System audio (Rick Unverified): panel.

[14:40:08] Microphone: Mm-hmm.

[14:40:10] Microphone: Yeah, like an Asterisk frontend or something like that. Like one of the Asterisk management tools is kind of what you're referring to.

[14:40:11] System audio (Rick Unverified): And me.

[14:40:17] System audio (Shaun Unverified): Yeah, I use FreeSwitch though, and I don't know if you heard or not, but it's currently up to the shareholders, Asterisk, which is owned by Digium, Which is owned by Sangoma. Sangoma is selling out.

[14:40:20] Microphone: Oh, okay.

[14:40:34] System audio (Shaun Unverified): to a private equity company.

[14:40:38] System audio (Shaun Unverified): Who owns MagicJack.

[14:40:40] System audio (Shaun Unverified): So you heard it here first, Asterisk is officially on

[14:40:47] System audio (Rick Unverified): the way out.

[14:40:44] Microphone: All right.

[14:40:49] System audio (Rick Unverified): Because they're going to squeeze it for Sangoma's revenue and it's going to die.

[14:40:55] System audio (Rick Unverified): Yeah, I got that news this morning.

[14:40:58] Microphone: Well, that's

[14:40:59] System audio (Rick Unverified): I haven't used Asterisk since 2007, so it doesn't really hurt me. It just sucks because Grandstream uses Asterisk in their UCMs and we're very heavily Into Grandstream, but we do everything in FreeSwitch. But as I say, because I'm doing it all command line, it can make updating harder and more dangerous if you. know, mistype, miss a closing quote or something and reload the config, you've just taken out the whole phone system. So I'd like to have some sort of front end that just writes the config for me.

[14:41:03] Microphone: Yeah.

[14:41:12] Microphone: Gotcha.

[14:41:29] Microphone: Yep.

[14:41:36] System audio (Rick Unverified): But I am very much a hardware guy.

[14:41:39] System audio (Rick Unverified): I can, I could take like PHP 4 sites and make them PHP 5 compatible kind of thing, but ask me to write something from scratch and I'm going to look at you and go, You haven't had enough to drink yet today.

[14:41:46] Microphone: Yeah.

[14:41:52] Microphone: All right, all right. I'll have a look at FreeSwitch and see what I can— I haven't used it before, but I, I've done a lot of Asterisk and

[14:42:03] System audio (Rick Unverified): Hey.

[14:42:03] Microphone: 10 years, 12 years ago. Yeah.

[14:42:04] System audio (Shaun Unverified): It's all LUA driven.

[14:42:06] Microphone: Oh.

[14:42:07] System audio (Shaun Unverified): In XML, but you can, you can write like Python external scripts on that for it. It's very, very open.

[14:42:15] Microphone: Hmm.

[14:42:16] Microphone: Yeah, I'll have a look at it.

[14:42:19] Microphone: So.

[14:42:19] System audio (Shaun Unverified): Yeah, yeah, I see you.

[14:42:22] System audio (Shaun Unverified): I've

[14:42:23] System audio (Rick Unverified): been put

[14:42:24] System audio (Shaun Unverified): out to pasture for coding.

[14:42:28] System audio (Rick Unverified): I'm like

[14:42:29] System audio (Shaun Unverified): COBOL, Fortran, RPG. Yeah.

[14:42:30] Microphone: Fair. Well, those are the big money if you get into some of the IBMs running COBOL, like the people who will pay for COBOL writers.

[14:42:42] System audio (Shaun Unverified): Just to keep the financial system alive.

[14:42:42] Microphone: You make some big bucks.

[14:42:44] Microphone: Yep.

[14:42:46] System audio (Shaun Unverified): Yeah,

[14:42:46] System audio (Rick Unverified): around COBOL,

[14:42:47] System audio (Shaun Unverified): I don't need that headache anymore.

[14:42:49] Microphone: Fair. Yeah.

[14:42:51] System audio (Shaun Unverified): Yeah.

[14:42:52] System audio (Shaun Unverified): At this point, today's need is for him, I need an ability that he can deploy a website.

[14:43:01] System audio (Shaun Unverified): Manage a website, not have to call me and go, how do you do this? What's the command for this? You know, we just went through the hell of getting rid of the last of the Novell NetWare and GroupWise kind of stuff. So the less command shell stuff we have to do, the

[14:43:18] System audio (Rick Unverified): better.

[14:43:14] Microphone: Fair.

[14:43:18] Microphone: Yeah.

[14:43:19] System audio (Rick Unverified): So,

[14:43:20] System audio (Shaun Unverified): but

[14:43:19] Microphone: Honestly, it's, they do a good job. Cloudways does a really good job of protecting you from yourself as well. You don't get root.

[14:43:27] Microphone: They've abstracted most of that away. And if you need to do something, you can just drop a support request in and they'll run a command for you.

[14:43:36] System audio (Shaun Unverified): They don't want you running mining rigs on their VPSs.

[14:43:38] Microphone: Exactly. Yeah, they do a good job of restricting it. So yeah.

[14:43:45] System audio (Shaun Unverified): Okay.

[14:43:45] Microphone: So.

[14:43:46] Microphone: Perfect.

[14:43:46] System audio (Shaun Unverified): Okay, well, we'll have a look at it. Absolutely, we'll use your link, and if we have questions, we'll let you know. And maybe one day we can get together for a drink and

[14:43:54] Microphone: Yeah, you let me know in 3 weeks when you're in town. We'll, uh, we'll make it happen.

[14:43:57] System audio (Shaun Unverified): That'll work.

[14:43:59] System audio (Rick Unverified): Okay.

[14:43:59] Microphone: Yeah.

[14:44:00] System audio (Shaun Unverified): All right.

[14:44:01] System audio (Rick Unverified): Thanks, Mike.

[14:44:01] Microphone: All right, nice to meet you guys. Have a good rest of your day.

[14:44:02] System audio (Shaun Unverified): Okay.

[14:44:04] System audio (Shaun Unverified): You too. Thanks for your time.

[14:44:05] Microphone: All right, thanks. Bye for now.

[14:44:07] System audio (Shaun Unverified): Bye.

[14:44:08] System audio (Rick Unverified): Bye-bye.

<!-- granola:end -->

## Follow-up

