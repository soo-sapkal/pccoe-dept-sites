<?php
$pageTitle = 'Quantiphi Industry Collaboration - AI/ML Programs | PCCOE';
$pageDescription = 'Quantiphi Analytics Solution Pvt. Ltd. MoU, AI-ML Skill Enhancement Program, and Co-Teaching Programs in NLP and Cloud Computing at PCCOE CSE (AI & ML).';
$pageKeywords = 'Quantiphi PCCOE, AI-ML Skill Enhancement Program, NLP co-teaching, Cloud Computing co-teaching, Dr. Sarin CR';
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
        <a href="industry-associations.php" class="text-reset">Industry Associations</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Quantiphi Analytics Solution Pvt. Ltd.</span>
      </nav>
      <h1 class="page-title">Quantiphi Analytics Solution Private Limited</h1>
      <p class="page-subtitle">
        Quantiphi-Mentored AI-ML Skill Enhancement Program &amp; Industry Co-Teaching Initiatives.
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
              <i class="fa-solid fa-brain" aria-hidden="true"></i> Quantiphi Mentored AI-ML Skill Enhancement
            </h2>
          </div>

          <div class="row g-4 align-items-center">
            <div class="col-lg-6">
              <p class="text-justify">
                Established an MoU with <strong>Quantiphi Analytics Solution Private Limited</strong> for academic
                collaboration. On September 26, 2023, we inaugurated the <strong>&ldquo;AI-ML Skill Enhancement Program&rdquo;</strong>
                in this esteemed partnership.
              </p>
              <h3 class="h6 fw-bold mb-2 text-navy-dark">The MoU has two major objectives:</h3>
              <ol class="mb-0 ps-3" style="line-height: 1.75;">
                <li>Quantiphi-mentored coding club.</li>
                <li>Quantiphi-driven Elective Courses.</li>
              </ol>
            </div>

            <div class="col-lg-6">
              <div id="quantiphiCarousel" class="carousel slide fdp-carousel shadow-sm rounded overflow-hidden" data-bs-ride="carousel"
                aria-label="Quantiphi Inauguration & MoU Photos">
                <div class="carousel-inner">
                  <?php
                  $qSlides = [
                    ['inaugration.webp', 'AI-ML Skill Enhancement Program Inauguration'],
                    ['mou.webp', 'Quantiphi MoU Signing'],
                    ['talk.webp', 'Quantiphi Expert Talk'],
                    ['students.webp', 'Students at Quantiphi Session'],
                  ];
                  foreach ($qSlides as $idx => [$file, $cap]):
                    $src = 'assets/images/industry-interaction/industry-associations/quantiphi/' . $file;
                  ?>
                  <div class="carousel-item<?= $idx === 0 ? ' active' : '' ?>">
                    <img src="<?= $src ?>" class="d-block w-100" alt="<?= $cap ?>" style="height: 300px; object-fit: cover;"
                      data-lightbox-src="<?= $src ?>" data-lightbox-caption="<?= $cap ?>">
                  </div>
                  <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#quantiphiCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#quantiphiCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i> Co-Teaching Program by Quantiphi Analytics Pvt. Ltd.
            </h2>
          </div>

          <div class="row g-4 mb-4">
            <div class="col-md-6">
              <div class="p-4 rounded border h-100 bg-navy-wash">
                <h3 class="h6 fw-bold mb-3 text-navy-dark">
                  &ldquo;Co-Teaching for Natural Language Processing by Team Quantiphi Analytics Solutions Pvt Ltd&rdquo;
                </h3>
                <ul class="list-unstyled small mb-3">
                  <li class="mb-1"><strong>Expert SME:</strong> Dr. Sarin CR, Corporate Trainer, Quantiphi Analytics Solution Pvt Ltd.</li>
                  <li class="mb-1"><strong>Year &amp; Semester:</strong> TY BTech Sem II</li>
                  <li class="mb-1"><strong>Duration:</strong> Throughout Semester (January 2024 to March 2024)</li>
                  <li class="mb-1"><strong>No. of Sessions:</strong> 7 to 8 sessions (40 hours)</li>
                  <li class="mb-1"><strong>Syllabus Coverage:</strong> 50% syllabus teaching for NLP</li>
                  <li><strong>Students Benefited for NLP:</strong> 44</li>
                </ul>
                <p class="small mb-2">
                  The course was delivered through online interactive sessions, tool demonstrations, hands-on labs, and
                  project work. Assessment was conducted by industry professionals, with students submitting project
                  assignments that addressed problem statements related to NLP (Natural Language Processing).
                </p>
                <div class="p-2 rounded bg-white border small">
                  <strong>Student Accomplishments:</strong> A selected number of students earned certifications in natural
                  language processing from Quantiphi Analytics Solutions Pvt Ltd, in recognition of their exemplary
                  project assignment work. The top performer of the program is <strong>Harshad Gholve</strong>.
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-4 rounded border h-100" style="background: #fffbeb; border-color: var(--pccoe-gold-wash);">
                <h3 class="h6 fw-bold mb-3 text-navy-dark">
                  &ldquo;Co-Teaching for Cloud Computing by Team Quantiphi Analytics Solutions Pvt Ltd&rdquo;
                </h3>
                <ul class="list-unstyled small mb-3">
                  <li class="mb-1"><strong>Expert SME:</strong> Dr. Sarin CR, Corporate Trainer, Quantiphi Analytics Solution Pvt Ltd.</li>
                  <li class="mb-1"><strong>Year &amp; Semester:</strong> TY BTech Sem II</li>
                  <li class="mb-1"><strong>Duration:</strong> Throughout Semester (January 2024 to March 2024)</li>
                  <li class="mb-1"><strong>No. of Sessions:</strong> 7 to 8 sessions (40 hours)</li>
                  <li class="mb-1"><strong>Syllabus Coverage:</strong> 50% syllabus teaching for Cloud Computing</li>
                  <li><strong>Students Benefited for Cloud Computing:</strong> 69</li>
                </ul>
                <p class="small mb-2">
                  The course was delivered through online interactive sessions, tool demonstrations, hands-on labs, and
                  project work. Assessment was conducted by industry professionals, with students submitting project
                  assignments that addressed problem statements related to cloud computing.
                </p>
                <div class="p-2 rounded bg-white border small">
                  <strong>Student Accomplishments:</strong> A selected number of students earned certifications in cloud
                  computing from Quantiphi Analytics Solutions Pvt Ltd, in recognition of their exemplary project
                  assignment work. The top performer of the program is <strong>Ayush Dongardive</strong>.
                </div>
              </div>
            </div>
          </div>

          <h3 class="h5 fw-bold mb-3 text-navy-dark">Glimpses of Event</h3>
          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-4">
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/industry-interaction/industry-associations/quantiphi/students.webp" alt="Co-Teaching Program Event Photo 1"
                data-lightbox-src="assets/images/industry-interaction/industry-associations/quantiphi/students.webp"
                data-lightbox-caption="Quantiphi Co-Teaching Program - Photo 1">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/industry-interaction/industry-associations/quantiphi/talk.webp" alt="Co-Teaching Program Event Photo 2"
                data-lightbox-src="assets/images/industry-interaction/industry-associations/quantiphi/talk.webp"
                data-lightbox-caption="Quantiphi Co-Teaching Program - Photo 2">
            </figure>
            </div>
          </div>

          <a href="industry-associations.php" class="btn btn-outline-primary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Industry Associations
          </a>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
