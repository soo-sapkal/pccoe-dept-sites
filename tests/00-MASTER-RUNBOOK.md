# 00 — MASTER RUNBOOK (Read this first)

You are a QA agent. Your job is to **test** the PCCOE E&TC Department website (`revamped-site/`) and produce a final pass/fail report. **Do not modify any site files.** Only observe, test, and report.

## 1. About the site (context)
- Static HTML5 + Bootstrap 5.3.3 + Font Awesome 6.5.1 + Google Fonts (Outfit, Plus Jakarta Sans). No backend.
- **28 pages** in the root: `index, about, hod-desk, infrastructure, board-of-studies, faculty-profile, admin-staff, staff-achievements, staff-satisfaction, btech-entc, mtech-entc, phd-entc, syllabi, research-innovation, publications-patents, workshops, proposals-funding, ipr, industry-interaction, student-development-welfare, student-achievements, etsa, art-circle, student-satisfaction-index, ieee-sps-chapter, etsa-isf-activities, downloads, contact`.
- Shared blocks: header (utility strip + brand header + sticky nav), sidebar accordion, footer. They live in `partials/` **and** are inlined in each page between `PHP_INCLUDE_START / PHP_INCLUDE_END` comments.
- JS: `assets/js/main.js` (nav, sidebar accordion, hero slider, glance showcase, testimonials, counters, collapsibles, table/card filters, lightbox, search modal Ctrl/Cmd+K, back-to-top, accessibility font/contrast tools).
- CSS: `assets/css/style.css` with breakpoints at **1199px, 992px, 768px**.
- Many images, PDFs and logos are **hot-linked from `entc.pccoepune.com`**; YouTube and Google Maps are embedded via iframe.

## 2. Setup
1. Serve the folder over HTTP (e.g. `python3 -m http.server 8080` inside `revamped-site/`). Do **not** test via `file://` — fetch/relative paths may behave differently.
2. Use a real browser automation tool (Playwright or Puppeteer preferred; Chrome DevTools MCP is fine). Take screenshots as evidence.
3. Open the browser **console and network tab** on every page; log every error/warning.
4. Create an evidence folder: `qa-evidence/<checklist-number>/<page>-<viewport>.png`.

## 3. Test matrix
**Viewports (mandatory):** 320×568, 360×740, 375×667, 390×844, 414×896, 480×800, 600×900, 768×1024, 820×1180, 992×800, 1024×768, 1199×800, 1200×800, 1366×768, 1440×900, 1920×1080, 2560×1440. Also test **landscape** for 375×667 → 667×375 and 768×1024 → 1024×768.
**Browsers:** Chromium (required), Firefox and WebKit (required if tooling allows).
**Throttling profile for performance:** Fast 4G + 4× CPU slowdown (mobile), and no throttling (desktop).

## 4. Execution order (follow exactly)
| Step | File | Purpose |
|---|---|---|
| 1 | `01-FUNCTIONAL-FEATURES.md` | Every interactive feature works |
| 2 | `02-RESPONSIVENESS-LAYOUT.md` | Every page at every viewport |
| 3 | `03-TABLES-COLUMNS-DATA-INTEGRITY.md` | Column mismatch, alignment, data consistency |
| 4 | `04-LINKS-MEDIA-EMBEDS.md` | Links, images, PDFs, iframes |
| 5 | `05-PERFORMANCE-LAG.md` | Load speed, jank, scroll lag |
| 6 | `06-ACCESSIBILITY-SEO-BROWSER-SECURITY.md` | A11y, SEO, cross-browser, hygiene |
| 7 | `07-FINAL-REPORT-TEMPLATE.md` | Fill and deliver the report |

## 5. Rules of engagement
1. **Test every page.** Never sample or say "similar pages should behave the same." If a check says "all pages," run it on all 28.
2. **Test, don't assume.** Do not read code and declare a pass. Code reading may *explain* a failure; only runtime observation can *confirm* a pass.
3. **Record every check** with an ID (e.g. `F-NAV-03`) and status: `PASS`, `FAIL`, `WARN` (works but suboptimal), `N/A` (feature absent on that page — state why), or `BLOCKED` (could not test — state why).
4. **Every FAIL needs:** check ID, page, viewport, browser, exact steps to reproduce, expected vs actual, screenshot path, console error text if any, suspected cause (file/selector) if identifiable, and severity.
5. **Severity scale:**
   - **Critical** – feature broken, page unusable, content unreadable, horizontal scroll on mobile, data wrong.
   - **High** – visible layout break, misaligned columns, broken link/image/PDF, major lag.
   - **Medium** – cosmetic inconsistency, minor overflow, small a11y gap.
   - **Low** – polish, nitpicks.
6. **Pixel-level attention:** compare header cell count vs data cell count, text clipping, overlapping elements, uneven card heights, orphan icons, misaligned baselines, inconsistent spacing between pages.
7. **Cross-page consistency:** header, sidebar, footer, fonts, colors, button styles must be identical across all pages. Any deviation is a finding.
8. **Do not stop at the first failure.** Complete every check. Log issues, continue.
9. After any state-changing test (filters, accordions, font scaling, contrast toggle), **reset** the page before the next test (hard reload).
10. Retest anything that failed once to rule out flakiness; mark `FLAKY` if intermittent.

## 6. Deliverable
At the end produce `QA-FINAL-REPORT.md` using `07-FINAL-REPORT-TEMPLATE.md`. It must contain: (a) summary counts, (b) full list of **FAILED** items grouped by severity, (c) short bullet list of what **worked perfectly**, (d) WARN items, (e) BLOCKED/N-A items with reasons, (f) recommended fix order.
