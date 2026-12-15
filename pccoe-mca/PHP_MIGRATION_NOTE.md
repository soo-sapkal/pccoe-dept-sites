# PHP Migration Guide — PCCOE Department of MCA Portal

> Handover instructions for converting the static HTML5 + Bootstrap 5.3.3 prototype into a dynamic PHP application (`*.php`) with shared partials (`partials/*.php`).

---

## 1. Architecture Overview
Every generated page in `d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/` is self-contained for direct local browser preview (`file://` or `http://localhost`) while wrapping the shared shell regions inside explicit PHP migration delimiters:

```html
<!-- PHP_INCLUDE_START: partials/header.php -->
...
<!-- PHP_INCLUDE_END: partials/header.php -->

<!-- PHP_INCLUDE_START: partials/sidebar.php -->
...
<!-- PHP_INCLUDE_END: partials/sidebar.php -->

<!-- PHP_INCLUDE_START: partials/footer.php -->
...
<!-- PHP_INCLUDE_END: partials/footer.php -->
```

**Included Pages Using Shared Partials:**
- `partials/header.php`, `partials/sidebar.php` & `partials/footer.php`: Included across all **17 sitemap pages** (`index.html`, `about-mca.html`, `vision-mission-peo.html`, `governance.html`, `faculty.html`, `academics.html`, `learning-resources.html`, `research.html`, `student-development.html`, `notices.html`, `pma-student-chapter.html`, `syllabus.html`, `event-calendar.html`, `pccoe-mca-training-and-placement.html`, `alumni.html`, `admission.html`, `contact-us.html`).

---

## 2. Step-by-Step PHP Conversion

### Step 1: Convert Partials to PHP
1. Rename or copy the three HTML partials in `partials/` to PHP:
   - `partials/header.html` -> `partials/header.php`
   - `partials/sidebar.html` -> `partials/sidebar.php`
   - `partials/footer.html` -> `partials/footer.php`
2. Inside `partials/header.php`, replace the static `<title>`, `<meta name="description">`, and `<meta name="keywords">` values at the top of `<head>` (or inject before `header.php`) with PHP variables:
   ```php
   <title><?php echo htmlspecialchars($pageTitle ?? 'Department of MCA | PCCOE Pune'); ?></title>
   <meta name="description" content="<?php echo htmlspecialchars($pageDescription ?? 'PCCOE MCA Department, Nigdi, Pune'); ?>">
   <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords ?? 'PCCOE MCA Pune'); ?>">
   ```
3. Update internal `.html` navigation links in `partials/header.php`, `partials/sidebar.php`, `partials/footer.php`, `assets/js/main.js` (`MCA_PAGES_INDEX`), and page bodies to `.php` **if** your PHP routes end in `.php` (note: `normalizeRouteName()` in `assets/js/main.js` already normalizes routes consistently; update `.html` references cleanly across links or configure URL rewrite rules in `.htaccess` so both `.html` and `.php` resolve seamlessly!).

### Step 2: Convert Each Page (`*.html` -> `*.php`)
On each page:
1. Rename `<page>.html` to `<page>.php` (for example, `contact-us.html` -> `contactus.php` or `contact-us.php`, matching your server route table or Apache rewrite).
2. Define `$pageTitle`, `$pageDescription`, and `$pageKeywords` at the very top above the DOCTYPE / header include.
3. Replace each marker block:
   - Replace everything from `<!-- PHP_INCLUDE_START: partials/header.php -->` through `<!-- PHP_INCLUDE_END: partials/header.php -->` (keeping the `<head>` meta setup in `header.php`) with:
     ```php
     <?php include __DIR__ . '/partials/header.php'; ?>
     ```
   - Replace `<!-- PHP_INCLUDE_START: partials/sidebar.php --> ... <!-- PHP_INCLUDE_END: partials/sidebar.php -->` with:
     ```php
     <?php include __DIR__ . '/partials/sidebar.php'; ?>
     ```
   - Replace `<!-- PHP_INCLUDE_START: partials/footer.php --> ... <!-- PHP_INCLUDE_END: partials/footer.php -->` with:
     ```php
     <?php include __DIR__ . '/partials/footer.php'; ?>
     ```

### Step 3: Preserve Active Nav & Sidebar Highlighting
No server-side hardcoded `active` class hacks are required! `initActiveNavAndSidebar()` in `assets/js/main.js` inspects `window.location.pathname.split('/').pop()` at runtime and automatically highlights both the top navigation button and the corresponding sidebar accordion group & link. If converting to `.php` URLs, ensure `MCA_PAGES_INDEX` and nav `href`s match the deployed `.php` filenames (or add `.html` -> `.php` fallback normalization inside `normalizeRouteName()`).

---

## 3. Contact Form Backend Integration (`contact-us.html`)
In `contact-us.html`:
- The form has `id="contact-form"`, `action="contactus.php"`, `method="post"`, inputs named `name`, `email`, `subject`, `message`, and submit button `name="submit"`.
- On static HTML, `initContactForm()` in `assets/js/main.js` intercepts `submit` and displays a confirmation banner inside `#contact-status`.
- **When enabling live PHP server form processing (`POST`):**
  1. Add `data-php-submit="true"` to `<form id="contact-form" ...>` (lines 668–671 of `assets/js/main.js` explicitly bypass JS interception when `form.dataset.phpSubmit === 'true'`).
  2. Sanitize and process `$_POST['name']`, `$_POST['email']`, `$_POST['subject']`, and `$_POST['message']` on submit, send mail to `mcadept@pccoepune.org` via PHPMailer / SMTP, add CSRF token validation, and echo a Bootstrap alert inside `<div id="contact-status">`.

---

## 4. Media & External Asset Routing
- All department images, PDFs, student photos, recruiter logos, charts, and non-sitemap legacy departmental links (such as `infrastructure.php`, `gynotsav-2025.php`, `insperia.php`, `achievements.php`, `downloads.php`) currently resolve to `https://mca.pccoepune.com/`.
- Once deployed alongside the existing `assets/` directory on `mca.pccoepune.com`, relative `assets/...` paths can optionally be kept or pointed to `/` root-relative paths.
- Historical commented-out blocks from original pages (e.g., former staff cards, 2020-21 fee tables, archived CAP-1 2023-24 cutoff links, 2014 paper lists) remain inline as `<!-- PRESERVED SOURCE COMMENT ... -->` blocks for effortless restoration when needed.
