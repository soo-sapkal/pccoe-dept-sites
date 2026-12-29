<?php
/**
 * E&TC-referenced <head> for the standalone template (home/).
 * Loads Bootstrap 5.3.3, Font Awesome 6.5.1, Google Fonts, and home.css only.
 */
if (!function_exists('e')) {
    require_once __DIR__ . '/../pccoe-entc/includes/bootstrap.php';
}

$title       = $pageTitle ?? 'E&TC Department - PCCOE Pune';
$description = $pageDescription ?? 'Department of Electronics & Telecommunication Engineering, PCCOE Pune.';
$keywords    = $pageKeywords ?? '';
$favicon     = $pageFavicon ?? 'images/pccoe-logo.webp';
?>
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta content="same-origin" name="view-transition"/>
<title><?= e($title) ?></title>
<meta content="<?= e($description) ?>" name="description"/>
<?php if ($keywords !== ''): ?>
<meta content="<?= e($keywords) ?>" name="keywords"/>
<?php endif; ?>
<link href="<?= e($favicon) ?>" rel="shortcut icon" type="image/webp"/>
<!-- Google Fonts & Font Awesome -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link crossorigin="anonymous" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" referrerpolicy="no-referrer" rel="stylesheet"/>
<!-- Bootstrap 5.3.3 -->
<link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" rel="stylesheet"/>
<!-- Shell-Only Stylesheet (head, header, navbar, spotlight, sidebar, footer, quick-access) -->
<link href="home.css?v=<?= e(ASSET_VERSION) ?>" rel="stylesheet"/>
  <noscript>
    <style>
      .top-strip { display: block; }
      @media (max-width: 768px) {
        .top-strip :is(.top-strip-inner, .top-contact-info, .top-links) {
          flex-direction: column; align-items: flex-start; max-width: 100%;
        }
        .top-strip a { white-space: normal; overflow-wrap: anywhere; }
        .strip-divider { display: none; }
      }
      .sidebar-wrapper :is(.sitemap-sublist,.sidebar-acc-menu) { display: block; }
      .site-navigation .nav-links-wrapper { position: static; visibility: visible; height: auto; width: 100%; }
      .site-navigation .nav-container { display: block; height: auto; }
      .site-navigation .nav-list { flex-direction: column; align-items: stretch; height: auto; }
      .site-navigation .nav-item { display: block; height: auto; }
      .site-navigation .nav-item .nav-dropdown { display: block; position: static; visibility: visible; opacity: 1; pointer-events: auto; transform: none; }
      .site-navigation { position: static; height: auto; }
      .mobile-menu-toggle, .mobile-drawer-header { display: none !important; }
      .spotlight-marquee { animation: none; }
      .spotlight-ticker-viewport { overflow-x: auto; }
    </style>
  </noscript>
</head>
