<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Activities, STTPs & Workshops | PCCOE';
$pageDescription = 'Workshops, STTPs, conferences, industrial visits, guest lectures, and VEDQuest events for M.Tech VLSI and Embedded Systems at PCCOE.';
$pageKeywords    = 'M.Tech Activities, VLSID 2026, STM32 STTP, ATAL FDP, VEDQuest, PCCOE';
$sidebarSection  = 'mtech';

$recentActivities = [
    [
        'title' => 'STTP on Real-Time Embedded Systems using STM32 & FreeRTOS',
        'desc' => 'The Department of Electronics and Telecommunication Engineering, PCCoE organized a Short Term Training Program (STTP) on “Real-Time Embedded Systems Design using STM32 and FreeRTOS”, technically sponsored by the IEEE SPS Student Branch Chapter. Conducted in hybrid mode (9–13 March online, 21–22 March hands-on) by Mr. Santosh Aiwale (Philips, Pune) and Dr. Manish Narkhede (PCCoE). Conducted under Convener Dr. K. S. Kinage and coordinators Dr. M. T. Kolte, Dr. V. K. Harpale, Dr. A. A. Shrivastav, and Dr. R. V. Patil.',
        'imgs' => [['src' => 'assets/images/mtech/sttp-on-real-time.png', 'cap' => 'STTP on Real-Time Embedded Systems using STM32 & FreeRTOS']],
    ],
    [
        'title' => 'M.Tech VLSI & Embedded Systems Students and Faculty Participation at VLSID 2026',
        'desc' => 'Faculty members (Dr. Sheetal Bhandari, Prof. Anjali Shrivastav, Prof. Rashami Patil, Prof. Ajay Gadhe) and M.Tech students (Rupam Badhane, Shraddha Desai, Sai Patil, Riddhi Badhel, Utkarsh Kanawade) actively participated in VLSID 2026 held from 3rd to 7th January 2026 in Pune with prestigious fellowships.',
        'imgs' => [['src' => 'assets/images/mtech/vlsi-embedded-01.jpeg', 'cap' => 'PCCOE M.Tech Faculty & Students at VLSID 2026']],
    ],
    [
        'title' => 'Visit to iRobotics India Pvt. Ltd. (28 September 2024)',
        'desc' => 'M.Tech students of 2024-26 batch had an enriching industrial visit to iRobotics India Pvt. Ltd., exploring advanced robotics and automation technologies.',
        'imgs' => [
            ['src' => 'assets/images/mtech/irobotics-visit-1.webp', 'cap' => 'Industrial Visit to iRobotics India Pvt. Ltd. (1)'],
            ['src' => 'assets/images/mtech/irobotics-visit-2.webp', 'cap' => 'Industrial Visit to iRobotics India Pvt. Ltd. (2)'],
        ],
    ],
    [
        'title' => 'Introductory Session on Synopsys EDA Tool (27 September 2024)',
        'desc' => 'An introductory online session on Synopsys EDA tools was delivered by experts from Synopsys, Bangalore.',
        'imgs' => [['src' => 'assets/images/mtech/synopsis-online.jpeg', 'cap' => 'Online Introductory Session on Synopsys EDA Tool']],
    ],
    [
        'title' => 'Workshop on Embedded System Design & Python with BioPython on PYNQ (28 September 2024)',
        'desc' => "Hosted by Department of E&TC and led by Mr. Jeevan P URS from CoreEL Technologies, exploring PYNQ's Python-centric environment and FPGA acceleration for bioinformatics workflows.",
        'imgs' => [
            ['src' => 'assets/images/mtech/corel-event2.jpg', 'cap' => 'PYNQ & BioPython Workshop (CoreEL Technologies) - 1'],
            ['src' => 'assets/images/mtech/corel-event3.jpg', 'cap' => 'PYNQ & BioPython Workshop (CoreEL Technologies) - 2'],
        ],
    ],
    [
        'title' => 'One-Week ATAL FDP on Emerging Trends in Semiconductors (15–20 January 2024)',
        'desc' => 'PCCoE hosted an AICTE ATAL Academy-sponsored FDP featuring experts from CoreEL, Synopsys, and academia covering FPGA design, ASIC flows, and quantum technologies.',
        'imgs' => [
            ['src' => 'assets/images/mtech/atal-2024.jpg', 'cap' => 'ATAL FDP on Emerging Trends in Semiconductors (1)'],
            ['src' => 'assets/images/mtech/atal-1-2024.jpg', 'cap' => 'ATAL FDP on Emerging Trends in Semiconductors (2)'],
        ],
    ],
];

