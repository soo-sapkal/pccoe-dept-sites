# 02 — RESPONSIVENESS & LAYOUT CHECKS

Run **every page (all 28)** at **every viewport** from the master runbook. Take a **full-page screenshot** for each page×viewport and scroll the entire page. CSS breakpoints in use: **1199px, 992px, 768px** — test one pixel either side of each: **1200/1199, 993/992, 769/768**, plus 767 and 576/575 (Bootstrap sm).

Viewports: 320×568, 360×740, 375×667, 390×844, 414×896, 480×800, 575, 576, 600×900, 767, 768×1024, 820×1180, 991, 992×800, 1024×768, 1199, 1200×800, 1366×768, 1440×900, 1920×1080, 2560×1440; plus landscape 667×375 and 1024×768.

For each failure record: page, viewport, element selector, screenshot, description.

---
## R-GLOBAL — Applies to every page × viewport
- [ ] R-GLOBAL-01 **No horizontal scrollbar** on the page body (`document.documentElement.scrollWidth === clientWidth`). Run this script on every page/viewport and log offenders:
  ```js
  [...document.querySelectorAll('*')].filter(e => e.getBoundingClientRect().right > document.documentElement.clientWidth + 1)
    .map(e => e.tagName + '.' + e.className + ' → ' + Math.round(e.getBoundingClientRect().right))
  ```
- [ ] R-GLOBAL-02 `<meta name="viewport" content="width=device-width, initial-scale=1">` present on every page.
- [ ] R-GLOBAL-03 No element is cut off at the left/right edge; consistent side padding (≥ 12px) on mobile.
- [ ] R-GLOBAL-04 No overlapping elements (text over text, image over text, nav over content, floating buttons over content).
- [ ] R-GLOBAL-05 No text clipped (`overflow:hidden` cutting words/descenders), no text overflowing its container, no ellipsis where full text is needed.
- [ ] R-GLOBAL-06 No images stretched or squashed; aspect ratios preserved; `object-fit` used where needed; no image bigger than its container.
- [ ] R-GLOBAL-07 Font sizes legible: body ≥ 14px on mobile (≥ 16px preferred), no text < 12px except fine print; line-height comfortable.
- [ ] R-GLOBAL-08 Tap targets ≥ 44×44px with ≥ 8px spacing between neighbouring targets (links in footer, sidebar, table action links, pagination, social icons).
- [ ] R-GLOBAL-09 Long unbroken strings (emails, URLs, `hod.entc@pccoepune.org`) wrap or truncate cleanly, never push layout wider.
- [ ] R-GLOBAL-10 Consistent vertical rhythm: section spacing similar across pages; no huge empty gaps or collapsed margins.
- [ ] R-GLOBAL-11 Layout does not jump when content loads (CLS visual check).
- [ ] R-GLOBAL-12 Zoom tests: 50%, 80%, 110%, 125%, 150%, 200% browser zoom at 1440×900 → no overlap or lost functionality (WCAG reflow at 200%/400% = mobile layout).
- [ ] R-GLOBAL-13 OS text scaling / browser min-font-size bump: layout still intact.
- [ ] R-GLOBAL-14 Orientation change (portrait ↔ landscape) re-flows without breaking; no stuck state in nav/slider.
- [ ] R-GLOBAL-15 Print preview (Ctrl+P) on 5 representative pages: nav/sidebar hidden or sensible, tables not cut off, no black backgrounds wasting ink.
- [ ] R-GLOBAL-16 Dark mode / forced-colors (OS) – note behavior; no invisible text.

## R-HEADER — Header (3 tiers)
### Utility strip
- [ ] R-HEADER-01 ≥ 992: phone | email | socials on left, links on right, in one row, vertically centered.
- [ ] R-HEADER-02 < 992 & < 576: strip wraps or collapses **intentionally** — no item hidden unintentionally, no overlapping, no overflow. Check 320, 360, 375, 414, 576, 768.
- [ ] R-HEADER-03 Accessibility buttons (A- A A+ ◐) stay grouped, equal size, not split across lines awkwardly.
- [ ] R-HEADER-04 Strip height consistent across pages.

