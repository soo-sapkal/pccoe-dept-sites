# New & Adapted UI Components — PCCOE Department of MCA Portal

> Catalog of UI components, utility classes, and interactive JavaScript modules introduced or adapted beyond the base `D:\INTERNSHIP\PCCOE-Computer-Dept\Computer Engineering` templates while remaining 100% Bootstrap 5.3.3 compatible, self-contained inside `pccoe-mca/`, and zero-dependent on Computer Engineering servers.

---

## 1. Full-Sitemap Accordion Sidebar
- **Purpose:** Provides persistent vertical navigation covering all **8 branches** and department/legacy subpages with automatic route highlighting (`active` + auto-expanded accordion branch for the active page).
- **CSS Classes (`assets/css/style.css` lines 7801–7931):** `.sitemap-sidebar-card`, `.sitemap-accordion`, `.sitemap-group`, `.sitemap-group-btn`, `.sitemap-direct-link`, `.sitemap-group-label`, `.sitemap-chevron`, `.sitemap-sublist`, `.sitemap-sublink` (+ `.contrast-high` high-contrast overrides at lines 8342–8369).
- **JavaScript (`assets/js/main.js` lines 337–391):** `normalizeRouteName()`, `initActiveNavAndSidebar()` — highlights active desktop/mobile nav buttons and expands matching `.sitemap-group` entries.
- **Definition & Where Used:** Defined in [sidebar.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/partials/sidebar.php) (with progressive SSR active state + JS fallback); included across all department PHP pages (`index.php`, core sitemap pages, and legacy subpages including `downloads.php`, `student-corner.php`, `academics-results.php`, `academics-calendar.php`, `insperia_registration.php`).

---

## 2. Accessible Important Links & Placement Highlights Feed
- **Purpose:** Replaces deprecated scrolling `<marquee>` tags with a scrollable, keyboard-accessible, screen-reader-friendly card list featuring hover states and batch/type pill indicators.
- **CSS Classes (`assets/css/style.css` lines 7932–7968):** `.important-links-feed`, `.important-link-item`.
- **Where Used:** Shared Quick Links & Notices sidebar across all **17 pages** (via `partials/sidebar.php`), departmental announcements on `notices.php`, and all **22** student placement selection highlights (`#placementNoticesFeed`) on `pccoe-mca-training-and-placement.php`.

---

## 3. Searchable & Filterable Data Tables & Feed Toolbar
- **Purpose:** Adds live client-side keyword search, matching row counter pill (`Showing X of Y`), and an empty-state alert across large multi-row departmental tables and notices lists without external jQuery DataTables dependencies.
- **CSS Classes (`assets/css/style.css` lines 7969–8012):** `.mca-table-toolbar`, `.mca-table-search`, `.table-count-pill`, `.mca-year-badge`.
- **JavaScript (`assets/js/main.js` lines 566–591):** `initTableFilters()` binding `[data-table-filter]` inputs to target `tbody tr` or `.important-link-item` nodes, `[data-table-count]` counter pills, and `[data-table-empty]` alerts.
- **Where Used (7 pages):**
  - [governance.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/governance.php) (`#bosGovernanceTable` — 15 BOS members)
  - [research.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/research.php) (`#patentTable` & `#swProjectTable`)
  - [student-development.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/student-development.php) (`#ach2324Table`, `#ach2223Table`, `#part2324Table`, `#part2223Table`, `#otherAchTable`)
  - [notices.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/notices.php) (circulars search)
  - [event-calendar.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/event-calendar.php) (`#eventCalendarTable` — 36 SYMCA Sem I rows)
  - [pccoe-mca-training-and-placement.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/pccoe-mca-training-and-placement.php) (`#placementNoticesFeed` — 22 placement highlights)
  - [admission.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/admission.php) (`#admissionDocsTable` — 17 required documents)

---

## 4. Responsive Photo Gallery Grid & Interactive Lightbox Modal
- **Purpose:** Renders responsive photo tiles with hover zoom icons and opens high-resolution event/activity/faculty/placement visuals with captions inside a shared Bootstrap 5 modal.
- **CSS Classes (`assets/css/style.css` lines 8013–8088):** `.mca-gallery-grid`, `.mca-gallery-card`, `.mca-gallery-thumb`, `.mca-gallery-zoom`, `.mca-gallery-caption`.
- **JavaScript & Markup (`assets/js/main.js` lines 596–622; `partials/footer.php`):** `initLightbox()` listening for clicks on `.mca-gallery-card` and `[data-lightbox-src]` triggers to populate `#lightboxModal`, `#lightboxImage`, and `#lightboxCaption`.
- **Where Used:**
  - `.mca-gallery-grid`: `academics.php`, `academics-calendar.php`, `alumni.php`, `infrastructure.php`, `insperia.php`, `pma-student-chapter.php`, `student-development.php`.
  - `[data-lightbox-src]` triggers: `index.php`, `academics.php`, `academics-calendar.php`, `academics-activities.php`, `insperia_registration.php`, `newsandmedia.php`, `research.php`, `student-development.php`, `pma-student-chapter.php`, `pccoe-mca-training-and-placement.php`, `alumni.php`, `infrastructure.php`, `insperia.php`. (`#lightboxModal` shell is included on all pages via `partials/footer.php`.)

---

