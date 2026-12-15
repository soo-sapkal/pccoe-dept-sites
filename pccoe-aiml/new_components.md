# New Components Registry (`new_components.md`)

All visual tokens, cards, navbar geometry, faculty directory layout, and base styles originate from `D:\INTERNSHIP\PCCOE-Computer-Dept\Computer Engineering`. Every component introduced beyond that baseline codebase is cataloged below with its purpose, implementation files, CSS/JS APIs, and exact page locations.

---

## 1. Full-Sitemap Accordion Sidebar & Active Route Highlighter
- **What it does:** Renders the complete 9-category department navigation tree inside `<aside class="sidebar-wrapper">` while replacing static flat sidebars. Automatically detects the active HTML/PHP route (`window.location.pathname`), marks the active link (`aria-current="page"`), and expands its parent accordion group (`open active`). Supports accessible expand/collapse toggles and keyboard/screen-reader `aria-expanded` state sync.
- **Where it is defined:**
  - Markup: [partials/sidebar.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/sidebar.html) (`<!-- PHP_INCLUDE_START: partials/sidebar.php -->` inlined into pages for `file://`/HTTP preview and PHP readiness)
  - Styles: [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css) (`.sitemap-sidebar-card`, `.sitemap-accordion`, `.sitemap-group`, `.sitemap-direct-link`, `.sitemap-group-btn`, `.sitemap-sublist`, `.sitemap-sublink`, High Contrast `.contrast-high` overrides)
  - Logic: `initActiveNavAndSidebar()` in [assets/js/main.js](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/js/main.js)
- **Where it is used:** All 37 main portal pages (`index.html` through `contact.html`, every root page except standalone `ai-ml-pioneer-summit/index.html`).

---

## 2. Accessible Important Links Sidebar Feed & Video Card List
- **What it does:** Replaces deprecated HTML `<marquee>` tags with an accessible vertical card list featuring external-link indicators, hover micro-motion, and keyboard focusability, paired with a multi-item responsive 16:9 Google Drive video embed feed (`ARTIMAS 2024` & `ARTIMAS 2023`, plus preserved commented `ACM PCL 2.0`).
- **Where it is defined:**
  - Markup: [partials/sidebar.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/sidebar.html) and modular [partials/video-card.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/video-card.html)
  - Styles: [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css) (`.important-links-feed`, `.important-link-item`, `.aiml-video-item`, `.aiml-video-link`)
- **Where it is used:** All 37 main portal pages.

---

## 3. Searchable & Filterable Data Tables Toolbar (`data-table-filter`)
- **What it does:** Adds live client-side keyword search, live row-count indicators (`Showing X of Y`), empty-state alerts, and responsive `.syllabus-batch-table-wrap` wrappers across large academic, publication, patent, project, internship, and student achievement tables without reloading the page.
- **Where it is defined:**
  - Styles: [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css) (`.aiml-table-toolbar`, `.aiml-table-search`, `.table-count-pill`, `.pdf-pill-btn`, `.aiml-year-badge`)
  - Logic: `initTableFilters()` in [assets/js/main.js](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/js/main.js) using `[data-table-filter]`, `[data-table-count]`, and `[data-table-empty]`
- **Where it is used:**
  - [about-department.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/about-department.html)
  - [board-of-studies.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/board-of-studies.html)
  - [syllabus.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/syllabus.html)
  - [book-publication.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/book-publication.html)
  - [intellectual-property-rights.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/intellectual-property-rights.html)
  - [consultancy-sponsored-projects.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/consultancy-sponsored-projects.html)
  - [internships.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/internships.html)
  - [student-achievement.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/student-achievement.html)

---

## 4. Interactive Photo Gallery Grid & Lightbox Modal (`#lightboxModal`)
- **What it does:** Presents event, lab, industrial visit, training, chart, and student activity images in responsive CSS Grid gallery cards (`.aiml-gallery-grid`, `.aiml-gallery-card`) with hover zoom. Clicking any card or `[data-lightbox-src]` image opens a full-resolution Bootstrap 5 modal preview (`#lightboxModal`) showing the image and descriptive caption.
- **Where it is defined:**
  - Modal markup: [partials/footer.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/footer.html) (`#lightboxModal`, `#lightboxImage`, `#lightboxCaption`)
  - Styles: [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css) (`.aiml-gallery-grid`, `.aiml-gallery-card`, `.aiml-gallery-thumb`, `.aiml-gallery-zoom`, `.aiml-gallery-caption`, `.aiml-gallery-card > figcaption`)
  - Logic: `initLightbox()` in [assets/js/main.js](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/js/main.js)
