<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'PG Student Satisfaction Index - M.Tech E&TC | PCCOE';
$pageDescription = 'Postgraduate Student Satisfaction Index (SSI) feedback report for M.Tech VLSI & Embedded Systems at PCCOE Pune.';
$pageKeywords    = 'PG SSI, M.Tech Student Satisfaction Index, PCCOE';
$sidebarSection  = 'mtech';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Student Satisfaction Index</span></nav>
<h1 class="page-title">Student Satisfaction Index (PG)</h1>
<p class="page-subtitle">Postgraduate Student Satisfaction Survey Analytics for M.Tech E&amp;TC</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chart-column"></i> Student Satisfaction Index — A.Y. 2024-25 (Sem I)</h2>
</div>
<div class="text-center">
  <img alt="M.Tech PG Student Satisfaction Index 2024-25 Sem I" class="img-fluid w-100 rounded border shadow-sm img-zoomable" data-lightbox-caption="PG Student Satisfaction Index 2024-25 (Sem I)" data-lightbox-src="assets/images/academics/mtech/student-satisfaction/SSI-PG-24-25-SEM1.webp" decoding="async" loading="lazy" src="assets/images/academics/mtech/student-satisfaction/SSI-PG-24-25-SEM1.webp"/>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
