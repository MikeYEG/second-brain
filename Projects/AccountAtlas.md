---
type: project
status: active
tags: [side-project, seo, content]
updated: 2026-11-03
---

# AccountAtlas

## Goal
Grow organic search traffic to accountatlas.ca (Canadian registered-account guides and calculators) with content built around what already ranks.

## Current state
- October 2026 Search Console: 58 clicks, 32.9K impressions (Sept: 56 / 23.2K). Impressions up 42%, clicks flat; desktop 38 vs mobile 20.
- Top page: `/blog/how-much-should-you-invest-each-month` (14). Growing: corporate safe income tool (+6), scholarships guide (+5), asset allocation by age (+3). Growing queries: "how much does the average person invest per month", "ccb calculator ontario".
- Six posts merged Nov 3 (PR #20 and PR #22): minimum amount to invest, group RESP transfer, average Canadian invests per month, CCB 2026-27 (Ontario example), safe income / s.55(2), scholarship taxation. PR #22 posts use original 16:9 illustrations (`imageCredit: null`), author null.
- CCB estimator now carries 2026-27 parameters ($8,157 / $6,883; thresholds $38,237 / $82,847).
- Dependabot #12, #17, #21, #13 merged; main builds and 81 tests pass. CodeQL and "Check Data Updates" workflows fail on main (pre-existing).

## Decisions

## Open questions
- Byline for the new posts (author is null in PR #20; the repo style guide expects a persona from `AUTHOR_PERSONAS`).
- Whether to build the remaining four ideas: monthly investment calculator tool, invest-by-salary post, best self-directed RESP providers, robo-advisor vs all-in-one ETF.

## Open items
- Dependabot #19 (eslint 9 to 10, vitest 4 to 5, prettier, eslint-config-next): lint fails on the PR; left open.
- GSC notice Oct 26 "Indexed, though blocked by robots.txt": live robots.txt is Cloudflare-managed (Content Signals + AI-bot disallows) and allows Googlebot; need the affected URLs from the GSC indexing report.
- Safe income tool copy still uses "safe income on hand"; CRA's 2023 position (reflected in the new post) is that SIOH no longer applies post-2015.
- Site additions proposed Nov 3: province x child-benefit pages, owner-manager corporate tax cluster, real OG image (lib/seo.ts uses placeholder icon.svg), replace fictional author personas, wire FAQ schema into posts, three P0 hero images still 404, annual limits update job.
- Fix stale figures on live pages: Questwealth minimum ($1,000 should be $250), RRSP limit ($31,560 for 2024 should be $33,810 for 2026), group RESP dealer names (Knowledge First and Heritage are now Embark), CST sales charge wording ($200 per unit).
- On the top page: add a "minimum to start" section, swap Relevant Tools to savings rate calculator and retirement savings goal planner, replace the off-topic related articles.

## Links
- Site: https://accountatlas.ca
- Repo: `MikeYEG/AccountAtlas`
- Hosting: [[Vercel and Supabase]]
- Drafts: https://claude.ai/code/artifact/4bccb918-1900-4409-a94d-2bf8d605498c

## Log
- 2026-11-03: October GSC review; four posts drafted, fact-checked and merged (PR #22) with PR #20 and four dependabot PRs; CCB 2026-27 parameters added; production deployed.
- 2026-10-11: Reviewed September Search Console email, proposed six content ideas, drafted and source-checked posts 1 and 4.
- 2026-10-12: Opened PR #20 with both posts, fitted to the repo style guide; typecheck, tests and build pass.
