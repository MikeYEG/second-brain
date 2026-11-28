---
type: reference
client: Involvi HR
updated: 2026-11-04
tags: [involvi, site-audit, seo, performance, ux]
---

# Involvi site audit, 2026-11-04 (month 3, scheduled run)

Scheduled 1st-Wednesday review. Previous: [[2026-10-07 Involvi Site Audit]]. Baseline: [[2026-09-24 Involvi Site Audit]]. Client page: [[Involvi HR]]. Project: [[Involvi Website Refresh]].

Method: PageSpeed Insights UI (Lighthouse lab), two runs per page (mobile and desktop) about 09:05 to 09:25 MST, best run reported with both runs shown; crawl of all 48 sitemap URLs (30 posts, 12 pages, 6 categories) plus 10 check URLs, logged out; DOM checks on Home, Contact, HR Health Check, About, Careers, Resources; link check (58 internal, 34 external); Cloudways vulnerability scan (fetched 2026-11-03, read only). Search Console not checked this run. Field data (CrUX): still none.

## Headline
- Mobile speed is at target on two of three pages: Home 100 (runs 89 and 100) and Contact 100 (both runs), up from 75 and 76. Desktop 100 on all three. HR Health Check mobile is 72 on both runs (89 best on 2026-10-07, other run 72 then); its LCP is the 800 x 800 "brainstorming team" image at 6.6 s.
- New security item: Elementor 4.3.5 (live, per generator tag) has a Cross Site Scripting vulnerability, CVSS 7.1, not known exploited, disclosed 2026-11-04, fixed in 4.3.6. Hosting task for 40Two. WordPress core 7.1.4 and every other plugin and theme are clean.
- Blog restarted: 6 newsletter posts live (4 published 2026-10-21, backdated Jul 15, Jul 16, Oct 20, Oct 21; 2 scheduled posts went live Oct 22 and Oct 23). All 6 have meta descriptions, titles under 60 characters, one H1, Article + Person schema. First new posts since 2023-12-14.
- About page updated 2026-11-02: Ashley now "BComm, CPHR & SHRM-SCP" (the "CPHR Candidate" line is gone) and a team section with Ann-Marie Boivin, Teresa Michaelson, Cole Groeneveld and Kendra Taylor.
- Home is being served from a Varnish copy (age about 35 h) without Breeze file optimization: 22 separate stylesheets instead of one Breeze file. That copy scored 89 and 100 and has no "jQuery is not defined" console error (Best Practices 100). HR Health Check and Contact still use the Breeze file and still log the error (Best Practices 96).
- Action plan: still 5 of 22 done; 10 in progress (19 moved from open with the new posts), 7 open. Nothing new verifiably finished.
- Still open from last month: Contact "Follow Us" X icon to the X login page, Careers sentence, Resources duplicate card, /blog/ "reltated", About duplicate title and description, no privacy policy, no GA4 lead event.

## Scores

| Page | Mobile perf (runs) | Desktop perf (runs) | Accessibility (m / d) | Best practices | SEO |
|---|---|---|---|---|---|
| Home | 100 (89, 100) | 100 (100, 100) | 89 / 89 | 100 | 100 |
| HR Health Check | 72 (72, 72) | 100 (95, 100) | 88 / 87 | 96 | 100 |
| Contact Us | 100 (100, 100) | 100 (100, 97) | 90 / 89 | 96 | 100 |

Agentic Browsing still 1/2 on all pages.

## Core metrics (lab, best run)

| Page | Device | FCP | LCP | TBT | CLS | Speed Index | Page weight |
|---|---|---|---|---|---|---|---|
| Home | Mobile | 1.2 s | 1.2 s | 90 ms | 0.004 | 1.9 s | 810 KiB |
| Home | Desktop | 0.3 s | 0.7 s | 20 ms | 0.001 | 0.7 s | 987 KiB |
| HR Health Check | Mobile | 2.4 s | 6.6 s | 50 ms | 0 | 4.2 s | 1,173 KiB |
| HR Health Check | Desktop | 0.3 s | 0.6 s | 20 ms | 0.001 | 0.5 s | 1,221 KiB |
| Contact Us | Mobile | 1.1 s | 1.1 s | 90 ms | 0.013 | 1.2 s | 665 KiB |
| Contact Us | Desktop | 0.3 s | 0.3 s | 70 ms | 0 | 0.5 s | 665 KiB |

Other runs: Home mobile 89 (FCP 2.5, LCP 2.5 s, TBT 70 ms, SI 5.6 s; LCP is the H1 with 2,550 ms render delay); HR Health Check mobile 72 (LCP 6.7 s, SI 3.8 s); HR Health Check desktop 95 (LCP 1.4 s); Contact mobile 100 (TBT 80 ms, SI 1.4 s); Contact desktop 97 (CLS 0.084).

Targets (Google "good"): LCP 2.5 s or less, CLS 0.1 or less, INP 200 ms or less; mobile perf score 80+.

