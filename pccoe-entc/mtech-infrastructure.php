<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Infrastructure & Research Facilities | PCCOE';
$pageDescription = 'Dedicated laboratories, FPGA platforms, EDA licenses, and PG infrastructure for M.Tech VLSI & Embedded Systems at PCCOE.';
$pageKeywords    = 'M.Tech Infrastructure, FPGA Lab, ZedBoard, Spartan 6, Virtex 5, PCCOE';
$sidebarSection  = 'mtech';

$infraFacilities = [
    'Branded systems with high end configurations, LaserJet Printers, Scanners, and LCDs.',
    'Lab equipped with major equipment and licensed EDA software.',
    'Lab facility accessible from 9:00 AM to 8:00 PM.',
    'Well-equipped classrooms with all teaching aids.',
    'Central Library enriched with all required books along with journals and magazines.',
    'Digital Library — NPTEL videos for teaching &amp; learning.',
    'Online subscription of IEEE, Science Direct, ACM, etc.',
    'Book bank facility for students.',
    'Training &amp; placement activities especially for PG students.',
    'Hostel facility on campus.',
];

$researchBoards = [
    ['assets/images/academics/mtech/infrastructure/arm9-dev-board.webp', 'ARM9 Development Board'],
    ['assets/images/academics/mtech/infrastructure/zedboard.webp', 'ZedBoard (Zynq-7000 ARM/FPGA SoC)'],
    ['assets/images/academics/mtech/infrastructure/Atlys%20spartan%206.webp', 'Atlys Spartan-6 FPGA Board'],
    ['assets/images/academics/mtech/infrastructure/NEXYS3.webp', 'Nexys 3 Spartan-6 FPGA Board'],
    ['assets/images/academics/mtech/infrastructure/vertex5.webp', 'Virtex-5 FPGA Development Platform'],
    ['assets/images/academics/mtech/infrastructure/XESYS2%20Board.webp', 'Xesys / FPGA Experimental Board'],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Infrastructure &amp; Facilities</span></nav>
<h1 class="page-title">Infrastructure and Facilities — M.Tech</h1>
<p class="page-subtitle">Postgraduate Laboratories, Licensed EDA Software, FPGA Platforms &amp; Research Hardware</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-building"></i> Infrastructure And Facilities</h2>
</div>
<div class="row g-4 align-items-start">
  <div class="col-lg-6">
    <ul class="small text-secondary mb-0 ps-3 d-flex flex-column gap-2">
      <?php foreach ($infraFacilities as $item): ?><li><?= $item ?></li><?php endforeach; ?>
    </ul>
  </div>
  <div class="col-lg-6">
    <div class="row g-3">
      <div class="col-12 col-sm-6 col-lg-12">
        <div class="gallery-card" data-lightbox-caption="M.Tech PG Laboratory Facility (1)" data-lightbox-src="assets/images/academics/mtech/infrastructure/infra3.webp">
          <img alt="M.Tech Lab Facility 1" class="gallery-thumb" decoding="async" loading="lazy" src="assets/images/academics/mtech/infrastructure/infra3.webp"/>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-lg-12">
        <div class="gallery-card" data-lightbox-caption="M.Tech PG Laboratory Facility (2)" data-lightbox-src="assets/images/academics/mtech/infrastructure/infra4.webp">
          <img alt="M.Tech Lab Facility 2" class="gallery-thumb" decoding="async" loading="lazy" src="assets/images/academics/mtech/infrastructure/infra4.webp"/>
        </div>
      </div>
    </div>
  </div>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-microscope"></i> Research Facilities &amp; Hardware Boards</h2>
</div>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
<?php foreach ($researchBoards as [$src, $label]): ?>
  <div class="col">
    <div class="gallery-card h-100" data-lightbox-caption="<?= e($label) ?>" data-lightbox-src="<?= e($src) ?>">
      <img alt="<?= e($label) ?>" class="img-fluid w-100 p-2 bg-white" decoding="async" loading="lazy" src="<?= e($src) ?>" style="cursor: zoom-in; object-fit: contain; max-height: 200px;"/>
      <div class="gallery-caption"><?= e($label) ?></div>
    </div>
  </div>
<?php endforeach; ?>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
