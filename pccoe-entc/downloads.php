<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'E&TC Downloads | PCCOE Pune';
$pageDescription = 'Download academic calendars, PhD schemes, annual reports, and ETSA Connect newsletters.';
$pageKeywords = 'PCCOE E&TC downloads, academic calendar, annual report, ETSA Connect';
$sidebarSection = 'portal';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
        <div class="elem-container">
            <nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i
                        class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span
                    class="breadcrumb-current">Downloads</span></nav>
            <h1 class="page-title">Downloads &amp; Reports</h1>
            <p class="page-subtitle">Academic Calendars, Ph.D. Course Work Schemes, Department Annual Reports, and ETSA
                Connect Newsletters</p>
        </div>
    </section>
    <div class="elem-container">
        <div class="internal-page-grid">
            <?php include __DIR__ . '/partials/sidebar.php'; ?>
            <main class="page-article" id="main-content" tabindex="-1">
                <section class="content-card">
                    <div class="content-card-header">
                        <h2 class="content-card-title"><i class="fa-solid fa-download"></i> Academic &amp; Departmental
                            Downloads</h2>
                    </div>
                    <div class="faculty-toolbar-card">
                        <div class="faculty-search-row">
                            <div class="faculty-search-box"><i aria-hidden="true"
                                    class="fa-solid fa-magnifying-glass"></i><input class="faculty-search-input"
                                    data-filter-input=".dl-filter-row"
                                    placeholder="Filter calendars, annual reports, ETSA Connect..."
                                    type="text" /><button aria-label="Clear search" class="faculty-search-clear"
                                    type="button"><i class="fa-solid fa-xmark"></i></button></div>
                        </div>
                        <div class="faculty-results-bar">
                            <div class="faculty-count-text">Showing <strong data-visible-count="">22</strong> of
                                <strong>22</strong> downloads</div><button class="reset-filters-btn" type="button"><i
                                    class="fa-solid fa-rotate-left"></i> Reset Filters</button>
                        </div>
                    </div>
                    <h3 class="h5 fw-bold mb-2 text-primary">Academic Downloads</h3>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1 mb-4"><div class="col">
              <a
                            aria-label="Open PDF: Academic calendar for AY 2025-26 Semester 1"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/acad-calender-sem1-2025-26.pdf" rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic calendar for AY 2025-26 Semester
                                        1</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic calendar for AY 2025-26"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/acad-calender-year-2025-26.pdf" rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic calendar for AY
                                        2025-26</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic calendar for AY 2024-25 Sem 2"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic-calendar-2024-25-sem2.pdf" rel="noopener noreferrer"
                            target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic calendar for AY 2024-25 Sem
                                        2</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic calendar for AY 2024-25 Sem 1"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic-calendar-2024-25-sem1.pdf" rel="noopener noreferrer"
                            target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic calendar for AY 2024-25 Sem
                                        1</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic calendar for AY 2023-24"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic%20calendar%20for%20AY%202023-24.pdf" rel="noopener noreferrer"
                            target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic calendar for AY
                                        2023-24</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a
                            aria-label="Open PDF: Academic Calendar for Third Year B.Tech (A.Y. 2022-23, Semester-II)"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic%20Calendar%20for%20Third%20Year%20B.Tech%20%28Academic%20Year%202022-23%29Semester-II%281%29.pdf"
                            rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic Calendar for Third Year B.Tech
                                        (A.Y. 2022-23, Semester-II)</span><span class="pdf-meta">Academic Document
                                        (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a
                            aria-label="Open PDF: Academic calendar for Second Year B.Tech (Academic Year 2023-24) Semester-I"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic%20calendar%20for%20Second%20Year%20B.Tech%20%28Academic%20Year%202023-24%29%20Semester-I.pdf"
                            rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic calendar for Second Year B.Tech
                                        (Academic Year 2023-24) Semester-I</span><span class="pdf-meta">Academic
                                        Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic Calendar SY BTech (2022-23) Sem-I"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/AC-SY-BTech-2022-23-Sem-I.pdf" rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic Calendar SY BTech (2022-23)
                                        Sem-I</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic Calendar TY Btech (2022-23) Sem-I"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic%20Calendar%20TY%20Btech%20%282022-23%29%20Sem-I.pdf"
                            rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic Calendar TY Btech (2022-23)
                                        Sem-I</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Academic Calendar B.E (2022-23) Sem-I"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Academic%20Calendar%20B.E%20%282022-23%29%20Sem-I.pdf"
                            rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Academic Calendar B.E (2022-23)
                                        Sem-I</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Ph.D. Course Work Scheme"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/phD%20Course%20Work%20Scheme.pdf" rel="noopener noreferrer"
                            target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Ph.D. Course Work Scheme</span><span
                                        class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div><div class="col">
              <a aria-label="Open PDF: Ph.D. Course work under Faculty of Engineering"
                            class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                            href="assets/pdf/Ph.D.%20Course%20work%20under%20Faculty%20of%20Engineering.pdf"
                            rel="noopener noreferrer" target="_blank">
                            <div class="pdf-card h-100-left">
                                <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                                <div class="pdf-info"><span class="pdf-title">Ph.D. Course work under Faculty of
                                        Engineering</span><span class="pdf-meta">Academic Document (PDF)</span></div>
                            </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                                    class="fa-solid fa-arrow-down"></i></span>
                        </a>
            </div></div>
                    <div class="row g-4">
                        <div class="col-12">
                            <h3 class="h5 fw-bold mb-2 text-primary">Department Annual Reports</h3>
                            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1"><div class="col">
              <a aria-label="Open PDF: E&amp;Tc Report 2024-25"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/Annual_Report_2024-2025.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">E&amp;Tc Report
                                                2024-25</span><span class="pdf-meta">Department Annual Report</span>
                                        </div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: E&amp;Tc Report 2023-24"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/Annual_Report_2023-2024.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">E&amp;Tc Report
                                                2023-24</span><span class="pdf-meta">Department Annual Report</span>
                                        </div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: E&amp;Tc Report 2022-23"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/Annual_Report_2022-2023.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">E&amp;Tc Report
                                                2022-23</span><span class="pdf-meta">Department Annual Report</span>
                                        </div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: E&amp;Tc Report 2021-22"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/Annual_Report_2021-2022.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">E&amp;Tc Report
                                                2021-22</span><span class="pdf-meta">Department Annual Report</span>
                                        </div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div></div>
                        </div>
                        <div class="col-12">
                            <h3 class="h5 fw-bold mb-2 text-primary">ETSA Annual Reports</h3>
                            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1"><div class="col">
              <a aria-label="Open PDF: ETSA Connect 2025-26 - Vol 1"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/ETSA%20Connect%202025-26%20Vol%201.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">ETSA Connect 2025-26 - Vol
                                                1</span><span class="pdf-meta">ETSA Annual Report (PDF)</span></div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: ETSA Connect 2024-25 - Vol 1"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/ETSA%20Connect%202024-25%20Vol%201.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">ETSA Connect 2024-25 - Vol
                                                1</span><span class="pdf-meta">ETSA Annual Report (PDF)</span></div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: ETSA Connect 2024-25 - Vol 2"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/ETSA%20Connect%202024-25%20Vol%202.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">ETSA Connect 2024-25 - Vol
                                                2</span><span class="pdf-meta">ETSA Annual Report (PDF)</span></div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: ETSA Connect 2023-24"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/ETSA%20Connect%202023-24.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">ETSA Connect 2023-24</span><span
                                                class="pdf-meta">ETSA Annual Report (PDF)</span></div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: ETSA Connect 2022-23"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/ETSA%20Connect%202022-23.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">ETSA Connect 2022-23</span><span
                                                class="pdf-meta">ETSA Annual Report (PDF)</span></div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div><div class="col">
              <a aria-label="Open PDF: ETSA Connect 2021-22"
                                    class="pdf-card h-100 pdf-download-card pdf-compact-card dl-filter-row"
                                    href="assets/pdf/ETSA%20Connect%202021-22.pdf" rel="noopener noreferrer"
                                    target="_blank">
                                    <div class="pdf-card h-100-left">
                                        <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i>
                                        </div>
                                        <div class="pdf-info"><span class="pdf-title">ETSA Connect 2021-22</span><span
                                                class="pdf-meta">ETSA Annual Report (PDF)</span></div>
                                    </div><span class="pdf-download-btn" title="Open or download PDF"><i
                                            aria-hidden="true" class="fa-solid fa-arrow-down"></i></span>
                                </a>
            </div></div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>