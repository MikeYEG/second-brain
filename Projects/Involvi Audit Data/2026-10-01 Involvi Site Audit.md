---
type: reference
client: Involvi HR
updated: 2026-10-01
tags: [involvi, site-audit, seo, performance, ux]
---

# Involvi site audit, 2026-10-01 (month 1)

Second monthly run, done a week early (Thursday) at Mike's request, ahead of the 2026-10-01 13:00 call with Ashley. Previous: [[2026-09-24 Involvi Site Audit]]. Client page: [[Involvi HR]]. Project: [[Involvi Website Refresh]].

Method: PageSpeed Insights UI (Lighthouse lab, mobile + desktop) in Chrome; crawl of all 38 sitemap pages and posts plus 8 taxonomy URLs and 8 spot-check URLs (46 sitemap URLs in 4 child sitemaps); live DOM checks on Home and Contact; Cloudways vulnerability scan (fetched 2026-09-30). Field data (CrUX): still none.

## Headline
- Nothing on the live site has changed since the baseline: all 38 pages and posts identical (titles, meta, headings, images, alt text, dates). 0 of 22 action items done; the proposal is not approved yet.
- Lab speed is the same or worse (no site change, so mostly run-to-run variance): Contact mobile 57 to 40, HR Health Check desktop 80 to 65, Home desktop 85 to 74.
- New: Essential Addons for Elementor Lite 6.8.4 XSS vulnerability (CVSS 6.5, disclosed 2026-10-01, fixed in 6.8.5). Elementor core updated 4.3.0 to 4.3.2 since baseline.
- New finding: "Take the test" on /hr-health-check/ links to involvi.ca/#hr-health-check; the homepage has no such anchor, so it lands at the top of the homepage.
- New finding: a YouTube embed (liVXEGu8kKk, in a popup or template) loads on every page, about 1 MB on Contact mobile.

## Scores

| Page | Mobile perf | Desktop perf | Accessibility | Best practices | SEO |
|---|---|---|---|---|---|
| Home | 56 | 74 | 88 | 100 | 92 |
| HR Health Check | 46 | 65 | 89 | 77 | 92 |
| Contact Us | 40 | 77 | 91 | 73 (desktop 96) | 100 |

## Core metrics (lab)

| Page | Device | FCP | LCP | TBT | CLS | Speed Index | Page weight |
|---|---|---|---|---|---|---|---|
| Home | Mobile | 6.3 s | 17.0 s | 120 ms | 0 | 8.2 s | 3,120 KiB |
| Home | Desktop | 1.2 s | 2.0 s | 280 ms | 0 | 1.8 s | 3,411 KiB |
| HR Health Check | Mobile | 10.7 s | 16.4 s | 410 ms | 0 | 10.7 s | 2,745 KiB |
| HR Health Check | Desktop | 1.0 s | 1.3 s | 960 ms | 0 | 1.6 s | 2,723 KiB |
| Contact Us | Mobile | 11.0 s | 18.7 s | 610 ms | 0 | 11.0 s | 4,669 KiB |
| Contact Us | Desktop | 1.2 s | 1.2 s | 370 ms | 0 | 1.6 s | 4,275 KiB |

Targets (Google "good"): LCP 2.5 s or less, CLS 0.1 or less, INP 200 ms or less; mobile perf score 80+.

## Change since last month

| Measure | 2026-09-24 | 2026-10-01 | Change |
|---|---|---|---|
| Mobile perf (Home / HRHC / Contact) | 56 / 44 / 57 | 56 / 46 / 40 | Contact worse |
| Desktop perf (Home / HRHC / Contact) | 85 / 80 / 80 | 74 / 65 / 77 | Worse (lab variance, no site change) |
| Mobile LCP (Home / HRHC / Contact) | 17.1 / 6.8 / 6.8 s | 17.0 / 16.4 / 18.7 s | Worse |
| Accessibility (Home / HRHC / Contact) | 88 / 89 / 91 | 88 / 89 / 91 | Same |
| Best practices (Home / HRHC / Contact) | 100 / 77 / 77 | 100 / 77 / 73 | Contact -4 (console error) |
| Pages with an H1 (of 38) | 3 | 3 | Same |
| Posts with meta description | 0 of 24 | 0 of 24 | Same |
| Titles over 60 characters | 25 of 38 | 25 of 38 | Same |
| Images missing alt | 235 of 251 | 235 of 251 | Same |
| Placeholder / lorem pages live | 5 | 5 | Same |
| Privacy policy | 404 | 404 | Same |
| Analytics (GA4 / GTM) | None | None | Same |
| New blog posts | 0 | 0 | Same (last Dec 2023) |
| Known vulnerabilities | 0 | 1 (Essential Addons, medium) | New |
| Action items done | 0 of 22 | 0 of 22 | Same |

