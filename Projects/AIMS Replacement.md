---
type: project
status: idea
tags: [40two, truck-outfitters, erp, aims]
updated: 2026-10-31
---

# AIMS Replacement

## Goal

Investigate replacing AIMS, the ERP at [[Truck Outfitters]], and find the right 40Two role in it (discovery engagement, hybrid build around a bought ERP, or a catalog/fitment product for jobbers on legacy systems). Mike is seeing the opportunity; Steve has not asked for it yet.

## Current state

- 2026-10-30: homework done, no pitch yet. Doc: [AIMS Replacement Homework](https://claude.ai/artifact/RPYhbKHZ1nx9ESJunZ7Uhp) (what AIMS is, footprint diagram, recovered data model, gaps, alternatives, build/buy/hybrid read, question lists, sources).
- AIMS = Accounting Information and Management System by Western Canadian Software Inc. (WCS), Edmonton, founded 1983, 2 to 15 staff, ~2,000 end users. WCS is the vendor, not a reseller; the $125/hr is their programming rate. WCS also resells Epicor Kinetic.
- Runtime is Business Rules! 4GL (1981 lineage, Business Rules Corp, latest 4.31), indexed flat files, no SQL. TTO is on ver72 on TTO-S-APP. Possible data paths beyond WCS exports: BR ODBC driver (32-bit, needs a WCS data dictionary, licence up to $4,900), AIMS native File Layout export (System Doctor 29-21), and a C#/SQL Server edition the WCS site claims exists (unverified).
- Exports expose 23,520 items / 97 vendors / 99 product classes, five price levels (1 and 3 in use), one stock location, custom YMM fitment. Nothing transactional is visible.
- 2026-10-31: full read-only copy of E:\\aims inventoried with `E:\\aims\\_inventory\\aims_inventory.py` (stages dict/data/activity/programs/install/report; outputs report.md + CSVs beside it). Findings: GL live for 3 companies (TTO, 1996080 Alberta Ltd., SCCT Pinch Holding Inc.), AP with EFT, AR (2,195 customers), PO, OE, quotes and inventory (52k items, 4.6M in-tran) all active to 2026-10-30; payroll, job costing, service, rental, CRM, FA, e-commerce module and manufacturing dormant/empty. Data dictionary on disk (layouts/fl-mstr, fl-detl, fl-key: 532 live layouts, 12,930 fields, dates are 1900-based day serials). aimsodbc folder has the BR ODBC driver + a 2013 dictionary for v6.1 that needs regenerating (odbclay.wb). 5 session accounts, ~1,000 logons/month. 35 custom programs in aimsco, 63 in custmods, 236 custom fields.
- 2026-10-31 (later): `aims_read.py` built (dictionary-driven reader for any AIMS file: csv or sqlite, resumable). Key files loaded into `E:\\aims\\_inventory\\aims.sqlite` (ar_cust, in_mstr, ap_open, ar_tran, qt_deth, oe_dordh, sa_deth, sa_detd 2.4M lines). Five numbers for Steve written into the homework doc: $17.4M sales 2025 / $14.7M Jan-Oct 2026 across 7 branches; wholesale ~half (P1 cash $8.0M, D1 118 accts $3.2M, R1 38 accts $3.2M); 385 of 2,195 customers bought in 12 months; 6,589 of 52,066 items sold in 12 months; Eagle $3.16M / 370 SKUs; AR $604k, AP $295k; 926 quotes since Jun 2026 all converted. Customer-type code meanings still to confirm with Steve.
- First read: full custom ERP is out (AIMS runs OE, AR, AP, GL, payroll). Recommend path A (open AIMS up) first, then path B (Acumatica or Business Central + 40Two catalog/fitment/Shopify layer) if discovery confirms the GL lives in AIMS. Aftermarket DMS (Epicor Eagle/Vision, Klipboard Autopart, PartsWatch) have fitment but no first-party Shopify B2B and opaque pricing.

## Decisions

- 2026-10-31: POC built spec-first in a new repo `aims-replacement` (zip delivered; to land at E:\\Github Repos\\aims-replacement, GitHub repo under MikeYEG). Stack: Next.js 16 + Tailwind 4 + shadcn, Azure SQL (schemas raw/core/app) with Prisma for the app and hand-written T-SQL for raw-to-core, Azure Container Apps (web + scheduled migrate job), Blob landing, Key Vault, App Insights, Entra sign-in, Bicep. ADR-0001.
- 2026-10-31: incremental migration is record-hash based (per-record sha256 diff against a local SQLite state, deletes by key absence, whole-file hash skip), not change-date based. ADR-0002. Raw mirror generated from the dictionary (532 tables), business meaning only in core SQL. ADR-0003.

- 2026-10-30: first move is a paid two-week discovery pitched to Steve, not a build. Decide the 40Two commercial frame (bespoke vs product with TTO as design partner) before pitching.

## Open questions

- Does TTO run GL/AR/AP/payroll in AIMS? Annual WCS spend? Seat count and modules in use? How do 99 supplier catalogs get in?
- WCS: SQL Server edition, ODBC support and dictionary, scheduled native export, roadmap for AIMS and BR! 4.31.

## Links

- [[Truck Outfitters]], [[Truck Outfitters Shopify Migration]], [[Accessory Warehouse Shopify Theme]]
- Sync repo on the PC: `E:\Github Repos\AIMStoShopify` (README + docs/customer-kit/aims-prerequisites.md are the export contract)

## Log

- 2026-10-31 (pm): repo + spec v0.1 written (overview, domain model, architecture, data migration, POC phases, security, 3 ADRs, F-001 item catalog, F-006 migration console, template); gen_raw_ddl.py produced raw.sql (532 tables); core SQL for company/branch/vendor/item/prices/item_branch/customer/sales; extract.py built and tested on the copy (full 11 files 45 s; incremental edit+delete simulation correct; dup key in IN-MSTR handled). Folder-access to E:\\Github Repos was denied in-session, so the repo went out as a zip; extractor test copy sits in E:\\aims\\_inventory\\extract-test (safe to delete).

- 2026-10-31: reader + sqlite load + five-numbers brief added to the doc; next is deciding the commercial frame and asking Steve for 30 minutes.

- 2026-10-31: wrote and ran the read-only inventory script against the E:\\aims copy; module-usage map, dictionary parse and ODBC finding added to the homework doc.

- 2026-10-30: research + homework doc built; vendor identified as WCS (not "Business Rules Inc"); build/buy/hybrid first read written.
