<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Achievements - VLSI & Embedded Systems | PCCOE';
$pageDescription = 'Certifications, fellowships, paper awards, internships, and technical achievements of M.Tech E&TC students at PCCOE Pune.';
$pageKeywords    = 'M.Tech Achievements, NVIDIA Certification, ICCUBEA Best Paper Award, PCCOE';
$sidebarSection  = 'mtech';

$studentAchievements = [
    [
        'name' => 'Sai Patil',
        'batch' => 'FY M.Tech, Batch 2025–27',
        'img' => 'assets/images/mtech/sai-patil.jpg',
        'items' => [
            'Completed the Certificate of Competency – Getting Started with AI on Jetson Nano, issued by NVIDIA on 2 September 2025.',
            'Completed a Summer Internship in the ASIC / Embedded Domain at eInfochips (An Arrow Electronics Company), Ahmedabad (17 May – 17 July 2024).',
            'Earned the Core MATLAB Skills Learning Path Certification from MathWorks on 29 August 2024.',
            'Completed the Embedded Systems Course Certification from MindLuster on 6 July 2025.',
            'Completed a 10-week Embedded System Developer Virtual Internship through EduSkills supported by Microchip Technology (April – June 2024).',
            'Participated in the AI Virtual Internship Program supported by MathWorks under AICTE (May – September 2023).',
            'Completed MathWorks Onramp Certifications in MATLAB, Image Processing, Machine Learning, and Deep Learning.',
        ],
    ],
    [
        'name' => 'Utkarsh Kanawade',
        'batch' => 'FY M.Tech, Batch 2025–27',
        'img' => 'assets/images/mtech/utkarsh-kanawade.jpg',
        'items' => [
            'Completed AWS Academy Cloud Foundations and AWS Academy Cloud Architecting courses.',
            'Completed CyberOps Associate and Introduction to Cybersecurity courses via Cisco Networking Academy.',
            'Completed NPTEL Cloud Computing (69%) and Introduction to Internet of Things (90%, IIT Kharagpur).',
            'Completed MATLAB, Simulink, Simscape, and Control Design Onramp courses issued by MathWorks.',
            'Completed Project Management Fundamentals via IBM SkillsBuild.',
            'Completed VLSI for Beginners (NIELIT) and VLSI SoC Design using Verilog HDL (Maven Silicon).',
            'Completed Cybersecurity Fundamentals Associate certification issued by Zscaler Academy.',
        ],
    ],
    [
        'name' => 'Rupam Bhadane',
        'batch' => 'SY M.Tech, Batch 2024–26',
        'img' => 'assets/images/mtech/rupam-bhadane.png',
        'items' => [
            'Published and presented a research paper at 9th IEEE ICCUBA-2025 and won the Best Paper Award.',
            'Presented a Review Paper at Symposium 2025.',
            'Attended VLSI Design 2026 (VLSID-2026) International Conference.',
            'Participated in hands-on workshop on STM32 microcontrollers and hardware interfacing.',
            'Completed 2-week National Online FDP on “AI Frontiers: Advancements & Applications”.',
            'Completed Udemy course “Analog Electronics: Design MOSFET Amplifiers Using LTspice” and Keysight ADS RF simulations.',
            'Completed 1-week FDP on “Research Excellence Using AI Tools: Idea, Publication, and Patent”.',
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Achievements</span></nav>
<h1 class="page-title">M.Tech Achievements</h1>
<p class="page-subtitle">Student Publications, Awards, Industry Internships &amp; Technical Certifications</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-trophy"></i> M.Tech Student Achievements</h2>
</div>
<?php foreach ($studentAchievements as $idx => $st): ?>
  <div class="<?= $idx < count($studentAchievements) - 1 ? 'mb-4 pb-4 border-bottom' : '' ?>">
    <div class="row g-4 align-items-start">
      <div class="col-md-4 col-lg-3">
        <article class="faculty-card">
          <div class="faculty-avatar-wrap">
            <img alt="<?= e($st['name']) ?>" class="faculty-avatar-img" decoding="async" loading="lazy" src="<?= e($st['img']) ?>"/>
          </div>
          <h3 class="faculty-name"><?= e($st['name']) ?></h3>
          <div class="faculty-designation"><?= e($st['batch']) ?></div>
        </article>
      </div>
      <div class="col-md-8 col-lg-9">
        <ul class="small text-secondary mb-0 ps-3 d-flex flex-column gap-1">
          <?php foreach ($st['items'] as $li): ?><li><?= e($li) ?></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
