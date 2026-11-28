---
type: reference
updated: 2026-10-22
tags: [security, php, digitalocean, 40two, runbook]
---

# PHP2Shell Droplet Patch Runbook

CVE-2026-109618 + CVE-2026-109619 ("php2shell"): unauthenticated RCE in PHP core, fixed 2026-10-21 in **8.5.12 / 8.4.27 / 8.3.36 / 8.2.35**. Exploitation in the wild reported since Oct 17; PoC code circulating. 8.1 and older: no official release, upgrade. Cloudways already patched ([[Cloudways Hosting]]). This covers the two self-managed droplets: [[40Two Droplet]] and the NHL Fantasy droplet.

Run as root over SSH. Claude could not reach the droplets from Cowork on 2026-10-22 (see Why manual, bottom). Do not paste env values or passwords anywhere; the commands below read them inside the containers.

## Upstream status (checked 2026-10-22)
- Invoice Ninja Debian image (`invoiceninja/invoiceninja-debian`) is built `FROM php:8.4-fpm`.
- Official `php:8.4.27-fpm` was published 2026-10-21 17:31 UTC.
- `invoiceninja-debian:5.13.50` (= `5.13`, `5`, `latest`, digest `sha256:a441339c959b...`) was pushed 2026-10-21 23:15 UTC, after the patched base. `5.13.49` was also re-pushed 18:11 UTC. Expect PHP 8.4.27 in 5.13.50; **confirm with `php -v` after pulling** (step 3) before trusting it.
- The droplet's monthly auto-update ran Oct 15, so it is on 5.13.48 or older (pre-patch). Next cron run is Nov 15: too late, patch by hand now.

## Droplet 1: 40two-droplet-1 (/opt/40two-stack)

### 1. Inventory (read-only)
```bash
cd /opt/40two-stack
hostnamectl | head -3
# Host PHP
command -v php && php -v | head -1
dpkg -l | grep -E '^ii\s+php' || echo "no host php packages"
# Containers, images, and PHP inside each
docker compose ps --format 'table {{.Service}}\t{{.Image}}\t{{.Status}}'
for c in $(docker ps --format '{{.Names}}'); do
  v=$(docker exec "$c" sh -c 'command -v php >/dev/null 2>&1 && php -v | head -1' 2>/dev/null)
  printf '%-30s %-55s %s\n' "$c" "$(docker inspect -f '{{.Config.Image}}' "$c")" "${v:-no php}"
done
# Record current Invoice Ninja image digest(s) for rollback
docker compose images | grep -i ninja
for i in $(docker compose images -q 2>/dev/null); do docker image inspect -f '{{index .RepoTags 0}} {{index .RepoDigests 0}}' "$i"; done | grep -i ninja | tee /root/in-pre-patch-digests.txt
grep -n -i 'ninja' docker-compose.yml
```
Expected: PHP only in the Invoice Ninja container(s) (app; worker/scheduler run under supervisord inside the same image unless split into their own services). Vaultwarden (Rust), Keeper, qbomcp (Python), Caddy and nginx should show `no php`. If anything else shows PHP < patched, add it to the list.

### 2. Back up first
```bash
cd /opt/40two-stack
TS=$(date +%Y%m%d-%H%M); B=/root/backups/php2shell-$TS; mkdir -p "$B"
cp -a docker-compose.yml .env* "$B"/   # stays on the host, root-only
chmod 700 "$B"
# DB service name: check with  docker compose ps  (mysql / mariadb / db)
DB=mysql
docker compose exec -T "$DB" sh -c 'exec mysqldump --single-transaction --routines --triggers -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' | gzip > "$B/ninja-db.sql.gz"
gunzip -t "$B/ninja-db.sql.gz" && ls -lh "$B/ninja-db.sql.gz"   # must be non-trivial in size
# Volumes belonging to Invoice Ninja (public, storage; db volume is covered by the dump)
docker volume ls --format '{{.Name}}' | grep -i -E 'ninja|app_|storage|public'
for v in <app_storage_volume> <app_public_volume>; do
  docker run --rm -v "$v":/v:ro -v "$B":/b alpine tar czf "/b/$v.tgz" -C /v .
done
ls -lh "$B"
```
If the stack uses bind mounts instead of named volumes (check `grep -n -A8 ninja docker-compose.yml`), tar those directories instead.
Also take a **DigitalOcean snapshot** of the droplet (Control Panel > Droplet > Snapshots > Take live snapshot). This is the whole-box rollback.

### 3. Update Invoice Ninja
```bash
cd /opt/40two-stack
# Pin the patched tag so rollback is explicit (edit the image: line if it says :latest or an older tag)
sed -n '/ninja/,/^\s*$/p' docker-compose.yml | grep image
#   image: invoiceninja/invoiceninja-debian:5.13.50
docker compose pull <ninja services>
docker compose run --rm --no-deps --entrypoint php <app service> -v | head -1   # must say 8.4.27 or newer BEFORE going live
docker compose up -d <ninja services>
docker compose ps
```
If `php -v` still shows < 8.4.27, stop: do not `up -d`; wait for a newer tag (watch github.com/invoiceninja/dockerfiles/releases) and apply the interim mitigation below.

