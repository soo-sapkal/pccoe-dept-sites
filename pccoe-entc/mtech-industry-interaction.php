<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Industry Institute Interaction | PCCOE';
$pageDescription = 'Industry Institute Interaction and internships for M.Tech VLSI & Embedded Systems students at PCCOE Pune.';
$pageKeywords    = 'M.Tech Industry Interaction, Internships, Placements, PCCOE';
$sidebarSection  = 'mtech';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Industry Institute Interaction</span></nav>
<h1 class="page-title">Industry Institute Interaction</h1>
<p class="page-subtitle">Industry Collaborations, Internships &amp; Placements in VLSI and Embedded Systems</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-industry"></i> Industry Institute Interaction</h2>
</div>
<p class="text-secondary mb-4">M.Tech students gain strong industry exposure through sponsored internships, core semiconductor placements, and joint projects with partner organizations.</p>
<div class="row g-4">
  <div class="col-md-6">
    <div class="gallery-card" data-lightbox-caption="Shubham Gujar — Industry Interaction &amp; Placement" data-lightbox-src="assets/images/mtech/shubham-gujar.jpg">
      <img alt="Shubham Gujar" class="img-fluid w-100 rounded border shadow-sm" decoding="async" loading="lazy" src="assets/images/mtech/shubham-gujar.jpg" style="cursor: zoom-in;"/>
      <div class="gallery-caption">Shubham Gujar — M.Tech Industry Showcase</div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="gallery-card" data-lightbox-caption="Tushar Ramesh Shekokar — Industry Interaction &amp; Placement" data-lightbox-src="assets/images/mtech/tushar-ramesh-shekokar.jpg">
      <img alt="Tushar Ramesh Shekokar" class="img-fluid w-100 rounded border shadow-sm" decoding="async" loading="lazy" src="assets/images/mtech/tushar-ramesh-shekokar.jpg" style="cursor: zoom-in;"/>
      <div class="gallery-caption">Tushar Ramesh Shekokar — M.Tech Industry Showcase</div>
    </div>
  </div>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
