---
type: reference
client: Involvi HR
updated: 2026-11-17
tags: [involvi, site-audit, seo, performance]
---

# Involvi site audit, 2026-11-17 (ad hoc, for the 2026-11-18 check-in)

Previous: [[2026-11-04 Involvi Site Audit]]. Project: [[Involvi Website Refresh]].

Method: PageSpeed Insights UI, one mobile run per page (~4:50 PM MDT); PSI API quota was exhausted so desktop not re-run. Logged-out crawl of all 48 sitemap URLs (30 posts, 12 pages, 6 categories) from the live site; spot checks on Contact, Careers, Resources, Blog, About, /privacy-policy/; Cloudways vulnerability list (fetched 2026-11-17).

## Scores (mobile, single run; 2026-11-04 best run in brackets)
- Home: perf 98 (100), a11y 89, BP 96, SEO 100. LCP 1.2 s, TBT 40 ms, SI 4.0 s. Render-blocking est. 340 ms.
- HR Health Check: perf 75 (72), a11y 88, BP 96, SEO 100. LCP 5.5 s (6.6), still the hero image.
- Contact: perf 93 (100), a11y 90, BP 96, SEO 100. LCP 2.4 s, TBT 60 ms.
- Unused JS ~224 KiB and unused CSS ~22-24 KiB on every page; console error still logged (BP 96 on all three, Home now included).

## SEO
- 48 sitemap URLs: all 200; /category/hr/ and /category/hr-hotline/ still listed but redirect. 42 pages and posts have exactly one H1.
- Meta descriptions missing on 28 URLs (the 24 older posts plus category archives). 25 titles over 60 characters (same).
- Images without alt: 278 of 327 (was 248 of 276).
- No new posts since the Oct 21-23 batch; last page edit About 2026-11-02, Resources 2026-10-29.

## Still open
- /privacy-policy/ 404. No generate_lead in page source.
- Contact "Follow Us" still links twitter.com/i/flow/login. Careers still "please to submit". /blog/ description still "reltated". About title still duplicates Home.

## Security / platform
- 0 vulnerable items. Elementor and Elementor Pro now 4.4.0 (the 4.3.5 XSS is closed). WordPress 7.1.4, Site Kit 1.191/1.192, WP Mail SMTP 4.10.4.
- Still installed, inactive: Tenweb Init, 0 Worker, Forminator, 3 Involvi mu-style test plugins (jQuery footer, no jQuery migrate, Turnstile Elementor); themes Tenweb, Twenty Twenty-Three/Four/Five.
