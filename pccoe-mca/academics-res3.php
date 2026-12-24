<?php
$pageTitle = 'MCA Results 2021–23 | PCCOE MCA Pune';
$pageDescription = 'First- and second-year pass rates, class sizes and top five students by SGP average.';
$pageKeywords = 'PCCOE MCA, MCA Results 2021–23, Pune';
$ogUrl = 'https://mca.pccoepune.com/academics-res3.php';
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
        <span class="breadcrumb-current">MCA Results 2021–23</span>
      </nav>
      <h1 class="page-title">MCA Results 2021–23</h1>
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
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> FYMCA · Batch 2021-23</h2>
            <span class="content-card-badge">95% passed</span>
          </div>
          <p><strong>Class size</strong> 69 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="FYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Ashish C</td><td>9.755</td></tr>
                <tr><td>2</td><td>Sapkalshubham P.</td><td>9.325</td></tr>
                <tr><td>3</td><td>Sonu Kedar Prasad</td><td>9.245</td></tr>
                <tr><td>4</td><td>Vivek Jain</td><td>9.04</td></tr>
                <tr><td>5</td><td>Harsh Upreti</td><td>9.035</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> SYMCA · Batch 2021-23</h2>
            <span class="content-card-badge">97% passed</span>
          </div>
          <p><strong>Class size</strong> 69 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="SYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Ashish C</td><td>9.89</td></tr>
                <tr><td>2</td><td>Sumedh Kailash Rangari</td><td>9.77</td></tr>
                <tr><td>3</td><td>Sonu Kedar Prasad</td><td>9.61</td></tr>
                <tr><td>4</td><td>Vivek Jain</td><td>9.54</td></tr>
                <tr><td>5</td><td>Deshpande Indrayani S.</td><td>9.32</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-chart-column"></i> Batch Performance</h2>
          </div>
          <a href="assets/images/mca-results-2021-23.webp" target="_blank" rel="noopener noreferrer"><img class="img-fluid rounded border d-block mx-auto" src="assets/images/mca-results-2021-23.webp" alt="Batch 2021-23 results"></a>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
