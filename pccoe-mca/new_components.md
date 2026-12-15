# New & Adapted UI Components — PCCOE Department of MCA Portal

> Catalog of UI components, utility classes, and interactive JavaScript modules introduced or adapted beyond the base `D:\INTERNSHIP\PCCOE-Computer-Dept\Computer Engineering` templates while remaining 100% Bootstrap 5.3.3 compatible, self-contained inside `pccoe-mca/`, and zero-dependent on Computer Engineering servers.

---

## 1. Full-Sitemap Accordion Sidebar
- **Purpose:** Provides persistent vertical navigation covering all **8 branches** and **17 pages** from `pages_to_work_on\sitemap` with automatic route highlighting (`active` + auto-expanded accordion branch for the active page).
- **CSS Classes (`assets/css/style.css` lines 7664–7794):** `.sitemap-sidebar-card`, `.sitemap-accordion`, `.sitemap-group`, `.sitemap-group-btn`, `.sitemap-direct-link`, `.sitemap-group-label`, `.sitemap-chevron`, `.sitemap-sublist`, `.sitemap-sublink` (+ `.contrast-high` high-contrast overrides at lines 8205–8232).
- **JavaScript (`assets/js/main.js` lines 337–391):** `normalizeRouteName()`, `initActiveNavAndSidebar()` — highlights active desktop/mobile nav buttons and expands matching `.sitemap-group` entries.
- **Definition & Where Used:** Defined in [sidebar.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/partials/sidebar.html); included across all **17 pages** (`index.html` through `contact-us.html`).

---

## 2. Accessible Important Links & Placement Highlights Feed
- **Purpose:** Replaces deprecated scrolling `<marquee>` tags with a scrollable, keyboard-accessible, screen-reader-friendly card list featuring hover states and batch/type pill indicators.
- **CSS Classes (`assets/css/style.css` lines 7795–7831):** `.important-links-feed`, `.important-link-item`.
- **Where Used:** Shared Quick Links & Notices sidebar across all **17 pages** (via `partials/sidebar.html`), departmental announcements on `notices.html`, and all **22** student placement selection highlights (`#placementNoticesFeed`) on `pccoe-mca-training-and-placement.html`.

---

## 3. Searchable & Filterable Data Tables & Feed Toolbar
- **Purpose:** Adds live client-side keyword search, matching row counter pill (`Showing X of Y`), and an empty-state alert across large multi-row departmental tables and notices lists without external jQuery DataTables dependencies.
- **CSS Classes (`assets/css/style.css` lines 7832–7875):** `.mca-table-toolbar`, `.mca-table-search`, `.table-count-pill`, `.mca-year-badge`.
- **JavaScript (`assets/js/main.js` lines 566–591):** `initTableFilters()` binding `[data-table-filter]` inputs to target `tbody tr` or `.important-link-item` nodes, `[data-table-count]` counter pills, and `[data-table-empty]` alerts.
- **Where Used (7 pages):**
  - [governance.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/governance.html) (`#bosGovernanceTable` — 15 BOS members)
  - [research.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/research.html) (`#patentTable` & `#swProjectTable`)
  - [student-development.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/student-development.html) (`#ach2324Table`, `#ach2223Table`, `#part2324Table`, `#part2223Table`, `#otherAchTable`)
  - [notices.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/notices.html) (circulars search)
  - [event-calendar.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/event-calendar.html) (`#eventCalendarTable` — 36 SYMCA Sem I rows)
  - [pccoe-mca-training-and-placement.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/pccoe-mca-training-and-placement.html) (`#placementNoticesFeed` — 22 placement highlights)
  - [admission.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/admission.html) (`#admissionDocsTable` — 17 required documents)

---

## 4. Responsive Photo Gallery Grid & Interactive Lightbox Modal
- **Purpose:** Renders responsive photo tiles with hover zoom icons and opens high-resolution event/activity/faculty/placement visuals with captions inside a shared Bootstrap 5 modal.
- **CSS Classes (`assets/css/style.css` lines 7876–7951):** `.mca-gallery-grid`, `.mca-gallery-card`, `.mca-gallery-thumb`, `.mca-gallery-zoom`, `.mca-gallery-caption`.
- **JavaScript & Markup (`assets/js/main.js` lines 596–622; `partials/footer.html`):** `initLightbox()` listening for clicks on `.mca-gallery-card` and `[data-lightbox-src]` triggers to populate `#lightboxModal`, `#lightboxImage`, and `#lightboxCaption`.
- **Where Used:**
  - `.mca-gallery-grid` (4 pages): `academics.html`, `alumni.html`, `pma-student-chapter.html`, `student-development.html`.
  - `[data-lightbox-src]` triggers (7 pages total): `index.html`, `academics.html`, `research.html`, `student-development.html`, `pma-student-chapter.html`, `pccoe-mca-training-and-placement.html`, `alumni.html`. (`#lightboxModal` shell is included on all 17 pages via `partials/footer.html`.)

