<?php
$pageTitle = 'About MCA Department – PCCOE Pune | Vision & Faculty';
$pageDescription = 'Learn about the MCA Department at PCCOE Pune — established in 2007, intake 60, infrastructure, academic culture, and Head of Department Dr. Anjana Arakerimath.';
$pageKeywords = 'About MCA PCCOE, PCCOE MCA Department, HOD MCA Dr Anjana Arakerimath, DTE 6175 MCA Pune';
$ogUrl = 'https://mca.pccoepune.com/about-mca.php';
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
        <span class="breadcrumb-current">About MCA</span>
      </nav>
      <h1 class="page-title">About MCA Department</h1>
      <p class="page-subtitle">Established in 2007 (Intake: 60) under Savitribai Phule Pune University — nurturing software professionals with technical excellence and ethical values.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <!-- Quick Section Jump Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <a href="#introduction" class="metric-card h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-align-justify"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">About Us</div>
                <div class="small text-muted">Department History &amp; Purpose</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#overview" class="metric-card accent-gold h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-magnifying-glass"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">Overview</div>
                <div class="small text-muted">Intake, DTE Code &amp; Affiliation</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#hodDesk" class="metric-card accent-cyan h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-user-shield"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">HOD Desk</div>
                <div class="small text-muted">Dr. Anjana Arakerimath</div>
              </div>
            </a>
          </div>
        </div>

        <!-- About Us -->
        <section class="content-card" id="introduction">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-building-columns"></i> About Us</h2>
            <span class="content-card-badge">Since 2007</span>
          </div>
          <div class="lead-paragraph mb-0">
            <p class="mb-3">
              <strong>Master of Computer Application programme</strong> was started in the year 2007. The Master of Computer Application (MCA) degree programme is advancement over the BCA. Students looking to pursue a career in IT will find MCA the ideal fit for this purpose. The M.C.A. Department is bestowed with an experienced team of members with excellent academic records and proficiency. Excellent infrastructure, state-of-the-art computers with the latest advances in technology and comprehensive study material make the Department a class apart. Within a short span, the department has grown to a commendable level in terms of infrastructural and academic standards on par with other premier institutions in the Maharashtra (India).
            </p>
            <p class="mb-0">
              <strong>The M.C.A. Department</strong> helps in providing the I.T. and Computer Industry with world-class talent and creating some of the finest software professionals year after year. By providing concept-oriented subject knowledge through a high quality teaching that is supplemented with practical training and project development, the Department aims to bring out some of the brightest minds into the world of computers and technology.
            </p>
          </div>
        </section>

        <!-- Overview -->
        <section class="content-card" id="overview">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-circle-info"></i> Overview</h2>
            <span class="content-card-badge">DTE Code: 6175</span>
          </div>
          <div class="row g-3">
            <div class="col-md-4">
              <div class="mca-overview-card">
                <div class="mca-overview-icon"><i class="fa-solid fa-building"></i></div>
                <div>
                  <div class="mca-overview-label">Year of Establishment</div>
                  <div class="mca-overview-value">2007 (Intake : 60)</div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mca-overview-card overview-gold">
                <div class="mca-overview-icon"><i class="fa-solid fa-key"></i></div>
                <div>
                  <div class="mca-overview-label">DTE Code</div>
                  <div class="mca-overview-value">6175</div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="mca-overview-card overview-cyan">
                <div class="mca-overview-icon"><i class="fa-solid fa-handshake"></i></div>
                <div>
                  <div class="mca-overview-label">Affiliated to</div>
                  <div class="mca-overview-value">Savitribai Phule Pune University, Pune</div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- HOD Desk -->
        <section class="content-card" id="hodDesk">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-user-tie"></i> HOD Desk</h2>
            <span class="content-card-badge">Head of Department</span>
          </div>
          <div class="row g-4 align-items-start">
            <div class="col-md-4 text-center">
              <div class="p-3 rounded-3 border bg-light">
                <img src="https://mca.pccoepune.com/assets/img/staff/HOD-Dr-Anjana-Arakerimath.webp" alt="Dr. Anjana Arakerimath"
                  class="img-fluid rounded-3 shadow-sm mx-auto mb-3" style="max-height: 260px; object-fit: cover;">
                <h3 class="h5 fw-bold mb-1" style="color: var(--pccoe-navy-darkest);">Dr. Anjana Arakerimath</h3>
                <p class="small fw-semibold text-muted mb-0">(Head of Department)</p>
              </div>
            </div>
            <div class="col-md-8 profile-message">
              <p>Leading the Department of MCA today comes with the responsibility of preparing students for a rapidly evolving technological world. Our focus is to ensure that students are not only academically strong but also capable of applying their knowledge in real-world situations.</p>
              <p>The programme is structured to strengthen core concepts while encouraging practical learning, innovation, and continuous skill development. We emphasize industry relevance, problem-solving ability, and adaptability so that our students are well-prepared for professional challenges.</p>
              <p>With dedicated faculty, supportive infrastructure, and a positive academic environment, we strive to create opportunities that help students grow both technically and personally. Discipline, teamwork, and professional ethics remain at the core of our approach.</p>
              <p>We are committed to consistently improving and taking the department towards greater excellence and recognition.</p>
              <p class="mb-0">Our aim is to shape professionals who are capable, responsible, and ready to contribute meaningfully to society and the IT industry.</p>
            </div>
          </div>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
