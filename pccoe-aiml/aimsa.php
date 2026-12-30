<?php
$pageTitle = 'AiMSA - AI & ML Students Association | PCCOE Pune';
$pageDescription = 'Join AiMSA, the premier AI & ML student association at PCCOE Pune. Explore technical events, NVIDIA partnerships, industry connections & student development programs.';
$pageKeywords = 'AiMSA, artificial intelligence students association, machine learning students, PCCOE Pune, NVIDIA student network, student clubs, faculty profiles, NAAC accreditation, NBA accreditation, student testimonials, academic calendar';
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
        <span class="breadcrumb-current">AiMSA</span>
      </nav>
      <h1 class="page-title">AiMSA</h1>
      <p class="page-subtitle">
        Artificial Intelligence and Machine Learning Students Association driving student cells, technical fests, and NVIDIA Student Network initiatives.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- About AiMSA -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-robot" aria-hidden="true"></i> AiMSA (Artificial Intelligence and Machine learning Students Association)
            </h2>
          </div>

          <div class="row g-4 align-items-center mb-4">
            <div class="col-lg-8 order-2 order-lg-1">
              <p class="mb-0 text-justify">
                <b><a href="https://www.pccoeaimsa.org/" target="_blank" rel="noopener">AiMSA</a></b>
                is the Artificial Intelligence and Machine learning Students Association run by students of Department of
                Computer Science &amp; Engineering (AI &amp; ML) at PCCOE, Pune. Team AiMSA formed in December 2022 with the
                strong support of our respected HOD, Dr. Anuradha Thakare. The main objective of the AiMSA is to provide
                a platform to students to explore their skills and knowledge through curricular and extracurricular
                activities in the field of CSE (AI&amp;ML). It is the managing body that handles all the events in the
                department. It introduced various Student Development Cells to the Department like Art Circle, Higher
                Studies, Communication and Personality Development Cell, Professional Development Cell, NSS and Sports
                Cell, Coding Cell, Photography Cell and ISR.
              </p>
            </div>
            <div class="col-lg-4 order-1 order-lg-2 text-center">
              <a href="https://www.pccoeaimsa.org/" target="_blank" rel="noopener" title="Visit pccoeaimsa.org">
                <img src="assets/images/student-corner/aimsa/aimsa-logo.webp" alt="AiMSA Logo"
                  class="img-fluid rounded-3 border p-2 bg-white" style="max-height: 220px;">
              </a>
            </div>
          </div>

          <div class="row g-3 justify-content-center">
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/shared/faculty/pallavi-v-dhade.webp" alt="Prof Pallavi Dhade">
                </div>
                <h3 class="faculty-card-name">Prof Pallavi Dhade</h3>
                <p class="faculty-card-desig mb-0">Faculty Coordinator</p>
              </article>
            </div>
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/student-corner/aimsa/team-2026/harshil-biyani-2026-27.webp" alt="Harshil Biyani">
                </div>
                <h3 class="faculty-card-name">Harshil Biyani</h3>
                <p class="faculty-card-desig mb-0">President (AiMSA)</p>
              </article>
            </div>
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/student-corner/shared/student-groups/team-2026/anushka-shinde-2026-27.webp" alt="Anushka Shinde">
                </div>
                <h3 class="faculty-card-name">Anushka Shinde</h3>
                <p class="faculty-card-desig mb-0">Vice- President (AiMSA)</p>
              </article>
            </div>
          </div>
        </section>

        <!-- NVIDIA Recognition -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-award" aria-hidden="true"></i> AiMSA is now recognised as - NVIDIA Student Network
            </h2>
          </div>

          <figure class="aiml-gallery-card mx-auto" style="max-width: 780px;">
            <img src="assets/images/student-corner/aimsa/aimsa-nvidia-student-network-recognition.webp"
              alt="AiMSA Recognised as NVIDIA Student Network"
              data-lightbox-src="assets/images/student-corner/aimsa/aimsa-nvidia-student-network-recognition.webp"
              data-lightbox-caption="AiMSA is now recognised as - NVIDIA Student Network">
            <figcaption>AiMSA is now recognised as - NVIDIA Student Network</figcaption>
          </figure>
        </section>

        <!-- Student Coordinators Accordions -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users-gear" aria-hidden="true"></i> AiMSA Student Coordinators (Batch-Wise)
            </h2>
          </div>

          <div class="accordion bos-accordion" id="aimsaCoordAccordion">

            <!-- 2026-2027 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="aimsaHeading26">
                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                  data-bs-target="#aimsaBody26" aria-expanded="true" aria-controls="aimsaBody26">
                  Student Coordinators 2026 - 2027
                </button>
              </h3>
              <div id="aimsaBody26" class="accordion-collapse collapse show" aria-labelledby="aimsaHeading26"
                data-bs-parent="#aimsaCoordAccordion">
                <div class="accordion-body">
                  <div class="row g-3 justify-content-center" id="aimsa-grid-26"></div>
                </div>
              </div>
            </div>

            <!-- 2025-2026 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="aimsaHeading25">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#aimsaBody25" aria-expanded="false" aria-controls="aimsaBody25">
                  Student Coordinators 2025 - 2026
                </button>
              </h3>
              <div id="aimsaBody25" class="accordion-collapse collapse" aria-labelledby="aimsaHeading25"
                data-bs-parent="#aimsaCoordAccordion">
                <div class="accordion-body">
                  <div class="row g-3 justify-content-center" id="aimsa-grid-25"></div>
                </div>
              </div>
            </div>

            <!-- 2024-2025 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="aimsaHeading24">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#aimsaBody24" aria-expanded="false" aria-controls="aimsaBody24">
                  Student Coordinators 2024 - 2025
                </button>
              </h3>
              <div id="aimsaBody24" class="accordion-collapse collapse" aria-labelledby="aimsaHeading24"
                data-bs-parent="#aimsaCoordAccordion">
                <div class="accordion-body">
                  <div class="row g-3 justify-content-center" id="aimsa-grid-24"></div>
                  <!-- Preserved commented card from source aimsa 2024-25:
                  <div class="flex flex-col">
                    <img class="rounded-lg h-250" src="assets/images/student-corner/aimsa/harshad-gholve.webp" width="250px" alt="Pallavi Dhade" />
                    <div class="text-center text-md font-semibold mt-2">
                      <p>Siddesh Pohare</p>
                      <p>Marketing and Publicity Head </p>
                    </div>
                  </div>
                  -->
                </div>
              </div>
            </div>

            <!-- 2022-2024 -->
            <div class="accordion-item">
              <h3 class="accordion-header" id="aimsaHeading22">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#aimsaBody22" aria-expanded="false" aria-controls="aimsaBody22">
                  Student Coordinators 2022 - 2024
                </button>
              </h3>
              <div id="aimsaBody22" class="accordion-collapse collapse" aria-labelledby="aimsaHeading22"
                data-bs-parent="#aimsaCoordAccordion">
                <div class="accordion-body">
                  <div class="row g-3 justify-content-center" id="aimsa-grid-22"></div>
                </div>
              </div>
            </div>

          </div>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>

  <script>
    (function () {
      const BASE = "assets/images/";
      const DATA = {
        "aimsa-grid-26": [
          ["Harshil Biyani", "President (AiMSA)", "student-corner/aimsa/team-2026/harshil-biyani-2026-27.webp"],
          ["Anushka Shinde", "Vice- President (AiMSA)", "student-corner/shared/student-groups/team-2026/anushka-shinde-2026-27.webp"],
          ["Shruti Jahagirdar", "Secretary", "student-corner/shared/student-groups/team-2026/shruti-jahagirdar-2026-27.webp"],
          ["Meet Shah", "Secretary", "student-corner/shared/student-groups/team-2026/meet-shah-2026-27.webp"],
          ["Rajan Garudkar", "Treasurer", "student-corner/aimsa/team-2026/rajan-garudkar-2026-27.webp"],
          ["Parth Bendre", "Events Head", "student-corner/shared/student-groups/team-2026/parth-bendre-2026-27.webp"],
          ["Pratham Bokefode", "Events Head", "student-corner/aimsa/team-2026/pratham-bokefode-2026-27.webp"],
          ["Soham Nangare", "Events Head", "student-corner/aimsa/team-2026/soham-nangare-2026-27.webp"],
          ["Sayee Shinde", "Events Head", "student-corner/aimsa/team-2026/sayee-shinde-2026-27.webp"],
          ["Sanika Gosavi", "Design Head", "student-corner/aimsa/team-2026/sanika-gosavi-2026-27.webp"],
          ["Bhumika Jadhav", "Design Head", "student-corner/aimsa/team-2026/bhumika-jadhav-2026-27.webp"],
          ["Anuska Misra", "Design Head", "student-corner/shared/student-groups/team-2026/anuska-misra-2026-27.webp"],
          ["Tanmayee Gaonkar", "Design Head", "student-corner/aimsa/team-2026/tanmayee-gaonkar-2026-27.webp"],
          ["Sharvari Sawarkar", "Design Head", "student-corner/aimsa/team-2026/sharvari-sawarkar-2026-27.webp"],
          ["Jatin Patil", "Technical Head", "student-corner/aimsa/team-2026/jatin-patil-2026-27.webp"],
          ["Ansh Dudhe", "Technical Head", "student-corner/aimsa/team-2026/ansh-dudhe-2026-27.webp"],
          ["Hari Chaudhari", "Technical Head", "student-corner/aimsa/team-2026/hari-chaudhari-2026-27.webp"],
          ["Krish Patel", "Technical Head", "student-corner/aimsa/team-2026/krish-patel-2026-27.webp"],
          ["Sarfaraz Khan", "Technical Head", "student-corner/aimsa/team-2026/sarfaraz-khan-2026-27.webp"],
          ["Hrishikesh Bhande", "Technical Head", "student-corner/aimsa/team-2026/hrishikesh-bhande-2026-27.webp"],
          ["Chirag Ferwani", "Technical Head", "student-corner/shared/student-groups/team-2026/chirag-ferwani-2026-27.webp"],
          ["Vrushabh Hirap", "Technical Head", "student-corner/shared/student-groups/team-2026/vrushabh-hirap-2026-27.webp"],
          ["Ved Dhapodkar", "Social Media Head", "student-corner/shared/student-groups/team-2026/ved-dhapodkar-2026-27.webp"],
          ["Prince Kushwaha", "Social Media Head", "student-corner/aimsa/team-2026/prince-kushwaha-2026-27.webp"],
          ["Bhumika Jadhav", "Social Media Head", "student-corner/aimsa/team-2026/bhumika-jadhav-2026-27.webp"],
          ["Ananya Goutam", "Social Media Head", "student-corner/aimsa/team-2026/ananya-goutam-2026-27.webp"],
          ["Anuska Misra", "Marketing & Sponsorship Head", "student-corner/shared/student-groups/team-2026/anuska-misra-2026-27.webp"],
          ["Rutuja Rajendra Pawar", "Marketing & Sponsorship Head", "student-corner/shared/student-groups/team-2026/rutuja-pawar-2026-27.webp"],
          ["Harshil Biyani", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2026/harshil-biyani-2026-27.webp"],
          ["Sayee Shinde", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2026/sayee-shinde-2026-27.webp"],
          ["Shamal Dighole", "Marketing & Sponsorship Head", "student-corner/shared/student-groups/team-2026/shamal-dighole-2026-27.webp"],
          ["Ved Dhapodkar", "Photography Head", "student-corner/shared/student-groups/team-2026/ved-dhapodkar-2026-27.webp"],
          ["Prince Kushwaha", "Photography Head", "student-corner/aimsa/team-2026/prince-kushwaha-2026-27.webp"]
        ],
        "aimsa-grid-25": [
          ["Ruturaj Pandharkar", "President (AiMSA)", "student-corner/aimsa/team-2025/ruturaj-pandharkar-2025-26.webp"],
          ["Shruti Mahadik", "Vice- President (AiMSA)", "student-corner/aimsa/team-2025/shruti-mahadik-2025-26.webp"],
          ["Prithviraj More", "President (GFG Campus Body-PCCOE)", "student-corner/shared/student-groups/team-2025/prithviraj-more-2025-26.webp"],
          ["Anuj Chandak", "Vice- President (GFG Campus Body- PCCOE)", "student-corner/shared/student-groups/team-2025/anuj-chandak-2025-26.webp"],
          ["Piyush Daspute", "President (INNS)", "student-corner/aimsa/team-2025/piyush-daspute-2025-26.webp"],
          ["Om Deshmukh", "Vice- President", "student-corner/aimsa/team-2025/om-deshmukh-2025-26.webp"],
          ["Piyush Patil", "President (AAAI)", "student-corner/aimsa/team-2025/piyush-patil-2025-26.webp"],
          ["Diksha Bhosale", "Vice- President (AAAI)", "student-corner/aimsa/team-2025/diksha-bhosale-2025-26.webp"],
          ["Vaidavi Naik", "Secretary", "student-corner/aimsa/team-2025/vaidavi-naik-2025-26.webp"],
          ["Piyush Daspute", "Secretary", "student-corner/aimsa/team-2025/piyush-daspute-2025-26.webp"],
          ["Abhishek Nikam", "Treasurer", "student-corner/aimsa/team-2025/abhishek-nikam-2025-26.webp"],
          ["Om Pangaonkar", "Treasurer", "student-corner/aimsa/team-2025/om-pangaonkar-2025-26.webp"],
          ["Parth Kathane", "Events Head", "student-corner/shared/student-groups/team-2025/parth-kathane-2025-26.webp"],
          ["Digvijay Bhadgale", "Events Head", "student-corner/shared/student-groups/team-2025/digvijay-bhadgale-2025-26.webp"],
          ["Om Deshmukh", "Events Head", "student-corner/aimsa/team-2025/om-deshmukh-2025-26.webp"],
          ["Harshal Raut", "Events Head", "student-corner/aimsa/team-2025/harshal-raut-2025-26.webp"],
          ["Shruti Jaggi", "Design Head", "student-corner/aimsa/team-2025/shruti-jaggi-2025-26.webp"],
          ["Kosada Bhat", "Design Head", "student-corner/aimsa/team-2025/kosada-bhat-2025-26.webp"],
          ["Diya Kote", "Design Head", "student-corner/aimsa/team-2025/diya-kote-2025-26.webp"],
          ["Adinna Thaware", "Design Head", "student-corner/shared/student-groups/team-2025/adinna-thaware-2025-26.webp"],
          ["Ketan Agrawal", "Technical Head", "student-corner/aimsa/team-2025/ketan-agrawal-2025-26.webp"],
          ["Trupti Sukale", "Technical Head", "student-corner/aimsa/team-2025/trupti-sukale-2025-26.webp"],
          ["Om Shirigiriwar", "Technical Head", "student-corner/aimsa/team-2025/om-shirigiriwar-2025-26.webp"],
          ["Prasad Pawar", "Technical Head", "student-corner/aimsa/team-2025/prasad-pawar-2025-26.webp"],
          ["Abhay Ingle", "Technical Head", "student-corner/aimsa/team-2025/abhay-ingle-2025-26.webp"],
          ["Ananya Rajankar", "Social Media Head", "student-corner/shared/student-groups/team-2025/ananya-rajankar-2025-26.webp"],
          ["Shreyas Bile", "Social Media Head", "student-corner/aimsa/team-2025/shreyas-bile-2025-26.webp"],
          ["Mitali Sonkamble", "Social Media Head", "student-corner/aimsa/team-2025/mitali-sonkamble-2025-26.webp"],
          ["Siddhika Pujari", "Marketing & Sponsorship Head", "student-corner/shared/student-groups/team-2025/siddhika-pujari-2025-26.webp"],
          ["Aditya More", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2025/aditya-more-2025-26.webp"],
          ["Harsh Mulimani", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2025/harsh-mulimani-2025-26.webp"],
          ["Yash Mulimani", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2025/yash-mulimani-2025-26.webp"],
          ["Piyush Patil", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2025/piyush-patil-2025-26.webp"],
          ["Diksha Bhosale", "Marketing & Sponsorship Head", "student-corner/aimsa/team-2025/diksha-bhosale-2025-26.webp"],
          ["Vinayak Pawara", "Photography Head", "student-corner/aimsa/team-2025/vinayak-pawara-2025-26.webp"],
          ["Tejas Shidam", "Photography Head", "student-corner/aimsa/team-2025/tejas-shidam-2025-26.webp"]
        ],
        "aimsa-grid-24": [
          ["Khelesh Patil", "President", "student-corner/shared/student-groups/team-2024/khelesh-patil-2024-25.webp"],
          ["Saniya Thigale", "Vice President", "student-corner/shared/student-groups/team-2024/saniya-thigale-2024-25.webp"],
          ["Soham Mhatre", "Secretary", "student-corner/shared/student-groups/team-2024/soham-mhatre-2024-25.webp"],
          ["Felina Mathew", "Secretary", "student-corner/shared/student-groups/team-2024/felina-mathew-2024-25.webp"],
          ["Tejas Ubale", "Treasurer", "student-corner/shared/student-groups/team-2024/tejas-ubale-2024-25.webp"],
          ["Namish Arora", "Treasurer", "student-corner/shared/student-groups/team-2024/namish-arora-2024-25.webp"],
          ["Harshal Mali", "Technical Head", "student-corner/shared/student-groups/team-2024/harshal-mali-2024-25.webp"],
          ["Atharva Kamtalwar", "Technical Head", "student-corner/shared/student-groups/team-2024/atharva-kamtalwar-2024-25.webp"],
          ["Rutuj Dhongade", "Technical Head", "student-corner/shared/student-groups/team-2024/rutuj-dhongade-2024-25.webp"],
          ["Anushka Patil", "Technical Head", "student-corner/shared/student-groups/team-2024/anushka-patil-2024-25.webp"],
          ["Pratham Mali", "Events Head", "student-corner/shared/student-groups/team-2024/pratham-mali-2024-25.webp"],
          ["Sagar Karatagi", "Events Head", "student-corner/aimsa/team-2024/sagar-karatagi-2024-25.webp"],
          ["Pragati Hinge", "Design head", "student-corner/shared/student-groups/team-2024/pragati-hinge-2024-25.webp"],
          ["Tejashree Chougule", "Design head", "student-corner/shared/student-groups/team-2024/tejashree-chougule-2024-25.webp"],
          ["Arya Singh", "Social Media Head", "student-corner/shared/student-groups/team-2024/arya-singh-2024-25.webp"],
          ["Harsh Vahal", "Social Media Head", "student-corner/shared/student-groups/team-2024/harsh-vahal-2024-25.webp"],
          ["Supriya Baride", "Social Media Head", "student-corner/shared/student-groups/team-2024/supriya-baride-2024-25.webp"],
          ["Swetank Raut", "Social Media and Photography Head", "student-corner/shared/student-groups/team-2024/swetank-raut-2024-25.webp"],
          ["Bhavesh Pagare", "Photography Head", "student-corner/shared/student-groups/team-2024/bhavesh-pagare-2024-25.webp"],
          ["Yukta Joshi", "Marketing and Publicity Head", "student-corner/shared/student-groups/team-2024/yukta-joshi-2024-25.webp"],
          ["Sushant Kabra", "Marketing and Publicity Head", "student-corner/shared/student-groups/team-2024/sushant-kabra-2024-25.webp"],
          ["Siddhesh Pohare", "Marketing and Publicity Head", "student-corner/shared/student-groups/team-2024/siddhesh-pohare-2024-25.webp"],
          ["Pranav Jagtap", "Marketing and Sponsorship Head", "student-corner/shared/student-groups/team-2024/pranav-jagtap-2024-25.webp"],
          ["Nishka Salunkhe", "Membership Chairperson", "student-corner/shared/student-groups/team-2024/nishka-salunkhe-2024-25.webp"],
          ["Parth Chitale", "Membership Chairperson", "student-corner/shared/student-groups/team-2024/parth-chitale-2024-25.webp"]
        ],
        "aimsa-grid-22": [
          ["Atharva Joshi", "President", "student-corner/aimsa/atharva-joshi.webp"],
          ["Parth Singhal", "Vice President", "student-corner/aimsa/parth-singhal.webp"],
          ["Lokesh kad", "Secretary", "student-corner/aimsa/lokesh-kad.webp"],
          ["Soham Narsale", "Secretary", "student-corner/aimsa/soham-narsale.webp"],
          ["Shubham Singh", "Treasurer", "student-corner/aimsa/shubham-singh.webp"],
          ["Vaibhav Gangurde", "Treasurer", "student-corner/aimsa/vaibhav-gangurde.webp"],
          ["Prathmesh Kolekar", "Web Master", "student-corner/aimsa/prathmesh-kolekar.webp"],
          ["Parth Halwane", "Web Master", "student-corner/aimsa/parth-halwane.webp"],
          ["Tushar Garad", "Design head", "student-corner/aimsa/tushar-garad.webp"],
          ["Om Bhavsar", "Design head", "student-corner/aimsa/om-bhavsar.webp"],
          ["Aarya Hire", "Marketing and Sponsorship Head", "student-corner/aimsa/aarya-hire.webp"],
          ["Jivan Karande", "Marketing and Sponsorship Head", "student-corner/aimsa/jivan-karande.webp"],
          ["Anurag Mishra", "Social Media Head", "student-corner/aimsa/anurag-mishra.webp"],
          ["Harshal Nikalje", "Social Media Head", "student-corner/aimsa/harshal-nikalje.webp"],
          ["Parth Chitale", "Managing Professional Body chairperson", "student-corner/aimsa/parth-chitale.webp"],
          ["Tushar Mahajan", "Photography Head", "student-corner/aimsa/tushar-mahajan.webp"],
          ["Anurag Karpe", "Photography Head", "student-corner/aimsa/anurag-karpe.webp"],
          ["Harshad Gholve", "Photography Head", "student-corner/aimsa/harshad-gholve.webp"]
        ]
      };
      Object.entries(DATA).forEach(([id, items]) => {
        const container = document.getElementById(id);
        if (!container) return;
        container.innerHTML = items.map(([name, role, img]) => `
          <div class="col-lg-3 col-md-4 col-sm-6">
            <article class="faculty-card profile-card text-center h-100">
              <div class="profile-photo-wrap">
                <img class="profile-photo" src="${BASE}${img}" alt="${name}">
              </div>
              <h4 class="faculty-card-name">${name}</h4>
              <p class="faculty-card-desig mb-0">${role}</p>
            </article>
          </div>
        `).join("");
      });
    })();
  </script>
</body>

</html>
