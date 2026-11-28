---
type: reference
updated: 2026-10-02
tags: [involvi, website, runbook]
---

# Involvi fix guide (from the 2026-10-02 re-scan)

Step-by-step fixes for the action list in [[2026-10-01 Involvi Site Audit]] (Re-scan 2026-10-02). After each work session: admin bar Breeze > Purge All Cache, then warm the cache (item 4).

## 1. Dead links to the old migration site
All posts use the block editor: click the linked words, pencil (Edit link), paste the new URL, Enter, Update.
- [x] How Outsourcing HR Services Can Help Your Business (post 470): "HR solutions" -> https://involvi.ca/hr-support/
- [x] 5 Ways Performance Reviews Can Help Your Business (476): "human resources consulting services in Alberta" -> https://involvi.ca/
- [x] 3 Ways HR is Integral to Successful Mergers and Acquisitions (482): "human services consultants in Edmonton" -> https://involvi.ca/ (also fix wording to "human resources consultants")
- [x] 3 SMB Questions for Determining Increased Employee Turnover (485): "custom human resource solutions" -> https://involvi.ca/additional-hr-services/
- [x] 7 Discouraging Qualities to Avoid in Performance Evaluations (479): "custom human resource solutions" -> https://involvi.ca/additional-hr-services/
- [x] Probationary Period guide (466): "HR services" -> https://involvi.ca/hr-support/
- [x] 3 HR Strategies Your Company May Have Overlooked (1159): "HR services" -> https://involvi.ca/hr-support/
- [x] Just Because You Can Do It All (488): "Involvi Consulting" http://www.involvi.ca/ -> https://involvi.ca/
- [x] Terminate with Empathy (1193): replace broken image (file not in Media Library), add alt text, set it as Featured image (post has none). Done: broken image removed, featured image set to 1146 (same photo as the Probationary Period post; swap for a unique one later)
Edit link pattern: https://involvi.ca/wp-admin/post.php?post=ID&action=edit

## 2. Hidden form on Learning and Development
- [x] https://involvi.ca/wp-admin/post.php?post=352&action=elementor > Navigator (Ctrl+I) > "Form" in "Your Roadmap to Growth" (hidden on all devices) > right-click Delete > Update

## 3. Contact form (Forminator 2313)
- [x] https://involvi.ca/wp-admin/admin.php?page=forminator-cform-wizard&id=2313 > First Name > Required on
- [x] Insert Form Fields > Captcha > provider Cloudflare Turnstile (keys already saved in Forminator settings) > Publish Changes
- [x] Test from a private window; check Forminator > Submissions

## 4. Warm the cache after every purge
- [x] Private window (Ctrl+Shift+N), visit Home, Contact, HR Health Check, HR Support, About, Resources, Blog once each. No crawlers right after a purge.

## 5. Privacy policy
- [ ] Settings > Privacy (https://involvi.ca/wp-admin/options-privacy.php) > Create; fill in what the site collects; Ashley approves; Publish; Use This Page
- [ ] Footer (post 165): add "Privacy Policy" item to the second Navigation list
- [ ] Forminator: Insert Form Fields > HTML: one-line privacy note with link, above Send

## 6. Content errors
- [ ] Careers (537): rewrite "please to submit your resume" sentence
- [ ] About (612): "Ashley is a CPHR Candidate" -> holds CPHR and SHRM-SCP (confirm with Ashley)
- [ ] Resources (526): the two cards beside the Data & Dashboards and Total Rewards videos both say "What To Do When an Employee Issue Starts Getting Complicated"; retitle to match each video
- [ ] Blog (491): Yoast meta description typo "reltated" / "wide array blogs"
- [ ] Footer copyright: dynamic tag After field -> " Involvi HR Consulting | All rights reserved."
- HR Health Check "11 - 29Employees": renders fine (line break). Skip.

## 7. Header Contact Us button
- [x] Header (post 115): Button widget after the menu, link /contact-us/
- [x] Appearance > Menus (menu 3): remove "Contact Us" item

## 8. H1 headings
- [x] Single Post template (514): post title heading -> H1 (fixes 24 posts)
- [x] 11 pages: page title banner heading H2 -> H1
- [ ] 11 pages: first section heading H3 -> H2 (still H1 then H3 on all 11, verified 2026-10-02)
- [ ] Single Post template: "Share this Article" H3 -> H2
- [x] Home: "Are You Curious About the Health..." H3 -> H2

## 9. Titles and descriptions
- [ ] Home and About Yoast titles/descriptions (About duplicates Home)
- [ ] Yoast Posts template: title "... Separator Involvi"; meta description = Excerpt variable
- [ ] Site name: Yoast Site basics + Business Profile name match; square Site Icon

## 10. Category pages
- [ ] Yoast > Settings > Categories: Show categories in search results OFF

## 11. Accessibility
- [ ] Site Settings > Global Colors: add "Button Teal" #007A7C; Theme Style > Buttons > Background = Button Teal
- [ ] "Leave Us a Review" (10 pages) and Contact "Free HR Health Check": background -> Button Teal global
- [ ] Global Colors > Text #7A7A7A -> #666666
- [ ] Logo alt text: media 20 (Ativo-1) and 167 (Ativo-2)
- [ ] Footer social Icon List -> Social Icons widget
- [ ] Custom Code "Main landmark" snippet (Body End, Entire Site)
- [ ] "Our Team" link /about-us -> https://involvi.ca/about-us/ in menu 3 and footer list

## 12. Alt text (24 files; icon.png is decorative, leave blank)
- [ ] 937 DSC00806, 6815 LSP_2475, blog images 1129, 1132, 1135, 1141, 1143, 1146, 1149, 1153, 1156, 1160, 1163, 1166, 1169, 1172, 1175, 1178, 1181, 1184, 1187

## 13. Speed
- [ ] Contact map -> static map image linked to Google Maps
- [x] Resources: 3 YouTube iframes (HTML widgets) get loading="lazy" or the click-to-play code
- [ ] Optional: remove maps from the 10 "Where to Find Us" sections (Home done 2026-10-02: map image 8951, needs alt text and JPG/WebP re-save, 201 KB PNG)
- [ ] Perfmatters test on a Cloudways staging copy

## 14. Housekeeping
- [ ] Delete Builder Theme, Twenty Twenty-Three, Twenty Twenty-Four (keep Twenty Twenty-Five)
- [x] Deactivate and delete Envato Elements (checked 2026-10-02: no kits installed, account not connected, no front-end use; safe)

## 15. New from the 17:30 re-scan
- [ ] Contact page "Address" icon box: link goes to the OLD office (goo.gl -> 4408 97 St NW); replace with the 2707 Ellwood Drive SW map link
- [ ] Background images (not converted by Modern Image Formats): at-the-job-interview JPG 340 KB (Our Guiding Principles box, 7 pages); hero backgrounds L&D 729 KB, Recruitment 668 KB, Additional HR 515 KB, HR Support 276 KB -> WebP about 1600 px and swap in Elementor
- [ ] Home hero video (89cc019): Image Overlay resolution Full (DSC00806-scaled 327 KB) -> Medium Large
- [ ] Bill 32 post (463): qp.alberta.ca link -> kings-printer.alberta.ca (optional, it redirects)
- Turnstile adds about 650 KiB on Contact; keep, offset by replacing the Contact map

