<?php
$pageTitle = 'MCA Learning Resources – Library & Study Material';
$pageDescription = 'Access curated video lectures and study material across Artificial Intelligence, Cloud Computing, and Android Development at PCCOE MCA Pune.';
$pageKeywords = 'MCA Learning Resources, AI Cloud Android Lectures PCCOE MCA, Study Material MCA';
$ogUrl = 'https://mca.pccoepune.com/learning-resources.php';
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
        <span>Academics</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Learning Resources</span>
      </nav>
      <h1 class="page-title">Learning Resources</h1>
      <p class="page-subtitle">Curated department video lectures across Artificial Intelligence, Cloud Computing, and Android Development.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <!-- Category Jump Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <a href="#artificial-intelligence" class="metric-card h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-robot"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">Artificial Intelligence</div>
                <div class="small text-muted">3 Video Lectures</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#cloud-computing" class="metric-card accent-gold h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-cloud"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">Cloud Computing</div>
                <div class="small text-muted">12 Video Lectures</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#android" class="metric-card accent-cyan h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-brands fa-android"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">Android</div>
                <div class="small text-muted">3 Video Lectures</div>
              </div>
            </a>
          </div>
        </div>

        
        <section class="content-card" id="artificial-intelligence">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-robot"></i> Artificial Intelligence</h2>
            <span class="content-card-badge">3 Lectures</span>
          </div>
          <div class="mca-video-grid">
            
            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/nBxL1WgfpgY" title="AI Lecture Session 1" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>AI Lecture Session 1</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/tSu3eW-Px1U" title="AI Lecture Session 2" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>AI Lecture Session 2</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/0ISYody77GU" title="AI Lecture Session 3" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>AI Lecture Session 3</span>
              </div>
            </div>
          </div>
        </section>
        <section class="content-card" id="cloud-computing">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-cloud"></i> Cloud Computing</h2>
            <span class="content-card-badge">12 Lectures</span>
          </div>
          <div class="mca-video-grid">
            
            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/OnypV9FoCjs" title="Cloud Computing Session 1" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 1</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/6HBStPS7vB8" title="Cloud Computing Session 2" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 2</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/ube9_Oyrj24" title="Cloud Computing Session 3" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 3</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/Y6E_PzBfCEw" title="Cloud Computing Session 4" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 4</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/WcB1Z8QzqwA" title="Cloud Computing Session 5" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 5</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/gyI7sSBmAbs" title="Cloud Computing Session 6" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 6</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/WzOezu9D3H8" title="Cloud Computing Session 7" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 7</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/KFusXk4R9LU" title="Cloud Computing Session 8" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 8</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/CzfiriQsYHs" title="Cloud Computing Session 9" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 9</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/W1qQt0fubzE" title="Cloud Computing Session 10" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 10</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/TgiqreoZSzY" title="Cloud Computing Session 11" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 11</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/1ojY8F_XiEE" title="Cloud Computing Session 12" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Cloud Computing Session 12</span>
              </div>
            </div>
          </div>
        </section>
        <section class="content-card" id="android">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-brands fa-android"></i> Android</h2>
            <span class="content-card-badge">3 Lectures</span>
          </div>
          <div class="mca-video-grid">
            
            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/WqfWk_U9Bts" title="Android Session 1" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Android Session 1</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/tQGs68lbLOs" title="Android Session 2" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Android Session 2</span>
              </div>
            </div>

            <div class="mca-video-card">
              <div class="ratio ratio-16x9">
                <iframe src="https://www.youtube.com/embed/SW-q0mdTSoU" title="Android Session 3" loading="lazy" allowfullscreen></iframe>
              </div>
              <div class="mca-video-card-label">
                <i class="fa-brands fa-youtube text-danger"></i>
                <span>Android Session 3</span>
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