## Change since last month

| Measure | 2026-09-24 | 2026-10-07 | 2026-11-04 | Change |
|---|---|---|---|---|
| Mobile perf (Home / HRHC / Contact) | 56 / 44 / 57 | 75 / 89 / 76 | 100 / 72 / 100 | +25 / -17 / +24 |
| Desktop perf | 85 / 80 / 80 | 100 / 99 / 100 | 100 / 100 / 100 | Held at 100 |
| Mobile LCP | 17.1 / 6.8 / 6.8 s | 6.5 / 3.5 / 5.7 s | 1.2 / 6.6 / 1.1 s | Home and Contact under 2.5 s; HRHC worse |
| Mobile page weight | 3,121 / 2,752 / n.a. KiB | 882 / 1,174 / 665 KiB | 810 / 1,173 / 665 KiB | Home -8%; others same |
| Accessibility (mobile) | 88 / 89 / 91 | 89 / 88 / 90 | 89 / 88 / 90 | Same |
| Best practices | 100 / 77 / 77 | 96 / 96 / 96 | 100 / 96 / 96 | Home clear (unoptimized copy); jQuery error on HRHC and Contact |
| SEO | 92 / 92 / 100 | 100 / 100 / 100 | 100 / 100 / 100 | Same |
| Pages and posts with one H1 | 3 of 38 | 36 of 36 | 42 of 42 | All 6 new posts too |
| Posts with meta description | 0 of 24 | 0 of 24 | 6 of 30 | +6 (the new posts); old 24 still none |
| Titles over 60 characters | 25 of 38 | 25 of 36 | 25 of 42 | Same; new posts 47 to 58 |
| Images missing alt (pages and posts) | 235 of 251 | 228 of 244 | 248 of 276 | New posts add 4 of 5 each; old 36: 224 of 246 |
| Placeholder / lorem pages live | 5 | 0 | 0 | Same |
| Privacy policy | 404 | 404 | 404 | Same |
| Analytics | None | GA4 + Search Console, no lead event | GA4 (GT-55V939RW) + Search Console, no lead event, no GTM | Same |
| New blog posts | 0 | 0 | 6 | First since 2023-12-14 |
| Known vulnerabilities | 0 | 0 (patched) | 1 (Elementor 4.3.5 XSS, CVSS 7.1) | New, fix is update to 4.3.6 |
| Action items done | 0 of 22 | 5 of 22 | 5 of 22 | Same (10 in progress, 7 open) |

## Speed root causes
- HR Health Check mobile: LCP is the hero image (brainstorming-team-working..., 800 x 800, fetchpriority high). Lab LCP 6.6 to 6.7 s on both runs; observed breakdown is small (TTFB 0 to 10 ms, load delay 150 to 420 ms, render delay 800 to 1,120 ms), so the simulated network chain (render-blocking CSS, 225 KiB unused JS) is what pushes it out. Image delivery savings only 17 KiB.
- Render-blocking CSS: Home (unoptimized copy) loads 22 stylesheets, est. savings 480 to 870 ms mobile; HRHC and Contact load the single Breeze file (Contact est. 260 to 270 ms).
- Unused JavaScript 174 to 225 KiB and unused CSS 22 to 24 KiB on every page; legacy JavaScript 10 KiB.
- Images: Home 29 KiB (mobile) / 175 KiB (desktop) savings; HRHC 99 KiB desktop. Home desktop LCP is the YouTube cover image overlay (0.7 s).
- Live Google Maps iframes still on 9 pages (About, Careers, Additional HR, Recruitment, L&D, HR Support, HR Health Check, Compensation, Resources). Home, Contact and Blog have none.
- Console error "jQuery is not defined" at jquery-ui-core-js-before on HRHC and Contact only. Home's unoptimized copy loads jQuery in order and has no error, which points at Breeze's script reordering.

## SEO findings
- Sitemaps: post 30, page 12, category 6. All 42 pages and posts return 200, self-canonical, no noindex, one H1 each.
- Meta descriptions: 12 of 12 pages, 6 of 30 posts (the new ones). About duplicates the Home title and description. /blog/ description still has "reltated".
- Titles over 60 characters: 25 (Home and About at 78, 23 old posts). New posts 47 to 58.
- Category archives: 4 indexable thin archives with no H1 or description; /category/hr/ and /category/hr-hotline/ still listed in the category sitemap but redirect to /blog/; 26 post links still point to /category/hr/.
- Schema: pages WebPage, BreadcrumbList, WebSite, Organization (Home adds ImageObject); posts Article, WebPage, ImageObject, BreadcrumbList, WebSite, Organization, Person. No ProfessionalService / LocalBusiness, no FAQPage (the new posts have Q&A sections that could carry FAQPage).
- Check URLs: /privacy-policy/, /terms-of-service/, /sample-page/, /elementor-6/, /author/admin/, /category/uncategorized/ all 404; 3 lorem slugs redirect to the new slugs; /author/ashley/ redirects home.
- Analytics: Site Kit Google tag GT-55V939RW on every page; no Tag Manager; no generate_lead in page source (only the Turnstile mu-plugin listens to submit_success).
- Generator: WordPress 7.1.4, Site Kit 1.191.0, Elementor 4.3.5.

