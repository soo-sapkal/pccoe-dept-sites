<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'E&TC Department - PCCOE Pune | NBA & NAAC Accredited';
$pageDescription = 'Explore PCCOE\'s E&TC department—NBA, NAAC A accredited with expert faculty, research labs & top placements.';
$pageKeywords    = 'Electronics & Telecommunication Engineering, PCCOE Pune, NAAC accredited, NBA accredited, autonomous institute';
$sidebarSection  = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Department Hero Slideshow" class="broad-hero-section">
<div class="broad-slider-container">
<div aria-label="E&amp;TC Department Hero Slideshow" class="hero-slider">
<div class="slide-item active" data-caption="Welcome to Department of Electronics &amp; Telecommunication Engineering">
<img alt="PCCOE Campus" class="broad-slide-img" decoding="async" loading="lazy" src="assets/images/pccoe-campus-home-banner.webp"/>
</div>
<div class="slide-item" data-caption="The Excellence at its Best!">
<img alt="Excellence at its Best" class="broad-slide-img" decoding="async" loading="lazy" src="assets/images/home-banner-excellence.webp"/>
</div>
<button aria-label="Previous slide" class="slider-arrow-btn prev" type="button"><i class="fa-solid fa-chevron-left"></i></button>
<button aria-label="Next slide" class="slider-arrow-btn next" type="button"><i class="fa-solid fa-chevron-right"></i></button>
</div>
<div class="hero-caption-overlay">
<span id="slideCaptionText" class="hero-caption-text">Welcome to Department of Electronics &amp; Telecommunication Engineering</span>
</div>
</div>
</section>
<div class="container">
<div class="portal-layout-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="main-content-stream" id="main-content" tabindex="-1">
<!-- About & Highlights Split -->
<section class="content-block-card">
<div class="row g-4">
<div class="col-lg-7 d-flex flex-column">
<div class="block-header">
<h2 class="block-header-title"><i class="fa-solid fa-building-columns"></i> Electronics &amp; Telecommunication Engineering</h2>
</div>
<p class="text-secondary mb-4 text-justify">
                The Department of Electronics and Telecommunication Engineering has been playing a vital role in producing engineers of highest skills and caliber. Department of E&amp;TC has highly qualified and experienced faculty with expertise in the areas of Digital Image and Signal Processing, VLSI and Embedded System, Communication Engineering and Process Automation etc. The department has defined the programme outcomes and all the good initiatives are undertaken to facilitate and fulfill the same.
              </p>
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3 mt-auto">
<div class="col">
<a class="about-action-card primary-cta" href="about.php">
<span class="about-action-main">
<span class="about-action-icon"><i class="fa-solid fa-building-columns"></i></span>
<span class="about-action-title">Read More</span>
</span>
<i class="fa-solid fa-arrow-right text-warning"></i>
</a>
</div>
<div class="col">
<a class="about-action-card" href="hod-desk.php">
<span class="about-action-main">
<span class="about-action-icon"><i class="fa-solid fa-user-tie"></i></span>
<span class="about-action-title">HOD Desk</span>
</span>
<i class="fa-solid fa-arrow-right text-muted"></i>
</a>
</div>
<div class="col">
<a class="about-action-card" href="infrastructure.php">
<span class="about-action-main">
<span class="about-action-icon"><i class="fa-solid fa-flask"></i></span>
<span class="about-action-title">Explore Labs</span>
</span>
<i class="fa-solid fa-arrow-right text-muted"></i>
</a>
</div>
</div>
</div>
<div class="col-lg-5 d-flex flex-column">
<div class="highlights-panel">
<h3 class="h4 fw-bold mb-3 d-flex align-items-center justify-content-between flex-shrink-0 highlights-heading" style="color: var(--pccoe-navy); font-family: var(--font-display);">
<span><i class="fa-solid fa-bullhorn text-warning me-2"></i>Department Highlights</span>
<span class="badge rounded-pill highlights-count-badge bg-gold-soft">7 Updates</span>
</h3>
<div class="highlights-feed-wrap">
<div class="highlights-feed">
<a class="highlight-item" href="assets/images/abhiyantrix-2026.webp" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag urgent">Conference 2026</span><i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i></div>
<div class="highlight-title">Fourth Student-Led Conference - Abhiyantrix 2026 - For the students, by the students.</div>
</a>
<a class="highlight-item" href="assets/images/ieee-young-professionals-tinyml-funding-2026.webp" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag">IEEE YP Grant • $250</span><i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i></div>
<div class="highlight-title">PCCOE IEEE SPS Student Branch Chapter got funding of 250$ from IEEE YP for Young Professionals in the Making.</div>
</a>
<a class="highlight-item" href="assets/images/adas-sttp-announcement-2025.webp" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag">STTP • Jun-Jul 2025</span><i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i></div>
<div class="highlight-title">Online STTP on Advancing Autonomous Mobility through ADAS (June 30 - July 04, 2025).</div>
</a>
<a class="highlight-item" href="assets/pdf/Abhiyantrix25%20Invitation.pdf" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag urgent">TechFest 2025</span><i class="fa-solid fa-file-pdf fa-xs text-danger"></i></div>
<div class="highlight-title">E&amp;TC Department TechFest - Nexus 2025.</div>
</a>
<a class="highlight-item" href="https://etsaiete.github.io/FestX3.0/" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag">Event • Jan 2024</span><i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i></div>
<div class="highlight-title">Event Announcement - FESTX 3.0 - 18, 19 January 2024. Reserve Your Spots Now.</div>
</a>
<a class="highlight-item" href="assets/images/nptel-elite-medals-2023.webp" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag">NPTEL • 7 Medals</span><i class="fa-solid fa-arrow-up-right-from-square fa-xs text-muted"></i></div>
<div class="highlight-title">7 Students Scored Elite, Elite + Silver Medal in NPTEL MOOC Courses (July - Oct 2023).</div>
</a>
<a class="highlight-item" href="assets/pdf/Letter%20of%20Appreciation-for%20Australian%20Innovation%20patents%20Grant%20certificate.pdf" rel="noopener" target="_blank">
<div class="highlight-meta-row"><span class="highlight-tag urgent">3 Australian Patents</span><i class="fa-solid fa-file-pdf fa-xs text-danger"></i></div>
<div class="highlight-title">Congratulations to E&amp;TC department for getting 3 Australian international patents granted.</div>
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Our Values -->
<section class="content-block-card">
<div class="block-header">
<h2 class="block-header-title"><i class="fa-solid fa-gem"></i> Our Values</h2>
</div>
<div class="row row-cols-2 row-cols-md-5 g-3 text-center">
<div class="col">
<div class="p-3 rounded-3 border h-100 bg-light">
<img alt="Project-based Learning" class="mb-2" decoding="async" height="56" loading="lazy" src="assets/images/values/project-based-learning.webp" width="56"/>
<div class="fw-bold small text-primary">Project-based Learning</div>
</div>
</div>
<div class="col">
<div class="p-3 rounded-3 border h-100 bg-light">
<img alt="Excellent Academics" class="mb-2" decoding="async" height="56" loading="lazy" src="assets/images/values/excellent-academics.webp" width="56"/>
<div class="fw-bold small text-primary">Excellent Academics</div>
</div>
</div>
<div class="col">
<div class="p-3 rounded-3 border h-100 bg-light">
<img alt="Research Orientation" class="mb-2" decoding="async" height="56" loading="lazy" src="assets/images/values/research-orientation.webp" width="56"/>
<div class="fw-bold small text-primary">Research Orientation</div>
</div>
</div>
<div class="col">
<div class="p-3 rounded-3 border h-100 bg-light">
<img alt="Good Infrastructure" class="mb-2" decoding="async" height="56" loading="lazy" src="assets/images/values/infrastructure.webp" width="56"/>
<div class="fw-bold small text-primary">Good Infrastructure</div>
</div>
</div>
<div class="col col-12">
<div class="p-3 rounded-3 border h-100 bg-light">
<img alt="Top Placements" class="mb-2" decoding="async" height="56" loading="lazy" src="assets/images/values/placements.webp" width="56"/>
<div class="fw-bold small text-primary">Top Placements</div>
</div>
</div>
</div>
</section>
<!-- FESTX & Institute Website Callout Cards -->
<section class="row g-3">
<div class="col-md-6">
<div class="portal-callout-card festx h-100">
<div class="portal-callout-top">
<div class="portal-callout-icon"><i class="fa-solid fa-microchip"></i></div>
<div>
<span class="badge bg-warning text-dark fw-bold mb-1">Annual TechFest</span>
<h3 class="h5 fw-bold text-white mb-1" style="font-family: var(--font-display);">FESTX — Technical Symposium</h3>
<p class="small text-white-50 mb-0">Department of Electronics &amp; Telecommunications in Association with ETSA and IETE Student Forum are thrilled to announce a techfest for you all.</p>
</div>
</div>
<div class="portal-callout-footer">
<span class="small text-warning fw-semibold"><i class="fa-solid fa-users me-1"></i> ETSA &amp; IETE Forum</span>
<a class="btn-hero-gold hero-btn-sm" href="https://etsaiete.github.io/FestX3.0/" rel="noopener" target="_blank">Explore FESTX <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
</div>
</div>
</div>
<div class="col-md-6">
<div class="portal-callout-card institute h-100">
<div class="portal-callout-top">
<div class="portal-callout-icon"><i class="fa-solid fa-landmark"></i></div>
<div>
<span class="badge bg-light text-primary fw-bold mb-1">Parent Institute</span>
<h3 class="h5 fw-bold text-white mb-1" style="font-family: var(--font-display);">Pimpri Chinchwad College of Engineering, Pune</h3>
<p class="small text-white-50 mb-0">An Autonomous Institute affiliated to SPPU, NBA &amp; NAAC 'A' Accredited • DTE Code: 6175.</p>
</div>
</div>
<div class="portal-callout-footer">
<span class="small text-white-50 fw-semibold"><i class="fa-solid fa-globe me-1"></i> pccoepune.com</span>
<a class="btn-hero-outline hero-btn-sm" href="https://www.pccoepune.com/" rel="noopener noreferrer" target="_blank">Institute Website <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
</div>
</div>
</div>
</section>
<!-- Interactive Electronics Department at a Glance Spotlight -->
<section class="content-block-card">
<div class="block-header">
<h2 class="block-header-title"><i class="fa-solid fa-star"></i> Electronics Department at a Glance</h2>
</div>
<div class="glance-showcase">
<div aria-label="Department Highlights Selector" class="glance-nav-list" role="tablist">
<button aria-controls="glanceStagePanel" aria-selected="true" class="glance-nav-item active" data-glance-desc="The influence of good Teacher can never be Erased. Connect with 41 experienced professors, deans, and domain researchers." data-glance-href="faculty-profile.php" data-glance-img="assets/images/index/faculty.webp" data-glance-title="Meet Our Team" role="tab" type="button">
<span class="glance-nav-icon"><i class="fa-solid fa-chalkboard-user"></i></span>
<div><div class="fw-bold small text-primary">Meet Our Team</div><small class="text-muted">41 Qualified Faculty</small></div>
</button>
<button aria-controls="glanceStagePanel" aria-selected="false" class="glance-nav-item" data-glance-desc="Our department organizes various technical, cultural, and professional chapter activities for active involvement of students." data-glance-href="etsa-isf-activities.php" data-glance-img="assets/images/student-activities.webp" data-glance-title="Student Activities" role="tab" type="button">
<span class="glance-nav-icon"><i class="fa-solid fa-calendar-check"></i></span>
<div><div class="fw-bold small text-primary">Student Activities</div><small class="text-muted">ETSA, ISF &amp; IEEE SPS</small></div>
</button>
<button aria-controls="glanceStagePanel" aria-selected="false" class="glance-nav-item" data-glance-desc="The Goal of Education is advancement of knowledge. Read Dr. Ajit Patil's vision for E&amp;TC students." data-glance-href="hod-desk.php" data-glance-img="assets/images/ajit-patil-homepage.webp" data-glance-title="From HOD's Desk" role="tab" type="button">
<span class="glance-nav-icon"><i class="fa-solid fa-user-tie"></i></span>
<div><div class="fw-bold small text-primary">From HOD's Desk</div><small class="text-muted">Leadership Message</small></div>
</button>
<button aria-controls="glanceStagePanel" aria-selected="false" class="glance-nav-item" data-glance-desc="Research papers published in IEEE, Scopus indexed journals, funded grants, and granted international patents." data-glance-href="research-innovation.php" data-glance-img="assets/images/department-research.webp" data-glance-title="Research" role="tab" type="button">
<span class="glance-nav-icon"><i class="fa-solid fa-microscope"></i></span>
<div><div class="fw-bold small text-primary">Research</div><small class="text-muted">IEEE &amp; Scopus Output</small></div>
</button>
<button aria-controls="glanceStagePanel" aria-selected="false" class="glance-nav-item" data-glance-desc="Students have participated and won national and international competitions globally including Avishkar, SIH, Robocon, and SAE Aero." data-glance-href="student-achievements.php" data-glance-img="assets/images/student-achievements.webp" data-glance-title="Student Achievements" role="tab" type="button">
<span class="glance-nav-icon"><i class="fa-solid fa-trophy"></i></span>
<div><div class="fw-bold small text-primary">Student Achievements</div><small class="text-muted">Global Competitions</small></div>
</button>
</div>
<div class="glance-stage" id="glanceStagePanel" role="tabpanel">
<div class="glance-stage-media">
<img alt="Meet Our Team" decoding="async" id="glanceStageImg" loading="lazy" src="assets/images/index/faculty.webp"/>
</div>
<div class="glance-stage-body">
<h3 class="glance-title glance-title-lg" id="glanceStageTitle">Meet Our Team</h3>
<p class="glance-text" id="glanceStageDesc">The influence of good Teacher can never be Erased. Connect with 41 experienced professors, deans, and domain researchers.</p>
<a class="glance-btn mt-2" href="faculty-profile.php" id="glanceStageLink">Know More <i class="fa-solid fa-arrow-right"></i></a>
</div>
</div>
</div>
</section>
<!-- Element 04: Testimonials Carousel -->
<section class="content-block-card">
<div class="block-header">
<h2 class="block-header-title"><i class="fa-solid fa-comments"></i> What They Say — Student Testimonials</h2>
</div>
<div class="testimonials-wrapper">
<div class="testimonial-track-container">
<div class="testimonial-track">
<div class="testimonial-slide-page">
<article class="testimonial-modern-card">
<div class="testi-avatar-frame"><img alt="Hiral Bhuptani" class="testi-avatar-img" decoding="async" loading="lazy" src="assets/images/testimonial/hiral-bhuptani.webp"/></div>
<h3 class="testi-name">Hiral Bhuptani</h3>
<div class="testi-role">ENTC Engineering</div>
<p class="testi-quote">"I am extremely grateful and fortunate to be the part of Pimpri Chinchwad College of Engineering where I can grow. The entire faculty and department leaves no stone unturned to shape one's future. My three years at PCCOE have been a wonderful experience of learning with prolific exposure."</p>
<div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
</article>
<article class="testimonial-modern-card">
<div class="testi-avatar-frame"><img alt="Darshan Khope" class="testi-avatar-img" decoding="async" loading="lazy" src="assets/images/testimonial/darshan-khope.webp"/></div>
<h3 class="testi-name">Darshan Khope</h3>
<div class="testi-role">ENTC Engineering</div>
<p class="testi-quote">"It was a great experience studying at Pimpri Chinchwad College of Engineering. My experience here was full of learning and grooming. The faculty helped me not only academically but also in shaping my personality."</p>
<div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
</article>
<article class="testimonial-modern-card">
<div class="testi-avatar-frame"><img alt="Madhav Pujari" class="testi-avatar-img" decoding="async" loading="lazy" src="assets/images/index/3.webp"/></div>
<h3 class="testi-name">Madhav Pujari</h3>
<div class="testi-role">ENTC Engineering</div>
<p class="testi-quote">"I am very grateful to study at PCCOE, one of the esteemed colleges of Maharashtra. I gained great opportunities to build both academic and co-curricular skills. It has been an amazing learning experience."</p>
<div class="testi-stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
</article>
</div>
</div>
</div>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
