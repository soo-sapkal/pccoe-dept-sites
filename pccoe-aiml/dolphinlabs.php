<?php
$pageTitle = 'Dolphin Labs Pvt Ltd Collaboration - AI & ML | PCCOE Pune';
$pageDescription = 'Centre of Excellence in Applied AI and five-year MoU (Aug 2025 - July 2030) between PCCOE CSE (AI & ML) and Dolphin Labs Pvt Ltd, Pune.';
$pageKeywords = 'Dolphin Labs Pune, Applied AI Centre of Excellence, PCCOE AI ML MoU, robotics training, embedded systems';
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
        <span class="breadcrumb-current">Dolphin Labs Pvt Ltd, Pune</span>
      </nav>
      <h1 class="page-title">Dolphin Labs Pvt Ltd, Pune</h1>
      <p class="page-subtitle">
        Centre of Excellence in &ldquo;Applied AI&rdquo; &bull; Five-Year MoU (August 2025 to July 2030).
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
              <i class="fa-solid fa-microchip" aria-hidden="true"></i> Dolphin Labs Pvt Ltd, Pune
            </h2>
          </div>

          <div class="row g-4 align-items-center">
            <div class="col-lg-6">
              <p style="text-align: justify;">
                Passionate about empowering innovation through cutting-edge embedded solutions. Founded with the vision
                of making technology accessible, practical, and impactful, we specialize in designing, developing, and
                implementing embedded systems across diverse industries.
              </p>
              <div class="p-3 rounded mb-3" style="background: var(--pccoe-navy-wash); border-left: 4px solid var(--pccoe-gold-primary);">
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">Centre of Excellence in &ldquo;Applied AI&rdquo;</div>
              </div>
              <h3 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy-darkest);">Association with Dolphin Labs Pvt Ltd, Pune</h3>
              <ul class="mb-0 ps-3">
                <li class="mb-1">Sponsored &amp; Industry Research Projects</li>
                <li class="mb-1">Industry Trainings</li>
                <li class="mb-1">Internship by Dolphin Labs to PCCOE students</li>
                <li class="mb-1">Lab development</li>
                <li class="mb-1">Collaborative research</li>
                <li>MoU is set up for five years from August 2025 to July 2030</li>
              </ul>
            </div>

            <div class="col-lg-6">
              <div id="dolphinCarousel" class="carousel slide fdp-carousel shadow-sm rounded overflow-hidden" data-bs-ride="carousel"
                aria-label="Dolphin Labs Collaboration Photos">
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs1.webp" class="d-block w-100"
                      alt="Dolphin Labs Collaboration 1" style="height: 300px; object-fit: cover;"
                      data-lightbox-src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs1.webp"
                      data-lightbox-caption="Dolphin Labs Pvt Ltd Collaboration (1/3)">
                  </div>
                  <div class="carousel-item">
                    <img src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs2.webp" class="d-block w-100"
                      alt="Dolphin Labs Collaboration 2" style="height: 300px; object-fit: cover;"
                      data-lightbox-src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs2.webp"
                      data-lightbox-caption="Dolphin Labs Pvt Ltd Collaboration (2/3)">
                  </div>
                  <div class="carousel-item">
                    <img src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs3.webp" class="d-block w-100"
                      alt="Dolphin Labs Collaboration 3" style="height: 300px; object-fit: cover;"
                      data-lightbox-src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs3.webp"
                      data-lightbox-caption="Dolphin Labs Pvt Ltd Collaboration (3/3)">
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#dolphinCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#dolphinCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-robot" aria-hidden="true"></i> Industry Trainings Conducted Under MoU
            </h2>
          </div>

          <div class="mb-4">
            <p class="fw-semibold" style="text-align: justify;">
              1. Department of CSE (AI &amp; ML) has successfully organized a One-Week Industry Training Program on
              &ldquo;Robotics&rdquo; for the students of CSE (AI &amp; ML), PCCoE in association with Dolphin Embedded Systems Lab
              Pvt. Ltd., Pune from 18th August 2025 to 23rd August 2025.
            </p>
            <div class="aiml-gallery-grid">
              <?php for ($i = 1; $i <= 5; $i++): ?>
              <figure class="aiml-gallery-card">
                <img src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs-mou1-<?= $i ?>.webp"
                  alt="Robotics Industry Training Program photo <?= $i ?>"
                  data-lightbox-src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs-mou1-<?= $i ?>.webp"
                  data-lightbox-caption="One-Week Robotics Industry Training (Aug 2025) - Photo <?= $i ?>">
              </figure>
              <?php endfor; ?>
            </div>
          </div>

          <hr class="my-4">

          <div class="mb-4">
            <p class="fw-semibold" style="text-align: justify;">
              2. Department of CSE (AI &amp; ML) has successfully organized a One-Week Faculty Development Program on
              &ldquo;Robotics&rdquo; for the Faculties in association with Dolphin Embedded Systems Lab Pvt. Ltd., Pune
              from 9th Feb 2026 to 14th Feb 2026.
            </p>
            <div class="aiml-gallery-grid">
              <?php for ($i = 1; $i <= 5; $i++): ?>
              <figure class="aiml-gallery-card">
                <img src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs-mou2-<?= $i ?>.webp"
                  alt="Robotics Faculty Development Program photo <?= $i ?>"
                  data-lightbox-src="assets/images/Industry%20Interaction/dolphinlabs/dolphinlabs-mou2-<?= $i ?>.webp"
                  data-lightbox-caption="One-Week Robotics FDP (Feb 2026) - Photo <?= $i ?>">
              </figure>
              <?php endfor; ?>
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
