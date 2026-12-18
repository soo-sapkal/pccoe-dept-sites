<?php
/**
 * Shared <head> partial for PCCOE CSE (AI & ML) pages.
 *
 * Expected optional variables before including this file:
 *   $pageTitle       (string) Page <title>
 *   $pageDescription (string) Meta description
 *   $pageKeywords    (string) Meta keywords
 *   $pageAuthor      (string) Meta author (defaults to PCCOE Department of CSE (AI & ML))
 *   $ogUrl           (string) Optional Open Graph URL (enables OG tags when set)
 *   $ogTitle         (string) Optional Open Graph title (defaults to $pageTitle)
 *   $ogDescription   (string) Optional Open Graph description (defaults to $pageDescription)
 *   $ogImage         (string) Optional Open Graph image URL
 *   $extraHead       (string) Optional page-specific <script>/<link>/<style> tags
 */
$pageTitle = $pageTitle ?? 'Department of CSE (AI & ML) | PCCOE Pune';
$pageDescription = $pageDescription ?? '';
$pageKeywords = $pageKeywords ?? '';
$pageAuthor = $pageAuthor ?? 'PCCOE Department of CSE (AI & ML)';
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

<?php if (!empty($ogUrl) || !empty($ogImage)): ?>
  <!-- Open Graph -->
  <meta property="og:type" content="website">
<?php if (!empty($ogUrl)): ?>
  <meta property="og:url" content="<?php echo htmlspecialchars($ogUrl, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
  <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle ?? $pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
<?php if (!empty($ogDescription ?? $pageDescription)): ?>
  <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription ?? $pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<?php if (!empty($ogImage)): ?>
  <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>

<?php endif; ?>
  <!-- Favicons -->
  <link rel="apple-touch-icon" sizes="180x180" href="assets/images/fav/apple-icon-180x180.png">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/images/fav/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/images/fav/favicon-16x16.png">

  <!-- Google Fonts: Outfit & Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Bootstrap 5.3.3 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Shared Design System & Component Styles -->
  <link rel="stylesheet" href="assets/css/style.css?v=20261218-rwd">

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-BSWGP8K1VK"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'G-BSWGP8K1VK');
  </script>
<?php if (!empty($extraHead)): ?>
  <?php echo $extraHead . "\n"; ?>
<?php endif; ?>
</head>
