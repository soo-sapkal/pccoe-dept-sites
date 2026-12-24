<?php
$pageTitle = 'Academic Results - AI & ML Department | PCCOE';
$pageDescription = 'Check PCCOE\'s AI & ML department academic results and analysis across SY & TY B.Tech semesters. Review 4-year pass trends.';
$pageKeywords = 'Academic Results AI ML, PCCOE CSE AIML results, result analysis, SY B.Tech results, TY B.Tech results';
$extraHead = '<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>';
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
        <span>Academics</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Academic Results</span>
      </nav>
      <h1 class="page-title">Academic Results</h1>
      <p class="page-subtitle">
        Four-year Academic Result Summary &amp; Analysis for B.Tech CSE (AI &amp; ML).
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
              <i class="fa-solid fa-chart-line" aria-hidden="true"></i> Academic results
            </h2>
            <span class="content-card-badge">Last 4 Years</span>
          </div>

          <div class="rounded-3 border overflow-hidden shadow-sm bg-white">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2 border-bottom"
              style="background: var(--pccoe-navy-wash);">
              <span class="fw-semibold small" style="color: var(--pccoe-navy-darkest);">
                <i class="fa-solid fa-table-list text-primary me-1" aria-hidden="true"></i> Academic Results Summary (Last 4 Years)
              </span>
              <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-primary btn-sm"
                  data-lightbox-src="assets/images/academic-results-last-4-years.webp"
                  data-lightbox-caption="Academic Results - Last 4 Years">
                  <i class="fa-solid fa-expand me-1"></i> Interactive Zoom View
                </button>
                <a href="assets/images/academic-results-last-4-years.webp"
                  target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                  <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Full Image
                </a>
              </div>
            </div>
            <div class="position-relative p-3 bg-white text-center" role="button" tabindex="0"
              data-lightbox-src="assets/images/academic-results-last-4-years.webp"
              data-lightbox-caption="Academic Results - Last 4 Years"
              aria-label="Open Academic Results Summary in interactive zoom modal">
              <img src="assets/images/academic-results-last-4-years.webp"
                alt="Academic Results - Last 4 Years" class="img-fluid rounded mx-auto" style="cursor: zoom-in;">
            </div>
          </div>

          <!-- Preserved commented-out Academic Year 2023-24 & 2022-23 Chart.js result analysis & images from source academic-results:
          - Academic Year 2023-24:
            * syChart (SY B Tech-2023-24 SEM-I):
              BCS3401 Data Science (Pass 73, Fail 5, 93.59%), BCS3402 Discrete Mathematics (Pass 76, Fail 2, 96.15%),
              BCS3403 Computer Organization & Operating System (Pass 75, Fail 3, 96.15%), BCS3404 Data Structures (Pass 74, Fail 4, 94.87%),
              BCS3405 Object Oriented Programming (Pass 74, Fail 4, 94.87%).
            * tyChart (TY B Tech-2023-24 SEM-I):
              BCS5416 Algorithms Design & Analysis (Pass 69, Fail 0, 100%), BCS5417 Computer Networks & Internet of Things (Pass 68, Fail 1, 98.55%),
              BCS5418 Automata Theory (Pass 69, Fail 0, 100%), BCS5419 Computer Vision (Pass 68, Fail 1, 98.55%), BCS5420 Deep Learning (Pass 68, Fail 1, 98.55%).
            * Legacy images: https://aiml.pccoepune.com/assets/images/Academics/sy_23-24_1.webp, ty_23-24_1.webp
          - Academic Year 2022-2023:
            * sySemIChart (S.Y. BTech SEM-I 2022-23):
              BCS3401 Data Science (73/1/98.65%), BCS3402 Discrete Mathematics (74/0/100%), BCS3403 COOS (74/0/100%), BCS3404 Data Structures (74/0/100%), BCS3405 OOP (73/1/98.65%).
            * sySemIIChart (S.Y. BTech SEM-II 2022-23):
              BCS4409 Machine Learning (68/1/98.55%), BCS4410 Database Systems (69/0/100%), BCS4411 Software Engineering (68/1/98.55%), BCS4412 Artificial Intelligence (69/0/100%).
            * Legacy images: https://aiml.pccoepune.com/assets/images/Academics/sy_22-23_1.webp, sy_22-23_2.webp
          -->
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
