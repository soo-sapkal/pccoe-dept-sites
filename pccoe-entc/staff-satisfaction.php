<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Staff Satisfaction Index PCCOE Pune | Feedback & Quality';
$pageDescription = 'Staff Satisfaction Index 2024-25 report for Department of E&TC Engineering, PCCOE Pune.';
$pageKeywords    = 'Staff Satisfaction Index, PCCOE E&TC';
$sidebarSection  = 'people';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span>People</span> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Staff Satisfaction</span></nav>
<h1 class="page-title">Staff Satisfaction Index</h1>
<p class="page-subtitle">Annual Staff Satisfaction Index survey and feedback analysis for continuous quality improvement</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chart-pie"></i> Staff Satisfaction Index 2024-25</h2>
</div>
<div class="text-center p-3 bg-light rounded-3 border">
<img alt="Staff Satisfaction Index 2024-25" class="img-fluid rounded shadow-sm img-zoomable" data-lightbox-caption="Staff Satisfaction Index 2024-25" data-lightbox-src="assets/images/people/staff-satisfaction/staff-satisfaction-index-2024-25.webp" decoding="async" loading="lazy" src="assets/images/people/staff-satisfaction/staff-satisfaction-index-2024-25.webp"/>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
