# Team Sites Rename: Engineering Spec

Repo: `nationnetwork/next-team-sites`
Status: Draft v2 (decisions settled 2026-11-05)
Written: 2026-11-05, against `main` at `f2c5c9e1` (origin at `b3c80c38`; the two newer commits only touch live-odds config)
Source: `Team-Sites-Rename-Audit.xlsx` (Oct 7 audit of the repo and all 8 live sites). Row IDs from that workbook (META-, HARD-, STUB-, RISK-, ACT-) are cited where useful.

---

## 1. Purpose

The Nation team sites (OilersNation, FlamesNation, CanucksArmy, TheLeafsNation, JetsNation, WingsNation, BlueJaysNation, OilersNation.de) are being renamed to the Daily Faceoff city brands. This spec covers every change needed **in this repo** so that:

1. The rename is a config change per site, not a code hunt.
2. Nothing that works today (comments, newsletter signup, in-article links, ad delivery, search rankings) breaks when the name or domain changes.
3. Known SEO bugs are fixed before the new brand inherits them.
4. Redirected visitors see a one-time "Why did you end up here" pop-up.

Out of scope for this repo: WordPress content edits, Vercel project settings, DNS, Disqus/Mailchimp/GTM/ad-platform changes, legal copy. Those are tracked on the Action Items tab of the workbook.

## 2. Decisions (settled 2026-11-05)

| # | Decision | Outcome |
|---|---|---|
| D1 | Brand name and spelling | **Daily Faceoff <City>** (two words), matching the existing bios, sign-offs and @dfo<city> handles. Former name per site is the current brand (OilersNation, FlamesNation, CanucksArmy, TheLeafsNation, JetsNation, WingsNation). |
| D2 | Where the sites live | **New standalone domains; dfo<city>.com is canonical.** dailyfaceoff<city>.com and the .ca pairs (dfo<city>.ca, dailyfaceoff<city>.ca for Canadian cities) are registered aliases that 301 to the canonical host. A 32-city portfolio exists; only the six below are in scope now. |
| D3 | Transition wording and duration | "Daily Faceoff <City>, the new home of <FormerName>". Transition line and pop-up stay live for **one month** after each site's cutover (`transitionUntil` = cutover + 1 month). `alternateName` in structured data stays permanently. |
| D4 | Network names | **Unchanged.** "The Nation Network", "Nation Sites", "Nation Gear" stay as they are. |
| D5 | Scope and order | Six hockey sites. **WingsNation is the pilot**, then Jets, Flames, Canucks, Leafs, Oilers last. BlueJaysNation and OilersNation.de get the shared bug fixes (they share the code) but no rename values this round. |
| D6 | Disqus | Thread identifier stays on the **old origin** permanently (`disqus.identifierOrigin`); no URL mapping. |
| D7 | Pop-up audience | **Redirected visitors only** (the `?from` marker), once per browser. |

### 2.1 Site table

| Package | Former name | Old host | Canonical new host | Aliases (301 to canonical) | New name |
|---|---|---|---|---|---|
| oilersnation | OilersNation | oilersnation.com | dfoedmonton.com | dailyfaceoffedmonton.com, dfoedmonton.ca, dailyfaceoffedmonton.ca | Daily Faceoff Edmonton |
| flamesnation | FlamesNation | flamesnation.ca | dfocalgary.com | dailyfaceoffcalgary.com, dfocalgary.ca, dailyfaceoffcalgary.ca | Daily Faceoff Calgary |
| canucksarmy | CanucksArmy | canucksarmy.com | dfovancouver.com | dailyfaceoffvancouver.com, dfovancouver.ca, dailyfaceoffvancouver.ca | Daily Faceoff Vancouver |
| leafsnation | TheLeafsNation | theleafsnation.com | dfotoronto.com | dailyfaceofftoronto.com, dfotoronto.ca, dailyfaceofftoronto.ca | Daily Faceoff Toronto |
| jetsnation | JetsNation | jetsnation.ca | dfowinnipeg.com | dailyfaceoffwinnipeg.com, dfowinnipeg.ca, dailyfaceoffwinnipeg.ca | Daily Faceoff Winnipeg |
| wingsnation | WingsNation | wingsnation.com | dfodetroit.com | dailyfaceoffdetroit.com | Daily Faceoff Detroit |
| bluejaysnation | BlueJaysNation | bluejaysnation.com | (not this round) | | |
| oilersnationde | OilersNation.de | de.oilersnation.com | (not this round) | | |

Confirm the `www.` form of each old host is also attached and redirected; the audit did not test it.

## 3. Conventions

