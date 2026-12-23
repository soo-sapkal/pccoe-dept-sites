<?php
$pageTitle = 'MCA Results 2024–26 & 2023–25 | PCCOE MCA Pune';
$pageDescription = 'First-year results for the 2024–26 batch and both years of the 2023–25 batch.';
$pageKeywords = 'PCCOE MCA, MCA Results 2024–26 & 2023–25, Pune';
$ogUrl = 'https://mca.pccoepune.com/academics-res1.php';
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
        <span class="breadcrumb-current">MCA Results 2024–26 &amp; 2023–25</span>
      </nav>
      <h1 class="page-title">MCA Results 2024–26 &amp; 2023–25</h1>
      <p class="page-subtitle">First-year results for the 2024–26 batch and both years of the 2023–25 batch.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">
        <?php $showAcademicCalendar = true; include __DIR__ . '/partials/academic-photos.php'; ?>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> FYMCA · Batch 2024-26</h2>
            <span class="content-card-badge">95.65% passed</span>
          </div>
          <p><strong>Class size</strong> 69 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="FYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>ROHIT KUMAR</td><td>9.6</td></tr>
                <tr><td>2</td><td>JADHAV LATISHA HANMANT</td><td>9.6</td></tr>
                <tr><td>3</td><td>TANYA SHARMA</td><td>9.45</td></tr>
                <tr><td>4</td><td>GODGE DHANASHRI BABASAHEB</td><td>9.4</td></tr>
                <tr><td>5</td><td>RAJPUT UTKARSH MADHURENDRA SINGH</td><td>9.3</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> FYMCA · Batch 2023-25</h2>
            <span class="content-card-badge">85.07% passed</span>
          </div>
          <p><strong>Class size</strong> 67 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="FYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>PRATIK INDRAJIT RATHOD</td><td>9.7</td></tr>
                <tr><td>2</td><td>JESSE JAMES MOSES</td><td>9.64</td></tr>
                <tr><td>3</td><td>LONDHE RAJANI SANJAY</td><td>9.64</td></tr>
                <tr><td>4</td><td>PARBHAT KUMAR</td><td>9.6</td></tr>
                <tr><td>5</td><td>PRABHUJYOTI SINGH</td><td>9.56</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> SYMCA · Batch 2023-25</h2>
            <span class="content-card-badge">98.46% passed</span>
          </div>
          <p><strong>Class size</strong> 65 students</p>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="SYMCA top five students">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name</th><th scope="col">SGP Average</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>PRATIK INDRAJIT RATHOD</td><td>9.76</td></tr>
                <tr><td>2</td><td>JESSE JAMES MOSES</td><td>9.68</td></tr>
                <tr><td>3</td><td>PRABHUJYOTI SINGH</td><td>9.65</td></tr>
                <tr><td>4</td><td>PARBHAT KUMAR</td><td>9.43</td></tr>
                <tr><td>5</td><td>LONDHE RAJANI SANJAY</td><td>9.4</td></tr>
              </tbody>
            </table>
          </div>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
