<?php
$pageTitle = 'NEP Projection | PCCOE MCA Pune';
$pageDescription = 'Course abbreviations and credit distribution under the 2024 regulations.';
$pageKeywords = 'PCCOE MCA, NEP Projection, Pune';
$ogUrl = 'https://mca.pccoepune.com/academics-nep.php';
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
        <span class="breadcrumb-current">NEP Projection</span>
      </nav>
      <h1 class="page-title">NEP Projection</h1>
      <p class="page-subtitle">Course abbreviations and credit distribution under the 2024 regulations.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">
        <?php $showAcademicCalendar = true; include __DIR__ . '/partials/academic-photos.php'; ?>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-book-open"></i> Course Abbreviations</h2>
          </div>
          <div class="bos-table-wrap table-responsive">
            <table class="bos-table" aria-label="Course Abbreviations">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Abbreviation</th><th scope="col">Type of Course</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>BSC</td><td>Basic Science Course</td></tr>
                <tr><td>2</td><td>PCC</td><td>Programme Core Course</td></tr>
                <tr><td>3</td><td>PEC</td><td>Programme Elective Course</td></tr>
                <tr><td>4</td><td>OEC</td><td>Open Elective</td></tr>
                <tr><td>5</td><td>VSEC</td><td>Vocational and Skill Enhancement Course</td></tr>
                <tr><td>6</td><td>AEC</td><td>Ability Enhancement Course</td></tr>
                <tr><td>7</td><td>EEM</td><td>Entrepreneurship/Economics/Management Course</td></tr>
                <tr><td>8</td><td>ELC</td><td>Experiential Learning Courses</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-book-open"></i> Course-wise Credit Distribution</h2>
          </div>
          <div class="bos-table-wrap table-responsive">
            <table class="bos-table" aria-label="Course-wise Credit Distribution">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Type of Course</th><th scope="col">No. of Courses</th><th colspan="2" scope="colgroup">Credits</th></tr>
                <tr><th></th><th></th><th></th><th scope="col">No.</th><th scope="col">%</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Basic Science Course</td><td>2</td><td>8</td><td>10</td></tr>
                <tr><td>2</td><td>Programme Core Course</td><td>12</td><td>24</td><td>30</td></tr>
                <tr><td>3</td><td>Programme Elective Course</td><td>7</td><td>16</td><td>20</td></tr>
                <tr><td>4</td><td>Open Elective</td><td>1</td><td>2</td><td>2.5</td></tr>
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
