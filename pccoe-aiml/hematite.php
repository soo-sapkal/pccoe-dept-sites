<?php
$pageTitle = 'Hematite Infotech Pvt. Ltd. Collaboration - AI & ML | PCCOE Pune';
$pageDescription = 'Five-year MoU (Feb 2026 to July 2031) between PCCOE CSE (AI & ML) and Hematite Infotech Pvt. Ltd., Pune for research, trainings, and internships.';
$pageKeywords = 'Hematite Infotech Pune, PCCOE AI ML MoU, industry training, student internships, consultancy projects';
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
        <a href="industry-associations.php" class="text-reset">Industry Associations</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Hematite Infotech Pvt. Ltd., Pune</span>
      </nav>
      <h1 class="page-title">Hematite Infotech Pvt. Ltd., Pune</h1>
      <p class="page-subtitle">
        Five-Year MoU (February 2026 to July 2031) for Industry Research, Trainings, Internships &amp; Consultancy.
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
              <i class="fa-solid fa-building" aria-hidden="true"></i> Hematite Infotech Pvt. Ltd., Pune
            </h2>
          </div>

          <div class="row g-4 align-items-center mb-4">
            <div class="col-lg-6">
              <p style="text-align: justify;">
                Hematite Infotech Pvt. Ltd, represents the highest level of competence and expertise in delivering
                technology training along with application development through multiple learning methodologies worldwide.
              </p>
              <div class="p-3 rounded mb-3" style="background: var(--pccoe-navy-wash); border-left: 4px solid var(--pccoe-gold-primary);">
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">MoU is set up for five years from Feb 2026 to July 2031</div>
              </div>
              <h3 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">Association Highlights</h3>
              <ul class="mb-0 ps-3">
                <li class="mb-1">Industry Research Projects</li>
                <li class="mb-1">Industry Trainings</li>
                <li class="mb-1">Internship by Hematite Infotech Pvt. Ltd to PCCOE students</li>
                <li class="mb-1">Lab development</li>
                <li>Consultancy Projects</li>
              </ul>
            </div>

            <div class="col-lg-6">
              <div id="hematiteCarousel" class="carousel slide fdp-carousel shadow-sm rounded overflow-hidden" data-bs-ride="carousel"
                aria-label="Hematite Infotech Collaboration Photos">
                <div class="carousel-inner">
                  <?php for ($i = 1; $i <= 3; $i++): ?>
                  <div class="carousel-item<?= $i === 1 ? ' active' : '' ?>">
                    <img src="assets/images/Industry%20Interaction/hematite/hematite<?= $i ?>.webp" class="d-block w-100"
                      alt="Hematite Infotech MoU Photo <?= $i ?>" style="height: 300px; object-fit: cover;"
                      data-lightbox-src="assets/images/Industry%20Interaction/hematite/hematite<?= $i ?>.webp"
                      data-lightbox-caption="Hematite Infotech Pvt. Ltd. Collaboration (<?= $i ?>/3)">
                  </div>
                  <?php endfor; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#hematiteCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#hematiteCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            </div>
          </div>

          <a href="industry-associations.php" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Industry Associations
          </a>
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
