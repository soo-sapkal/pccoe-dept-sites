<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Alumni Feedback & Testimonials | PCCOE';
$pageDescription = 'Alumni testimonials and student feedback for the M.Tech VLSI & Embedded Systems program at PCCOE Pune.';
$pageKeywords    = 'M.Tech Testimonials, PCCOE Alumni, VLSI Embedded Feedback';
$sidebarSection  = 'mtech';

$testimonials = [
    [
        'name' => 'Shraddha Lad',
        'batch' => 'ME E&TC (VLSI and Embedded Systems) Batch: 2017-19',
        'img' => 'assets/images/mtech/test1.jpg',
        'quote' => 'Greetings all, I being a PG scholar in VLSI and Embedded Systems in PCCOE, research was one of the important fragments of the curriculum which tried me to excel in the field of E&TC. The best piece in my PG course has been the research openings accessible; great supervision, a scope of assets (available software for Embedded, VLSI, hardware kits etc.), openings and motivation to visit gatherings, seminars, and conferences at national and international levels. It significantly improved my technical writing skills and research aptitude.',
    ],
    [
        'name' => 'Aishwarya Samudra',
        'batch' => 'ME E&TC (VLSI and Embedded Systems) Batch: 2018-20',
        'img' => 'assets/images/mtech/test2.jpg',
        'quote' => 'The Department of E&TC is well equipped with labs with all modern amenities and highly experienced staff. The E&TC PG department has an advanced research lab giving access to high-end software tools like Mentor Graphics required for research and projects. As part of my Summer Internship program I was placed at IFM Engineering Pvt. Ltd. Special thanks to Dr. Varsha Harpale ma’am for being my mentor and guiding me throughout this journey.',
    ],
    [
        'name' => 'Prajwal G. Awade',
        'batch' => 'ME E&TC (VLSI & Embedded Systems), Batch 2016 • Placed at Wavelet Technologies & Capgemini',
        'img' => 'assets/images/mtech/test3.jpg',
        'quote' => 'One thing I found most unique with PCCoE is the advanced research lab setup created specifically in VLSI, Embedded and Signal Processing domains with easy access promoting research. I experienced that the staff at PCCoE is very enthusiastic and always encourages working out new ideas. Describing PCCoE institute in one phrase I would say "PCCoE is the institute where success is a tradition".',
    ],
    [
        'name' => 'Supriya Lakade',
        'batch' => 'ME E&TC, Batch 2016 • Project Internship at Cummins India Pvt. Ltd.',
        'img' => 'assets/images/mtech/test4.jpg',
        'quote' => 'I have achieved many milestones of my life throughout my education at PCCoE, having spent 8 years from diploma to post graduation here. The staff is very friendly and makes even the most difficult topics easy to understand, ensuring access to excellent labs and continuous campus placement opportunities.',
    ],
    [
        'name' => 'Abhishek Tiwary',
        'batch' => 'ME E&TC (VLSI & Embedded Systems), 2013-15 • Placed at Sankalp Semiconductor Pvt. Ltd., Bangalore',
        'img' => 'assets/images/mtech/test5.jpg',
        'quote' => 'As an electronics engineer specializing in VLSI and embedded systems, PCCOE provided strong lab facilities with state-of-the-art front-end and back-end EDA tools supported by highly learned and dedicated faculty. The library and academic environment made my journey possible into the core semiconductor industry.',
    ],
    [
        'name' => 'Mayuri Karpe-Wavhal',
        'batch' => 'ME E&TC (VLSI & Embedded Systems), 2012-14 (First Topper, CGPA: 8.17) • Software Engineer at GS Lab, Pune',
        'img' => 'assets/images/mtech/test6.jpg',
        'quote' => 'For bridging academics and the industrial gap, expert seminars, research guidance, and technical workshops were arranged regularly. During my second year I got the opportunity to work at LSI India Pvt. Ltd. My project guide Dr. Sheetal U. Bhandari was the source of motivation, alongside Prof. Varsha K. Harpale for constant support.',
    ],
    [
        'name' => 'Aniruddha Kulkarni',
        'batch' => 'ME E&TC (VLSI & Embedded Systems), 2012-14 • Software Engineer at GS Lab, Pune',
        'img' => 'assets/images/mtech/test7.jpg',
        'quote' => 'Being part of the first post-graduation batch in VLSI and Embedded Systems at PCCOE, the collaborative research community, software/hardware kits for Embedded, VLSI & DSP, and conference support helped me grow tremendously in scientific writing and engineering practice.',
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
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Feedback &amp; Testimonials</span></nav>
<h1 class="page-title">Testimonials &amp; Feedback — M.Tech</h1>
<p class="page-subtitle">Voices of M.Tech VLSI &amp; Embedded Systems Alumni Placed in Core Semiconductor &amp; Embedded Industries</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-comments"></i> Testimonials and Feedback</h2>
</div>
<div class="d-flex flex-column gap-4">
<?php foreach ($testimonials as $t): ?>
  <article class="p-3 p-md-4 rounded-3 border bg-light-subtle">
    <div class="row g-3 align-items-center">
      <div class="col-md-3 text-center">
        <img alt="<?= e($t['name']) ?>" class="rounded-circle border border-3 border-warning shadow-sm" decoding="async" loading="lazy" src="<?= e($t['img']) ?>" style="width: 112px; height: 112px; object-fit: cover;"/>
        <h3 class="h6 fw-bold mt-2 mb-1" style="color: var(--pccoe-navy);"><?= e($t['name']) ?></h3>
        <div class="small text-muted"><?= e($t['batch']) ?></div>
      </div>
      <div class="col-md-9">
        <p class="small text-secondary mb-0" style="text-align: justify;"><i class="fa-solid fa-quote-left text-warning me-2"></i><?= e($t['quote']) ?></p>
      </div>
    </div>
  </article>
<?php endforeach; ?>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