## 5. Segmented Tabbed Content Switcher
- **Purpose:** Organizes multi-year or multi-subsection academic archives into clean Bootstrap pill/underline tab panels to reduce excessive page scrolling while keeping 100% of content indexed.
- **CSS Classes (`assets/css/style.css` lines 8089–8121, 8380–8394):** `.mca-tabs`, `.mca-tabs .nav-link`, `.mca-tabs .nav-link.active`, `.mca-tabs .nav-item`.
- **Where Used (3 pages):**
  - [research.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/research.php) (Publications, Books, Copyrights, Patents, Projects, SIG)
  - [student-development.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/student-development.php) (SDW, PSC, MCASA, Insperia, Activities, Achievements, Student Satisfaction Index)
  - [syllabus.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/syllabus.php) (MCA 2020–2028 batch structure & syllabus archives)

---

## 6. MCA Focal Hero Banner Stage
- **Purpose:** Framed full-width focal hero showcase combining the MCA department overlay typography, CTAs, and live highlight badge above the fold on the homepage.
- **CSS Classes (`assets/css/style.css` lines 8122–8191):** `.mca-hero-stage`, `.mca-hero-stage::before`, `.mca-hero-content`, `.mca-hero-kicker`, `.mca-hero-title`, `.mca-hero-subtitle`, `.mca-hero-actions`.
- **Where Used (1 page):** [index.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/index.php).

---

## 7. Domain Showcase Grids (Book Publications, Recruiter Logos & Video Lectures)
- **Purpose:** Purpose-built responsive CSS Grid containers tailored to heterogeneous MCA content types:
  - `.mca-book-grid`, `.mca-book-card`, `.mca-book-cover`, `.mca-book-body` (`assets/css/style.css` lines 8193–8241): Responsive textbook cards displaying book cover thumbnails, authors, edition/year, ISBN, and publisher details. Used on [research.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/research.php) (**10** book cards).
  - `.mca-recruiter-grid`, `.mca-recruiter-logo-card` (`assets/css/style.css` lines 8242–8272): Normalized monochrome-to-color hover logo tiles. Used on [pccoe-mca-training-and-placement.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/pccoe-mca-training-and-placement.php) (**12** company logos).
  - `.mca-video-grid`, `.mca-video-card`, `.mca-video-card-label` (`assets/css/style.css` lines 8273–8309): 16:9 Bootstrap ratio YouTube cards grouped by topic (`AI`, `Cloud Computing`, `Android`). Used on [learning-resources.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/learning-resources.php) (**18** official MCA lecture embeds).

---

## 8. Institutional Overview Tiles (`#overview`), Faculty Cards & Mayur Reference Alignments
- **Overview Fact Tiles (`assets/css/style.css` lines 8397–8462):** `.mca-overview-card`, `.mca-overview-card.overview-gold`, `.mca-overview-card.overview-cyan`, `.mca-overview-icon`, `.mca-overview-label`, `.mca-overview-value`. Used on [about-mca.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/about-mca.php) and placement KPIs on [pccoe-mca-training-and-placement.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/pccoe-mca-training-and-placement.php).
- **ENTC-Style Faculty Profile Cards (`assets/css/style.css` lines 8465–8584; [faculty.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/faculty.php)):** `.faculty-card`, `.faculty-card.dropdown-open`, `.faculty-avatar-wrap`, `.faculty-avatar-img`, `.faculty-name`, `.faculty-designation`, `.faculty-degree`, `.faculty-tags`, `.faculty-tag`, `.faculty-actions`, `.faculty-btn.primary`, `.faculty-btn.outline` with live search & role pill filtering.
- **Layout & Tab Safety Rules (`assets/css/style.css` lines 8371–8394):** `.page-article, .main-content-stream { min-width: 0; }` prevents wide tables from pushing columns, while `.mca-tabs .nav-item { height: auto !important; display: inline-flex; }` + `.tab-content { z-index: 1; }` prevents wrapped tabs from overlapping content below on desktop (`student-development.php`, `research.php`, `syllabus.php`).
- **Mayur Reference Shell Alignment ([spotlight.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/partials/spotlight.php), [header.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/partials/header.php), [footer.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/partials/footer.php)):** Extracted shared Spotlight ticker partial loaded beneath navbar across all pages, updated `.college-name` / `.dept-title-text` responsive hierarchy, set bold `.nav-link-btn` (`font-weight: 700` / `800`), added Mayur breadcrumb markup (`.breadcrumb-sep`, `.breadcrumb-current`), added subtle `.sidebar-card` elevation shadow, and adopted Mayur's 4-column footer + `.footer-useful-links` strip.

---

## 9. Collapsible Program Outcome Cards & PHP Contact Form
- **Collapsible PO Cards (`assets/js/main.js` lines 627–663):** `.collapsible-card` with `.collapsible-trigger`, `#expandAllBtn`, and `#collapseAllBtn` toggles used on [vision-mission-peo.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/vision-mission-peo.php) for the 12 MCA Programme Outcomes (POs).
- **PHP Contact Form Handler ([contact-us.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/contact-us.php) & `assets/js/main.js` lines 668–689):** Server-side CSRF protection, field validation, and `mail('mcadept@pccoepune.org', ...)` dispatch inside [contact-us.php](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/contact-us.php) with `data-php-submit="true"` opt-out on `initContactForm()` and feedback rendered inside `#contact-status`.
- **Bootstrap Button Safety Helpers (`assets/css/style.css` lines 7636–7662):** `.btn`, `.btn-close`, `.btn-close-white` and responsive desktop navbar fit (`@media (min-width: 993px) and (max-width: 1320px)` on `.nav-link-btn`) ensuring all 8 MCA top-level menu items fit cleanly on laptop viewports without wrapping.
