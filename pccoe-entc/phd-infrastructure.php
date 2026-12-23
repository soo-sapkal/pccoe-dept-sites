<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Ph.D. Research Infrastructure & Facilities - E&TC | PCCOE';
$pageDescription = 'Research instruments and software tools across Communication & Networking, VLSI & Embedded, and Signal & Image Processing at PCCOE E&TC Research Centre.';
$pageKeywords    = 'PhD Infrastructure, VNA, USRP SDR, Virtex 7, Mentor Graphics, PCCOE E&TC';
$sidebarSection  = 'phd';

$commNetworking = [
    ['1', 'Vector Network Analyzer 6.5 GHz'],
    ['2', 'USRP B210 SDR Platform'],
    ['3', 'Spectrum Analyzer 2GHz, 3 GHz'],
    ['4', 'Logic Analyzer'],
    ['5', 'Line Impedance Stabilization Network, Near Field Probe, Antenna'],
    ['6', 'Synthesized Arbitrary waveform generator / Noise Generator'],
];

$vlsiEmbedded = [
    ['1', 'Nexus III board Spartan 6 kit, Add on cards for Spartan 6'],
    ['2', 'XUP Vertex 5 kit'],
    ['3', 'Virtex 7 Evaluation kit VC 707'],
    ['4', 'Zed board Application Programmable System on Chip Board'],
    ['5', 'ARM 9 Development board ARM 9 processor with peripherals'],
    ['6', 'PSoc 3 development kit Supporting FPGA interface with 8051 based Soc or CY8C3244AXI-153 with peripherals'],
    ['7', 'Low cost OMAP DSP+ARM development kit'],
    ['8', 'Vmod Cam with cables'],
];

$signalImageProc = [
    ['1', 'MATLAB 2019b'],
    ['2', 'Microwind 3.5'],
    ['3', 'Xilinx 5.2i, Xilinx ISE 13.1'],
    ['4', 'Code Composer Studio (Platinum Edition)'],
    ['5', 'Higher Education Program for VLSI front End design'],
    ['6', 'Mentor Graphics HEP-1 back end IC nanometer design ADITtm Eldo Quest tm ADMS Pyxis calbare IE3D 3 years back end tool.'],
    ['7', 'Mentor Graphics HEP-2 front design verification & test vista req. tracer questa (including modelsim) precision synthesis leonardo spectrum ASIC tessent silicon test questa code link system vision Brigepoint'],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="phd-entc.php">Ph.D. Research Centre</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Infrastructure &amp; Facilities</span></nav>
<h1 class="page-title">Infrastructures &amp; Facilities — Ph.D. Centre</h1>
<p class="page-subtitle">High-End Hardware Instruments &amp; Licensed EDA / Simulation Suites for Doctoral Research</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-server"></i> Research Centre Infrastructure Overview</h2>
</div>
<div class="outcome-items-list mb-4">
  <div class="outcome-row"><span class="outcome-code-tag">SPPU</span><div class="outcome-desc-text">Received permission for Research Center in E&amp;TC Engineering by letter No <strong>CA/453 dated 5/06/2017</strong> and renewal by letter No. <strong>CA/1389 dated 25/08/2025</strong>.</div></div>
  <div class="outcome-row"><span class="outcome-code-tag">Coordinator</span><div class="outcome-desc-text">Research Centre Co-ordinator: <strong>Dr. Deepti S. Khurge</strong></div></div>
  <div class="outcome-row"><span class="outcome-code-tag">18</span><div class="outcome-desc-text">Scholars currently enrolled at Research Centre: <strong>18</strong></div></div>
  <div class="outcome-row"><span class="outcome-code-tag">07</span><div class="outcome-desc-text">Ph.D. Guides and Scholars at Research Centre: <strong>07</strong></div></div>
</div>

<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Communication and Networking</h3>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table"><caption class="visually-hidden">Communication and Networking Research Instruments (Sr. No., Name of Instrument / Software)</caption>
<thead><tr><th style="width: 85px;">Sr. No.</th><th>Name of Instrument / Software</th></tr></thead>
<tbody>
<?php foreach ($commNetworking as [$sr, $name]): ?>
  <tr><td class="fw-bold"><?= e($sr) ?></td><td><?= e($name) ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">VLSI and Embedded</h3>
<div class="bos-table-wrap mb-4 table-responsive">
<table class="bos-table"><caption class="visually-hidden">VLSI and Embedded Research Equipment (Sr. No., Name of Instrument / Software)</caption>
<thead><tr><th style="width: 85px;">Sr. No.</th><th>Name of Instrument / Software</th></tr></thead>
<tbody>
<?php foreach ($vlsiEmbedded as [$sr, $name]): ?>
  <tr><td class="fw-bold"><?= e($sr) ?></td><td><?= e($name) ?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Signal and Image Processing</h3>
<div class="bos-table-wrap table-responsive">
<table class="bos-table">
<thead>
<tr>
<th><div class="text-center">Sr. No.</div></th>
<th>Name of Instrument / Software</th>
</tr>
</thead>
<tbody>
<tr><td><div class="text-center">1</div></td><td>MATLAB 2019b</td></tr>
<tr><td><div class="text-center">2</div></td><td>Microwind 3.5</td></tr>
<tr><td><div class="text-center">3</div></td><td>Xilinx 5.2i, Xilinx ISE 13.1</td></tr>
<tr><td><div class="text-center">4</div></td><td>Code Composer Studio (Platinum Edition)</td></tr>
<tr><td><div class="text-center">5</div></td><td>Higher Education Program for VLSI front End design</td></tr>
<tr><td><div class="text-center">6</div></td><td>Mentor Graphics HEP-1 back end IC nanometer design ADITtm Eldo Quest tm ADMS Pyxis callbare IE3D 3years back end tool.</td></tr>
<tr><td><div class="text-center">7</div></td><td>Mentor Graphics HEP-2 front design verification &amp; test vista req. tracer questa (including modelsim) precision synthesis leonardo spectrum ASIC tessent silicon test questa code link system vision Brigepoint</td></tr>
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
