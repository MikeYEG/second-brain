---
type: infrastructure
status: active
tags: [40two, cloudways, wordpress]
updated: 2026-11-23
---


# Cloudways Hosting

Client WordPress hosting for [[40Two]]. DigitalOcean Toronto region (Canadian data residency), Cloudflare in front.

## Servers (Sep 2026)
- **40Two-ClientSites-1** and **-2** — shared servers for client WordPress sites, ~$102.50/mo combined
- **Insulation Snakes** — dedicated, ~$216.50/mo, runs [[Insulation Snakes]]' QuotePro Laravel app
- 18 apps total (12 on CS-1, 4 on CS-2, 2 on Insulation Snakes); hosting billed back under QBO "Website Hosting" (33) and "Website Maintenance" (32). Billing status per app: see the "40Two Hosting & Licence Audit" artifact (2026-09-14).

## Pricing
Managed WP hosting + maintenance: published Sep 2026 as Hosting & Maintenance $83/mo or Maintenance Only $63/mo per site (was $50–$85 tiers). Legacy clients still on $17 hosting + $55 maintenance (Canline, Sunset via Head Office Corp, hpcpa.ca) or annual lump sums (Shift $408, Superfly $408, rsbjr $288, Great Circle $876, ServiceMaster golf $250).

## Tooling
- Cloudways MCP server added to Claude Desktop (mcp-remote bridge, X-Access-Token auth) on the Windows PC — appears in Cowork as the `cloudways` local server.
- Maintenance via ManageWP; see [[MainWP Evaluation]].

## Links
[[Claude Integrations]] · [[Disrupt Dial]]

