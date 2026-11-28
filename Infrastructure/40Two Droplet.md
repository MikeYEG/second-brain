---
type: infrastructure
status: active
tags: [40two, digitalocean, docker]
updated: 2026-10-22
---


# 40Two Droplet

DigitalOcean droplet `40two-droplet-1` hosting the [[40Two]] self-hosted stack. Run as root.

## Layout
- `/opt/40two-stack` — single `docker-compose.yml`; dirs `caddy/`, `nginx/`, `vaultwarden-data/`
- Per-service env files: `.env.<service>` (e.g. `.env.leantime`)
- Caddy fronts everything

## Services
| Service | URL | Notes |
|---|---|---|
| Invoice Ninja | quotes.40two.ca | Quotes/invoices; built-in approval/signature |
| Vaultwarden | passwords.40two.ca | Self-hosted Bitwarden |
| Keeper | calendar.40two.ca | keeper.sh calendar sync |
| QBO MCP server | qbo.mcp.40two.ca | FastMCP in Docker, compose service `qbomcp`; Claude sign-in via 40Two Entra ID app "Claude MCP – QuickBooks"; Intuit dev app "40Two MCP" on production keys, connected to 40Two Group Inc. |
| Leantime | — | Planned |

Email via Resend SMTP.

## Access
Credentials live in Vaultwarden and the `.env.<service>` files on the host — never in this vault.

## Maintenance
- Auto-updates monthly, mid-month (cron on the 15th).
- Monthly cron on the 15th is too slow for emergency CVEs; patch by hand (see [[PHP2Shell Droplet Patch Runbook]]).
- Covered by the weekly server health check — see [[Scheduled Briefs]].

## Links
[[Claude Integrations]]

## Log
- 2026-10-22: php2shell (CVE-2026-109618/109619) exposure is Invoice Ninja (php:8.4-fpm base, last auto-update Oct 15 = pre-patch). Patched image invoiceninja-debian:5.13.50 is out (pushed Oct 21 23:15 UTC, after php 8.4.27). Claude couldn't SSH from Cowork; runbook written: [[PHP2Shell Droplet Patch Runbook]]. Not yet applied.
