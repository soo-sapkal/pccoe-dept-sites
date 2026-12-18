<?php
$pageTitle = 'Consultancy & Sponsored Projects - AI/ML Department | PCCOE';
$pageDescription = 'Explore industry consultancy projects by PCCOE AI/ML faculty. From app development to healthcare systems, discover our research collaborations and funded initiatives.';
$pageKeywords = 'consultancy projects, sponsored research, AI ML research, industry collaborations, faculty research, PCCOE research funding, app development projects, healthcare AI systems, research opportunities';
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
        <span>Research</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Consultancy &amp; Sponsored Projects</span>
      </nav>
      <h1 class="page-title">Consultancy &amp; Sponsored Projects</h1>
      <p class="page-subtitle">
        Industry consultancy and sponsored project engagements delivered by CSE (AI &amp; ML) faculty.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article class="col-lg-9 col-md-8 page-article">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-briefcase" aria-hidden="true"></i> CONSULTANCY PROJECT
            </h2>
            <span class="content-card-badge">Total Rs. 1,45,455/-</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group aiml-table-search">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control border-start-0 ps-0" data-table-filter="#consultancyTable"
                placeholder="Search by year, faculty name, project title, or funding agency..." aria-label="Search consultancy projects">
            </div>
            <span class="table-count-pill" data-table-count="#consultancyTable">Showing 6 of 6</span>
          </div>

          <div class="table-responsive syllabus-batch-table-wrap">
            <table class="table table-hover align-middle syllabus-batch-table" id="consultancyTable">
              <thead>
                <tr>
                  <th>Academic Year</th>
                  <th>Faculty Name</th>
                  <th>Project Title</th>
                  <th>Duration</th>
                  <th>Funding Agency</th>
                  <th class="text-end">Amount (Rs.)</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="fw-bold text-nowrap">2021-22</td>
                  <td>Dr. Anuradha Thakare Dr. Sonal Gore</td>
                  <td>Prototype design for Parental Control App</td>
                  <td class="text-nowrap">3 Months</td>
                  <td>Awec Foundation, Kothrud, Pune</td>
                  <td class="text-end fw-semibold">20000</td>
                </tr>
                <tr>
                  <td class="fw-bold text-nowrap">2023-24</td>
                  <td>Prof. Santwana Gudadhe</td>
                  <td>Website Development for Shree Siddhivinayak Mandir</td>
                  <td class="text-nowrap">1 year</td>
                  <td>Shree Siddhivinayak Temple , Waigaon</td>
                  <td class="text-end fw-semibold">15000</td>
                </tr>
                <tr>
                  <td class="fw-bold text-nowrap">2024-25</td>
                  <td>Dr. Sonal A. Gore, Dr.Anuradha Thakare</td>
                  <td>Development of a web based interactive application for AI Training Module and its delivery to school stduents from std V to X.</td>
                  <td class="text-nowrap">1 year</td>
                  <td>Pimpri chinchwad Science Park,Pune</td>
                  <td class="text-end fw-semibold">50455</td>
                </tr>
                <tr>
                  <td class="fw-bold text-nowrap">2024-25</td>
                  <td>Mrs. Pradnya Narkhede</td>
                  <td>Web Development for Yourspragati</td>
                  <td class="text-nowrap">4 Months</td>
                  <td>YoursPragati</td>
                  <td class="text-end fw-semibold">5000</td>
                </tr>
                <tr>
                  <td class="fw-bold text-nowrap">2024-25</td>
                  <td>Dr.Puja Pohakar &amp; Dr.Ashwini Deshpande</td>
                  <td>Website development for F.D.Hospital</td>
                  <td class="text-nowrap">3 Months</td>
                  <td>F.D.Hospital ,Pune</td>
                  <td class="text-end fw-semibold">30000</td>
                </tr>
                <tr>
                  <td class="fw-bold text-nowrap">2024-25</td>
                  <td>Mrs. Sarika Bartakke</td>
                  <td>Website development for M.B.Associates Buiders &amp; Developers</td>
                  <td class="text-nowrap">4 Months</td>
                  <td>M.B.Associates Builders &amp; Developers , Satara</td>
                  <td class="text-end fw-semibold">25000</td>
                </tr>
              </tbody>
              <tfoot>
                <tr style="background: var(--pccoe-navy-wash); border-top: 2px solid var(--pccoe-navy-mid);">
                  <th colspan="4"></th>
                  <th class="fw-bold text-uppercase" style="color: var(--pccoe-navy-darkest);">Total</th>
                  <th class="text-end fw-bold" style="color: var(--pccoe-navy-darkest);">145455</th>
                </tr>
              </tfoot>
            </table>
          </div>
          <p class="text-center text-muted py-3 mb-0" data-table-empty="#consultancyTable" style="display: none;">No matching consultancy projects found.</p>

          <!-- Preserved commented-out consultancy rows from source consultancy-sponsored-projects:
          - 2017-18 | Dr. Anuradha Thakare | App Development for Preschool | 6 Months | Impetus Venture | 25000
          - 2018-19 | Dr. Sonal Gore | Employee Attendance Tracking System | 1 year | Core Softlauncherz Pvt Ltd, Nigdi, Pune | -
          - 2016-17 | Dr. Sonal Gore | Android Application for Health Care Management System | 1 year | Lokmanya Hospital, Nigdi, Pune | -
          -->
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
