---
type: project
status: active
tags: [involvi, 40two, website, seo, performance]
updated: 2026-11-27
---

# Involvi Website Refresh

Client: [[Involvi HR]] (Ashley McKarney, ashley@involvi.ca). Hosting: [[Cloudways Hosting]] (40Two-ClientSites-2, server 775299, app 6661478). Business: [[40Two]].

## Goal
Fix involvi.ca speed, SEO hygiene and lead tracking, then refresh the design once Involvi confirms its goals. Proposed to Ashley 2026-09-24; not yet approved.

## Current state
- Month 3 audit 2026-11-04 (scheduled run): [[2026-11-04 Involvi Site Audit]]. Mobile 100 / 72 / 100 (Home / HR Health Check / Contact), desktop 100 on all three; still 5 of 22 done, 10 in progress, 7 open. New: Elementor 4.3.5 XSS (CVSS 7.1, fixed in 4.3.6, hosting task); HR Health Check mobile down from 89 to 72 (hero image LCP 6.6 s); Home served from a Varnish copy without Breeze optimization (scores 89 to 100, no jQuery error). Wins: 6 blog posts live, About CPHR line fixed and team section added (2026-11-02). Report: `Attachments/Involvi/Involvi Website Review - November 2026.pdf`; email: unsent draft in 40Two Outlook Drafts, "involvi.ca monthly review (November)".
- Blog drafts 2026-10-21: 6 unpublished posts on involvi.ca from the July and October newsletters (9027 Value of an HR Consultant, 9028 HR risk, 9029 Leadership Playbook, 9030 Skills-Based Hiring, 9031 Disability Management, 9032 AI in the Workplace). Ashley as author, Yoast title, description and keyphrase set, Q&A sections, internal links, sources checked. Featured images added (Unsplash, credited). Published 2026-10-21 at Mike's request: Disability Management Jul 15, AI in the Workplace Jul 16, Value of an HR Consultant Oct 20, Skills-Based Hiring Oct 21 (published, backdated to the newsletter dates); Protecting Your Business Oct 22 and Leadership Playbook Oct 23 (scheduled, 9:00 AM MDT).
- Progress report 2026-10-04 (UTC; Oct 3 evening Edmonton): `Attachments/Involvi/Involvi Progress Report - October 4, 2026.pdf` (12 pages). 5 of 22 done (3, 4, 5, 7, 8), 9 in progress (1, 6, 9, 10, 11, 12, 18, 21, 22), 8 open (2, 13 to 17, 19, 20). Email: unsent draft in 40Two Outlook Drafts, "involvi.ca progress update (October 4)" (attach the PDF).
- Month 2 audit 2026-10-07 (first scheduled run): [[2026-10-07 Involvi Site Audit]]. Mobile 75 / 89 / 76 (Home / HR Health Check / Contact), desktop 99 to 100; still 5 of 22 done, 9 in progress, 8 open. Contact mobile below the Oct 3 check (94); jQuery console error still open; Contact "Follow Us" X icon missed; Search Console duplicate-canonical warning on /hr-mergers-and-acquisitions/; WP core XSS flagged by Cloudways already patched (auto-update to 7.1.3, 2026-10-06). Report: `Attachments/Involvi/Involvi Website Review - October 2026 (Oct 7).pdf`; email: unsent draft in 40Two Outlook Drafts, "involvi.ca monthly review (October 7)".
- Baseline audit 2026-09-24: [[2026-09-24 Involvi Site Audit]]. Mobile perf 44 to 57, desktop 80 to 85, no analytics, SEO hygiene gaps, security clean.
- Month 1 audit 2026-10-01 (run early, before the discovery call): [[2026-10-01 Involvi Site Audit]]. No site changes, 0 of 22 done; mobile perf 40 to 56, desktop 65 to 77 (lab variance). New: Essential Addons 6.8.4 XSS (fixed in 6.8.5, hosting task), broken "Take the test" anchor on HR Health Check, site-wide YouTube embed (~1 MB on Contact).
- Re-scan 2026-10-01 14:00 after Mike's first fixes: done = H1 animation off (item 7), Essential Addons 6.8.5 (0 vulns), Sample Page + Elementor #6 gone (404, out of sitemap), posts reassigned to Ashley (/author/admin/ gone), GA4 live via Site Kit 1.188.0, Google Fonts local, "Take the test" anchor fixed, WP Remote + WPvivid deactivated, 0 Worker / 10Web Init / Hello Dolly deleted. Home desktop 74 to 91, mobile 46 (LCP 17.0 to 11.1 s, TBT 120 to 520 ms). Biggest remaining speed item: YouTube iframe in Elementor popup 8101 (HTML widget) loads on every page (~1 MB, third-party cookies). To-do list in [[2026-10-01 Involvi Site Audit]].
- October report: `Attachments/Involvi/Involvi Website Review - October 2026.pdf`. Review email: unsent draft in 40Two Outlook Drafts, "involvi.ca October scorecard" (attach the PDF). Deck: cover, summary, scorecard, speed, platform and roadmap slides updated to October.
- Client report: `Attachments/Involvi/Involvi Website Review - September 2026.pdf` (13 pages).
- Deck: "Involvi Website Review" Slides artifact, 16 slides (https://claude.ai/artifact/HZwFqkaZ2YPfqxiEhMm96K). Private until shared from its Share menu.
- Offer email: unsent draft in the 40Two Outlook Drafts to ashley@involvi.ca, "involvi.ca review: speed, SEO and a few quick wins". Attach the PDF before sending.
- Monthly re-audit: scheduled task "Monthly Involvi site review (1st Wednesday)", 9:00 AM America/Edmonton, bound to the Windows PC with this vault attached. Fires every Wednesday and exits unless the day is 1 to 7. First real run 2026-10-07.
- Recurring client meeting: monthly, 30 min, 2nd Wednesday (week after each audit). Agenda: [[Involvi Monthly Check-in Agenda]].

## Action items (priority order)

### Priority 1: quick wins, weeks 1 to 2
- [ ] 1. GA4 + Tag Manager with conversion events (form submits, Health Check starts, phone and email clicks); Search Console access (GA4 + Search Console live via Site Kit 2026-10-01; no GTM; Site Kit conversion tracking does not support Elementor forms, so a generate_lead event on Elementor submit_success is still needed)
- [ ] 2. Privacy policy page, linked in the footer and beside every form
- [x] 3. Remove Sample Page and Elementor #6; noindex author and "Uncategorized" archives (done 2026-10-02)
- [x] 4. Rename the 3 lorem-ipsum post slugs with 301 redirects (done 2026-10-01)
- [x] 5. Contact form: remove the 180-character limit, restrict or drop uploads, visible labels, remove the hidden Elementor form (done 2026-10-03: Elementor Pro form, template 8975, Turnstile mu-plugin)
  - [x] Test swapping Forminator for an Elementor Pro Form (fewer plugins and scripts); remove Forminator if it covers the same needs (added 2026-10-01)
- [ ] 6. Content errors: Careers sentence + apply email, Ashley's CPHR line, Twitter/X link, duplicated Resources card text, review links, /blog/ meta typo (review links fixed 2026-10-02; footer X icon removed 2026-10-05, Contact page "Follow Us" X icon still live 2026-11-04; CPHR line fixed on About 2026-11-02)
- [x] 7. Turn off entrance animations on above-the-fold headings (done 2026-10-01)
- [x] 8. ~~Tap-to-call phone + "Book a call" header button~~ Ashley wants the contact form as the only contact route (2026-10-01): make the header "Contact Us" a button instead (done 2026-10-02)

### Priority 2: speed and SEO foundations, weeks 2 to 6
- [ ] 9. Speed pass: defer/combine CSS and JS, trim + self-host fonts, drop unused add-on packs, WebP images, click-to-load YouTube and maps, captcha only on form pages (target mobile 80+)
- [ ] 10. One H1 per page and post; meta descriptions for 24 posts; shorter titles; unique About title/meta
  - [ ] Site title in Google shows only "Involvi": align site name (Yoast "Involvi HR Consulting" vs Business Profile "Involvi Consulting"), shorten home title, square favicon (added 2026-10-01)
- [ ] 11. Alt text on all meaningful images
- [ ] 12. Schema: LocalBusiness/ProfessionalService, FAQPage on 5 pages, Ashley as post author
- [ ] 13. HR Health Check on-site (branded form, thank-you page, confirmation email, tracked)
- [ ] 14. Accessibility: button contrast, labelled icons, skip link, heading order

### Priority 3: refresh for conversion, weeks 6 to 12
- [ ] 15. Rewrite homepage and service copy (audience, outcomes, process, "starting at" pricing)
- [ ] 16. Proof: full-name testimonials, Google reviews, logos, 2 to 3 case studies, CPHR/SHRM badges, Edmonton Chamber feature
- [ ] 17. Pages for Investigations and HR Metrics & Reporting; Recruitment Packages in menu; simpler nav
- [ ] 18. Map on Contact only

### Priority 4: grow and maintain, ongoing
- [ ] 19. Restart Insights: 1 to 2 posts a month, Q&A format; refresh best 2023 posts (6 posts from the July and October newsletters: 4 published 2026-10-21 backdated to newsletter dates, 2 scheduled Oct 22 and 23; all 6 verified live 2026-11-04)
- [ ] 20. Google Business Profile tune-up and review-request routine
- [ ] 21. Housekeeping: inactive plugins/themes, one management plugin, one backup method, remove Envato Elements
- [ ] 22. Monthly scorecard + 30-minute check-in

## Open questions
- 17 questions for Ashley are in the report. The three that shape scope: why a refresh now; what the site should achieve in 12 months; credibility site vs lead generator (lead generation was the goal in the earlier SEO/CRO project).
- Pricing for the work not yet set.

## Links
- [[Involvi HR]] · [[Cloudways Hosting]] · [[2026-09-24 Involvi Site Audit]] · [[Involvi Monthly Check-in Agenda]]

## Log
- 2026-09-24: Baseline UX/speed/SEO audit; client PDF report; 16-slide deck; offer email drafted (unsent); monthly re-audit task and recurring check-in agenda created.
- 2026-10-01: Month 1 re-audit run early for the 13:00 discovery call; no site changes, 0 of 22 done; new Essential Addons vuln and broken Health Check anchor; October PDF, deck update, review email draft; call questions and post-call technical plan in [[Involvi Monthly Check-in Agenda]].
- 2026-10-01: Re-scan after Mike's first fixes: item 7 done; items 1, 3, 6, 9, 12, 21 in progress; vuln cleared; post-fix to-do list added to the audit note.
- 2026-10-01: Late check: item 4 done (lorem slugs 301 to new slugs); author archive redirects to home and author sitemap gone; Uncategorized empty but still live (default category, needs Settings > Writing change before delete); contact form now 200-word limit, hidden Elementor form gone, uploads 11 types (trim to pdf/doc/docx), labels still placeholder-only; popup video still no image overlay. PageSpeed Home 61 mobile / 90 desktop; speed plan sent.
- 2026-10-01: ElementsKit Lite removed: testimonials rebuilt as Elementor template 8839 on 10 pages, 176 icons moved to Font Awesome, plugin deactivated (backup taken first). Elementor saves show a parse error while CSS Print Method is Internal Embedding.
- 2026-10-01: CSS Print Method back to External File (fixes editor save errors). PageSpeed Home after ElementsKit removal: mobile 65 and 71, desktop 98, BP 100, SEO 100.
- 2026-10-01: Speed plugin research: Breeze has no unused/critical CSS and only delays inline JS; Cloudways Cloudflare Enterprise ($4.99/mo) adds edge cache + Polish but not the render-blocking fix (Varnish HIT already ~80 ms). Shortlist: Perfmatters on top of Breeze/Varnish ($29.95/yr, local RUCSS, Delay All JS, Script Manager) first; WP Rocket ($59.95/yr) or FlyingPress ($59/yr) as all-in-one replacements for Breeze. Free first: Turnstile Elementor integration off (loads on Home), resize hero/DSC images, test removing jQuery Migrate (Contact page relies on a load-after-event shim). Test on Cloudways staging.
- 2026-10-02: Re-scan: mobile Home 65, HR Health Check 70 to 73, Contact 74 (desktop 98 to 100), 0 vulns, 11 plugins all current. New: dead involvimigration.amplomedia.com links in 8 posts, hidden form on L&D, form honeypot-only. Action list in [[2026-10-01 Involvi Site Audit]] (Re-scan 2026-10-02).
- 2026-10-02: Fix guide for the re-scan action list: [[2026-10-02 Involvi Fix Guide]].
- 2026-10-02: Fix guide items 1, 2, 3, 4, 7 done and verified; item 8 H1s done, H3 -> H2 follow-up open.
- 2026-10-02: Re-scan 17:30: HR Health Check mobile 93; Contact Address link points to the old office; background images and Turnstile are the next speed items (fix guide item 15).
- 2026-10-02: Home mobile varies 65 to 81 between runs; plan: shrink the two 330 KB background images, remove jQuery Migrate except on Contact (mu-plugin), then Perfmatters test.
- 2026-10-02: Forminator is the only thing that needs jQuery Migrate; moving the contact form to Elementor Pro Form lets Migrate go site-wide. Turnstile for Elementor needs a plugin or custom mu-plugin (no native support).
- 2026-10-02: Contact form migration prepared: Elementor template 8975, Turnstile and Migrate mu-plugins in Attachments/Involvi/mu-plugins. Next: Mike uploads Turnstile file with keys, Claude swaps the form on Contact, Mike sends a test, then export Forminator entries, deactivate Forminator, upload Migrate file.
- 2026-10-03: Forminator replaced by Elementor form (template 8975 via Template widget) with Turnstile mu-plugin; jQuery Migrate removed site-wide. Mobile: Home 71 to 73, HR Health Check 63 to 71, Contact 61 to 62. Next: Contact map to image, Guiding Principles image, remove 10WEB mu-plugin.
- 2026-10-03: Home speed plan written ([[2026-10-03 Involvi Home Speed Steps]]): jQuery-to-footer mu-plugin (involvi-jquery-footer.php, tested, waiting on Mike's upload), cover image for the second YouTube video, smaller Guiding Principles image, LSP photo at 768. Decision: leave Google Analytics undelayed (async already; no field data, so the lab score doesn't affect ranking).
- 2026-10-03: Mike uploaded the jQuery-footer mu-plugin, added the second video cover and swapped the Guiding Principles image on Home (340 KB to 65 KB WebP). PSI mobile 69 and 66: render-blocking down to the CSS file and LCP better, but FCP and Speed Index worse, so no score gain yet; A/B test planned before deciding to keep the jQuery file.
- 2026-10-03: Progress check (PSI run 22:50 MDT): mobile Home 75, HR Health Check 69 (Varnish served an unoptimized copy, age 8.4 h), Contact 94; desktop 99 / 100 / 99; SEO 100; BP 96 on Home and Contact from "jQuery is not defined" at jquery-ui-core-js-before (Breeze moves minified scripts below inline ones once jQuery is in the footer). Crawl: H1 36 of 36, 0 of 24 post descriptions, 25 titles over 60, About duplicates Home title, 6 categories indexable, maps on 9 pages, Contact Address now 2707 Ellwood. Media alt 117 of 165. Cloudways 0 vulns. Progress PDF and unsent email draft to Ashley created.
- 2026-10-04: Progress report v2: policy examples switched to Field Law (privacy, Alberta) and Osler (terms; privacy model for GA and outside-Canada providers). Ashley already has GA4 and Search Console access (Mike, 2026-10-04).
- 2026-10-07: Monthly review (scheduled run): mobile 75 / 89 / 76, desktop 100 / 99 / 100; no new items done (5 of 22); regressions: Contact mobile 94 to 76, jQuery console error still open, Contact X icon; Search Console 29 indexed, 586 impressions, 1 duplicate-canonical page. Audit note, crawl CSV, client PDF, deck update and unsent email draft.
- 2026-10-21: Newsletter-to-blog: 6 SEO drafts created on involvi.ca via REST in Chrome (9027 Value of an HR Consultant, 9028 HR risk, 9029 Leadership Playbook, 9030 Skills-Based Hiring, 9031 Disability Management, 9032 AI in the Workplace); all draft status, blocks valid, 11 internal links 200, published count still 24. Stats updated where the newsletter figure didn't match its source (chronic conditions 59% per 2025 Benefits Canada Healthcare Survey; hidden AI use 57% per KPMG/Melbourne 2025); Ontario notice case named (Grimaldi v. CF+D, under 5 months' service). Skills-Based Hiring links Monica's full PDF on Mailchimp (not read; robots-blocked).
- 2026-10-21: Featured images for the 6 blog drafts: Unsplash photos (free licence, no Unsplash+), 1200x800 JPEG, media 9033 to 9043 (odd IDs) with alt text, caption credit and licence note; credit line "Featured image: Photo by X on Unsplash" added under each author note. Photographers: Amy Hirschi, Scott Graham, Vitaly Gariev (2), LinkedIn Sales Solutions, Swello. Still drafts; published count 24.
- 2026-10-21: At Mike's request, reverted the stat edits to the newsletter wording: Robert Half ("has gotten harder", "more than half"), Ontario case unnamed ("just five months of service", 5.5 months), "Half of employees" with chronic conditions and mental health as the driver of short- and long-term claims, "Nearly 70%" not disclosing AI use. Removed the Benefits Canada, Sun Life, HR Reporter and KPMG source lines that went with the replaced figures; Robert Half link kept.
- 2026-10-21: Published the newsletter posts, staggered one day apart from each newsletter's send date (July date unknown, Mike chose Jul 15; October sent Oct 20): Disability Management Jul 15, AI in the Workplace Jul 16, Value of an HR Consultant Oct 20, Skills-Based Hiring Oct 21 (published, backdated to the newsletter dates); Protecting Your Business Oct 22 and Leadership Playbook Oct 23 (scheduled, 9:00 AM MDT). All 4 live return 200, show on /blog/ and in post-sitemap.xml. Site timezone is UTC, so post times show 15:00. Check Oct 23 that both scheduled posts went live (WP-Cron).
- 2026-11-04: Monthly review (scheduled run): mobile 100 / 72 / 100, desktop 100 / 100 / 100; no new items done (5 of 22; item 19 now in progress); regressions: HR Health Check mobile 89 to 72, new Elementor 4.3.5 XSS (update to 4.3.6), Home Varnish copy without Breeze; still open: Contact X icon, Careers, Resources card, privacy policy, lead event. Audit note, crawl CSV, November PDF, deck update and unsent email draft.
- 2026-11-27: Blog readability per Ashley (Nov 26): Single Post template 514 post-content widget 18px, colour #071033 (was 16px inherited, #5F6EA5); backup of the old _elementor_data at ~/claude-backups on CS-2; Elementor CSS + Breeze purged; verified 18px navy on live posts. Published 9057 "Let Them Get It Wrong" (https://involvi.ca/let-them-get-it-wrong/), shows on /blog/.
