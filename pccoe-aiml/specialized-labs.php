<?php
$pageTitle = 'Specialized AI & ML Labs - Research Facilities | PCCOE CSE';
$pageDescription = 'Explore PCCOE\'s advanced AI & ML research labs including Artificial Intelligence, Data Science, Embedded AI & Algorithm laboratories. NAAC A-Grade accredited facilities.';
$pageKeywords = 'artificial intelligence laboratory, data science lab, embedded AI lab, algorithm laboratory, research facilities, PCCOE CSE AI ML, NAAC accredited, NBA accredited';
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
        <span>Research</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Specialized Labs</span>
      </nav>
      <h1 class="page-title">Specialized Labs</h1>
      <p class="page-subtitle">
        State-of-the-art computing laboratories supporting AI, Machine Learning, Data Science, Embedded AI, and Algorithms.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- 1. LABORATORY PHOTO CAROUSEL -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-desktop" aria-hidden="true"></i> SPECIALIZED LABS
            </h2>
            <span class="content-card-badge">6 Gallery Views</span>
          </div>

          <div id="labsCarousel" class="carousel slide fdp-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
              <button type="button" data-bs-target="#labsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Lab Photo 1"></button>
              <button type="button" data-bs-target="#labsCarousel" data-bs-slide-to="1" aria-label="Lab Photo 2"></button>
              <button type="button" data-bs-target="#labsCarousel" data-bs-slide-to="2" aria-label="Lab Photo 3"></button>
              <button type="button" data-bs-target="#labsCarousel" data-bs-slide-to="3" aria-label="Lab Photo 4"></button>
              <button type="button" data-bs-target="#labsCarousel" data-bs-slide-to="4" aria-label="Lab Photo 5"></button>
              <button type="button" data-bs-target="#labsCarousel" data-bs-slide-to="5" aria-label="Lab Photo 6"></button>
            </div>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="assets/images/lab/specialized-lab-facilities-01.webp" alt="Specialized Laboratory Facility 1">
              </div>
              <div class="carousel-item">
                <img src="assets/images/lab/specialized-lab-facilities-02.webp" alt="Specialized Laboratory Facility 2">
              </div>
              <div class="carousel-item">
                <img src="assets/images/lab/specialized-lab-facilities-03.webp" alt="Specialized Laboratory Facility 3">
              </div>
              <div class="carousel-item">
                <img src="assets/images/lab/specialized-lab-facilities-04.webp" alt="Specialized Laboratory Facility 4">
              </div>
              <div class="carousel-item">
                <img src="assets/images/lab/specialized-lab-facilities-05.webp" alt="Specialized Laboratory Facility 5">
              </div>
              <div class="carousel-item">
                <img src="assets/images/lab/specialized-lab-facilities-06.webp" alt="Specialized Laboratory Facility 6">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#labsCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#labsCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </section>

        <!-- 2. LABS DIRECTORY GRID -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-server" aria-hidden="true"></i> LABS
            </h2>
            <span class="content-card-badge">5 Specialized Labs</span>
          </div>

          <div class="aiml-gallery-grid">
            <div class="aiml-gallery-card"
              data-lightbox-src="assets/images/Research/Specialized%20Labs/artificial-intelligence-lab.webp"
              data-lightbox-caption="Artificial Intelligence Laboratory">
              <div class="aiml-gallery-thumb">
                <img src="assets/images/Research/Specialized%20Labs/artificial-intelligence-lab.webp"
                  alt="Artificial Intelligence Laboratory" loading="lazy">
                <span class="aiml-gallery-zoom"><i class="fa-solid fa-expand"></i></span>
              </div>
              <div class="aiml-gallery-caption text-center">Artificial Intelligence Laboratory</div>
            </div>

            <div class="aiml-gallery-card"
              data-lightbox-src="assets/images/Research/Specialized%20Labs/programming-lab.webp"
              data-lightbox-caption="Programming Laboratory">
              <div class="aiml-gallery-thumb">
                <img src="assets/images/Research/Specialized%20Labs/programming-lab.webp"
                  alt="Programming Laboratory" loading="lazy">
                <span class="aiml-gallery-zoom"><i class="fa-solid fa-expand"></i></span>
              </div>
              <div class="aiml-gallery-caption text-center">Programming Laboratory</div>
            </div>

            <div class="aiml-gallery-card"
              data-lightbox-src="assets/images/Research/Specialized%20Labs/embedded-ai-lab.webp"
              data-lightbox-caption="Embedded AI Laboratory">
              <div class="aiml-gallery-thumb">
                <img src="assets/images/Research/Specialized%20Labs/embedded-ai-lab.webp"
                  alt="Embedded AI Laboratory" loading="lazy">
                <span class="aiml-gallery-zoom"><i class="fa-solid fa-expand"></i></span>
              </div>
              <div class="aiml-gallery-caption text-center">Embedded Al Laboratory</div>
            </div>

            <div class="aiml-gallery-card"
              data-lightbox-src="assets/images/Research/Specialized%20Labs/data-science-lab.webp"
              data-lightbox-caption="Data Science Laboratory">
              <div class="aiml-gallery-thumb">
                <img src="assets/images/Research/Specialized%20Labs/data-science-lab.webp"
                  alt="Data Science Laboratory" loading="lazy">
                <span class="aiml-gallery-zoom"><i class="fa-solid fa-expand"></i></span>
              </div>
              <div class="aiml-gallery-caption text-center">Data Science Laboratory</div>
            </div>

            <div class="aiml-gallery-card"
              data-lightbox-src="assets/images/Research/Specialized%20Labs/algorithms-lab.webp"
              data-lightbox-caption="Algorithm Laboratory">
              <div class="aiml-gallery-thumb">
                <img src="assets/images/Research/Specialized%20Labs/algorithms-lab.webp"
                  alt="Algorithm Laboratory" loading="lazy">
                <span class="aiml-gallery-zoom"><i class="fa-solid fa-expand"></i></span>
              </div>
              <div class="aiml-gallery-caption text-center">Algorithm Laboratory</div>
            </div>
          </div>

          <!-- Preserved commented-out legacy lab cards from source specialized-labs:
          - Hardware Lab-II | assets/images/lab/hardware.jpg
          - Database & Information Managment Lab | assets/images/lab/dbms.jpg
          - Algorithms Lab- I | assets/images/lab/algo.jpg
          - Virtualization Lab | assets/images/lab/virtual.jpg
          - System Programming Lab | assets/images/lab/splab.jpg
          - Algorithm Lab II | assets/images/lab/algo1.jpg
          - Hardware Lab-I | assets/images/lab/hardware.jpg
          - Project & Innovation Lab -I | assets/images/lab/pi1.jpg
          - Project & Innovation Lab -II | assets/images/lab/pi2.jpg
          - PG Research Lab | assets/images/lab/pg.jpg
          - Language Lab | assets/images/lab/language.jpg
          -->
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
