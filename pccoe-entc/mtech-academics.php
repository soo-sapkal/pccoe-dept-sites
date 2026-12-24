<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Academics & Toppers - VLSI & Embedded Systems | PCCOE';
$pageDescription = 'Program structure, curriculum features, and batch-wise toppers of M.Tech VLSI and Embedded Systems at PCCOE Pune.';
$pageKeywords    = 'M.Tech Academics, M.Tech Toppers, VLSI Embedded Curriculum, PCCOE';
$sidebarSection  = 'mtech';

$toppers = [
    ['2023-2025', 'RUTUJA V. SHENDE', '9.34'],
    ['2022-2024', 'MAHAJAN BHAGYASHREE A', '8.63'],
    ['2021-2023', 'TALEKAR MAYURI', '9.29'],
    ['2020-2022', 'NEMADE SAYALI', '9.86'],
    ['2019-2021', 'MRUNAL PATIL', '9.12'],
    ['2018-2020', 'MANISHA MISHRA', '8.8'],
    ['2017-2019', 'NIRMAL SUNIL B', '8.57'],
    ['2016-2018', 'NAMRATA V NARWADE', '9.16'],
    ['2015-2017', 'NEELAM AGRAWAL', '9.16'],
    ['2014-2016', 'LAKADE SUPRIYA NAVANATH', '9.16'],
    ['2013-2015', 'MOHOMMAD SHAKIL', '9.03'],
    ['2012-2014', 'KARPE MAYURI SNEKHAR', '8.17'],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Academics</span></nav>
<h1 class="page-title">M.Tech Academics</h1>
<p class="page-subtitle">Program Structure, Key Features of the M.Tech Curriculum, and Batch-Wise Toppers</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-graduation-cap"></i> Academic Structure &amp; Curriculum</h2>
</div>
<p class="text-secondary" style="text-align: justify;">The M.Tech in VLSI and Embedded Systems at Pimpri Chinchwad College of Engineering (PCCOE) offers a comprehensive and rigorous academic curriculum designed to produce highly skilled professionals who can excel in the fast-growing fields of semiconductor design, embedded systems, and electronics innovation. The program’s academic structure is aimed at providing both theoretical foundations and practical experience, making students industry-ready and research-oriented.</p>

<div class="row g-4 mt-1">
  <div class="col-md-5">
    <div class="p-3 rounded-3 border bg-light h-100">
      <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Program Structure</h3>
      <ul class="small text-secondary mb-0 ps-3">
        <li class="mb-2"><strong>Duration:</strong> 2 years (4 semesters)</li>
        <li><strong>Credits:</strong> The program follows a credit-based system, with a balanced mix of core subjects, electives, laboratory work, and research projects.</li>
      </ul>
    </div>
  </div>
  <div class="col-md-7">
    <div class="p-3 rounded-3 border bg-light h-100">
      <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Key Features of the M.Tech Curriculum</h3>
      <ul class="small text-secondary mb-0 ps-3">
        <li class="mb-1"><strong>Flexible Learning:</strong> Students can choose MOOCs, audit courses, and electives based on their interests and career goals.</li>
        <li class="mb-1"><strong>Specialization Options:</strong> A variety of electives allow students to gain depth in their domain and explore interdisciplinary areas.</li>
        <li class="mb-1"><strong>Industry Exposure:</strong> Internship opportunities help students connect classroom learning with practical industry experience.</li>
        <li><strong>Skill Development:</strong> The curriculum also includes courses aimed at improving communication and professional skills.</li>
      </ul>
    </div>
  </div>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-award"></i> Batch-wise Toppers</h2>
</div>
<p class="text-secondary small">The M.Tech programme in VLSI and Embedded Systems at Pimpri Chinchwad College of Engineering (PCCOE) has consistently produced outstanding graduates who have demonstrated academic excellence and strong technical capability.</p>

<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table"><caption class="visually-hidden">M.Tech Batch-wise Toppers (Batch, Name of the Student, CGPA)</caption>
<thead><tr><th>Batch</th><th>Name of the Student</th><th>CGPA</th></tr></thead>
<tbody>
<?php foreach ($toppers as [$batch, $student, $cgpa]): ?>
  <tr><td class="fw-semibold text-nowrap"><?= e($batch) ?></td><td><?= e($student) ?></td><td><span class="agpa-pill top-rank"><?= e($cgpa) ?></span></td></tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<div class="row g-4">
  <div class="col-md-6">
    <article class="faculty-card h-100">
      <div class="faculty-avatar-wrap">
        <img alt="Rutuja V. Shende" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/rutuja-shende.webp"/>
      </div>
      <h3 class="faculty-name">RUTUJA V. SHENDE</h3>
      <div class="faculty-designation">Topper — Batch 2023-2025</div>
      <p class="small text-secondary mb-0 mt-1">Currently working as PCB Designer in Emerson</p>
    </article>
  </div>
  <div class="col-md-6">
    <article class="faculty-card h-100">
      <div class="faculty-avatar-wrap">
        <img alt="Bhagyashri Mahajan" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/bhagyashri-mahajan.webp"/>
      </div>
      <h3 class="faculty-name">BHAGYASHRI MAHAJAN</h3>
      <div class="faculty-designation">Topper — Batch 2022-2024</div>
      <p class="small text-secondary mb-0 mt-1">Currently working as Hardware Design Engineer @ Emerson Innovation Center</p>
    </article>
  </div>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
