<?php
$pageTitle = 'Student Satisfaction Survey - AI & ML Department | PCCOE';
$pageDescription = 'Check PCCOE AI & ML Department\'s Student Satisfaction Index (2024-25 & 2025-26). Feedback metrics on academic experience and facilities.';
$pageKeywords = 'Student Satisfaction Index, SSI PCCOE, AI & ML student feedback, PCCOE satisfaction report, academic quality feedback';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

  <section class="page-header-banner" aria-label="Page Title &amp; Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Student Satisfaction Index</span>
      </nav>
      <h1 class="page-title">Student Satisfaction Index</h1>
      <p class="page-subtitle">
        Semester-wise Student Satisfaction Index (SSI) feedback reports for AY 2025-26 and AY 2024-25.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chart-bar" aria-hidden="true"></i> Student Satisfaction Index 2025-26
            </h2>
            <span class="content-card-badge">Sem-I</span>
          </div>
          <div class="aiml-gallery-card" data-lightbox-src="assets/images/student%20satisfaction%20report/students-satisfaction-index-2025-26-sem-i.webp"
            data-lightbox-caption="Student Satisfaction Index 2025-26 (Sem-I)">
            <div class="p-3 bg-white text-center">
              <img class="ssi-chart img-fluid mx-auto"
                src="assets/images/student%20satisfaction%20report/students-satisfaction-index-2025-26-sem-i.webp"
                alt="Student Satisfaction Index 2025-26 Sem-I Report">
            </div>
            <div class="aiml-gallery-caption d-flex justify-content-between align-items-center">
              <span>Student Satisfaction Index 2025-26 (Sem-I)</span>
              <span class="small text-primary"><i class="fa-solid fa-magnifying-glass-plus me-1"></i> Click to enlarge</span>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chart-column" aria-hidden="true"></i> Student Satisfaction Index 2024-25
            </h2>
            <span class="content-card-badge">Sem-I &amp; Sem-II</span>
          </div>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="aiml-gallery-card h-100" data-lightbox-src="assets/images/student%20satisfaction%20report/students-satisfaction-index-2024-25-sem-i.webp"
                data-lightbox-caption="Student Satisfaction Index 2024-25 (Sem-I)">
                <div class="p-3 bg-white text-center">
                  <img class="ssi-chart img-fluid mx-auto"
                    src="assets/images/student%20satisfaction%20report/students-satisfaction-index-2024-25-sem-i.webp"
                    alt="Student Satisfaction Index 2024-25 Sem-I Report">
                </div>
                <div class="aiml-gallery-caption">Student Satisfaction Index 2024-25 (Sem-I)</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="aiml-gallery-card h-100" data-lightbox-src="assets/images/student%20satisfaction%20report/students-satisfaction-index-2024-25-sem-ii.webp"
                data-lightbox-caption="Student Satisfaction Index 2024-25 (Sem-II)">
                <div class="p-3 bg-white text-center">
                  <img class="ssi-chart img-fluid mx-auto"
                    src="assets/images/student%20satisfaction%20report/students-satisfaction-index-2024-25-sem-ii.webp"
                    alt="Student Satisfaction Index 2024-25 Sem-II Report">
                </div>
                <div class="aiml-gallery-caption">Student Satisfaction Index 2024-25 (Sem-II)</div>
              </div>
            </div>
          </div>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
