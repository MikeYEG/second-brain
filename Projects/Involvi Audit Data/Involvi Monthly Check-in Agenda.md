---
type: meeting
attendees: [Ashley McKarney, Mike Alexander]
project: "[[Involvi Website Refresh]]"
updated: 2026-11-04
---

# Involvi Monthly Check-in Agenda

Recurring meeting for [[Involvi HR]]: monthly, 30 minutes, Teams. Slot: 2nd Wednesday of each month, the week after the 1st-Wednesday audit, so the numbers are fresh. Upcoming: 2026-10-14, 2026-11-11, 2026-12-09, 2027-01-13. First session is the discovery call (proposed for the week of 2026-09-28 in the offer email).

## Invite text (paste into the recurring meeting)

**involvi.ca monthly check-in (Involvi + 40Two), 30 min**

Purpose: review the website's numbers, progress on the action plan, and agree next month's priorities.

1. Wins since last month (5 min)
   - What shipped on the site
   - Anything you noticed: new inquiries, client feedback, questions
2. Scorecard (10 min)
   - Leads: contact form, HR Health Check, phone and email clicks (once analytics is live)
   - Speed: mobile and desktop scores for Home, HR Health Check and Contact
   - Search: pages indexed, heading/description/alt-text coverage, top search terms (once Search Console is live)
   - Security and hosting: updates, vulnerabilities, backups, uptime
3. Action plan (10 min)
   - Done, in progress, blocked
   - Decisions, content or approvals needed from Involvi
4. Next month (5 min)
   - Top 3 priorities and owners
   - Content for the month (1 to 2 posts or videos)

Pre-read: the monthly review email and PDF, sent the week before.

## First session only: discovery (replaces item 1)
- Walk through the September report and deck
- Answer the three scope questions: why a refresh now; what the site should achieve in 12 months; credibility site or lead generator
- Agree the KPIs to track (inquiries a month, Health Check completions, calls)
- Confirm access: Google Analytics, Search Console, Google Business Profile, booking tool
- Approve the Priority 1 quick wins

## This month's numbers
Refreshed by the monthly review task. Latest 2026-11-04 ([[2026-11-04 Involvi Site Audit]]) for the 2026-11-11 check-in; last month (2026-10-07) in brackets ([[2026-10-07 Involvi Site Audit]]):
- Mobile perf: Home 100 (75), HR Health Check 72 (89; 72 on both runs today), Contact 100 (76). Desktop: 100 (100), 100 (99), 100 (100).
- Main content on a phone (LCP): 1.2 s, 6.6 s, 1.1 s (was 6.5, 3.5, 5.7; target 2.5 s). Page weight on a phone: 810, 1,173, 665 KiB (was 882, 1,174, 665).
- Search: H1 on 42 of 42 pages and posts, 6 of 30 posts with descriptions (the new ones), 25 titles over 60 characters, 248 of 276 images without alt. Search Console not pulled this run (last: 29 indexed, 586 impressions).
- Content: 6 newsletter posts live (first new posts since 2023-12-14). About page updated 2026-11-02 (CPHR & SHRM-SCP, team section).
- Leads: GA4 live, no lead event yet.
- Action plan: 5 of 22 done (3, 4, 5, 7, 8), 10 in progress, 7 open.
- Security: 1 open. Elementor 4.3.5 XSS (CVSS 7.1, not exploited), fixed by updating to 4.3.6 (40Two). WordPress 7.1.4.
- Decisions for Ashley: privacy contact and retention (privacy policy), Careers wording, Resources card titles, business name + Google Business Profile access, HR Health Check / JotForm lead generator direction.

## Notes