## Speed root causes
- Render-blocking requests: est. 5.2 s savings on mobile Home, 4.8 s HR Health Check, 4.6 s Contact (41 render-blocking rows on Contact). Home loads 38 stylesheets and 32 scripts.
- Unused JavaScript: 672 KiB (Home, mobile), 688 KiB (HR Health Check). Three Elementor add-on packs still active plus Envato Elements.
- YouTube embed (liVXEGu8kKk) loads site-wide: 990 KiB transferred on Contact mobile; third-party cookies hold Best Practices at 73 to 77.
- Google Fonts still requested in every weight 100 to 900 incl. italics.
- Images: 98 KiB (mobile) / 470 KiB (desktop) savings on Home; 181 KiB desktop on HR Health Check.
- Home H1 still uses the Elementor fadeIn entrance animation (elementor-invisible on load).
- Two captcha stacks still load: Cloudflare Turnstile (site-wide, plus the hidden Elementor form) and invisible reCAPTCHA on the Forminator form.

## SEO findings
Unchanged from [[2026-09-24 Involvi Site Audit]]: /sample-page/ and /elementor-6/ live and in the sitemap; 3 lorem-ipsum post slugs; H1 only on Home (plus the 2 placeholder pages); no meta on 24 posts; About duplicates Home title/meta; 235 of 251 images without alt; /author/admin/ and /category/uncategorized/ indexable; schema Organization only, posts authored by "admin"; /privacy-policy/ 404; no GA4, GTM or Search Console meta tag (only Cloudflare Web Analytics). Category sitemap lists /category/hr/ and /category/hr-hotline/, which redirect to /blog/.

## UX / conversion findings
- Home H1 still fade-in animated; header has no tap-to-call (0 tel: links on Home; 2 on Contact).
- Contact form (Forminator) unchanged: first/last name, email, phone, message capped at 180 characters, file upload accepting images and other types; placeholder labels; honeypot present; hidden Elementor form still on the page (display none).
- HR Health Check buttons still go to four Microsoft Forms by company size; "Take the test" points to a missing homepage anchor.
- Twitter icon still links to the X login page. No new blog posts.
- Form traffic (40Two inbox): entries #530 and #531 (2026-09-22) were sales pitches; #532 (2026-09-28) a real referral lead.

## Platform / security (40Two hosting)
- WordPress 7.1.2, Elementor 4.3.2, Elementor Pro 4.3.0, Forminator 1.57.3. Scan fetched 2026-09-30.
- 1 vulnerability: Essential Addons for Elementor Lite 6.8.4, XSS (CVSS 6.5, patch priority 1, not known exploited), fixed in 6.8.5.
- Housekeeping unchanged: inactive plugins (Hummingbird, WPForms Lite, Akismet, Object Cache Pro, 10Web Init, 0 Worker, Hello Dolly) and themes; WPvivid + Cloudways backups; WP Remote + ManageWP Worker; Envato Elements active.

## Crawl data
Per-URL crawl: `Attachments/Involvi/crawl_2026-10-01.csv` (38 pages/posts + 3 check URLs; word counts run 2 higher than the baseline method). Client report: `Attachments/Involvi/Involvi Website Review - October 2026.pdf`.

## Re-scan 2026-10-01 14:00 (after Mike's first fixes)
Crawl (cache-busted, logged out), live DOM checks, PageSpeed Home, fresh Cloudways scan (20:00 UTC).

Fixed:
- Home H1 entrance animation removed; 0 elementor-invisible elements on Home (item 7).
- Essential Addons 6.8.5; Cloudways scan 0 vulnerabilities. Elementor 4.3.3, Elementor Pro 4.3.1, WP Mail SMTP 4.10.0.
- /sample-page/ and /elementor-6/ return 404 and are out of the sitemap; /author/admin/ 404, posts now by Ashley (schema Person "Ashley").
- GA4 live via Site Kit by Google 1.188.0 (gtag config + Site Kit content-events provider). No GTM.
- Google Fonts served locally; no 100 to 900 weight request.
- "Take the test" on /hr-health-check/ now points to #hr-health-check on the same page.
- WP Remote and WPvivid deactivated; 0 Worker, 10Web Init and Hello Dolly deleted.

