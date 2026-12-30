<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'Student Development & Welfare - PCCOE E&TC Department';
$pageDescription = 'SDW Cell objectives, faculty and student coordinators, and advisors at PCCOE E&TC.';
$pageKeywords    = 'SDW, Student Welfare, NSS, ISR, HSC, Sports, PCCOE E&TC';
$sidebarSection  = 'student';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span>Student Corner</span> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Student Development and Welfare</span></nav>
<h1 class="page-title">Student Development and Welfare</h1>
<p class="page-subtitle">Holistic academic, professional, mental well-being, leadership, and social responsibility initiatives</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-hands-holding-child"></i> E&amp;TC – Student Development &amp; Welfare</h2>
</div>
<p class="text-secondary text-justify">The Student Development and Welfare (SDW) Cell of the Electronics &amp; Telecommunication Department focuses on the holistic development and well-being of students. The cell supports academic growth, professional skill development, career guidance, and mental well-being through structured activities and expert interactions. It also promotes ethical values, leadership qualities, inclusivity, and social responsibility among students.</p>
<div class="p-4 rounded-3 border bg-light mt-3">
<div class="row g-4 align-items-center">
<div class="col-md-3 text-center">
<div class="faculty-avatar-wrap mx-auto"><img alt="Dr. Ashwini S. Shinde" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/ashwini-s-shinde.webp"/></div>
<h3 class="faculty-name mt-2 mb-0">Dr. Ashwini S. Shinde</h3>
<small class="fw-bold text-gold-dark">SDW Coordinator</small>
</div>
<div class="col-md-9">
<h3 class="h5 fw-bold mb-2 text-primary">SDW Coordinator's Desk</h3>
<p class="fst-italic text-secondary mb-0">"The Student Development and Welfare Cell is committed to the holistic development and overall well-being of students. The cell focuses on enhancing technical competence, professional skills, and employability through expert talks, training programs, career guidance, and internship facilitation. Equal importance is given to student welfare by promoting mental well-being, inclusive practices, grievance redressal, and ethical values. Through co-curricular, extracurricular, innovation, leadership, and social responsibility initiatives, the SDW Cell strives to nurture confident, responsible, and industry-ready graduates."</p>
</div>
</div>
</div>
</section>
<section class="content-card">
<div class="content-card-header"><h2 class="content-card-title"><i class="fa-solid fa-bullseye"></i> Objectives &amp; Cells</h2></div>
<div class="pccoe-outcome-card mb-4">
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">1</span><div class="pccoe-outcome-body">Support holistic academic, professional and personal development</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">2</span><div class="pccoe-outcome-body">Enhance technical competence and employability skills</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">3</span><div class="pccoe-outcome-body">Provide career guidance, mentoring and industry exposure</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">4</span><div class="pccoe-outcome-body">Promote student welfare, mental well-being and inclusivity</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">5</span><div class="pccoe-outcome-body">Encourage ethical values, leadership and social responsibility</div></div>
</div>
<div class="row row-cols-2 row-cols-md-4 g-3">
<div class="col"><a class="facility-chip-card text-decoration-none" href="#sdwCoordinators"><span class="facility-chip-icon"><i class="fa-solid fa-heart-pulse" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">Student Welfare</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="etsa.php"><span class="facility-chip-icon"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">ETSA</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="ieee-sps-chapter.php"><span class="facility-chip-icon"><i class="fa-solid fa-award" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">Professional Chapter</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="art-circle.php"><span class="facility-chip-icon"><i class="fa-solid fa-palette" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">Art Circle</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="#sdwCoordinators"><span class="facility-chip-icon"><i class="fa-solid fa-handshake-angle" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">NSS</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="#sdwCoordinators"><span class="facility-chip-icon"><i class="fa-solid fa-seedling" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">ISR</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="#sdwCoordinators"><span class="facility-chip-icon"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">HSC</span></a></div>
<div class="col"><a class="facility-chip-card text-decoration-none" href="#sdwCoordinators"><span class="facility-chip-icon"><i class="fa-solid fa-trophy" aria-hidden="true"></i></span><span class="fw-bold small text-navy-dark">Sports</span></a></div>
</div>
</section>
<section class="content-card" id="sdwCoordinators">
<div class="content-card-header"><h2 class="content-card-title"><i class="fa-solid fa-users"></i> SDW Cell Coordinators</h2></div>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3 mb-4">
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. Ashwini S. Shinde" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/ashwini-s-shinde.webp"/></div>
<h3 class="faculty-name">Dr. Ashwini S. Shinde</h3>
<div class="faculty-designation">Student Welfare &amp; Professional Chapter</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. Swati Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/swati-patil.webp"/></div>
<h3 class="faculty-name">Dr. Swati Patil</h3>
<div class="faculty-designation">ETSA &amp; ISR</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. Sonali Sawant" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/sonali-sawant.webp"/></div>
<h3 class="faculty-name">Mrs. Sonali Sawant</h3>
<div class="faculty-designation">HSC</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. Archana Bhamare" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/archana-bhamare.webp"/></div>
<h3 class="faculty-name">Mrs. Archana Bhamare</h3>
<div class="faculty-designation">Art Circle</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Mrs. Kalpana Patil" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/kalpana-s-patil.webp"/></div>
<h3 class="faculty-name">Mrs. Kalpana Patil</h3>
<div class="faculty-designation">NSS</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. S. D. Nagrale" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-d-nagarale.webp"/></div>
<h3 class="faculty-name">Dr. S. D. Nagrale</h3>
<div class="faculty-designation">Sports</div>
</article>
</div></div>
<div class="bos-table-wrap table-responsive">
<table class="bos-table"><caption class="visually-hidden">Dr. S. D. Nagrale (Sr. No., Name of SDW Cell, Faculty Coordinator, Student Coordinators)</caption>
<thead><tr><th>Sr. No.</th><th>Name of SDW Cell</th><th>Faculty Coordinator</th><th>Student Coordinators</th></tr></thead>
<tbody><tr><td>1</td><td class="fw-bold">Student Welfare</td><td>Dr. Ashwini S. Shinde (ashwini.shinde@pccoepune.org)</td><td>Suraj Dubal (TY) - suraj.dubal23@pccoepune.org<br/>Dhanashri Birari (SY) - dhanashri.birari25@pccoepune.org</td></tr><tr><td>2</td><td class="fw-bold">E&amp;TC Student Association (ETSA)</td><td>Dr. Swati Patil (swati.patil@pccoepune.org)</td><td>Kaivalya Katti (TY) - kaivalya.katti23@pccoepune.org</td></tr><tr><td>3</td><td class="fw-bold">Professional Chapter – IEEE SPS Student Branch</td><td>Dr. Ashwini S. Shinde (ashwini.shinde@pccoepune.org)</td><td>Eshal Shaikh (TY) - eshal.shaikh23@pccoepune.org<br/>Omkar Kumbhar (TY) - omkar.kumbhar23@pccoepune.org</td></tr><tr><td>4</td><td class="fw-bold">Art Circle</td><td>Mrs. Archana Bhamare (archana.bhamare@pccoepune.org)</td><td>Jui Yewale (TY) - jui.yewale23@pccoepune.org<br/>Samruddhi Nimbalkar (TY) - samruddhi.nimbalkar23@pccoepune.org</td></tr><tr><td>5</td><td class="fw-bold">National Service Scheme (NSS)</td><td>Mrs. Kalpana S. Patil (kalpana.patil@pccoepune.org)</td><td>Chirag Jathe (TY) - chirag.jathe23@pccoepune.org<br/>Yash Unhale (TY) - yash.unhale23@pccoepune.org</td></tr><tr><td>6</td><td class="fw-bold">Institute Social Responsibility (ISR)</td><td>Dr. Swati Patil (swati.patil@pccoepune.org)</td><td>Shravani Salunkhe - shravani.salunke24@pccoepune.org<br/>Atharva Mundavare - atharva.mundavare24@pccoepune.org</td></tr><tr><td>7</td><td class="fw-bold">HSC</td><td>Mrs. Sonali Y. Sawant (sonali.sawant@pccoepune.org)</td><td>Prerna Pachode (SY) - prerna.pachode24@pccoepune.org<br/>Vaman Rathod (TY) - vaman.rathod23@pccoepune.org</td></tr><tr><td>8</td><td class="fw-bold">Sports</td><td>Dr. S. D. Nagrale (satyashil.nagrale@pccoepune.org)</td><td>Prajwal Sable (SY) - prajwalsable1404@gmail.com</td></tr></tbody>
</table>
</div>
</section>
<section class="content-card">
<div class="content-card-header"><h2 class="content-card-title"><i class="fa-solid fa-user-shield"></i> Student Development &amp; Welfare (SDW) Advisors</h2></div>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. Kishor Kinage" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/student-corner/student-development-welfare/kishor-kinage.webp"/></div>
<h3 class="faculty-name">Dr. Kishor Kinage</h3>
<div class="faculty-designation">SDW Advisor</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. S. L. Tade" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/s-l-tade.webp"/></div>
<h3 class="faculty-name">Dr. S. L. Tade</h3>
<div class="faculty-designation">SDW Advisor</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. V. K. Harpale" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/varsha-k-harpale.webp"/></div>
<h3 class="faculty-name">Dr. V. K. Harpale</h3>
<div class="faculty-designation">SDW Advisor</div>
</article>
</div>
<div class="col">
<article class="faculty-card h-100">
<div class="faculty-avatar-wrap"><img alt="Dr. Ashwini S. Shinde" class="faculty-avatar-img" decoding="async" loading="lazy" src="assets/images/shared/faculty/ashwini-s-shinde.webp"/></div>
<h3 class="faculty-name">Dr. Ashwini S. Shinde</h3>
<div class="faculty-designation">SDW Advisor</div>
</article>
</div></div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