- One PR per workstream below, targeting `integration`, then promoted to `main`. Keep WS6 and WS10 behind config so they can merge early and activate at cutover.
- Every change applies to all 8 site packages unless stated. `pages/index.js` and the per-site page files are duplicated 8 times; change all 8 in the same PR.
- No new TypeScript, no new dependencies unless listed. Follow `AGENTS.md`.
- Each workstream lists acceptance criteria. The QA script in section 6 checks most of them automatically.

---

## 4. Config schema changes (foundation for everything else)

### 4.1 `identity` block additions

Add to every `packages/<site>/site.config.js` under `identity`:

```js
identity: {
  // existing: sport, domain, logo, slug, primary, accent, name, shortName, cityName, teamName, title, description, disclaimer
  key: 'oilersnation',              // package key; used by the newsletter registry and network.js (WS6, WS7)
  lang: 'en',                       // 'de' for oilersnationde. Drives <html lang>, og:locale, inLanguage, RSS and news sitemap language (WS12)
  formerName: 'OilersNation',       // old brand, exact public spelling. Used for alternateName, pop-up copy, transition line
  transitionLine: '',               // at cutover: 'Daily Faceoff Edmonton, the new home of OilersNation'. Empty string hides it everywhere
  transitionUntil: '',              // at cutover: ISO date one month after cutover. After it, transition line and pop-up stop rendering
  legacyDomains: [],                // at cutover: ['oilersnation.com', 'www.oilersnation.com']. Used by WS6 and WS10
  aliasDomains: [],                 // at cutover: ['dailyfaceoffedmonton.com', 'dfoedmonton.ca', 'dailyfaceoffedmonton.ca', and www. forms]. 301 to canonical, no pop-up marker (WS10)
  socials: {                        // handles, not URLs; replaces the ad-hoc seo.twitter.tag usage
    x: '@dfoedmonton',
  },
},
```

Rules:
- `identity.name` stays the single source of the brand name. Do not add a second "displayName".
- `identity.domain` keeps its current form (`https://host`, no trailing slash) and keeps the **old** value until that site's cutover PR, when it becomes `https://dfoedmonton.com` (per the site table). Add a shared helper `siteOrigin(siteConfig)` in `packages/shared/src/lib/utils.js` that returns it, and use the helper everywhere instead of string-concatenating `'https://' + domain` (the cause of the `https://https://` bug).
- Strip the trailing space from `identity.name` in `packages/oilersnationde/site.config.js` (currently `'OilersNation.de '`).
- Rename the key `shortname` to `shortName` in `packages/leafsnation/site.config.js:95` and `packages/bluejaysnation/site.config.js:53` (the Disqus `shortname` key at lines 157 / 112 is a different block and stays).

### 4.2 `post_processor` block

```js
post_processor: {
  original_domain: 'oilersnation.com',          // keep for now
  original_domains: ['oilersnation.com'],       // NEW: every host that should be treated as "ours" in article bodies. At cutover: [newHost, ...legacyDomains]
  source_origin_domain: 'publish.oilersnation.com',
},
```

WS6 switches readers to `original_domains`; `original_domain` is deleted once nothing reads it.

### 4.2a `disqus` block

```js
disqus: {
  shortname: 'oilersnation-next',
  script: '...',
  identifierOrigin: 'https://oilersnation.com',   // NEW. Never change this after launch: thread identifiers are built from it (D6)
},
```

### 4.3 `rename` block (new, drives WS10 and WS11)

```js
rename: {
  popup: {
    enabled: false,
    queryParam: 'from',             // marker the old-domain redirect appends: ?from=oilersnation
    acceptedValues: ['oilersnation'],
    articleUrl: '/news/<announcement-slug>',
    storageKey: 'dfo_rename_popup_v1',
    title: 'Why did you end up here',
  },
},
```

### 4.4 Config validation

Add `packages/shared/src/lib/validateSiteConfig.js` and call it from `packages/shared/src/components/site_config_context.js` (dev and build time only). It throws if:
- `identity.name`, `shortName`, `teamName`, `cityName`, `domain`, `lang`, `formerName` are missing or have leading/trailing whitespace
- `identity.domain` does not match `^https://[^/]+$`
- `seo.open_graph.site_name` is missing
- `post_processor.original_domains` is not a non-empty array

This is what stops the `shortname` and trailing-space class of bug from coming back.

**Acceptance:** all 8 sites build with the new keys; `pnpm lint` passes; a deliberately broken config fails the build with a readable message.

---

## 5. Workstreams

### WS1: Brand text through config

**Problem.** Brand text is already mostly config-driven. The remaining typed strings and the `name` dependents need one pass so the rename is a values change (HARD-004..008 and equivalents on every site).

