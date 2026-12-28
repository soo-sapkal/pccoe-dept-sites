<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Ph.D. Research Coursework Details | PCCOE';
$pageDescription = 'Academic Calendar and Lecture Plan for Research Methodology Coursework for Ph.D. E&TC scholars at PCCOE Pune.';
$pageKeywords    = 'Ph.D. Coursework, Research Methodology, Academic Calendar, Lecture Plan, PCCOE';
$sidebarSection  = 'phd';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="phd-entc.php">Ph.D. Research Centre</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Coursework Details</span></nav>
<h1 class="page-title">Research Coursework Details</h1>
<p class="page-subtitle">Essential Academic Calendar &amp; Research Methodology Lecture Plan Documents for Ph.D. Scholars</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-book-open"></i> Research Coursework Details</h2>
</div>
<p class="text-secondary mb-4">Access and download the essential documents for the Ph.D. Research Coursework below:</p>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
  <div class="col">
              <a aria-label="Open PDF: Academic Calendar of Course Work" class="pdf-card h-100 pdf-download-card pdf-compact-card" href="assets/pdf/Academic_calendar_coursework.pdf" rel="noopener noreferrer" target="_blank">
    <div class="pdf-card h-100-left">
      <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
      <div class="pdf-info">
        <span class="pdf-title">Academic Calendar of Course Work</span>
        <span class="pdf-meta">Ph.D. Coursework Document (PDF)</span>
      </div>
    </div>
    <span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
  </a>
            </div>
  <div class="col">
              <a aria-label="Open PDF: Lecture Plan for Research Course work" class="pdf-card h-100 pdf-download-card pdf-compact-card" href="assets/pdf/Lecture%20plan%20RM.pdf" rel="noopener noreferrer" target="_blank">
    <div class="pdf-card h-100-left">
      <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
      <div class="pdf-info">
        <span class="pdf-title">Lecture Plan for Research Course work</span>
        <span class="pdf-meta">Ph.D. Coursework Document (PDF)</span>
      </div>
    </div>
    <span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
  </a>
            </div>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
