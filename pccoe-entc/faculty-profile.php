<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Faculty Profiles - E&TC Department | PCCOE';
$pageDescription = 'Complete directory of E&TC faculty at PCCOE Pune with qualifications, research interests, and academic profiles.';
$pageKeywords    = 'PCCOE E&TC faculty, professors, Google Scholar, Scopus';
$sidebarSection  = 'people';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span>People</span> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Faculty Profile</span></nav>
<h1 class="page-title">Faculty Profile</h1>
<p class="page-subtitle">Meet our 41 dedicated Professors, Associate Professors, and Assistant Professors driving academic &amp; research excellence</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chalkboard-user"></i> Meet Our Faculty Team</h2>
</div>
<div class="faculty-toolbar-card"><div class="faculty-search-row"><div class="faculty-search-box"><i aria-hidden="true" class="fa-solid fa-magnifying-glass"></i><input class="faculty-search-input" data-filter-input=".faculty-filter-item" placeholder="Search by name, area of interest, qualification..." type="text"/><button aria-label="Clear search" class="faculty-search-clear" type="button"><i class="fa-solid fa-xmark"></i></button></div></div><div class="faculty-filter-groups"><div class="filter-group-row"><span class="filter-group-label">Filter by Role:</span><div class="filter-pill-wrap" data-filter-group=".faculty-filter-item"><button class="filter-pill active" data-category-filter="all" type="button">All <span class="pill-count">41</span></button><button class="filter-pill" data-category-filter="senior" type="button">Professors &amp; Deans <span class="pill-count">13</span></button><button class="filter-pill" data-category-filter="associate" type="button">Associate Prof. <span class="pill-count">6</span></button><button class="filter-pill" data-category-filter="assistant" type="button">Assistant Prof. <span class="pill-count">28</span></button></div></div></div><div class="faculty-results-bar justify-content-end"><button class="reset-filters-btn" type="button"><i class="fa-solid fa-rotate-left"></i> Reset Filters</button></div></div>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
<div class="col faculty-filter-item" data-category="senior associate">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. A. B. Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/ajit-b-patil-profile.webp"/>
</div>
<h3 class="faculty-name">Dr. A. B. Patil</h3>
<div class="faculty-designation">Associate Dean III - Industry and Institute Interaction &amp; HoD E&amp;TC, Associate Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">ajit.patil@pccoepune.org</div>
<div class="faculty-degree">M.E.(P.E.), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>26+ Years</span>
<span class="faculty-tag">Power Electronics and Communication</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ajit.patil@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://ajitpatil.wixsite.com/portfolio" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=kqFxnV8AAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57209862179" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. N. B. Chopade" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/n-b-chopade.webp"/>
</div>
<h3 class="faculty-name">Dr. N. B. Chopade</h3>
<div class="faculty-designation">Deputy Director &amp; Dean Administration &amp; Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">nilkanth.chopade@pccoepune.org</div>
<div class="faculty-degree">Ph.D (Electronics Engg)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>29+ Years</span>
<span class="faculty-tag">Signal Processing &amp; Communication</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:nilkanth.chopade@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://nilkanthchopade.wixsite.com/portfolio" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=E-bWVrUAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=25957914200" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://publons.com/researcher/4000046/nilkanth-chopade/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-5736-2713" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. S. U. Bhandari" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-u-bhandari.webp"/>
</div>
<h3 class="faculty-name">Dr. S. U. Bhandari</h3>
<div class="faculty-designation">Dean Faculty Development and Welfare (FDW) &amp; Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">sheetal.bhandari@pccoepune.org</div>
<div class="faculty-degree">Ph.D (Electronics Engg)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>22+ Years</span>
<span class="faculty-tag">VLSI &amp; Reconfigure Computing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sheetal.bhandari@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sheetalbhandari.weebly.com/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=vLU9b80AAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=24829474600" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/AFQ-3333-2022" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-8942-4533" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. M. T. Kolte" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/m-t-kolte.webp"/>
</div>
<h3 class="faculty-name">Dr. M. T. Kolte</h3>
<div class="faculty-designation">Dean Library and Learning Resource Development &amp; Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">mtkolte@yahoo.com</div>
<div class="faculty-degree">Ph.D (Electronics Engg.)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>27+ Years</span>
<span class="faculty-tag">Signal Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:mtkolte@yahoo.com"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://mtkolte.wixsite.com/website" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=NjnYY2oAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=36107009000" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/2043061" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-6631-5529" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. S. L. Tade" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-l-tade.webp"/>
</div>
<h3 class="faculty-name">Dr. S. L. Tade</h3>
<div class="faculty-designation">Controller of Examinations &amp; Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">sunil.tade@pccoepune.org</div>
<div class="faculty-degree">B.E.(E&amp;Tc) M.E. (Bio. Instru.) Ph.D (E &amp;Tc)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>25+ Years</span>
<span class="faculty-tag">Signal &amp; Image Processing, Machine Learning, Deep Learning</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sunil.tade@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="http://suniltade.website2.me/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=EJaQWd0AAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=56891478400" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior associate">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. A. R. Suryawanshi" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/a-r-suryawanshi.webp"/>
</div>
<h3 class="faculty-name">Dr. A. R. Suryawanshi</h3>
<div class="faculty-designation">Associate Dean of Higher Education and Competitive Exam Cell (विजिगीषा) &amp; Associate Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">ashok.suryawanshi@pccoepune.org</div>
<div class="faculty-degree">B.E. (Electronics), M.E. Elect. (Industrial Electronics), Ph.D. (E&amp;Tc)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>29+ Years</span>
<span class="faculty-tag">Power Electronics and Renewable energy</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ashok.suryawanshi@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/arsuryawanshi/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=OL5u0bMAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57193739253" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior associate">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. V. K. Harpale" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/varsha-k-harpale.webp"/>
</div>
<h3 class="faculty-name">Dr. V. K. Harpale</h3>
<div class="faculty-designation">Dean QA &amp; Associate Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">varsha.harpale@pccoepune.org</div>
<div class="faculty-degree">Ph.D (Electronics and Telecommunication)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>21+ Years</span>
<span class="faculty-tag">VLSI &amp; Embedded Systems, Biomedical Engg</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:varsha.harpale@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://varshaharpale.weebly.com/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=So_XI2AAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=56891625600" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/AAT-5575-2020" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-3537-5246" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior associate">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. P. K. Rajani" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/p-k-rajani.webp"/>
</div>
<h3 class="faculty-name">Dr. P. K. Rajani</h3>
<div class="faculty-designation">Dean Innovation and Entrepreneurship (IEN) &amp; Associate Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">rajani.pk@pccoepune.org</div>
<div class="faculty-degree">M.E(Electronics-Digital Systems), Ph.D (E&amp;TC)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>21+ Years</span>
<span class="faculty-tag">Signal Processing, AI/ML, Bioinspired Algorithms, Data Structures</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:rajani.pk@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://rajanipk.weebly.com/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=zN-z9FYAAAAJ&amp;hl=en&amp;oi=ao" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57193553259" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://publons.com/researcher/3769281/rajani-pk" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="http://orcid.org/0000-0003-3635-2094" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior associate">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. Varsha S Bendre" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/varsha-s-bendre.webp"/>
</div>
<h3 class="faculty-name">Dr. Varsha S Bendre</h3>
<div class="faculty-designation">Associate Dean Academics - II &amp; Associate Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">varsha.bendre@pccoepune.org</div>
<div class="faculty-degree">B. E. (E&amp;TC) M.E. (Electronics), Ph.D (Electronics)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>20+ Years</span>
<span class="faculty-tag">Signal processing, Microelectronics, Low Power VLSI Design</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:varsha.bendre@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://varshaa-bendre.github.io/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=cXjs6CYAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=56891371800" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/AAQ-4245-2021" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0003-0290-652X" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior associate">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. D. S. Khurge" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/drkhurge.webp"/>
</div>
<h3 class="faculty-name">Dr. D. S. Khurge</h3>
<div class="faculty-designation">Associate Dean R &amp; D - I &amp; Associate Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">dipti.khurge@pccoepune.org</div>
<div class="faculty-degree">M.Tech ( Electronics), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>18+ Years</span>
<span class="faculty-tag">Digital System Design, VLSI Design</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:dipti.khurge@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://diptikhurge.wixsite.com/drdsk" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=fD8UbDUAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=56891418600" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/AAO-4841-2021" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-8475-6099" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. Suwarna Shete" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/suwarna-shete.webp"/>
</div>
<h3 class="faculty-name">Dr. Suwarna Shete</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">suvarna.shete@pccoepune.org</div>
<div class="faculty-degree">ME (Electrical Power Systems), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>17+ Years</span>
<span class="faculty-tag">Renewable Energy, Battery Management, EV</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:suvarna.shete@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/suwarna-shete/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?view_op=new_articles&amp;hl=en&amp;imq=Suvarna+Shete#" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. A. S. Pawar" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/a-s-pawar.webp"/>
</div>
<h3 class="faculty-name">Dr. A. S. Pawar</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">aarti.pawar@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Electronics), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>19+ Years</span>
<span class="faculty-tag">Renewable energy, Solar System and embedded System</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:aarti.pawar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/aartipawar/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?hl=en&amp;authuser=3&amp;user=WGrTLisAAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. P. A. Jog" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/p-a-jog.webp"/>
</div>
<h3 class="faculty-name">Dr. P. A. Jog</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">pranjal.jog@pccoepune.org</div>
<div class="faculty-degree">ME (Electrical Power Systems), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>18+ Years</span>
<span class="faculty-tag">Wireless power transfer for EV charging</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:pranjal.jog@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://pranjaljog.com/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/scholar?hl=en&amp;as_sdt=0%2C5&amp;q=Pranjal+Jog&amp;btnG=" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. A. A. Shrivastav" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/a-a-shrivastav.webp"/>
</div>
<h3 class="faculty-name">Dr. A. A. Shrivastav</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">anjali.shrivastav@pccoepune.org</div>
<div class="faculty-degree">M.Tech (VLSI), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>15+ Years</span>
<span class="faculty-tag">VLSI</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:anjali.shrivastav@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/anjalishrivastav" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=lyJWX2IAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. Swati P. Jagtap" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/swati-p-jagtap.webp"/>
</div>
<h3 class="faculty-name">Dr. Swati P. Jagtap</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">swati.jagtap@pccoepune.org</div>
<div class="faculty-degree">ME. (Digital Systems), Ph.D (Electronics and Telecommunication)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>15+ Years</span>
<span class="faculty-tag">Signal Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:swati.jagtap@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/swatijagtap/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=ev9DNtgAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. P. R. Sonawane" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/pramodsir2023.webp"/>
</div>
<h3 class="faculty-name">Dr. P. R. Sonawane</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">pramod.sonawane@pccoepune.org</div>
<div class="faculty-degree">M.E. (Microwave), Ph.D (Electronics and Telecommunication)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>13+ Years</span>
<span class="faculty-tag">Deep Learning, Renewable Energy, Drone Technology</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:pramod.sonawane@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/pramodsonawane/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=oAZrSu0AAAAJ&amp;hl=en&amp;authuser=1" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=58144131800" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/AFF-7192-2022" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-5011-7379" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. A. S. Shinde" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/ashwini-s-shinde.webp"/>
</div>
<h3 class="faculty-name">Dr. A. S. Shinde</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">ashwini.shinde@pccoepune.org</div>
<div class="faculty-degree">M.E. (Electronics), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>15+ Years</span>
<span class="faculty-tag">Speech Processing,Signal Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ashwini.shinde@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/ashwinishinde/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=2FxCe3YAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57540758500" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/HJJ-0568-2023" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-9388-3345" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. S. D. Nagarale" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-d-nagarale.webp"/>
</div>
<h3 class="faculty-name">Dr. S. D. Nagarale</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">satyashil.nagrale@pccoepune.org</div>
<div class="faculty-degree">M.Tech (VLSI Systems), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>15+ Years</span>
<span class="faculty-tag">AI,VLSI,Data Science,BMS</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:satyashil.nagrale@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (4)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://satyashilnagrale.wixsite.com/website" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?hl=en&amp;user=MY3wWqsAAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/AEY-1717-2022" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0003-1080-3870" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. K. B. Kotangale" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/k-b-kotangale.webp"/>
</div>
<h3 class="faculty-name">Dr. K. B. Kotangale</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">kapil.kotangale@pccoepune.org</div>
<div class="faculty-degree">M.Tech (Electronic Instrumentation), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>12+ Years</span>
<span class="faculty-tag">Communication, Analog &amp; Digital electronics</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:kapil.kotangale@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/kapilkotangale/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=Xio_GGEAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. M. M. Narkhede" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/m-m-narkhede.webp"/>
</div>
<h3 class="faculty-name">Dr. M. M. Narkhede</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">manish.narkhede@pccoepune.org</div>
<div class="faculty-degree">M.Tech (Electronics), Ph.D (E&amp;TC Engg.)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>12+ Years</span>
<span class="faculty-tag">Automotive Electronics, Embedded Systems, AI, Computer Vision</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:manish.narkhede@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/mmnarkhede" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=GCvQuPIAAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57194040565" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/HIZ-7361-2022" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-5598-5527" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. S. V. Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/swati-patil.webp"/>
</div>
<h3 class="faculty-name">Dr. S. V. Patil</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">swati.patil@pccoepune.org</div>
<div class="faculty-degree">M.E. (E&amp;TC), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>15+ Years</span>
<span class="faculty-tag">Image Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:swati.patil@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (1)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/swati-website/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. G. R. Rahate" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/g-r-rahate.webp"/>
</div>
<h3 class="faculty-name">Dr. G. R. Rahate</h3>
<div class="faculty-designation">Associate Dean Administration - II &amp; Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">ganesh.rahate@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Electronics), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>26+ Years</span>
<span class="faculty-tag">Wireless Communication and Networks, Microwave and Antenna</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ganesh.rahate@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/ganesh-rahate/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=eifslPcAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57204115405" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/ABB-8777-2021" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-5847-5936" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. U. R. Shirode" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/u-r-shirode.webp"/>
</div>
<h3 class="faculty-name">Dr. U. R. Shirode</h3>
<div class="faculty-designation">Associate Dean R &amp; D - I &amp;Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">ujjwal.shirode@pccoepune.org</div>
<div class="faculty-degree">M.Tech (VLSI Design), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>9+ Years</span>
<span class="faculty-tag">VLSI Design</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ujjwal.shirode@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/ujwalshirode/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=9dS4g78AAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57223048011" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/HJA-1594-2022" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-7644-0991" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. P. V. Sontakke" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/p-v-sontakke.webp"/>
</div>
<h3 class="faculty-name">Dr. P. V. Sontakke</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">prakash.sontakke@pccoepune.org</div>
<div class="faculty-degree">M.Tech (Electronic Instrumentation), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>14+ Years</span>
<span class="faculty-tag">Communication, Image Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:prakash.sontakke@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/www-prakashsontakke-pccoepune-/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=lezVJdkAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=57955323200" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/HGE-2900-2022" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0002-7129-7513" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. S. A. Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/s-a-patil.webp"/>
</div>
<h3 class="faculty-name">Dr. S. A. Patil</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">sapatil1912@gmail.com</div>
<div class="faculty-degree">M.E. ( Communication), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>17+ Years</span>
<span class="faculty-tag">Embedded Systems and Microcontroller</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sapatil1912@gmail.com"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (1)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sangitapatil0.wixsite.com/sapsite" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. Rashmi Vishal Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/rashmi-vishal-patil.webp"/>
</div>
<h3 class="faculty-name">Dr. Rashmi Vishal Patil</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">rashmi.patil@pccoepune.org</div>
<div class="faculty-degree">Ph.D (Electronics), M. Tech (Electronics), B.E.(ENTC)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>10+ Years</span>
<span class="faculty-tag">Digital Electronics, VLSI</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:rashmi.patil@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/drrashmipatil/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?hl=en&amp;user=jfsNwD0AAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/my-orcid?orcid=0000-0002-0042-129X" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. Prasad N. Maldhure" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/prasad-n-maldhure.webp"/>
</div>
<h3 class="faculty-name">Dr. Prasad N. Maldhure</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">prasad.maldhure@pccoepune.org</div>
<div class="faculty-degree">ME (Signal Processing), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>12+ Years</span>
<span class="faculty-tag">Biomedical Image processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:prasad.maldhure@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/prasadmaldhure/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?hl=en&amp;user=YzAXvj4AAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-5612-7615" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="senior">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. A. S. Gaadhe" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/a-s-gaadhe.webp"/>
</div>
<h3 class="faculty-name">Dr. A. S. Gaadhe</h3>
<div class="faculty-designation">Associate Dean IIED - II &amp; Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">ajay.gadhe@gmail.com</div>
<div class="faculty-degree">M.Tech (VLSI Tech), Ph.D</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>8+ Years</span>
<span class="faculty-tag">VLSI and Embedded System</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ajay.gadhe@gmail.com"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/ajjaysg/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=ASTDpbwAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. V. A. Kulkarni" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/v-a-kulkarni.webp"/>
</div>
<h3 class="faculty-name">Mrs. V. A. Kulkarni</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">veena.kulkarni@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Signal Processing)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>25+ Years</span>
<span class="faculty-tag">Biomedical Signal Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:veena.kulkarni@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (1)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/veena-vak/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. S. U. Deoghare" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-u-deoghare.webp"/>
</div>
<h3 class="faculty-name">Mrs. S. U. Deoghare</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">seema.deoghare@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Systems)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>17+ Years</span>
<span class="faculty-tag">Speech Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:seema.deoghare@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/seema-deoghare" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=-9BzHPUAAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. S. P. Kadam" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-p-kadam.webp"/>
</div>
<h3 class="faculty-name">Mrs. S. P. Kadam</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">suvarna.gaikwad@pccoepune.org</div>
<div class="faculty-degree">M.Tech (E&amp;TC), Ph.D (Pursuing)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>20+ Years</span>
<span class="faculty-tag">Communication, Microwave Engineering, Antenna</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:suvarna.gaikwad@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/skg/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="http://scholar.google.co.in/citations?user=DxwbRtMAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. S. M. Dhavale" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/s-m-dhavale.webp"/>
</div>
<h3 class="faculty-name">Mrs. S. M. Dhavale</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">sharda.dhvale@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Systems)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>19+ Years</span>
<span class="faculty-tag">Image Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sharda.dhvale@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (5)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/shardadhavale" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?hl=en&amp;user=4X_4TAUAAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=58091270400" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.webofscience.com/wos/author/record/OEP-2737-202" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Web of Science Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/my-orcid?orcid=0000-0002-7951-9395" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. M. S. Bhandarkar" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/m-s-bhandarkar.webp"/>
</div>
<h3 class="faculty-name">Dr. M. S. Bhandarkar</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">mrunalini.bhandarkar@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Systems), Ph.D. (Electronics Engineering)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>19+ Years</span>
<span class="faculty-tag">Speech Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:mrunalini.bhandarkar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/mrunalinibhandarkar/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=4paBKGUAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0003-4403-4010" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. S. Y. Sawant" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/sonali-sawant.webp"/>
</div>
<h3 class="faculty-name">Mrs. S. Y. Sawant</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">sonali.sawant@pccoepune.org</div>
<div class="faculty-degree">M.E. (Signal processing), Ph.D (Pursuing)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>19+ Years</span>
<span class="faculty-tag">Signal processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sonali.sawant@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/sonali-bhapkar-sawant/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=KnO5opAAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0003-1715-2572" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mr. S. S. Ayane" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/swapnil-ayane.webp"/>
</div>
<h3 class="faculty-name">Mr. S. S. Ayane</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">swapnil.ayane@pccoepune.org</div>
<div class="faculty-degree">M.E. (Digital Electronics), Ph.D (Pursuing)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>14+ Years</span>
<span class="faculty-tag">Image Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:swapnil.ayane@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/mrswapnilsayane/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.co.in/citations?user=kl_2OTcAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-6693-2933" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. A. V. Bhamare" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/archana-bhamare.webp"/>
</div>
<h3 class="faculty-name">Mrs. A. V. Bhamare</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">archanabhamare1234@gmail.com</div>
<div class="faculty-degree">M. E. (VLSI &amp; Embedded System), Ph.D (Pursuing)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>10+ Years</span>
<span class="faculty-tag">VLSI &amp; Embedded System, Image Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:archanabhamare1234@gmail.com"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/archanabhamare/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?hl=en&amp;authuser=2&amp;user=So_wNSAAAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0000-0001-8630-9671" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Dr. Sonal I. Shirke" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/sonal-i-shirke.webp"/>
</div>
<h3 class="faculty-name">Dr. Sonal I. Shirke</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">sonalshirke@pccoepune.org</div>
<div class="faculty-degree">ME Electronics, Ph.D. (Electronics Engineering)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>19+ Years</span>
<span class="faculty-tag">Communication</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sonalshirke@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/sonal-i-shirke/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?hl=en&amp;user=JJFSqYYAAAA" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. Vaishali Nilesh Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/vaishali-nilesh-patil.webp"/>
</div>
<h3 class="faculty-name">Mrs. Vaishali Nilesh Patil</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">vaishali.patil@pccoepune.org</div>
<div class="faculty-degree">ME (VLSI and EMBEDDED SYSTEM)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>2+ Years</span>
<span class="faculty-tag">Embedded System and Speech Processing</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:vaishali.patil@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/mrsvaishalipatil/home" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=RHbJdC0AAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. Kalpana S. Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/kalpana-s-patil.webp"/>
</div>
<h3 class="faculty-name">Mrs. Kalpana S. Patil</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">kalpana.patil@pccoepune.org</div>
<div class="faculty-degree">M.E. (VLSI &amp; Embedded System), Ph.D (Pursuing)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>8+ Years</span>
<span class="faculty-tag">VLSI &amp; Embedded System, Network Analysis &amp; Synthesis.</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:kalpana.patil@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (4)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/kalpanapatil" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://www.scopus.com/authid/detail.uri?authorId=58920106500-" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Scopus Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?view_op=list_works&amp;hl=en&amp;user=r8WIqV4AAAAJ" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0009-0002-3649-026X" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Mrs. Isha Vyas" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/isha-vyas.webp"/>
</div>
<h3 class="faculty-name">Mrs. Isha Vyas</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">isha.vyas@pccoepune.org</div>
<div class="faculty-degree">MTech Electronics, PhD Pursuing</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>11+ Years</span>
<span class="faculty-tag">Control Systems, Data Analytics</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:isha.vyas@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (3)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/prof-isha-vyas/bio" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=ibnok1IAAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li><li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0009-0003-1782-0806" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Orcid Profile</a></li></ul>
</div></div>
</article>
</div>
<div class="col faculty-filter-item" data-category="assistant">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap">
<img alt="Ms. Vaishnavi Pujari" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/people/faculty-profile/vaishnavi-pujari-profile.webp"/>
</div>
<h3 class="faculty-name">Ms. Vaishnavi Pujari</h3>
<div class="faculty-designation">Assistant Professor</div>
<div class="faculty-card-email text-muted text-break mb-2">vaishnavi.pujari@pccoepune.org</div>
<div class="faculty-degree">ME VLSI and Embedded Systems, Ph.D Pursuing (Electronics Engineering)</div>
<div class="faculty-tags">
<span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>4 years</span>
<span class="faculty-tag">AIML, Robotics, Signals and Systems</span>
</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:vaishnavi.pujari@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
<div class="dropdown">
<button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
<i class="fa-solid fa-link"></i> Profiles (2)
              </button>
<ul class="dropdown-menu shadow-sm"><li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/ms-vaishnavi-vinayak-pujari/" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li><li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=tW9H2i8AAAAJ&amp;hl=en" rel="noopener" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar Profile</a></li></ul>
</div></div>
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
