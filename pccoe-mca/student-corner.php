<?php
$pageTitle = 'MCA Student Corner – Time Table & Academic Calendar | PCCOE Pune';
$pageDescription = 'Access MCA student resources at PCCOE Pune — class time tables, academic calendar & mini-project guide allocation for all years.';
$pageKeywords = 'MCA time table PCCOE, MCA academic calendar, MCA student corner, mini project guide allocation, PCCOE MCA class schedule, MCA student resources';
$ogUrl = 'https://mca.pccoepune.com/student-corner.php';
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
        <span>Student Corner</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Student Corner</span>
      </nav>
      <h1 class="page-title">MCA Student Corner</h1>
      <p class="page-subtitle">Class time tables, academic calendars, and SYMCA mini-project guide allocation documents.</p>
    </div>
    <!-- Preserved Commented Hero Link: <a href="https://youtu.be/FKXRu9yoPh4">Campus Tour</a> -->
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
      <article id="article-start" tabindex="-1" class="col-12 page-article">

        <!-- 1. Time Tables -->
        <section class="content-card" id="timetables">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-regular fa-clock"></i> Time Tables</h2>

          </div>
          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/timetables/TIME%20TABLE_2021-2022%28Term-I%29Final.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card h-100-left">
                <div class="pdf-icon"><i class="fa-regular fa-clock"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Master Time Table</span>

                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/timetables/ACAD-R-13%28CLASS%20TIME%20TABLE%20MCA-II%29.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card h-100-left">
                <div class="pdf-icon"><i class="fa-regular fa-clock"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Class Time Table MCA-II</span>

                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/timetables/ACAD-R-13%28CLASS%20TIME%20TABLE%20MCA-III%29.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card h-100-left">
                <div class="pdf-icon"><i class="fa-regular fa-clock"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Class Time Table MCA-III</span>

                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>
          </div>
        </section>

        <!-- 2. Academic Calendar -->
        <section class="content-card" id="academic-calendar">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-regular fa-calendar-check"></i> Academic Calendar</h2>

          </div>
          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/academics-download/Academic%20calendar%20F.Y.B.Tech%2CF.Y.M.Tech%20and%20FY%20MCA%20%28Academic%20Year%202023-24%29.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card h-100-left">
                <div class="pdf-icon"><i class="fa-regular fa-calendar-check"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Calendar Year 2023-24</span>

                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

          </div>
          <!-- Preserved Commented Legacy Card from student-corner.php:
          <a href="assets/pdf/academics/TYMCA%20Semester%20I%20Event%20calendar%202021-22%20%282%29.pdf" target="_blank" rel="noopener noreferrer">Third Year 2021-22</a>
          -->
        </section>

        <!-- 3. Mini Project Guide Allocation -->
        <section class="content-card" id="mini-project">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-diagram-project"></i> Mini Project Guide Allocation</h2>

          </div>
          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/mini-project/2021-2022%20Sem%20I%20SYMCA%20Mini%20Project%20Guide%20Allocation.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card h-100-left">
                <div class="pdf-icon"><i class="fa-solid fa-diagram-project"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Second Year Project Guide Allocation</span>

                </div>
              </div>
              <div class="pdf-download-btn" title="Download PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>
          </div>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
