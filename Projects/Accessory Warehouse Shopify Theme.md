---
type: project
status: active
tags: [40two, shopify, client-work, fitment]
updated: 2026-10-20
---

# Accessory Warehouse Shopify Theme

Wholesale-only (B2B) Shopify theme for accessorywarehouse.ca, the Truck Outfitters sister store, built on Shopify Skeleton with Year / Make / Model fitment ported from the Eagle store. Repo `40Two-ca/TTO-ShopifyTheme-AccessoryWarehouse.ca`; a push to `main` deploys to the dev store.

## Goal
A dealer-gated store whose product, collection and cart pages resolve the right part for the dealer's saved vehicle, fed by the AIMS sync.

## Current state
- Fitment parity build (12 tasks, 2026-10-15) done and walked on the dev store from Mike's Chrome on 2026-10-16 and 2026-10-20: spec §7 A–H all pass; only the scripts-off, blocked-storage and no-JS tag-page checks are unrun.
- Walk defects fixed and live: the "Your part" line (a property named `part` collided with `Element.part`), apostrophes rendered as `&#39;` (Shopify's `t` filter already escapes; the theme no longer pipes `t` through `escape`), spec wording.
- Hygiene pass done 2026-10-20 (`42a200b..629a040`); what stays deferred and why is in `docs/superpowers/plans/2026-10-15-fitment-parity-followups.md`.
- Demo data on the dev store: four `demo-*` products (canopy, side bars, light kit, ratchet tie-downs), collections `demo-fitment` and `demo-accessories`, vehicle index 1.5 KB; tie-downs set as the canopy's complementary pick in Search & Discovery.

## Decisions
- Dev-store walks run from Mike's Chrome (signed in as the test dealer); the seed and index scripts need the app secret, which only Mike types.
- Shopify's `t` filter escapes every translation, so `| t | escape` is banned by a hygiene test.

## Open questions
- Design spec §9: one saved vehicle per dealer; keep the add-to-cart hold; "Only show what fits" on by default; cross-sell only from Search & Discovery picks; cart suggestions on at launch?
- AIMS sync for this store has never run (config, category map, brand selection, vehicle index write) — see `docs/fitment-go-live.md` in the repo.

## Links
[[Truck Outfitters]] · [[Truck Outfitters Shopify Migration]] · [[40Two]] · Client guide: Claude Doc "Accessory Warehouse — Shopify Store Setup Guide" (has a "Vehicle fitment: before go-live" section)

## Log
- 2026-10-15 — Fitment parity build executed on `main` (431d6a0..f4e3947).
- 2026-10-16 — Mike ran the seeder and index; spec §7 walk from Chrome; two defects found and fixed (6c43525); signed-out checks passed.
- 2026-10-19 — Go-live checklist `docs/fitment-go-live.md` + client guide section; side session seeded the ratchet tie-downs and found the "empty universal page" was a counting mistake in the walk script.
- 2026-10-20 — Step G walked and passed with the complementary pick; hygiene pass (tooling errors, admin-api tests, fit-box edges, drawer link); followups file records what is left.