$seminarsNoPhoto = [
    ['Faculty Development Programme (FDP) – Emerging Trends in Semiconductor', 'One-week AICTE ATAL Academy FDP strengthened domain knowledge and modern EDA tool usage with CoreEL Technologies and Synopsys.'],
    ['IEEE SPS Seasonal School – Explainable AI for Signal & Image Processing', 'Students participated in this national-level program focused on emerging AI techniques and interpretability (PO2–PO4).'],
    ['CoreEL Technology Workshop on Vivado', 'Hands-on institute-level workshop on Vivado Design Suite with CoreEL Technologies and Xilinx covering FPGA implementation.'],
    ['Seminar on Scope of Embedded Systems (with Vector India)', 'Industry career insights into embedded systems applications and real-world expectations.'],
    ['Workshop on Industrial Fault Indication System using 8051', 'Three-day hands-on workshop on Industrial Fault Indication System with SMS alert using 8051 Microcontroller.'],
    ['Case Study on ADAS using CNN', 'Case study session exposing students to AI applications in automotive ADAS systems.'],
    ['Seminar on Deep Learning Deployment on Raspberry Pi 4', 'Hybrid mode seminar in association with MathWorks and DesignTech Systems on deploying AI models on embedded platforms.'],
    ['6th International Conference on Computing (2022)', 'Exposure to global research trends through interactions with experts including IIT Varanasi faculty.'],
];

