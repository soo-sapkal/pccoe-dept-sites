# New Components Added Beyond `elements/`

While the revamp reuses all 7 core component suites from `elements/` (`01-header-navbar`, `02-footer`, `03-image-cards`, `04-sliders`, `05-stats-counters`, `06-announcements-ticker`, `07-accordions`), the following new components were introduced to support the full 28-page E&TC portal cleanly with Bootstrap 5.3.3 and zero content loss.

---

## 1. Inner Page Hero & Breadcrumb Banner (`.page-hero-banner`)
- **What it does:** Renders a full-width PCCOE cerulean-navy gradient banner with subtle radial gold glow, hierarchical clickable breadcrumbs (`.page-breadcrumb`), main `<h1>` page title (`.page-hero-title`), and concise subtitle (`.page-hero-subtitle`).
- **CSS / Implementation:** `revamped-site/assets/css/style.css` (`NEW COMPONENT 1`).
- **Where it is used:** All 27 inner pages.

---

## 2. 2-Column Portal Layout & Viewport-Fitted Accordion Sidebar (`.portal-layout-grid`, `.sidebar-wrapper`, `.sidebar-accordion`)
- **What it does:** Provides a responsive 2-column grid (`280px` sticky left accordion sidebar + fluid `.main-content-stream`) mirroring the complete 28-page Sitemap. All 10 top-level categories fit within `100vh` without internal scrolling, with only the active page's group expanded automatically via `initActiveNav()` + `initSidebarAccordion()` in `main.js`.
- **CSS / HTML / JS:** `revamped-site/assets/css/style.css`, `revamped-site/partials/sidebar.html`, `revamped-site/assets/js/main.js`.
- **Where it is used:** All 28 pages (`index.html` and all 27 inner pages).

---

## 3. Searchable, Scrollable & Filterable Data Tables (`.entc-table-card`, `.entc-table`, `.table-filter-bar`, `.journals-scroll-wrap`, `.workshops-table`)
- **What it does:** Upgrades plain legacy HTML tables into responsive Bootstrap-compatible tables with dark navy headers, gold bottom border, PDF/LinkedIn/AGPA/Student-Count pills (`.pdf-pill-btn`, `.linkedin-btn`, `.agpa-pill`, `.student-count-pill`), real-time search filtering (`initTableFilters()`), and sticky-header scrollable viewports (`.journals-scroll-wrap` with `#toggleJournalsBtn` showing 10 rows at first on `infrastructure.html`).
- **CSS / JS:** `revamped-site/assets/css/style.css`, `revamped-site/assets/js/main.js`.
- **Where it is used:** `faculty-profile.html`, `admin-staff.html`, `infrastructure.html`, `board-of-studies.html`, `btech-entc.html`, `mtech-entc.html`, `syllabi.html`, `publications-patents.html`, `workshops.html`, `proposals-funding.html`, `ipr.html`, `industry-interaction.html`, `student-development-welfare.html`, `student-achievements.html`, `etsa.html`, `etsa-isf-activities.html`, `downloads.html`.

---

## 4. Home About Action Grid, Highlights Feed, Horizontal Callout Banners & Interactive Department Showcase
- **About Us Action Cards (`.about-action-card`):** Full-width 3-column quick-action card grid (`Read More`, `HOD Desk`, `Explore Labs`) aligned cleanly at the base of the About Us column (`index.html`).
- **Department Highlights Feed (`.highlights-panel`, `.highlights-feed`, `.highlight-item`):** Clean stacked announcement cards with top category tags and non-clipping hover states (`index.html`).
- **Horizontal Feature Callouts (`.portal-callout-card`):** Structured icon + metadata banners for `FESTX` and `PCCOE Institute Website` (`index.html`).
- **Interactive "Department at a Glance" Spotlight (`.glance-showcase`, `.glance-nav-item`, `.glance-stage`):** Interactive 5-item selector panel paired with a live featured spotlight stage controlled by `initGlanceShowcase()` in `main.js` (`index.html`).

---

## 5. Compact Faculty Card Profiles Dropdown (`.faculty-card` + Bootstrap `.dropdown`)
- **What it does:** Keeps faculty cards clean and uniform by displaying Photo, Name, Designation, Qualification, Experience, Area of Interest, and Email in the upper section, while grouping Personal Website, Google Scholar, Scopus, Web of Science, and ORCID links inside a Bootstrap 5.3.3 `Profiles` dropdown menu with `initFacultyDropdownZIndex()`.
- **Where it is used:** `faculty-profile.html`.

---

## 6. Uniform Hardware, E-Journal, MoU, CoE & SDW Tile Grids
- **`.facility-chip-card` & `.ejournal-card`:** Equal-height hardware kit cards and E-Journal subscription tiles (`infrastructure.html`, `hod-desk.html`).
- **`.mou-card` & `.coe-card`:** Numbered industry MoU directory cards with domain tags and Centres of Excellence highlight tiles (`industry-interaction.html`).
- **`.sdw-cell-card`:** Uniform 4×2 interactive grid of the 8 Student Development & Welfare cells (`student-development-welfare.html`).

---

## 7. Interactive Tabbed Content Switcher (`.entc-tabs`)
- **What it does:** Bootstrap 5.3.3 `nav-pills` styled in PCCOE navy/gold tokens for multi-year activities and toppers.
- **Where it is used:** `btech-entc.html`, `art-circle.html`, `ieee-sps-chapter.html`, `etsa-isf-activities.html`.

---

## 8. Photo Gallery Cards & Lightbox Modal (`.gallery-card`, `.ipr-award-thumb`, `#lightboxModal`)
- **What it does:** Responsive gallery cards (with taller `.ipr-award-thumb` `340px` framing on `ipr.html`) opening full-resolution previews inside `#lightboxModal` via `initLightbox()`.
- **Where it is used:** `staff-achievements.html`, `staff-satisfaction.html`, `btech-entc.html`, `research-innovation.html`, `workshops.html`, `ipr.html`, `industry-interaction.html`, `student-achievements.html`, `art-circle.html`, `student-satisfaction-index.html`, `ieee-sps-chapter.html`, `etsa-isf-activities.html`.

---

## 9. Instant Sitewide Search Modal (`#searchModal`, `Ctrl + K`), Video Modal & Accessibility Controls
- **`#searchModal`:** Indexes all 28 Sitemap pages (`ENTC_PAGES_INDEX` in `main.js`). Used on all 28 pages.
- **`#collegeTourModal` & `#backToTop`:** Campus tour YouTube embed (`index.html`) and floating scroll-to-top button (all 28 pages).
- **`initAccessibility()`:** Persistent font scaling (`A-`, `A`, `A+`) and High Contrast mode across all 28 pages.
- **`#entcContactForm`:** PHP-ready inquiry form with direct mail fallback and office hours strip (`contact.html`).
