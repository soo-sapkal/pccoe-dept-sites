<?php
$pageTitle = 'Gynotsav 2025 | PCCOE MCA Pune';
$pageDescription = 'MCA student research conference held on 21 and 22 March 2025.';
$pageKeywords = 'PCCOE MCA, Gynotsav 2025, Pune';
$ogUrl = 'https://mca.pccoepune.com/gynotsav-2025.php';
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
        <span class="breadcrumb-current">Gynotsav 2025</span>
      </nav>
      <h1 class="page-title">Gynotsav 2025</h1>
      <p class="page-subtitle">MCA student research conference held on 21 and 22 March 2025.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">
        <?php $showAcademicCalendar = true; include __DIR__ . '/partials/academic-photos.php'; ?>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-microphone"></i> About the Event</h2>
          </div>
          <p>MCA Department has organized a baby conference titled “Gyanotsav” on 21st and 22nd March 2025, as a part of FA1 and FA2. Considering the need and nature of MCA program, we have conducted (1) Project Presentation (2) Poster Presentation (3) Paper Presentation activities under the banner of “Gyanotsav”. Department has completed FA1 and FA2 for (1) Web Development using Django (2) Data Science (3) Mathematical Foundation for Computer Application - 2 courses of FYMCA Sem II with the help of these activities. The judges from Persistent, iValua, Qualys, Abhinav Institute, and Cambridge Institute were called for the assessment.</p>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> Outcomes</h2>
          </div>
          <ul class="mb-0">
            <li class="mb-2">Total 69 projects were built by FY MCA students. Titles of some remarkable projects are Phishing URL Detector, Smart Hiring Hub, Crowd Sourced Urban Farming, AI-powered Healthcare Platform</li>
            <li class="mb-2">Total 35 technical posters presented on research topics like Data science and Mathematical foundations.</li>
            <li class="mb-2">Few papers are ready from SY MCA students for publication in UGC care journals</li>
            <li class="mb-2">Potential projects are shortlisted for Copyright filing</li>
            <li class="mb-2">Based on the experts evaluation reports few projects will be extended further as their mini projects.</li>
          </ul>
          <a class="btn btn-outline-primary mt-3" href="assets/pdf/academics/gynotsav-2025/Baby-Conference-Report-Gynotsav-2025.pdf" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-file-pdf"></i> Conference report (PDF)</a>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
