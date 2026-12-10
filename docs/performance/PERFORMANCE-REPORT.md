# FineDots website performance optimization (December 2026)

Branch: `claude/project-thread-0ombjc` (based on `main` at `c6135fa`, after the CMS merge).

## 1. How this was measured (read first)

- The cloud environment used for this work **could not reach `www.finedots.in`** or any third-party
  host (Google Tag Manager, Meta, LinkedIn, Zoho SalesIQ, YouTube, FeedSnap, Zoho Sites). So:
  - All Lighthouse numbers below come from a **local copy of the site** (PHP 8.3 built-in server,
    gzip in front of it like Hostinger's compression), Lighthouse 13, default mobile
    (Moto G Power, slow 4G, 4x CPU) and desktop presets, **3 runs per page, median reported**.
  - **Third-party scripts failed to load in these tests**, and server time (TTFB) is a local
    machine's. Real PageSpeed scores will be lower than these by roughly the cost of GA4,
    Meta Pixel, LinkedIn, SalesIQ and Hostinger's response time.
  - Redirects and live response headers could not be checked. The `.htaccess` changes were
    reviewed, not tested on LiteSpeed.
- Before = `main` at `c6135fa`. After = this branch. Same machine, same conditions.
- **Please re-run PageSpeed Insights on `https://www.finedots.in/` after deploying** (always the
  exact canonical URL: testing `finedots.in` or `http://` adds a redirect of about 1 s by itself).

## 2. Confirmed bottlenecks (before)

| # | Problem | Evidence | Fixed? |
|---|---------|----------|--------|
| 1 | Images up to 4000 px wide shown at 121–412 px | 82 MB of images when scrolling the 30 public pages; `about/4.webp` 2.4 MB shown at 121 px; blog banner 1 MB; solutions LCP image 1 MB | Yes |
| 2 | Zoho Puvi heading fonts served as TTF | 254 KB + 291 KB on every page | Yes (34 KB + 39 KB WOFF2) |
| 3 | Full Phosphor icon fonts | 4 fonts, 580 KB, for ~120 icons | Yes (24 KB total) |
| 4 | Plus Jakarta Sans downloaded twice | preload URL ≠ CSS URL (`?v=`) | Yes |
| 5 | Render-blocking CSS 156 KB | included unused old `php/` copies and all icon classes | Reduced to 119 KB (18.5 KB gzip) |
| 6 | One ScrollTrigger per scroll-reveal element | ~300 ms of main thread on mobile (CPU profile), 37 triggers on the homepage | Yes |
| 7 | Homepage particle canvas never stopped | O(n²) line pass every frame for the whole visit, off-screen too | Yes |
| 8 | Full YouTube players loaded at page load on 6 solution pages | 1 MB+ each | Yes (native lazy loading, same player) |
| 9 | Meta Pixel, LinkedIn, SalesIQ loaded during page load | competed with page content | Yes (deferred, still tracked) |
| 10 | Internal links to `*.php` / `finedots.in` | every nav/footer click cost a 301 redirect | Yes |
| 11 | CSS/JS cached 1 month and not versioned | stale files after deploys, short cache flagged | Yes |
| 12 | Zoho blog feed fetched every 60 s, 8 s timeout, no lock | `blogs` TTFB ~290 ms locally, visitors wait on Zoho when it is slow; `?refresh=1` forced a fetch per request | Yes |
| 13 | Blog author lookups re-fetched every 5 min per post | extra Zoho page fetches | Yes |
| 14 | CMS public cache rebuilt every 5 min | DB queries + file writes even with no edits | Yes (1 h, publish still clears it) |
| 15 | No server page cache | PHP + DB run on every visit (IOPS) | Yes (LiteSpeed cache, needs hPanel check) |
| 16 | Instagram feed fetched from FeedSnap by every visitor | no server cache | Yes (30 min server cache) |
| 17 | Floating contact button re-measured layout on every DOM change | MutationObserver on the whole body | Yes |
| 18 | 2 icons never rendered (`ph-user-circle` on Blogs, `ph-tags` on Retail) | missing from the icon CSS / not a Phosphor icon | Yes |
| 19 | Hero heading fade-in on product/solution pages | LCP waits for the GSAP fade (0.8 s delay by design) | **No – design decision, see §7** |

## 3. Results (local, median of 3)

### Mobile

| Page | Score before → after | LCP | Speed Index | TBT | Transfer size |
|------|------|------|------|------|------|
| Home | 88 → **94** | 1.50 → 0.95 s | 2.01 → 1.48 s | 482 → 247 ms | 1,200 → 223 KiB |
| Products | 94 → **95** | 1.43 → 2.40 s* | 1.78 → 1.30 s | 275 → 188 ms | 1,191 → 213 KiB |
| Retail solutions | 98 → **100** | 1.59 → 0.91 s | 2.67 → 1.14 s | 100 → 62 ms | 2,948 → 692 KiB |
| Blogs | 71 → **91** | 11.29 → 3.46 s | 3.78 → 1.87 s | 195 → 77 ms | 1,766 → 366 KiB |
| Downloads | 73 → **96** | 9.46 → 2.70 s | 1.62 → 1.31 s | 179 → 65 ms | 1,455 → 248 KiB |
| Indoor video walls | 97 → **88** | 0.96 → 3.72 s* | 3.01 → 1.61 s | 186 → 145 ms | 2,283 → 752 KiB |

### Desktop

| Page | Score before → after | LCP | Speed Index | TBT | Transfer size |
|------|------|------|------|------|------|
| Home | 100 → **100** | 0.29 → 0.27 s | 0.62 → 0.48 s | 22 → 8 ms | 1,056 → 221 KiB |
| Products | 96 → **100** | 1.30 → 0.56 s | 0.66 → 0.69 s | 65 → 34 ms | 1,047 → 211 KiB |
| Retail solutions | 100 → **100** | 0.46 → 0.25 s | 0.71 → 0.42 s | 13 → 0 ms | 3,140 → 1,071 KiB |
| Blogs | 91 → **100** | 1.89 → 0.69 s | 1.21 → 0.83 s | 0 → 0 ms | 1,622 → 291 KiB |
| Downloads | 95 → **100** | 1.53 → 0.59 s | 0.60 → 0.59 s | 2 → 0 ms | 1,311 → 246 KiB |
| Indoor video walls | 100 → **99** | 0.27 → 0.96 s | 0.85 → 0.50 s | 5 → 10 ms | 2,139 → 876 KiB |

CLS stayed at 0.000–0.001 everywhere. Network requests went down by 1 on every page (17 → 16 on
the homepage; 39 → 22 on Retail solutions because the YouTube players no longer load up front).

\* **Why some LCP values went up.** On product pages the largest element is the hero heading,
which the page's own script fades in (opacity 0 → 1, 0.8 s delay). Before, the pages were so heavy
that the browser painted the heading *before* the script hid it, so Lighthouse recorded that first
flash as LCP (visitors actually saw the text appear, vanish, then fade in). Now the script runs
before the first paint, there is no flash, and LCP honestly reports the end of the fade. In a real
throttled browser the indoor page's LCP is earlier than before (1.16 s vs 1.65 s) and its hero
image arrives at 2.2 s instead of 6.2 s. See §7 for the option to fix this.

## 4. Implemented fixes

### Images
- `scripts/build-responsive-images.mjs` (`npm run build:images`) makes WebP copies at 480/800/1200/
  1600/2000 px of the 293 large images used by public pages, into `assets/r/` (46 MB, 792 files).
  **Originals are untouched**; existing URLs, galleries, lightboxes and CMS media keep working.
- `includes/perf.php` adds `srcset`, `sizes` and `width`/`height` to `<img>` tags when the page is
  sent, using the generated manifest `includes/responsive-images.php` (plain PHP array, cached by
  OPcache, no file reads per request). `sizes` comes from the real rendered width of every image
  on a 412 px phone, an 820 px tablet and a 1350 px desktop (`scripts/image-sizes.json`), plus 15 %
  headroom. Tags that already have `srcset` are left alone. Turn it off with env
  `FD_RESPONSIVE_IMAGES=0` or by deleting `includes/responsive-images.php`.
- 20 below-the-fold images that were not lazy now have `loading="lazy" decoding="async"`.
  Above-the-fold/hero images were not touched (no lazy loading on LCP images).
- YouTube iframes that loaded on page load (6 solution pages) got `loading="lazy"`; the homepage
  Live Showcase already used a thumbnail + click-to-play and is unchanged.

### Fonts and icons
- Zoho Puvi Semibold/Extrablack → subset WOFF2 (Latin, punctuation, ₹) in `assets/fonts/`.
  TTF originals kept. Same family names and weights, so typography is unchanged.
- Phosphor icon fonts subset to the glyphs actually used, per weight; the build now also scans
  `.js`/`.html` and icon classes set by scripts, so icons swapped by JS (menu ☰/✕, Instagram
  hover) are kept. Every icon on 30 pages × 2 viewports was checked: none missing.
- Fixed: `ph-user-circle` (Blogs author avatars) now renders; `ph-tags` (not a Phosphor icon,
  rendered blank) → `ph-tag` on Retail solutions.

### CSS
- Tailwind no longer scans the old `php/` copies (blocked from the public anyway): 156 → 119 KB.
- One stylesheet, versioned `?v=20261210` on every page.

### JavaScript and animations
- `fdReveal()` (in `scripts/fd-runtime.js`, appended to `vendor.min.js`): same start points,
  tweens and play-once behaviour as the old per-element ScrollTriggers, but one
  IntersectionObserver per page. Replaced in 53 places across 25 pages. Pinned sections, the
  stack cards, carousels and counters still use ScrollTrigger as before.
- Homepage particles: pause when the hero is off screen or the tab is hidden; resize debounced.
- **Phones: the red particles and lines now run on real mobile devices** (see §8).
- Navbar scroll handler only changes classes when crossing 50 px; passive listeners.
- Product Systems 3D carousel: unchanged behaviour (manual arrows, swipe, keyboard, no autoplay);
  resize handling batched to one frame. It has no images to lazy-load (icons only).
- LED hero grid, scroll zoom and logo reveal: unchanged.
- Floating contact/SalesIQ alignment observer only reacts when SalesIQ elements appear or change.

### Third parties
- **GA4: unchanged** (still loads immediately with `async`, so page views, UTM/campaign attribution
  and conversions are untouched).
- Meta Pixel, LinkedIn Insight and Zoho SalesIQ: their stubs/queues still run immediately (so
  `fbq('track','PageView')` and `lintrk` calls are queued and sent), but their libraries load after
  the page's `load` event when the browser is idle (≤ 3 s later), or at the visitor's first tap,
  scroll or key press, whichever comes first. Chat works the same once loaded. No duplicate
  initialisation was found on any page.
- Not changed, but found: Meta Pixel is missing on the 9 solution detail pages, and LinkedIn is
  missing on 2 blog pages. No Google Ads or GTM tags exist on the site.

### Redirects and links
- `.htaccess` already sends every non-canonical host/scheme to `https://www.finedots.in` in a
  single 301 (verified by reading the rules). No change needed.
- All internal links now point at the final URL (`/about`, `/products/indoor-video-walls`…)
  instead of `about.php` / `../products/x.php` / `https://finedots.in/...`, which each cost a 301.
- Canonical/SEO tags were **not** changed. Note: the Privacy Policy canonical points to
  `https://finedots.in/privacy-policy` (non-www, redirects). Consider changing it to the www URL.

### Caching (`.htaccess`)
- CSS/JS/fonts: 1 year, `immutable` (all references are now versioned).
- Images: 1 year (as before), plus gif/ico/mp4/webm; PDFs 1 month.
- Compression list extended (JSON-LD, XML/RSS, ico, ttf).
- **LiteSpeed page cache** for public pages: plain GET, no query string, no CMS/portal session
  cookie, 10 minutes. Never for `/website-manager`, `/portal`, `/quote`, `/kpi`, `/my-project`,
  `/signin`, newsletter admin/unsubscribe. CMS publishing sends `X-LiteSpeed-Purge: *`, and CMS
  previews already send `Cache-Control: no-store`.

### Server work / IOPS
- Zoho blog feed: cache 60 s → 15 min, only one request refreshes (others serve the last copy),
  unchanged feed only touches the file, Zoho down → last good copy + retry in 5 min, timeouts
  8/5 s → 5/3 s, `?refresh=1` limited to once a minute.
- Blog author details: cache 5 min → 24 h, failures remembered for 5 min.
- CMS public cache: 5 min → 1 h (publish/edit/delete/hide/restore still clear it at once),
  unchanged rebuilds only touch the file, cache folder resolved once per request.
- Instagram: new `/instagram-feed` endpoint (`instagram-feed.php`) caches the public FeedSnap feed
  on the server for 30 min, one refresher at a time, 5 s timeout, last good copy kept up to 7
  days, file only rewritten when the feed changes. The footer uses it and falls back to FeedSnap
  directly if it is empty. No credentials involved.
- CMS queries: one query per content type plus one revisions query, cached; no N+1. Existing
  indexes cover them. No schema change.

## 5. Regression testing (local)

Run on the original and optimised copies, 30 public pages, phone (412 px, touch) and desktop:

- Icons: same count on every page, **0 missing** (2 previously blank icons now show).
- Images: no new broken images (only external placeholder images that this environment blocks).
- Console: no new JavaScript errors. No new 404/500s.
- Page heights identical on every page; no horizontal overflow.
- Screen-by-screen comparison: differences only from auto-advancing sliders and timing. One real
  bug found during this check (logo `.png` and `.jpg` copies sharing a file name) was fixed.
- Homepage particles verified animating on emulated Pixel 7 (Android Chrome) and iPhone 14
  (Safari UA, touch), 30 fps, stopping when scrolled away.
- **Not testable here** (needs the live site): SalesIQ chat, GA4/Meta/LinkedIn hits, newsletter
  submit, blog comments, CMS login/publish against the real database, LiteSpeed headers.
  Checklist for after deploy in §9.

## 6. Hostinger: deploy

Upload the changed files to the same paths under `public_html/` (the repository's `public_html/`
folder **is** the Hostinger `public_html/`). Full list with reasons: §10.

Upload whole folders/new files:
- `public_html/assets/r/` (new, 46 MB – upload as a zip and extract in hPanel File Manager)
- `public_html/assets/fonts/ZohoPuvi-Semibold.woff2`, `ZohoPuvi-Extrablack.woff2` (new)
- `public_html/assets/vendor/phosphor/` (all 8 files replaced)
- `public_html/includes/perf.php`, `includes/responsive-images.php` (new)
- `public_html/instagram-feed.php` (new)

**Do not upload** `node_modules/`, `scripts/`, `package.json`, `package-lock.json`,
`tailwind.config.js` – build tools only.

## 7. Remaining limitations and decisions for you

1. **Hero fade-in on product/solution pages** (LCP 2.4–3.7 s on mobile). The hero heading fades in
   0.8 s after the script starts. To reach ≥ 95 there, the heading would need to be visible
   immediately (no fade, or fade only the subtitle). That changes an animation, so it was left as is.
2. **Third-party scripts** (GA4 ~150 KB, Meta, LinkedIn, SalesIQ) are outside our control. They are
   now loaded after the page, but they still use the main thread and will lower the real mobile
   score compared to the local numbers. Delaying GA4 too would gain more but risks losing page views
   from very short visits, so it was not done.
3. **Hostinger response time** and the IOPS limit can only be confirmed on the server (§9).
4. Homepage mobile TBT is 247 ms locally: GSAP + the LED grid (1,250 SVG elements, required for the
   zoom effect) + the particles that now run on phones.

## 8. Phone particles: root cause and fix

**Root cause:** `index.php` only started the particle animation when
`window.matchMedia('(min-width: 768px)').matches` at page load. A desktop window narrowed later
had already started it, which is why it showed when resizing but never on a real phone. The
condition was already in the initial repository commit (an earlier optimization); no CSS,
user-agent, touch or `pointer`/`hover` check was involved, and the canvas itself was visible.

**Fix (homepage only):** the animation now starts on every screen size after the page has loaded
(idle), with the same particles, colours, density (1 per 9,000 px²) and lines. Phones/touch devices
draw at ~30 fps (moving two steps per frame, so the speed matches desktop). It pauses when the hero
is off screen or the tab is hidden, ignores address-bar resize events while scrolling, is drawn at
the screen's pixel density (max 2×) so it is sharp, and is skipped for visitors whose phone is set
to reduce motion. `pointer-events: none` is unchanged, so it never blocks taps or scrolling.
Cached old files: the page is PHP (not cached by browsers), and all CSS/JS now carry `?v=20261210`.

## 9. Hostinger dashboard steps (cannot be done from code)

1. **hPanel → Advanced → PHP Configuration**: PHP 8.2+; enable **OPcache** (and `opcache.validate_timestamps=1`, `revalidate_freq=60`).
2. **hPanel → Website → Cache Manager (LiteSpeed)**: make sure LiteSpeed cache is enabled. After
   deploying, use **Purge All** once.
3. Check headers in a terminal or the browser's Network tab:
   `curl -sI https://www.finedots.in/ | grep -i -E "x-litespeed-cache|cache-control|content-encoding"`
   – second request should show `x-litespeed-cache: hit`;
   `curl -sI "https://www.finedots.in/assets/css/site.min.css?v=20261210"` → `max-age=31536000, immutable`, `content-encoding: br` or `gzip`.
   `curl -sI http://finedots.in/` → one `301` straight to `https://www.finedots.in/`.
   `curl -sI https://www.finedots.in/website-manager/login` → **no** `x-litespeed-cache: hit`.
4. **hPanel → Domains**: if a Hostinger-level redirect or "Force HTTPS" is also on, keep only one
   (the `.htaccess` already handles it) to avoid a double redirect.
5. **hPanel → Advanced → Cron Jobs**: remove any job that is no longer needed (none is required by this change).
6. **IOPS – files to review (not deleted, decide case by case)**:
   - `public_html/node_modules/` if it was ever uploaded (build tool, thousands of files) – delete.
   - `public_html/winstall-PHP_PHP_8_2.exe` (592 KB Windows installer, publicly downloadable) – delete.
   - `public_html/public_html/` (nested folder with an empty `index.php`) – delete.
   - `public_html/oldcode/` and `public_html/php/` (old copies, blocked by `.htaccess`, unused by live pages) – archive offline.
   - `public_html/kpi/` and `public_html/my-project/` contain project **source code** (Vite/React, a Supabase migration) served publicly – move out of `public_html` unless a built app is meant to be live there.
   - `public_html/quote/cpq/grandled/fix-final-secure.sql` is publicly downloadable – move it out of `public_html`.
   - Old backups/zips and `error_log` files in hPanel File Manager – remove large ones.
7. Re-run PageSpeed Insights on `https://www.finedots.in/` (mobile and desktop, 3 times, take the median).

After-deploy functional checklist: SalesIQ opens and chats; Contact button sits above the SalesIQ
bubble; GA4 Realtime shows your visit; Meta Pixel Helper shows PageView; newsletter subscribe;
blog comments; Instagram footer shows 6 posts; CMS login, edit + publish a product, check the live
page updates at once; hidden/deleted CMS items stay hidden.

## 10. Modified files (Hostinger path = same path under `public_html/`)

| File | Why |
|------|-----|
| `.htaccess` | Cache lifetimes, compression, LiteSpeed page cache |
| `includes/perf.php` (new) | srcset/sizes/width/height for images |
| `includes/responsive-images.php` (new, generated) | image manifest |
| `assets/r/**` (new, generated) | responsive WebP copies |
| `assets/fonts/ZohoPuvi-*.woff2` (new) | WOFF2 heading fonts |
| `assets/vendor/phosphor/*` | subset icon fonts + CSS |
| `assets/css/site.css`, `assets/css/site.min.css` | font URLs, rebuilt CSS |
| `assets/js/vendor.min.js` | rebuilt (GSAP 3.12.2 unchanged + `fdReveal`) |
| `includes/cms.php` | load perf.php, clean nav URLs, 1 h cache, LiteSpeed purge on publish |
| `includes/footer.php` | clean links, SalesIQ deferred, Instagram via server cache |
| `includes/navbar.php` | clean links |
| `includes/floating-contact.php` | cheaper SalesIQ alignment observer |
| `includes/zoho-blogs.php` | blog feed/author caching |
| `includes/cms-templates/_top.php`, `_bottom.php`, `blog.php` | fonts, versioning, deferred pixels, reveals |
| `includes/solutions.php` | same changes as the pages (unused copy kept in sync) |
| `instagram-feed.php` (new) | server-cached Instagram feed |
| `index.php` | fonts, versioning, links, deferred pixels, reveals, particles (incl. phone fix), navbar/carousel listeners |
| `about.php`, `contact.php`, `join.php`, `signin.php`, `privacy-policy.php`, `newsletter-unsubscribe.php` | perf.php include, fonts, versioning, links, deferred pixels, reveals |
| `products.php`, `solutions.php`, `blogs.php`, `downloads.php`, `case-studies.php`, `newsletter-admin.php` | fonts, versioning, links, deferred pixels, reveals, lazy images |
| `products/*.php` (6) | fonts, versioning, links, deferred pixels, reveals, lazy images |
| `solutions/*.php` (9) | fonts, versioning, links, deferred LinkedIn, reveals, lazy images/YouTube, `ph-tag` fix |
| `blogs/*.php` (3) | fonts, versioning, links, deferred pixels, reveals |
| `scripts/*`, `package.json`, `package-lock.json` | build tools (do not upload) |
| `docs/performance/PERFORMANCE-REPORT.md` | this report |

## 11. Rollback

- Everything: redeploy the previous files from `main` (commit `c6135fa`), or revert the merge
  commit on GitHub and redeploy. Leftover new files (`assets/r/`, `includes/perf.php`, …) are
  harmless and can be deleted.
- Responsive images only: delete `includes/responsive-images.php` (pages go back to original `src` only).
- LiteSpeed page cache only: remove section 8 from `.htaccess`, then Purge All in hPanel.
- Deferred third parties: revert the Meta/LinkedIn snippet and `includes/footer.php`.
