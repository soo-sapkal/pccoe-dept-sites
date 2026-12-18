<?php
$pageTitle = 'MCA Faculty & Staff – PCCOE Pune Department';
$pageDescription = 'Meet the experienced teaching faculty and administrative staff of the Master of Computer Applications (MCA) Department at PCCOE Pune.';
$pageKeywords = 'MCA Faculty PCCOE, PCCOE MCA Professors, MCA Teaching Staff Pune, MCA Admin Staff';
$ogUrl = 'https://mca.pccoepune.com/faculty.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

  <!-- ========================================================================
       PAGE HEADER BANNER (Breadcrumb & Title)
       ======================================================================== -->
  <section class="page-header-banner" aria-label="Page Title &amp; Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span>About Us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Faculty</span>
      </nav>
      <h1 class="page-title">Faculty &amp; Administrative Staff</h1>
      <p class="page-subtitle">Dedicated professors, researchers, and supporting staff driving academic quality and student mentorship in MCA.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <!-- Staff Metrics -->
        <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center" style="background: linear-gradient(135deg, #f0f8ff 0%, #ffffff 100%); border-left: 4px solid var(--pccoe-navy) !important;">
              <i class="fa-solid fa-chalkboard-user fs-3 text-primary mb-2"></i>
              <div class="h3 fw-bold mb-0" style="color: var(--pccoe-navy);">7</div>
              <span class="text-muted small text-uppercase fw-semibold">Teaching Staff</span>
            </div>
          </div>
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center" style="background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%); border-left: 4px solid var(--pccoe-gold-primary) !important;">
              <i class="fa-solid fa-users-gear fs-3 mb-2" style="color: var(--pccoe-gold-dark);"></i>
              <div class="h3 fw-bold mb-0" style="color: var(--pccoe-gold-dark);">3</div>
              <span class="text-muted small text-uppercase fw-semibold">Admin Staff</span>
            </div>
          </div>
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center" style="background: linear-gradient(135deg, #e0f2fe 0%, #ffffff 100%); border-left: 4px solid var(--pccoe-navy-royal) !important;">
              <i class="fa-solid fa-graduation-cap fs-3 text-info mb-2"></i>
              <div class="h3 fw-bold mb-0" style="color: var(--pccoe-navy-royal);">6</div>
              <span class="text-muted small text-uppercase fw-semibold">Ph.D. / Pursuing</span>
            </div>
          </div>
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center" style="background: linear-gradient(135deg, #f1f5f9 0%, #ffffff 100%); border-left: 4px solid #64748b !important;">
              <i class="fa-solid fa-clock-rotate-left fs-3 text-secondary mb-2"></i>
              <div class="h3 fw-bold mb-0 text-secondary">20+ Yrs</div>
              <span class="text-muted small text-uppercase fw-semibold">Max Experience</span>
            </div>
          </div>
        </div>

        <!-- ENTC-Style Faculty & Staff Directory -->
        <section class="content-card" id="staffDirectory">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-chalkboard-user"></i> Meet Our Faculty &amp; Staff Team</h2>
            <span class="content-card-badge">10 Members</span>
          </div>

          <div class="faculty-toolbar-card">
            <div class="faculty-search-row">
              <div class="faculty-search-box">
                <i aria-hidden="true" class="fa-solid fa-magnifying-glass"></i>
                <input class="faculty-search-input" id="facultySearchInput" placeholder="Search by name, area of interest, qualification, or email..." type="text" aria-label="Search Faculty and Staff">
                <button aria-label="Clear search" class="faculty-search-clear" id="facultySearchClear" type="button">
                  <i class="fa-solid fa-xmark"></i>
                </button>
              </div>
            </div>
            <div class="faculty-filter-groups">
              <div class="filter-group-row d-flex align-items-center flex-wrap gap-2">
                <span class="filter-group-label small fw-bold text-muted">Filter by Role:</span>
                <div class="filter-pill-wrap" id="categoryFilterWrap">
                  <button class="filter-pill active" data-category="all" type="button">All <span class="pill-count">10</span></button>
                  <button class="filter-pill" data-category="teaching" type="button">Teaching Staff <span class="pill-count">7</span></button>
                  <button class="filter-pill" data-category="admin" type="button">Admin Staff <span class="pill-count">3</span></button>
                </div>
              </div>
            </div>
            <div class="faculty-results-bar">
              <div class="faculty-count-text">Showing <strong id="visibleCount">10</strong> of <strong>10</strong> members</div>
              <button class="reset-filters-btn" id="resetFacultyFilters" type="button" style="display: none;">
                <i class="fa-solid fa-rotate-left"></i> Reset Filters
              </button>
            </div>
          </div>

          <div id="facultyNotFound" class="alert alert-light border text-muted text-center py-3 mb-3 small" role="status" style="display: none;">
            <i class="fa-solid fa-magnifying-glass me-2"></i>No matching staff member found. Clear search or choose another filter.
          </div>

          <!-- ENTC-Style 3-Column Profile Cards Grid -->
          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="facultyCardsRow">

            <!-- 1. Dr. Anjana R. Arakerimath -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="dr. anjana r. arakerimath associate professor hod mca ph.d. pursuing 20+ years software engineering a.anjana@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Dr. Anjana R. Arakerimath" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/HOD-Dr-Anjana-Arakerimath.webp">
                </div>
                <h3 class="faculty-name">Dr. Anjana R. Arakerimath</h3>
                <div class="faculty-designation">Head of Department &amp; Associate Professor</div>
                <div class="faculty-degree">MCA, Ph.D. pursuing</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>20+ Years</span>
                  <span class="faculty-tag">Software Engineering</span>
                </div>
                <div class="small text-muted mb-3">a.anjana@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:a.anjana@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <a class="faculty-btn outline" href="https://dranjana.vercel.app/" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-globe"></i> Website</a>
                </div>
              </article>
            </div>

            <!-- 2. Dr. Rajkamal C. Sangole -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="dr. rajkamal c. sangole associate dean sdw assistant professor tpo mca ph.d. pursuing 13+ years software application development rajkamal.sangole@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Dr. Rajkamal C. Sangole" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/R.%20C.%20Sangole.jpg">
                </div>
                <h3 class="faculty-name">Dr. Rajkamal C. Sangole</h3>
                <div class="faculty-designation">Associate Dean (SDW) &amp; Assistant Professor</div>
                <div class="faculty-degree">MCA, Ph.D. pursuing</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>13+ Years</span>
                  <span class="faculty-tag">Software Application Development</span>
                </div>
                <div class="small text-muted mb-3">rajkamal.sangole@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:rajkamal.sangole@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <a class="faculty-btn outline" href="https://rajkamalsangole.weebly.com/" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-globe"></i> Website</a>
                </div>
              </article>
            </div>

            <!-- 3. Dr. Avinash A. Chormale -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="dr. avinash a. chormale assistant professor ph.d. m. tech. cse mca 12+ years data science avinash.chormale@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Dr. Avinash A. Chormale" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/avinash-chormale.webp">
                </div>
                <h3 class="faculty-name">Dr. Avinash A. Chormale</h3>
                <div class="faculty-designation">Assistant Professor</div>
                <div class="faculty-degree">Ph.D., M. Tech. [CSE], MCA</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>12+ Years</span>
                  <span class="faculty-tag">Data Science</span>
                </div>
                <div class="small text-muted mb-3">avinash.chormale@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:avinash.chormale@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <div class="dropdown">
                    <button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
                      <i class="fa-solid fa-link"></i> Profiles (3)
                    </button>
                    <ul class="dropdown-menu shadow-sm">
                      <li><a class="dropdown-item small fw-semibold" href="https://dravinashchormale.weebly.com/" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li>
                      <li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=KkiIhk8AAAAJ&hl" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar</a></li>
                      <li><a class="dropdown-item small fw-semibold" href="https://orcid.org/0009-0007-7792-4542" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>ORCID Profile</a></li>
                    </ul>
                  </div>
                </div>
              </article>
            </div>

            <!-- 4. Mr. Bali S. Khurana -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="mr. bali s. khurana assistant professor mca ph.d. pursuing 16+ years data mining bali.khurana@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Mr. Bali S. Khurana" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/B.%20S.%20Khurana.jpg">
                </div>
                <h3 class="faculty-name">Mr. Bali S. Khurana</h3>
                <div class="faculty-designation">Assistant Professor</div>
                <div class="faculty-degree">MCA, Ph.D. pursuing</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>16+ Years</span>
                  <span class="faculty-tag">Data Mining</span>
                </div>
                <div class="small text-muted mb-3">bali.khurana@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:bali.khurana@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <a class="faculty-btn outline" href="https://sites.google.com/pccoepune.org/baliskhurana/home" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-globe"></i> Website</a>
                </div>
              </article>
            </div>

            <!-- 5. Mr. Anand A. Jain -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="mr. anand a. jain assistant professor mca 15+ years blockchain anand.jain@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Mr. Anand A. Jain" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/A.%20A.%20Jain.jpg">
                </div>
                <h3 class="faculty-name">Mr. Anand A. Jain</h3>
                <div class="faculty-designation">Assistant Professor</div>
                <div class="faculty-degree">MCA</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>15+ Years</span>
                  <span class="faculty-tag">Blockchain</span>
                </div>
                <div class="small text-muted mb-3">anand.jain@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:anand.jain@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <a class="faculty-btn outline" href="https://anandkumarjain.netlify.app/" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-globe"></i> Website</a>
                </div>
              </article>
            </div>

            <!-- 6. Mrs. Suchita N. Borkar -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="mrs. suchita n. borkar assistant professor academic coordinator mca ph.d. pursuing 14+ years machine learning suchita.borkar@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Mrs. Suchita N. Borkar" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/Suchita%20Borkar.jpg">
                </div>
                <h3 class="faculty-name">Mrs. Suchita N. Borkar</h3>
                <div class="faculty-designation">Assistant Professor</div>
                <div class="faculty-degree">MCA, Ph.D. pursuing</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>14+ Years</span>
                  <span class="faculty-tag">Machine Learning</span>
                </div>
                <div class="small text-muted mb-3">suchita.borkar@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:suchita.borkar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <div class="dropdown">
                    <button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
                      <i class="fa-solid fa-link"></i> Profiles (2)
                    </button>
                    <ul class="dropdown-menu shadow-sm">
                      <li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/pccoepune.org/suchita-nilesh-borkar/home" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li>
                      <li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=zEuKW9gAAAAJ&hl=en" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar</a></li>
                    </ul>
                  </div>
                </div>
              </article>
            </div>

            <!-- 7. Mr. Prakash K. Ukhalkar -->
            <div class="col faculty-filter-item" data-category="teaching" data-search="mr. prakash k. ukhalkar assistant professor mca ph.d. pursuing 11+ years data analytics prakash.ukhalkar@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Mr. Prakash K. Ukhalkar" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/P.%20K.%20Ukhalkar.jpg">
                </div>
                <h3 class="faculty-name">Mr. Prakash K. Ukhalkar</h3>
                <div class="faculty-designation">Assistant Professor</div>
                <div class="faculty-degree">MCA, Ph.D. pursuing</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>11+ Years</span>
                  <span class="faculty-tag">Data Analytics</span>
                </div>
                <div class="small text-muted mb-3">prakash.ukhalkar@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:prakash.ukhalkar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                  <div class="dropdown">
                    <button aria-expanded="false" class="faculty-btn outline dropdown-toggle" data-bs-toggle="dropdown" type="button">
                      <i class="fa-solid fa-link"></i> Profiles (2)
                    </button>
                    <ul class="dropdown-menu shadow-sm">
                      <li><a class="dropdown-item small fw-semibold" href="https://sites.google.com/view/prakashu" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Personal Website</a></li>
                      <li><a class="dropdown-item small fw-semibold" href="https://scholar.google.com/citations?user=aA9xbwIAAAAJ&hl=en" rel="noopener noreferrer" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2 text-warning"></i>Google Scholar</a></li>
                    </ul>
                  </div>
                </div>
              </article>
            </div>

            <!-- 8. Mrs. Prachiti S. Ballal -->
            <div class="col faculty-filter-item" data-category="admin" data-search="mrs. prachiti s. ballal lab assistant pdca 14+ years admin ballal.prachiti79@gmail.com">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Mrs. Prachiti S. Ballal" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/admin-staff/Prachiti%20Ballal.jpg">
                </div>
                <h3 class="faculty-name">Mrs. Prachiti S. Ballal</h3>
                <div class="faculty-designation">Lab assistant</div>
                <div class="faculty-degree">PDCA</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>14+ Years</span>
                  <span class="faculty-tag">Admin &amp; Lab Support</span>
                </div>
                <div class="small text-muted mb-3">ballal.prachiti79@gmail.com</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:ballal.prachiti79@gmail.com"><i class="fa-solid fa-envelope"></i> Email</a>
                </div>
              </article>
            </div>

            <!-- 9. Mr. Sandesh Mahske -->
            <div class="col faculty-filter-item" data-category="admin" data-search="mr. sandesh mahske supporting staff s.s.c. 14+ years admin sandesh.mhaske@gmail.com">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Mr. Sandesh Mahske" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/admin-staff/smhaske-149x150.jpg">
                </div>
                <h3 class="faculty-name">Mr. Sandesh Mahske</h3>
                <div class="faculty-designation">Supporting Staff</div>
                <div class="faculty-degree">S.S.C.</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>14+ Years</span>
                  <span class="faculty-tag">Administration</span>
                </div>
                <div class="small text-muted mb-3">sandesh.mhaske@gmail.com</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:sandesh.mhaske@gmail.com"><i class="fa-solid fa-envelope"></i> Email</a>
                </div>
              </article>
            </div>

            <!-- 10. Abhishek Gudhekar -->
            <div class="col faculty-filter-item" data-category="admin" data-search="abhishek gudhekar jr.clerk b-com 2 yrs industrial experience admin abhishek.gudhekar@pccoepune.org">
              <article class="content-card faculty-card h-100">
                <div class="faculty-avatar-wrap">
                  <img alt="Abhishek Gudhekar" class="faculty-avatar-img" decoding="async" loading="lazy" src="https://mca.pccoepune.com/assets/img/staff/admin-staff/abhishek-gudhekar.png">
                </div>
                <h3 class="faculty-name">Abhishek Gudhekar</h3>
                <div class="faculty-designation">Jr.Clerk</div>
                <div class="faculty-degree">B-com</div>
                <div class="faculty-tags">
                  <span class="faculty-tag"><i class="fa-solid fa-briefcase me-1"></i>2 Yrs Industrial Experience</span>
                  <span class="faculty-tag">Administration</span>
                </div>
                <div class="small text-muted mb-3">abhishek.gudhekar@pccoepune.org</div>
                <div class="faculty-actions">
                  <a class="faculty-btn primary" href="mailto:abhishek.gudhekar@pccoepune.org"><i class="fa-solid fa-envelope"></i> Email</a>
                </div>
              </article>
            </div>

          </div>

          <!-- Preserved Commented Staff Records from original Pages:
          1. Dr. Ashvini Chandrkishor Ladekar (Head of Department) | https://mca.pccoepune.com/assets/img/staff/ashiwinimam-ladekar.jpg | https://scholar.google.com/citations?user=qMH8KCcAAAAJ | https://sites.google.com/view/ashviniladekar | Ph.D. (CSE), M.E.(CSE) | Computer Vision , Video Processing | ashvini.ladekar@pccoepune.org
          2. Mrs. Pratiksha Dashrath Khengare (Junior Clerk) | https://mca.pccoepune.com/assets/img/staff/admin-staff/pratiksha-khengare.jpg | pratiksha.khengare@pccoepune.org
          3. Legacy #ourStaff Cards:
             - Mrs. A. R. Arakerimath | https://mca.pccoepune.com/assets/img/staff/MCA-HOD.jpeg | https://aanjana.wixsite.com/aanjana | 9890899132
             - Mr. P. B. Kulkarni | https://mca.pccoepune.com/assets/img/staff/P. B. Kulkarni.jpg | https://prashantbkulkarni.wixsite.com/prashant-kulkarni | prashant.kulkarni@pccoepune.org | 9923375575
             - Mrs. D. N. Railkar | https://mca.pccoepune.com/assets/img/staff/Dipali%20Railkar.jpg | https://sites.google.com/pccoepune.org/dipalirailkar/home | dipali.railkar@pccoepune.org | 9975498806
             - Mr. SOPAN S. AGHAV | https://mca.pccoepune.com/assets/img/staff/sopan-aghav.jpg | sopan.aghav@pccoepune.org | 9766564551
             - Mr. A. D. Ukalkar | https://mca.pccoepune.com/assets/img/staff/admin-staff/A.%20D.%20Ukalkar.jpg | adukalkar@gmail.com | 8956434303
             - Ms. A. D. Gavhane | https://mca.pccoepune.com/assets/img/staff/admin-staff/Amruta%20Gavhane.jpg | amruta.gavhane72@gmail.com | 8149470128
          -->
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('facultySearchInput');
    const clearBtn = document.getElementById('facultySearchClear');
    const pills = document.querySelectorAll('#categoryFilterWrap .filter-pill');
    const resetBtn = document.getElementById('resetFacultyFilters');
    const cards = document.querySelectorAll('.faculty-filter-item');
    const visibleCount = document.getElementById('visibleCount');
    const notFound = document.getElementById('facultyNotFound');

    let activeCategory = 'all';
    let query = '';

    function applyFilters() {
      let matched = 0;
      cards.forEach((el) => {
        const cat = el.dataset.category || '';
        const txt = (el.dataset.search || '').toLowerCase();
        const show = (activeCategory === 'all' || cat === activeCategory) && (!query || txt.includes(query));
        el.style.display = show ? '' : 'none';
        if (show) matched++;
      });
      if (visibleCount) visibleCount.textContent = String(matched);
      if (notFound) notFound.style.display = matched === 0 ? 'block' : 'none';
      if (clearBtn) clearBtn.classList.toggle('visible', query.length > 0);
      if (resetBtn) resetBtn.style.display = (query || activeCategory !== 'all') ? 'inline-flex' : 'none';
    }

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        query = searchInput.value.toLowerCase().trim();
        applyFilters();
      });
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        searchInput.value = '';
        query = '';
        applyFilters();
        searchInput.focus();
      });
    }

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        pills.forEach((p) => p.classList.remove('active'));
        pill.classList.add('active');
        activeCategory = pill.dataset.category || 'all';
        applyFilters();
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        query = '';
        activeCategory = 'all';
        pills.forEach((p) => p.classList.toggle('active', p.dataset.category === 'all'));
        applyFilters();
      });
    }

    document.querySelectorAll('.faculty-card').forEach((card) => {
      card.addEventListener('show.bs.dropdown', () => card.classList.add('dropdown-open'));
      card.addEventListener('hide.bs.dropdown', () => card.classList.remove('dropdown-open'));
    });
  });
</script>
</body>

</html>