**Changes.**
- `packages/<site>/src/pages/responsible-gambling.js:9-11`: replace the typed `'Oilers Nation Responsible Gambling'` fallbacks with `` `${siteConfig.identity.name} Responsible Gambling` ``. All 8 files.
- `packages/<site>/src/pages/<team>-line-combinations/index.js:20-25` (7 hockey sites): drop the hardcoded `The ` before `identity.name` in the default description. It reads "from The Daily Faceoff Edmonton" otherwise.
- `packages/<site>/src/pages/shows/index.jsx:52-59`: hero reads "`{name}` Shows News, Rumors and Analysis / MORE `{name}`. EVERY DAY." Replace with `siteConfig.shows.heroHeading` / `heroSub` config strings (add to the existing `shows` block with sensible defaults).
- `packages/shared/src/components/blocks/NewsletterCrossPromo.jsx:67-69`: "Start with `{name}`. Add the rest of The Nation." Keep the wording (D4: network names stay) but move it to config (`newsletter.weekly.page.crossPromoHeading`) so it can change without a deploy.
- `packages/shared/src/components/layout.js:98-102`: the disclaimer bar already renders `identity.disclaimer`. Add: if `identity.transitionLine` is set and `transitionUntil` is in the future, render it as a short line above the disclaimer (one `<p>`, same styling). This is the primary on-page home for the transition line.
- `packages/shared/src/components/navbar.js:50`: nav logo `alt="logo"` becomes `alt={siteConfig.identity.name}`.
- `packages/shared/src/components/blocks/author_with_posts.js:23`: "Author at `{name}`" is fine; no change. Listed so QA checks it after the rename.
- Values (in each site's cutover PR, per the site table and D3): update `identity.name`, `title`, `description`, `disclaimer`, `formerName`, `transitionLine`, `seo.open_graph.site_name`, `seo.open_graph.images[0].alt`, `seo.categoryMetaDescriptions.*`, `seo.categorySEOTitles.*` in every site config. Suggested wording per site is on the Copy Spots tab.
- Delete `seo.statsMetaDescription` from every config (nothing reads it, HARD rows "Brand name in unused config").

**Acceptance.** `rg -n "Oilers Nation|OilersNation|Flames Nation|FlamesNation|Canucks Army|CanucksArmy|Leafs Nation|LeafsNation|Jets Nation|JetsNation|Wings Nation|WingsNation|Blue Jays Nation|BlueJaysNation" packages --glob '!site.config.js' --glob '!ads.txt' --glob '!*.md'` returns only `newsletters.js` (handled in WS7), `menus.js` (WS7), `footer.js` (WS7), `privacy_policy.js` (legal, out of scope), import paths in `BettingPost/CommercialPost/PaidSocialPost` (WS5), and `package.json` names (WS13).

### WS2: Canonical and og:url on every template

**Problem.** 14 page files per site set `<NextSeo>` with no `canonical`, and `og:url` falls back to the homepage on all of them (META-001, META-002). Betting pages have a malformed canonical (WS3).

**Changes.**
- Add `packages/shared/src/lib/seo.js` exporting `pageSeo(siteConfig, path, { title, description, image })` that returns a NextSeo props object with `canonical: siteOrigin + path` and `openGraph.url` set to the same value. Path must start with `/` and have no query string.
- Use it in (per site, 8 copies each): `archive/[date]/index.js`, `author/[slug].js`, `authors.js`, `categories.js`, `category/[slug]/index.js`, `category/[slug]/[date].js`, `contact.js`, `contests/[slug].jsx`, `<team>-line-combinations/index.js`, `newsletter/weekly.js`, `privacy-policy.js`, `terms-of-service.js`, `shows/index.jsx`, `index.js` (homepage: canonical = origin + `/`).
- Shared: `packages/shared/src/components/pages/LiveOddsPage.jsx` and `EvergreenPage.jsx` take a `path` prop and use the helper.
- Category weekly pages (`category/[slug]/[date].js`) canonical to their own dated URL, not the category root.
- `_app.js:36` keeps `DefaultSeo openGraph` as the fallback; per-page values override it.

**Acceptance.** QA script: every HTML page returns exactly one `<link rel="canonical">` equal to its own URL (no trailing slash, no query string) and `og:url` equal to the canonical. Zero pages with `og:url` equal to the homepage except the homepage.

### WS3: SEO and metadata bug fixes

All confirmed live on 2026-10-07 and still present in code at `f2c5c9e1`.

| Bug | File | Fix |
|---|---|---|
| Canonical, og:url and JSON-LD `mainEntityOfPage` are `https://https://<domain>/...` on every `/betting/<uri>` page | `packages/shared/src/components/pages/PageSEO.jsx:20`, `PageJsonLd.jsx:20` | Use `siteOrigin(siteConfig) + page.uri`. Normalise a trailing slash off `page.uri`. |
| `/responsible-gambling` og:url is `https://https://<domain>undefined` | same two files; `packages/shared/src/lib/wp-queries.js:1892` (`fetchPageBySlug` does not return `uri`) | Add `uri` to the query. Pass `path` explicitly from the page file. |
| NewsArticle `publisher.logo` points at `/public/logo.png` (404) | `packages/shared/src/components/posts/PostJsonLd.jsx:36` | `siteOrigin + '/logo.png'` (replace with the new share image in WS8). |
| NewsArticle `author.url` points at `/authors/<slug>` (404) | `PostJsonLd.jsx:11` | `/author/<slug>`. |
| Meta description, og:description and schema description contain raw `<p>` and entities | `PostSEO.jsx:20,25`, `PostJsonLd.jsx:32`, `PageSEO.jsx:24,29` | Pass excerpts through `processExcerpt` (`packages/shared/src/lib/serverSideProcessors.js:3`) and decode entities; cap at 160 chars for meta, 300 for og. |
| `twitter:site` is a profile URL, not a handle | `_app.js:37` passes `siteConfig.seo.twitter` | Pass `{ site: identity.socials.x, cardType: 'summary_large_image' }`. |
| `safari-pinned-tab.svg` linked with `rel="manifest"` | `_app.js:60-63` (same block in all 8) | `rel: 'mask-icon'`, add `color`. |
| Facebook share hashtag is `#Oilers Nation` (space) | `packages/shared/src/components/socials/ArticleSocialIcons.jsx:17` | Add `identity.hashtag` to config (no spaces); use it. |
| `utm_source` on Daily Faceoff links is `identity.name` lowercased with a space | `block_posts_from_dfo.js:74`, `block_top_posts_text_dfo.js:66` | Add `identity.utmSource` (stable slug, e.g. `oilersnation`); do not change it at rename so GA history stays continuous. |
| Legacy dated article URLs redirect with 307 | `packages/<site>/next.config.js` (the `permanent: false` entry, line 75 on oilersnation) | `permanent: true`. |
| Schedule page canonical built from `getBaseURL()` while articles use `identity.domain` | `packages/shared/src/components/pages/SchedulePage.jsx:38-43` and the other `pages/*Page.jsx` | All canonicals go through `siteOrigin` (see WS6). |
| Leafs description reads "The The Leafs Nation. Latest undefined lineups" | `packages/leafsnation/site.config.js:95` | Covered by 4.1 key rename. |

**Acceptance.** QA script: no URL in canonical, og:url or JSON-LD contains `https://https://` or `undefined`; `publisher.logo` and `author.url` return 200; no `<` in any description; `twitter:site` starts with `@`.

### WS4: Structured data

**Changes.**
- `packages/shared/src/components/jsonld/NewsMediaOrganizationJsonLd.jsx`: add `alternateName: identity.formerName` (always, including after the transition), `sameAs: [social profile URLs from seo.facebook/instagram/twitter/bsky/youtube]`, `logo` as an `ImageObject` pointing at the new square logo.
- `packages/<site>/src/pages/index.js:12-23` WebSite schema: move into a shared `WebSiteJsonLd` component; add `alternateName`. Delete the 8 inline copies.
- `packages/shared/src/components/jsonld/AuthorJsonLd.jsx`: `url` absolute (`siteOrigin + '/author/' + slug`), add `worksFor: { '@type': 'Organization', name: identity.name }`.
- `packages/shared/src/components/jsonld/ContactPageJsonLd.jsx`: no change; re-validate.
- `PostJsonLd.jsx:34` `inLanguage` from `identity.lang` (WS12).

**Acceptance.** Google Rich Results test passes on homepage, one article, one author page, contact page, one betting page on every site. `alternateName` present on homepage schema.

### WS5: Shared post templates import the Oilers config

**Problem.** `packages/shared/src/components/posts/BettingPost.jsx:1`, `CommercialPost.jsx:1`, `PaidSocialPost.jsx:1` import `../../../../oilersnation/site.config` directly. Every site therefore uses the Oilers BAM property on commercial posts, and renaming the package breaks the build (RISK-07 neighbour, HARD "Hardcoded import").

**Change.** Replace with `useSiteConfig()` from `packages/shared/src/components/site_config_context.js` (already used elsewhere in the same folder). Verify `siteConfig.ads.bam` exists in every config; add it where missing with the correct per-site property ID (confirm IDs with Ad Ops).

**Acceptance.** `rg "oilersnation/site.config" packages/shared` returns nothing. A betting post on flamesnation.ca renders the Flames BAM property ID in the page source.

### WS6: One domain, old and new

**Problem.** The site's own domain is read from three sources: `identity.domain`, `getBaseURL()` (Vercel env), and `seo.open_graph.url` (`NEXT_PUBLIC_DOMAIN`). Several features key on the exact domain string (RISK-01..04, RISK-06).

**Changes.**
1. **Single source.** `getBaseURL()` in `packages/shared/src/lib/vercel.js` keeps its preview/localhost behaviour but returns `siteOrigin(siteConfig)` in production. `seo.open_graph.url` is removed from config and derived. Grep every `getBaseURL()` call (robots, sitemaps, schedule canonical, newsletter feed, responsible-gambling) and confirm they are happy with the result.
2. **Article bodies.** `packages/shared/src/components/CleanWPHTML.jsx:255-268, 596-606` and `packages/shared/src/lib/feed.js:35-39`: replace `=== original_domain` with `original_domains.includes(host)`. Links to any host in the list are rewritten to relative internal links (no `target=_blank`, no `nofollow`); images on any host in the list are rehosted from `source_origin_domain`.
3. **Image optimiser.** `packages/<site>/next.config.js:20-28` `remotePatterns`: generate from `[identity.domain host, ...identity.legacyDomains, source_origin_domain, ...shared hosts]` instead of a typed list, so a new domain cannot be forgotten.
4. **Followed links.** `seo.nofollow_exemptions` in every config: generate the sister-site part from a shared `packages/shared/src/config/network.js` (WS7) so new domains are added once.
5. **Newsletter registry.** `packages/shared/src/lib/newsletters.js:198` `getNewsletter(currentDomain)` matches on `domain`. Change the registry key to the site package key (`oilersnation`, `flamesnation`, ...) and look up by `siteConfig.key` (add `key` to each config). Domain strings in the registry become display-only (`signupUrl`).
6. **Disqus.** `PostByline.jsx:49-50` and `wp_post.js:118-119` build the thread identifier as `identity.domain + '/news/' + slug`. Build the identifier from `disqus.identifierOrigin` (4.2a), which stays on the old origin permanently (D6). The `url` property passed to Disqus moves to the new canonical URL. Document in the config comment that changing `identifierOrigin` orphans every thread.
7. **Preferred Sources.** `PreferredSourceButton.jsx:102-104` uses `identity.domain`. No code change; add to QA so it is re-tested on the new domain.

**Acceptance.** With `legacyDomains` set and `original_domains` containing both hosts: an article containing a link to `https://oilersnation.com/news/x` renders it as `/news/x` with no `rel="nofollow"`; an image on the old host still renders through `next/image`; Disqus thread identifier in page source is unchanged from today's value for an existing post; `/newsletter/weekly` still renders the Mailchimp form with list IDs after `identity.domain` is changed on a preview deploy.

### WS7: Sister-site lists

**Problem.** Footer logos (`footer.js:75-166`), hamburger "Nation Sites" menu (`menus.js:1-43`), newsletter cross-promo registry (`newsletters.js:29-188`) and the nofollow exemptions each hold their own copy of the network's names and domains. Jets and Wings are missing from the footer and the menu.

**Change.** Create `packages/shared/src/config/network.js`:

```js
export const networkSites = [
  { key: 'oilersnation', name: 'Daily Faceoff Edmonton', formerName: 'OilersNation', url: 'https://dfoedmonton.com', legacyUrls: ['https://oilersnation.com'], logo: 'Nations - Edmonton 2026.png', inFooter: true, inMenu: true },
  // ... all 8 team sites, plus dailyfaceoff, hockeyfights, puckpedia, raptorsrepublic, lapochebleue, thenationnetwork
];
```

Footer, menu, newsletter cards and `nofollow_exemptions` all read from it. Footer logo `alt` becomes the site name. Menu section titles "Nation Sites" and "The Nation Network" stay (D4). Until a site's cutover its entry keeps the old name and URL; the cutover PR flips it.

**Acceptance.** Changing one entry in `network.js` updates footer, menu, newsletter page and nofollow list on all 8 sites. Every footer `<img>` has non-empty alt text that is not "logo".

### WS8: Images, icons, manifest

**Problem.** `public/logo.png` (default share image, schema logo, RSS image) carries the old wordmark and is 181 px wide while tags declare 800x800. Favicons and home-screen icons carry the old wordmark. `site.webmanifest` has empty `name` and `short_name` on all 8 sites. Bookmark instructions in the pop-up (WS11) are pointless until this ships.

**Changes (per site, artwork supplied by design).**
- `public/og-default.png` 1200x630 with the new brand; `seo.open_graph.images[0]` points at it with correct dimensions and alt.
- `public/logo.png` replaced by a square 512x512 mark for schema and RSS.
- Regenerate `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`, `apple-touch-icon.png`, `android-chrome-192x192.png`, `android-chrome-512x512.png`, `mstile-150x150.png`, `safari-pinned-tab.svg`. Make the file set identical across the 8 sites (today Flames has 15 Apple sizes, Oilers has 1).
- `public/site.webmanifest`: `name` = `identity.name`, `short_name` = short brand, `theme_color` / `background_color` = `identity.primary`. Generate at build time from config rather than hand-editing 8 files (small script in `packages/shared/scripts/`, run from each site's `build`).
- `public/browserconfig.xml` TileColor = `identity.primary`.
- Check each `public/500.mp4` for the old logo (not viewable in the audit).

**Acceptance.** Lighthouse PWA "installable" audit shows the brand name; share-card debuggers (Facebook, X, LinkedIn) show the new image at 1200x630 on the homepage and a section page.

### WS9: Pages and copy that only make sense with "Nation" names

- **About page (new).** `packages/<site>/src/pages/about.js` rendering a WordPress page `about` via `fetchPageBySlug` with `EvergreenPage`; `menus.js:47-49` "About Us" points to `/about` (today it links to `/`). Content written in WordPress; this is the permanent home for the rename story and the pop-up's secondary link.
- **404 page.** `packages/<site>/src/pages/404.js`: keep the GIF, add a heading ("Page not found"), one paragraph using `identity.transitionLine` when set ("Looking for `{formerName}`? You are in the right place."), links to `/` and `rename.popup.articleUrl`. Set its own `<title>`: "Page not found - `{name}`". Move to one shared `NotFound` component.
- **Roster placeholder.** Delete `packages/<site>/src/pages/roster.js` (7 hockey sites) and add a permanent redirect `/roster` to `/<slug>-line-combinations` in `next.config.js`.
- **Headings.** `footer.js:32` "Follow Us" and `:183` copyright are `<h1>`; make them `<p>`/`<h2>`. `wp_post.js` article title is a `<span>`; make it `<h1>`. Homepage: block components render article titles as `<h1>` (24 on the Oilers homepage); demote to `<h2>` and add one visually-hidden `<h1>` with `identity.name` in `block_index.js`.
- **Alt text.** `wp_post.js` featured image fallback `'alt'` and `EvergreenPage.jsx` same: fall back to the post title.
- **Archive titles.** `archive/[date]/index.js`: include the week in the title ("`{name}` Archive: Oct 5 to Oct 11, 2026") so weekly pages stop sharing one title.

### WS10: Redirects from the old domains

Old domains (`identity.legacyDomains`) and alias domains (`identity.aliasDomains`) all stay attached to the same Vercel project and 301 to the canonical host (`identity.domain`).

**Changes.**
- `packages/<site>/next.config.js` `redirects()`: generate rules from config.
  - Legacy hosts (old brand, e.g. `oilersnation.com`, `www.oilersnation.com`): HTML paths redirect to `${newOrigin}/:path*?from=${rename.popup.acceptedValues[0]}`; non-HTML paths (see below) redirect without the marker. `permanent: true`.
  - Alias hosts (`dailyfaceoffedmonton.com`, `dfoedmonton.ca`, `dailyfaceoffedmonton.ca`, their `www.` forms, and `www.dfoedmonton.com`): redirect to `${newOrigin}/:path*` with **no** marker. These visitors did not come from the old brand.
  - `has: [{ type: 'host', value: host }]` per rule; preserve existing query strings.
- Chain check: a legacy dated URL on the old host must reach its final new URL in **one** hop. Order the legacy-host rule after the dated-URL rewrite, or make the dated rule host-agnostic so Next resolves both in one response. Test both.
- Static files (`/ads.txt`, `/robots.txt`, sitemaps, `/feed`) on the old host: redirect to the new host like everything else. Note that `ads.txt` must be served (200) on the **new** host before cutover.
- Do not add the `?from` marker to redirects of `/api/*`, sitemaps or feeds (bots), only to HTML page paths. Implement as two rules.

**Acceptance.** `curl -I https://oilersnation.com/news/<slug>` returns one `301` whose `Location` is `https://dfoedmonton.com/news/<slug>?from=oilersnation` and no further hop. `curl -I https://oilersnation.com/sitemap.xml` returns `301` to `https://dfoedmonton.com/sitemap.xml` with no marker. `curl -I https://dailyfaceoffedmonton.com/news/<slug>` and `https://dfoedmonton.ca/...` return `301` to the canonical URL with no marker. Repeat for every host in the site table.

### WS11: "Why did you end up here" pop-up

Shown once to visitors who arrive via the old-domain redirect.

**Component.** `packages/shared/src/components/widgets/RenamePopup.jsx`, mounted in `layout.js` next to the CMP components, rendered only when `siteConfig.rename.popup.enabled`.

**Trigger** (redirected visitors only, D7).
1. On mount, read `window.location.search`. If `rename.popup.queryParam` is present with a value in `acceptedValues`, and `localStorage[storageKey]` is not set, open the dialog.
2. Immediately remove the param from the URL with `history.replaceState` (keep every other param) so the marker is never bookmarked, shared or indexed.
3. Never open for `navigator.userAgent` matching common crawlers, and never open while the Admiral/Didomi consent dialog is visible (poll the existing CMP state for up to 10 s, then show).
4. `localStorage` reads and writes wrapped in try/catch; if storage is unavailable, show once per page load only.

**Content** (all strings from config so copy can change without a deploy):
- Title: `rename.popup.title` ("Why did you end up here").
- New branding: new logo (`identity.logo`), `identity.name`, `identity.transitionLine`.
- One paragraph: "`{formerName}` is now `{name}`. Same writers, same `{shortName}` coverage, new name and new address: `{new host}`."
- "How to bookmark us": three short rows chosen by platform detection with a fallback that shows all three:
  - Desktop: press Ctrl+D (Windows) or Cmd+D (Mac).
  - iPhone/iPad: tap Share, then Add Bookmark or Add to Home Screen.
  - Android: tap the browser menu, then Add to Home screen.
- Link: "Read about the change" to `rename.popup.articleUrl` (the announcement article; opens in the same tab).
- Buttons: "Got it" (primary, sets the storage key and closes). Also closes on Esc and overlay click; both set the key.

**Behaviour and accessibility.**
- `role="dialog"`, `aria-modal="true"`, `aria-labelledby` the title; focus moves to the dialog on open and returns to the previous element on close; Tab is trapped inside.
- Desktop: centred modal, max 480 px wide. Mobile (< 768 px): bottom sheet taking no more than 50% of the viewport height, so it does not count as an intrusive interstitial for search visitors.
- Sits above the sticky nav and the sticky mobile ad (`z-index` higher than both; check `mobileStickyAdSlot`).
- Styled with Tailwind/DaisyUI like the rest of the site; brand colours from `identity.primary` / `accent`.

**Tracking.** Push GTM dataLayer events `rename_popup_view`, `rename_popup_dismiss`, `rename_popup_article_click`, `rename_popup_bookmark_help` with `{ site: siteConfig.key }`.

**Sunset.** When `identity.transitionUntil` (cutover + 1 month, D3) is past, the component renders nothing regardless of `enabled`. The transition line in the layout follows the same date.

**Acceptance.**
- Visiting `https://dfoedmonton.com/news/<slug>?from=oilersnation` in a fresh browser shows the dialog once; the URL in the address bar has no `from` param; reload does not show it again; a second site's marker value does not trigger it.
- Keyboard-only: Tab stays inside, Esc closes, focus returns.
- Lighthouse mobile on a page with the pop-up open shows no "intrusive interstitial" style layout shift; CLS unchanged.
- Googlebot UA does not receive the dialog markup.

### WS12: German edition language

- `identity.lang: 'de'` on `oilersnationde`; `'en'` elsewhere.
- `packages/<site>/src/pages/_document.js:11` `<Html lang={siteConfig.identity.lang}>`.
- `seo.open_graph.locale` derived (`de_DE` / `en_US`) rather than typed.
- `PostJsonLd.jsx:34` `inLanguage`, `feed.js:15` `language`, `google-news-sitemap.js:28` `publication_language` all from `identity.lang`.
- `PostByline.jsx:16-19` `getPreferredSourceLang` returns `identity.lang` instead of checking for the string `de.oilersnation` (RISK-05).
- `oilersnationde` category titles/descriptions in config are English copies of the Oilers ones; replace with German text (content task, but the keys live in this repo).

**Acceptance.** `de.oilersnation.com` (or its successor) serves `<html lang="de">`, `og:locale` `de_DE`, RSS `<language>de-DE</language>`, news sitemap `publication_language` `de`.

### WS13: Optional clean-up (no reader impact; do last or never)

- Rename site packages and the root `package.json` scripts (`on:dev` etc.). Touches Vercel project root directory settings; coordinate.
- `README.md`, `AGENTS.md`, `.cursor/rules/*` references.
- `packages/<site>/src/pages/api/submitContactForm.js:12`: change the fallback recipient from a personal inbox to a shared one and fail loudly if `CONTACT_FORM_RECIPIENTS` is unset in production (RISK-09).
- `takeover.*.href` and `sponsorBranding.href` in configs carry stale `utm_source=the-nation-network` campaign URLs; both features are disabled. Delete or update.
- `seo.youtube` and `seo.tiktok` config entries are never rendered; either render them in the footer or remove.

---

## 6. QA script and test plan

Add `packages/shared/scripts/seo-audit.mjs` (Node, no new deps beyond `node-html-parser` or a DOM parser already in the tree) that takes a base URL and crawls a fixed list of paths per site (the same ~38 used in the audit: home, news category, editorials, shows, schedule, line combinations, skaters, goalies, NHL EDGE, four standings views, signings, playbook, live odds, newsletter, authors, categories, contact, links, privacy, terms, responsible gambling, archive, a contest, the latest article, its author, a 404, `/feed`, `/robots.txt`, `/googlenewssitemap`, `/site.webmanifest`, `/api/newsletter/weekly`). For each HTML page it asserts:

1. Exactly one canonical; equals the request URL (minus query); `og:url` equals it.
2. No `https://https://`, no `undefined`, no `<` in any `<meta>` content or JSON-LD string.
3. JSON-LD parses; `publisher.logo` and `author.url` return 200.
4. `twitter:site` starts with `@`; `og:site_name` equals `identity.name`.
5. `<html lang>` equals `identity.lang`.
6. Exactly one `<h1>`.
7. No `<img>` with `alt="logo"` or `alt="alt"`.
8. Body text does not contain `identity.formerName` outside the disclaimer/transition line, the pop-up, and WordPress-authored content (report, do not fail).
9. `site.webmanifest` `name` and `short_name` non-empty.
10. Old-host checks (after WS10): each path on each legacy host returns one 301 to the expected new URL.

Run it against the `integration` deploy in CI (`.github/workflows`) and against production after each cutover. Keep the Oct 7 crawl output as the baseline so regressions are visible.

Manual checks per site before cutover: Rich Results test (5 page types), Facebook/X/LinkedIn share debuggers (home + article), pop-up on phone and desktop, Disqus thread on an old article shows its existing comments, newsletter signup end to end, one commercial post shows the right BAM property, ads render on every page type.

## 7. Suggested PR order

| PR | Workstreams | Needs decision? | Notes |
|---|---|---|---|
| 1 | 4.1, 4.2, 4.4 (schema + validation, no value changes) | No | Unblocks everything; `transitionLine` empty so nothing visible changes |
| 2 | WS5, WS3 | No | Pure bug fixes; ship now |
| 3 | WS2, WS4 | No | Canonicals + schema; verify with the QA script |
| 4 | WS12 | No | German edition |
| 5 | WS7 | No | `network.js` with the site table above; entries flip at each site's cutover |
| 6 | WS6 | No (activated by config at cutover) | Domain handling behind `legacyDomains` / `original_domains` |
| 7 | WS9 | No | Pages and copy |
| 8 | WS11 | No (behind `rename.popup.enabled`) | Pop-up |
| 9 | WS8 | Artwork from design | Images and manifest |
| 10 | WS1 values, WS10 | Domains attached in Vercel | The actual rename; one PR per site in the order Wings, Jets, Flames, Canucks, Leafs, Oilers |
| 11 | WS13 | No | Optional |

## 8. Cutover checklist (repo side only)

1. PRs 1 to 9 merged and verified on `integration` with the QA script.
2. For the site (WingsNation first): set `identity.domain`, `name`, `title`, `description`, `disclaimer`, `transitionLine`, `transitionUntil` (cutover + 1 month), `legacyDomains`, `aliasDomains`, `post_processor.original_domains`, `rename.popup.*` (`enabled: true`, `articleUrl`); confirm `disqus.identifierOrigin` is the old origin; flip the `network.js` entry; new artwork in `public/`.
3. `ads.txt` confirmed live on the new host; `remotePatterns` includes both hosts.
4. Deploy to production with the canonical host and all alias hosts attached in Vercel; old hosts still attached.
5. Run the QA script against the new host and the old host.
6. Submit sitemaps on the new host; verify `/googlenewssitemap` `publication_name` matches Publisher Center.
7. Watch for 48 hours: 404 log, Disqus counts, newsletter signups, ad fill, pop-up events.
8. Repeat per site.

## 9. Adding a new city site later

The domain portfolio covers 32 cities. The repo already supports a new site by copying `packages/wingsnation` (README, "Adding a new Nation Team site"). After this spec lands, a new city needs: the package copy, a `site.config.js` with `identity.key`, `formerName: ''`, `transitionLine: ''`, `legacyDomains: []`, `aliasDomains` for its alias hosts, an entry in `network.js`, a Vercel project with the canonical and alias hosts attached, and a WordPress source. Nothing in the shared code should need to change; if it does, that is a bug against WS6 or WS7.

## 10. Not in this spec (owned elsewhere)

WordPress: stub page copy and meta fields, show/category renames, author bios, links hub, newsletter subject, announcement article, About page content, betting page copy. Platforms: Vercel domains and env vars, Search Console and Bing change of address, Publisher Center, GTM/GA4, Mailchimp, Disqus URL mapping, Gravitec push re-subscribe, ad partner notifications, legal review of privacy policy entity wording. All listed with owners on the Action Items tab of `Team-Sites-Rename-Audit.xlsx`.
