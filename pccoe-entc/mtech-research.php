<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Research & Development - VLSI & Embedded Systems | PCCOE';
$pageDescription = 'PG Research vision, focus areas, student research projects, and publications in M.Tech VLSI and Embedded Systems at PCCOE.';
$pageKeywords    = 'M.Tech Research, VLSI Dissertation, Embedded Projects, PCCOE Publications';
$sidebarSection  = 'mtech';

$studentProjectsCombined = [
    ['1', 'Kunal A. Sonar', 'Cloud Integrated Banking ECU', 'Knorr Bremse', 'Automotive Embedded Systems'],
    ['2', 'Bhagyashri Mahajan', 'Smart Keyfob System', 'Minda Technologies', 'Automotive Electronics, IoT'],
    ['3', 'Preeti Ahire', 'Central Intelligence Device in Railway', 'Knorr Bremse', 'Embedded Systems, Railway Automation'],
    ['4', 'Mayuri Talekar', 'Design an Automated CI-CD Environment for Embedded Systems', 'KPIT Technologies', 'Embedded DevOps Systems'],
    ['5', 'Meghana Supe', 'Cardiac Arrhythmia Detection using CNN', 'In-house', 'AI in Healthcare, Deep Learning'],
    ['6', 'Santosh Aiwale', 'Anemia Detection using Machine Learning', 'In-house', 'Healthcare AI'],
    ['7', 'Anudita Baghel', 'FPGA Customized Instruction ANN Architecture for Signal Processing', 'In-house', 'FPGA & AI Hardware'],
    ['8', 'Mansi Surve', 'Speech Emotion Recognition using Python', 'In-house', 'Speech Processing, AI'],
    ['9', 'Akash Date', 'Accelerator on FPGA', 'In-house', 'Hardware Acceleration'],
    ['10', 'Sayali Nimande', 'Stock Price Sentiment Analysis Prediction', 'In-house', 'Financial Data Analytics'],
    ['11', 'Nilesh Patil', 'GPU Based Real-time Latency Reduction System', 'In-house', 'High Performance Computing'],
    ['12', 'Seema Sidheshwar', 'Covid-19 Future Forecasting using Machine Learning', 'In-house', 'Predictive Analytics'],
    ['13', 'Swapna Kshatre', 'Battery Management System for Electric Vehicles', 'In-house', 'Electric Vehicle Systems'],
];

