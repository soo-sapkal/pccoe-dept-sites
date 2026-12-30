<?php
$pageTitle = 'Industry Expert Sessions - AI & ML Department | PCCOE';
$pageDescription = 'Explore Industry Expert Sessions organized by PCCOE CSE (AI & ML) across placements, soft skills, version control, NoSQL, Edge ML, and Agile development.';
$pageKeywords = 'industry expert sessions, PCCOE AI ML, campus to corporate, version control, NoSQL, edge ML, agile development';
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
        <span class="breadcrumb-current">Industry Expert Sessions</span>
      </nav>
      <h1 class="page-title">Industry Expert Sessions</h1>
      <p class="page-subtitle">
        Guest lectures, technical workshops, and career readiness sessions delivered by industry practitioners.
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
              <i class="fa-solid fa-images" aria-hidden="true"></i> Session Highlights &amp; Posters
            </h2>
          </div>

          <div id="expertPostersCarousel" class="carousel slide fdp-carousel mb-4" data-bs-ride="carousel"
            aria-label="Industry Expert Session Posters">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img class="d-block w-100 mh-360 object-fit-contain bg-dark" alt="" src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/apptitude-dev-placement.webp" data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/apptitude-dev-placement.webp">
              </div>
              <div class="carousel-item">
                <img class="d-block w-100 mh-360 object-fit-contain bg-dark" alt="" src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/industry-expert-session.webp" data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/industry-expert-session.webp">
              </div>
              <div class="carousel-item">
                <img class="d-block w-100 mh-360 object-fit-contain bg-dark" alt="" src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/Niraj_session_poster.webp" data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/Niraj_session_poster.webp">
              </div>
              <div class="carousel-item">
                <img src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/Purba_session_poster.webp" class="d-block w-100 mh-360 object-fit-contain bg-dark" alt="Campus to Corporate Session Poster" data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/Purba_session_poster.webp" data-lightbox-caption="Practical Approach: Campus to Corporate Session Poster">
              </div>
              <div class="carousel-item">
                <img src="assets/images/industry-interaction/industry-associations/industry-expert/agile-development/agile_poster_croped.webp" class="d-block w-100 mh-360 object-fit-contain bg-dark" alt="Agile Development Session Poster" data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/agile-development/agile_poster_croped.webp" data-lightbox-caption="Agile Development Session Poster">
              </div>
              <div class="carousel-item">
                <img src="assets/images/industry-interaction/industry-associations/industry-expert/object-detection-on-edge-devices/Expert_session.webp" class="d-block w-100 mh-360 object-fit-contain bg-dark" alt="Object Detection on Edge Devices Session Poster" data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/object-detection-on-edge-devices/Expert_session.webp" data-lightbox-caption="Object Detection on Edge Devices using ML - Expert Session">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#expertPostersCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#expertPostersCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i> Expert Sessions Archive
            </h2>
          </div>

          <div class="accordion bos-accordion mb-4" id="expertSessionsAccordion">

            <!-- 1 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#expB1" aria-expanded="true" aria-controls="expB1">
                  Session on &ldquo;Importance of Aptitude Development for Placements&rdquo; - AY 2024-25
                </button>
              </h3>
              <div id="expB1" class="accordion-collapse collapse show" aria-labelledby="expH1" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                      <div class="col">
              <figure class="aiml-gallery-card mb-0 h-100 mb-0">
                        <img src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/apptitude-dev-placement-2024-25.webp"
                          alt="Importance of Aptitude Development for Placements"
                          data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/apptitude-dev-placement-2024-25.webp"
                          data-lightbox-caption="Session on Importance of Aptitude Development for Placements (AY 2024-25)">
                      </figure>
            </div>
                    </div>
                    <div class="col-md-7">
                      <p class="mb-0 text-justify">
                        An industry guest session on &ldquo;Importance of Aptitude Development for Placements&rdquo; was
                        conducted on Monday, 17th Feb 2025 from 10:30 am to 12:00 pm. The session was delivered by Ms.
                        Purba Saha, Graduate Engineering Trainee, Johnson and Johnson, Aurangabad.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- 2 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#expB2" aria-expanded="false" aria-controls="expB2">
                  Session on &ldquo;Personality Development, Soft Skills, Communication Skills&rdquo; - AY 2024-25
                </button>
              </h3>
              <div id="expB2" class="accordion-collapse collapse" aria-labelledby="expH2" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <p class="text-justify">
                    An industry guest session on &ldquo;Personality Development, Soft Skills, Communication Skills&rdquo;
                    was conducted on Saturday, 22nd Feb 2025, from 11:30 am to 1:30 pm. The session was delivered by
                    Mr. Vijay Singh, Sr. Communication Trainer and Purpose Coach, Benefacto Consulting.
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/dsc-2024-25-0<?= $i ?>.webp"
                        alt="Personality Development Session Photo <?= $i ?>"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/dsc-2024-25-0<?= $i ?>.webp"
                        data-lightbox-caption="Personality Development &amp; Soft Skills Session (Feb 2025) - Photo <?= $i ?>">
                    </figure>
            </div>
                    <?php endfor; ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- 3 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#expB3" aria-expanded="false" aria-controls="expB3">
                  Session on &ldquo;Practical Approach : Campus To Corporate&rdquo; - AY 2023-24
                </button>
              </h3>
              <div id="expB3" class="accordion-collapse collapse" aria-labelledby="expH3" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                      <div class="col">
              <figure class="aiml-gallery-card mb-0 h-100 mb-0">
                        <img src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/IMG-20230914-WA0029.webp"
                          alt="Practical Approach: Campus To Corporate"
                          data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/practical-approach/IMG-20230914-WA0029.webp"
                          data-lightbox-caption="Practical Approach: Campus To Corporate (14th Sep 2023)">
                      </figure>
            </div>
                    </div>
                    <div class="col-md-7">
                      <p class="mb-0 text-justify">
                        An industry guest session on <strong>&ldquo;Practical Approach : Campus To Corporate&rdquo;</strong>
                        was conducted on Thursday, 14th Sep 2023 from 11:15 am to 12:45 pm. The session was delivered by
                        Ms. Purba Saha, Graduate Engineering Trainee, Johnson and Johnson, Aurangabad.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- 4 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH4">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#expB4" aria-expanded="false" aria-controls="expB4">
                  Session on &ldquo;Version Control System in Project Development&rdquo; - AY 2023-24
                </button>
              </h3>
              <div id="expB4" class="accordion-collapse collapse" aria-labelledby="expH4" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                      <div class="col">
              <figure class="aiml-gallery-card mb-0 h-100 mb-0">
                        <img src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/IMG-20230912-WA0014.webp"
                          alt="Version Control System in Project Development"
                          data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/version-control/IMG-20230912-WA0014.webp"
                          data-lightbox-caption="Version Control System in Project Development (12th Sep 2023)">
                      </figure>
            </div>
                    </div>
                    <div class="col-md-7">
                      <p class="mb-0 text-justify">
                        An industry guest session on <strong>&ldquo;Version Control System in Project Development&rdquo;</strong>
                        was conducted on Tuesday, 12th Sep 2023 from 3 pm to 4 pm. The session was delivered by Mr. Niraj
                        Garudkar, Senior Associate Product Developer, BMC Software, Pune.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- 5 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH5">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#expB5" aria-expanded="false" aria-controls="expB5">
                  Applications of NoSQL Databases in Social Media
                </button>
              </h3>
              <div id="expB5" class="accordion-collapse collapse" aria-labelledby="expH5" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <p class="text-justify">
                    An industry guest session on &ldquo;Applications of NoSQL databases in Social Media&rdquo; was
                    conducted on Thursday, 18th May 2023 from 10 am to 12 pm. The session was delivered by Mr. Shubham
                    Londhe, Sr. Software Data Engineer at Vamstar (UK).
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <?php foreach (['IMG_1433.webp', 'IMG_1448.webp', 'IMG_1442.webp'] as $idx => $img): ?>
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/industry-expert/nosql-in-social-media/<?= $img ?>"
                        alt="NoSQL Databases Session Photo <?= $idx + 1 ?>"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/nosql-in-social-media/<?= $img ?>"
                        data-lightbox-caption="Applications of NoSQL Databases in Social Media - Photo <?= $idx + 1 ?>">
                    </figure>
            </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- 6 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH6">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#expB6" aria-expanded="false" aria-controls="expB6">
                  Session on &ldquo;Object detection on Edge devices using Machine Learning&rdquo; - AY 2022-23
                </button>
              </h3>
              <div id="expB6" class="accordion-collapse collapse" aria-labelledby="expH6" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <p class="text-justify">
                    An Industry expert session was conducted on &ldquo;Object detection on Edge devices using Machine
                    Learning&rdquo; for our SYBTech students. The demonstration of real-time work at Industry on edge
                    AI-powered object detection was given by Computer Vision and Machine Learning Engineers &ndash; Mr. Sujit
                    Nalawade and Mr. Atharva Pawar from Adagrad AI, Pune. Session was conducted on 31st May 2023 from
                    10 am to 1 pm.
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <?php for ($i = 1; $i <= 3; $i++): ?>
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/industry-expert/object-detection-on-edge-devices/photo<?= $i ?>.webp"
                        alt="Edge ML Object Detection Photo <?= $i ?>"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/object-detection-on-edge-devices/photo<?= $i ?>.webp"
                        data-lightbox-caption="Object Detection on Edge Devices using ML - Photo <?= $i ?>">
                    </figure>
            </div>
                    <?php endfor; ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- 7 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="expH7">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#expB7" aria-expanded="false" aria-controls="expB7">
                  Session on &ldquo;Agile Development&rdquo; - AY 2022-23
                </button>
              </h3>
              <div id="expB7" class="accordion-collapse collapse" aria-labelledby="expH7" data-bs-parent="#expertSessionsAccordion">
                <div class="accordion-body">
                  <p class="text-justify">
                    An industry guest session on &ldquo;Agile Development&rdquo; was conducted on Saturday, 8 April 2023
                    from 9:30 am to 11:30 am. The session was delivered by Mr. Pankaj Bharambe, Delivery Module Lead at
                    Mphasis Ltd.
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <?php foreach (['1686543783099.webp', '1686543783119.webp', '1686543783131.webp'] as $idx => $img): ?>
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/industry-expert/agile-development/<?= $img ?>"
                        alt="Agile Development Session Photo <?= $idx + 1 ?>"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/industry-expert/agile-development/<?= $img ?>"
                        data-lightbox-caption="Agile Development Session - Photo <?= $idx + 1 ?>">
                    </figure>
            </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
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
