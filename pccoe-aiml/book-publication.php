<?php
$pageTitle = 'AI & ML Faculty Book Publications - Research | PCCOE CSE';
$pageDescription = 'Explore faculty-authored books on AI, ML, IoT & data science. Dr. Anuradha Thakare\'s publications with Springer, Wiley & CRC Press showcase department expertise.';
$pageKeywords = 'AI book publications, machine learning research, Dr. Anuradha Thakare, data science books, IoT publications';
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
        <span class="breadcrumb-current">Book Publication</span>
      </nav>
      <h1 class="page-title">Book Publication</h1>
      <p class="page-subtitle">
        Authored and edited books by Department of CSE (AI &amp; ML) faculty with leading international publishers.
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
              <i class="fa-solid fa-book-bookmark" aria-hidden="true"></i> BOOK PUBLICATION
            </h2>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group aiml-table-search">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control border-start-0 ps-0" data-table-filter="#booksTable"
                placeholder="Search by book title, publisher, year, or author..." aria-label="Search book publications">
            </div>
            <span class="table-count-pill" data-table-count="#booksTable">Showing 7 of 7</span>
          </div>

          <div class="table-responsive syllabus-batch-table-wrap">
            <table class="table table-hover align-middle syllabus-batch-table" id="booksTable">
              <thead>
                <tr>
                  <th>Title</th>
                  <th>Publication Date</th>
                  <th>Publisher</th>
                  <th>Author / Editor</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Nature Inspired Methods for Smart Healthcare Systems and Medical Data (Edited Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">December 2023</td>
                  <td data-label="Publisher">Springer Publication</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Artificial Intelligence Applications and Reconfigurable Architectures (Edited Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">2023/01/31</td>
                  <td data-label="Publisher">Scrivener - Wiley Publication</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Object Detection by Stereo Vision Images (Edited Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">2022/08/15</td>
                  <td data-label="Publisher">Scrivener - Wiley Publication</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Hybrid Intelligent Systems for Information Retrieval (Authored Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">2022</td>
                  <td data-label="Publisher">Taylor &amp; Francis/CRC Press</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Energy Optimization Protocol Design for Sensor Networks in IoT Domains (Authored Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">2022/8/4</td>
                  <td data-label="Publisher">CRC Press</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Fundamentals of Data Science (Authored Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">2021/9/26</td>
                  <td data-label="Publisher">Chapman and Hall/CRC</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
                <tr>
                  <td data-label="Title" class="fw-semibold" style="color: var(--pccoe-navy-darkest);">Handbook of Research on Applied Intelligence for Health and Clinical Informatics (Edited Book)</td>
                  <td data-label="Publication Date" class="text-nowrap">2021/10/22</td>
                  <td data-label="Publisher">IGI Global</td>
                  <td data-label="Status">Dr. Anuradha Thakare</td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="text-center text-muted py-3 mb-0" data-table-empty="#booksTable" style="display: none;">No matching book publications found.</p>

          <!-- Preserved commented-out publication stats & duplicate faculty publication accordions from source book-publication:
          - https://aiml.pccoepune.com/assets/images/Research/Publications/publicationstats.png (Scopus: 245+, Google Scholar: 425+)
          - Commented accordion block containing publications of Prof. Dr. Anuradha Thakare, Dr. Sonal Gore, Mrs. Shailaja V. Pede, Mrs. Pallavi V. Dhade, Mrs. Santwana S. Gudadhe (matching research-publication accordion archive).
          -->
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
