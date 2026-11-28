---
type: decision
date: 2026-11-05
updated: 2026-11-05
status: decided
---

# Team sites rename: naming and domains

**Context.** The [[Team Sites Rename]] spec needed seven decisions before the rename PRs could be scoped.

**Decisions.**
- Brand: "Daily Faceoff <City>" (two words). Former names stay as alternateName in schema permanently.
- Domains: new standalone domains, dfo<city>.com canonical (dfoedmonton.com, dfocalgary.com, dfovancouver.com, dfotoronto.com, dfowinnipeg.com, dfodetroit.com). dailyfaceoff<city>.com and the .ca pairs are aliases that 301 to canonical with no pop-up marker. 32-city portfolio registered for future sites.
- Transition line: "Daily Faceoff <City>, the new home of <FormerName>", live for one month after each cutover, then removed (pop-up too).
- Network names (The Nation Network, Nation Sites, Nation Gear) unchanged.
- Scope: six hockey sites. Pilot on WingsNation, then Jets, Flames, Canucks, Leafs, Oilers last. BlueJaysNation and OilersNation.de deferred.
- Disqus: thread identifier stays on the old origin forever; no URL mapping.
- Pop-up: redirected visitors only, once per browser.

**Alternatives considered.** Subdomains or folders under dailyfaceoff.com (stronger SEO consolidation, more routing work); Disqus URL mapping (cleaner, riskier); showing the pop-up to everyone for the month.

**Consequences.** Old domain strings live in config permanently (disqus.identifierOrigin, legacyDomains). PRs 1 to 9 in the spec can start now; cutover PRs are one per site.
