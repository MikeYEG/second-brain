---
type: project
status: active
tags: [tnn, dailyfaceoff, mobile, expo]
updated: 2026-10-07
---

# Daily Faceoff App

## Goal

Phone app for DFO's game-day tools (Starting Goalies, Line Combos) with push alerts when a followed goalie is confirmed. POC first: prove it runs on DFO's existing data with no backend changes.

## Current state

- 2026-10-07: Google Analytics on: a GA4 web stream fed by the service's Measurement Protocol forwarder (no SDK in the app); values in the repo-root `.env`, `ga-check` valid, a test event seen in Realtime. To do: the two secrets on DigitalOcean once the service is built there, and on Vercel; custom dimensions; store privacy forms (`docs/game-night.md`, "Turn on Google Analytics").
- 2026-10-07: UI/UX follow-ups merged (PRs #33, #35, #40, #43, #46). Tabs are now Home, Fantasy (Goalies, Lines, Fantasy News), News, Games, MyDFO, with a header Menu of quick links and Settings (was About). One "Continue with email" sign-in; the age screen only before an account is created. Open: Clerk enumeration-protection check, a test-address sign-in run, phone-only checks.
- 2026-10-05 (evening): accounts are live for development. Clerk app `dfo-app` (dev instance: emailed code, Google, Apple); dev database is Supabase `dfo-app-dev`; EAS project `@mikeyeg/dailyfaceoff-app` with an Android dev build; the Vercel web demo has sign-in (emailed code, synced follows only). Keys live in the repo-root `.env`, `apps/mobile/.env.local` and Vercel's Production env, never in the vault. Not yet: phone sign-in test, iOS/Apple (needs the Apple Developer account), production Clerk instance.
- 2026-10-05: POC, v1 and much of v3 built on `main` (40Two-ca/dailyfaceoff-app). Tabs: Home, Goalies, Lines, News, **MyDFO** (account, alerts, follows; was Alerts). Accounts (Clerk), DFO+ purchases and rewards are wired but dormant until keys are set.
- Site analysis done; concept screens (Home, Goalies, Lines, Article, Alerts) designed and polished on the "DFO App Concepts" canvas.
- POC PRD written (living doc in Claude Docs; copy at `docs/PRD.md` in the repo).
- Repo `dailyfaceoff-app` created at `E:\Github Repos\dailyfaceoff-app` (pnpm workspace: `apps/mobile`, `apps/alerts`, `packages/shared`, `docs/`). One local commit; no remote yet.
- Next: Milestone 1 (data foundation) in Claude Code using the kickoff prompt at the end of the PRD.
- Post-POC roadmap researched (see Links): Phase 1 webhook goalie alerts, manual My Team, line-change alerts, goalie outlook; league sync and comments gated on third parties.

## Decisions

- [[2026-09-26 DFO app POC from a PRD in Claude Code]]
- [[2026-10-05 DFO app accounts with Clerk, Apple and Google, Supabase for dev]]
- [[2026-10-07 DFO app sign-in asks the age screen only before an account is created]]

## Open questions

- Separate DFO API key for the app, or reuse the website's?
- 5v5 Hockey API terms for app use (source of the DFO Rating).
- Headshot rights; team logos vs colour chips.
- Apple/Google developer accounts under TNN; who owns the alert service in production.
- GitHub remote: `nationnetwork` org (like next-dailyfaceoff) or personal first?

## Links

- Design canvas: https://claude.ai/artifact/P2fFFNxsY4bUyGeWuecQM2
- PRD (living): https://claude.ai/code/artifact/562da2f4-f82e-4e1e-8af7-6e2a0dde1ec4
- Roadmap and competitors: https://claude.ai/code/artifact/660c8861-3e63-4bfc-b6ed-694ff6293b2d
- Repo: 40Two-ca/dailyfaceoff-app
- Reference repos: `next-dailyfaceoff`, `dailyfaceoff-rails`
- Client: [[The Nation Network]]

## Log

- 2026-09-26: Analyzed dailyfaceoff.com; designed and polished app concepts; wrote POC PRD; created `dailyfaceoff-app` repo. Found in the Rails API: past goalie slates match news by the player's current team (wrong team after trades), stats are current-season only, and the site's 0-100 rating comes from the 5v5 API `overall_score`, not `goalie_rating`.
- 2026-09-26: Researched post-POC roadmap: LWL and Dobber Goalie Post are the only hockey goalie apps; Yahoo API now read-only with approval; Disqus native SDK and SSO are Business-only; Google Play bans gambling ads alongside odds or performance tracking in non-gambling apps.
- 2026-10-05: Renamed the Alerts tab to MyDFO (`/mydfo`, `/alerts` redirects) with a sign-in card listing account features; pushed `347ce3f`.
- 2026-10-05: Accounts live for development: Clerk dev instance set, Apple and Google sign-in built, Supabase dev DB, EAS project and Android dev build, sign-in on the web demo (PRs #8, #17). First account created and synced.
- 2026-10-07: UI/UX follow-ups series merged: hardening #33, navigation #35, errors/empty states #40, games onboarding #43, one sign-in flow #46. Found Clerk's real error code sits in `errors[0].code`.
- 2026-10-07: Google Analytics turned on: GA4 property and web stream made, `ga-check` valid, test event in Realtime; PR #55 added the turn-on steps to the publishing guide. Secrets still to set on DigitalOcean (service not built there yet) and Vercel.
