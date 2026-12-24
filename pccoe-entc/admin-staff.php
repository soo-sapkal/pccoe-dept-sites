<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'E&TC Admin Staff - Lab Assistants & Support | PCCoE';
$pageDescription = 'Directory of administrative and laboratory support staff in the E&TC Department at PCCOE.';
$pageKeywords    = 'PCCOE E&TC admin staff, lab assistants';
$sidebarSection  = 'people';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span>People</span> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Admin Staff Profile</span></nav>
<h1 class="page-title">Admin &amp; Technical Staff Profile</h1>
<p class="page-subtitle">Dedicated laboratory assistants, clerical staff, and technical support personnel powering E&amp;TC operations</p>
</div>
</section>
<div class="elem-container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-users-cog"></i> Admin &amp; Lab Support Team</h2>
<span class="content-card-badge">14 Staff Members</span>
</div>
<div class="faculty-toolbar-card"><div class="faculty-search-row"><div class="faculty-search-box"><i aria-hidden="true" class="fa-solid fa-magnifying-glass"></i><input class="faculty-search-input" data-filter-input=".staff-filter-item" placeholder="Search admin staff by name, role, qualification..." type="text"/><button aria-label="Clear search" class="faculty-search-clear" type="button"><i class="fa-solid fa-xmark"></i></button></div></div><div class="faculty-results-bar"><div class="faculty-count-text">Showing <strong data-visible-count="">14</strong> of <strong>14</strong> staff members</div><button class="reset-filters-btn" type="button"><i class="fa-solid fa-rotate-left"></i> Reset Filters</button></div></div>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. N. P. Sonar" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/n-p-sonar.webp"/></div>
<h3 class="faculty-name">Mrs. N. P. Sonar</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in Electronics &amp; Communication Engg.</div>
<div class="faculty-tags"><span class="faculty-tag">22+ Years</span></div>
<div class="small text-muted mb-2">neena.sonar@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:neena.sonar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. G. D. Sandbhor" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/g-d-sandbhor.webp"/></div>
<h3 class="faculty-name">Mrs. G. D. Sandbhor</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in Electronics Engg</div>
<div class="faculty-tags"><span class="faculty-tag">19+ Years</span></div>
<div class="small text-muted mb-2">gauri.sandbhor@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:gauri.sandbhor@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. M. M. Chavan" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/m-m-chavan.webp"/></div>
<h3 class="faculty-name">Mrs. M. M. Chavan</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in Telecommunication</div>
<div class="faculty-tags"><span class="faculty-tag">20+ Years</span></div>
<div class="small text-muted mb-2">meenakshi.chavan@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:meenakshi.chavan@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. A. N. Mhaske" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/a-n-mhaske.webp"/></div>
<h3 class="faculty-name">Mrs. A. N. Mhaske</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in E&amp;TC</div>
<div class="faculty-tags"><span class="faculty-tag">17+ Years</span></div>
<div class="small text-muted mb-2">ashwini.mhaske@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:ashwini.mhaske@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. M. P. Chinchkar" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/m-p-chinchkar.webp"/></div>
<h3 class="faculty-name">Mrs. M. P. Chinchkar</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in Electrical</div>
<div class="faculty-tags"><span class="faculty-tag">21+ Years</span></div>
<div class="small text-muted mb-2">manisha.chinchkar@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:manisha.chinchkar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. M. T. Shelke" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/m-t-shelke.webp"/></div>
<h3 class="faculty-name">Mrs. M. T. Shelke</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in Electronics</div>
<div class="faculty-tags"><span class="faculty-tag">12+ Years</span></div>
<div class="small text-muted mb-2">meenakshi.shelke@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:meenakshi.shelke@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Ms. S. A. Dhaware" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/s-a-dhaware.webp"/></div>
<h3 class="faculty-name">Ms. S. A. Dhaware</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in E&amp;TC</div>
<div class="faculty-tags"><span class="faculty-tag">9+ Years</span></div>
<div class="small text-muted mb-2">sneha.dhaware@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:sneha.dhaware@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. Manoj Balasaheb Thorat" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/manoj-balasaheb-thorat.webp"/></div>
<h3 class="faculty-name">Mr. Manoj Balasaheb Thorat</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">Diploma in Electrical Engineering</div>
<div class="faculty-tags"><span class="faculty-tag">10+ Years</span></div>
<div class="small text-muted mb-2">manoj.thorat@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:manoj.thorat@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a><a class="faculty-btn outline" href="https://sites.google.com/pccoepune.org/manojthorat" rel="noopener" target="_blank"><i class="fa-solid fa-globe"></i> Personal Website</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. Mangesh S. Garade" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/mangesh-s-garade.webp"/></div>
<h3 class="faculty-name">Mr. Mangesh S. Garade</h3>
<div class="faculty-designation">Lab Assistant</div>
<div class="faculty-degree">ITI (Electronics) &amp; B.Com.</div>
<div class="faculty-tags"><span class="faculty-tag">4 Years</span></div>
<div class="small text-muted mb-2">mangesh.garade@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:mangesh.garade@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. Junaid Shaikh" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/junaid-shaikh.webp"/></div>
<h3 class="faculty-name">Mr. Junaid Shaikh</h3>
<div class="faculty-designation">Lab Asst.</div>
<div class="faculty-degree">ITI Electrical</div>
<div class="faculty-tags"><span class="faculty-tag">3 Years</span></div>
<div class="small text-muted mb-2">junaid.shaikh@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:junaid.shaikh@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. D. R. Dashpute" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/d-r-dashpute.webp"/></div>
<h3 class="faculty-name">Mr. D. R. Dashpute</h3>
<div class="faculty-designation">Sr. Clerk</div>
<div class="faculty-degree">B. A.</div>
<div class="faculty-tags"><span class="faculty-tag">21+ Years</span></div>
<div class="small text-muted mb-2">deepak.dashpute@pccoepune.org</div>
<div class="faculty-actions"><a class="faculty-btn primary" href="mailto:deepak.dashpute@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. S. S. Kumbhar" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/s-s-kumbhar.webp"/></div>
<h3 class="faculty-name">Mr. S. S. Kumbhar</h3>
<div class="faculty-designation">Lab Attendant</div>
<div class="faculty-degree">Vocational Diploma (Elect.)</div>
<div class="faculty-tags"><span class="faculty-tag">22+ Years</span></div>
<div class="small text-muted mb-2"></div>
<div class="faculty-actions"></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. V. V. Waghere" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/v-v-waghere.webp"/></div>
<h3 class="faculty-name">Mr. V. V. Waghere</h3>
<div class="faculty-designation">Attendant</div>
<div class="faculty-degree">S. S. C</div>
<div class="faculty-tags"><span class="faculty-tag">15+ Years</span></div>
<div class="small text-muted mb-2"></div>
<div class="faculty-actions"></div>
</article>
</div>
<div class="col staff-filter-item">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mr. J. B. Bambe" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/teachers/adminfaculty/j-b-bambe.webp"/></div>
<h3 class="faculty-name">Mr. J. B. Bambe</h3>
<div class="faculty-designation">Attendant</div>
<div class="faculty-degree">S. S. C</div>
<div class="faculty-tags"><span class="faculty-tag">5+ Years</span></div>
<div class="small text-muted mb-2"></div>
<div class="faculty-actions"></div>
</article>
</div></div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
