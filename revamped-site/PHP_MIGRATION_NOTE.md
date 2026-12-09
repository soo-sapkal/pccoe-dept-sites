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

## 3. Optional Active-State Helper in PHP
In `partials/header.php` and `partials/sidebar.php`, highlight the active link dynamically using:
```php
$currentPage = basename($_SERVER['PHP_SELF']);
```
Static `.html` files already mark active state via CSS class `.active` on the current page's nav/sidebar item.
