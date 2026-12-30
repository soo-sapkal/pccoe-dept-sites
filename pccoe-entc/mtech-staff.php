<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Faculty & Staff - VLSI & Embedded Systems | PCCOE';
$pageDescription = 'Meet the experienced faculty and administrative staff of the M.Tech E&TC (VLSI and Embedded Systems) program at PCCOE Pune.';
$pageKeywords    = 'M.Tech Faculty, VLSI Staff, PCCOE E&TC Faculty';
$sidebarSection  = 'mtech';

$mtechFaculty = [
    [
        'name' => 'Dr. N. B. Chopade',
        'designation' => 'Professor and Deputy Director',
        'qualification' => 'Ph.D. (Electronics Engg)',
        'experience' => '29+ Years',
        'interest' => 'Signal Processing & Communication',
        'email' => 'nilkanth.chopade@pccoepune.org',
        'phone' => '9423722805',
        'img' => 'assets/images/shared/faculty/chopade.webp',
        'links' => [
            'Personal Website' => 'https://nilkanthchopade.wixsite.com/portfolio',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?user=E-bWVrUAAAAJ&hl=en',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=25957914200',
            'Web of Science'   => 'https://publons.com/researcher/4000046/nilkanth-chopade/',
            'ORCID'            => 'https://orcid.org/0000-0001-5736-2713',
        ],
    ],
    [
        'name' => 'Dr. S. U. Bhandari',
        'designation' => 'Dean Academics and Professor',
        'qualification' => 'Ph.D. (Electronics Engg)',
        'experience' => '22+ Years',
        'interest' => 'VLSI & Reconfigure Computing',
        'email' => 'sheetal.bhandari@pccoepune.org',
        'img' => 'assets/images/academics/mtech/staff/subhandari.webp',
        'links' => [
            'Personal Website' => 'https://sheetalbhandari.weebly.com/',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?user=vLU9b80AAAAJ&hl=en',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=24829474600',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/AFQ-3333-2022',
            'ORCID'            => 'https://orcid.org/0000-0002-8942-4533',
        ],
    ],
    [
        'name' => 'Dr. M. T. Kolte',
        'designation' => 'HOD and Professor',
        'qualification' => 'Ph.D. (Electronics Engg.)',
        'experience' => '27+ Years',
        'interest' => 'Signal Processing',
        'email' => 'mtkolte@yahoo.com',
        'img' => 'assets/images/academics/mtech/staff/hod-sq.webp',
        'links' => [
            'Personal Website' => 'https://mtkolte.wixsite.com/website',
            'Google Scholar'   => 'https://scholar.google.com/citations?user=NjnYY2oAAAAJ&hl=en',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=36107009000',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/2043061',
            'ORCID'            => 'https://orcid.org/0000-0002-6631-5529',
        ],
    ],
    [
        'name' => 'Dr. V. K. Harpale',
        'designation' => 'M. Tech Coordinator and Associate Professor',
        'qualification' => 'Ph.D (Electronics and Telecommunication)',
        'experience' => '21+ Years',
        'interest' => 'VLSI & Embedded Systems, Biomedical Engg',
        'email' => 'varsha.harpale@pccoepune.org',
        'img' => 'assets/images/shared/faculty/harpale.webp',
        'links' => [
            'Personal Website' => 'https://varshaharpale.weebly.com/',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?user=So_XI2AAAAAJ&hl=en',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=56891625600',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/AAT-5575-2020',
            'ORCID'            => 'https://orcid.org/0000-0002-3537-5246',
        ],
    ],
    [
        'name' => 'Dr. V. S. Bendre',
        'designation' => 'Associate Professor',
        'qualification' => 'B. E. (E&TC), M.E. (Electronics), Ph.D (Electronics)',
        'experience' => '19+ Years',
        'interest' => 'Signal processing, Microelectronics, Low Power VLSI Design',
        'email' => 'varsha.bendre@pccoepune.org',
        'img' => 'assets/images/shared/faculty/bendre.webp',
        'links' => [
            'Personal Website' => 'https://varshaa-bendre.github.io/',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?user=cXjs6CYAAAAJ&hl=en',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=56891371800',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/AAQ-4245-2021',
            'ORCID'            => 'https://orcid.org/0000-0003-0290-652X',
        ],
    ],
    [
        'name' => 'Dr. D. S. Khurge',
        'designation' => 'Associate Professor',
        'qualification' => 'M.Tech (Electronics), Ph.D (Completed 2020)',
        'experience' => '12+ Years',
        'interest' => 'Digital System Design, VLSI Design',
        'email' => 'dipti.khurge@pccoepune.org',
        'img' => 'assets/images/academics/mtech/staff/khurge.webp',
        'links' => [
            'Personal Website' => 'https://diptikhurge.wixsite.com/drdsk',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?user=fD8UbDUAAAAJ&hl=en',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=56891418600',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/AAO-4841-2021',
            'ORCID'            => 'https://orcid.org/0000-0001-8475-6099',
        ],
    ],
    [
        'name' => 'Dr. A. A. Shrivastav',
        'designation' => 'Assistant Professor',
        'qualification' => 'M.Tech (VLSI), Ph.D',
        'experience' => '15+ Years',
        'interest' => 'VLSI',
        'email' => 'anjali.shrivastav@pccoepune.org',
        'img' => 'assets/images/shared/faculty/shriwastav.webp',
        'links' => [
            'Personal Website' => 'https://sites.google.com/view/anjalishrivastav',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?user=lyJWX2IAAAAJ&hl=en',
        ],
    ],
    [
        'name' => 'Dr. S. D. Nagarale',
        'designation' => 'Assistant Professor',
        'qualification' => 'M.Tech (VLSI Systems), Ph.D. (E&TC Engg.)',
        'experience' => '15+ Years',
        'interest' => 'AI, VLSI, Data Science, BMS',
        'email' => 'satyashil.nagrale@pccoepune.org',
        'img' => 'assets/images/academics/mtech/staff/nagarale.webp',
        'links' => [
            'Personal Website' => 'https://satyashilnagrale.wixsite.com/website',
            'Google Scholar'   => 'https://scholar.google.com/citations?hl=en&user=MY3wWqsAAAAJ',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/AEY-1717-2022',
            'ORCID'            => 'https://orcid.org/0000-0003-1080-3870',
        ],
    ],
    [
        'name' => 'Dr. M. M. Narkhede',
        'designation' => 'Assistant Professor',
        'qualification' => 'M.Tech (Electronics), Ph.D (E&TC Engg.)',
        'experience' => '12+ Years',
        'interest' => 'Automotive Electronics, Embedded Systems, AI, Computer Vision',
        'email' => 'manish.narkhede@pccoepune.org',
        'img' => 'assets/images/academics/mtech/staff/narkhede.webp',
        'links' => [
            'Personal Website' => 'https://sites.google.com/view/mmnarkhede',
            'Google Scholar'   => 'https://scholar.google.com/citations?user=GCvQuPIAAAAJ',
            'Scopus'           => 'https://www.scopus.com/authid/detail.uri?authorId=57194040565',
            'Web of Science'   => 'https://www.webofscience.com/wos/author/record/HIZ-7361-2022',
            'ORCID'            => 'https://orcid.org/0000-0002-5598-5527',
        ],
    ],
    [
        'name' => 'Dr. Rashmi Vishal Patil',
        'designation' => 'Assistant Professor',
        'qualification' => 'Ph.D (Electronics), MTech (Electronics), B.E.(ENTC)',
        'experience' => '10+ Years',
        'interest' => 'Digital Electronics, VLSI',
        'email' => 'rashmi.patil@pccoepune.org',
        'img' => 'assets/images/academics/mtech/staff/Rashmi_Patil.webp',
        'links' => [
            'Personal Website' => 'https://sites.google.com/view/rashmivpatil/home',
            'Google Scholar'   => 'https://scholar.google.co.in/citations?hl=en&user=jfsNwD0AAAAJ',
            'ORCID'            => 'https://orcid.org/my-orcid?orcid=0000-0002-0042-129X',
        ],
    ],
    [
        'name' => 'Mr. A. S. Gaadhe',
        'designation' => 'Associate Dean IIED - II & Assistant Professor',
        'qualification' => 'M.Tech (VLSI Tech), Ph.D (Pursuing)',
        'experience' => '8+ Years',
        'interest' => 'VLSI and Embedded System',
        'email' => 'ajay.gadhe@gmail.com',
        'img' => 'assets/images/academics/mtech/staff/gadhe.webp',
        'links' => [
            'Personal Website' => 'https://sites.google.com/view/ajjaysg/',
            'Google Scholar'   => 'https://scholar.google.com/citations?user=ASTDpbwAAAAJ&hl=en',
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
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">M.Tech Faculty &amp; Staff</span></nav>
<h1 class="page-title">Faculty &amp; Staff — M.Tech E&amp;TC</h1>
<p class="page-subtitle">Meet our Faculty &amp; Admin Staff for the M.Tech VLSI and Embedded Systems Program</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chalkboard-user"></i> Meet our Faculty</h2>
</div>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
<?php foreach ($mtechFaculty as $fac): ?>
  <div class="col">
    <article class="faculty-card h-100">
      <div class="faculty-avatar-wrap">
        <img alt="<?= e($fac['name']) ?>" class="faculty-avatar-img" decoding="async" loading="lazy" src="<?= e($fac['img']) ?>"/>
      </div>
      <h3 class="faculty-name"><?= e($fac['name']) ?></h3>
      <div class="faculty-designation"><?= e($fac['designation']) ?></div>
      <div class="small text-secondary text-start mt-2 mb-3">
        <p class="mb-1"><strong>Qualification:</strong> <?= e($fac['qualification']) ?></p>
        <p class="mb-1"><strong>Experience:</strong> <?= e($fac['experience']) ?></p>
        <p class="mb-1"><strong>Area of Interest:</strong> <?= e($fac['interest']) ?></p>
        <?php if (!empty($fac['phone'])): ?><p class="mb-1"><strong>Contact:</strong> <?= e($fac['phone']) ?></p><?php endif; ?>
        <p class="mb-0 text-break"><strong>Email:</strong> <?= e($fac['email']) ?></p>
      </div>
      <div class="mt-auto d-flex flex-wrap gap-1 justify-content-center">
        <?php foreach ($fac['links'] as $label => $url): ?>
          <a class="badge bg-light text-primary border text-decoration-none py-1 px-2" href="<?= e(trim($url)) ?>" rel="noopener noreferrer" target="_blank"><?= e($label) ?></a>
        <?php endforeach; ?>
      </div>
    </article>
  </div>
<?php endforeach; ?>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-user-gear"></i> Admin Staff</h2>
</div>
<div class="row g-3">
  <div class="col-md-6 col-xl-4">
    <article class="faculty-card h-100">
      <div class="faculty-avatar-wrap">
        <img alt="Mrs. N. P. Sonar" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/academics/mtech/staff/sonar.webp"/>
      </div>
      <h3 class="faculty-name">Mrs. N. P. Sonar</h3>
      <div class="faculty-designation">Lab Assistant</div>
      <div class="small text-secondary text-start mt-2">
        <p class="mb-1"><strong>Qualification:</strong> Diploma in Electronics &amp; Communication Engg.</p>
        <p class="mb-1"><strong>Experience:</strong> 13+ Years</p>
        <p class="mb-1"><strong>Contact:</strong> 7387776694</p>
        <p class="mb-0 text-break"><strong>Email:</strong> neena.sonar@pccoepune.org</p>
      </div>
    </article>
  </div>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
