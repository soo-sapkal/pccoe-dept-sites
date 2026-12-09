# New Components Added Beyond `elements/`

While the revamp reuses all 7 core component suites from `elements/` (`01-header-navbar`, `02-footer`, `03-image-cards`, `04-sliders`, `05-stats-counters`, `06-announcements-ticker`, `07-accordions`), the following new components were introduced to support the full 28-page E&TC portal cleanly with Bootstrap 5.3.3 and zero content loss.

---

## 1. Inner Page Hero & Breadcrumb Banner (`.page-hero-banner`)
- **What it does:** Renders a full-width PCCOE cerulean-navy gradient banner with subtle radial gold glow, hierarchical clickable breadcrumbs (`.page-breadcrumb`), main `<h1>` page title (`.page-hero-title`), and concise subtitle (`.page-hero-subtitle`).
- **CSS / Implementation:** `revamped-site/assets/css/style.css` (`NEW COMPONENT 1`).
- **Where it is used:** All 27 inner pages (`about.html`, `hod-desk.html`, `infrastructure.html`, `board-of-studies.html`, `faculty-profile.html`, `admin-staff.html`, `staff-achievements.html`, `staff-satisfaction.html`, `btech-entc.html`, `mtech-entc.html`, `phd-entc.html`, `syllabi.html`, `research-innovation.html`, `publications-patents.html`, `workshops.html`, `proposals-funding.html`, `ipr.html`, `industry-interaction.html`, `student-development-welfare.html`, `student-achievements.html`, `etsa.html`, `art-circle.html`, `student-satisfaction-index.html`, `ieee-sps-chapter.html`, `etsa-isf-activities.html`, `downloads.html`, `contact.html`).

---

## 2. 2-Column Portal Layout & Sticky Department Sidebar (`.portal-layout-grid`, `.sidebar-wrapper`)
- **What it does:** Provides a responsive 2-column grid (`290px` sticky left navigation sidebar + fluid main content stream `.main-content-stream`) mirroring the complete 28-page Sitemap, plus a Department Helpdesk quick-contact card. Automatically highlights the active page via `initActiveNav()` in `main.js`.
- **CSS / HTML / JS:** `revamped-site/assets/css/style.css`, `revamped-site/partials/sidebar.html`, `revamped-site/assets/js/main.js`.
- **Where it is used:** All 28 pages (`index.html` and all 27 inner pages).

---

## 3. Searchable & Filterable Data Directory / Tables (`.entc-table-card`, `.entc-table`, `.table-filter-bar`, `[data-filter-input]`, `[data-category-filter]`)
- **What it does:** Upgrades plain legacy HTML tables into responsive Bootstrap-compatible data tables with dark navy headers, gold bottom border, hover states, PDF pill action buttons (`.pdf-pill-btn`), real-time text search filtering (`initTableFilters()`), and category button-group filters.
- **CSS / JS:** `revamped-site/assets/css/style.css`, `revamped-site/assets/js/main.js` (`initTableFilters()`).
- **Where it is used:**
  - `faculty-profile.html` (live search + designation filter pills: All / Professors & Deans / Associate Prof. / Assistant Prof.)
  - `admin-staff.html` (live search across staff directory)
  - `infrastructure.html` (live filter on 27 Print Journals + Library tables)
  - `board-of-studies.html` (live filter on 28 BOS members)
  - `btech-entc.html`, `mtech-entc.html`, `syllabi.html`
  - `publications-patents.html`, `workshops.html`, `proposals-funding.html`, `ipr.html`, `industry-interaction.html`
  - `student-development-welfare.html`, `student-achievements.html` (live search), `etsa.html`, `etsa-isf-activities.html`
  - `downloads.html` (live filter across calendars, annual reports, and ETSA Connect)

---

## 4. Interactive Tabbed Content Switcher (`.entc-tabs`)
- **What it does:** Uses Bootstrap 5.3.3 `nav-pills` styled in PCCOE navy/gold tokens to organize multi-year reports, toppers by year, and event galleries into clean switchable tabs without vertical clutter.
- **CSS / HTML:** `revamped-site/assets/css/style.css` + Bootstrap 5.3.3 `data-bs-toggle="pill"`.
- **Where it is used:**
  - `btech-entc.html` (Final Year / TY / SY Toppers 2024-25)
  - `art-circle.html` (A.Y. 2025-26 / 2024-25 / 2023-24 Events)
  - `ieee-sps-chapter.html` (2026-27 / 2025-26 / 2024-25 / Achievements)
  - `etsa-isf-activities.html` (A.Y. 2024-25 / 2023-24 / 2022-23 Activities & Galleries)

---

## 5. Photo Gallery Cards & Lightbox Modal (`.gallery-card`, `#lightboxModal`)
- **What it does:** Displays activity photos, awards, and survey charts in responsive uniform cards that open full-resolution previews inside a Bootstrap modal (`#lightboxModal`) on click via `data-lightbox-src` and `data-lightbox-caption`.
- **CSS / HTML / JS:** `revamped-site/assets/css/style.css`, `revamped-site/partials/footer.html`, `revamped-site/assets/js/main.js` (`initLightbox()`).
- **Where it is used:** `staff-achievements.html`, `staff-satisfaction.html`, `btech-entc.html`, `research-innovation.html`, `workshops.html`, `ipr.html`, `industry-interaction.html`, `student-achievements.html`, `art-circle.html`, `student-satisfaction-index.html`, `ieee-sps-chapter.html`, `etsa-isf-activities.html`.

---

## 6. Instant Sitewide Search Modal (`#searchModal`, `Ctrl + K`)
- **What it does:** Indexes all 28 Sitemap pages with category tags and keywords (`ENTC_PAGES_INDEX` in `main.js`) so visitors can jump to any department page via the navbar search icon or `Ctrl + K` shortcut.
- **HTML / JS:** `revamped-site/partials/footer.html` + `revamped-site/partials/header.html` + `revamped-site/assets/js/main.js` (`initSearchModal()`).
- **Where it is used:** All 28 pages via shared header & footer partials.

---

## 7. Campus Tour Video Modal (`#collegeTourModal`) & Back-to-Top Floating Button (`#backToTop`)
- **What it does:**
  - `#collegeTourModal`: Responsive 16:9 Bootstrap modal embedding the PCCOE campus tour YouTube video (`MI1fzta6abA`) triggered from the Home Hero Slider.
  - `#backToTop`: Floating scroll-to-top button appearing after `300px` vertical scroll.
- **Where it is used:**
  - `#collegeTourModal`: `index.html`
  - `#backToTop`: All 28 pages via shared footer partial.

---

## 8. Accessibility Persistence & High Contrast Mode (`initAccessibility()`)
- **What it does:** Enhances Element 01's `A-`, `A`, `A+` and High Contrast toggle buttons with `localStorage` persistence (`entc_font_scale`, `entc_high_contrast`) and full dark high-contrast surface overrides (`body.high-contrast`).
- **CSS / JS:** `revamped-site/assets/css/style.css`, `revamped-site/assets/js/main.js`.
- **Where it is used:** All 28 pages via shared header partial.

---

## 9. Contact Inquiry Form & Split Contact Card (`#entcContactForm`)
- **What it does:** Modern Bootstrap 5.3.3 responsive inquiry form paired with HoD Office phone, emails, and campus Google Map embed.
- **Where it is used:** `contact.html`.
