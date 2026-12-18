<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Ph.D. Coordinator Desk - Dr. Dipti Khurge | PCCOE';
$pageDescription = 'Coordinator Desk and Doctoral Research Programme highlights from Dr. Dipti Khurge, Ph.D. Coordinator at PCCOE E&TC Research Centre.';
$pageKeywords    = 'PhD Coordinator, Dr. Dipti Khurge, PCCOE E&TC Research Centre';
$sidebarSection  = 'phd';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="phd-entc.php">Ph.D. Research Centre</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Coordinator Desk</span></nav>
<h1 class="page-title">Ph.D. Coordinator Desk</h1>
<p class="page-subtitle">Leadership &amp; Doctoral Research Ecosystem at PCCOE E&amp;TC Research Centre</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-user-tie"></i> Coordinator Desk</h2>
</div>
<div class="row g-4 align-items-start">
  <div class="col-lg-4">
    <article class="faculty-card">
      <div class="faculty-avatar-wrap">
        <img alt="Dr. Dipti Khurge" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/drkhurge.webp"/>
      </div>
      <span class="badge bg-warning text-dark fw-bold mb-2">Ph.D. Coordinator</span>
      <h3 class="faculty-name h5">Dr. Dipti Khurge</h3>
      <div class="faculty-designation">E&amp;TC Research Centre, PCCoE</div>
      <div class="small text-secondary text-start mt-2">
        <p class="mb-1"><strong>Qualification:</strong> PhD (Electronics Engg RTMNU Nagpur)</p>
        <p class="mb-1"><strong>Experience:</strong> 18+ years</p>
        <p class="mb-1"><strong>Research Domain:</strong> VLSI Design, FPGA based System Design</p>
        <p class="mb-1"><strong>Contact:</strong> +91-8411045575</p>
        <p class="mb-0 text-break"><strong>Email:</strong> dipti.khurge@pccoepune.org</p>
      </div>
      <a class="faculty-btn primary mt-3" href="mailto:dipti.khurge@pccoepune.org"><i class="fa-solid fa-envelope"></i> Contact Coordinator</a>
    </article>
  </div>
  <div class="col-lg-8">
    <h3 class="h5 fw-bold mb-3" style="color: var(--pccoe-navy);">Ph.D. Research at the Department of E&amp;TC Engineering</h3>
    <div class="d-flex flex-column gap-3 text-secondary small" style="text-align: justify;">
      <p class="mb-0">The Department of Electronics and Telecommunication Engineering at Pimpri Chinchwad College of Engineering (PCCoE) encourages motivated and research-oriented scholars to pursue advanced studies and contribute to solving complex technological challenges. Research is a fundamental component of higher education, and PCCoE actively promotes a strong research culture across its departments and centers.</p>
      <p class="mb-0">The department has a team of experienced faculty members engaged in research across emerging areas such as communication systems, signal processing, VLSI design, embedded systems, Internet of Things (IoT), artificial intelligence, and next-generation wireless technologies. Faculty members integrate research with teaching and guide scholars in developing innovative solutions for real-world engineering problems.</p>
      <p class="mb-0">The Research and Development Centre regularly conducts progress review meetings for Ph.D. scholars and funded research projects. It also provides guidance in research proposal writing, scientific publications, and patent filing. Scholars are supported in disseminating their research outcomes through high-quality journals and international conferences.</p>
      <p class="mb-0">Researchers at PCCoE have access to state-of-the-art laboratories, advanced computing facilities, specialized software tools, and digital library resources, including international research databases. The institution encourages interdisciplinary research and collaboration with industry and research organizations.</p>
    </div>

    <div class="p-3 rounded-3 border bg-light mt-4">
      <h4 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy);">Highlights of the Ph.D. Programme</h4>
      <ul class="small text-secondary mb-0 ps-3">
        <li>Experienced domain experts serving as research supervisors</li>
        <li>Dedicated research laboratories in communication, VLSI, embedded systems, and signal processing</li>
        <li>Access to modern infrastructure, advanced instruments, and software tools</li>
        <li>Opportunities to work on funded and industry-sponsored research projects</li>
        <li>Support for patent filing and technology development</li>
        <li>Opportunities to present research work at national and international conferences</li>
        <li>Publication of research articles in reputed, well-indexed, high-impact journals</li>
      </ul>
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
