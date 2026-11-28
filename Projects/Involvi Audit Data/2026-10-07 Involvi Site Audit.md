---
type: reference
client: Involvi HR
updated: 2026-10-07
tags: [involvi, site-audit, seo, performance, ux]
---

# Involvi site audit, 2026-10-07 (month 2, first scheduled run)

First run of the scheduled 1st-Wednesday review. Previous: [[2026-10-01 Involvi Site Audit]] (month 1, with re-scans to 2026-10-03). Baseline: [[2026-09-24 Involvi Site Audit]]. Client page: [[Involvi HR]]. Project: [[Involvi Website Refresh]].

Method: PageSpeed Insights UI (Lighthouse lab), two mobile runs per page 09:09 to 09:12 MDT, best run reported with both runs shown; crawl of all 42 sitemap URLs (24 posts, 12 pages, 6 categories) plus 10 check URLs, cache-busted and logged out; live DOM checks on Home and Contact; link check; Search Console page indexing and performance (read only); Cloudways vulnerability scan (fetched 2026-10-06). Field data (CrUX): still none. Word counts now exclude script and style text, so they run lower than earlier crawls.

## Headline
- Speed held or improved since the month 1 run: mobile Home 75, HR Health Check 89, Contact 76 (were 56 / 46 / 40 on 2026-10-01 morning). Desktop 99 to 100 on all three. Pages are 57 to 86% lighter on a phone.
- Contact mobile is below the 2026-10-03 check (94 then; 70 and 76 today, LCP 5.7 s vs 2.6 s) with the same 665 KiB page. Mostly lab variance; LCP is the intro paragraph (1,450 ms render delay) and the Google tag costs 263 KiB and 158 ms main thread.
- No action items closed since 2026-10-04: still 5 of 22 done, 9 in progress, 8 open. No new posts (last 2023-12-14).
- WordPress auto-updated 7.1.2 to 7.1.3 on 2026-10-06 (18:16 UTC), which fixes the core XSS the Cloudways scan still flags (scan data predates the update). Effectively 0 open vulnerabilities.
- Search Console is now reporting: 29 pages indexed, 33 not indexed; 9 clicks and 586 impressions so far, average position 16.1. New warning 2026-10-07: /hr-mergers-and-acquisitions/ "Duplicate, Google chose different canonical than user" (the renamed lorem-ipsum post).
- Missed spot: the Contact page "Follow Us" icons (widget 39e50f7, page 517) still link Twitter to the X login page; the footer icon was removed 2026-10-05.
- Still open from 2026-10-03: console error "jQuery is not defined" at jquery-ui-core-js-before holds Best Practices at 96 on all three pages.

## Scores

| Page | Mobile perf (runs) | Desktop perf (runs) | Accessibility (m / d) | Best practices | SEO |
|---|---|---|---|---|---|
| Home | 75 (63, 75) | 100 (99, 100) | 89 / 89 | 96 | 100 |
| HR Health Check | 89 (72, 89) | 99 (99, 97) | 88 / 87 | 96 | 100 |
| Contact Us | 76 (70, 76) | 100 (100, 100) | 90 / 89 | 96 | 100 |

PSI now shows a fifth category, "Agentic Browsing": 1/2 on all pages.

## Core metrics (lab, best run)

| Page | Device | FCP | LCP | TBT | CLS | Speed Index | Page weight |
|---|---|---|---|---|---|---|---|
| Home | Mobile | 2.0 s | 6.5 s | 40 ms | 0.007 | 3.3 s | 882 KiB |
| Home | Desktop | 0.5 s | 0.6 s | 40 ms | 0.001 | 0.6 s | 1,059 KiB |
| HR Health Check | Mobile | 2.1 s | 3.5 s | 40 ms | 0.002 | 2.1 s | 1,174 KiB |
| HR Health Check | Desktop | 0.5 s | 0.6 s | 60 ms | 0.001 | 0.8 s | 1,221 KiB |
| Contact Us | Mobile | 2.1 s | 5.7 s | 80 ms | 0.013 | 3.4 s | 665 KiB |
| Contact Us | Desktop | 0.5 s | 0.6 s | 40 ms | 0 | 0.6 s | 665 KiB |

Other runs: Home mobile 63 (FCP 3.1, LCP 6.3, TBT 250 ms, SI 5.7); HR Health Check mobile 72 (LCP 7.1 s); Contact mobile 70 (LCP 5.9 s, TBT 280 ms); HR Health Check desktop 97 (CLS 0.089, close to the 0.1 limit).

Targets (Google "good"): LCP 2.5 s or less, CLS 0.1 or less, INP 200 ms or less; mobile perf score 80+.

## Change since last month