$archiveEvents = [
    ['VEDQuest 2019 (5–9 March 2019)', 'Five-day workshop for PG students coordinated by Dr. Varsha Harpale and Prof. Anjali Shrivastav.', ['assets/images/mtech/act1.jpg', 'assets/images/mtech/act2.jpg']],
    ['LaTeX Workshop by PG Students (23 March 2019)', 'One-day workshop conducted by PG Students Mr. Darshit Suratwala and Aishwarya Samudra for UG students.', ['assets/images/mtech/act3.jpg', 'assets/images/mtech/act4.jpg']],
    ['VLSI Design and Submicron Technology (18–22 Feb 2019)', 'One-week program at MIT-WPU in association with IIT Guwahati attended by 7 PG students.', ['assets/images/mtech/act5.jpg']],
    ['Guest Lecture Series (23–24 April 2019)', 'Microelectronics (Dr. Abhay Chopade, VIT Pune), ML for Embedded System (Mrs. Deepa Abin, PCCOE), Electronics Automotive Systems (P. V. Sontakke), RTOS (Manish Narkhede).', ['assets/images/mtech/act6.jpg', 'assets/images/mtech/act7.jpg', 'assets/images/mtech/act8.jpg']],
    ['System Design Flow Using Zynq (28–29 June 2016)', 'Conducted with CoreEL Technologies Pune by Mr. Mayur Deshmukh and coordinated by Mrs. V. K. Harpale.', ['assets/images/mtech/act9.jpg']],
    ['Low Power IC Design using HSPICE (26–27 Feb 2016)', 'SPPU QIP State Level Workshop coordinated by Mrs. V. S. Bendre and Mr. U. R. Shirode.', ['assets/images/mtech/act10.jpg']],
    ['Exploring Signal Processing Workshops (2015 & 2016)', 'One-day workshops for TE, ME students and staff under Signal Processing SIG.', ['assets/images/mtech/act11.jpg', 'assets/images/mtech/act12.jpg', 'assets/images/mtech/act13.jpg', 'assets/images/mtech/act14.jpg']],
    ['Reconfigurable Computing Workshops (2013 & 2014)', 'Three-day workshops under VLSI & Embedded Systems SIG with Dr. S. U. Bhandari.', ['assets/images/mtech/act15.jpg', 'assets/images/mtech/act16.jpg', 'assets/images/mtech/act18.jpg', 'assets/images/mtech/act19.jpg']],
    ['Mini Project & LaTeX Workshops (2013)', 'Signal Processing Mini-Project workshop (24 Sep 2013) & LaTeX workshop by Dr. J. S. Umale and Dr. S. U. Bhandari (10 Oct 2013).', ['assets/images/mtech/act17.jpg', 'assets/images/mtech/act20.jpg']],
    ['VED-QUEST 2014 (11–13 April 2014)', 'Three-day event convened by Dr. S. U. Bhandari featuring sessions from RLARD, Xilinx Hyderabad, and C-DAC Pune with OMAP SoC & Visual TCAD demos.', ['assets/images/mtech/act21.jpg', 'assets/images/mtech/act22.jpg']],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">M.Tech Activities</span></nav>
<h1 class="page-title">M.Tech Activities</h1>
<p class="page-subtitle">STTPs, Conferences, Industrial Visits, Workshops, and Guest Lectures</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-calendar-days"></i> Recent Workshops, STTPs &amp; Industrial Visits</h2>
</div>
<?php foreach ($recentActivities as $idx => $act): ?>
  <div class="<?= $idx < count($recentActivities) - 1 ? 'mb-4 pb-4 border-bottom' : '' ?>">
    <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);"><?= e($act['title']) ?></h3>
    <p class="small text-secondary mb-3" style="text-align: justify;"><?= e($act['desc']) ?></p>
    <div class="row <?= count($act['imgs']) === 1 ? 'row-cols-1' : 'row-cols-1 row-cols-md-2' ?> g-3">
      <?php foreach ($act['imgs'] as $im): ?>
        <div class="col">
          <div class="gallery-card" data-lightbox-caption="<?= e($im['cap']) ?>" data-lightbox-src="<?= e($im['src']) ?>">
            <img alt="<?= e($im['cap']) ?>" class="gallery-thumb" decoding="async" loading="lazy" src="<?= e($im['src']) ?>"/>
            <div class="gallery-caption"><?= e($im['cap']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chalkboard"></i> Seminars, FDPs &amp; Technical Trainings</h2>
</div>
<div class="outcome-items-list">
<?php foreach ($seminarsNoPhoto as $idx => [$title, $desc]): ?>
  <div class="outcome-row"><span class="outcome-code-tag"><?= e(str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)) ?></span><div class="outcome-desc-text"><strong><?= e($title) ?>:</strong> <?= e($desc) ?></div></div>
<?php endforeach; ?>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-clock-rotate-left"></i> Archive: VEDQuest, Guest Lectures &amp; PG Workshops</h2>
</div>
<?php foreach ($archiveEvents as $idx => [$title, $desc, $imgs]): ?>
  <div class="<?= $idx < count($archiveEvents) - 1 ? 'mb-4 pb-4 border-bottom' : '' ?>">
    <h3 class="h6 fw-bold mb-1" style="color: var(--pccoe-navy);"><?= e($title) ?></h3>
    <p class="small text-secondary mb-3"><?= e($desc) ?></p>
    <div class="row row-cols-1 row-cols-sm-2 <?= count($imgs) > 2 ? 'row-cols-md-4' : '' ?> g-3">
      <?php foreach ($imgs as $i => $src): ?>
        <div class="col">
          <div class="gallery-card" data-lightbox-caption="<?= e($title . ' (' . ($i + 1) . ')') ?>" data-lightbox-src="<?= e($src) ?>">
            <img alt="<?= e($title) ?>" class="gallery-thumb" decoding="async" loading="lazy" src="<?= e($src) ?>"/>
          </div>
        </div>
      <?php endforeach; ?>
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
