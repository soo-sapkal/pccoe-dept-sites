<?php
$pageTitle = 'Academic Calendar - CSE AI & ML | PCCOE';
$pageDescription = 'Check PCCOE CSE AI & ML\'s academic calendars for 2023-24, 2024-25 & 2025-26. Download semester schedules, event dates & B.Tech timelines.';
$pageKeywords = 'Academic Calendar PCCOE, CSE AI ML academic calendar, 2025-26 calendar, 2024-25 calendar, 2023-24 calendar, PCCOE Pune';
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
        <span class="breadcrumb-current">Academic Calendar</span>
      </nav>
      <h1 class="page-title">Academic Calendar</h1>
      <p class="page-subtitle">
        Download semester-wise academic calendars and department event schedules for B.Tech CSE (AI &amp; ML).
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
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Academic Calendar
            </h2>
          </div>

          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
            <div class="col">
              <a class="pdf-card h-100" target="_blank" rel="noopener noreferrer"
              href="assets/pdf/academics/academic-calendar/Academic_Calendar_2025-26.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Academic Calendar 2025-26</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" target="_blank" rel="noopener noreferrer"
              href="assets/pdf/academics/academic-calendar/Academic%20Calendar%20for%20SY%2CTY%2CFinal%20Year%20B.tech%2Cand%20SY%2CTY%2CB.Voc%20Programs%20%28Academic%20Year%202024-25%29%20Semester%20-I.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Academic Calendar 2024-25</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" target="_blank" rel="noopener noreferrer"
              href="assets/pdf/academics/academic-calendar/Academic-Calendar-2023-24.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Academic Calendar 2023-24</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" target="_blank" rel="noopener noreferrer"
              href="assets/pdf/academics/academic-calendar/Event%20calender%20of%20the%20department%202023-24.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Event Calender for the Department 2023-24</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>
            </div>
          </div>

          <!-- Preserved commented-out duplicate Event Calendar card from source academic_calendar:
          Event calendar for the Department 2023-24 -> https://aiml.pccoepune.com/assets/pdf/academics/academic-calendar/Event%20calender%20of%20the%20department%202023-24.pdf
          -->
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