---

## 5. Segmented Tabbed Content Switcher
- **Purpose:** Organizes multi-year or multi-subsection academic archives into clean Bootstrap pill/underline tab panels to reduce excessive page scrolling while keeping 100% of content indexed.
- **CSS Classes (`assets/css/style.css` lines 7952–7984):** `.mca-tabs`, `.mca-tabs .nav-link`, `.mca-tabs .nav-link.active`.
- **Where Used (3 pages):**
  - [research.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/research.html) (Publications, Books, Copyrights, Patents, Projects, SIG)
  - [student-development.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/student-development.html) (SDW, PSC, MCASA, Insperia, Activities, Achievements, Student Satisfaction Index)
  - [syllabus.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/syllabus.html) (MCA 2020–2028 batch structure & syllabus archives)

---

## 6. MCA Focal Hero Banner Stage
- **Purpose:** Framed full-width focal hero showcase combining the MCA department overlay typography, CTAs, and live highlight badge above the fold on the homepage.
- **CSS Classes (`assets/css/style.css` lines 7985–8054):** `.mca-hero-stage`, `.mca-hero-stage::before`, `.mca-hero-content`, `.mca-hero-kicker`, `.mca-hero-title`, `.mca-hero-subtitle`, `.mca-hero-actions`.
- **Where Used (1 page):** [index.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/index.html).

---

## 7. Domain Showcase Grids (Book Publications, Recruiter Logos & Video Lectures)
- **Purpose:** Purpose-built responsive CSS Grid containers tailored to heterogeneous MCA content types:
  - `.mca-book-grid`, `.mca-book-card`, `.mca-book-cover`, `.mca-book-body` (`assets/css/style.css` lines 8056–8104): Responsive textbook cards displaying book cover thumbnails, authors, edition/year, ISBN, and publisher details. Used on [research.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/research.html) (**10** book cards).
  - `.mca-recruiter-grid`, `.mca-recruiter-logo-card` (`assets/css/style.css` lines 8105–8135): Normalized monochrome-to-color hover logo tiles. Used on [pccoe-mca-training-and-placement.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/pccoe-mca-training-and-placement.html) (**12** company logos).
  - `.mca-video-grid`, `.mca-video-card`, `.mca-video-card-label` (`assets/css/style.css` lines 8136–8172): 16:9 Bootstrap ratio YouTube cards grouped by topic (`AI`, `Cloud Computing`, `Android`). Used on [learning-resources.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/learning-resources.html) (**18** official MCA lecture embeds).

---

## 8. Global Portal Search Modal (`#searchModal`, `Ctrl+K`)
- **Purpose:** Instant client-side site search across all 17 MCA sitemap routes, titles, categories, and keyword tags via navbar trigger or `Ctrl+K` / `Cmd+K`.
- **CSS Classes (`assets/css/style.css` lines 8173–8202):** `.search-result-item`, `.search-result-cat`.
- **JavaScript & Markup (`assets/js/main.js` lines 6–24, 507–561; `partials/footer.html`):** `MCA_PAGES_INDEX` array, `initGlobalSearch()`, `#searchModal`, `#globalSearchInput`, `#globalSearchResults`.
- **Where Used:** Available on all **17 pages** via header `.trigger-search-modal` button and footer `#searchModal`.

---

## 9. Collapsible Program Outcome Cards & PHP-Ready Contact Form
- **Collapsible PO Cards (`assets/js/main.js` lines 627–663):** `.collapsible-card` with `.collapsible-trigger`, `#expandAllBtn`, and `#collapseAllBtn` toggles used on [vision-mission-peo.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/vision-mission-peo.html) for the 12 MCA Programme Outcomes (POs).
- **PHP-Ready Contact Form Handler (`assets/js/main.js` lines 668–689):** `initContactForm()` validates inputs on `#contact-form` and renders inline `#contact-status` alerts cleanly during static HTML testing while preserving `action="contactus.php" method="post"` (and opting out when `data-php-submit="true"` is added in PHP mode). Used on [contact-us.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/contact-us.html).
- **Bootstrap Button Safety Helpers (`assets/css/style.css` lines 7636–7662):** `.btn`, `.btn-close`, `.btn-close-white` and responsive desktop navbar fit (`@media (min-width: 993px) and (max-width: 1320px)` on `.nav-link-btn`) ensuring all 8 MCA top-level menu items fit cleanly on laptop viewports without wrapping.
