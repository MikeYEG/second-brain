---
type: decision
date: 2026-10-05
project: "[[Daily Faceoff App]]"
status: accepted
updated: 2026-10-05
---

# DFO app accounts with Clerk, Apple and Google, Supabase for dev

## Context

Clerk sign-in was decided on Oct 4 as emailed codes only, wired but dormant. Turning it on needed a sign-in choice beyond email, a database the service could reach (local Postgres had a password mismatch), and a call on whether the Vercel web demo gets accounts.

## Decision

- Sign-in: emailed code, Continue with Google (iOS and Android), Sign in with Apple (iOS only, required by App Store 4.8 once Google is offered). No Facebook (Meta app review for little gain, and it would still need Apple).
- Development database: Supabase project `dfo-app-dev` (Canada Central, Free) via the Session pooler with the Supabase CA; Data API roles locked out. Production stays on DigitalOcean managed Postgres.
- Web demo: accounts on, but only sign-in and synced follows (no points, DFO+ or account fantasy leagues), on the Clerk development instance and the shared dev database.

## Alternatives considered

- Email codes only (no social sign-in): simplest, but most users expect Apple/Google.
- Fixing local Postgres: quicker for one PC, but ties development to this machine.
- Production Supabase instead of DigitalOcean: possible, but splits the service and its database across providers.
- No accounts on the demo: the original rule; dropped so the demo can show sign-in.

## Consequences

- iOS/Apple sign-in waits on the Apple Developer account (Team ID for Clerk's Native applications).
- A production Clerk instance needs a domain DFO controls and DFO's own Google OAuth client.
- The demo depends on `dfo-app-dev` staying awake (Free projects pause after 7 idle days) and uses Clerk's development limits.
- The app now collects the name Apple or Google shares (iOS privacy manifest and privacy forms updated).