### Brand header (logos + title)
- [ ] R-HEADER-05 3-column grid (logo | text | logo) at desktop; both logos same visual height & vertically centered with the text block.
- [ ] R-HEADER-06 Tablet (768–991): titles don't overflow; long line "DEPARTMENT OF ELECTRONICS AND TELECOMMUNICATION ENGINEERING" wraps nicely (no 1-word orphan lines, no overlap with logos).
- [ ] R-HEADER-07 Mobile: logos stack or shrink gracefully; heading font scales (no giant uppercase blocks eating the screen). Measure how much of the first viewport is consumed by the header at 390×844 — flag if the main content starts below the first fold (> ~60% header).
- [ ] R-HEADER-08 Accreditation ribbon (NBA • NAAC A Grade • Autonomous • AICTE • SPPU): wraps cleanly; separators (`•`) don't dangle at line start/end; icons aligned with text baseline.
- [ ] R-HEADER-09 Logo images load, have correct aspect ratio, not blurry on 2× displays.

### Sticky navigation
- [ ] R-HEADER-10 Nav sits flush under the brand header (no gap/overlap).
- [ ] R-HEADER-11 ≥ 992: all items on **one line** from 992 to 2560; verify at 992, 1024, 1100, 1199, 1200, 1280, 1366. If items wrap, are crowded, or the search/Apply buttons overflow → FAIL.
- [ ] R-HEADER-12 Sticky nav doesn't cover anchor targets or the top of content after jump links.
- [ ] R-HEADER-13 Mobile: hamburger left/right as designed; search + Apply Now sit aligned; total nav bar height consistent.
- [ ] R-HEADER-14 Dropdown menus: width fits longest label ("Student Development and Welfare"); no text wrapping to 3 lines; never exceeds viewport right edge (test the right-most dropdowns: Student Corner, Downloads, Contact area at 992–1366).

## R-SIDEBAR — Sidebar / content layout
- [ ] R-SIDEBAR-01 Desktop (≥ 992): two-column (sidebar + content) with correct width ratio; columns top-aligned; sidebar not taller than content causing weird blank space.
- [ ] R-SIDEBAR-02 < 992: sidebar stacks without overlapping content; consistent order across all pages; full width.
- [ ] R-SIDEBAR-03 Sidebar sticky offset accounts for sticky nav height (no hiding under nav).
- [ ] R-SIDEBAR-04 Sidebar card padding, icon alignment (icons same width so labels line up), chevron right-aligned on every row.
- [ ] R-SIDEBAR-05 Content column `min-width: 0` issues: wide tables or code inside content don't blow out the flex/grid layout.
- [ ] R-SIDEBAR-06 Pages that have **no** sidebar (e.g. index, contact?) — confirm layout still centered and consistent.

## R-HOME — `index.html` sections
- [ ] R-HOME-01 Hero slider: height scales; text readable; arrows and dots don't overlap text; image focal point OK on narrow screens.
- [ ] R-HOME-02 Metrics strip: 4 (or N) counters per row at desktop → 2 per row at tablet/mobile → never 3+1 orphan with misaligned widths; numbers + labels centered; equal heights.
- [ ] R-HOME-03 Content blocks (`content-block-card`): consistent padding/border-radius/shadow; no card overflowing.
- [ ] R-HOME-04 `row g-3` card section: equal-height cards, buttons bottom-aligned, gutters consistent, no column jump at 992/768.
- [ ] R-HOME-05 At-a-glance showcase: image + text side-by-side → stacked; selector buttons wrap in neat rows.
- [ ] R-HOME-06 Testimonials: cards-per-view changes by width; no cut-off card; nav buttons not overlapping text.
- [ ] R-HOME-07 Marquee: logos uniform height, spacing even, no seam.
- [ ] R-HOME-08 Video + map iframes: responsive ratio, not overflowing, not collapsed to 0 height.

## R-CARDS — Card & grid components (all pages)
- [ ] R-CARDS-01 Cards in the same row: equal height; headings, body, and CTAs aligned across cards.
- [ ] R-CARDS-02 Grid column counts per breakpoint logical (e.g. 4 → 3 → 2 → 1). No orphan single card centered/left randomly.
- [ ] R-CARDS-03 Gutters equal horizontally and vertically; no double margins; no negative margin causing horizontal scroll.
- [ ] R-CARDS-04 Badge/pill/tag components don't overflow the card; wrap to the next line gracefully.
- [ ] R-CARDS-05 Image cards: image heights uniform; captions don't push buttons out of alignment.
- [ ] R-CARDS-06 Gallery thumbnails (art-circle, etsa-isf-activities, ieee-sps-chapter): uniform tile size, no gaps/holes in the grid, last row handled; thumbnails at 320px not smaller than ~100px or overly large.

