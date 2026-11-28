---
type: meeting
date: 2026-11-25
time: "10:41"
attendees: ["Mike Alexander"]
project: 
source: granola
granola_id: c906d747-c5ed-4dd6-ab50-b15fd7ceff0e
granola_url: https://notes.granola.ai/d/c906d747-c5ed-4dd6-ab50-b15fd7ceff0e?utm_source=mcp
granola_updated: 2026-11-25T11:04:02.725-06:00
updated: 2026-11-26
tags: [meeting]
---
# AWS application security and client access strategy with Eric Frey

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-11-25 10:41 · [open in Granola](https://notes.granola.ai/d/c906d747-c5ed-4dd6-ab50-b15fd7ceff0e?utm_source=mcp)
> **Attendees:** Mike Alexander (mike@40two.ca)

## Summary

### Current AWS Setup (Application 1)

- Internal-only app for KRP staff, accessed via SSO credentials
- Web Application Firewall (WAF) in place, traffic locked to KRP public IPs
  - IP restriction rule not yet live: Connor needs to confirm IPs and apply it
  - App is technically internet-accessible in its current testing state, but no live data in it

### Client-Facing App Concerns (Application 2)

- Second app now needs external client access: raises identity and access control questions
- Ivan’s recommendation: enforce SSO via Entra ID, avoid local accounts entirely
  - Entra guest accounts for external clients who have Microsoft 365
  - Guest accounts for Gmail/Hotmail users also possible, but lose automated offboarding
  - Conditional access policies (MFA, IP controls) apply to guests automatically
- Offboarding risk: if a client terminates an employee, KRP may not be notified
  - Ivan: make client notification a contractual obligation regardless of automation
- WAF rules are overwritten on each deployment (rules must be coded into GitHub deploy scripts, not set manually in AWS console)
- Ivan’s AWS security overview:
  - Security groups handle basic inbound/outbound firewall rules (port, IP)
  - WAF layer adds smart filtering: SQL injection detection, endpoint-level blocking
  - Resources can be selectively exposed without opening everything
- Additional audit flags raised by Ivan:
  - Email connector: does the app use SES (Simple Email Service)? SES is global, may violate Canada data residency requirements
  - Infrastructure as code: AWS resources should be defined programmatically in GitHub, not manually clicked in console (critical for recoverability)
  - Static code analysis to verify client data isolation
  - CloudWatch and logging not confirmed as configured

### Risks and Open Questions

- Developer dependency risk: if Norma leaves, no one supports or can redeploy the app
- IP ownership: employment contracts may not cover code; Norma could claim ownership of the app
  - Eric confirmed this has been flagged internally
- SOC 2: KRP is not certified; if the app is used in audits or sold, certification may be needed
- Change management gap: no formal process for vulnerability or change management around updates
- Bigger strategic question: Eric needs to align with Landon on whether this app has the same priority as App 1 before committing further resources
- Ivan’s bottom line: great idea if it moves the business forward, but do not deploy in current state without SSO and proper identity controls in place

### Next Steps

- **Confirm KRP external IPs and apply WAF IP restriction rule** (Connor)

  Currently not live; blocks unauthorized access to App 1.
- **Align with Landon on App 2 priority and resourcing** (Eric)

  Determines whether to bring in 40two for security audit and DevOps support.
- **Review employment contracts for IP and code ownership clauses**

  Risk that Norma could claim ownership of the app if contracts don't cover code.
- **Implement Entra SSO and guest accounts before any App 2 deployment**

  Ivan's minimum bar: SSO for M365 users, Entra guest accounts for external clients.

## My notes

_None_

## Transcript

[10:41:57] System audio (Eric Frey External unfamiliar): It's a meeting problem. I had that

[10:41:59] System audio (Eric Frey External unfamiliar): for a bit right when I

[10:42:00] System audio (Connor Boucher External unfamiliar): started.

[10:42:00] System audio (Connor Boucher External unfamiliar): It was it was signed in in both places and was arguing.

[10:42:02] System audio (Connor Boucher External unfamiliar): So I I think I installed it on my vocal

[10:42:05] Microphone: Guys.

[10:42:06] System audio (Connor Boucher External unfamiliar): Hey. Okay.

[10:42:08] System audio (Eric Frey External unfamiliar): Cole's notes, because I

[10:42:10] System audio (Connor Boucher External unfamiliar): I sent

[10:42:10] System audio (Eric Frey External unfamiliar): you a long word dump yesterday.

[10:42:15] System audio (Eric Frey External unfamiliar): High level, I'll try to summarize it as best as possible.

[10:42:19] System audio (Eric Frey External unfamiliar): Internally developed application. And if get some frustration around this, it's just that the goalposts keep moving.

[10:42:25] Microphone: Yep.

[10:42:26] System audio (Eric Frey External unfamiliar): So there was one application that's just gonna be leveraged by KRP staff, and that's where we stood up the AWS tenant.

[10:42:35] System audio (Eric Frey External unfamiliar): So today, we're we're using a web application firewall. Is that the right wording, Connor?

[10:42:45] System audio (Eric Frey External unfamiliar): Yeah. I believe so.

[10:42:46] System audio (Eric Frey External unfamiliar): And and we've got everything with AWS then locked down to care piece public IPs.

[10:42:51] System audio (Eric Frey External unfamiliar): So there's an application. That application is only accessed by KRP staff, leveraging SSO creds but it can only be accessed internally.

[10:43:03] System audio (Eric Frey External unfamiliar): So that that was state of the union for our AWS so far. Anything you wanna add there, Connor?

[10:43:08] System audio (Eric Frey External unfamiliar): I

[10:43:09] System audio (Connor Boucher External unfamiliar): was just gonna say the, the control for limiting to our IPs is not live at this second. I was going back and forth with Norma for the best way to control that inside of her architecture. So it's back to me now. I need to confirm our IPs, and then I can go apply that. But as it sits right now, that's not actively live.

[10:43:26] System audio (Connor Boucher External unfamiliar): K.

[10:43:29] System audio (Eric Frey External unfamiliar): But is the application like, live on the Internet then?

[10:43:35] System audio (Connor Boucher External unfamiliar): Whatever testing form she had, but I don't think they're using it for anything yet.

[10:43:38] System audio (Connor Boucher External unfamiliar): Okay. There's no data in it. That's good. I believe so.

[10:43:41] System audio (Connor Boucher External unfamiliar): So the the change then

[10:43:44] System audio (Eric Frey External unfamiliar): comes in There's a second application that we thought was a little further out There's a whole bunch of questions that we have to sign off on, but the short version of the question would be for this one, she is requesting that it needs to be accessed by clients.

[10:44:04] System audio (Eric Frey External unfamiliar): So I guess just the question is, Connor and I aren't AWS experts. You know, we know our way around a firewall.

[10:44:12] System audio (Eric Frey External unfamiliar): But we don't wanna make a mistake. So when we're thinking about publishing access a, you know, with the AWS web access firewall, can we be granular in what resources we publish, what sites we publish? I suspect yes.

[10:44:30] System audio (Eric Frey External unfamiliar): B, you know, or or is there anything are there any other tools that we have I don't think we wanna get into the business of supporting clients trying to, like, VPN into an application or something like that. But, you know, how else could we think about controlling access to it? There's a much bigger conversation around this app and why it's even a fucking thing, but those are the... Those would be the most granular... The the five to fifteen minute version of the conversation.

[10:45:00] Microphone: Ivan and I chatted about this. He's... We got prepared a bunch of questions. So

[10:45:06] System audio (Eric Frey External unfamiliar): Cool. So

[10:45:08] System audio (Ivan Filippov): I lived and breathed Azure AD and and application deployment with it.

[10:45:14] System audio (Ivan Filippov): For a very long time.

[10:45:17] System audio (Ivan Filippov): Since the advent of it.

[10:45:19] System audio (Ivan Filippov): It already has a solution, for this, and Mike shared the q and a that you had with Norma regarding the things. All of your concerns are perfectly valid. That's exactly what you would want to ask Norma.

[10:45:35] System audio (Ivan Filippov): My recommendation would be to kibosh local accounts on the application.

[10:45:42] System audio (Ivan Filippov): To Azure single sign on. Doesn't really matter where it's hosted. It can be hosted in Azure get... Sounds like you guys already have a deployment there. It can be hosted in AWS. Sounds like a guys have a deployment there too? Azure single sign on will take care of your internal staff.

[10:45:58] System audio (Ivan Filippov): And everything will go through your conditional access policies already.

[10:46:02] System audio (Ivan Filippov): That you have predefined, that you preapproved. You already have IP based access controls there. I'm assuming that, Conor, you said they might not be live for this other app application.

[10:46:12] System audio (Ivan Filippov): If you have IP based access controls in general for conditional access and enter ID, those will apply to the new application as well.

[10:46:20] System audio (Eric Frey External unfamiliar): That's the

[10:46:22] System audio (Ivan Filippov): part of Entra ID that will take care of a few of your other concerns would be the Entra guest account.

[10:46:27] System audio (Ivan Filippov): So you can actually have your external clients have guest accounts in your tenant which only have access to your applications that you determine. So for example, this new application, you can define separate conditional access policies for them.

[10:46:46] System audio (Ivan Filippov): Conditional access policies from your clients can be applied to them as well.

[10:46:49] System audio (Ivan Filippov): So you can enforce MFA, that sort of thing.

[10:46:52] System audio (Ivan Filippov): The beauty of it comes from there's no need for out of band notification when they terminate somebody.

[10:46:57] System audio (Ivan Filippov): So if they terminate somebody, one of the questions that you had was like, how do we find out? How do we remove access? You don't need to worry about that anymore.

[10:47:04] System audio (Ivan Filippov): Once the external clients IT team disables their Intro account, that guest account in your tenant no longer works.

[10:47:15] System audio (Eric Frey External unfamiliar): K. Now that would be reliant on them having to have Entre or something on their end. Like, at this point, we have no idea who

[10:47:23] System audio (Eric Frey External unfamiliar): in theory, would be accessing this. But... Right. Yeah. There's

[10:47:26] System audio (Ivan Filippov): there's

[10:47:26] System audio (Connor Boucher External unfamiliar): a chance that the people accessing

[10:47:28] System audio (Connor Boucher External unfamiliar): would be, like, you know, you know, Dana Johnson, and she's got a Hotmail account.

[10:47:33] System audio (Connor Boucher External unfamiliar): That she's been using for twenty five years, and that's it. Fuck. I hope not. Yeah.

[10:47:37] System audio (Connor Boucher External unfamiliar): I I really hope that that's Sorry for language. I'm assuming that Ivan is is

[10:47:41] Microphone: He's a sailor. Yep.

[10:47:42] System audio (Connor Boucher External unfamiliar): And and the other thing we don't know is if that is the case, if this is gonna be targeted at KRP's other business clients.

[10:47:48] System audio (Connor Boucher External unfamiliar): In which case the chance of them leveraging Entre is very high. But we just don't know.

[10:47:52] System audio (Connor Boucher External unfamiliar): Now we could make that a requirement,

[10:47:54] System audio (Eric Frey External unfamiliar): though, is that that needs to

[10:47:55] System audio (Connor Boucher External unfamiliar): be... Like, that

[10:47:56] System audio (Connor Boucher External unfamiliar): because that would that

[10:47:58] System audio (Eric Frey External unfamiliar): would be something. So then I would I

[10:48:03] System audio (Ivan Filippov): would I would extend that and and say that anybody that needs access to your tool that you're hosting that has your data in it.

[10:48:11] System audio (Ivan Filippov): You would provision them accounts in your Entrance system.

[10:48:14] System audio (Ivan Filippov): Our our tool is good

[10:48:16] System audio (Eric Frey External unfamiliar): that way because, yeah, we... We've set up single sign on and and we're using Entre in the way that you're suggesting. The cool thing about what you said is I didn't know that that would extend out. It makes sense. Our our CA policies, so that is a huge step in the right direction.

[10:48:33] System audio (Eric Frey External unfamiliar): Yeah.

[10:48:34] System audio (Eric Frey External unfamiliar): It's a bigger thing. There's... It's just a little bit of a mess as far as how we'll whether this is even a good idea to go down this path.

[10:48:42] System audio (Eric Frey External unfamiliar): So that's a bigger conversation I have to have with Landon. But just checked a couple of my

[10:48:48] System audio (Ivan Filippov): tenants too. I've I've actually got a users in my tenants that are Gmails.

[10:48:55] System audio (Ivan Filippov): So you... You're able to have external users. Now you're you're missing some of that automated control where, you know, the the the client disables the account and it's disabled on your side as well.

[10:49:09] System audio (Ivan Filippov): When it's, a Gmail or a Hotmail or something like that.

[10:49:12] System audio (Ivan Filippov): But The the

[10:49:14] System audio (Eric Frey External unfamiliar): real answer there and and what I was trying to drive her towards is it's just something I'm not saying this is the solution. Something like what you're proposing is a lot better

[10:49:23] System audio (Eric Frey External unfamiliar): But when we don't know who we're necessarily gonna be working with, the most basic kinda control they need to have in place is just to have the client sign off that it's their responsibility to notify us when there's a change. That was really the only thing that I wanted them to highlight because that... That's my concern is somebody gets terminated and just care fees never notified. If we don't make it very clear that, like, hey, by the way, we don't intimately know who's working on your team, you need to let us know, then yeah.

[10:49:52] System audio (Eric Frey External unfamiliar): I

[10:49:53] System audio (Ivan Filippov): think having that as a contractual obligation for them using the service

[10:49:57] System audio (Ivan Filippov): is a good idea anyway, even if we have it fully automated.

[10:50:01] System audio (Ivan Filippov): Because I think it it covers you if if automation fails for whatever reason.

[10:50:07] System audio (Ivan Filippov): You're still covered because they haven't notified you. And when they do notify you, you can you know, have a IT ticket that says, let's double check, make sure that it actually got disabled.

[10:50:16] System audio (Eric Frey External unfamiliar): Okay, thank you. We'll take the Entre guest piece and and put a little thought behind that around the identities I guess the the... My my earlier question about the web access firewall and again, it's me thinking very dumbly about it, I've never worked with AWS, but it doesn't super matter.

[10:50:37] System audio (Eric Frey External unfamiliar): We could... Like, however those are separated out, we could point it to expose one resource and this this new application or URL without having it open up everything? Like... Because today, we want, obviously, our our Azure management to only be accessible from KRP the internal application. There's no reason to have it live on the Internet other than sounds like there's some back and forth between GitHub and and the the AWS tenant. Connor, do you wanna explain that quickly?

[10:51:12] System audio (Connor Boucher External unfamiliar): Sure. So my understanding of how this is kind of architected is that the application is built and deployed into AWS via Python scripts. So everything for the code lives inside of a GitHub that is a... It's a care p organization. So the developers putting stuff into our GitHub. And then when it comes time to deploy a new version of the application, there is some process that is scripted to pull the code base from GitHub directly the AWS tenant. Like, that's what the deploy function looks like. I don't really understand exactly how that works. That's outside of my wheelhouse, but that's my my current understanding. And the particular sort of, like, the wanna say hang up, but the line item is if I go in the AWS console right now and I set up a rule to block traffic. So unless it's from our external IP address, I would... Norma has informed me that when an update rolls out for that application, my rule will be overwritten because the web app firewalls are also deployed through this method.

[10:52:22] System audio (Connor Boucher External unfamiliar): Any rules we set up for the web app firewalls need to be coded into the deployment scripts that are inside of the GitHub.

[10:52:31] System audio (Eric Frey External unfamiliar): And and this is where I feel like it's a little bit the blind leading blind. Like, she has some development expertise.

[10:52:37] System audio (Eric Frey External unfamiliar): She's not an infrastructure or AWS expert. She did work for Amazon at one point. She knows what she knows, but like she's very dangerous from that perspective that she doesn't really understand security. Like, in don't know your background, Ivan. Like like every other developer you know, stereotype that exists, You know, she she hasn't been overly helpful in terms of how do we collaborate to make sure that we can further your goals, but do it within our overall security framework. Very much the let's move fast and break things cool, but like for an accounting firm, that's dangerous. So there's some bigger questions there that have to happen.

[10:53:21] System audio (Eric Frey External unfamiliar): It like any other firewall, though? Like, when I hear you talking about that, like, we can restrict, I guess, somebody's access to if I think about it in terms of, like, a an edge firewall, we can restrict somebody's access to be able to do an inbound connection, but I could still have that resource, pull a resource from the Internet.

[10:53:44] System audio (Eric Frey External unfamiliar): I

[10:53:44] System audio (Connor Boucher External unfamiliar): I think that's how it works, but I'm not totally sure.

[10:53:47] System audio (Connor Boucher External unfamiliar): Because it's not firewall. It is specifically a web app firewall.

[10:53:51] System audio (Ivan Filippov): In in AWS, there's a bunch of security products.

[10:53:55] System audio (Ivan Filippov): The most basic one is a is a firewall configure it through something called security groups.

[10:54:01] System audio (Ivan Filippov): And it's exactly like any other firewall that you have. Inbound rules and outbound rules, Usually, for a basic app, you have no outbound rules. It can do whatever it wants.

[10:54:11] System audio (Ivan Filippov): Going out then inbound rules, you would set only allow port four four three, only allow access from my home home office IP address or subnet range or whatever.

[10:54:23] System audio (Ivan Filippov): And then on top of that, you've also got your WAF, your web application firewall, that does some some smart stuff. Like, it detects payloads, it sees that there's, an SQL injection coming in. It'll block that, or you can say you could access everything on the server except the endpoint that says slash API slash admin or something like that. So there's there's I don't know, 17 layers of security in AWS.

[10:54:47] System audio (Ivan Filippov): With the most basic one being just a standard firewall through security group that you can say you can access these ports from this IP address, and you can't access these other ports from this other IP address.

[10:54:57] System audio (Ivan Filippov): So you can configure it in in any way that you you want.

[10:55:02] System audio (Ivan Filippov): With as many layers of security as as you want as well.

[10:55:06] System audio (Ivan Filippov): Okay.

[10:55:07] System audio (Eric Frey External unfamiliar): I guess that at least gives us the basics to it it should be possible to do what we want if we can publish some resources and restrict others.

[10:55:16] System audio (Eric Frey External unfamiliar): Your suggestion around the on track guests could be a way that we could we could better manage identities. Yep. And to clarify,

[10:55:23] System audio (Eric Frey External unfamiliar): you guys are doing

[10:55:24] System audio (Ivan Filippov): your own research on guests, it's it's actually the cross tenant access that you want for three six five? The other guest would be for for the external users that are Yeah.

[10:55:35] System audio (Ivan Filippov): Yeah. Like, two years. We've got it set up

[10:55:37] System audio (Eric Frey External unfamiliar): properly as far as pushing our, identities from from KRP.

[10:55:42] System audio (Eric Frey External unfamiliar): So I'm happy with that.

[10:55:44] System audio (Eric Frey External unfamiliar): But, yeah.

[10:55:47] System audio (Eric Frey External unfamiliar): Cool. I think that's the basic questions other than, like, the the most basic one of should we be doing this, but that's something for me in Landon and to hash out. So

[10:55:58] System audio (Ivan Filippov): There's a couple a couple things that I would recommend that you guys do as as part of this.

[10:56:05] System audio (Ivan Filippov): And and we can help you out with it as well if you wanna give us access You know, obviously, we'd sign whatever NDA we need to sign, but if you wanna give us access to your AWS instance, read only, of course, and your GitHub as well. We can do a little bit of a security audit on the app. We don't tend to like to certify things under our own name. We'll we'll outsource that to to somebody else, and you can have your relationship with them.

[10:56:31] System audio (Ivan Filippov): We can definitely give you a quick audit of the infrastructure AWS has a lot of tools that they give you for auditing and for recording events and things like that. So there's CloudWatch. There's a bunch of logging and things like that. So those are good to configure.

[10:56:55] System audio (Ivan Filippov): There's also other things that the app may be doing that your questions didn't cover that you may wanna look into. For example, does the app use the... Use some sort of email connector to send emails? Is there a notification that says, hey. You have a task waiting or please upload this file? Where does that go through? Does that go through a third party API, does that go through AWS's SCS, which is their simple email service? I know that there was some talk in there about data staying in Canada. That's gotta be configured properly because SCS is technically, like, a a global feature of AWS, so it may be used globally as opposed to just within that CA central region that the app is deployed in.

[10:57:37] System audio (Ivan Filippov): There's a bunch of, considerations there.

[10:57:40] System audio (Ivan Filippov): As well as maintainability. So example, you can build the app. You can build a whole bunch of scripts.

[10:57:46] System audio (Ivan Filippov): That it wouldn't new version gets pushed to GitHub, get a GitHub action deploys it to AWS, all of that is fantastic. But

[10:57:54] System audio (Connor Boucher External unfamiliar): are the resources in AWS set up programmatically, or does someone go into the AWS console and click, you know, create app,

[10:58:04] System audio (Ivan Filippov): create firewall, will

[10:58:05] System audio (Connor Boucher External unfamiliar): create this create that. What that means is that if you experience some sort of issue you can't really replicate the application because somebody

[10:58:15] System audio (Ivan Filippov): manually clicked those resources.

[10:58:16] System audio (Ivan Filippov): My recommendation for any new applications, especially with

[10:58:19] System audio (Ivan Filippov): power of AI and how it can

[10:58:21] System audio (Connor Boucher External unfamiliar): build things for us Any new applications is to programmatically define

[10:58:24] System audio (Ivan Filippov): your infrastructure as code.

[10:58:27] System audio (Ivan Filippov): Inside of your GitHub repo so that you can redeploy that a new region, redeploy that to a new cloud provider, completely without having to log in and click things around. So those are the kind of things that we would look for in an audit is how easy is the app to maintain, take into consideration the usage of internal AWS services like CloudWatch, simple email service, that sort of thing.

[10:58:52] System audio (Ivan Filippov): As well as a security audit on the code itself.

[10:58:54] System audio (Ivan Filippov): And and looking to, like, one of the things that that you mentioned is can a client access another client's data? Well, you know, there... There's testing for that, based on the response from Nirma.

[10:59:07] System audio (Ivan Filippov): But, there's also some static analysis that we can do on the code to say you know, is this actually happening?

[10:59:13] System audio (Eric Frey External unfamiliar): K. And that's cool to learn... To know that you guys would be able to help out with some of that. I I think fundamentally, the bigger question that I have to kind of answer with Landon right now is number one, what the first application that was developed was a priority to him. Does this one have the same level of priority? That starts to inform some different things as far as like how much time should we be spending on it Can we draw in some resources like you guys to to help out with it? From there, like, we're extending into DevOps and we don't have those skill sets internally.

[10:59:50] System audio (Eric Frey External unfamiliar): Norma knows what she knows and and it's kind of brilliant what she she's built. But I I would describe it very much as kind of playing more so than, like, having plans for change management and vulnerability management and things like that.

[11:00:06] System audio (Eric Frey External unfamiliar): So it's just yeah, there's some risk to the business from the perspective of, like, if she decides to go get a job somewhere. And and this is a tool we're dependent on what's our strategy. So I just have a whole bunch of questions around things like that before we get there. But this has been helpful at least as far as knowing what's possible to the specific questions.

[11:00:28] System audio (Eric Frey External unfamiliar): And I might well, I will not hesitate to reach out and leverage you guys if the opportunity serves. Because even on the email, one of my questions, like, we can have it certified by you or somebody else at this point in time.

[11:00:44] System audio (Eric Frey External unfamiliar): But if we don't kind of have agreement about how change management's happening, if then just a whole bunch more changes get made, there's no guarantee that we don't inadvertently expose something with the next round of coding updates.

[11:00:55] System audio (Eric Frey External unfamiliar): So unless we have like a little bit more plan behind this, it's a little dangerous.

[11:01:02] System audio (Eric Frey External unfamiliar): In my opinion.

[11:01:02] System audio (Ivan Filippov): Well, it'll be really easy to recertify it afterwards because you'll have the tool to recertify it right there.

[11:01:11] System audio (Eric Frey External unfamiliar): You know something I don't. No. Sorry.

[11:01:15] System audio (Ivan Filippov): You you have a you have a tool to do your SOC two audits after you publish this.

[11:01:19] System audio (Ivan Filippov): So... Oh, fuck. Don't get me started here, Ivan. This is a bigger... Like, KRP's not SOC two certified.

[11:01:27] System audio (Ivan Filippov): If we're gonna sell this and we're doing audits with it, you might want the tool certified at least.

[11:01:33] System audio (Ivan Filippov): Like, there's just a whole bunch of things about putting the cart before the horse. But... Yeah.

[11:01:37] System audio (Ivan Filippov): So one more thing I wanted to mention.

[11:01:42] System audio (Ivan Filippov): You might already have this as part of your employment contract too, but you guys should check to see what you actually have written in there in terms of who owns things that are created. So lot of the time accounting companies will say, you know, you create a process or a template, for our company that's ours, they don't mention anything about code because that's sort of a new world thing.

[11:02:04] System audio (Ivan Filippov): Old employment contracts don't include that. So one of the risks is not just them leaving and having no one support the app, but them leaving and saying, hey. This is my app now. You have to pay me a licensing fee.

[11:02:17] System audio (Eric Frey External unfamiliar): And there are some very good reasons to be concerned around that.

[11:02:22] System audio (Eric Frey External unfamiliar): Yeah.

[11:02:24] System audio (Eric Frey External unfamiliar): It's been flagged.

[11:02:25] System audio (Eric Frey External unfamiliar): But thank you for bringing it up.

[11:02:29] System audio (Ivan Filippov): Awesome.

[11:02:29] System audio (Eric Frey External unfamiliar): Yeah. I I

[11:02:30] System audio (Ivan Filippov): would I would

[11:02:31] System audio (Ivan Filippov): I I I love I love seeing IT as a as a supporter of business progress as a as opposed to just doing IT for the sake of IT.

[11:02:42] System audio (Ivan Filippov): My opinion, if this absence you need, you should absolutely go live with it. You should absolutely make use of it.

[11:02:47] System audio (Ivan Filippov): Only thing that I would categorically not do is deploy it in its current state. I would use SSO I would use cross tenant access for anybody that has three six five, and I would use guest users for anybody that doesn't have a three six five. And then after that, know, if you wanna do a security audit or something like that on it, absolutely.

[11:03:10] System audio (Ivan Filippov): But I think this is a great idea If it moves the business forward, you guys should do it just take care of the the basics like the SSO.

[11:03:18] System audio (Eric Frey External unfamiliar): Yeah. No. And and we're aligned there. I'm I'm not opposed doing it. I wanna make sure that we do it in a responsible way rather than just splashing something up.

[11:03:27] System audio (Eric Frey External unfamiliar): Because... Absolutely. Yeah.

[11:03:30] System audio (Eric Frey External unfamiliar): Okay. Thanks, guys.

[11:03:30] Microphone: Awesome. Thanks, guys. Have a good day.

[11:03:31] System audio (Eric Frey External unfamiliar): Talk soon.

[11:03:33] Microphone: Bye.

[11:03:34] System audio (Eric Frey External unfamiliar): Talk soon.

<!-- granola:end -->

## Follow-up

