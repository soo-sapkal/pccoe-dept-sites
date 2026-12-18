# PHP Architecture & Implementation Guide — PCCOE Department of MCA Portal

> All **17 sitemap pages** and **5 shared partials** in `d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/` are native PHP (`*.php`) files ready for direct deployment on PHP 8+.

---

## 1. Shared PHP Partial Layout (`partials/`)
Each root `.php` page sets per-page metadata variables and includes the shared modular partials via `__DIR__ . '/partials/...'`:

```php
<?php
$pageTitle = 'About MCA Department – PCCOE Pune | Vision & Faculty';
$pageDescription = '...';
$pageKeywords = '...';
$ogUrl = 'https://mca.pccoepune.com/about-mca.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>
  <!-- Page banner & content with <?php include __DIR__ . '/partials/sidebar.php'; ?> -->
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
```

### Partial Roles
- `partials/head.php`: Centralized `<head>` rendering `$pageTitle`, `$pageDescription`, `$pageKeywords`, `$pageAuthor`, `$ogUrl`, `$ogTitle`, `$ogDescription`, `$ogImage`, `$extraHead`, fonts, Font Awesome `6.5.1`, Bootstrap `5.3.3` CSS, `assets/css/style.css?v=20261218-mayur`, and Google Analytics (`G-NCCK4V72EF`).
- `partials/header.php`: Top utility bar, brand identity & accreditation strip, 8-branch sticky sitemap navigation bar (with server-side `$mcaIsActive` highlighting + mobile drawer `#mobileNavDrawer`), and `<?php require __DIR__ . '/spotlight.php'; ?>`.
- `partials/spotlight.php`: Shared MCA Spotlight breaking updates ticker rendered below the navigation bar across all pages.
- `partials/sidebar.php`: Full-sitemap accordion sidebar (with server-side `open active` expansion via `$mcaSideActive`), Quick Links, Announcements, and MCA Helpdesk.
- `partials/footer.php`: Mayur-aligned 4-column footer (`GET IN TOUCH`, `Important Links`, `Quick Links`, `LOCATION` map iframe + visitor counter `page=7913467` & social links), `.footer-useful-links` strip, legal strip, `#lightboxModal`, `#backToTop`, Bootstrap `5.3.3` JS Bundle, and `assets/js/main.js?v=20261218-mayur`.

---

## 2. Converted Pages (`*.php`)
- `index.php`, `about-mca.php`, `vision-mission-peo.php`, `governance.php`, `faculty.php`, `academics.php`, `learning-resources.php`, `research.php`, `student-development.php`, `notices.php`, `pma-student-chapter.php`, `syllabus.php`, `event-calendar.php`, `pccoe-mca-training-and-placement.php`, `alumni.php`, `admission.php`, `contact-us.php`.
- Page-specific inline `<script>` helpers are preserved cleanly after `include __DIR__ . '/partials/footer.php';` on `faculty.php`, `notices.php`, and `student-development.php`.

---

## 3. Active Route Highlighting & Search Index
- Both PHP partials (`header.php` & `sidebar.php`) and `assets/js/main.js` (`initActiveNavAndSidebar()` & `MCA_PAGES_INDEX`) use `.php` routes cleanly.
- `normalizeRouteName()` normalizes `/`, `./`, and any `.html` requests cleanly to `.php`.

---

## 4. Contact Form Server-Side Handling (`contact-us.php`)
- `contact-us.php` starts a PHP session for CSRF token verification (`$_SESSION['mca_contact_csrf']`), validates `name`, `email` (`FILTER_VALIDATE_EMAIL`), `subject` (min length 4), and `message` on HTTP `POST`, preserves field values on validation error, dispatches mail to `mcadept@pccoepune.org`, rotates the CSRF token, and outputs a Bootstrap status alert inside `#contact-status`.
- `data-php-submit="true"` on `<form id="contact-form">` disables client-side static form interception in `assets/js/main.js`.
- For production environments using authenticated SMTP relays (e.g., PHPMailer/SMTP), replace the `@mail(...)` call at lines 36–43 of `contact-us.php` with your SMTP mailer credentials.

---

## 5. Media & Asset Routing
- Media images, student photos, recruiter logos, PDFs, and legacy non-sitemap links (such as `infrastructure.php` and `newsandmedia.php`) reference `https://mca.pccoepune.com/`.
- Historical commented-out source blocks remain preserved cleanly inside HTML comments (`<!-- PRESERVED SOURCE COMMENT ... -->`).
