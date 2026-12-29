<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'E&TC Infrastructure & Labs - PCCOE | NBA & NAAC Accredited';
$pageDescription = 'Explore PCCOE E&TC laboratories, e-Yantra robotics facility, research hardware kits, and library.';
$pageKeywords    = 'PCCOE E&TC labs, infrastructure, e-Yantra, library';
$sidebarSection  = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="about.php">About us</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Infrastructure</span></nav>
<h1 class="page-title">Infrastructure &amp; Laboratories</h1>
<p class="page-subtitle">Smart classrooms, 15+ specialized hardware &amp; simulation labs, IIT Bombay e-Yantra robotics lab, and departmental library</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chalkboard"></i> Infrastructure Details</h2>
</div>
<div class="row g-4 align-items-center">
<div class="col-lg-7">
<p class="text-secondary text-justify">
              The Department of Electronics and Telecommunication Engineering has sufficient number of classrooms equipped with teaching aids like blackboard, LCD projector with screen, PC with internet connection, speakers, dais and podium.
            </p>
</div>
<div class="col-lg-5">
<img alt="Infrastructure" class="img-fluid rounded-3 shadow-sm border" decoding="async" loading="lazy" src="assets/images/infrastructure/new4.webp"/>
</div>
</div>
</section>
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-flask"></i> Department Laboratories</h2>
</div>
<div class="row g-3">
<div class="col-md-6">
<ul class="mb-0 text-secondary">
<li class="mb-2"><strong>Electronic Instrument &amp; Measurement Lab</strong> — Measurement &amp; Calibration</li>
<li class="mb-2"><strong>Basic Communication Lab</strong> — Analog &amp; Digital Comms</li>
<li class="mb-2"><strong>Advance Communication Lab</strong> — RF, Microwave &amp; Optical</li>
<li class="mb-2"><strong>Basic Electronics Lab</strong> — Core Fundamentals</li>
<li class="mb-2"><strong>Digital Electronics Lab</strong> — Logic Design &amp; ICs</li>
<li class="mb-2"><strong>Network and Computing Lab</strong> — Simulation &amp; Networking</li>
<li class="mb-2"><strong>Electronic Devices &amp; Circuits Lab</strong> — Analog Circuits</li>
<li class="mb-0"><strong>Embedded Systems Lab</strong> — Microcontrollers &amp; RTOS</li>
</ul>
</div>
<div class="col-md-6">
<ul class="mb-0 text-secondary">
<li class="mb-2"><strong>Digital Signal Processing Lab</strong> — DSP Kits &amp; MATLAB</li>
<li class="mb-2"><strong>Electronic Design and Project Lab</strong> — PCB &amp; Prototyping</li>
<li class="mb-2"><strong>Basic Electrical Lab</strong> — Electrical Circuits</li>
<li class="mb-2"><strong>Electrical Machines Lab</strong> — Drives &amp; Machines</li>
<li class="mb-2"><strong>Automation and Mechatronics Lab</strong> — PLC, SCADA &amp; Sensors</li>
<li class="mb-2"><strong>VLSI Design Lab</strong> — EDA &amp; HDL Tools</li>
<li class="mb-0"><strong>Advanced VLSI and Embedded Systems Lab</strong> — PG &amp; Research Suite</li>
</ul>
</div>
</div>
</section>
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title">Research Facilities Available in the Department</h2>
</div>
<p class="text-secondary small mb-3">Following state-of-the-art facilities are available:</p>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-3 mb-4">
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-microchip"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">Virtex 5 FPGA Kit</div>
<small class="text-muted facility-sublabel">FPGA Board</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-microchip"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">Virtex 7 FPGA Kit</div>
<small class="text-muted facility-sublabel">FPGA Board</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-layer-group"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">Zed Board</div>
<small class="text-muted facility-sublabel">Zynq SoC</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-microchip"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">Spartan 6</div>
<small class="text-muted facility-sublabel">FPGA Kit</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-sliders"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">PSoc3 Evaluation Kit</div>
<small class="text-muted facility-sublabel">Mixed-Signal</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-wave-square"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">OMAP L138 Setup</div>
<small class="text-muted facility-sublabel">DSP + ARM</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-wave-square"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">ADSP-BF561 Dual Core Blackfin</div>
<small class="text-muted facility-sublabel">Dual Core DSP</small>
</div>
</div>
</div>
<div class="col">
<div class="facility-chip-card">
<div class="facility-chip-icon"><i class="fa-solid fa-desktop"></i></div>
<div>
<div class="fw-bold small text-navy lh-sm">WT-DIPLAB-1.0 Setup</div>
<small class="text-muted facility-sublabel">Image Processing</small>
</div>
</div>
</div></div>
<div class="p-4 rounded-3 border bg-light">
<div class="row g-4 align-items-center">
<div class="col-md-4 text-center">
<img alt="e-Yantra Lab Setup Initiative" class="img-fluid rounded-3 shadow-sm" decoding="async" loading="lazy" src="assets/images/e-yantra-lab-setup.webp"/>
</div>
<div class="col-md-8">
<span class="badge bg-primary mb-2">IIT Bombay Initiative</span>
<h3 class="h4 fw-bold" style="color: var(--pccoe-navy); font-family: var(--font-display);">Research Facility through e-Yantra Lab Setup Initiative (eLSI)</h3>
<p class="text-secondary small mb-0">The e-Yantra Lab Setup Initiative (eLSI) is a project by IIT Bombay aimed at spreading education in Embedded Systems and Robotics. The initiative is sponsored by the Ministry of Human Resource Development (MHRD), Government of India, and provides hands-on learning and research facilities for students in advanced electronics and robotics domains.</p>
</div>
</div>
</div>
</section>
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-book"></i> Library Details</h2>
</div>
<div class="row g-4 mb-3">
<div class="col-12 col-xl-6">
<h3 class="h5 fw-bold mb-2 text-primary">Books Collection</h3>
<div class="bos-table-wrap table-responsive">
<table class="infra-table"><caption class="visually-hidden">Books Collection (Sr. No., Branch, Titles, Volumes)</caption>
<thead><tr><th>Sr. No.</th><th>Branch</th><th>Titles</th><th>Volumes</th></tr></thead>
<tbody>
<tr><td>1</td><td>E &amp; TC (I Shift)</td><td>1067</td><td>5742</td></tr>
<tr><td>2</td><td>E &amp; TC (II Shift)</td><td>157</td><td>871</td></tr>
<tr><td>3</td><td>M.Tech E &amp; TC</td><td>73</td><td>286</td></tr>
<tr class="fw-bold table-primary"><td></td><td>Total</td><td>1297</td><td>6899</td></tr>
</tbody>
</table>
</div>
</div>
<div class="col-12 col-xl-6">
<h3 class="h5 fw-bold mb-2 text-primary">Print Journals</h3>
<div class="bos-table-wrap table-responsive">
<table class="infra-table"><caption class="visually-hidden">Print Journals (Sr. No., Branch, No. of Journals)</caption>
<thead><tr><th>Sr. No.</th><th>Branch</th><th>No. of Journals</th></tr></thead>
<tbody>
<tr><td>1</td><td>E &amp; TC (I Shift)</td><td>13</td></tr>
<tr><td>2</td><td>E &amp; TC (II Shift)</td><td>6</td></tr>
<tr><td>3</td><td>M.Tech E &amp; TC</td><td>8</td></tr>
<tr class="fw-bold table-primary"><td></td><td>Total</td><td>27</td></tr>
</tbody>
</table>
</div>
</div>
</div>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
<h3 class="h5 fw-bold mb-0 text-primary">List of Journals (Indian &amp; International)</h3>
</div>
<div aria-label="Subscribed Print Journals" class="bos-table-wrap journals-scroll-wrap table-responsive mb-4" data-expanded="false" id="journalsScrollWrap" role="region" tabindex="0">
<table class="infra-table" id="journalsTable">
<thead>
<tr>
<th>Sr. No.</th>
<th>Journal Title</th>
<th>Sr. No.</th>
<th>Journal Title</th>
</tr>
</thead>
<tbody>
<tr>
<td>1</td>
<td>Journal of Electrical and Electronic Engineering</td>
<td>15</td>
<td>Indian Journal of Sensors</td>
</tr>
<tr>
<td>2</td>
<td>Indian Journal of Electronics, Circuits and Systems</td>
<td>16</td>
<td>International Journal of Electronics &amp; Communication Engineering</td>
</tr>
<tr>
<td>3</td>
<td>Indian Journal of Semiconductors and Science Technology</td>
<td>17</td>
<td>International Journal of Communication Engineering &amp; Technology</td>
</tr>
<tr>
<td>4</td>
<td>Indian Journal of Nanotechnology</td>
<td>18</td>
<td>International Journal of Electronics Electrical &amp; Communication Engineering</td>
</tr>
<tr>
<td>5</td>
<td>International Journal of Power Electronics &amp; Technology</td>
<td>19</td>
<td>International Journal of Industrial Electronics &amp; Control</td>
</tr>
<tr>
<td>6</td>
<td>International Journal of Aerospace &amp; Electronics Systems</td>
<td>20</td>
<td>International Journal of Real Time Systems</td>
</tr>
<tr>
<td>7</td>
<td>International Journal of Microcircuits &amp; Electronics</td>
<td>21</td>
<td>International Journal of Embedded Systems &amp; Computer Engineering</td>
</tr>
<tr>
<td>8</td>
<td>International Journal of Electronic Networks Devices &amp; Fields</td>
<td>22</td>
<td>International Journal of VLSI Design</td>
</tr>
<tr>
<td>9</td>
<td>International Journal of Electronic &amp; Communication Research</td>
<td>23</td>
<td>International Journal of VLSI and Signal Processing Application</td>
</tr>
<tr>
<td>10</td>
<td>Indian Journal of VLSI Design</td>
<td>24</td>
<td>International Journal of Microelectronics &amp; Information Technology</td>
</tr>
<tr>
<td>11</td>
<td>International Journal of VLSI Design &amp; Communication Technology</td>
<td>25</td>
<td>International Journal of Multimedia Technology &amp; Application</td>
</tr>
<tr>
<td>12</td>
<td>International Journal of Advances in Power Electronics</td>
<td>26</td>
<td>Global Journal of Embedded System in Engineering Research</td>
</tr>
<tr>
<td>13</td>
<td>Indian Journal of Electronics Systems &amp; Control</td>
<td>27</td>
<td>International Journal of Analogue Circuits, VLSI and Bioelectronics</td>
</tr>
<tr>
<td>14</td>
<td>Indian Journal of Mechatronics and Applications</td>
<td></td>
<td></td>
</tr>
</tbody>
</table>
</div>
<h3 class="h5 fw-bold mb-2 text-primary">E-Journals</h3>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-2">
<div class="col"><div class="ejournal-card"><i class="fa-solid fa-database"></i><div><div class="fw-bold small text-primary">IEL / IEEE</div><small class="text-muted ejournal-sublabel">Subscribed E-Journal</small></div></div></div>
<div class="col"><div class="ejournal-card"><i class="fa-solid fa-book-journal-whills"></i><div><div class="fw-bold small text-primary">ASME</div><small class="text-muted ejournal-sublabel">Subscribed E-Journal</small></div></div></div>
<div class="col"><div class="ejournal-card"><i class="fa-solid fa-flask"></i><div><div class="fw-bold small text-primary">ELSEVIER (Science Direct)</div><small class="text-muted ejournal-sublabel">Subscribed E-Journal</small></div></div></div>
<div class="col"><div class="ejournal-card"><i class="fa-solid fa-building-columns"></i><div><div class="fw-bold small text-primary">ASCE</div><small class="text-muted ejournal-sublabel">Subscribed E-Journal</small></div></div></div>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