$mtechPublications = [
    ['2024', 'Rutuja Shinde, Varsha Harpale, N.B. Chopade', 'Vehicle-to-Vehicle Communication using DSRC Protocol', 'International Journal of Advanced Research in Science and Engineering'],
    ['2023', 'Akash Kate, Deepti Khurge', 'FPGA Based Hardware Accelerator for Bio-informatics Applications', 'Asian Conference on Innovation in Technology'],
    ['2023', 'Anudita Bagal, Varsha Harpale', 'FPGA Implementation of ANN using Customized Instruction Set for Signal Processing', 'ICCUBEA Conference'],
    ['2023', 'Rane Munali, Bendre Varsha', 'Ordered Statistical Methods for Target Detection in RADAR', 'ICCUBEA Conference'],
    ['2023', 'Talekar Mayuri, Varsha Harpale', 'CI-CD Workflow for Embedded System Design', 'ICCUBEA Conference'],
    ['2023', 'Meghana Supe, Varsha Bendre', 'Automated Skin Disease Detection using CNN', 'ICCUBEA Conference'],
    ['2023', 'Suratawala D.P., Harpale V.', 'Pollutant Reduction Techniques for Non-road Combustion Ignition Engines', 'DJ Journal of Engineering Science'],
    ['2021', 'Mrunal Patil, V.K. Harpale', 'Chest X-Ray Diagnosis using Deep Learning', 'ICETEMS International Conference'],
    ['2021', 'Ankita Yadav, Varsha Bendre', 'Verification of 16-bit RISC Processor using Vedic Mathematics', 'ESCI Conference'],
    ['2020', 'Bhosale Ganesh, Rathale D., Chopade N.B.', 'PHY Layer Design for HIM in GNU Radio', 'ICMETE Conference'],
    ['2020', 'Darshit Suratawala, Ganesh Rathale', 'VHDL Implementation of Encryption Algorithm on FPGA', 'ICTIS Conference'],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Research and Development</span></nav>
<h1 class="page-title">Research and Development — M.Tech E&amp;TC</h1>
<p class="page-subtitle">Postgraduate Research Focus Areas, Dissertations, Industry Projects, and Scholarly Publications</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-microscope"></i> Research &amp; Development</h2>
</div>
<div class="d-flex flex-column gap-3 text-secondary" style="text-align: justify;">
  <p class="mb-0">The Postgraduate program is expected to nurture research attitude and aptitude within students. Students have access to state-of-the-art laboratories that provide hands-on experience with industry-standard tools and platforms such as Xilinx, Microwind, Synopsis, Mentor Graphics, ARM processors, and FPGA kits. Students are encouraged to engage in research-driven projects in cutting-edge areas like low-power design, hardware-software co-design, and high-performance embedded systems.</p>
  <p class="mb-0">In the second year, students work on a significant research project or industry-based problem culminating in a dissertation, often leading to industry collaborations or publication in leading journals and conferences.</p>
</div>

<div class="row g-4 mt-2">
  <div class="col-md-6">
    <div class="p-3 rounded-3 border bg-light h-100">
      <h3 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy);">Learning Methodology</h3>
      <ul class="small text-secondary mb-0 ps-3">
        <li class="mb-1"><strong>Lectures and Tutorials:</strong> Delivered by experienced faculty with extensive academic and industry backgrounds.</li>
        <li class="mb-1"><strong>Workshops and Seminars:</strong> Regular guest lectures, workshops, and seminars keep students updated on the latest VLSI and embedded trends.</li>
        <li><strong>Industry Interaction:</strong> Close ties with leading companies expose students to real-world tools and practices.</li>
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="p-3 rounded-3 border bg-light h-100">
      <h3 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy);">Research Focus Domains</h3>
      <ul class="small text-secondary mb-0 ps-3">
        <li>Digital and Analog VLSI Design, ASIC &amp; FPGA Design, Low Power Architecture &amp; Hardware Acceleration</li>
        <li>Embedded Processor Architecture, Real-Time Embedded Systems, IoT Systems &amp; Edge Computing Platforms</li>
        <li>Machine Learning Hardware Accelerators, FPGA-based AI Implementations &amp; Deep Learning Applications</li>
      </ul>
    </div>
  </div>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-diagram-project"></i> Postgraduate Research Projects</h2>
</div>
<div class="bos-table-wrap table-responsive">
<table class="bos-table"><caption class="visually-hidden">M.Tech Research Projects (Sr. No., Student Name, Project Title, Industry / In-house, Research Domain)</caption>
<thead><tr><th>Sr. No.</th><th>Student Name</th><th>Project Title</th><th>Industry / In-house</th><th>Research Domain</th></tr></thead>
<tbody>
<?php foreach ($studentProjectsCombined as [$sr, $name, $title, $org, $domain]): ?>
  <tr><td><?= e($sr) ?></td><td class="fw-semibold"><?= e($name) ?></td><td><?= e($title) ?></td><td><?= e($org) ?></td><td><?= e($domain) ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-book-open"></i> M.Tech Research Publications</h2>
</div>
<div class="bos-table-wrap table-responsive">
<table class="bos-table"><caption class="visually-hidden">M.Tech Research Publications (Year, Students, Research Area, Journal/Conference)</caption>
<thead><tr><th>Year</th><th>Student(s) &amp; Guides</th><th>Research Area</th><th>Journal / Conference</th></tr></thead>
<tbody>
<?php foreach ($mtechPublications as [$yr, $authors, $area, $venue]): ?>
  <tr><td class="text-nowrap fw-semibold"><?= e($yr) ?></td><td><?= e($authors) ?></td><td><?= e($area) ?></td><td><?= e($venue) ?></td></tr>
<?php endforeach; ?>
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
