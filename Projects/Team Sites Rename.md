---
type: project
status: active
tags: [tnn, seo, rename]
updated: 2026-11-05
---

# Team Sites Rename

## Goal

Rename the Nation Network team sites (OilersNation first) to the Daily Faceoff city brands without losing search traffic, comments, subscribers or ad revenue. Client: [[The Nation Network]].

## Current state

- 2026-10-07: audit done from the `next-team-sites` repo (main, commit ae36a4ef) plus a crawl of the 8 live sites. Workbook: `Attachments/TNN/Team-Sites-Rename-Audit.xlsx` (stub/SEO content, metadata, hardcoded names, copy spots, action items).
- Almost all brand text comes from the 8 `site.config.js` files (`identity.name`, `title`, `description`, `disclaimer`). Images are the exception: `public/logo.png` and the favicon/app icon sets have the old wordmark drawn in.
- Rename is already half visible on the live sites: Edmonton, Calgary and Toronto socials are on @dfo handles; titles, logos, schema and legal pages still say Nation.

## Decisions

- [[2026-11-05 Team sites rename naming and domains]]

## Open questions

- Names for BlueJaysNation and OilersNation.de (not this round).
- Confirm www. forms of the old hosts are attached and redirected.

## Links

- Spec: `docs/team-sites-rename-spec.md` in the repo (copy: `Attachments/TNN/team-sites-rename-spec.md`)

- Repo: `E:\Github Repos\next-team-sites` (origin `nationnetwork/next-team-sites`, not reachable from Claude cloud sessions; use the PC folder).
- Related: [[Daily Faceoff App]], [[TNN Analytics Warehouse]]

## Log

- 2026-10-07: Audit workbook delivered. Key risks flagged: no canonical on about 15 page types, malformed canonical on /betting pages, Disqus threads and the Mailchimp signup form keyed on the domain, three shared post templates importing the OilersNation config, domain defined in three places.
- 2026-11-05: Engineering spec written (13 workstreams, PR order, QA script). PRs 1 to 4 need no naming/domain decision and can start now.
- 2026-11-05: Decisions settled with Mike (names, domains, wording, scope, pilot, Disqus, pop-up audience). Spec v2 written into the repo.
