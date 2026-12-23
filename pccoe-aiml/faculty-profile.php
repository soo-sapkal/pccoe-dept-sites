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

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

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

            <!-- GRID VIEW -->
            <div class="faculty-cards-grid" id="facultyCardsGrid"></div>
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
      const gridContainer = document.getElementById('facultyCardsGrid');
      const notFoundAlert = document.getElementById('para');
      const searchInput = document.getElementById('myinput');
      const clearSearchBtn = document.getElementById('clearFacultySearch');
      const categoryPills = document.querySelectorAll('#categoryFilterWrap .filter-pill');
      const resetFiltersBtn = document.getElementById('resetFiltersBtn');
      const emptyStateResetBtn = document.getElementById('emptyStateResetBtn');

      let activeCategory = 'all';
      let searchText = '';

      function renderGrid(list) {
        if (!gridContainer) return;
        gridContainer.innerHTML = '';

        list.forEach(f => {
          const col = document.createElement('div');
          col.className = 'col';
          const card = document.createElement('article');
          card.className = 'faculty-card h-100 shadow-sm';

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

      function applyFilter() {
        const filtered = data.filter(item => {
          const matchesCat = activeCategory === 'all' || item.category === activeCategory;
          const hay = `${item.title} ${item.name} ${item.designation} ${item.aoi} ${item.qualification} ${item.email}`.toLowerCase();
          return matchesCat && (!searchText || hay.includes(searchText));
        });

        resetFiltersBtn.style.display = (activeCategory !== 'all' || searchText !== '') ? 'inline-flex' : 'none';

        renderGrid(filtered);
        const hasItems = filtered.length > 0;
        notFoundAlert.style.display = hasItems ? 'none' : 'block';
        gridContainer.style.display = hasItems ? 'grid' : 'none';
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
    });
  </script>
</body>

</html>