### 2026-10-01 discovery call prep (13:00)
Questions for Ashley:
- Must-ask: why a refresh now and what frustrates her most; what the site should achieve in 12 months (credibility check vs lead generator; lead gen was the goal last time); go-ahead on Priority 1, who signs off, budget and timeline for the rest.
- Leads: inquiries a month by channel and how many become clients; who owns follow-up on form entries (Alyssa Monks, TSR Engineering, #532 on 2026-09-28); what happens after a Health Check, who reads the MS Forms, open to moving it on-site, do the 4 size versions differ; services to grow or retire (Investigations, HR Metrics).
- Access: GA, Search Console, Google Business Profile ownership and adding mike@40two.ca; booking tool (Microsoft Bookings or Calendly); which number for tap-to-call; existing privacy policy wording.
- Quick approvals: delete Sample Page + Elementor #6, rename lorem slugs; remove the 180-character limit and restrict or drop uploads; Careers resume email; CPHR designation; X account or remove icon.
- Content: who writes and approves copy; 1 to 2 posts a month; client names, logos, testimonials, Chamber feature; "starting at" pricing; ideal client; sites she likes.
- Mike only: confirm hosting and maintenance terms (migration and hosting since 2026-09-08 not invoiced; $63/month template has no hosting line).

Post-call technical plan:
- Now (hosting): Cloudways backup, Essential Addons to 6.8.5 (or remove after checking widget usage in Element Manager); remove inactive plugins and themes; one management plugin, one backup method; deactivate Envato Elements.
- Priority 1: GA4 + GTM (Involvi-owned, 40Two admin) with key events (Forminator submit, tel/mailto, forms.office.com clicks, Book a call); Search Console Domain property via Cloudflare TXT, sitemap, link to GA4; privacy policy page in footer and under forms; trash placeholder pages with redirects (Redirection plugin), Yoast author archives off, retire Uncategorized, Ashley as post author; lorem slugs renamed with 301s; Forminator message limit off, uploads PDF/Word only or removed, real labels, remove hidden Elementor form, one captcha (honeypot already present); H1 entrance animation off; header tap-to-call and Book a call; fix "Take the test" anchor; content fixes.
- Priority 2 speed: Elementor performance features (improved asset and CSS loading, inline font icons, local Google Fonts, 2 families x 2 to 3 weights); Breeze minify/defer (test delay-JS with Forminator); drop ElementsKit Lite and Essential Addons; WebP and replace the 2560 px hero; YouTube click-to-load (the site-wide embed), static map except Contact; Turnstile only on form pages. Target mobile 80+.
- Priority 2 SEO: H1 in page and single-post templates; Yoast descriptions for 24 posts, shorter title template, unique About; alt text pass; ProfessionalService JSON-LD; Elementor Accordion FAQ Schema on 5 FAQ sections.

### 2026-11-18 check-in (2:00 PM, Ashley + Teresa)
Numbers from [[2026-11-17 Involvi Site Audit]].
1. Wins (5 min)
   - Security clean: Elementor updated to 4.4.0, 0 vulnerabilities on the latest scan.
   - Ashley approved posting the Disrupt article as a blog post (Nov 17).
   - About page team section live (Nov 2).
2. Scorecard (10 min)
   - Mobile speed: Home 98, Contact 93, HR Health Check 75 (LCP 5.5 s, hero image). SEO 100 on all three.
   - Search: one H1 on all 42 pages and posts; 24 older posts still without descriptions; 25 long titles; 278 of 327 images without alt text.
   - Leads: GA4 live, lead event still not set up.
3. Action plan and decisions (10 min)
   - Online courses / LMS: Teresa's answers in (Nov 12): start with 1-2 courses (Respectful Workplace first), reporting matters most, both invoice and card payment. 40Two owes options with pricing; agree a date.
   - Mailchimp domain authentication: invite sent Nov 12; confirm access and DNS records.
   - Disrupt article: who posts it (Teresa or 40Two), get the final copy and an image.
   - Waiting on Involvi: privacy contact and retention for the privacy policy; Careers wording ("please to submit" still live); Resources duplicate card; business name + Google Business Profile access; HR Health Check direction.
   - 40Two fixes queued: Contact X icon, /blog/ typo, HR Health Check hero image, GA4 lead event, category archives, inactive plugin and theme cleanup.
4. Next month (5 min)
   - Top 3: privacy policy page live; HR Health Check mobile 80+; LMS option chosen.
   - Content: Disrupt article plus one more post.

## Decisions

## Action items
- [ ] 