| Measure | 2026-09-24 | 2026-10-01 | 2026-10-03 check | 2026-10-07 | Change |
|---|---|---|---|---|---|
| Mobile perf (Home / HRHC / Contact) | 56 / 44 / 57 | 56 / 46 / 40 | 75 / 69 / 94 | 75 / 89 / 76 | +19 / +43 / +36 vs month 1; Contact -18 vs Oct 3 |
| Desktop perf | 85 / 80 / 80 | 74 / 65 / 77 | 99 / 100 / 99 | 100 / 99 / 100 | Held at 99 to 100 |
| Mobile LCP | 17.1 / 6.8 / 6.8 s | 17.0 / 16.4 / 18.7 s | 6.5 / 6.6 / 2.6 s | 6.5 / 3.5 / 5.7 s | Better vs month 1; Contact worse vs Oct 3 |
| Mobile page weight | 3,121 / 2,752 / n.a. KiB | 3,120 / 2,745 / 4,669 KiB | 881 / 1,105 / 663 KiB | 882 / 1,174 / 665 KiB | -72% / -57% / -86% vs month 1 |
| Accessibility (mobile) | 88 / 89 / 91 | 88 / 89 / 91 | 89 / 88 / 90 | 89 / 88 / 90 | Same |
| Best practices | 100 / 77 / 77 | 100 / 77 / 73 | 96 / 100 / 96 | 96 / 96 / 96 | jQuery console error still open |
| SEO | 92 / 92 / 100 | 92 / 92 / 100 | 100 / 100 / 100 | 100 / 100 / 100 | Same |
| Pages and posts with one H1 | 3 of 38 | 3 of 38 | 36 of 36 | 36 of 36 | Same |
| Posts with meta description | 0 of 24 | 0 of 24 | 0 of 24 | 0 of 24 | Same |
| Titles over 60 characters | 25 of 38 | 25 of 38 | 25 of 36 | 25 of 36 | Same |
| Images missing alt (on pages) | 235 of 251 | 235 of 251 | 227 of 244 (Oct 2) | 228 of 244 | Same |
| Placeholder / lorem pages live | 5 | 5 | 0 | 0 | Same |
| Privacy policy | 404 | 404 | 404 | 404 | Same |
| Analytics | None | None | GA4 + Search Console | GA4 + Search Console, no lead event | Same |
| Search Console | n.a. | n.a. | Live | 29 indexed, 33 not; 586 impressions | New data |
| New blog posts | 0 | 0 | 0 | 0 | Same (last 2023-12-14) |
| Known vulnerabilities | 0 | 1 | 0 | 0 (scan shows 1, already patched) | Same |
| Action items done | 0 of 22 | 0 of 22 | 5 of 22 | 5 of 22 | Same |

## Speed root causes
- Render-blocking: one Breeze CSS file (breeze_involvi-ca-1-11, 31 KiB), est. 480 ms savings on mobile Home, 740 ms HR Health Check, 260 ms Contact.
- LCP is text with a long element render delay: Home H1 2,380 ms (run 1), Contact intro paragraph 1,450 ms. TTFB 0 to 10 ms.
- Unused JavaScript about 227 KiB and unused CSS 22 to 24 KiB on every page; legacy JavaScript 11 KiB.
- Google tag (Site Kit, GT- tag): 263 KiB transfer, 158 ms main thread on Contact; Lighthouse also requests a second gtag/js copy whose ID ends in %22 (88 KiB). Check the Google tag's linked destinations for a stray quote.
- Images: 29 KiB (mobile) / 175 KiB (desktop) savings on Home, 99 KiB desktop on HR Health Check.
- Live Google Maps iframes still on 9 pages (About, Careers, Additional HR, Recruitment, L&D, HR Support, HR Health Check, Compensation, Resources). Contact and Home have none.

## SEO findings
- Sitemaps: post 24, page 12, category 6. All 36 pages and posts return 200, self-canonical, index/follow, one H1 each.
- Meta descriptions: 12 of 12 pages, 0 of 24 posts. About duplicates the Home title and description. /blog/ description still has "reltated".
- Titles over 60 characters: 25 (Home and About at 78, 23 posts).
- Category archives: 6 indexable, no description, no H1, still in the category sitemap; /category/hr/ and /category/hr-hotline/ redirect (Redirection) but stay listed; /category/hr/ and /category/all-categories/ show the same list.
- Schema: pages WebPage, BreadcrumbList, WebSite, Organization; posts Article + Person (Ashley). No ProfessionalService / LocalBusiness, no FAQPage.
- Check URLs: /privacy-policy/, /terms-of-service/, /sample-page/, /elementor-6/, /author/admin/, /category/uncategorized/ all 404; 3 lorem slugs redirect to the new slugs; /author/ashley/ redirects home.
- Analytics: Site Kit Google tag (GT-) on every page; no GTM; no lead event on Elementor submit (only the Turnstile mu-plugin listens to submit_success); Cloudflare Web Analytics beacon no longer in the source.
- Search Console page indexing: indexed 29; not indexed 33 (page with redirect 7, noindex 4, crawled not indexed 11, discovered not indexed 10, duplicate with Google-chosen canonical 1: /hr-mergers-and-acquisitions/, last crawled 2026-10-05). Fix: URL Inspection > Request indexing; it usually clears once Google recrawls the old slug's 301.
- Search Console performance (since the property was added, about 2026-09-30): 9 clicks, 586 impressions, CTR 1.5%, average position 16.1. Top impressions with 0 clicks: "hr consultants edmonton ab" 57, "human resources management firms edmonton ab" 53, "hr services edmonton ab" 53, "human resources consulting firms edmonton ab" 46. Clicks come from "involvi" (2) and "involvi consulting" (1).

