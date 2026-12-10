# 04 — LINKS, IMAGES, DOCUMENTS & EMBEDS

Crawl all 28 pages (start at `index.html`, plus the page list in the runbook). Build a table of **every** `<a href>`, `<img src>`, `<iframe src>`, `<link>`, `<script src>`, `url()` in CSS. Test each unique URL.

---
## L-INT — Internal links
- [ ] L-INT-01 Every internal `href` returns 200 and lands on an existing page (header, sidebar, footer, in-content, cards, hero CTAs, showcase links, search results, breadcrumbs).
- [ ] L-INT-02 No links to `.php` URLs that don't exist yet, `#` or `javascript:void(0)` placeholders, empty `href=""`, or `href="page"` missing the extension.
- [ ] L-INT-03 Case sensitivity: URLs match actual filenames exactly (works on Linux hosting, not only Windows). Flag any `About.html` vs `about.html` mismatch.
- [ ] L-INT-04 In-page anchors (`#section`) have matching IDs; clicking scrolls to the correct place and isn't hidden under the sticky nav.
- [ ] L-INT-05 Relative paths work when served from a subfolder (e.g. `/site/`): assets and links shouldn't start with `/` unless intended.
- [ ] L-INT-06 Orphan pages: any HTML file not linked from nav/sidebar/search? Any nav link not matching a file?
- [ ] L-INT-07 Link labels are consistent: the same destination uses the same label across header/sidebar/footer/search.
- [ ] L-INT-08 Current-page links in nav don't reload weirdly or are visually distinct.

## L-EXT — External links
- [ ] L-EXT-01 Every external URL returns 2xx/3xx → 2xx (record redirects; flag 4xx/5xx/timeouts). Examples to specifically verify: pccoepune.com (admissions, nirf, international-admissions), aicte-india.org feedback, pcet.org.in, Zoho form, Facebook page, LinkedIn school, Twitter `pccoe_pune`, Instagram `pccoepune`, YouTube channel.
- [ ] L-EXT-02 All have `target="_blank"` **and** `rel="noopener noreferrer"`.
- [ ] L-EXT-03 `http://` links (e.g. `http://www.pccoepune.com/...`, `http://pcet.org.in/`) → flag mixed-content/insecure; check whether they redirect to https.
- [ ] L-EXT-04 External link opens the right content for its label.
- [ ] L-EXT-05 Social URLs still valid (Twitter/X domain changes).

## L-IMG — Images
- [ ] L-IMG-01 Every `<img>` loads (HTTP 200, `naturalWidth > 0`). Script:
  ```js
  [...document.images].filter(i=>!i.complete||i.naturalWidth===0).map(i=>i.src)
  ```
- [ ] L-IMG-02 Hot-linked images from `entc.pccoepune.com`: note total count and **dependency risk** (if that host is down/blocks hotlinking/changes paths, the site breaks). Recommend local copies (WARN).
- [ ] L-IMG-03 Every image has meaningful `alt` (decorative: `alt=""`). List images with missing/placeholder/filename alt.
- [ ] L-IMG-04 `width`/`height` attributes or CSS aspect-ratio set (prevents layout shift).
- [ ] L-IMG-05 Image file size: flag any > 300 KB displayed small, or > 1 MB in any case. Natural size vs displayed size ratio > 2× → oversize (WARN).
- [ ] L-IMG-06 Modern formats (WebP/AVIF) used where possible; JPEG/PNG large files flagged.
- [ ] L-IMG-07 `loading="lazy"` on below-the-fold images (and **not** on the LCP/hero image); `decoding="async"` where suitable.
- [ ] L-IMG-08 Images content matches its caption/context (photo of event A under title of event B; wrong person photo).
- [ ] L-IMG-09 Retina: logos/icons crisp at 2× (no blur).
- [ ] L-IMG-10 Duplicate image used repeatedly in different contexts where it shouldn't be (e.g. same placeholder for all).
- [ ] L-IMG-11 Mixed-case / space-containing filenames resolve properly.

## L-DOC — PDFs & documents (≈ 63 links)
- [ ] L-DOC-01 Each PDF/DOC returns 200 with the correct `Content-Type`; size > 0; opens in browser PDF viewer / downloads.
- [ ] L-DOC-02 PDF content matches link label (title, year, semester, programme). Open each — at least check first page.
- [ ] L-DOC-03 Files > 5 MB: flag; show file size hint next to link (WARN if missing).
- [ ] L-DOC-04 Behavior consistent (new tab vs download).
- [ ] L-DOC-05 Mobile: PDF opens or downloads on iOS Safari & Android Chrome.
- [ ] L-DOC-06 No duplicate/dead entries; outdated-year entries flagged (WARN).

## L-EMB — Embeds
- [ ] L-EMB-01 YouTube iframe (`MI1fzta6abA`): video available (not private/deleted), loads, correct title, `allowfullscreen`, `loading="lazy"`; privacy-enhanced domain suggestion (`youtube-nocookie.com`) as INFO.
- [ ] L-EMB-02 Google Maps embeds: pins at PCCOE Akurdi/Nigdi (18.6517, 73.7594), zoom reasonable, not blocked by CSP/ad-blockers; `title` present.
- [ ] L-EMB-03 Iframes responsive (wrapper with aspect-ratio / 100% width), no fixed pixel width > viewport.
- [ ] L-EMB-04 Iframes don't hijack scroll on touch devices (page can be scrolled past a map).

## L-ASSET — CSS/JS/Fonts
- [ ] L-ASSET-01 Bootstrap 5.3.3 CSS/JS, Font Awesome 6.5.1, Google Fonts load; check **SRI** (`integrity`) presence (INFO) and graceful fallback if CDN fails (simulate by blocking `cdn.jsdelivr.net`: does the site become unusable? record).
- [ ] L-ASSET-02 `assets/css/style.css` (≈ 65 KB) and `assets/js/main.js` (≈ 23 KB) load on every page with same path; cache headers (INFO).
- [ ] L-ASSET-03 Unused CSS ratio (Coverage tab) – INFO; any CSS rule referencing missing assets (`url(...)` 404s).
- [ ] L-ASSET-04 No duplicate library loads (two Bootstrap versions, jQuery leftovers, duplicate Font Awesome).
- [ ] L-ASSET-05 `font-display: swap` for Google Fonts (URL has `display=swap` ✔ verify applied).
- [ ] L-ASSET-06 Console shows no CSP/CORS/mixed-content warnings.

## L-OFFLINE — Failure-mode simulations
- [ ] L-OFFLINE-01 Block `entc.pccoepune.com` → page still usable; broken images show alt text and don't wreck layout (reserved space).
- [ ] L-OFFLINE-02 Block all CDNs → note the degradation (unstyled page / broken nav / broken JS).
- [ ] L-OFFLINE-03 Offline mode: no blank white page without any message (INFO).
- [ ] L-OFFLINE-04 Visit non-existent URL (`/nope.html`) → check 404 behavior (custom 404 page exists? INFO).
