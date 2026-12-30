<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Industry Institute Interaction | PCCOE';
$pageDescription = 'Industry Institute Interaction for M.Tech VLSI & Embedded Systems students at PCCOE Pune.';
$pageKeywords    = 'M.Tech Industry Interaction, PCCOE';
$sidebarSection  = 'mtech';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Industry Institute Interaction</span></nav>
<h1 class="page-title">Industry Institute Interaction</h1>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-industry"></i> Industry Institute Interaction</h2>
</div>
<div class="row g-4">
  <div class="col-md-6">
    <div class="gallery-card" data-lightbox-caption="Shubham Gujar" data-lightbox-src="assets/images/academics/mtech/industry-interaction/shubham-gujar.webp">
      <img alt="Shubham Gujar" class="img-fluid w-100 rounded border shadow-sm img-zoomable" decoding="async" loading="lazy" src="assets/images/academics/mtech/industry-interaction/shubham-gujar.webp"/>
    </div>
  </div>
  <div class="col-md-6">
    <div class="gallery-card" data-lightbox-caption="Tushar Ramesh Shekokar" data-lightbox-src="assets/images/academics/mtech/industry-interaction/tushar-ramesh-shekokar.webp">
      <img alt="Tushar Ramesh Shekokar" class="img-fluid w-100 rounded border shadow-sm img-zoomable" decoding="async" loading="lazy" src="assets/images/academics/mtech/industry-interaction/tushar-ramesh-shekokar.webp"/>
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
