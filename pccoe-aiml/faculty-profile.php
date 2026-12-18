<?php
$pageTitle = 'Faculty Profiles - AI & ML Department | PCCOE Pune';
$pageDescription = 'Meet PCCOE\'s AI & ML faculty experts. Explore qualifications, research interests in machine learning, deep learning, computer vision & more. View profiles!';
$pageKeywords = 'PCCOE faculty, AI & ML faculty, machine learning researchers, deep learning experts, computer vision faculty, CSE AI ML professors, PCCOE Pune faculty';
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
        <span>People</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Faculty Profile</span>
      </nav>
      <h1 class="page-title">Faculty Profile</h1>
      <p class="page-subtitle">
        Experienced academicians and researchers driving Artificial Intelligence, Machine Learning, Data Science &amp; Robotics at PCCOE.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article class="col-lg-9 col-md-8 page-article">

        <!-- Impact Metrics Row -->
        <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center d-flex flex-column align-items-center justify-content-center"
              style="background: linear-gradient(135deg, #f0f8ff 0%, #ffffff 100%); border-left: 4px solid var(--pccoe-navy) !important;">
              <i class="fa-solid fa-chalkboard-user fs-3 text-primary mb-2"></i>
              <h3 class="fw-bold mb-0" style="color: var(--pccoe-navy);">20</h3>
              <span class="text-muted small text-uppercase fw-semibold">Faculty Mentors</span>
            </div>
          </div>
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center d-flex flex-column align-items-center justify-content-center"
              style="background: linear-gradient(135deg, #fef3c7 0%, #ffffff 100%); border-left: 4px solid var(--pccoe-gold-primary) !important;">
              <i class="fa-solid fa-graduation-cap fs-3 mb-2" style="color: var(--pccoe-gold-dark);"></i>
              <h3 class="fw-bold mb-0" style="color: var(--pccoe-gold-dark);">7</h3>
              <span class="text-muted small text-uppercase fw-semibold">Ph.D. Doctorates</span>
            </div>
          </div>
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center d-flex flex-column align-items-center justify-content-center"
              style="background: linear-gradient(135deg, #e0f2fe 0%, #ffffff 100%); border-left: 4px solid var(--pccoe-navy-royal) !important;">
              <i class="fa-solid fa-book-journal-whills fs-3 text-info mb-2"></i>
              <h3 class="fw-bold mb-0" style="color: var(--pccoe-navy-royal);">245+</h3>
              <span class="text-muted small text-uppercase fw-semibold">Scopus Papers</span>
            </div>
          </div>
          <div class="col">
            <div class="card shadow-sm border-0 h-100 p-3 text-center d-flex flex-column align-items-center justify-content-center"
              style="background: linear-gradient(135deg, #f1f5f9 0%, #ffffff 100%); border-left: 4px solid #64748b !important;">
              <i class="fa-solid fa-quote-right fs-3 text-secondary mb-2"></i>
              <h3 class="fw-bold mb-0 text-secondary">425+</h3>
              <span class="text-muted small text-uppercase fw-semibold">Scholar Papers</span>
            </div>
          </div>
        </div>

        <!-- Faculty Profile Main Card -->
        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <h6 class="card-header bg-info text-white text-uppercase py-3 px-4 m-0 d-flex align-items-center justify-content-between">
            <span><b>FACULTY PROFILE</b></span>
          </h6>

          <div class="card-body p-4">
            <!-- Search Input -->
            <div class="input-group mb-3 shadow-sm" role="search">
              <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              </span>
              <input aria-label="Search Faculty by Name, Area of Interest, or Designation"
                class="form-control border-start-0 ps-0" id="myinput"
                placeholder="Search Faculty by Name, Area of Interest, Qualification, or Designation..." type="search" />
              <button aria-label="Clear search" class="btn btn-outline-secondary border-start-0" id="clearFacultySearch"
                style="display: none;" type="button">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
              </button>
            </div>

            <!-- Category Filter Pills & View Switcher Bar -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom">
              <div class="d-flex flex-wrap align-items-center gap-2" id="categoryFilterWrap">
                <button type="button" class="filter-pill active" data-category="all">
                  All Faculty <span class="pill-count">20</span>
                </button>
                <button type="button" class="filter-pill" data-category="leadership">
                  Professor &amp; HOD <span class="pill-count">1</span>
                </button>
                <button type="button" class="filter-pill" data-category="associate">
                  Associate Professors <span class="pill-count">2</span>
                </button>
                <button type="button" class="filter-pill" data-category="assistant">
                  Assistant Professors <span class="pill-count">17</span>
                </button>
              </div>

              <div class="d-flex align-items-center gap-2">
                <div aria-label="View Switcher" class="btn-group btn-group-sm" role="group">
                  <button class="btn btn-outline-primary active" id="btnGridView" title="Grid View" type="button">
                    <i class="fa-solid fa-grip"></i> Grid
                  </button>
                  <button class="btn btn-outline-primary" id="btnAccordionView" title="Accordion View" type="button">
                    <i class="fa-solid fa-bars-staggered"></i> Accordion
                  </button>
                  <button class="btn btn-outline-primary" id="btnTableView" title="Table View" type="button">
                    <i class="fa-solid fa-table-list"></i> Table
                  </button>
                </div>
                <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 ms-2 text-primary fw-semibold" id="expandAllBtn" style="display: none;">
                  <i class="fa-solid fa-angles-down"></i> Expand
                </button>
                <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-primary fw-semibold" id="collapseAllBtn" style="display: none;">
                  <i class="fa-solid fa-angles-up"></i> Collapse
                </button>
                <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-danger fw-semibold" id="resetFiltersBtn" style="display: none;">
                  <i class="fa-solid fa-rotate-left"></i> Reset
                </button>
              </div>
            </div>

            <!-- Empty State -->
            <div class="text-danger my-5 text-center" id="para" style="display: none;">
              <h5><i class="fa-solid fa-circle-exclamation me-2"></i> Faculty Member Not Found</h5>
              <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="emptyStateResetBtn">Reset Filters</button>
            </div>

            <!-- 1. GRID VIEW -->
            <div class="faculty-cards-grid" id="facultyCardsGrid"></div>

            <!-- 2. ACCORDION VIEW -->
            <div class="faculty-accordion-container" id="accordionExample" style="display: none;"></div>

            <!-- 3. TABLE VIEW -->
            <div class="table-responsive faculty-table-wrap" id="facultyTableWrap" style="display: none;">
              <table class="table table-hover align-middle mb-0" id="facultyDataTable">
                <thead class="table-light">
                  <tr>
                    <th class="text-center" style="width: 50px;">#</th>
                    <th>Faculty Member</th>
                    <th>Designation</th>
                    <th>Qualification</th>
                    <th>Experience</th>
                    <th>Area of Interest</th>
                    <th class="text-center">Profiles</th>
                  </tr>
                </thead>
                <tbody id="facultyTableBody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Preserved commented-out Faculty cards & links from source faculty profile:
        - Dr. Sanjay Talbar (Adjunct Professor, 38+ Years, sanjay.talbar@pccoepune.org, Personal Website: https://sites.google.com/view/stalbar?usp=sharing, Scopus: 12800615100, Scholar: reJV8jUAAAAJ)
        - Dr. Vishal Patil (Assistant Professor, 11.5+ Years, vishal.patil@pccoepune.org, Personal Website: https://sites.google.com/view/dr-vishal-patil-portfolio, Scopus: 57217279808, Scholar: VN0105EAAAAJ)
        - Dr. Puja Pohakar commented Scopus link: https://www.scopus.com/authid/detail.uri?authorId=57208578162
        - Dr. Ashwini Deshpande commented Google Scholar link: https://scholar.google.com/citations?user=EXNBXHYAAAAJ&hl=en
        -->

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
  <script src="data/faculty-data.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const data = typeof pccoeAimlFacultyData !== 'undefined' ? pccoeAimlFacultyData : [];
      const accordionContainer = document.getElementById('accordionExample');
      const gridContainer = document.getElementById('facultyCardsGrid');
      const tableBody = document.getElementById('facultyTableBody');
      const tableWrap = document.getElementById('facultyTableWrap');
      const notFoundAlert = document.getElementById('para');
      const searchInput = document.getElementById('myinput');
      const clearSearchBtn = document.getElementById('clearFacultySearch');
      const categoryPills = document.querySelectorAll('#categoryFilterWrap .filter-pill');
      const resetFiltersBtn = document.getElementById('resetFiltersBtn');
      const emptyStateResetBtn = document.getElementById('emptyStateResetBtn');
      const expandAllBtn = document.getElementById('expandAllBtn');
      const collapseAllBtn = document.getElementById('collapseAllBtn');

      let currentView = 'grid';
      let activeCategory = 'all';
      let searchText = '';

      function renderAccordion(list) {
        if (!accordionContainer) return;
        accordionContainer.innerHTML = '';

        list.forEach((f) => {
          const item = document.createElement('div');
          item.className = 'faculty-accordion-item';
          const badgeClass = f.category === 'leadership' ? 'leadership' : '';

          const personalWebBtn = f.p_web ? `<p class="mt-2 mb-0"><a href="${f.p_web}" class="btn-personal-web" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-globe"></i> Personal Website</a></p>` : '';
          const scopusBtn = f.scopus ? `<a href="${f.scopus}" target="_blank" rel="noopener noreferrer" class="badge-scopus"><i class="fa-solid fa-graduation-cap"></i> Scopus Profile</a>` : '';
          const scholarBtn = f.googlescholar ? `<a href="${f.googlescholar}" target="_blank" rel="noopener noreferrer" class="badge-scholar"><i class="fa-brands fa-google-scholar"></i> Google Scholar</a>` : '';
          const wosBtn = f.wos ? `<a href="${f.wos}" target="_blank" rel="noopener noreferrer" class="badge-wos"><i class="fa-solid fa-book-journal-whills"></i> WOS Profile</a>` : '';
          const emailLink = f.email ? `<a href="mailto:${f.email}" style="color: var(--pccoe-navy); font-weight: 600;">${f.email}</a>` : 'N/A';

          item.innerHTML = `
            <button class="faculty-accordion-header" type="button" aria-expanded="false">
              <div class="faculty-header-left">
                <img src="${f.image}" alt="${f.name}" class="faculty-thumb-img" loading="lazy">
                <div class="faculty-header-title">
                  <span>${f.title}</span>
                  <span class="faculty-header-badge ${badgeClass}">${f.designation}</span>
                </div>
              </div>
              <i class="fa-solid fa-chevron-down faculty-header-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="faculty-profile-split">
                <div class="faculty-profile-left">
                  <img src="${f.image}" alt="${f.name}" class="faculty-full-photo" loading="lazy">
                  <div class="faculty-left-name">${f.name}</div>
                  <div class="faculty-left-desig">${f.designation}</div>
                  ${personalWebBtn}
                </div>
                <div class="faculty-profile-right table-responsive">
                  <table class="faculty-detail-table">
                    <tbody>
                      <tr><th scope="row">Designation</th><td><strong>${f.designation}</strong></td></tr>
                      <tr><th scope="row">Qualification</th><td>${f.qualification || 'N/A'}</td></tr>
                      <tr><th scope="row">Area of Interest</th><td>${f.aoi || 'N/A'}</td></tr>
                      <tr><th scope="row">Experience</th><td><strong>${f.experience || 'N/A'}</strong></td></tr>
                      <tr><th scope="row">Email</th><td>${emailLink}</td></tr>
                      ${(scopusBtn || scholarBtn || wosBtn) ? `<tr><th scope="row">Research Profiles</th><td><div class="faculty-scholar-badges">${scopusBtn}${scholarBtn}${wosBtn}</div></td></tr>` : ''}
                    </tbody>
                  </table>
                </div>
              </div>
            </div>`;
          accordionContainer.appendChild(item);
        });

        accordionContainer.querySelectorAll('.faculty-accordion-header').forEach(btn => {
          btn.addEventListener('click', () => {
            const parent = btn.parentElement;
            const isOpen = parent.classList.toggle('open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
          });
        });
      }

      function renderGrid(list) {
        if (!gridContainer) return;
        gridContainer.innerHTML = '';

        list.forEach(f => {
          const col = document.createElement('div');
          col.className = 'col';
          const card = document.createElement('article');
          card.className = 'faculty-card h-100 shadow-sm';
          const badgeClass = f.category === 'leadership' ? 'leadership' : '';

          const emailAction = f.email ? `<a href="mailto:${f.email}" class="faculty-btn-bio" style="text-decoration:none;"><i class="fa-solid fa-envelope"></i> Email</a>` : '';
          const personalWebBtn = f.p_web ? `<a href="${f.p_web}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Personal Website"><i class="fa-solid fa-globe"></i></a>` : '';
          const scholarBtn = f.googlescholar ? `<a href="${f.googlescholar}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Google Scholar"><i class="fa-brands fa-google-scholar"></i></a>` : '';
          const scopusBtn = f.scopus ? `<a href="${f.scopus}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Scopus Profile"><i class="fa-solid fa-graduation-cap"></i></a>` : '';
          const wosBtn = f.wos ? `<a href="${f.wos}" class="faculty-btn-icon" target="_blank" rel="noopener noreferrer" title="Web of Science"><i class="fa-solid fa-book-journal-whills"></i></a>` : '';

          card.innerHTML = `
            <div class="faculty-avatar-box">
              <img src="${f.image}" alt="${f.name}" class="faculty-avatar-img" loading="lazy">
            </div>
            <h3 class="faculty-card-name">${f.name}</h3>
            <div class="faculty-card-desig">${f.designation}</div>
            <div class="faculty-card-qual">${f.qualification}</div>
            <div class="faculty-card-exp"><i class="fa-solid fa-briefcase"></i> ${f.experience}</div>
            <div class="faculty-card-domains">
              ${f.aoi ? f.aoi.split(',').slice(0, 3).map(tag => `<span class="faculty-domain-tag">${tag.trim()}</span>`).join('') : ''}
            </div>
            <div class="faculty-card-actions">
              ${emailAction}
              ${personalWebBtn}
              ${scholarBtn}
              ${scopusBtn}
              ${wosBtn}
            </div>`;
          col.appendChild(card);
          gridContainer.appendChild(col);
        });
      }

      function renderTable(list) {
        if (!tableBody) return;
        tableBody.innerHTML = '';

        list.forEach((f, idx) => {
          const tr = document.createElement('tr');
          const links = [
            f.email ? `<a href="mailto:${f.email}" class="faculty-btn-icon" style="width:26px;height:26px;font-size:0.75rem;" title="Email"><i class="fa-solid fa-envelope"></i></a>` : '',
            f.p_web ? `<a href="${f.p_web}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon" style="width:26px;height:26px;font-size:0.75rem;" title="Personal Website"><i class="fa-solid fa-globe"></i></a>` : '',
            f.googlescholar ? `<a href="${f.googlescholar}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon" style="width:26px;height:26px;font-size:0.75rem;" title="Google Scholar"><i class="fa-brands fa-google-scholar"></i></a>` : '',
            f.scopus ? `<a href="${f.scopus}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon" style="width:26px;height:26px;font-size:0.75rem;" title="Scopus"><i class="fa-solid fa-graduation-cap"></i></a>` : '',
            f.wos ? `<a href="${f.wos}" target="_blank" rel="noopener noreferrer" class="faculty-btn-icon" style="width:26px;height:26px;font-size:0.75rem;" title="Web of Science"><i class="fa-solid fa-book-journal-whills"></i></a>` : ''
          ].join(' ');

          tr.innerHTML = `
            <td class="text-center fw-bold" style="color: var(--pccoe-navy);">${idx + 1}</td>
            <td>
              <div class="table-faculty-cell">
                <img src="${f.image}" alt="${f.name}" class="table-faculty-avatar" loading="lazy">
                <div>
                  <div class="table-faculty-name">${f.name}</div>
                  ${f.email ? `<div class="table-faculty-role"><a href="mailto:${f.email}" style="color:inherit;">${f.email}</a></div>` : ''}
                </div>
              </div>
            </td>
            <td><strong>${f.designation}</strong></td>
            <td style="font-size:0.8rem;">${f.qualification}</td>
            <td style="font-weight:600; color: var(--pccoe-gold-dark);">${f.experience}</td>
            <td style="font-size:0.8rem; max-width:240px;">${f.aoi}</td>
            <td class="text-center"><div class="d-flex gap-1 justify-content-center">${links}</div></td>`;
          tableBody.appendChild(tr);
        });
      }

      function syncViewDisplay(hasItems) {
        if (!hasItems) {
          notFoundAlert.style.display = 'block';
          accordionContainer.style.display = 'none';
          gridContainer.style.display = 'none';
          tableWrap.style.display = 'none';
          expandAllBtn.style.display = 'none';
          collapseAllBtn.style.display = 'none';
          return;
        }
        notFoundAlert.style.display = 'none';
        accordionContainer.style.display = currentView === 'accordion' ? 'flex' : 'none';
        gridContainer.style.display = currentView === 'grid' ? 'grid' : 'none';
        tableWrap.style.display = currentView === 'table' ? 'block' : 'none';
        expandAllBtn.style.display = currentView === 'accordion' ? 'inline-block' : 'none';
        collapseAllBtn.style.display = currentView === 'accordion' ? 'inline-block' : 'none';
      }

      function applyFilter() {
        const filtered = data.filter(item => {
          const matchesCat = activeCategory === 'all' || item.category === activeCategory;
          const hay = `${item.title} ${item.name} ${item.designation} ${item.aoi} ${item.qualification} ${item.email}`.toLowerCase();
          return matchesCat && (!searchText || hay.includes(searchText));
        });

        resetFiltersBtn.style.display = (activeCategory !== 'all' || searchText !== '') ? 'inline-flex' : 'none';

        renderGrid(filtered);
        renderAccordion(filtered);
        renderTable(filtered);
        syncViewDisplay(filtered.length > 0);
      }

      applyFilter();

      searchInput.addEventListener('input', (e) => {
        searchText = e.target.value.toLowerCase().trim();
        clearSearchBtn.style.display = searchText ? 'block' : 'none';
        applyFilter();
      });

      clearSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        searchText = '';
        clearSearchBtn.style.display = 'none';
        applyFilter();
      });

      categoryPills.forEach(pill => {
        pill.addEventListener('click', () => {
          categoryPills.forEach(p => p.classList.remove('active'));
          pill.classList.add('active');
          activeCategory = pill.dataset.category;
          applyFilter();
        });
      });

      function resetAll() {
        activeCategory = 'all';
        searchText = '';
        searchInput.value = '';
        clearSearchBtn.style.display = 'none';
        categoryPills.forEach((p, i) => p.classList.toggle('active', i === 0));
        applyFilter();
      }

      resetFiltersBtn.addEventListener('click', resetAll);
      emptyStateResetBtn.addEventListener('click', resetAll);

      expandAllBtn.addEventListener('click', () => {
        accordionContainer.querySelectorAll('.faculty-accordion-item').forEach(item => {
          item.classList.add('open');
          item.querySelector('.faculty-accordion-header')?.setAttribute('aria-expanded', 'true');
        });
      });

      collapseAllBtn.addEventListener('click', () => {
        accordionContainer.querySelectorAll('.faculty-accordion-item').forEach(item => {
          item.classList.remove('open');
          item.querySelector('.faculty-accordion-header')?.setAttribute('aria-expanded', 'false');
        });
      });

      const btnAccordion = document.getElementById('btnAccordionView');
      const btnGrid = document.getElementById('btnGridView');
      const btnTable = document.getElementById('btnTableView');

      function setView(view) {
        currentView = view;
        btnGrid.classList.toggle('active', view === 'grid');
        btnAccordion.classList.toggle('active', view === 'accordion');
        btnTable.classList.toggle('active', view === 'table');
        applyFilter();
      }

      btnGrid.addEventListener('click', () => setView('grid'));
      btnAccordion.addEventListener('click', () => setView('accordion'));
      btnTable.addEventListener('click', () => setView('table'));
    });
  </script>
</body>

</html>