- **Where it is used:**
  - [academic-results.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/academic-results.html)
  - [co-teaching-programs-with-industry.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/co-teaching-programs-with-industry.html)
  - [research-paper-publication.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/research-paper-publication.html)
  - [intellectual-property-rights.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/intellectual-property-rights.html)
  - [specialized-labs.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/specialized-labs.html)
  - [aimsa.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/aimsa.html)
  - [geeksforgeeks-campus-body.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/geeksforgeeks-campus-body.html)
  - [abhyudaya-e-cell.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/abhyudaya-e-cell.html)
  - [student-activities.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/student-activities.html)
  - [student-achievement.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/student-achievement.html)
  - [international-neural-network-society.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/international-neural-network-society.html)
  - [aaai-student-chapter.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/aaai-student-chapter.html)
  - [ieee-cs-chapter.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/ieee-cs-chapter.html)
  - [ieee-cis-chapter.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/ieee-cis-chapter.html)
  - [industrial-visits.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/industrial-visits.html)
  - [industry-training.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/industry-training.html)
  - [placement.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/placement.html)
  - [student-satisfaction-index.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/student-satisfaction-index.html)

---

## 5. Interactive Tabbed Content Switcher (`.aiml-tabs`)
- **What it does:** Styles Bootstrap 5 `nav-pills` tabs as rounded pill controls for switching between multi-year student datasets inside a single `.content-card`.
- **Where it is defined:**
  - Styles: [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css) (`.aiml-tabs`, `.aiml-tabs .nav-link`)
- **Where it is used:**
  - [internships.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/internships.html) (Batch 2027, Batch 2026, Batch 2025 internship data tables)

---

## 6. Global Quick-Search Modal (`#searchModal`, `Ctrl+K`)
- **What it does:** Provides instant site-wide navigation across all 38 department pages indexed by title, sitemap category, and topic keywords via a navbar search trigger button (`.trigger-search-modal`) or `Ctrl+K` / `Cmd+K`.
- **Where it is defined:**
  - Trigger: [partials/header.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/header.html) (`Search Portal` button)
  - Modal markup: [partials/footer.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/footer.html) (`#searchModal`, `#globalSearchInput`, `#globalSearchResults`)
  - Styles: [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css) (`.search-result-item`, `.search-result-cat`)
  - Logic: `AIML_PAGES_INDEX` and `initGlobalSearch()` in [assets/js/main.js](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/js/main.js)
- **Where it is used:** All 37 main portal pages.

---

## 7. Reusable Directory Accordion & PHP-Ready Form Helpers (`window.PCCOE_UI`, `#contact-form`)
- **What it does:**
  - `window.PCCOE_UI.bindAccordion()` and `window.PCCOE_UI.bindSearchFilter()`: Shared controller for Expand All / Collapse All buttons and live filtering in modular lists.
  - `initContactForm()`: Validates inquiry fields client-side while preserving clean form `action` POST submission when wired to a `.php` backend endpoint.
  - `.aiml-lottie-box`: Branded animated illustration container replacing loose Tailwind/Flowbite wrappers.
- **Where it is defined:** [assets/js/main.js](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/js/main.js) and [assets/css/style.css](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/assets/css/style.css)
- **Where it is used:**
  - `PCCOE_UI`: [about-department.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/about-department.html), [board-of-studies.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/board-of-studies.html)
  - `.aiml-lottie-box`: [about-department.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/about-department.html)
  - `#contact-form` / `initContactForm()`: [contact.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/contact.html)

---

## 8. PHP-Ready Partial Marker Architecture
- **What it does:** Wraps every shared navbar/header, sitemap sidebar, and footer block inside explicit comment markers (`<!-- PHP_INCLUDE_START: partials/header.php --> ... <!-- PHP_INCLUDE_END: partials/header.php -->`, plus `partials/sidebar.php` and `partials/footer.php`). Pages render immediately over `file://` or static HTTP servers during development while allowing 1-line automated conversion to `<?php include '...'; ?>` when deploying as `.php` templates.
- **Where it is defined:** [partials/header.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/header.html), [partials/sidebar.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/sidebar.html), [partials/footer.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/footer.html), and [partials/video-card.html](file:///d:/INTERNSHIP/pccoe-dept-sites/pccoe-aiml/partials/video-card.html).
- **Where it is used:** All 37 root portal `.html` files.
