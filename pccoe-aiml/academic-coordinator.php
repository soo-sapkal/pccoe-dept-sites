<?php
$pageTitle = 'Academic Coordinator - AI & ML Department | PCCOE Pune';
$pageDescription = 'Meet Prof. Santwana Gudadhe, Academic Coordinator for AI & ML at PCCOE Pune. Discover our outcome-based curriculum & cutting-edge labs.';
$pageKeywords = 'Academic Coordinator AI ML, Prof. Santwana Gudadhe, PCCOE CSE AIML academics, outcome-based curriculum, PCCOE Pune';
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
        <span class="breadcrumb-current">Academic Coordinator</span>
      </nav>
      <h1 class="page-title">Academic Coordinator</h1>
      <p class="page-subtitle">
        Academic governance and outcome-based curriculum coordination in the Department of CSE (AI &amp; ML).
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
              <i class="fa-solid fa-user-tie" aria-hidden="true"></i> Academic coordinator
            </h2>
            <span class="content-card-badge">Academics</span>
          </div>

          <div class="hod-profile-layout">
            <article class="faculty-card coordinator-profile-card text-center">
              <div class="profile-photo-wrap mb-3">
                <img class="profile-photo" src="assets/images/BOS/santwana-gudadhe-academic-coordinator.webp"
                  alt="Prof. Santwana Gudadhe - Academic Coordinator">
              </div>
              <h3 class="faculty-card-name">Prof. Santwana Gudadhe</h3>
              <p class="faculty-card-desig mb-1">Academic Coordinator &amp; Assistant Professor</p>
              <p class="small text-muted mb-0">Dept. of CSE (AI &amp; ML), PCCOE Pune</p>
              <div class="coordinator-contact-box">
                <div class="coordinator-contact-row">
                  <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                  <div>
                    <div class="text-muted" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Email</div>
                    <a href="mailto:santwana.gudadhe@pccoepune.org">santwana.gudadhe@pccoepune.org</a>
                  </div>
                </div>
                <div class="coordinator-contact-row">
                  <i class="fa-solid fa-phone" aria-hidden="true"></i>
                  <div>
                    <div class="text-muted" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.04em;">Contact</div>
                    <a href="tel:8380095194">+91 83800 95194</a>
                  </div>
                </div>
              </div>
            </article>

            <div class="profile-message" style="text-align: justify;">
              <p class="mb-0">
                <strong>Computer Science &amp; Engineering (Artificial Intelligence and Machine Learning)</strong> Course started
                with an aim to develop high quality professionals in the area of Artificial Intelligence and Machine
                Learning emerging technologies. The Computer Science and Engineering (Artificial Intelligence and Machine
                Learning) Department has built, cutting-edge computer labs and classrooms outfitted with contemporary
                instructional aids and computing equipment. The department's experienced faculty and dedicated staff work
                hard to shape students' technical skills and overall personalities through meticulously designed
                outcome-based curriculum delivery and enjoyable co-curricular and extracurricular learning activities.
              </p>
            </div>
          </div>
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
