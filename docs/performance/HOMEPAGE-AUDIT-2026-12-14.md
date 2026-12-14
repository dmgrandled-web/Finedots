# Homepage performance audit (14 Dec 2026)

Branch `claude/project-thread-buygm1`, based on `main` at `077d6ad` (after PR 16, Product Systems backgrounds).
Builds on the December performance pass (`docs/performance/PERFORMANCE-REPORT.md`), which this work assumes is
already live (responsive images, `fdReveal`, WOFF2 fonts, deferred pixels, cache headers).

## 1. How this was measured (read first)

- This environment **cannot reach www.finedots.in, PageSpeed Insights (no API key), Google Tag Manager, Zoho
  SalesIQ, Meta, LinkedIn, YouTube or FeedSnap**. Every number below is from a local copy of the site:
  PHP 8.3, brotli in front, Lighthouse 13.8, default mobile (Moto G Power, slow 4G, 4x CPU) and desktop
  presets, **3 runs each, median**. Third-party requests fail instantly in these runs, so their cost is
  *not* in these numbers.
- Two setups:
  - **A**: plain HTTP on localhost (same method as the earlier report).
  - **B**: HTTPS + HTTP/2 with an extra **600 ms server delay on the HTML**, closer to a real visit
    (TLS handshake and server time are part of the simulated load).
- Before = `main` at `077d6ad`. After = this branch. Same machine, same conditions, alternating runs.
- The 6.8 s live Speed Index **could not be reproduced locally** (local before: 1.4–2.3 s). The gap is the part
  of a real PageSpeed run this lab cannot see: server response time, and above all third-party scripts
  (section 2). Please re-run PageSpeed on `https://www.finedots.in/` after deploying.

## 2. Root causes of the slow Speed Index and FCP/LCP