## R-FACULTY — faculty-profile.html & admin-staff.html (44 + 17 images)
- [ ] R-FACULTY-01 Photo size identical for every person; faces not cropped awkwardly; circle/rounded consistent.
- [ ] R-FACULTY-02 Name, designation, qualification lines: same font sizes; long names wrap without pushing buttons out of alignment.
- [ ] R-FACULTY-03 Card grid columns: 4 → 3 → 2 → 1 appropriately; last row not stretched weirdly.
- [ ] R-FACULTY-04 Filter bar (search + category buttons): wraps without overlap at 320–768; buttons same height; active state visible.
- [ ] R-FACULTY-05 Dropdown menus on cards: not clipped by card `overflow`, not off-screen on right-most cards, readable on mobile.
- [ ] R-FACULTY-06 Page height is huge — scroll the entire page at 390px and confirm no layout degradation lower down (lazy images, late-loading blocks).

## R-FOOTER — Footer
- [ ] R-FOOTER-01 Columns collapse 4 → 2 → 1 cleanly; headings left-aligned consistently; link lists have good spacing.
- [ ] R-FOOTER-02 Bottom bar (copyright etc.) centered/wrapped properly; no overflow at 320px.
- [ ] R-FOOTER-03 Footer fully visible with back-to-top button not covering text.

## R-FORM — Contact form
- [ ] R-FORM-01 Two-column grid on desktop → one column on mobile; inputs equal height; labels aligned.
- [ ] R-FORM-02 Submit button width appropriate; not tiny or edge-to-edge unintentionally; icon+text aligned.
- [ ] R-FORM-03 Success banner fits width; doesn't push layout oddly.
- [ ] R-FORM-04 Map iframes: height reasonable on mobile; side-by-side vs stacked choice consistent.

## R-MODAL — Search modal & lightbox
- [ ] R-MODAL-01 Modal width fits 320px with margin; content scrolls inside; close button reachable.
- [ ] R-MODAL-02 Result rows: title and "Open" badge don't overlap; long titles wrap.
- [ ] R-MODAL-03 Lightbox image never exceeds viewport height (`max-height`), caption readable, close button not under notch/status bar.

## R-TYPO — Typography consistency
- [ ] R-TYPO-01 Fonts Outfit / Plus Jakarta Sans load and are applied to the correct elements; no fallback serif/Arial anywhere unintended.
- [ ] R-TYPO-02 Heading hierarchy visually consistent (H1 > H2 > H3 sizes) across pages; sizes scale on mobile (no overflowing H1).
- [ ] R-TYPO-03 Text alignment consistent (no random center/left/justified mixes causing "rivers" on mobile). Justified text on narrow columns → flag.
- [ ] R-TYPO-04 Color contrast of text over backgrounds/images ≥ 4.5:1 (normal) / 3:1 (large) — check hero, badges, buttons, footer, links in tables.
- [ ] R-TYPO-05 Orphan words / awkward single-word last lines in headings (WARN).

## R-PAGEMATRIX — Page × viewport grid (fill in during test)
For each of the 28 pages, mark PASS/FAIL per viewport class and link evidence. Use this table in the final report.

| Page | 320 | 375 | 414 | 600 | 768 | 820 | 992 | 1024 | 1200 | 1440 | 1920 | 2560 | Landscape | Notes |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| index | | | | | | | | | | | | | | |
| about | | | | | | | | | | | | | | |
| hod-desk | | | | | | | | | | | | | | |
| infrastructure | | | | | | | | | | | | | | |
| board-of-studies | | | | | | | | | | | | | | |
| faculty-profile | | | | | | | | | | | | | | |
| admin-staff | | | | | | | | | | | | | | |
| staff-achievements | | | | | | | | | | | | | | |
| staff-satisfaction | | | | | | | | | | | | | | |
| btech-entc | | | | | | | | | | | | | | |
| mtech-entc | | | | | | | | | | | | | | |
| phd-entc | | | | | | | | | | | | | | |
| syllabi | | | | | | | | | | | | | | |
| research-innovation | | | | | | | | | | | | | | |
| publications-patents | | | | | | | | | | | | | | |
| workshops | | | | | | | | | | | | | | |
| proposals-funding | | | | | | | | | | | | | | |
| ipr | | | | | | | | | | | | | | |
| industry-interaction | | | | | | | | | | | | | | |
| student-development-welfare | | | | | | | | | | | | | | |
| student-achievements | | | | | | | | | | | | | | |
| etsa | | | | | | | | | | | | | | |
| art-circle | | | | | | | | | | | | | | |
| student-satisfaction-index | | | | | | | | | | | | | | |
| ieee-sps-chapter | | | | | | | | | | | | | | |
| etsa-isf-activities | | | | | | | | | | | | | | |
| downloads | | | | | | | | | | | | | | |
| contact | | | | | | | | | | | | | | |