Still open: privacy policy (404); lorem slugs; /author/ashley/ and /category/uncategorized/ indexable and in sitemaps (category sitemap also lists /category/hr/ and /category/hr-hotline/, which redirect); contact form (180 limit, 206 file types, hidden Elementor form, reCAPTCHA + Turnstile); no tel: or Book a call in header; Careers sentence, CPHR Candidate line, X login link, duplicate Resources card ("What To Do When an Employee Issue Starts Getting Complicated"), Google review link with trailing %20, /blog/ "reltated"; H1s (3 of 38), post meta 0 of 24, About duplicate title/meta; alt text 235 of 251; schema Organization only; Envato Elements still active; inactive plugins (Hummingbird, Akismet, Object Cache Pro, WPForms Lite, WP Remote, WPvivid) and themes (TT3, TT4, TT5, 10Web Builder) not deleted; DSC00806-scaled.jpg on Home; map on every page.

Speed, Home (PSI 13:58): mobile 46 / 88 / 77 / 92, FCP 5.7 s, LCP 11.1 s, TBT 520 ms, SI 6.4 s, 3,584 KiB; desktop 91 / 88 / 100 / 92, LCP 1.8 s, TBT 0 ms. Render-blocking est. 4.96 s. YouTube iframe (liVXEGu8kKk) in Elementor popup 8101 (HTML widget, opened by "Learn More") loads on every page: 995 KiB, ~750 KiB unused JS, third-party cookies (Best Practices 77 mobile).

### Popup 8101 video fix check (2026-10-01, afternoon)
Mike swapped the HTML-widget iframe for an Elementor Video widget with Lazy Load on (no image overlay, no privacy mode). YouTube no longer loads on page load. PSI Home mobile 46 to 58, Best Practices 77 to 100, TBT 520 to 0 ms, page weight 3,584 to 2,526 KiB, unused JS 754 to 220 KiB; desktop 89, BP 100. Regression: when the popup opens, the video box stays empty until the visitor scrolls (lazy-load observer does not fire on popup open). Fix: turn on Image Overlay (9:16 still) so the poster shows and the player loads on click; Privacy Mode optional.

## Re-scan 2026-10-02 03:00
Crawl of 42 sitemap URLs + check URLs (logged out), link check, live form/header checks, PageSpeed Home, HR Health Check, Contact, fresh Cloudways scan (0 vulnerabilities).

Scores (mobile / desktop): Home 65 / 98 (A11y 88, BP 100, SEO 100); HR Health Check 70 to 73 / 99 (A11y 89); Contact 74 warm, 56 on first hit after purge / 98 to 100 (A11y 91). Contact LCP 2.1 s warm; TBT 930 ms from Google Maps embed (323 KiB). Was 56 / 46 / 40 mobile on 2026-10-01 morning.

Fixed since the 14:00 re-scan: plugins down to 11, all active and current (Essential Addons, ElementsKit, Simple Cloudflare Turnstile, Hummingbird, WPForms, Akismet, WP Remote, WPvivid removed; Object Cache Pro now active); contact form labels visible, hidden Elementor form gone from Contact; Uncategorized gone; review links fixed; author archive redirects home.

Still open: privacy policy 404 (no footer link, no note at form); H1 on 1 of 12 pages, 0 of 24 posts (Single Post template uses H2 for the title); post meta 0 of 24; titles over 60 chars 25 (Home, About, 23 posts); About duplicates Home title and meta; alt text missing on 227 of 243 images; category sitemap lists 6 archives (hr and hr-hotline redirect to /blog/, other 4 thin with no meta); Careers "please to submit your resume"; About "CPHR Candidate"; Resources duplicate card; /blog/ meta "reltated"; header Contact Us still a plain menu link; schema Organization only; HR Health Check still Microsoft Forms; 4 inactive themes; Envato Elements active; no posts since 2023-12-14.

New: 8 blog posts link to involvimigration.amplomedia.com (dead host) and Terminate with Empathy shows a broken image from it; one post links http://www.involvi.ca/; hidden "New Form" Elementor form (widget 9d6c669, hidden on all devices, no captcha) on Learning and Development; "Our Team" menu link /about-us has no trailing slash (301 hop); HR Health Check "11 - 29Employees" missing space; contact form now honeypot-only (Turnstile plugin gone, no reCAPTCHA), First Name optional but Last name required; footer copyright has no company name; accessibility fails: CONTACT US button contrast, 10 unnamed links (logo, social icons), skip link target #content missing, no main landmark.

Caching note: requests that are not real browser page loads (fetch, crawlers) get Breeze-unoptimized HTML, and Varnish then serves that copy to everyone until it expires. My crawl did this to /contact-us/, /hr-health-check/, /careers/ and others; purged at 03:05. Warm key pages in a private window after each purge.

## Re-scan 2026-10-02 17:30 (after fix-guide items 1-4, 7, 8, Envato removal, image work)
Crawl of 42 sitemap URLs (cache-busted), link check, live checks, PageSpeed Home, HR Health Check, Contact (2 runs), About; Cloudways scan 0 vulnerabilities.