How PageSpeed computes Speed Index on mobile (Lighthouse "Lantern" simulation, 150 ms RTT):
`SI = 1.4 × observed SI + 0.4 × layout-based SI`. The layout-based part is the weighted average *simulated*
end time of every main-thread task that does layout during the load, weighted by log2(task duration). So a
long task that changes layout late in a slow-4G load pushes Speed Index up even if the screen barely changes.
Measured on the local copy (diagnostic script hooking Lighthouse's own calculation):

| # | Cause | Evidence | Fix |
|---|-------|----------|-----|
| 1 | **LED pixel grid built by JavaScript** after `vendor.min.js` (GSAP) and DOMContentLoaded: 1,250 SVG `<rect>` elements created in one task | Filmstrip: the grid is missing in the first frame and appears later; that task (258 ms simulated, with layout) was the heaviest weight in the layout-based Speed Index; DOM 2,000 elements | Grid drawn before the first paint by a tiny inline script as **2 SVG paths** (all housings, all emitters). Same geometry. DOM 2,000 → 755 |
| 2 | **Hero text hidden and faded in again by GSAP** (`reveal-up` on the title, paragraph and buttons) | Text painted, then set to opacity 0 when GSAP loaded, then faded in over 0.8 s; on HTTPS run the LCP (hero paragraph) moved to 2.85 s (render delay waiting for GSAP) | Hero title, paragraph and links shown immediately (as you asked in Phase 2). All other scroll reveals unchanged |
| 3 | **Render-blocking stylesheet** (`site.min.css`, 119 KB / 16.5 KB compressed, whole site + all icons) | Only render-blocking request before first paint; costs a request round trip on every first visit | Homepage CSS **inlined** (57.8 KB raw / ~10 KB compressed, same Tailwind build limited to the homepage's files and 35 icons). Computed styles compared element by element at 360/390/412/820/1350 px: identical |
| 4 | **Zoho SalesIQ loaded during the measured load** (idle after `load`, ≤ 3 s), then draws its launcher and our greeting bubble | Requested at ~0.4 s after load in every run; on a live run its several hundred KB of scripts, styles and iframe arrive late on slow 4G and do layout (launcher, greeting placement) — exactly the late layout tasks that the layout-based Speed Index weighs | Loads at the visitor's **first interaction** (tap, scroll, mouse move, key) or **5 s after load** for a visitor who does nothing |
| 5 | **gtag.js requested at the very top of `<head>`** (~150 KB) | Shares the slow-4G connection with the HTML, CSS and GSAP from the first byte | Page view and config still queued at the top; the script itself is requested at DOMContentLoaded, right after the page's own scripts |
| 6 | **CTA glow animated with `box-shadow`** | Repainted the button area every frame, forever (Lighthouse "non-composited animation") | Same two shadows on two layers behind the button, crossfading with `opacity` (compositor only). Screenshots at 0/25/50/75 % of the pulse: identical to the eye (mean pixel difference < 1/255) |
| 7 | Decorative CSS animations ran off screen | Marquees, `animate-pulse` glows, gradient title, CTA shine kept running when scrolled away | Paused while their section is > 200 px off screen; resume from the same point |
| 8 | Heading fonts carried unused OpenType features (fractions, superscripts, alternates…) | 340 glyphs, 73 KB for 2 files | Re-subset with default features only, hinting kept: 34.1 → 27.9 KB and 38.8 → 31.0 KB. Rendered every character at 11/16/48 px: pixel-identical |
| 9 | Hidden logo image (shown only after the reveal) loaded at normal priority | competes with visible content | `fetchpriority="low"` |

Checked and **already fine** (no change): redirects (one 301 to `https://www.`), cache headers (CSS/JS/fonts
1 year immutable, images 1 year, LiteSpeed page cache), brotli/gzip, Instagram thumbnails (loaded only when the
footer approaches, `loading="lazy"`), YouTube cover (lazy), below-the-fold images (lazy), Meta/LinkedIn (deferred,
unchanged so conversion tracking keeps its timing), particles (start after load, pause off screen).

**Product Systems (PR 16): verified, not changed.** Backgrounds load only when the section is within 600 px of
the viewport (no request at page load), phones get `*-720.webp`, desktop `*-1440.webp`, each image is decoded
before it is shown, only the two neighbours are preloaded, 700 ms crossfade and opacity 0.20 desktop / 0.18
mobile unchanged. Checked with arrows (desktop) and swipe (Pixel 7).

## 3. Results (median of 3)

### Setup B: HTTPS/HTTP2 + 600 ms server delay

| Metric | Mobile before | Mobile after | Desktop before | Desktop after |
|---|---|---|---|---|
| Performance score | 99 | 99 | 100 | 100 |
| First Contentful Paint | 1.08 s | **0.99 s** | 0.32 s | 0.30 s |
| Largest Contentful Paint | 1.08 s | **0.99 s** | 0.32 s | 0.30 s |
| Speed Index | 2.26 s | **1.98 s** | 0.82 s | 0.77 s |
| Total Blocking Time | 136 ms | **102 ms** | 0 ms | 0 ms |
| Cumulative Layout Shift | 0.000 | 0.000 | 0.000 | 0.000 |

Individual mobile scores: before 93 / 99 / 99, after 99 / 98 / 99. A single earlier before-run in this setup had
LCP 2.85 s (hero paragraph waiting for the GSAP fade); the after-runs never did.

### Setup A: local HTTP (comparable with the earlier report)

| Metric | Mobile before | Mobile after | Desktop before | Desktop after |
|---|---|---|---|---|
| Performance score | 97 | 98 | 100 | 100 |
| First Contentful Paint | 0.91 s | **0.81 s** | 0.39 s | **0.31 s** |
| Largest Contentful Paint | 2.39 s | **0.81 s** | 0.58 s | **0.31 s** |
| Speed Index | 1.42 s | **1.29 s** | 0.52 s | **0.44 s** |
| Total Blocking Time | 153 ms | 163 ms | 16 ms | **0 ms** |
| Cumulative Layout Shift | 0.000 | 0.000 | 0.000 | 0.000 |

DOM elements 2,000 → 755. Requests 16 → 15. TBT varies ±80 ms between runs on this machine; the two setups
disagree on its direction, so treat TBT as unchanged-to-slightly-better.

What these numbers do **not** contain: SalesIQ, GA4, Meta and LinkedIn (blocked here), and Hostinger's real
response time. Causes 4 and 5 target exactly that part, so their effect can only be measured on the live site.

## 4. Modified files

| File (under `public_html/`) | Change | Upload? |
|---|---|---|
| `index.php` | hero shown immediately; LED grid as 2 paths drawn before first paint; inline homepage CSS + prefetch of `site.min.css`; gtag.js after page scripts; CTA glow layers; off-screen animation pause; hidden logo low priority | yes |
| `includes/footer.php` | SalesIQ loads at first interaction or 5 s after load (all pages) | yes |
| `assets/css/home.min.css` (new, generated) | inlined homepage CSS | yes |
| `assets/fonts/ZohoPuvi-Semibold.woff2`, `ZohoPuvi-Extrablack.woff2` | smaller, identical rendering | yes |
| `scripts/build-page-css.mjs` (new), `package.json` | `npm run build:page-css`; also runs with `npm run build:css` | no (build tools) |

**Whenever `index.php`, `includes/navbar.php`, `includes/footer.php` or `includes/floating-contact.php` gain new
Tailwind classes or icons, run `npm run build:css` and upload `assets/css/home.min.css` too**, otherwise the
new class has no style on the homepage. (Other pages still use `site.min.css` and are unaffected.)

## 5. Regression checks (local, before vs after, desktop 1350 px and Pixel 7)

- Hero: LED grid → logo reveal on mouse wheel (desktop) and swipe (phone), ends at the same state (logo
  opacity 1, grid hidden), resets when scrolling back to the top. Grid geometry compared at 5 zoom levels.
- Product Systems: arrows (desktop) and swipe (phone) rotate the carousel; background follows with the right
  variant; only shown + neighbours requested.
- Mobile menu opens/closes, ☰/✕ icon swaps. Floating Contact button same position (right 388, bottom 815 on Pixel 7).
- SalesIQ: not requested before interaction, requested at the first touch. GA4 requested on every load.
- No JavaScript errors on either version. CLS 0.
- **Not testable here**: real SalesIQ chat and greeting, GA4 real-time hits, Meta/LinkedIn, forms against the
  live server, blogs and WMS publishing (not touched by this change: no WMS, CMS, database or blog file
  was modified).

## 6. Remaining limitations

1. **Not verified on the live site.** The live 6.8 s Speed Index depends on things this lab cannot load. If the
   live mobile score is still below 95 after deploying, send the PageSpeed JSON and the next step can be
   chosen from the real waterfall.
2. SalesIQ appears up to ~5 s after load for a visitor who neither scrolls, taps nor moves the mouse (before:
   ~1–3 s). It appears immediately at the first interaction. Chat itself is unchanged.
3. GA4: page views of visitors who leave before the page's own scripts have run (well under a second on
   most connections) may not be recorded. Meta and LinkedIn timing is unchanged.
4. The hero title/paragraph/links no longer fade in on load (requested). Everything else animates as before.
5. Server response time (Hostinger, LiteSpeed cache, OPcache) is outside the code: see §9 of the earlier report.

## 7. Deploy

Upload the five files from `homepage-perf-<commit>.zip` to the same paths under `public_html/` (hPanel File
Manager → upload, overwrite), then hPanel → LiteSpeed Cache → **Purge All**. Do not redeploy the whole site.

Rollback: re-upload the same five paths from the previous version (`main` at `077d6ad`) and purge the cache;
`home.min.css` can then be deleted.
