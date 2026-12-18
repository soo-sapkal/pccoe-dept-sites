<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Ph.D. Research Centre - E&TC Engineering | PCCOE';
$pageDescription = 'SPPU recognition status, enrolled scholars, guides summary, and Shodhganga thesis repository link for Ph.D. E&TC Engineering at PCCOE.';
$pageKeywords    = 'Ph.D. Research Centre, SPPU Research Center, PCCOE E&TC PhD, Shodhganga';
$sidebarSection  = 'phd';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="phd-entc.php">Ph.D. Research Centre</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">E&amp;TC Engineering Ph.D.</span></nav>
<h1 class="page-title">Ph.D. Research Centre — E&amp;TC Engineering</h1>
<p class="page-subtitle">SPPU Recognition Status, Center Statistics &amp; Ph.D. Thesis Repository</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-building-columns"></i> Ph.D. Research Centre Electronics and Telecommunication Engineering</h2>
</div>
<div class="outcome-items-list mb-4">
  <div class="outcome-row"><span class="outcome-code-tag">SPPU</span><div class="outcome-desc-text">Received permission for Research Center in E&amp;TC Engineering by letter No <strong>CA/453 dated 5/06/2017</strong> and renewal by letter No. <strong>CA/1389 dated 25/08/2025</strong>.</div></div>
  <div class="outcome-row"><span class="outcome-code-tag">Coordinator</span><div class="outcome-desc-text">Research Centre Co-ordinator: <strong>Dr. Deepti S. Khurge</strong></div></div>
  <div class="outcome-row"><span class="outcome-code-tag">18</span><div class="outcome-desc-text">Scholars currently enrolled at Research Centre: <strong>18</strong></div></div>
  <div class="outcome-row"><span class="outcome-code-tag">07</span><div class="outcome-desc-text">Ph.D. Guides and Scholars at Research Centre: <strong>07</strong></div></div>
</div>

<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Current Status of PhD E&amp;TC Center</h3>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table"><caption class="visually-hidden">Current Status of PhD E&amp;TC Center (Particulars, Count)</caption>
<thead><tr><th>Particulars</th><th style="width: 140px;">Count</th></tr></thead>
<tbody>
  <tr><td>Total students admitted till date</td><td class="fw-bold">34</td></tr>
  <tr><td>No. Ph.D. research scholars completed Ph.D.</td><td class="fw-bold">15</td></tr>
  <tr><td>No. Ph.D. research scholars ongoing Ph.D.</td><td class="fw-bold">18</td></tr>
  <tr><td>No. Ph.D. guides of PCCOE</td><td class="fw-bold">7</td></tr>
  <tr><td>No. Ph.D. guides outside the PCCOE</td><td class="fw-bold">1</td></tr>
</tbody>
</table>
</div>

<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">PCCOE PhD Thesis Link</h3>
<div class="p-3 rounded-3 border bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
  <div>
    <div class="fw-bold small" style="color: var(--pccoe-navy);">Shodhganga@INFLIBNET — Savitribai Phule Pune University</div>
    <small class="text-muted">Institutional doctoral thesis repository for PCCOE Ph.D. scholars</small>
  </div>
  <a class="glance-btn" href="https://shodhganga.inflibnet.ac.in/handle/10603/408855" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Thesis Repository</a>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
