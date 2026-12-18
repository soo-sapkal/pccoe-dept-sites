<?php
$pageTitle = 'MCA Notices – PCCOE Pune Department';
$pageDescription = 'Official student notices, scholarship circulars, library OPAC guide, and academic session updates for PCCOE MCA Pune.';
$pageKeywords = 'MCA Notices PCCOE, PCCOE MCA Circulars, MCA Scholarship Notices';
$ogUrl = 'https://mca.pccoepune.com/notices.php';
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
        <span class="breadcrumb-current">Notices</span>
      </nav>
      <h1 class="page-title">Notices &amp; Circulars</h1>
      <p class="page-subtitle">Official academic commencement notices, library OPAC information, and government scholarship circulars.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">
        <section class="content-card" id="notices">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-bell"></i> Department Notices &amp; Circulars</h2>
            <span class="content-card-badge">7 Official PDFs</span>
          </div>
          <div class="mca-table-toolbar">
            <div class="input-group mca-table-search">
              <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
              <input type="search" id="noticeSearch" class="form-control" placeholder="Search notices by title or category (e.g., OPAC, Scholarship, EBC, Academic)..." aria-label="Search Notices">
            </div>
            <span class="table-count-pill" id="noticeCount">Showing 7 of 7 Notices</span>
          </div>
          <div class="pdf-grid" id="noticesGrid">
            
            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20-%E0%A4%95%E0%A4%BE%E0%A4%B8%E0%A5%8D%E0%A4%9F%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%A8%E0%A4%BE%20%20(VJNT,SBC%20%26OBC)%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%A5%E0%A4%AE%20%E0%A4%A4%E0%A5%87%20%E0%A4%85%E0%A4%82%E0%A4%A4%E0%A4%BF%E0%A4%AE%20%E0%A4%B5%E0%A4%B0%E0%A5%8D%E0%A4%B7%20%E0%A4%B8%E0%A4%B0%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%82%E0%A4%B8%E0%A4%BE%E0%A4%A0%E0%A5%80.pdf" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">सूचना -कास्टच्या विद्यार्थ्यांना (VJNT,SBC &OBC) प्रथम ते अंतिम वर्ष सर्वांसाठी</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> Scholarship Circular</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/OPAC%20(Online%20Public%20Access%20Catalogue).pdf" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">OPAC-Online Public Access Catalogue</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> Library Resource</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/Dr.Panjabrao%20Deshmukh%20Vastigruh%20Nirvah%20Bhatta%20Yojna%20-Notice.pdf" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Dr.Panjabrao Deshmukh Vastigruh Nirvah Bhatta Yojna -Notice</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> DTE Scholarship</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%85%E0%A4%B2%E0%A5%8D%E0%A4%AA%E0%A4%B8%E0%A4%82%E0%A4%96%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%95%20%E0%A4%B6%E0%A4%BF%E0%A4%B7%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A5%83%E0%A4%A4%E0%A5%8D%E0%A4%A4%E0%A5%80%E0%A4%B8%E0%A4%BE%E0%A4%A0%E0%A5%80%20-%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">अल्पसंख्यांक शिष्यवृत्तीसाठी -सूचना</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> Minority Scholarship</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%95%E0%A4%BE%E0%A4%B8%E0%A5%8D%E0%A4%9F%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%A8%E0%A4%BE%20%E0%A4%85%E0%A4%A4%E0%A4%BF%E0%A4%AE%E0%A4%B9%E0%A4%A4%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%9A%E0%A5%80%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20.pdf" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">कास्टच्या विद्यार्थ्यांना अतिमहत्वाची सूचना</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> Important Circular</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE-(EWS,EBC,Open)%20%E0%A4%B0%E0%A4%BE%E0%A4%9C%E0%A4%B0%E0%A5%8D%E0%A4%B7%E0%A5%80%20%E0%A4%9B%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%AA%E0%A4%A4%E0%A5%80%20%E0%A4%B6%E0%A4%BE%E0%A4%B9%E0%A5%82%20%E0%A4%AE%E0%A4%B9%E0%A4%BE%E0%A4%B0%E0%A4%BE%E0%A4%9C%20%E0%A4%B6%E0%A4%BF%E0%A4%95%E0%A5%8D%E0%A4%B7%E0%A4%A3%20%E0%A4%B6%E0%A5%81%E0%A4%B2%E0%A5%8D%E0%A4%95%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%A4%E0%A4%BF%E0%A4%AA%E0%A5%82%E0%A4%B0%E0%A5%8D%E0%A4%A4%E0%A5%80%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A4%BE%20(EBC).pdf" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">सूचना-(EWS,EBC,Open) राजर्षी छत्रपती शाहू महाराज शिक्षण शुल्क प्रतिपूर्ती योजना (EBC)</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> EBC / EWS Scheme</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>

            <a class="pdf-card" href="https://mca.pccoepune.com/assets/pdf/notices/Notice%20-%20Commencement%20of%20Academic%20Session%20(A.Y.%202024-25%20Sem%20-%20II).PDF" target="_blank" rel="noopener noreferrer" data-notice-item>
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Commencement of Academic Session (A.Y. 2024-25 Sem - II)</span>
                  <span class="pdf-meta"><i class="fa-solid fa-tag"></i> Academic Circular</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open Notice PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
          </div>
          <div id="noticeEmpty" class="alert alert-warning mt-3 mb-0 small" style="display:none;">No matching notices found.</div>
        </section>
      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.PCCOE_UI) {
        window.PCCOE_UI.bindSearchFilter({
          inputSelector: '#noticeSearch',
          itemSelector: '[data-notice-item]',
          emptySelector: '#noticeEmpty',
          countSelector: '#noticeCount',
          totalLabel: 'Notices'
        });
      }
    });
  </script>
</body>

</html>
