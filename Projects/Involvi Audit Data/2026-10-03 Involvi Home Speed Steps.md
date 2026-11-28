---
type: reference
updated: 2026-10-03
tags: [involvi, website, performance, runbook]
---

# Involvi Home page speed steps (2026-10-03)

Follows [[2026-10-02 Involvi Fix Guide]]. Baseline, PageSpeed Home: mobile 71 to 73 (FCP 2.1 s, LCP 6.9 s, TBT 110 ms, CLS 0.007), desktop 99 to 100.

What holds mobile back: jQuery in the head blocks the first paint (about 1.05 s in the PSI trace), the combined Breeze CSS file (about 0.3 s), and the Google tag (263 KB, async, about 130 ms of main-thread work). Already fine: hero image (28 KB WebP, preloaded), local fonts, Elementor performance settings.

## 1. Move jQuery to the footer (biggest win)
- [x] SFTP upload `involvi-jquery-footer.php` (from Attachments/Involvi/mu-plugins) to `humgtvtmgn/public_html/wp-content/mu-plugins/`, next to the Turnstile and Migrate files (server 40Two-ClientSites-2, 164.92.113.152)
- [x] https://involvi.ca/wp-admin/plugins.php?plugin_status=mustuse lists "Involvi - jQuery in the footer"
- [ ] Admin bar Breeze > Purge All Cache, then open https://involvi.ca/ in a private window to warm it
- [ ] Private window, Ctrl+U, Ctrl+F "jquery": only hit is near the bottom of the source, none in the head
- [ ] Private window, desktop and phone width (F12 > device toolbar): menu dropdowns and hamburger, sticky header, "Learn More" popup, both YouTube videos play, Contact form shows Turnstile on first click
- [ ] F12 > Console > reload: no red "jQuery is not defined" or "$ is not a function"
- [ ] Spot-check a blog post, Careers and HR Health Check the same way
- Undo: rename to `involvi-jquery-footer.php.off` (or delete), Purge All Cache
- Don't use Breeze "Move JS Files to Footer", "JS Files With Deferred Loading" or "Delay All JavaScript" for this, and don't turn on Cloudflare Rocket Loader: they move scripts without regard to what depends on them
- Pre-checks (Claude, 2026-10-03): all 44 sitemap URLs have nothing in the head that needs jQuery and no inline jQuery before the footer scripts. Tested against WordPress's own script loader: jQuery prints once, in the footer, before Elementor, SmartMenus and jQuery UI; if a head script ever needs it, WordPress keeps it in the head for that page

## 2. Re-test
- [ ] https://pagespeed.web.dev/analysis?url=https://involvi.ca/ three times; go by the middle run (mobile swings about 10 points)
- [ ] Render-blocking list should now show only the Breeze CSS file

## 3. Second YouTube video: add a cover image
Video 2 (widget 2bf4678, YouTube liVXEGu8kKk) has no cover, so the YouTube player (roughly 0.5 to 1 MB) loads as soon as a visitor scrolls near it. Video 1 has a cover and only loads YouTube on play.
- [ ] Cover: save https://img.youtube.com/vi/liVXEGu8kKk/maxresdefault.jpg (or use a library photo), convert in https://squoosh.app (WebP, width 1280, quality 75), upload at https://involvi.ca/wp-admin/media-new.php
- [x] https://involvi.ca/wp-admin/post.php?post=11&action=elementor > click the second video > Content > Image Overlay: Show > Choose Image > Lightbox off > Update

## 4. Guiding Principles box image
Container fd746de, Style > Background Overlay > Image = at-the-job-interview.jpg (media 228, 2000 x 1125, 340 KB). Loads on desktop and on phones once scrolled.
- [ ] https://involvi.ca/wp-admin/post.php?post=228&action=edit > open "File URL" > save the image
- [ ] https://squoosh.app: Resize width 1400, WebP, quality 75 (aim under 100 KB), save as guiding-principles-1400.webp, upload at https://involvi.ca/wp-admin/media-new.php
- [x] Home in Elementor > Ctrl+I (Navigator) > Guiding Principles container > Style > Background Overlay > Image > choose the new file > Update
- [ ] Later: same swap on the other 6 pages with this box

## 5. Tall photo: smaller file (desktop)
- [ ] Home in Elementor > the tall photo LSP_2475 (widget c8922f6) > Content > Image Resolution: Full > "Medium Large - 768 x 0" > Update (desktop currently downloads the 1619 x 2560 file, 189 KB). If it looks soft on a large screen, use "Large - 1024 x 1024". Phones are unaffected

## 6. Google Analytics: leave as is (decision)
- Already async, so it doesn't block the first paint
- Delaying it until first scroll or tap gains a few lab points, but GA stops counting visitors who leave without touching the page
- Google uses real-visitor Core Web Vitals, and involvi.ca has no field data yet, so the lab score doesn't move rankings
- If ever wanted: Cloudflare Zaraz (1,000,000 free events a month per account) loads GA4 from Cloudflare instead of the page; Site Kit > Settings > Connected Services > Analytics > Edit > "Place Google Analytics code" off; rebuild the form-submission event in Zaraz; staging first

## 7. Later
- Remaining CSS (about 0.3 s): Perfmatters "Remove Unused CSS" on a staging clone
- Optional: Cloudflare Web Analytics beacon (10 KB) can go if nobody uses it, since GA4 covers it. Keep Cloudflare email obfuscation (1 KB, protects addresses)
- Not speed: Elementor > Settings > Advanced "Enable Unfiltered File Uploads" is on; turn off unless needed (https://involvi.ca/wp-admin/admin.php?page=elementor-settings#tab-advanced)

## Results after steps 1, 3, 4 (2026-10-03 afternoon)
- Verified live: jQuery prints in the footer, Migrate gone, Best Practices 100 (no console errors); second video has a cover (chrome_BU8R2ZjuCL.png, 219 x 390, 189 KB PNG, media 8997); Guiding Principles now a 1400 x 788 WebP, 65 KB (media 8993, was 340 KB)
- PSI Home mobile 69 and 66 (before 71 to 73): render-blocking now only the Breeze CSS file; LCP 6.0 to 6.3 s (was 6.9); TBT 50 to 160 ms; but FCP 3.0 to 3.3 s (was 2.1) and Speed Index 5.0 to 5.5 s (was 3.1). Desktop 98
- Open question: does the footer jQuery help the lab score? Plan an A/B: rename the file to .off, purge, warm, 3 PSI runs; rename back, purge, warm, 3 runs
- Still to do: step 5 (LSP photo still Full); cover PNG to WebP; media 228 alt starts "Tw" (typo); media 8993 has no alt; extra JPG upload 8992 can go if unused
