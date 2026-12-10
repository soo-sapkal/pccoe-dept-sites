# 06 — ACCESSIBILITY, SEO, CROSS-BROWSER, HTML/CSS/JS HYGIENE, SECURITY

---
## A — Accessibility (WCAG 2.1/2.2 AA)
Run axe-core (or Lighthouse a11y) on **every** page, then manual checks.
- [ ] A-01 axe violations: record count per page by severity (critical/serious/moderate/minor) and the rules hit.
- [ ] A-02 Landmarks: one `<main>`, `<header>`/`banner`, `<nav>` with unique `aria-label`s, `<footer>`/`contentinfo`, sidebar `<aside>`. **Only one `<h1>` per page** (the header currently uses `<h1>` for college name — check if each page also has its own `<h1>`; duplicates = FAIL/WARN) and heading levels don't skip (h1→h3).
- [ ] A-03 **Skip link** ("Skip to main content") present & works (INFO if absent — High for a11y-compliant institution sites).
- [ ] A-04 Keyboard-only: Tab through the whole page; order logical; no traps (modals trap focus *inside* and return focus on close); focus ring always visible; dropdowns usable via keyboard; sliders operable; accordions via Enter/Space; filters reachable.
- [ ] A-05 Screen-reader checks (NVDA/VoiceOver or accessibility tree dump): buttons/links have names (icon-only buttons have `aria-label`), `aria-expanded` accurate, images alt, tables have headers/scope/caption, form inputs have `<label>` (placeholders are not labels!).
- [ ] A-06 Color contrast: text, placeholders, badge text, footer links, nav hover/active states, high-contrast mode, text over hero images.
- [ ] A-07 Don't rely on color alone (active tab, error state, status badges).
- [ ] A-08 Auto-moving content (hero slider, marquee) has pause/stop control or pauses on hover/focus (WCAG 2.2.2); respects `prefers-reduced-motion`.
- [ ] A-09 Touch target size ≥ 24×24 CSS px minimum (44×44 recommended).
- [ ] A-10 Zoom/reflow to 400% (320 CSS px) – no 2-D scrolling except tables/maps; text-spacing override doesn't clip.
- [ ] A-11 `lang="en"` on `<html>`; correct `lang` on non-English phrases.
- [ ] A-12 Link purpose clear (no multiple "Click here"/"More" without context); links distinguishable (underline/color).
- [ ] A-13 Form errors announced; required fields marked with `required` and `aria-required` / visible asterisk explained.
- [ ] A-14 iframes have `title`; video has captions or transcript (INFO).
- [ ] A-15 Custom font-size/contrast tools actually meet the need (don't break layouts; persistent) — already in F-ACC.

## S — SEO & metadata (per page)
- [ ] S-01 Unique `<title>` (50–60 chars) and `<meta name="description">` (120–160 chars) on all 28 pages; no duplicates; no truncated/over-long; keywords meta INFO.
- [ ] S-02 `<link rel="canonical">`, Open Graph (`og:title/description/image/url`), Twitter card tags present (WARN if absent).
- [ ] S-03 `robots.txt` and `sitemap.xml` exist (INFO — not in the zip; list as missing).
- [ ] S-04 One `<h1>` per page, descriptive; heading hierarchy logical.
- [ ] S-05 Structured data (Organization/CollegeOrUniversity/BreadcrumbList) INFO.
- [ ] S-06 Pretty URLs / consistent `.html` vs `.php` plan after migration → 301 redirect map recommended.
- [ ] S-07 Lighthouse SEO score recorded; fix list noted (viewport, crawlable links, tap targets, legible font).
- [ ] S-08 Custom 404 page.
- [ ] S-09 Favicon + apple-touch-icon + manifest (INFO).

## B — Cross-browser / cross-device
Test the **Smoke Set** in each: nav (desktop dropdown + mobile menu), search modal, slider, counters, accordion, filter, lightbox, contact form, tables, sidebar, footer.
- [ ] B-01 Chrome (latest) — Windows/macOS/Android
- [ ] B-02 Firefox (latest)
- [ ] B-03 Safari (macOS) + **iOS Safari** (100vh issues, sticky, `position: sticky` in overflow containers, date/tel inputs, zoom on input focus)
- [ ] B-04 Edge (latest)
- [ ] B-05 Samsung Internet (INFO)
- [ ] B-06 Chrome ≥ 2 versions back (INFO)
- [ ] B-07 Features to verify per browser: CSS `overflow-x: clip` (used on body, Safari < 16 fallback), `aspect-ratio`, `gap` in flex, `:has()`, `backdrop-filter`, `IntersectionObserver` fallback, CSS variables, `position: sticky`, `scroll-behavior`.
- [ ] B-08 Real devices (or accurate emulation): iPhone SE, iPhone 14/15, Pixel 7, Galaxy S23, iPad, small Android 360×640.
- [ ] B-09 Dark mode / reduced motion / high-contrast OS settings.

## H — HTML / CSS / JS hygiene
- [ ] H-01 W3C HTML validation on all 28 pages: report errors (not warnings) — esp. duplicate IDs, unclosed tags, invalid nesting (`<div>` inside `<span>`/`<p>`, `<ul>` with non-`<li>` children, stray `</div>`), CRLF vs LF mixed (INFO).
- [ ] H-02 Duplicate `id`s on a page (`document.querySelectorAll('[id]')` dup check) — important because `main.js` uses `getElementById`.
- [ ] H-03 DOCTYPE, charset `utf-8` on every page, correct meta viewport.
- [ ] H-04 Inline styles / inline `onsubmit` handlers (contact) and `style=` usage (search results) — list count (INFO).
- [ ] H-05 CSS: invalid properties, conflicting media queries, `!important` overuse, z-index scale conflicts (dropdown vs sticky nav vs modal vs back-to-top), unused/duplicate rules. Check that only 3 media queries (1199/992/768) cover all layout; verify **no layout gap between 576–767 and < 576** (Bootstrap grid handles columns but custom CSS may not).
- [ ] H-06 JS: `main.js` runs with no errors on **every** page, including pages lacking certain elements (each `init*` function guards for missing elements — confirm no exceptions on pages without slider/search/etc.). Example: a page without `#searchModal` or bootstrap not loaded.
- [ ] H-07 `ENTC_PAGES_INDEX` (28 entries) URLs/titles match real page titles, no typos, no stale pages.
- [ ] H-08 No `console.log` / debug output / TODO / FIXME comments left in production.
- [ ] H-09 Consistency of PHP-include comment markers `PHP_INCLUDE_START/END` across all pages (needed for the migration doc); confirm all 28 pages have all three pairs with matching names.
- [ ] H-10 Header/sidebar/footer HTML in each page byte-for-byte equals `partials/` (diff). Report drift.
- [ ] H-11 Minification (INFO), source map absence fine.
- [ ] H-12 Character encoding: save as UTF-8; search for mojibake.

## SEC — Security & privacy hygiene (static site level)
- [ ] SEC-01 All external `target=_blank` links have `rel="noopener noreferrer"`.
- [ ] SEC-02 No mixed content; site fully HTTPS after deploy; HSTS (INFO).
- [ ] SEC-03 Search modal renders `${m.title}`/`${m.url}` from a **static** index via `innerHTML` — safe now; confirm no user input is injected into HTML (query is only used for filtering). Contact form: confirm no reflection of user input into the DOM.
- [ ] SEC-04 No secrets/API keys/emails of individuals exposed beyond intended; review exposed personal emails/phones (privacy INFO).
- [ ] SEC-05 Contact PHP migration note: handler uses `htmlspecialchars`, `FILTER_VALIDATE_EMAIL`; check for **email header injection** (name/subject newlines), add CSRF token, honeypot/CAPTCHA, rate limit (INFO for deployment).
- [ ] SEC-06 Security headers after deploy (CSP, X-Content-Type-Options, X-Frame-Options/frame-ancestors, Referrer-Policy, Permissions-Policy) — INFO.
- [ ] SEC-07 Third-party scripts only from trusted CDNs; SRI recommended.
- [ ] SEC-08 Cookie/consent: any tracking (analytics, YouTube cookies)? Privacy policy link INFO.

## DEP — Deployment readiness (PHP migration)
- [ ] DEP-01 Each page contains correct include markers for header/sidebar/footer.
- [ ] DEP-02 After renaming to `.php`, links `index.html` → decide on `.php`/rewrite: list all hard-coded `.html` links (count) incl. in `main.js` search index.
- [ ] DEP-03 `initActiveNav()` uses `window.location.pathname` last segment compared to `href` → breaks with clean URLs/rewrite or trailing slash; test `/`, `/index`, `/index.html`, `/about/`, query strings `?x=1`, hash `#a`.
- [ ] DEP-04 Site works under a subdirectory base path and at domain root.
