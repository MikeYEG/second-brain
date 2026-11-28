---
type: meeting
date: 2026-10-28
time: "13:00"
attendees: ["Mike Alexander", "Kalie Furi"]
project: 
source: granola
granola_id: 67cb5f85-806c-4594-ad9d-82ed34a370ae
granola_url: https://notes.granola.ai/d/67cb5f85-806c-4594-ad9d-82ed34a370ae
granola_updated: 2026-10-28T13:30:59.364-06:00
updated: 2026-10-28
tags: [meeting]
---
# Mike & Kalie - Eagle Reccomendations

<!-- granola:start (written by the nightly Granola backup; edits inside this block are overwritten) -->
> [!info] Granola: 2026-10-28 13:00 · [open in Granola](https://notes.granola.ai/d/67cb5f85-806c-4594-ad9d-82ed34a370ae)
> **Attendees:** Mike Alexander (mike@40two.ca), Kalie Furi (kalief@thetruckoutfitters.com)

## Summary

### Recommendations Overwrite Bug

- Kalie has been re-adding the same 3 recommendations every morning (Outdoorsman Canopy)
- Root cause: sync was set to overwrite rather than merge on any product change
  - Mike believed this was fixed Monday, but it’s still occurring
- Hypothesis: a description change may cause the system to treat a product as new
  - Need a stable unique identifier to match on (e.g., SKU)

### Fitment Edge Case

- Recommendations don’t show when a product has no fitment for the selected vehicle
- Kalie’s expectation: Outdoorsman canopy options should still surface even without a confirmed fitment
  - Customers will enter year/make/model themselves when they click through
  - Some fitments simply haven’t had part numbers created yet

### Search and SKU Alert Feature

- Kalie wants a warning when a searched SKU doesn’t fit the currently selected vehicle
  - Competitor example to be shared by Kalie as a reference
  - Mike happy to use it as inspiration for implementation

### Next Steps

- **Fix the overwrite issue on Outdoorsman recommendations** (Mike)

  Investigate this afternoon; Kalie to confirm tomorrow morning if re-adding is still needed.
- **Build SKU/fitment mismatch alert** (Mike)

  Show a warning when a searched part doesn't fit the selected vehicle; Kalie to send competitor link as reference.
- **Send competitor fitment-alert link** (Kalie)
- **Resume Accessory Warehouse work after overwrite fix** (Mike)

  Apply lessons learned from Eagle to make the next rollout smoother.

## My notes

_None_

## Transcript

_Not backed up: the Granola MCP connection is on the free plan, which doesn't expose transcripts._

<!-- granola:end -->

## Follow-up

