<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'HOD Message | E&TC Dept Vision - PCCOE';
$pageDescription = 'Message from Dr. Ajit Patil, Head of Department, E&TC Engineering at PCCOE Pune.';
$pageKeywords    = 'HOD Desk, Dr. Ajit Patil, PCCOE E&TC';
$sidebarSection  = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav aria-label="Breadcrumbs" class="breadcrumbs-nav"><a href="index.php"><i class="fa-solid fa-house"></i> Home</a> <i class="fa-solid fa-chevron-right fa-2xs mx-1"></i> <a href="about.php">About us</a> <i class="fa-solid fa-chevron-right fa-2xs mx-1"></i> <span class="current-page">HOD Desk</span></nav>
<h1 class="page-title">From HOD's Desk</h1>
<p class="page-subtitle">Leadership vision and message from the Head of Department of Electronics &amp; Telecommunication Engineering</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="row g-4 align-items-start">
<div class="col-lg-4">
<article class="faculty-card">
<div class="faculty-avatar-wrap" style="width: 160px; height: 160px;">
<img alt="Dr. Ajit Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/ABP-hod-desk.webp"/>
</div>
<h2 class="faculty-name">Dr. Ajit Patil</h2>
<div class="faculty-designation">Head of Department (E&amp;TC)</div>
<div class="faculty-degree">M.E. (Power Electronics), Ph.D.</div>
<div class="faculty-tags">
<span class="faculty-tag">26+ Years Experience</span>
</div>
<div class="small text-muted mb-3"><i class="fa-solid fa-envelope me-1 text-warning"></i> ajit.patil@pccoepune.org</div>
<div class="faculty-actions">
<a class="faculty-btn primary" href="mailto:ajit.patil@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<a class="faculty-btn outline" href="https://ajitpatil.wixsite.com/portfolio" rel="noopener" target="_blank"><i class="fa-solid fa-globe"></i> Personal Website</a>
</div>
</article>
</div>
<div class="col-lg-8">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-quote-left"></i> Message from the Head of Department</h2>
</div>
<div class="d-flex flex-column gap-3 text-secondary" style="text-align: justify; line-height: 1.75;">
<p>Department of Electronics &amp; Telecommunication started with Industrial Electronics course in 1999-2000 and changed to Electronics &amp; Telecommunication in 2001-2002. The undergraduate course operates in two shifts with approved intake of 120 for Regular shift and 60 for second shift.</p>
<p>We have also started postgraduate course in VLSI and Embedded Systems with the intake of 18. The Research Center has been started from the academic year 2017-18. To ensure high standards of education for its students, the department offers excellent infrastructure and resources in the form of knowledgeable faculty, constantly upgraded well equipped and fully furnished laboratories to supplement the theory courses and a department library having a good collection of informative books.</p>
<p>Our Department has student-centric approach and aims at establishing in our students a foundation for continuing learning that is required for maintaining competency to solve new problems as they arise and groom our students as solution providers and not answer providers. The department is also taking care for the student’s professional behavior that requires adherence to the highest principles of ethical conduct.</p>
</div>
<div class="row g-3 mt-3">
<div class="col-sm-4"><div class="facility-chip-card"><div class="facility-chip-icon"><i class="fa-solid fa-calendar-check"></i></div><div><div class="fw-bold small" style="color: var(--pccoe-navy);">UG Since 1999</div><small class="text-muted">Intake: 120 + 60</small></div></div></div>
<div class="col-sm-4"><div class="facility-chip-card"><div class="facility-chip-icon"><i class="fa-solid fa-microchip"></i></div><div><div class="fw-bold small" style="color: var(--pccoe-navy);">PG Since 2012</div><small class="text-muted">VLSI &amp; ES (18)</small></div></div></div>
<div class="col-sm-4"><div class="facility-chip-card"><div class="facility-chip-icon"><i class="fa-solid fa-microscope"></i></div><div><div class="fw-bold small" style="color: var(--pccoe-navy);">Ph.D Center</div><small class="text-muted">Est. 2017-18</small></div></div></div>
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
