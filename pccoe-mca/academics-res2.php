<?php
$pageTitle = 'MCA Results 2022–24 | PCCOE MCA Pune';
$pageDescription = 'First- and second-year pass rates, class sizes and top five students by SGP average.';
$pageKeywords = 'PCCOE MCA, MCA Results 2022–24, Pune';
$ogUrl = 'https://mca.pccoepune.com/academics-res2.php';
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
        <span class="breadcrumb-current">MCA Results 2022–24</span>
      </nav>
      <h1 class="page-title">MCA Results 2022–24</h1>
      <p class="page-subtitle">First- and second-year pass rates, class sizes and top five students by SGP average.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">
        <?php $showAcademicCalendar = true; include __DIR__ . '/partials/academic-photos.php'; ?>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> FYMCA · Batch 2022-24</h2>
            <span class="content-card-badge">100% passed</span>
          </div>
          <p><strong>Class size</strong> 69 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="FYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Divyanshi Chauhan</td><td>9.96</td></tr>
                <tr><td>2</td><td>Atul Agrawal</td><td>9.81</td></tr>
                <tr><td>3</td><td>Piyush Kishor Papdeja</td><td>9.52</td></tr>
                <tr><td>4</td><td>Sarvesh Sunil Adhari</td><td>9.51</td></tr>
                <tr><td>5</td><td>Sajid Hussain</td><td>9.51</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> SYMCA · Batch 2022-24</h2>
            <span class="content-card-badge">100% passed</span>
          </div>
          <p><strong>Class size</strong> 69 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="SYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Divyanshi Chauhan</td><td>9.58</td></tr>
                <tr><td>2</td><td>Piyush Kishor Papdeja</td><td>9.58</td></tr>
                <tr><td>3</td><td>Atul Agrawal</td><td>9.46</td></tr>
                <tr><td>4</td><td>Sarvesh Sunil Adhari</td><td>9.42</td></tr>
                <tr><td>5</td><td>Sritam Roy Chowdhury</td><td>9.42</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-chart-column"></i> Batch Performance</h2>
          </div>
          <a href="assets/images/mca-results-2022-24.webp" target="_blank" rel="noopener noreferrer"><img class="img-fluid rounded border d-block mx-auto" src="assets/images/mca-results-2022-24.webp" alt="Batch 2022-24 results"></a>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
