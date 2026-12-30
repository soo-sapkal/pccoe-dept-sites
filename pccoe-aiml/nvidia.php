<?php
$pageTitle = 'NVIDIA AI/DL Embedded Laboratory - CSE AI&ML | PCCOE';
$pageDescription = 'Industry-associated NVIDIA AI/DL Embedded Laboratory at PCCOE CSE (AI & ML), Jetson Nano projects, and NVIDIA DLI student certifications.';
$pageKeywords = 'NVIDIA AI DL Embedded Lab, Jetson Nano PCCOE, NVIDIA DLI certification, edge AI projects, PCCOE CSE AIML';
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
        <span class="breadcrumb-current">NVIDIA Graphics Pvt. Limited</span>
      </nav>
      <h1 class="page-title">NVIDIA&reg; AI/DL Embedded Laboratory</h1>
      <p class="page-subtitle">
        Jetson Nano Embedded AI Infrastructure, NVIDIA DLI Certifications &amp; Edge AI Student Projects.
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
              <i class="fa-solid fa-microchip" aria-hidden="true"></i> Association with NVIDIA Graphics Pvt. Limited
            </h2>
          </div>

          <p class="text-justify">
            We have developed Industry associated <strong>&ldquo;NVIDIA&reg; AI/DL Embedded Laboratory&rdquo;</strong> at our department.
            CSE (AI &amp; ML) program has received an award of 5 NVIDIA Jetson Nano Developer Kits of the cost of
            rupees 1.03 Lakhs to develop the lab.
          </p>
          <p class="text-justify">
            The laboratory is setup with the primary goal to solve real-time problems by developing various projects
            using state-of-the-art NVIDIA technologies. The objectives of laboratory are:
          </p>
          <ol class="ps-3 mb-3" style="line-height: 1.75;">
            <li>To encourage students to utilize the NVIDIA Jetson kits in the implementation of their academic projects.</li>
            <li>To learn and use state-of-the-art technologies of NVIDIA in their course or project implementations.</li>
            <li>To form AI student club at department in order to enhance NVIDIA specific technical skills.</li>
            <li>To support multidisciplinary projects by providing access to PCCOE students to utilize the facilities available at NVIDIA lab.</li>
          </ol>
          <p class="mb-4 text-justify">
            We have planned the roadmap for realization of lab goals with our active participation and involvement through
            &ndash; Jetson based AI research projects, conduction of NVIDIA expert&rsquo;s sessions, specialized certifications
            (Jetson AI specialist, Jetson AI Ambassador), NVIDIA specific displays, inclusion of contents related to
            NVIDIA technology in our curriculum, etc.
          </p>

          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            <?php
            $nvGallery = [
              ['DSCN1166.webp', 'NVIDIA AI/DL Lab View 1'],
              ['IMG_0162.webp', 'NVIDIA AI/DL Lab View 2'],
              ['IMG_0902 (1).webp', 'NVIDIA AI/DL Lab View 3'],
              ['IMG_0891.webp', 'NVIDIA AI/DL Lab View 4'],
              ['IMG_0138.webp', 'NVIDIA AI/DL Lab View 5'],
              ['IMG_0140.webp', 'NVIDIA AI/DL Lab View 6'],
              ['IMG_0143.webp', 'NVIDIA AI/DL Lab View 7'],
              ['IMG_0146.webp', 'NVIDIA AI/DL Lab View 8'],
            ];
            foreach ($nvGallery as [$file, $cap]):
              $src = 'assets/images/industry-interaction/industry-associations/nvidia/' . rawurlencode($file);
            ?>
            <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
              <img src="<?= $src ?>" alt="<?= htmlspecialchars($cap, ENT_QUOTES, 'UTF-8') ?>"
                data-lightbox-src="<?= $src ?>" data-lightbox-caption="<?= htmlspecialchars($cap, ENT_QUOTES, 'UTF-8') ?>">
            </figure>
            </div>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-certificate" aria-hidden="true"></i> NVIDIA Certifications
            </h2>
          </div>

          <div class="table-responsive syllabus-batch-table-wrap mb-4">
            <table class="table align-middle syllabus-batch-table">
              <thead>
                <tr>
                  <th>Student Name</th>
                  <th>NVIDIA DLI Certification Course</th>
                  <th>Date of Completion</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="fw-semibold text-navy-dark">Soham Narsale</td>
                  <td>
                    <div><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/SohamNarsale_Getting%20Started%20with%20AI%20on%20Jetson%20Nano.pdf" target="_blank" rel="noopener noreferrer">1. Getting Started with AI on Jetson Nano</a></div>
                    <div class="mt-1"><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/Building%20Video%20AI%20Applications%20on%20Jetson%20Nano.pdf" target="_blank" rel="noopener noreferrer">2. Building Video AI Applications at the Edge on Jetson Nano</a></div>
                  </td>
                  <td class="text-nowrap">22 July 2023</td>
                </tr>
                <tr>
                  <td class="fw-semibold text-navy-dark">Sana Sampson</td>
                  <td>
                    <div><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/SanaSampson_Getting_Started_with_AI_on_Jetson_Nano.pdf" target="_blank" rel="noopener noreferrer">1. Getting Started with AI on Jetson Nano</a></div>
                    <div class="mt-1"><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/SanaSampson_Building_Video_Applications_with_Jetson.pdf" target="_blank" rel="noopener noreferrer">2. Building Video AI Applications at the Edge on Jetson Nano</a></div>
                  </td>
                  <td class="text-nowrap">22 July 2023</td>
                </tr>
                <tr>
                  <td class="fw-semibold text-navy-dark">Ashirwad Kankaria</td>
                  <td>
                    <div><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/Aashirwad_Nvidia-1.pdf" target="_blank" rel="noopener noreferrer">1. Getting Started with AI on Jetson Nano</a></div>
                    <div class="mt-1"><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/Aashirwad_Nvidia-2.pdf" target="_blank" rel="noopener noreferrer">2. Building Video AI Applications at the Edge on Jetson Nano</a></div>
                  </td>
                  <td class="text-nowrap">22 July 2023</td>
                </tr>
                <tr>
                  <td class="fw-semibold text-navy-dark">Sayali Jadhao</td>
                  <td>
                    <div><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/SayaliJadho_jetson%20nano%20getting%20started%20with%20ai.pdf" target="_blank" rel="noopener noreferrer">1. Getting Started with AI on Jetson Nano</a></div>
                    <div class="mt-1"><a href="assets/pdf/industry-interaction/industry-associations/nvidia/certifications/SayaliJadho_building%20video%20ai.pdf" target="_blank" rel="noopener noreferrer">2. Building Video AI Applications at the Edge on Jetson Nano</a></div>
                  </td>
                  <td class="text-nowrap">22 July 2023</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                <img src="assets/images/industry-interaction/industry-associations/nvidia/Screenshot_20231011_113014.webp"
                  alt="NVIDIA DLI Certificate"
                  data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/Screenshot_20231011_113014.webp">
              </figure>
            </div>
            </div>
            <div class="col-md-6">
              <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                <img src="assets/images/industry-interaction/industry-associations/nvidia/Screenshot_20231012_074140.webp"
                  alt="NVIDIA DLI Certificate"
                  data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/Screenshot_20231012_074140.webp">
              </figure>
            </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-laptop-code" aria-hidden="true"></i> About Academic Projects on NVIDIA Jetson Nano Kits
            </h2>
          </div>

          <div class="row g-4 align-items-center mb-4">
            <div class="col-lg-7">
              <p class="mb-0 text-justify">
                NVIDIA Jetson Nano Developer Kit is ideal for teaching, learning, and developing AI and robotics. It
                delivers incredible AI performance at a low price. Hence, our second-year students are encouraged to
                utilize it for their project development. Jetson Nano Kit features a quad-core CPU, 128 CUDA cores, and
                supports popular AI frameworks. This combination provides a balance between high-performance computing
                and energy efficiency, making it well-suited for edge AI applications. It comes with various ports and
                connectivity options, including USB, Ethernet, and HDMI, allowing users to connect peripherals and
                sensors for their projects.
              </p>
            </div>
            <div class="col-lg-5">
              <div class="col">
              <figure class="aiml-gallery-card mb-0 h-100 mb-0">
                <img src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0836.webp" alt="NVIDIA Jetson Nano Kits Lab"
                  data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0836.webp"
                  data-lightbox-caption="NVIDIA Jetson Nano Developer Kits">
              </figure>
            </div>
            </div>
          </div>

          <div class="accordion bos-accordion mb-4" id="nvidiaProjectsAccordion">
            <div class="accordion-item">
              <h3 class="accordion-header" id="nvH1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#nvB1" aria-expanded="true" aria-controls="nvB1">
                  Project on &ldquo;Advanced Safety Assistance System For Autonomous Vehicles&rdquo; | AY 2023-24
                </button>
              </h3>
              <div id="nvB1" class="accordion-collapse collapse show" aria-labelledby="nvH1" data-bs-parent="#nvidiaProjectsAccordion">
                <div class="accordion-body">
                  <p class="fw-bold mb-2">Project Team: Soham Narsale, Sana Sampson, Ashirwad Kankaria, Sayali Jadhao, Dr. Sonal Gore</p>
                  <p class="text-justify">
                    Advanced Safety Assistance System For Autonomous Vehicles project is a comprehensive initiative aimed
                    at improving vehicle safety, comfort, and driving experience through the integration and enhancement
                    of cutting-edge ADAS technologies. ADAS systems utilize sensors, cameras, radar, and software to
                    provide real-time data and assist drivers in making safer and more informed decisions while on the road.
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0881.webp" alt="ADAS Project 1"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0881.webp"
                        data-lightbox-caption="Advanced Safety Assistance System For Autonomous Vehicles - Photo 1">
                    </figure>
            </div>
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0845.webp" alt="ADAS Project 2"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0845.webp"
                        data-lightbox-caption="Advanced Safety Assistance System For Autonomous Vehicles - Photo 2">
                    </figure>
            </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h3 class="accordion-header" id="nvH2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nvB2" aria-expanded="false" aria-controls="nvB2">
                  Project on &ldquo;ParSight &ndash; Resume Analyzer and Job Recommendation Tool&rdquo; | AY 2022-23
                </button>
              </h3>
              <div id="nvB2" class="accordion-collapse collapse" aria-labelledby="nvH2" data-bs-parent="#nvidiaProjectsAccordion">
                <div class="accordion-body">
                  <p class="fw-bold mb-2">Project Team: Parth Singhal, Soham Narsale, Shreeraj Patil, Piyush Agarwal, Dr. Sonal Gore</p>
                  <p class="text-justify">
                    ParSight is a resume analyzer and job recommendation tool designed to extract relevant information
                    from resumes, such as skills and candidate&rsquo;s essential information and provide job recommendations
                    based on the extracted skills. The project utilizes various techniques such as Natural Language
                    Processing (NLP), TF-IDF and Cosine Similarity to achieve this functionality. Suitable NLP techniques
                    and deep learning models are being implemented using Jetson kits.
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0881.webp" alt="ParSight Project 1"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0881.webp"
                        data-lightbox-caption="ParSight Jetson Implementation - Photo 1">
                    </figure>
            </div>
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0845.webp" alt="ParSight Project 2"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0845.webp"
                        data-lightbox-caption="ParSight Jetson Implementation - Photo 2">
                    </figure>
            </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion-item">
              <h3 class="accordion-header" id="nvH3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nvB3" aria-expanded="false" aria-controls="nvB3">
                  Project on &ldquo;Store Navigation Application using Voice Assistant&rdquo; | AY 2022-23
                </button>
              </h3>
              <div id="nvB3" class="accordion-collapse collapse" aria-labelledby="nvH3" data-bs-parent="#nvidiaProjectsAccordion">
                <div class="accordion-body">
                  <p class="fw-bold mb-2">Project Team: Sana Sampson, Tushar Mahajan, Jivan Karande, Sayali Jadhao, Prof. Shailaja Pede</p>
                  <p class="text-justify">
                    The store navigation application provides the customer with the shortest path encompassing all the
                    items in the customer&#39;s list, which finally leads to the billing counter. The goal is to create an
                    effective shopping experience without the hassle of having to search for each item. It also comes
                    with a voice assistant feature for visually impaired people. Suitable deep learning models are being
                    implemented using Jetson kits.
                  </p>
                  <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                    <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
                      <img src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0839.webp" alt="Store Navigation Project"
                        data-lightbox-src="assets/images/industry-interaction/industry-associations/nvidia/IMG_0839.webp"
                        data-lightbox-caption="Store Navigation Application using Voice Assistant">
                    </figure>
            </div>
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
