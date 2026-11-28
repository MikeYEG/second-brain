---
type: decision
date: 2026-10-07
project: "[[Daily Faceoff App]]"
status: accepted
updated: 2026-10-07
---

# DFO app sign-in asks the age screen only before an account is created

## Context

The app had separate sign-in and sign-up forms, and a COPPA age screen in front of every sign-in. The UI/UX review asked for one "Continue with email" flow (PR #46). Supersedes the "age screen before every sign-in" part of [[2026-10-05 DFO app accounts with Clerk, Apple and Google, Supabase for dev]].

## Decision

- **One screen:** `/sign-in` and `/sign-up` show the same "Continue with email" screen. The app first tries to sign in. If Clerk says there is no account (`form_identifier_not_found`), it creates one.
- **Email path:** the age screen appears only for a new email on a phone that hasn't answered it. A returning user goes straight to the code.
- **Google and Apple:** these can create an account, so they ask the age screen first whenever the phone hasn't answered it.
- **Under 13:** a phone answered under 13 still can't sign in or create an account. No path creates an account before the age screen is answered.
- **Older accounts:** an account without the service's age record still gets the existing age prompt on its first `age_required` refusal.

## Alternatives considered

- Keep the age screen before every sign-in. Rejected: it adds friction for returning users and isn't needed, since the screen only guards account creation.
- Clerk's `signIn.create({ signUpIfMissing })`. Rejected: it turns a missing sign-in into a sign-up that completes on code entry, which would skip the age screen.

## Consequences

- This depends on Clerk returning `form_identifier_not_found`. User enumeration protection must be **off** on each Clerk instance, or new users wait for a code that never arrives.
- Clerk 4.8 keeps the real error code in `errors[0].code`. The app reads it through `firstClerkError` / `clerkErrorCode` in `@dfo/shared`.
