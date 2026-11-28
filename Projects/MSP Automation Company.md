---
type: project
status: active
tags: [msp, automation, n8n]
updated: 2026-11-23
---


# MSP Automation Company

A new MSP aiming for ~95% self-serviced and ~99% automated operations, with standardized fixes applied uniformly across all customers.

## Shape
- Target customers: 1–100 seat businesses
- Scope: endpoints, Microsoft 365, backup/DR, network gear
- Launch team: Mike + 1–2 techs
- Tooling: NinjaOne (RMM + Tickets), n8n as a Rewst alternative; open to other suggestions

## Approach
- Build an n8n-based Rewst.io alternative, self-hosted in Azure — internal-first, open-source later once proven.
- Decided to write a full operating/architecture blueprint before scaffolding code or workflows.

## Current state
- Target go-live: 2026-10-15, defined as ready to take a paying customer end to end (pilot-grade), not the finished 95% self-service vision.
- Stack: NinjaOne for RMM, ticketing and all backup (M365, desktop, server); Huntress for EDR; Invoice Ninja for billing. n8n stays off the critical path until launch.
- NinjaOne account meeting booked for the week of 2026-09-21.
- Go-live plan lives in a Claude Doc (timeline, workstreams, open decisions, risks): [Autonomic MSP: Go-Live Plan](https://claude.ai/code/artifact/a0b12560-410b-4d92-8f2b-3c048e342b5d)
- Client portal PRD (v0.3, build gated behind the NinjaOne forms experiment; tabs: PRD, Technical design, Build plan for Claude Code): [Autonomic MSP: Client Portal PRD](https://claude.ai/code/artifact/dee4d10d-3e19-4e08-b1aa-22ac09ec0954)
- Weekly review: scheduled task "Weekly MSP go-live review", Mondays 7:30 AM MT, bound to the PC with this vault attached; it logs into the plan doc and here.

## Decisions
- [[2026-09-19 NinjaOne for RMM tickets and backup with Huntress EDR]]

## Open items
- Legal and brand home: inside 40Two or a new entity
- Pilot environment: own fleet, 40Two, or a friendly small business
- Huntress ITDR in the standard plan or not
- Microsoft licensing path: reseller via distributor, or customers keep existing licensing at launch
- Documentation and credential vault: NinjaOne Documentation or Hudu
- CIPP timing; network standard (UniFi or Meraki) deferred until the first network customer
- MSA, insurance quote, per-seat pricing once vendor quotes are in

## Links
- [[MSP Selection - Vancouver Client]] (adjacent market research)
- Blueprint artifacts: [The Autonomic MSP](https://claude.ai/artifact/UnEsLnhemhu1VdBwC5nRKG), [The n8n MSP Stack](https://claude.ai/artifact/6poppnfEAgv6b8QSoWZmNR)
- RIPP (the n8n control-plane product) is a separate track; the MSP does not depend on it for launch.

## Log
- 2026-09-19: Moved from idea to active. Go-live set for 2026-10-15, stack confirmed (NinjaOne + Huntress), go-live plan doc written, weekly Monday review scheduled.
- 2026-09-19: Weekly review (baseline): On track. NinjaOne overview call booked Mon 2026-09-21; Huntress account, insurance quote and MSA not started; no decision overdue.
- 2026-09-21: Weekly review: On track. 0 of 29 ticked, no movement since baseline; NinjaOne overview call today 14:00 MT; Huntress, insurance and MSA not started; three decisions due 2026-09-25; no MSP blocks on the calendar.
- 2026-09-21: Client portal spec v0.1 drafted. CIPP fork rejected; custom thin portal (Next.js, Entra ID, Postgres RLS, n8n executor) planned for after go-live. Nine open questions listed in the spec.
- 2026-09-21: Portal spec expanded to a full PRD v0.2 for Claude Code: requirement IDs with acceptance tests, extensibility model, scaling path, milestones M0 to M7. Multi-MSP schema now in scope; real-vendor work (M6) held until after go-live.
- 2026-09-21: PRD v0.2 critical review done (tab in the PRD doc). Not ready to build; recommended path is NinjaOne end-user forms plus n8n for 60 to 90 days, then revisit. GDAP or CSP is not required for M365 automation (admin consent or CIPP direct tenant works); five critical security findings recorded if the portal is ever built.
- 2026-09-21: Portal PRD v0.3: review fixes applied with staged scope. Build gate and kill criteria added; revisit build vs buy 2027-01-15. Still open for Mike: real cost quotes, insurer confirmation, legal check, NinjaOne webhook and rate-limit facts, patch cover when away.
- 2026-09-28: Weekly review: Off track. Week 1 exit test failed (NinjaOne trial unregistered since Sep 21, no Huntress account); Sep 28 contract tripwire missed; three Sep 25 decisions overdue; 0 of 29 ticked; no MSP blocks in week 2. Next: NinjaOne check-in Wed 2026-09-30 13:00 MT, Westland E&O application outstanding.
- 2026-10-05: Weekly review: Off track. Week 1 and week 2 exit tests failed (no NinjaOne tenant, no Huntress account) with 8 working days left; five decisions overdue; 0 of 29 ticked. NinjaOne sent an updated quote for signature Sep 30; check-in moved to Tue 2026-10-06 14:00 MT; Westland E&O application still unanswered. Next: register the trial and read the quote before the check-in, open Huntress, make the date call by Fri 2026-10-09.
- 2026-10-12: Weekly review: Off track, Oct 15 will not be met. Mike postponed NinjaOne onboarding on 2026-10-06 (check-in declined, no restart date given); no tenant, no Huntress account, 0 of 29 ticked, all six decisions overdue, Westland E&O application still unanswered. Next: record a new go-live date or a pause, and pause or re-point the weekly review before 2026-10-19.
- 2026-10-19: Weekly review: Off track. Oct 15 passed with no launch and no replacement date recorded; no tenant, no Huntress account, 0 of 29 ticked, all six decisions overdue, Westland E&O application still unanswered. Adjacent: 2026-10-15 ask to Accurate Networks to move 40Two devices from SentinelOne to Huntress, no reply. Ratchet has nothing to measure. Next: record a new date or a pause, pause or re-point the weekly review, return the Westland application.
- 2026-10-26: Weekly review: Off track. Oct 15 passed 11 days ago with no launch, no replacement date and no recorded pause; no tenant, no Huntress partner account, 0 of 29 ticked, all six decisions overdue, Westland E&O application still unanswered. Accurate moved 40Two devices from SentinelOne to Huntress (confirmed Oct 20/21, under Accurate's tenant, so WS6 item left unticked). Next: record a new date or a pause, pause or re-point the weekly review before Nov 2, return the Westland application.
- 2026-11-02: Weekly review: Off track. Oct 15 passed 18 days ago with no launch, no replacement date and no recorded pause; sixth week with no movement (0 of 29 ticked, no tenant, no Huntress partner account, six decisions overdue, Westland E&O unanswered). Only NinjaOne traffic was an Oct 29 webinar invite. Next: record a new date or a pause, pause or re-point the weekly review before Nov 9, return the Westland application.
- 2026-11-09: Weekly review: Off track, paused in fact (Nov 9 date-call tripwire missed). Seventh week with no movement (0 of 29 ticked, no tenant, no Huntress partner account, six decisions overdue, Westland E&O unanswered). New inbound lead: Head Office Corporate Services (Tessa Kinal, Nov 6) wants IT support and M365 security monitoring from 40Two when its Accurate Networks contract ends mid-December; unread. Next: reply to Tessa and book the call, record a new date or a pause, pause or re-point the weekly review, return the Westland application.
- 2026-11-16: Weekly review: Off track, paused in fact for an eighth week (0 of 29 ticked, no tenant, no Huntress partner account, six decisions overdue, Westland E&O unanswered). Only movement: Head Office inquiry declined on 2026-11-10 and referred to OranjBox, so no pilot candidate remains. KRP MSA and PO 977 (Nov 13) are 40Two client paper, adjacent only. Next: make and record the date call, pause or re-point the weekly review, return the Westland E&O application.
- 2026-11-23: Weekly review: Off track, paused in fact for a ninth week (0 of 29 ticked, no tenant, no Huntress partner account, six decisions overdue, Westland E&O unanswered since Sep 11). Adjacent: Shift Support clients move to Accurate or are offboarded by end of Dec (Morgan, Nov 17); KRP MSA signed Nov 16/17, kickoff Nov 25; home policy closed so Westland thread is E&O only. Next: make and record the date call, pause or re-point the weekly review, return the Westland E&O application.
