<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = "PG Coordinator's Desk - M.Tech E&TC | PCCOE";
$pageDescription = "Message from the M.Tech (VLSI and Embedded Systems) Coordinator at PCCOE Pune Department of E&TC Engineering.";
$pageKeywords    = 'M.Tech Coordinator, VLSI and Embedded Systems, Dr. Anjali Shrivastav, PCCOE E&TC';
$sidebarSection  = 'mtech';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">PG Coordinator's Desk</span></nav>
<h1 class="page-title">PG Coordinator's Desk</h1>
<p class="page-subtitle">Message from the M.Tech (VLSI and Embedded Systems) Program Coordinator</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-user-tie"></i> PG Coordinator's Desk</h2>
</div>
<div class="row g-4 align-items-start">
  <div class="col-lg-4">
    <article class="faculty-card">
      <div class="faculty-avatar-wrap">
        <img alt="Dr. Anjali A. Shrivastav" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/shriwastav.webp"/>
      </div>
      <span class="badge bg-warning text-dark fw-bold mb-2">M.Tech Coordinator</span>
      <h3 class="faculty-name h5">Dr. Anjali A. Shrivastav</h3>
      <div class="faculty-designation">VLSI and Embedded Systems, Department of E&amp;TC</div>
      <div class="small text-secondary mt-2 text-start">
        <p class="mb-1"><strong>Qualification:</strong> M.Tech (VLSI), Ph.D</p>
        <p class="mb-1"><strong>Experience:</strong> 15+ Years</p>
        <p class="mb-1"><strong>Contact No:</strong> 8788495353</p>
        <p class="mb-0 text-break"><strong>Email:</strong> anjali.shrivastav@pccoepune.org</p>
      </div>
      <a class="faculty-btn primary mt-3" href="mailto:anjali.shrivastav@pccoepune.org"><i class="fa-solid fa-envelope"></i> Contact Coordinator</a>
    </article>
  </div>
  <div class="col-lg-8">
    <div class="p-4 rounded-3 border bg-light-subtle h-100 d-flex flex-column gap-3 text-secondary" style="text-align: justify;">
      <p class="mb-0">Welcome to the M.Tech (VLSI and Embedded Systems) program at PCCOE! As the coordinator of this specialized program, I am dedicated to ensuring that our students receive top-tier education and hands-on training in one of the most dynamic and critical fields of technology. With over 16 years of academic and research experience, my goal is to guide students toward academic excellence and professional success.</p>
      <p class="mb-0">Our program is designed to equip students with the technical expertise, analytical skills, and innovative mindset required to solve complex challenges in the rapidly evolving world of VLSI and embedded systems. We foster an environment that encourages research, collaboration, and industry interaction to ensure that our graduates are well-prepared to excel in their careers.</p>
      <p class="mb-0">For any queries or further information about the M.Tech program, feel free to reach out to me at the contact details provided.</p>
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
