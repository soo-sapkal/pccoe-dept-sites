<?php
$pageTitle = 'Academics Calendar & Archive | PCCOE MCA Pune';
$pageDescription = 'View the PCCOE MCA Academic Calendar pages, legacy rules & regulations, syllabus documents, and direct links to FYMCA & SYMCA semester calendars.';
$pageKeywords = 'PCCOE MCA Calendar, Academic Calendar Archive, MCA Syllabus 2020-2021, MCA Rules and Regulations';
$ogUrl = 'https://mca.pccoepune.com/academics-calendar.php';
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
        <a href="academics.php">Academics</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Academics Calendar</span>
      </nav>
      <h1 class="page-title">Academics at PCCOE MCA – Calendar</h1>
      <p class="page-subtitle">Departmental academic calendar pages alongside links to current FYMCA &amp; SYMCA semester schedules.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <!-- Current & Archive Calendar Navigation -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-calendar-days"></i> Academic Calendars &amp; Related Portals</h2>
            <span class="content-card-badge">Schedules</span>
          </div>
          <div class="row g-2">
            <div class="col-sm-6 col-lg-4">
              <a href="fymca-calendar.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-calendar me-2"></i>FYMCA Calendar (2025–26)</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="symca-calendar.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-calendar me-2"></i>SYMCA Calendar (2025–26)</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="event-calendar.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-calendar-check me-2"></i>Event Calendar</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-house me-2"></i>Academics Home</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics-administration.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-user-gear me-2"></i>Academics Administration</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics-activities.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-chalkboard-user me-2"></i>Academic Activities</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </section>

        <!-- Calendar Pages Gallery -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-image"></i> Academic Calendar Sheets</h2>
            <span class="content-card-badge">2 Pages</span>
          </div>
          <div class="mca-gallery-grid">
            <figure class="mca-gallery-card mb-0" data-lightbox-src="assets/images/academics-calendar-page-1.jpg" data-lightbox-caption="Academic Calendar Page 1">
              <div class="mca-gallery-thumb">
                <img src="assets/images/academics-calendar-page-1.jpg" alt="Academic Calendar Page 1" loading="lazy">
                <span class="mca-gallery-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
              </div>
              <figcaption>Academic Calendar — Page 1</figcaption>
            </figure>

            <figure class="mca-gallery-card mb-0" data-lightbox-src="assets/images/academics-calendar-page-2.jpg" data-lightbox-caption="Academic Calendar Page 2">
              <div class="mca-gallery-thumb">
                <img src="assets/images/academics-calendar-page-2.jpg" alt="Academic Calendar Page 2" loading="lazy">
                <span class="mca-gallery-zoom"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
              </div>
              <figcaption>Academic Calendar — Page 2</figcaption>
            </figure>
          </div>
        </section>

        <!-- Archive Reference Documents (Preserved from legacy academics-calendar.php) -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-folder-open"></i> Historical Regulations, Syllabi &amp; Time Table Archive</h2>
            <span class="content-card-badge">2020–2022</span>
          </div>
          <!-- Preserved Legacy Commented Block in #download-links:
          MCA Rules and Regulations (2020-2021) | MCA Syllabus 2020-2021 | MCA Syllabus 2021-2022 | Time Table 2021-2022 Sem-I
          -->
          <div class="pdf-grid">
            <a class="pdf-card" href="assets/pdf/academics-download/MCA%20Rules%20and%20Regulations%202020-2021.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">MCA Rules and Regulations (2020–2021)</span>
                  <span class="pdf-meta"><i class="fa-regular fa-folder-open"></i> Autonomous R&amp;R</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="assets/pdf/academics-download/MCA%20Syllabus%202020-2021.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">MCA Syllabus for 2020–2021</span>
                  <span class="pdf-meta"><i class="fa-regular fa-folder-open"></i> Curriculum PDF</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="assets/pdf/academics-download/MCA%20Syllabus%202021-2022.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">MCA Syllabus for 2021–2022</span>
                  <span class="pdf-meta"><i class="fa-regular fa-folder-open"></i> Curriculum PDF</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="assets/pdf/academics-download/Time%20Table%202021-2022%20Sem-I.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Time Table for 2021–2022 (Sem I)</span>
                  <span class="pdf-meta"><i class="fa-regular fa-folder-open"></i> Semester Schedule</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
          </div>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
