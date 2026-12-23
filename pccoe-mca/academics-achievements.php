<?php
$pageTitle = 'Academics Achievements | PCCOE Pune';
$pageDescription = $pageTitle;
$pageKeywords = $pageTitle;
$ogUrl = 'https://mca.pccoepune.com/academics-achievements.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

  <!-- ========================================================================
       PAGE HEADER BANNER (Breadcrumb & Title)
       ======================================================================== -->
  <section class="page-header-banner">
  <div class="container">
    <nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Academics Achievements</span></nav>
    <h1 class="page-title">Academics Achievements</h1>
  </div>
</section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
      <article id="article-start" tabindex="-1" class="col-12 page-article">
        <?php include __DIR__ . '/partials/academic-photos.php'; ?>
<section class="content-card" style="overflow-wrap: anywhere">
<h3 class="content-card-title mb-3 mt-3">Academics at PCCOE MCA</h3>
<h3 class="content-card-title mb-3 mt-3">Academics Achievements</h3>
<hr/>
</section>
</article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
