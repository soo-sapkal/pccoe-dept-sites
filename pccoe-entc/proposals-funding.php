<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Research Proposal Funding PCCOE Pune | Grants & Projects';
$pageDescription = 'Research proposals, AICTE/BCUD grants, and consultancy projects in E&TC at PCCOE Pune.';
$pageKeywords    = 'research grants, AICTE MODROB, BCUD, consultancy, PCCOE E&TC';
$sidebarSection  = 'research';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="research-innovation.php">Research</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Proposals and Funding</span></nav>
<h1 class="page-title">Proposals and Funding</h1>
<p class="page-subtitle">External research grants (AICTE MODROB, FDP, BCUD/ASPIRE), funded projects, and industrial consultancy revenue</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-sack-dollar"></i> E&amp;TC Department: Proposals and Funding</h2>
</div>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table"><caption class="visually-hidden">E&amp;TC Department: Proposals and Funding (Sr. No., Title of Project, Name of Faculty, Sponsoring Agency)</caption>
<thead><tr><th>Sr. No.</th><th>Title of Project</th><th>Name of Faculty</th><th>Sponsoring Agency</th><th>Revenue Generated (₹)</th></tr></thead>
<tbody>
<tr><td>1</td><td>Vocal Eyes: A Portable Device for Real-Time Text to Speech Conversion</td><td>Mr. S. S. Ayane</td><td>Drushtihin Kalyan Samiti, Pune</td><td>1,72,300/-</td></tr>
<tr class="fw-bold table-primary"><td colspan="4">Total Amount</td><td>1,72,300/-</td></tr>
</tbody>
</table>
</div>
<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Proposal Grants: Research Funding Received Through External Agencies</h3>
<div class="alert alert-info py-2 small fw-bold">Total Proposal Sanctioned (AICTE / BCUD): 52.57 Lakhs</div>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table"><caption class="visually-hidden">Proposal Grants: Research Funding Received Through External Agencies</caption>
<thead><tr><th>Title of Proposal</th><th>Funding Agency</th><th>Name of Faculty</th><th>Grant in Rs.</th></tr></thead>
<tbody>
<tr><td>Recent trends in Applied Biomedical Signal Processing and Instrumentation</td><td>AICTE (FDP)</td><td>Dr. M.T. Kolte, Mrs. V. A. Kulkarni, Mrs. Sharda Dhavale</td><td>Rs. 4,00,000/-</td></tr>
<tr><td>Software defined radio and microwave test and measurement setup</td><td>AICTE (MODROB)</td><td>Dr. N. B. Chopade, Mr. G. R. Rahate</td><td>Rs. 12,68,000/-</td></tr>
<tr><td>Development and Evaluation of Reconfigurable Hearing Aids for Hearing Impaired: A boon to society</td><td>ASPIRE Research Mentorship Program (BCUD)</td><td>Dr. M. T. Kolte, Mrs. A. A. Shrivastav</td><td>Rs. 2,85,000/-</td></tr>
<tr class="fw-bold table-primary"><td colspan="3">Total</td><td>Rs. 16,99,400/-</td></tr>
</tbody>
</table>
</div>
<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Research and Consultancy</h3>
<ul class="small text-secondary mb-3 ps-3">
  <li><strong>Consultancy:</strong> Mahindra &amp; Mahindra Truck division &amp; KWatt Solutions Private Limited</li>
  <li><strong>Revenue generated through consultancy = Rs. 1,27,680/-</strong></li>
</ul>
<div class="bos-table-wrap table-responsive">
<table class="bos-table"><caption class="visually-hidden">Research and Consultancy (Sr. No., Title of Project, Name of Faculty, Sponsoring Agency)</caption>
<thead><tr><th>Sr. No.</th><th>Title of Project</th><th>Name of Faculty</th><th>Sponsoring Agency</th><th>Revenue Generated in Rs.</th></tr></thead>
<tbody>
<tr><td>1</td><td>Driver Drowsiness Detection</td><td>Dr. V. N. Patil</td><td>Mahindra &amp; Mahindra Truck division</td><td>Rs. 75,794/-</td></tr>
<tr><td>2</td><td>Mosquito repellent for Truck Driver cabins</td><td>Mrs. S. P. Jagtap, Mrs. M. S. Bhandarkar</td><td>—</td><td>Rs. 20,000/-</td></tr>
<tr><td>3</td><td>Surround Vision System</td><td>Mrs. S. P. Jagtap, Mrs. M. S. Bhandarkar</td><td>—</td><td>Rs. 20,000/-</td></tr>
<tr class="fw-bold table-primary"><td colspan="4">Total Amount</td><td>Rs. 1,15,794/-</td></tr>
</tbody>
</table>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
