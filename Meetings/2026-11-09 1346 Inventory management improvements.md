---
type: meeting
date: 2026-11-09
time: "13:46"
attendees: ["Mike Alexander"]
project: 
source: granola
granola_id: a0a18c40-467d-4ecf-9994-cb943514440a
granola_url: https://notes.granola.ai/d/a0a18c40-467d-4ecf-9994-cb943514440a
granola_updated: 2026-11-09T14:14:49.069-06:00
updated: 2026-11-10
tags: [meeting]
---
# Inventory management improvements

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-11-09 13:46 · [open in Granola](https://notes.granola.ai/d/a0a18c40-467d-4ecf-9994-cb943514440a)
> **Attendees:** Mike Alexander (mike@40two.ca)

## Summary

##### Inventory & AI-Driven Ordering

- Current process is reactive: back order list flags negatives after stock is gone
- Goal: shift to proactive ordering using AI trend analysis
- AI can identify seasonal patterns and recommend order dates automatically
- Monday morning email digest proposed: system flags what to order, human reviews and approves
- China lead times (\~70 days) compounding the problem; new products can’t stay on shelf due to ordering lag
- Dashboards and tools built for Ames can be ported to the new platform with minimal rework

##### Server, Infrastructure, and Security

- Server and licensing quote: \~$22K total
  - Labor: \~$8-9K
  - Windows Server 2022 licensing (4 servers): \~$13K
- Long-term plan: this is the last physical server
  - Moving off Ames enables migration of files to SharePoint
  - End state: print server only on-site, everything else in Azure
  - Eliminates server replacement from the budget cycle going forward
- Password security: shared Excel spreadsheet flagged as a critical risk
  - Proposal: move to a password manager (Chrome extension) accessible by the team and the support pod
  - AI-automated attacks now compromise credentials within minutes, not weeks
  - Individual credentials also enable audit logging (e.g., who placed which order in Ames)
- Rollout plan: start with Edmonton North
  - Issue individual passwords + two-factor authentication for Outlook
  - Field techs handle setup in small batches per visit
  - Spreadsheet becomes obsolete over time; support handled directly by Accurate
- Role-based access control in development: managers can set permissions by role, all actions audited and logged

##### Shopify Configurator and Next Steps

- Shopify demo for Accessory Warehouse is built; not yet shared pending internal review
- Accessory Warehouse build mirrors Eagle, with B2B/RGA differences
- B2B Shopify features need a live account to test (developer account tied to a plan not yet active)
- Kaylee has color/font feedback on the configurator; plan is to give her a self-serve color picker so no dev changes needed
- Canopy configurator to be added to the nav bar/footer

##### Next Steps

- **Send Shopify demo link for Accessory Warehouse**

  Needed to get sign-off before Kaylee review.

- **Add canopy configurator to nav bar and footer**

  Already requested; confirm invite was received.

- **Plan Edmonton North password rollout**

  Start with individual passwords and 2FA for Outlook; field techs to handle in small batches.

## My notes

_None_

## Transcript

_Not backed up: the Granola MCP connection is on the free plan, which doesn't expose transcripts._

<!-- granola:end -->

## Follow-up

