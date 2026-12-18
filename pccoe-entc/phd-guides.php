<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Ph.D. Guides & Vacancy Position - E&TC | PCCOE';
$pageDescription = 'Approved Ph.D. research guides, specializations, scholars registered/completed, and academic profiles at PCCOE E&TC Research Centre.';
$pageKeywords    = 'Ph.D. Guides, Research Supervisors, Vacancy Position, PCCOE E&TC';
$sidebarSection  = 'phd';

$guides = [
    [
        'sr' => '01',
        'img' => 'assets/images/teachers/chopade.webp',
        'name' => 'Dr. N. B. Chopade',
        'role' => 'Professor, Dean Academics | Ph.D. (Electronics Engg.) | Exp. 27+ Yrs.',
        'email' => 'nilkanth.chopade@pccoepune.org',
        'spec' => 'Signal Processing & Communication',
        'reg' => '10',
        'comp' => '07',
        'scholar' => 'https://scholar.google.co.in/citations?user=E-bWVrUAAAAJ&hl=en',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=25957914200',
    ],
    [
        'sr' => '02',
        'img' => 'assets/images/teachers/subhandari.webp',
        'name' => 'Dr. S. U. Bhandari',
        'role' => 'Dean FDW & Professor | Ph.D (Electronics Engg) | Exp. 22+ Years',
        'email' => 'sheetal.bhandari@pccoepune.org',
        'spec' => 'VLSI & Reconfigure Computing',
        'reg' => '06',
        'comp' => '04',
        'scholar' => 'https://scholar.google.co.in/citations?user=vLU9b80AAAAJ&hl=en',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=24829474600',
    ],
    [
        'sr' => '03',
        'img' => 'assets/images/teachers/harpale.webp',
        'name' => 'Dr. V. K. Harpale',
        'role' => 'Dean QA & Associate Professor | Ph.D (E&TC) | Exp. 21+ Years',
        'email' => 'varsha.harpale@pccoepune.org',
        'spec' => 'VLSI & Embedded Systems, Biomedical Engg',
        'reg' => '03',
        'comp' => '00',
        'scholar' => '',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=55508826725',
    ],
    [
        'sr' => '04',
        'img' => 'assets/images/teachers/rajani.webp',
        'name' => 'Dr. P. K. Rajani',
        'role' => 'Dean IEN & Associate Professor | Ph.D (E&TC) | Exp. 21+ Years',
        'email' => 'rajani.pk@pccoepune.org',
        'spec' => 'Signal Processing, AI/ML, Bioinspired Algorithms',
        'reg' => '03',
        'comp' => '00',
        'scholar' => 'https://scholar.google.com/citations?user=u8P09CMAAAAJ&hl=en',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=57121666600',
    ],
    [
        'sr' => '05',
        'img' => 'assets/images/teachers/bendre.webp',
        'name' => 'Dr. Varsha S Bendre',
        'role' => 'Associate Dean Academics & Associate Professor | Ph.D (Electronics) | Exp. 20+ Years',
        'email' => 'varsha.bendre@pccoepune.org',
        'spec' => 'Signal processing, Microelectronics, Low Power VLSI Design',
        'reg' => '03',
        'comp' => '00',
        'scholar' => 'https://scholar.google.com/citations?user=BiaEaHMAAAAJ&hl=en',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=57190013897',
    ],
    [
        'sr' => '06',
        'img' => 'assets/images/teachers/dysakhare.webp',
        'name' => 'Dr. Dipti Y. Sakhare',
        'role' => 'Professor and HOD (E&TC) | Ph.D (Electronics Engineering) | Exp. 21+ Years',
        'email' => 'dysakhare@mitaoe.ac.in',
        'spec' => 'Digital Systems, Signal Processing, NLP',
        'reg' => '01',
        'comp' => '00',
        'scholar' => '',
        'scopus' => '',
    ],
    [
        'sr' => '07',
        'img' => 'assets/images/teachers/jskulkarni.webp',
        'name' => 'Dr. Jyoti Kulkarni',
        'role' => 'Associate Dean SDW & Associate Professor | Ph.D (E&TC) | Exp. 21+ Years',
        'email' => 'jyoti.kulkarni@pccoepune.org',
        'spec' => 'Microprocessors, Image Processing, Image Fusion',
        'reg' => '00',
        'comp' => '00',
        'scholar' => 'https://scholar.google.com/citations?user=BwXW0lYAAAAJ&hl=en',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=57201639352',
    ],
    [
        'sr' => '08',
        'img' => 'assets/images/teachers/shirode.webp',
        'name' => 'Dr. U. R. Shirode',
        'role' => 'Associate Dean R & D & Assistant Professor | Ph.D | Exp. 9+ Years',
        'email' => 'ujjwal.shirode@pccoepune.org',
        'spec' => 'VLSI Design',
        'reg' => '01',
        'comp' => '00',
        'scholar' => '',
        'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=57410006200',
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
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="phd-entc.php">Ph.D. Research Centre</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Ph.D. Guides &amp; Vacancy</span></nav>
<h1 class="page-title">Ph.D. Guides &amp; Vacancy Position</h1>
<p class="page-subtitle">Approved SPPU Research Supervisors in Electronics &amp; Telecommunication Engineering</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-users"></i> Ph.D. Guides and Vacancy Position in E&amp;TC Engineering</h2>
<span class="content-card-badge">8 Approved Guides</span>
</div>
<div class="bos-table-wrap table-responsive">
<table class="bos-table"><caption class="visually-hidden">Approved Ph.D. Research Guides (Sr. No., Photo, Approved Research Guides, Specialization, Scholars Registered, Scholars Completed, Profile)</caption>
<thead>
  <tr>
    <th>Sr. No.</th>
    <th>Photo</th>
    <th>Approved Research Guides</th>
    <th>Specialization</th>
    <th>Scholars Registered</th>
    <th>Scholars Completed</th>
    <th>Profile of Guides</th>
  </tr>
</thead>
<tbody>
<?php foreach ($guides as $g): ?>
  <tr>
    <td class="fw-bold"><?= e($g['sr']) ?></td>
    <td>
      <img alt="<?= e($g['name']) ?>" class="rounded border shadow-sm" decoding="async" loading="lazy" src="<?= e($g['img']) ?>" style="width: 64px; height: 74px; object-fit: cover;"/>
    </td>
    <td>
      <div class="fw-bold" style="color: var(--pccoe-navy);"><?= e($g['name']) ?></div>
      <div class="small text-secondary"><?= e($g['role']) ?></div>
      <div class="small text-muted text-break">Email: <a href="mailto:<?= e($g['email']) ?>"><?= e($g['email']) ?></a></div>
    </td>
    <td><?= e($g['spec']) ?></td>
    <td class="fw-semibold text-center"><?= e($g['reg']) ?></td>
    <td class="fw-semibold text-center"><?= e($g['comp']) ?></td>
    <td>
      <div class="d-flex flex-column gap-1">
        <?php if ($g['scholar'] !== ''): ?>
          <a class="badge bg-light text-primary border text-decoration-none py-1 px-2" href="<?= e($g['scholar']) ?>" rel="noopener noreferrer" target="_blank">Google Scholar</a>
        <?php endif; ?>
        <?php if ($g['scopus'] !== ''): ?>
          <a class="badge bg-light text-primary border text-decoration-none py-1 px-2" href="<?= e($g['scopus']) ?>" rel="noopener noreferrer" target="_blank">Scopus Profile</a>
        <?php endif; ?>
        <?php if ($g['scholar'] === '' && $g['scopus'] === ''): ?>
          <span class="small text-muted">—</span>
        <?php endif; ?>
      </div>
    </td>
  </tr>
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
