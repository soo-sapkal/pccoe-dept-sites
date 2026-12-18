<?php
$pageTitle = 'News & Media | PCCOE MCA Pune';
$pageDescription = 'Press coverage of MCA department events and faculty development programmes.';
$pageKeywords = 'PCCOE MCA, News & Media, Pune';
$ogUrl = 'https://mca.pccoepune.com/newsandmedia.php';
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
        <a href="about-mca.php">About Us</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">News &amp; Media</span>
      </nav>
      <h1 class="page-title">News &amp; Media</h1>
      <p class="page-subtitle">Press coverage of MCA department events and faculty development programmes.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-newspaper"></i> Faculty Development Programme on Data Science &amp; Technical Writing</h2>
          </div>
          <p>29–30 August 2024</p>
          <a href="assets/images/faculty-development-data-science-technical-writing-2024.jpg" target="_blank" rel="noopener noreferrer"><img class="img-fluid rounded border d-block mx-auto" src="assets/images/faculty-development-data-science-technical-writing-2024.jpg" alt="Press clipping on the Data Science and Technical Writing programme"></a>
        </section>

        <a class="btn btn-outline-primary" href="https://youtu.be/FKXRu9yoPh4" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-video"></i> Campus tour</a>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