## UX / conversion findings
- Home H1 has no entrance animation (_animation none, 0 elementor-invisible elements).
- Contact form (Elementor Pro): First, Last, Email required; Phone and Message optional; visible labels; no message limit; optional upload "PDF, Word or Excel, up to 8 MB"; honeypot + Turnstile. No privacy note beside the form. Two form emails since the switch, both tests.
- HR Health Check: still four buttons to Microsoft Forms by company size; "11 - 29Employees" still missing a space; "Take the test" jumps to #hr-health-check on the page. Ashley wants the lead generator rebuilt in JotForm (she lost the staff member doing it).
- Header: logo, menus, CONTACT US button, DisruptHR link; no tap-to-call by Ashley's choice. Menu "Our Team" still links /about-us without the slash (301 hop).
- Footer: Instagram, LinkedIn, Facebook (X removed); no privacy link; copyright "© 2026 | All rights reserved." with no company name.
- Contact "Follow Us" icons still include Twitter to the X login page (widget 39e50f7).
- Content still open: Careers "please to submit your resume"; About "CPHR Candidate"; Resources duplicate card "What To Do When an Employee Issue Starts Getting Complicated".
- Links: no broken internal links (only the /about-us 301 and the category redirects); all external links resolve except the X login link. /cdn-cgi/l/email-protection is Cloudflare email obfuscation (works with JS).
- Accessibility fails on all three pages: color contrast, unnamed links (logo, social icons), skip link target, no main landmark; heading order on HR Health Check and Contact.
- No new blog posts.

## Platform / security (40Two hosting)
- WordPress 7.1.3 live (generator tag; auto-update 2026-10-06). Cloudways scan (fetched 2026-10-06, before the update registered) lists WordPress Core 7.1.2 Contributor+ stored XSS via Imgur oEmbed (CVSS 6.5, not exploited, fixed in 7.1.3). All plugins and the active theme show no vulnerabilities.
- Active: Elementor 4.3.4, Elementor Pro 4.3.1, Hello Elementor 3.5.1, Breeze 2.6.1, Yoast SEO 28.6, Site Kit 1.189.0, Redirection 5.10.1, Object Cache Pro 1.25.5, Modern Image Formats 2.7.1, WP Mail SMTP 4.10.0, ManageWP Worker 4.9.38 (10 active plugins). mu-plugins: involvi-jquery-footer, involvi-no-jquery-migrate, involvi-turnstile-elementor.
- Still installed, inactive: Tenweb Init, 0 Worker, Forminator 1.57.3; themes Tenweb Website Builder, Twenty Twenty-Three, Twenty Twenty-Four, Twenty Twenty-Five.

## Action plan status (verified 2026-10-07)
- Done (5): 3, 4, 5, 7, 8. No new completions this week.
- In progress (9): 1 (GA4 + Search Console live; no GTM, no lead event), 6 (footer X icon and review links fixed; Contact X icon, Careers, CPHR, Resources card, /blog/ meta open), 9 (mobile 75 / 89 / 76), 10 (H1s done; post meta, titles, About duplicate open), 11 (228 of 244 on-page images without alt), 12 (Person on posts; no ProfessionalService or FAQPage), 18 (maps on 9 pages, none on Contact), 21 (inactive plugins and themes still installed), 22 (this run).
- Open (8): 2, 13, 14, 15, 16, 17, 19, 20.

## Next (40Two)
1. Breeze > File Optimization > Exclude JS: wp-includes/js/jquery/jquery.min.js (or drop involvi-jquery-footer.php), purge, warm, re-test (Best Practices back to 100).
2. Contact page: remove the Twitter icon from widget 39e50f7.
3. GA4 generate_lead on Elementor submit_success; mark as key event.
4. Search Console: request indexing for /hr-mergers-and-acquisitions/.
5. Category archives: noindex in Yoast or drop the category sitemap; fix the 2 redirecting entries.
6. Post descriptions (24), shorter title template, unique About title and description.
7. Maps on 9 pages to a static image or remove; alt text pass.
8. Delete inactive themes and plugins (export Forminator entries first).
9. Waiting on Ashley: privacy contact and retention (item 2), credentials line, Resources card titles, business name and Google Business Profile access, HR Health Check / JotForm direction (item 13).

## Crawl data
Per-URL crawl: `Attachments/Involvi/crawl_2026-10-07.csv` (36 pages and posts, 6 categories, 10 check URLs). Client report: `Attachments/Involvi/Involvi Website Review - October 2026 (Oct 7).pdf`.