## UX / conversion findings
- Home H1 has no entrance animation (_animation none, 0 elementor-invisible elements).
- Contact form (Elementor Pro): First, Last, Email required; Phone, Message, Upload optional; visible labels on all; no message limit; honeypot + Turnstile. No privacy note beside the form.
- HR Health Check: still four buttons to Microsoft Forms by company size; "11 - 29Employees" still missing a space; "Take the test" jumps to #hr-health-check.
- Header: no tap-to-call links (Ashley's choice); menu "Our Team" still links /about-us without the slash (301 hop, 46 pages). Recruitment Packages still not in the menu.
- Footer: Instagram, LinkedIn, Facebook; no privacy link; copyright "© 2026 | All rights reserved." with no company name.
- Contact "Follow Us" icons still include twitter.com/i/flow/login (widget 39e50f7).
- Content: About CPHR line fixed and team section added (2026-11-02). Still open: Careers "please to submit your resume"; Resources duplicate card "What To Do When an Employee Issue Starts Getting Complicated" (twice; a new "Start Here: Common HR Questions Answered" card was added 2026-10-29).
- Links: no broken internal links (only /about-us and the 2 category redirects); 33 of 34 external links reachable; the X login link is the exception. No amplomedia links left.
- New posts: 6, listed on /blog/ and in post-sitemap.xml; each credits its Unsplash photo.
- Accessibility fails on all three pages: color contrast, unnamed links, skip link target, no main landmark; heading order on HR Health Check and Contact.

## Platform / security (40Two hosting)
- Cloudways scan (fetched 2026-11-03): 1 vulnerable item. Elementor Website Builder 4.3.5, "Cross Site Scripting (XSS)", CVSS 7.1, affected up to 4.3.5, fixed in 4.3.6, not exploited, patch priority 2, disclosed 2026-11-04. Recommendation: update to 4.3.6.
- WordPress 7.1.4 (from 7.1.3). Updated since last month: Breeze 2.6.4, Yoast SEO 28.8, Site Kit 1.191.0, Elementor Pro 4.3.2, Elementor 4.3.5, Object Cache Pro 1.26.0, WP Mail SMTP 4.10.3, ManageWP Worker 4.9.39. Redirection 5.10.1 and Modern Image Formats 2.7.1 unchanged.
- Still installed, inactive: Tenweb Init 1.20.23, 0 Worker, Forminator 1.58.4; themes Tenweb Website Builder, Twenty Twenty-Three, Twenty Twenty-Four, Twenty Twenty-Five.
- Varnish: Home copy about 35 h old and missing Breeze minification; other pages served the Breeze-optimized copy.

## Action plan status (verified 2026-11-04)
- Done (5): 3, 4, 5, 7, 8. No new completions.
- In progress (10): 1 (GA4 + Search Console; no GTM, no lead event), 6 (CPHR line fixed 2026-11-02; Contact X icon, Careers, Resources card, /blog/ meta open), 9 (mobile 100 / 72 / 100; HRHC below 80), 10 (H1s done, 6 of 30 post descriptions; old posts, titles, About open), 11 (248 of 276 images without alt), 12 (Person on posts; no ProfessionalService or FAQPage), 18 (maps on 9 pages), 19 (6 newsletter posts live Oct 2026), 21 (inactive plugins and themes still installed), 22 (this run).
- Open (7): 2, 13, 14, 15, 16, 17, 20.

## Next (40Two)
1. Update Elementor to 4.3.6 (backup first), then re-run the Cloudways scan.
2. Purge the Home Varnish copy, check Breeze File Optimization after the 2.6.4 update, then A/B test Breeze JS minify/combine off: the unoptimized Home scored 89 to 100 with no console error.
3. HR Health Check hero image: smaller mobile source (or swap for a lighter image) and re-test; target mobile 80+.
4. Contact page: remove the Twitter icon from widget 39e50f7.
5. GA4 generate_lead on Elementor submit_success; mark as key event.
6. Category archives: noindex in Yoast or drop the category sitemap; repoint the 26 /category/hr/ post links.
7. Descriptions for the 24 old posts, shorter title template, unique About title and description.
8. Maps on 9 pages to a static image or remove; alt text pass including the post template images.
9. Delete inactive themes and plugins (export Forminator entries first).
10. Waiting on Ashley: privacy contact and retention (item 2), Careers wording, Resources card titles, business name and Google Business Profile access, HR Health Check / JotForm direction (item 13).

## Crawl data
Per-URL crawl: `Attachments/Involvi/crawl_2026-11-04.csv` (42 pages and posts, 6 categories, 10 check URLs). Client report: `Attachments/Involvi/Involvi Website Review - November 2026.pdf`.
