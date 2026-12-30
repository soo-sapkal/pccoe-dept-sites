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
        'img' => 'assets/images/academics/mtech/achievements/sai-patil.webp',
        'items' => [
            'Completed the Certificate of Competency – Getting Started with AI on Jetson Nano, issued by NVIDIA on 2 September 2025.',
            'Completed a Summer Internship in the ASIC / Embedded Domain at eInfochips (An Arrow Electronics Company), Ahmedabad, serving as a Summer Intern from 17 May to 17 July 2024.',
            'Earned the Core MATLAB Skills Learning Path Certification from MathWorks on 29 August 2024, covering MATLAB Desktop Tools, MATLAB Plots for Data Exploration, Matrix Manipulation, and Vector & Matrix Calculations.',
            'Completed the Embedded Systems Course Certification from the MindLuster platform on 6 July 2025.',
            'Completed a 10-week Embedded System Developer Virtual Internship through EduSkills, supported by Microchip Technology, during April to June 2024.',
            'Participated in the Artificial Intelligence Virtual Internship Program supported by MathWorks under the AICTE initiative from May to September 2023.',
            'Completed the Machine Learning Onramp Course issued by MathWorks on 13 September 2023.',
            'Completed the Deep Learning Onramp Course issued by MathWorks on 14 September 2023.',
            'Completed the Image Processing Onramp Course issued by MathWorks on 7 September 2023.',
            'Completed the MATLAB Onramp Course issued by MathWorks on 30 November 2022.',
        ],
    ],
    [
        'name' => 'Utkarsh Kanawade',
        'batch' => 'FY M.Tech, Batch 2025–27',
        'img' => 'assets/images/academics/mtech/achievements/utkarsh-kanawade.webp',
        'items' => [
            'Completed the AWS Academy Cloud Foundations course issued by Amazon Web Services (AWS) through AWS Academy.',
            'Completed the AWS Academy Cloud Architecting course issued by Amazon Web Services (AWS) through AWS Academy.',
            'Completed the CyberOps Associate course issued by Cisco Networking Academy, focusing on cybersecurity operations and threat monitoring.',
            'Completed the Introduction to Cybersecurity course issued by Cisco Networking Academy.',
            'Completed the Cloud Computing course issued by NPTEL (IIT Kharagpur) with a score of 69%.',
            'Completed the Introduction to Internet of Things course issued by NPTEL (IIT Kharagpur) with a score of 90%.',
            'Completed the MATLAB Onramp, Simulink Onramp and Simscape Onramp course issued by MathWorks.',
            'Completed the Control Design Onramp with Simulink course issued by MathWorks.',
            'Completed the Project Management Fundamentals course issued by IBM SkillsBuild.',
            'Completed the VLSI for Beginners course issued by the National Institute of Electronics and Information Technology (NIELIT).',
            'Completed the VLSI SoC Design using Verilog HDL course issued by Maven Silicon.',
            'Completed the Cybersecurity Fundamentals Associate certification issued by Zscaler Academy.',
        ],
    ],
    [
        'name' => 'Rupam Bhadane',
        'batch' => 'SY M.Tech, Batch 2024–26',
        'img' => 'assets/images/academics/mtech/achievements/rupam-bhadane.webp',
        'items' => [
            'Published a research paper in the 9th IEEE International Conference on on Computing, Communication, Control& Automation (ICCUBA-2025).',
            'Presented the research paper at ICCUBA-2025 and received the Best Paper Award for the quality of research and presentation.',
            'Presented a Review Paper at Symposium 2025, contributing to academic discussion and gaining experience in research presentation.',
            'Attended the VLSI Conference – VLSI Design 2026 (VLSID-2026) to gain exposure to recent developments in semiconductor and VLSI technologies.',
            'Participated in a hands-on workshop on STM32 microcontrollers, gaining practical experience in embedded system programming and hardware interfacing.',
            'Completed a 2-week National Level Online FDP on “AI Frontiers: Advancements & Applications,” strengthening understanding of emerging AI technologies and their applications.',
            'Attended technical webinars on Keysight ADS (Advanced Design System) and started implementing my M.Tech project simulations using ADS, focusing on RF circuit design and analysis.',
            'Conducted small-scale research simulations using LTspice, exploring analog circuit behavior and amplifier performance.',
            'Completed the Udemy course “Analog Electronics: Design MOSFET Amplifiers Using LTspice,” enhancing knowledge of amplifier design and simulation techniques.',
            'Successfully completed a 1-week FDP with certification on “Research Excellence Using AI Tools: Idea, Publication, and Patent,” gaining insights into modern research methodologies and AI-assisted research.',
            'Developed strong skills in circuit simulation tools such as LTspice and Keysight ADS, which are widely used for analog and RF circuit design.',
            'Improved research writing, technical presentation, and analytical skills through active participation in conferences, workshops, and research activities.',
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
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Achievements</span></nav>
<h1 class="page-title">M.Tech Achievements</h1>
<p class="page-subtitle">Student Publications, Awards, Industry Internships &amp; Technical Certifications</p>
</div>
</section>
<div class="container">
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
