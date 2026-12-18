<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Research Publications & Patents | PCCOE E&TC Dept';
$pageDescription = 'Publication summary, Q1-Q4 journal index, and patent statistics for E&TC at PCCOE Pune.';
$pageKeywords    = 'publications, patents, Q1 Q2 journals, PCCOE E&TC';
$sidebarSection  = 'research';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="research-innovation.php">Research</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Publications and Patents</span></nav>
<h1 class="page-title">Publications and Patents</h1>
<p class="page-subtitle">5-year journal &amp; conference publication summary, quartile breakdown (Q1-Q4), and IPR patent links</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chart-bar"></i> Publication Summary</h2>
</div>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table pub-table"><caption class="visually-hidden">Publication Summary (AY, International Journals, International Conference, Book Chapter)</caption>
<thead><tr><th>AY</th><th>International Journals</th><th>International Conference</th><th>Book Chapter</th><th>Book</th></tr></thead>
<tbody>
<tr><td>2025-2026</td><td>12</td><td>4</td><td>-</td><td>-</td></tr>
<tr><td>2024-2025</td><td>32</td><td>30</td><td>3</td><td>1</td></tr>
<tr><td>2023-2024</td><td>50</td><td>43</td><td>1</td><td>-</td></tr>
<tr><td>2022-2023</td><td>9</td><td>31</td><td>3</td><td>1</td></tr>
<tr><td>2021-2022</td><td>5</td><td>18</td><td>3</td><td>1</td></tr>
<tr class="fw-bold table-primary"><td>Total</td><td>108</td><td>126</td><td>10</td><td>3</td></tr>
</tbody>
</table>
</div>
<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Quartile-Wise Journal Distribution (Q1 - Q4)</h3>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table pub-table"><caption class="visually-hidden">Quartile-Wise Journal Distribution (Q1 - Q4) (Year, Q1, Q2, Q3)</caption>
<thead><tr><th>Year</th><th>Q1</th><th>Q2</th><th>Q3</th><th>Q4</th></tr></thead>
<tbody>
<tr><td>2021-2022</td><td>2</td><td>1</td><td>1</td><td>1</td></tr>
<tr><td>2022-2023</td><td>1</td><td>2</td><td>3</td><td>3</td></tr>
<tr><td>2023-2024</td><td>7</td><td>7</td><td>11</td><td>25</td></tr>
<tr><td>2024-2025</td><td>7</td><td>4</td><td>6</td><td>15</td></tr>
<tr class="fw-bold table-primary"><td>Total</td><td>17</td><td>14</td><td>21</td><td>44</td></tr>
</tbody>
</table>
</div>
<div class="row g-3">
<div class="col-md-6">
<div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
<div><h4 class="h6 fw-bold mb-1" style="color: var(--pccoe-navy);">Complete Publication Details</h4><small class="text-muted">Full list of E&amp;TC department publications</small></div>
<a class="glance-btn" href="assets/pdf/List-Publications-ENTC.pdf" rel="noopener" target="_blank"><i class="fa-solid fa-file-pdf"></i> View PDF</a>
</div>
</div>
<div class="col-md-6">
<div class="p-3 rounded-3 border bg-light d-flex align-items-center justify-content-between">
<div><h4 class="h6 fw-bold mb-1" style="color: var(--pccoe-navy);">Patents &amp; IPR Cell</h4><small class="text-muted">Detailed patent filings, grants &amp; awards</small></div>
<a class="glance-btn" href="ipr.php"><i class="fa-solid fa-shield-halved"></i> View Patents</a>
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
