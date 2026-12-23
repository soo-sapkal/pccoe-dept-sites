<?php
$pageTitle = 'Academics Results Summary (2021–23) | PCCOE MCA Pune';
$pageDescription = 'Overall result summary and topper merit lists for FYMCA, SYMCA, and TYMCA batches for Academic Years 2022-23 and 2021-22 at PCCOE MCA Pune.';
$pageKeywords = 'PCCOE MCA Results 2022-23, MCA Results 2021-22, FYMCA Toppers, SYMCA Toppers, TYMCA Toppers, CGPA';
$ogUrl = 'https://mca.pccoepune.com/academics-results.php';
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
        <span class="breadcrumb-current">Results Summary (2021–23)</span>
      </nav>
      <h1 class="page-title">Academics at PCCOE MCA | Results</h1>
      <p class="page-subtitle">Overall academic result percentages and merit toppers for 2022–23 and 2021–22.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
      <article id="article-start" tabindex="-1" class="col-12 page-article">
        <?php include __DIR__ . '/partials/academic-photos.php'; ?>

        <!-- Academic Results Quick Links -->
        <section class="content-card" id="academic-subnav">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-compass"></i> Academic Results &amp; Portals</h2>
            <span class="content-card-badge">Quick Access</span>
          </div>
          <div class="row g-2">
            <div class="col-sm-6 col-lg-4">
              <a href="academics.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-house me-2"></i>Academics Home</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics-administration.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-chart-column me-2"></i>Academics Administration</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics-activities.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-chart-column me-2"></i>Activities</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics-results.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-chart-column me-2"></i>Results</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="academics-nep.php" class="important-link-item h-100">
                <span><i class="fa-solid fa-diagram-project me-2"></i>NEP Projection</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="assets/pdf/SYMCA%20Time%20Table%202024-2025%20Sem%20I.pdf" target="_blank" rel="noopener noreferrer" class="important-link-item h-100">
                <span><i class="fa-solid fa-table me-2"></i>SYMCA Time Table (2024–25)</span>
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
              </a>
            </div>
          </div>
          <!-- Preserved Commented Legacy Sidebar Items:
          academics-calendar.php | Achievements | Downloads Collapse Menu
          -->
        </section>

        <!-- Overall Result Summary -->
        <section class="content-card" id="over-all-result-summary">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-chart-line"></i> Overall Result Summary</h2>
            <span class="content-card-badge">AY 2021–23</span>
          </div>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="Overall Result Summary">
              <thead>
                <tr>
                  <th scope="col">Sr. No.</th>
                  <th scope="col">Acad. Yr.</th>
                  <th scope="col">Class</th>
                  <th scope="col">Quality (60% and above) [%]</th>
                </tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>2022-23</td><td>FYMCA</td><td>100</td></tr>
                <tr><td>2</td><td>2022-23</td><td>SYMCA</td><td>87</td></tr>
                <tr><td>3</td><td>2021-22</td><td>FYMCA</td><td>91</td></tr>
                <tr><td>4</td><td>2021-22</td><td>SYMCA</td><td>100</td></tr>
                <tr><td>5</td><td>2021-22</td><td>TYMCA</td><td>100</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Academic Year: 2022 - 2023 -->
        <section class="content-card" id="acad-year-2022-23">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> Academic Year: 2022 - 2023</h2>
            <span class="content-card-badge">FYMCA &amp; SYMCA</span>
          </div>

          <h3 class="h6 fw-bold mb-3" style="color: var(--pccoe-navy);">Year: FYMCA</h3>
          <div class="bos-table-wrap mb-4">
            <table class="bos-table" aria-label="Academic Year 2022-23 FYMCA Toppers">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name of the Student</th><th scope="col">CGPA</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>DIVYANSHI CHAUHAN</td><td>9.96</td></tr>
                <tr><td>2</td><td>ATUL AGRAWAL</td><td>9.82</td></tr>
                <tr><td>3</td><td>SAJID HUSSAIN</td><td>9.63</td></tr>
                <tr><td>4</td><td>SAKSHI CHAVHAN</td><td>9.63</td></tr>
                <tr><td>5</td><td>SHUBHAM DEVIDAS SHINDE</td><td>9.61</td></tr>
              </tbody>
            </table>
          </div>

          <h3 class="h6 fw-bold mb-3" style="color: var(--pccoe-navy);">Year: SYMCA</h3>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="Academic Year 2022-23 SYMCA Toppers">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name of the Student</th><th scope="col">CGPA</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>ASHISH C</td><td>9.82</td></tr>
                <tr><td>2</td><td>SONU KEDAR PRASAD</td><td>9.41</td></tr>
                <tr><td>3</td><td>SUMEDH KAILASH RANGARI</td><td>9.32</td></tr>
                <tr><td>4</td><td>VIVEK JAIN</td><td>9.27</td></tr>
                <tr><td>5</td><td>SAPKAL SHUBHAM PANDURANG</td><td>9.22</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Academic Year: 2021 - 2022 -->
        <section class="content-card" id="acad-year-2021-22">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-award"></i> Academic Year: 2021 - 2022</h2>
            <span class="content-card-badge">FYMCA, SYMCA &amp; TYMCA</span>
          </div>

          <h3 class="h6 fw-bold mb-3" style="color: var(--pccoe-navy);">Year: FYMCA</h3>
          <div class="bos-table-wrap mb-4">
            <table class="bos-table" aria-label="Academic Year 2021-22 FYMCA Toppers">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name of the Student</th><th scope="col">CGPA</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>ASHISH C</td><td>9.76</td></tr>
                <tr><td>2</td><td>SAPKAL SHUBHAM PANDURANG</td><td>9.52</td></tr>
                <tr><td>3</td><td>SONU KEDAR PRASAD</td><td>9.24</td></tr>
                <tr><td>4</td><td>VIVEK JAIN</td><td>9.04</td></tr>
                <tr><td>5</td><td>HARSH UPRETI</td><td>9.04</td></tr>
              </tbody>
            </table>
          </div>

          <h3 class="h6 fw-bold mb-3" style="color: var(--pccoe-navy);">Year: SYMCA</h3>
          <div class="bos-table-wrap mb-4">
            <table class="bos-table" aria-label="Academic Year 2021-22 SYMCA Toppers">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name of the Student</th><th scope="col">CGPA</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>ANKUR VIVEK</td><td>9.39</td></tr>
                <tr><td>2</td><td>YUVRAJ SUBHASH PAWAR</td><td>9.38</td></tr>
                <tr><td>3</td><td>KULDEEP ARJUN JAMBHULKAR</td><td>9.38</td></tr>
                <tr><td>4</td><td>MANASI MAHESH GAJBARE</td><td>9.35</td></tr>
                <tr><td>5</td><td>NAGESH DATTA KAMBLE</td><td>9.29</td></tr>
                <tr><td>6</td><td>KEDAR SHIVANAND NANDARGI</td><td>9.28</td></tr>
              </tbody>
            </table>
          </div>

          <h3 class="h6 fw-bold mb-3" style="color: var(--pccoe-navy);">Year: TYMCA</h3>
          <div class="bos-table-wrap">
            <table class="bos-table" aria-label="Academic Year 2021-22 TYMCA Toppers">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Name of the Student</th><th scope="col">CGPA</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>UTKARSH SRIVASTAVA</td><td>9.58</td></tr>
                <tr><td>2</td><td>RAGHINI DUBEY RAJESH</td><td>9.57</td></tr>
                <tr><td>3</td><td>CHORMALE DINESH VILAS</td><td>9.49</td></tr>
                <tr><td>4</td><td>RINGE PRABHAT DEVIDAS</td><td>9.47</td></tr>
                <tr><td>5</td><td>ANKIT RAJ JAISHWAL</td><td>9.46</td></tr>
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