Scores (mobile / desktop): Home 68 / 98 (71 earlier today); HR Health Check 93 / 100 (LCP 2.9 s); Contact 68 warm, 58 cold / 98 to 100; About 65 / 97. Accessibility 88 to 90, Best Practices 100, SEO 100 (one Home mobile run showed a robots.txt fetch timeout; file is fine).

Done and verified: Envato Elements removed; Modern Image Formats 2.7.1 added (all img tags now WebP); Resources YouTube iframes lazy; Home map replaced by image with alt text; no links to the old migration site; L&D hidden form gone; header button; H1s.

New findings: Contact "Address" icon box (ac0fcb0) links to goo.gl/maps that opens the OLD office (4408 97 St NW Suite 2); Turnstile on the contact form adds about 650 KiB from challenges.cloudflare.com; CSS background images are not converted by Modern Image Formats: at-the-job-interview JPG 340 KB (2000x1125, media 228) in the "Our Guiding Principles" box on Home and 6 service pages, hero backgrounds office-building.jpg 729 KB (L&D), Edmonton skyline 668 KB (Recruitment), office-buildings.jpg 515 KB (Additional HR), lonely-illuminated-room 276 KB (HR Support); Home video overlay (widget 89cc019) uses DSC00806-scaled.jpg 327 KB at full resolution; Bill 32 post (463) links qp.alberta.ca (now redirects to kings-printer.alberta.ca).

Still open: privacy policy 404; Careers, About CPHR, Resources duplicate cards, /blog/ meta, footer copyright; first section headings still H3 after H1 on 11 pages (heading-order fails); About duplicates Home title and meta; post meta 0 of 24; categories still indexable and in sitemap; contrast, unnamed links (logos, social icons, team LinkedIn icons), skip link and main landmark; /about-us menu links; alt text 227 of 244; Contact live map (323 KiB); 9 other pages still embed a map; 4 inactive themes; Yoast site name empty, Site Icon still the wide logo.

## Re-scan 2026-10-03 22:50 MDT (progress report)
PageSpeed Home, HR Health Check, Contact (mobile / desktop, perf / A11y / BP / SEO): Home 75/89/96/100 and 99/89/96/100 (FCP 2.0 s, LCP 6.5 s, TBT 30 ms, SI 3.3 s, 881 KiB); HR Health Check 69/88/100/100 and 100/87/100/100 (FCP 3.3, LCP 6.6, 1,105 KiB; served an unoptimized Varnish copy: 23 stylesheets, age 30,251 s, X-Cache HIT); Contact 94/90/96/100 and 99/89/96/100 (FCP 2.1, LCP 2.6, TBT 90, 663 KiB). No CrUX data.
- Regression: console error "jQuery is not defined" at jquery-ui-core-js-before (WP inline jQuery.uiBackCompat = true). Breeze leaves inline scripts in place and appends minified files at the end of body, so with jQuery moved to the footer the inline runs first. Fix: add https://involvi.ca/wp-includes/js/jquery/jquery.min.js to Breeze > File Optimization > Exclude JS (keeps jQuery in its WordPress position), purge, warm, re-test; or remove involvi-jquery-footer.php.
- Cache: Varnish can hold Breeze-unoptimized HTML for hours (bot or non-browser first hit). Test on staging: Varnish off for the app (Breeze page cache only) or other fix.
- Crawl (42 sitemap URLs + 7 check URLs, cache-busted, logged out): all 200; H1 on 36 of 36 pages and posts (6 category archives have none); heading skips on 13; 0 of 24 post descriptions; 25 titles over 60; Home title 78 chars, About duplicates Home title and description; 6 category archives indexable; footer has no privacy link, copyright "© 2026" with no company name; menu links /about-us without slash (all pages); live map iframes on 9 pages (About, Careers, Additional HR, Recruitment, L&D, HR Support, HR Health Check, Compensation, Resources); Contact Address link opens directions to 2707 Ellwood Dr SW (fixed); /privacy-policy/, /terms-of-service/, /terms-of-use/ 404; placeholder and author URLs 404.
- Still open content: Careers "please to submit your resume"; About "CPHR Candidate"; Resources duplicate card title (3 occurrences); /blog/ "reltated"; X icon links to the login page; HR Health Check still 4 Microsoft Forms; Site Icon still the wide logo (Ativo-1); no posts since 2023-12-14.
- Alt text: media library 117 of 165 images have alt; on pages, missing on logos Ativo-1/Ativo-2 and about 22 photos (blog featured images, DSC00806, LSP_2475); icon.png decorative.
- Platform: Cloudways scan 2026-10-03, 0 vulnerabilities; 10 active plugins; Forminator inactive (REST namespace gone); inactive themes Tenweb Website Builder, TT3, TT4, TT5; Tenweb Init and 0 Worker still listed (inactive).