### 4. Verify
```bash
cd /opt/40two-stack
for c in $(docker ps --format '{{.Names}}'); do v=$(docker exec "$c" sh -c 'command -v php >/dev/null 2>&1 && php -v | head -1' 2>/dev/null); [ -n "$v" ] && echo "$c: $v"; done
docker compose exec <app service> supervisorctl status        # php-fpm, queue worker(s), scheduler all RUNNING
docker compose exec <app service> php artisan schedule:list | head
docker compose exec <app service> php artisan queue:failed | tail -5
docker compose exec <app service> sh -c 'tail -n 50 storage/logs/laravel.log' | grep -i -E 'error|exception' | tail
docker compose logs --since 10m <ninja services> | grep -i -E 'error|fatal' | tail
curl -sS -o /dev/null -w 'quotes.40two.ca %{http_code}\n' https://quotes.40two.ca/
curl -sS -o /dev/null -w 'passwords %{http_code}\n' https://passwords.40two.ca/
curl -sS -o /dev/null -w 'qbo mcp %{http_code}\n' https://qbo.mcp.40two.ca/mcp
```
Then log in to quotes.40two.ca, open a quote, and send a test email to yourself (proves queue + Resend SMTP). Next minute's scheduler tick should show in the log.

### 5. Rollback
- App only: set `image:` back to the pre-patch tag/digest in `/root/in-pre-patch-digests.txt`, `docker compose up -d <ninja services>`. (Rolling back reopens the CVE: only do this if 5.13.50 breaks the app, and apply the interim mitigation.)
- Data: restore the dump `gunzip -c $B/ninja-db.sql.gz | docker compose exec -T mysql sh -c 'exec mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'` and untar the volume archives into the volumes (`docker run --rm -v <vol>:/v -v $B:/b alpine sh -c 'rm -rf /v/* && tar xzf /b/<vol>.tgz -C /v'`). Only needed if a migration in 5.13.50 corrupted data.
- Whole box: restore the DO snapshot.

### 6. Host PHP (only if step 1 found any)
```bash
apt-cache policy $(dpkg -l | awk '/^ii\s+php[0-9.]+-(fpm|cli|common)/{print $2}') | head -20
grep -r ondrej /etc/apt/sources.list.d/ 2>/dev/null   # ondrej PPA = upstream versions (target 8.4.27 / 8.3.36 / 8.2.35)
apt-get update && apt-get install --only-upgrade $(dpkg -l | awk '/^ii\s+php/{print $2}')
systemctl restart 'php*-fpm' 2>/dev/null; systemctl reload apache2 2>/dev/null
php -v | head -1
apt changelog $(dpkg -l | awk '/^ii\s+php[0-9.]+-common/{print $2}') 2>/dev/null | grep -m3 -E 'CVE-2026-10961[89]'   # distro builds backport; version string will not say 8.4.27
```
PHP 8.1 or older on the host: no fix; move to 8.3/8.4 (ondrej PPA) or remove PHP if unused.

### Interim mitigation (only if patching must wait)
Per Tenable/PHP: in php.ini (or a mounted `zz-php2shell.ini` in the container's `conf.d`) set `session.upload_progress.enabled=0` and `memory_limit=-1`, restart PHP workers. Reduces, does not remove, exposure. Updating is the only fix.

## Droplet 2: NHL Fantasy droplet
Vault has no host record for it. Evidence from CI (pip-audit, pnpm audit) says nhl-fantasy-hub is Python + Node, so PHP is not expected. Confirm with the same read-only inventory:
```bash
hostnamectl | head -3
command -v php && php -v | head -1; dpkg -l | grep -E '^ii\s+php' || echo "no host php"
docker ps --format 'table {{.Names}}\t{{.Image}}\t{{.Status}}' 2>/dev/null
for c in $(docker ps --format '{{.Names}}' 2>/dev/null); do v=$(docker exec "$c" sh -c 'command -v php >/dev/null 2>&1 && php -v | head -1' 2>/dev/null); echo "$c: ${v:-no php}"; done
ss -ltnp | grep -E ':(80|443|9000)\s'                # any web/php-fpm listener
systemctl list-units --type=service --state=running | grep -i -E 'php|apache|nginx|caddy'
crontab -l; ls /etc/cron.d                            # the nightly ingestion jobs live here or in systemd timers
systemctl list-timers --all | head -20
```
- No PHP anywhere: nothing to patch for this CVE; note it in the droplet's infra page (create one, it doesn't exist yet). Still worth `apt-get update && apt-get upgrade` for routine security.
- PHP found (e.g. phpMyAdmin/Adminer/pgAdmin-style tool): patch as in step 6 or update the container image; if it is an unused admin tool, stop and remove it.

## Why manual
2026-10-22: Cowork's device shell on the PC has no direct network (hostname-allowlist HTTPS proxy only; DNS for quotes.40two.ca fails and the proxy refuses it), so SSH to either droplet is impossible from there. The cloud container has no SSH route either. Fix options: allow all domains under the account's Capabilities settings (lets `device_bash` SSH), or finish the SSH MCP stack on HP-docker-1 (ssh.mcp.40two.ca) and add both droplets.