## Log
- 2026-11-23: Weekly check: all 3 servers healthy (disk 57/42/34%, nginx 1.31.9 patched for HTTP/2 CVEs). Vulns: Canlinepipeline.com AIO Migration Unlimited Ext 2.57 (XSS 6.5, fix 2.85), Shift.Support Contact Form 7 6.1.7 (3.7, fix 6.2.5) + inactive Health Check to delete, IS staging Essential Addons 6.8.5 (priv esc 8.8), Elementor 4.3.4 (7.1), ACF 6.8.10 (4.3). Production insulationsnakes.com clean. Copilot still needs a subscription.
- 2026-11-09: Weekly check: vulns on Cold-fix.com (18, ManageWP Worker 9.8, WP 6.9.1), rsbjr.ca (WP 7.0.2, LLAR 2FA bypass), techcut (Elementor), Canlinepipeline (AIO Migration ext), IS staging (Essential Addons 8.8); orphaned OLD-insulationsnakes (WP All Export Pro RCE 9.6) and simplysuperfly WP (ManageWP 9.8) should be deleted. Servers healthy, disk 69/50/33%.
- 2026-09-07 — Weekly check: all 3 servers healthy (CS-1 disk 65%); 4 apps with critical vulns (WP core RCE 9.1, ManageWP Worker auth bypass 9.8, AIO WP Migration RCE 8.8): OLD-insulationsnakes.com, Cold-fix.com, simplysuperfly.com (CS-2 duplicate), rsbjr.ca. Copilot insights need a subscription.
- 2026-09-14 — Weekly check: all 3 servers healthy (CS-1 disk 65.5%, CPU ≤10%). Same 4 apps still unpatched a week on: OLD-insulationsnakes.com (25 vulns, incl. exploited AIO WP Migration RCE), Cold-fix.com (16), simplysuperfly.com CS-2 duplicate (16), rsbjr.ca (4). Minor: Canlinepipeline.com AIO Unlimited Ext, Shift.Support inactive Health Check, Great Circle Solar inactive AIO Unlimited Ext. Involvi.ca now live on CS-2 (Sep 9). ManageWP "new collaborator added" email Sep 8 — unverified.
- 2026-09-14 — Hosting & licence audit (artifact "40Two Hosting & Licence Audit"): unbilled apps are DDTC (since 2023-06), involvi.ca (since 2026-09-09) and the insulationsnakes.com WP site (only QuotePro $442/mo billed); simplysuperfly.com WP copy on CS-2 is an orphan; Elementor Pro Expert licence also carries 3 TNN sites; ThemePunch, LayerSlider and Motion.page subscriptions are not recovered from any client.
- 2026-09-21 — Weekly check: all 3 servers healthy (CS-1 disk 66%, CPU ≤10%). NEW: Involvi.ca Forminator 1.57.2 (9.1, actively exploited) — patch today. Same 4 apps still unpatched a third week: OLD-insulationsnakes.com (25), Cold-fix.com (16, ManageWP Worker 9.8), simplysuperfly.com CS-2 duplicate (16), rsbjr.ca (5). WP 7.1.1 auto-updates landed on svmrestore, Superfly (CS-1), DDTC. Copilot insights still 403.
- 2026-09-28 — Weekly check: all 3 servers healthy (CS-1 disk 66.6%, CPU ≤10%). NEW: WP core ≤7.1.1 LFI→RCE (9.2, actively exploited, Sep 22) still unpatched on 6 apps: Canlinepipeline.com (7.1), Shift.Support (7.1), Cold-fix.com (6.9.1), OLD-insulationsnakes.com (7.0.2), rsbjr.ca (7.0.2), simplysuperfly.com CS-2 duplicate (6.0.11); other 10 already on 7.1.2. ManageWP Worker 9.8 still on OLD-insulationsnakes, Cold-fix, CS-2 simplysuperfly (4th week). Involvi.ca Forminator now clean (1.57.3). Minor: Insulation Snakes_Redesign YITH Tab Manager, rsbjr.ca Breeze/AIO/LLAR, Canlinepipeline AIO ext, inactive Health Check (Shift.Support) and AIO ext (Great Circle Solar). Copilot insights still 403.
- 2026-10-05 — Weekly check: all 3 servers healthy (CS-1 disk 66.9%, CPU ~10%, one 1-hour spike Oct 1 18:00 UTC). WP core LFI→RCE (9.2, exploited) now down to 2 apps: Cold-fix.com (6.9.1) and rsbjr.ca (7.0.2); Canlinepipeline, Shift.Support and OLD-insulationsnakes are on 7.1.2. ManageWP Worker 9.8 still on Cold-fix.com (17 vulnerable components), OLD-insulationsnakes.com (23) and the CS-2 simplysuperfly.com duplicate (16) — 5th week. rsbjr.ca 4. Minor: Canlinepipeline AIO ext, inactive Health Check (Shift.Support). ManageWP September digest shows 5–7 down events on each of 7 CS-1 sites. Copilot insights still 403.
- 2026-10-12 — Weekly check: all 3 servers healthy (CS-1 disk 67.3%, CPU ~11%, brief daily bumps to ≤39%). Nothing patched since Oct 5: Cold-fix.com still on WP 6.9.1 (17 vulnerable components, ManageWP Worker 9.8), rsbjr.ca on 7.0.2 (4), OLD-insulationsnakes.com (23, WP All Export Pro RCE 9.6) and the CS-2 simplysuperfly.com duplicate (16, WP 6.0.17) — 6th week for ManageWP Worker. Scan now lists a core XSS (6.5, fixed 6.9.10/7.0.7/7.1.3) for the two old cores. Minor: Canlinepipeline AIO ext, inactive Health Check (Shift.Support). Copilot insights still 403.
- 2026-10-19 — Weekly check: all 3 servers healthy (CS-1 disk 69.9%, up 2.6 pts mostly from the new 1.9 GB Staging-Insulation Snakes_Redesign copy; CS-2 48.8%; IS 32.6%). Still nothing patched: Cold-fix.com WP 6.9.1 (18 components, ManageWP Worker 9.8), rsbjr.ca 7.0.2 (4), OLD-insulationsnakes.com (23, WP All Export Pro RCE 9.6), CS-2 simplysuperfly.com duplicate (16, WP 6.0.17) — 7th week for ManageWP Worker. New apps: Staging-Insulation Snakes_Redesign (Essential Addons 6.8.5, priv-esc 6.4) and www.techcut.com (TCS draft, clean). Minor: Canlinepipeline AIO ext, inactive Health Check (Shift.Support). Copilot insights still 403.
- 2026-10-26 — Weekly check: all 3 servers/20 apps running (CS-1 disk 71.1%, CPU ~11%; CS-2 49%; IS 33%). Still nothing patched — 8th week for ManageWP Worker 9.8: Cold-fix.com (live; ManageWP Worker CVSS 9.8, WP-Optimize 8.1, 18 items), OLD insulationsnakes.com (WP All Export Pro RCE 9.6, 22 items), simplysuperfly WP copy on CS-2 (ManageWP Worker 9.8, 16 items), rsbjr.ca (core + 3 plugins). Cloudways confirmed Oct 21 PHP CVEs patched; CS-1 still has a php8.1-fpm pool.
- 2026-11-02 — Weekly check: all 3 servers/20 apps running (CS-1 disk 68.6%, CPU 8%; CS-2 49%; IS 33%). Still nothing patched — 9th week for ManageWP Worker 9.8: Cold-fix.com (live; WP 6.9.1, WP-Optimize 8.1, 18 items), OLD insulationsnakes.com (WP All Export Pro RCE 9.6, 22 items), simplysuperfly WP copy on CS-2 (16, WP 6.0.18), rsbjr.ca (WP 7.0.2 + 3 plugins). NEW: Shift.Support stuck on 7.1.3 (7.1.4 patches an exploited upgrade-window RCE per Wordfence); 6 other sites auto-updated to 7.1.4 Oct 28. ManageWP Oct digest: shift.support 13 down events. Outside this account: LE renewal failed for Western Oilfield Specialties on ImpactManagedServer01 (cert expires Nov 26). Copilot insights still 403.
- 2026-11-16 - Weekly check: all 3 servers/20 apps running (CS-1 disk 68.8%, CPU 16.5%; CS-2 50.6%; IS 33.6%). Still nothing patched, 10th week for ManageWP Worker 9.8: Cold-fix.com (live; WP 6.9.1, 19 items), OLD insulationsnakes.com (WP All Export Pro RCE 9.6, 22 items), simplysuperfly WP copy on CS-2 (16, WP 6.0.18), rsbjr.ca (WP 7.0.2 + 3 plugins). NEW: Staging-Insulation Snakes_Redesign Essential Addons 6.8.5 (priv esc 8.8) + Elementor 4.3.4 + ACF; www.techcut.com Elementor 4.3.5; Shift.Support CF7 6.1.7; Canlinepipeline AIO ext. Wordfence PSA on Apache HTTP/2 CVE (all 3 servers run apache2); confirm Cloudways patched. Copilot insights still 403.
