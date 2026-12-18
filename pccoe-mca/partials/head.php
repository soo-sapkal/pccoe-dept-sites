<?php
/**
 * Shared <head> partial for PCCOE Department of MCA pages.
 *
 * Expected optional variables before including this file:
 *   $pageTitle       (string) Page <title>
 *   $pageDescription (string) Meta description
 *   $pageKeywords    (string) Meta keywords
 *   $pageAuthor      (string) Meta author
 *   $ogUrl           (string) Canonical/Open Graph URL
 *   $ogTitle         (string) Open Graph title (defaults to $pageTitle)
 *   $ogDescription   (string) Open Graph description (defaults to $pageDescription)
 *   $ogImage         (string) Open Graph image URL
 *   $extraHead       (string) Optional page-specific <script>/<link>/<style> tags
 */
$pageTitle = $pageTitle ?? 'Department of MCA | PCCOE Pune';
$pageDescription = $pageDescription ?? '';
$pageKeywords = $pageKeywords ?? '';
$pageAuthor = $pageAuthor ?? 'Pimpri Chinchwad College of Engineering - Department of MCA';
$ogUrl = $ogUrl ?? '';
$ogImage = $ogImage ?? 'https://mca.pccoepune.com/assets/img/pccoe-logo-new.png';
?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="view-transition" content="same-origin">

  <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
<?php if ($pageDescription !== ''): ?>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if ($pageKeywords !== ''): ?>
  <meta name="keywords" content="<?php echo htmlspecialchars($pageKeywords, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
  <meta name="author" content="<?php echo htmlspecialchars($pageAuthor, ENT_QUOTES, 'UTF-8'); ?>">
  <meta name="theme-color" content="#035a91">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
<?php if ($ogUrl !== ''): ?>
  <meta property="og:url" content="<?php echo htmlspecialchars($ogUrl, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
  <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle ?? $pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
<?php if (!empty($ogDescription ?? $pageDescription)): ?>
  <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription ?? $pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if ($ogImage !== ''): ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>

  <!-- Favicons -->
  <link href="https://mca.pccoepune.com/assets/img/favicon.png" rel="icon">

  <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Core Design System Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css?v=20261218-mayur">
<?php if (!empty($extraHead)): ?>
  <?php echo $extraHead . "\n"; ?>
<?php endif; ?>

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-NCCK4V72EF"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'G-NCCK4V72EF');
  </script>
</head>
