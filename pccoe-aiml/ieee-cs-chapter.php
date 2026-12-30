<?php
$pageTitle = 'IEEE CS PCCOE Pune | Computer Society Activities';
$pageDescription = 'Discover IEEE Computer Society activities at PCCOE Pune including technical events, coding sessions, innovation, and research programs.';
$pageKeywords = 'IEEE CS PCCOE, computer society Pune, coding workshops engineering, technical events AI ML, IEEE student activities, software innovation PCCOE, engineering research Pune, technology community';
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
        <span>Student Corner</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">IEEE CS Chapter</span>
      </nav>
      <h1 class="page-title">IEEE Computer Society Chapter (IEEE CS)</h1>
      <p class="page-subtitle">
        Advancing computer science and engineering through coding challenges, technical symposia, and global IEEE collaboration.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- Overview & Leadership -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-laptop-code" aria-hidden="true"></i> IEEE Computer Society Student Branch Chapter (IEEE CS)
            </h2>
          </div>

          <p class="mb-4 text-justify">
            IEEE CS is the IEEE Computer Society, the world's leading membership organization for professionals in computer science and technology, dedicated to advancing the field through information sharing, networking, and career development resources.<br>
            Our PCCOE Student Chapter serves as a bridge between academic learning and industry applications, providing students with opportunities to explore cutting-edge technologies and research in computational intelligence.
          </p>

          <div class="row g-3 justify-content-center mb-3">
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/shared/faculty/santwana-gudadhe.webp" alt="Dr. Santwana Gudadhe">
                </div>
                <h3 class="faculty-card-name">Dr. Santwana Gudadhe</h3>
                <p class="faculty-card-desig mb-0">IEEE CS Branch Chapter Head</p>
              </article>
            </div>
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/student-corner/ieee-cs-chapter/kshitij-jadhav-2026-27.webp" alt="Kshitij Jadhav">
                </div>
                <h3 class="faculty-card-name">Kshitij Jadhav</h3>
                <p class="faculty-card-desig mb-0">CS Chairperson</p>
              </article>
            </div>
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/student-corner/ieee-cs-chapter/arya-dhumal-2026-27.webp" alt="Arya Dhumal">
                </div>
                <h3 class="faculty-card-name">Arya Dhumal</h3>
                <p class="faculty-card-desig mb-0">CS Vice-Chairperson</p>
              </article>
            </div>
          </div>

          <!-- Preserved commented leadership cards from source ieee-cs:
          <div class="d-flex flex-row flex-wrap justify-content-evenly w-100">
            <div class='flex p-2 align-items-center' data-aos="fade-down">
              <div class="flex flex-col">
                <img class="rounded-full h-250" src="assets/images/unused-images/ieee-cs/ananya-rajankar.webp" width="250px" alt="Ananya Rajankar" />
                <div class="text-center text-md font-semibold mt-2">
                  <p>Ananya Rajankar</p>
                  <p>Secretary,  IEEE CS </p>
                </div>
              </div>
            </div>
            <div class='flex p-2 align-items-center' data-aos="fade-down">
              <div class="flex flex-col">
                <img class="rounded-full h-250" src="assets/images/unused-images/ieee-cs/om-pangaokar.webp" width="250px" alt="Om Pangaokar" />
                <div class="text-center text-md font-semibold mt-2">
                  <p>Om Pangaokar</p>
                  <p>Treasurer,  IEEE CS </p>
                </div>
              </div>
            </div>
          </div>
          -->
        </section>

        <!-- Student Coordinators 2026-2027 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users-gear" aria-hidden="true"></i> Student Coordinators 2026 - 2027
            </h2>
          </div>

          <div class="accordion bos-accordion" id="ieeeCsCoordAccordion">
            <div class="accordion-item">
              <h3 class="accordion-header" id="ieeeCsCoordHeading">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                  data-bs-target="#ieeeCsCoordBody" aria-expanded="true" aria-controls="ieeeCsCoordBody">
                  Student Coordinators 2026 - 2027
                </button>
              </h3>
              <div id="ieeeCsCoordBody" class="accordion-collapse collapse show" aria-labelledby="ieeeCsCoordHeading"
                data-bs-parent="#ieeeCsCoordAccordion">
                <div class="accordion-body">
                  <div class="row g-3 justify-content-center">
                    <div class="col-md-4 col-sm-6">
                      <article class="faculty-card profile-card text-center h-100">
                        <div class="profile-photo-wrap">
                          <img class="profile-photo" src="assets/images/student-corner/ieee-cs-chapter/kshitij-jadhav-2026-27.webp" alt="Kshitij Jadhav">
                        </div>
                        <h4 class="faculty-card-name">Kshitij Jadhav</h4>
                        <p class="faculty-card-desig mb-0">CS Chairperson</p>
                      </article>
                    </div>
                    <div class="col-md-4 col-sm-6">
                      <article class="faculty-card profile-card text-center h-100">
                        <div class="profile-photo-wrap">
                          <img class="profile-photo" src="assets/images/student-corner/ieee-cs-chapter/arya-dhumal-2026-27.webp" alt="Arya Dhumal">
                        </div>
                        <h4 class="faculty-card-name">Arya Dhumal</h4>
                        <p class="faculty-card-desig mb-0">CS Vice-Chairperson</p>
                      </article>
                    </div>
                    <div class="col-md-4 col-sm-6">
                      <article class="faculty-card profile-card text-center h-100">
                        <div class="profile-photo-wrap">
                          <img class="profile-photo" src="assets/images/student-corner/shared/student-groups/team-2026/shruti-jahagirdar-2026-27.webp" alt="Shruti Jahagirdar">
                        </div>
                        <h4 class="faculty-card-name">Shruti Jahagirdar</h4>
                        <p class="faculty-card-desig mb-0">CS Secretary</p>
                      </article>
                    </div>
                    <div class="col-md-4 col-sm-6">
                      <article class="faculty-card profile-card text-center h-100">
                        <div class="profile-photo-wrap">
                          <img class="profile-photo" src="assets/images/student-corner/shared/student-groups/team-2026/chirag-ferwani-2026-27.webp" alt="Chirag Ferwani">
                        </div>
                        <h4 class="faculty-card-name">Chirag Ferwani</h4>
                        <p class="faculty-card-desig mb-0">CS Technical Head</p>
                      </article>
                    </div>
                    <div class="col-md-4 col-sm-6">
                      <article class="faculty-card profile-card text-center h-100">
                        <div class="profile-photo-wrap">
                          <img class="profile-photo" src="assets/images/student-corner/shared/student-groups/team-2026/vrushabh-hirap-2026-27.webp" alt="Vrushabh Hirap">
                        </div>
                        <h4 class="faculty-card-name">Vrushabh Hirap</h4>
                        <p class="faculty-card-desig mb-0">CS Technical Head</p>
                      </article>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Event 1 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-flag-checkered" aria-hidden="true"></i> 1.) IEEE CS student chapter PCCOE conducted Capture the flag &amp; Capture the Flag 2026 on 24th and 25th Feb 2026
            </h2>
          </div>

          <!-- Preserved commented lottie block from source ieee-cs:
          <div class="col-md-4">
            <center>
              <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
              <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_zrqthn6o.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></lottie-player>
            </center>
          </div>
          -->

          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-01.webp" alt="Capture the Flag 2026 Photo 1"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-01.webp"
                data-lightbox-caption="IEEE CS Capture the Flag 2026 - 24th &amp; 25th Feb 2026">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-02.webp" alt="Capture the Flag 2026 Photo 2"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-02.webp"
                data-lightbox-caption="IEEE CS Capture the Flag 2026 - 24th &amp; 25th Feb 2026">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-03.webp" alt="Capture the Flag 2026 Photo 3"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-03.webp"
                data-lightbox-caption="IEEE CS Capture the Flag 2026 - 24th &amp; 25th Feb 2026">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-04.webp" alt="Capture the Flag 2026 Photo 4"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-04.webp"
                data-lightbox-caption="IEEE CS Capture the Flag 2026 - 24th &amp; 25th Feb 2026">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-05.webp" alt="Capture the Flag 2026 Photo 5"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-05.webp"
                data-lightbox-caption="IEEE CS Capture the Flag 2026 - 24th &amp; 25th Feb 2026">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-06.webp" alt="Capture the Flag 2026 Photo 6"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-capture-the-flag-2026-06.webp"
                data-lightbox-caption="IEEE CS Capture the Flag 2026 - 24th &amp; 25th Feb 2026">
            </figure>
            </div>
          </div>
        </section>

        <!-- Event 2 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-microchip" aria-hidden="true"></i> 2.)IEEE Computer Society SYP TECHXPUNE’25:
            </h2>
          </div>

          <!-- Preserved commented lottie block from source ieee-cs:
          <div class="col-md-4">
            <center>
              <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
              <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_zrqthn6o.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></lottie-player>
            </center>
          </div>
          -->

          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-3">
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-01.webp" alt="SYP TECHXPUNE 25 Photo 1"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-01.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-02.webp" alt="SYP TECHXPUNE 25 Photo 2"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-02.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-03.webp" alt="SYP TECHXPUNE 25 Photo 3"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-03.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-04.webp" alt="SYP TECHXPUNE 25 Photo 4"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-04.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-05.webp" alt="SYP TECHXPUNE 25 Photo 5"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-05.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-06.webp" alt="SYP TECHXPUNE 25 Photo 6"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-06.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-07.webp" alt="SYP TECHXPUNE 25 Photo 7"
                data-lightbox-src="assets/images/student-corner/ieee-cs-chapter/ieee-cs-techx-pune-2025-07.webp"
                data-lightbox-caption="IEEE Computer Society SYP TECHXPUNE'25 - 7th October 2025">
            </figure>
            </div>
          </div>
          <p class="mb-0 text-justify">
            <b>The IEEE Computer Society Student Chapter PCCOE, with IEEE Computer Society Pune and the IEEE Pune Section, successfully organized IEEE Computer Society SYP TECHXPUNE’25 on 7th October 2025 i.e IEEE Day</b>
          </p>
        </section>

        <!-- Event 3 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-handshake" aria-hidden="true"></i> 3. IEEE Induction Program:
            </h2>
          </div>

          <!-- Preserved commented lottie block from source ieee-cs:
          <div class="col-md-4">
            <center>
              <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
              <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_zrqthn6o.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></lottie-player>
            </center>
          </div>
          -->

          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-3">
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-01.webp" alt="IEEE Induction Program Photo 1"
                data-lightbox-src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-01.webp"
                data-lightbox-caption="IEEE Induction Program 2025-26">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-02.webp" alt="IEEE Induction Program Photo 2"
                data-lightbox-src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-02.webp"
                data-lightbox-caption="IEEE Induction Program 2025-26">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-03.webp" alt="IEEE Induction Program Photo 3"
                data-lightbox-src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-03.webp"
                data-lightbox-caption="IEEE Induction Program 2025-26">
            </figure>
            </div>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-04.webp" alt="IEEE Induction Program Photo 4"
                data-lightbox-src="assets/images/student-corner/shared/student-groups/ieee-cis-induction-2025-26-04.webp"
                data-lightbox-caption="IEEE Induction Program 2025-26">
            </figure>
            </div>
          </div>
          <p class="mb-0 text-justify">
            <b>IEEE Computational Intelligence (CIS) &amp; IEEE Computer Society (CS) Chapter Induction for year 2025-26.</b>
          </p>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
