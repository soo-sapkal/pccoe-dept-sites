# PHP Migration Guide (`revamped-site/` -> PHP Website)

All 28 pages in `revamped-site/` are built as clean static HTML5 + Bootstrap 5.3.3 pages with explicit PHP include boundaries so converting to a `.php` site requires zero layout rewriting.

## 1. Included Partials
- `partials/header.html` -> convert to `partials/header.php`
- `partials/footer.html` -> convert to `partials/footer.php`
- `partials/sidebar.html` -> convert to `partials/sidebar.php`

## 2. How to Convert Any Page to `.php`
1. Rename `*.html` to `*.php`.
2. Replace everything between `<!-- PHP_INCLUDE_START: partials/header.php -->` and `<!-- PHP_INCLUDE_END: partials/header.php -->` with:
   ```php
   <?php include __DIR__ . '/partials/header.php'; ?>
   ```
3. Replace everything between `<!-- PHP_INCLUDE_START: partials/sidebar.php -->` and `<!-- PHP_INCLUDE_END: partials/sidebar.php -->` with:
   ```php
   <?php include __DIR__ . '/partials/sidebar.php'; ?>
   ```
4. Replace everything between `<!-- PHP_INCLUDE_START: partials/footer.php -->` and `<!-- PHP_INCLUDE_END: partials/footer.php -->` with:
   ```php
   <?php include __DIR__ . '/partials/footer.php'; ?>
   ```
5. Update `.html` internal hrefs to `.php` (or keep URL rewrite rules in `.htaccess`).

## 3. Contact Form (`contact.html` -> `contact.php`)
In the static HTML preview, submitting `#entcContactForm` displays a client-side confirmation notice (no backend server is running in static HTML). All form inputs preserve the original PHP field names (`name`, `email`, `subject`, `phone`, `message`, `send`) and `method="post"`.

When converting `contact.html` to `contact.php`, remove the inline `onsubmit="event.preventDefault()..."` handler and insert this PHP mail handler at the top of `contact.php` (before `<!DOCTYPE html>`):

```php
<?php
$contactStatus = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject'] ?? 'E&TC Website Inquiry'));
    $phone   = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if ($name && $email && $message) {
        $to      = 'hod.entc@pccoepune.org';
        $headers = "From: {$email}\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $body    = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}\n";
        if (mail($to, "[PCCOE E&TC Contact] {$subject}", $body, $headers)) {
            $contactStatus = 'success';
        } else {
            $contactStatus = 'error';
        }
    }
}
?>
```
(In production hosting, you can swap `mail()` for PHPMailer / SMTP credentials used by your server.)

## 4. Active-State Helper
`assets/js/main.js` (`initActiveNav()`) automatically marks both the top navbar link and the sidebar accordion group/link as active on page load using `window.location.pathname`.


## 4. Client-Side Routing, 404 Handler & Contact Form Migration
- **`assets/js/main.js` Routing Update:** When converting `.html` pages to `.php`, update the `.html` links in `ENTC_PAGES_INDEX` and adjust `initActiveNav()` path matching (`index.php` / `*.php`) inside `assets/js/main.js` so quick-search results and active nav highlighting target the `.php` routes.
- **Custom 404 Error Page:** Configure Apache `.htaccess` with `ErrorDocument 404 /404.php` pointing to the converted `404.html` template.
- **Contact Form Security (`contact.html` -> `contact.php`):** Replace the static demo submit handler with a server-side PHP `POST` handler backed by CSRF token validation, a hidden honeypot field, server-side regex validation, and SMTP mail delivery (or embed the official PCET Zoho Admission Enquiry URL directly where appropriate).
