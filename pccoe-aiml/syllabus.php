<?php
$pageTitle = 'AI & ML Engineering Syllabus - B.Tech Programs | PCCOE CSE';
$pageDescription = 'Explore B.Tech AI & ML syllabus at PCCOE Pune (2021-2029 batches). Download Regulations 2021 & 2023 PDFs for SY, TY & Final Year CSE(AI&ML).';
$pageKeywords = 'B.Tech AI ML syllabus, PCCOE CSE AIML syllabus, SY B.Tech syllabus, TY B.Tech syllabus, Final Year B.Tech syllabus, Regulations 2023, Regulations 2021';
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
        <span class="breadcrumb-current">Syllabus</span>
      </nav>
      <h1 class="page-title">Syllabus</h1>
      <p class="page-subtitle">
        Batch-wise B.Tech CSE (AI &amp; ML) Syllabi under Autonomous Regulations 2021 and Regulations 2023.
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
              <i class="fa-solid fa-book" aria-hidden="true"></i> Syllabi
            </h2>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group aiml-table-search">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control border-start-0 ps-0" data-table-filter="#academicTable"
                placeholder="Filter by batch (e.g., 2023-27) or regulation..." aria-label="Search syllabus table">
            </div>
            <span class="table-count-pill" data-table-count="#academicTable">Showing 5 of 5</span>
          </div>

          <div class="table-responsive syllabus-batch-table-wrap">
            <table class="table table-hover align-middle syllabus-batch-table" id="academicTable">
              <thead>
                <tr>
                  <th>Batch</th>
                  <th>SY B.Tech</th>
                  <th>TY B.Tech</th>
                  <th>Final Year B.Tech</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
          <p class="text-center text-muted py-3 mb-0" data-table-empty="#academicTable" style="display: none;">No matching syllabus found.</p>

          <!-- Preserved commented-out legacy syllabus cards & script from source syllabus:
          - B.Tech Second Year-Syllabus: https://aiml.pccoepune.com/assets/docs/Syllabus/SY-B.Tech-CSE-(AI-ML).pdf
          - B.Tech Second Year Syllabus (Regulations 2023): https://aiml.pccoepune.com/assets/docs/Syllabus/SY%20BTech%20NEP%20Final%20272024%20(2).pdf
          - B.Tech Third Year-Syllabus: https://aiml.pccoepune.com/assets/docs/Syllabus/TY-B.Tech-CSE(AI-ML).pdf
          - B.Tech Third Year Syllabus Revised (Regulations 2021): https://aiml.pccoepune.com/assets/docs/Syllabus/TY%20Syllabus%203-7-24.pdf
          - B.Tech Final Year Syllabus (Regulations 2021): https://aiml.pccoepune.com/assets/docs/Syllabus/Final%20Year%20BTech%203-7-24.pdf
          - Commented Engineer's Day activity block: Team AIMSA "AI tools used in the industry and Chandrayan - 3" on 15th Sept 2023 (https://aiml.pccoepune.com/assets/images/Students%20Activities/Ai%20tools/1.jpg, 2.jpg).
          -->
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
  <script>
    const academicYears = [
      {
        range: "2021-25",
        syllabi: {
          SY: { text: "Syllabus 2022-23", link: "assets/docs/Syllabus/SY_BTech_AIML_Syllabus_2022.pdf" },
          TY: { text: "Syllabus 2023-24", link: "assets/docs/Syllabus/TY-B.Tech-CSE%28AI-ML%29.pdf" },
          finalYear: { text: "Syllabus 2024-25 (Regulations 2021)", link: "assets/docs/Syllabus/UG-CSE%28AI%26ML%29-BTech-24-25.pdf" }
        }
      },
      {
        range: "2022-26",
        syllabi: {
          SY: { text: "Syllabus 2023-24 (Minor Updates)", link: "assets/docs/Syllabus/SY_Btech_minor_Updates%20%281%29.pdf" },
          TY: { text: "Syllabus 2024-25 (Regulations 2021)", link: "assets/docs/Syllabus/UG-CSE%28AI%26ML%29-TY-24-25.pdf" },
          finalYear: { text: "-", link: "#" }
        }
      },
      {
        range: "2023-27",
        syllabi: {
          SY: { text: "Syllabus 2024-25 (Regulations 2023)", link: "assets/docs/Syllabus/SY-BTech-2024-25-Syllabus.pdf" },
          TY: { text: "Syllabus 2025-26 (Regulations 2023)", link: "assets/docs/Syllabus/TY-BTech-2025-26-syllabus.pdf" },
          finalYear: { text: "Syllabus 2026-27 (Regulations 2023)", link: "assets/docs/Syllabus/finalyear-syllabus-2026-27-regulations-2023.pdf" }
        }
      },
      {
        range: "2024-28",
        syllabi: {
          SY: { text: "Syllabus 2025-26 (Regulations 2023)", link: "assets/docs/Syllabus/syllabus-2025-26-regulations-2023.pdf" },
          TY: { text: "Syllabus 2026-27 (Regulations 2023)", link: "assets/docs/Syllabus/ty-syllabus-2026-27-regulations-2023.pdf" },
          finalYear: { text: "-", link: "#" }
        }
      },
      {
        range: "2025-29",
        syllabi: {
          SY: { text: "Syllabus 2026-27 (Regulations 2023)", link: "assets/docs/Syllabus/sy-syllabus-2026-27-regulations-2023.pdf" },
          TY: { text: "-", link: "#" },
          finalYear: { text: "-", link: "#" }
        }
      }
    ];

    const tbody = document.querySelector('#academicTable tbody');
    academicYears.forEach(year => {
      const tr = document.createElement('tr');
      const cells = ['SY', 'TY', 'finalYear'].map(col => {
        const s = year.syllabi[col];
        if (s.text === '-') return '<td class="text-muted text-center">&mdash;</td>';
        return `<td>
          <div class="d-flex flex-column gap-1">
            <span class="fw-semibold" style="color: var(--text-main);">${s.text}</span>
            <div>
              <a href="${s.link}" target="_blank" rel="noopener noreferrer" class="pdf-pill-btn">
                <i class="fa-solid fa-file-pdf"></i> Download PDF
              </a>
            </div>
          </div>
        </td>`;
      }).join('');
      tr.innerHTML = `<td><span class="aiml-year-badge">${year.range}</span></td>${cells}`;
      tbody.appendChild(tr);
    });
  </script>
</body>

</html>
