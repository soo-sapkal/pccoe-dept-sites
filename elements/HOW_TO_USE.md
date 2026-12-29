# How to Use the PCCOE Department Elements Library

A unified, Bootstrap 5.3.3–first UI component library covering **100% of live components** across [`pccoe-entc`](../pccoe-entc), [`pccoe-aiml`](../pccoe-aiml), and [`pccoe-mca`](../pccoe-mca).

---

## 1. Directory Structure

```text
elements/
├── index.html                  # Searchable visual catalog + HTML / CSS / Bundle copy buttons
├── css/
│   └── pccoe-elements.css      # Unified :root tokens, common CSS & dept-specific component CSS
├── HOW_TO_USE.md               # This integration handbook
├── CODE_REGULATIONS.md         # Mandatory Bootstrap 5.3.3, Hierarchy & Video Ratio rules
├── common/                     # Shared elements across ENTC, AI&ML, and MCA (28 components)
├── aiml-new/                   # Live widgets currently unique to pccoe-aiml (1 component)
├── mca-new/                    # Live widgets currently unique to pccoe-mca (2 components)
└── entc-new/                   # Live widgets currently unique to pccoe-entc (3 components)
```

---

## 2. Category Taxonomy: `common` vs `*-new`

| Category Tab | Count | Meaning & Usage Rule |
| --- | --- | --- |
| **common** | 28 | Core shell, unified Hero Slider/Stage, Sidebar, Content Cards/Lists, Accordions + Expand/Collapse Toolbar, Tables, Faculty/PDF/Glance Cards, Tier-1 Metric Cards, Tier-2 Chips/Lists/Media Box, Pill Tabs, Responsive Video Stack, Recruiter Logo Grid, Single-Border Outcome List, Checked Feature Lists, Pill Badges & Action Pills, Contact Channels List, Directory Search & Filter Pill Toolbar, Inline Split Photo Carousel, Testimonial Grid/Carousel Track, Gallery Lightbox, and Footer. **Always reuse from `common` first.** |
| **aiml-new** | 1 | Gold Co-Teaching/FDP Meta Box (`.fdp-meta-box`). |
| **mca-new** | 2 | Book Cover Showcase Card (`.mca-book-card`) and Sidebar Notice Clock Feed (`.notice-feed`). |
| **entc-new** | 3 | Homepage Highlights & Action Tiles (`.highlights-panel`, `.about-action-card`), Dual Portal Callout Banners (`.portal-callout-card`), and Vertical Icon Feature Cards (`.program-card`). |

> **Promotion Rule:** Whenever any widget in `aiml-new/`, `mca-new/`, or `entc-new/` gets reused in a second department site, promote it into `common/`.

---

## 3. Card Hierarchy & Video Ratio Quick Reference

1. **Tier-1 Primary (`.metric-card`) vs Tier-2 Chip (`.facility-chip-card`):**
   - Use **Tier-1 `.metric-card`** (`common/14-metric-counter-cards.html`) for KPI counts, placement stats, UG/PG/PhD milestones, and IPR patent/copyright totals (text-only, no progress bars).
   - Use **Tier-2 `.facility-chip-card`** (`common/22-facility-chips-lists.html`) strictly for dense `6+` partner/MoU/CoE/cell directories, BOS function tiles, hardware kits, e-journal inventories, clean lab lists, and `.pccoe-media-box` visual frames.
   - Use **Unified Contact Channels (`.pccoe-contact-list`)** (`common/26-contact-channels-card.html`) across all contact pages, and **Unified Pill Badges (`.pccoe-pill` / `.pccoe-pill-pdf` / `.pccoe-pill-tag`)** (`common/25-pills-badges.html`) for ranks, tags, and inline PDFs.
2. **Video & Google Drive Ratios (`common/20-responsive-video-embeds.html`):**
   - Inspect every embed's natural dimensions before choosing the Bootstrap wrapper: `.ratio.ratio-16x9` for widescreen videos, `.ratio.ratio-4x3` for 4:3 academic lectures, or `.ratio.ratio-drive-sidebar` inside narrow sidebar cards (`>= 215px` vertical clearance so Google Drive controls never clip).

---

## 4. Copying Elements via `elements/index.html`

1. Open `elements/index.html` via a local HTTP server (e.g., `php -S 127.0.0.1:8125` from repo root -> `http://127.0.0.1:8125/elements/index.html`).
2. Switch category pills (`All Elements`, `common`, `aiml-new`, `mca-new`, `entc-new`) or search by keyword / Bootstrap class (e.g., `.table-responsive`, `ratio-4x3`, `outcome`, `recruiter`).
3. Click one of the three copy buttons on any element card:
   - **`Copy HTML / Bootstrap`** — Portable markup using `assets/images/...` paths.
   - **`Copy CSS`** — Minimal component CSS rules only.
   - **`Copy Entire Element`** — Self-contained `:root` + `<style>` + HTML (+ optional `<script>`).

---

## 5. Pre-Commit Checklist

- [ ] No inline `style="..."` added anywhere in markup.
- [ ] Every `<table>` sits inside `<div class="table-responsive">` (zero search JS / row hover highlight).
- [ ] Every `<iframe>` / `<video>` sits inside its probed `.ratio` wrapper (`.ratio-16x9`, `.ratio-4x3`, or `.ratio-drive-sidebar`).
- [ ] Only item 1 of `.accordion` carries `.show`.
- [ ] Mission / PEO / PO items use a single `.pccoe-outcome-card` container instead of stacked `.outcome-row` boxes.
- [ ] Verified with `php -l` and `scrollWidth <= window.innerWidth` at `375px`, `768px`, `1024px`, and `1440px`.
