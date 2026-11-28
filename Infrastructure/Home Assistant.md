---
type: infrastructure
status: active
tags: [home, homeassistant, proxmox, zigbee, backups]
updated: 2026-11-05
---

# Home Assistant

Home automation — Home Assistant OS as a VM on the [[Proxmox Host]] (from 2026-09-06; previously a physical laptop that died).

## What it is
- HAOS VM (helper script `haos-vm.sh` from community-scripts, 2 cores / 4 GB / 32 GB, q35, UEFI)
- Zigbee USB coordinator passed through to the VM by USB vendor/device ID (ZHA)
- Add-ons restored from backup: Mosquitto (MQTT broker used by the [[Frigate NVR Box]]), Google Drive Backup, others per `backup.json`

## Access
- Web UI on port 8123 on the VM's IP; user credentials in Vaultwarden
- Google Drive: folder `Home Assistant Backups` in Mike's infinitysquared Drive — daily full backups from the Google Drive Backup add-on

## Backups
- **HA layer** — Google Drive Backup add-on, daily; keep as-is (offsite, restores anywhere). Optional second location: HA network storage → Synology SMB share.
- **VM layer** — Proxmox backup job → Synology NFS share `proxmox-backups` (storage ID `synology`), daily 03:00, snapshot mode, ZSTD, retention keep-last 7 / weekly 4 / monthly 3.

## Open items (week of 2026-09-07)
- [ ] Create HAOS VM on the [[Proxmox Host]] via the helper script (Advanced → storage on the SSD-backed pool)
- [ ] Plug Zigbee stick into the Proxmox host (USB 2.0 port, short extension) → VM Hardware → Add USB by vendor/device ID → power-cycle VM
- [ ] Restore `Full Backup 2026-09-05 17:46:37.tar` via onboarding "Restore from backup", all boxes ticked (fallback: the 09-04 backup)
- [ ] Verify ZHA; fix serial port under ZHA → Configure if needed (never re-pair / migrate radio)
- [ ] Old-IP references: give the VM the laptop's DHCP reservation, or update Frigate `mqtt: host:` and anything else that pointed at the laptop
- [ ] Synology: shared folder `proxmox-backups`, enable NFS, NFS rule for the Proxmox IP (RW, map root to admin)
- [ ] Proxmox: Datacenter → Storage → Add NFS `synology` (content VZDump), retention 7/4/3
- [ ] Proxmox: Datacenter → Backup → daily 03:00 job, all VMs, snapshot, ZSTD, email on failure → Run now
- [ ] Check VM Options → QEMU Guest Agent enabled
- [ ] Test restore of the first backup to a spare VM ID, then delete it
- [ ] Confirm the Google Drive Backup add-on is running and still uploading after the restore
- [ ] Update this page + [[Frigate NVR Box]] with the final IP/MQTT host

## Wall Panel dashboard
- Storage-mode dashboard `wall-panel` (sidebar: Wall Panel), 5 views: home, rooms, cameras, media, security; HomeDeck-style tablet layout built with button-card templates, card-mod, advanced-camera-card
- Tablet URL: `/wall-panel/home?wp_enabled=true` (Wallpanel hides sidebar/header)
- Helper script `script.wallpanel_toggle_group` (room power buttons: all off if any on, else all on)
- Clock reads HA's `sensor.time` / `sensor.date`, not the browser (Alberta Time UTC-6 since 2026-11-01; stale client tz data shows an hour behind)
- card-mod also loaded via `frontend: extra_module_url` in configuration.yaml so styles apply on first render; update that URL if HACS updates card-mod
- Registry backup taken before changes: `/homeassistant/backups/wallpanel-prep-20261103/`
- Areas added: Outside Front, Outside Back; dead TP-Link KS205 duplicates hidden (Matter entities are the live ones)

## Maintenance
- HA updates from Settings → System → Updates; take a Proxmox snapshot of the VM before major upgrades
- Watch the Google Drive folder size (daily ~600 MB, add-on prunes by its own retention)

## Log
- 2026-09-06 — Laptop died. Backups confirmed in Google Drive. Decided on a HAOS VM on Proxmox (see [[2026-09-06 Home Assistant as HAOS VM on Proxmox]]); runbook and backup plan written, work scheduled for this week.
- 2026-11-03 - Built the Wall Panel dashboard (5 tabs) from a HomeDeck-style mockup; added Outside Front/Back areas, hid dead TP-Link duplicates, added card-mod extra_module_url and restarted HA. Offline at build time: front door lock, all 6 ZHA door contacts, 2 ZHA motion sensors, kitchen Smart Switch, Owen/Riley Tuya lights, Tuya back door/gazebo plugs, East Balcony camera.
- 2026-11-05 - Added automation `front_lights_mike_arrives_after_dark` (front exterior lights on when Mike arrives after sunset; 15 min auto-off if arriving between 01:00 and the pre-sunrise window). Fixed Pre-Sunrise On / Turn Off Sunrise + 30 offsets (were -60 s / +30 s, lights ran ~90 s; now -1 h / +30 min). Known gaps: Flo Valve Closed template points at a non-existent switch; person.amber has no device tracker linked.
- 2026-11-05 - Fixed Flo Valve Closed template (now main or suite valve). Added `Notify - Flo water valve closed` (time-sensitive push), `Notify - Offline devices daily` (08:00, entities labelled 'Offline alert', 46 labelled), `Lights - Kitchen - LED strip red night light` (22:00 dim red, 07:00 restore snapshot). Wall Panel gained a Climate tab (6 ecobee tiles: setpoint, Home/Away/Sleep, heat/off). Notifications go to notify.mobile_app_ma_apple (two phones share that name; test reached Mike). climate.my_ecobee_2 ('My ecobee', Smart Premium) has no area.
