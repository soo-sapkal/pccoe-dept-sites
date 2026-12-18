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

      <article class="col-lg-9 col-md-8 page-article">

        <!-- About AiMSA -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-robot" aria-hidden="true"></i> AiMSA (Artificial Intelligence and Machine learning Students Association)
            </h2>
            <span class="content-card-badge">Since Dec 2022</span>
          </div>

          <div class="row g-4 align-items-center mb-4">
            <div class="col-lg-8 order-2 order-lg-1">
              <p class="mb-0" style="text-align: justify;">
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
                <img src="assets/images/aimsa-logo.png" alt="AiMSA Logo"
                  class="img-fluid rounded-3 border p-2 bg-white" style="max-height: 220px;">
              </a>
            </div>
          </div>

          <div class="row g-3 justify-content-center">
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/pallavi-v-dhade.webp" alt="Prof Pallavi Dhade">
                </div>
                <h3 class="faculty-card-name">Prof Pallavi Dhade</h3>
                <p class="faculty-card-desig mb-0">Faculty Coordinator</p>
              </article>
            </div>
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/AIMSA-26/harshil-biyani-2026-27.webp" alt="Harshil Biyani">
                </div>
                <h3 class="faculty-card-name">Harshil Biyani</h3>
                <p class="faculty-card-desig mb-0">President (AiMSA)</p>
              </article>
            </div>
            <div class="col-md-4 col-sm-6">
              <article class="faculty-card profile-card text-center h-100">
                <div class="profile-photo-wrap">
                  <img class="profile-photo" src="assets/images/AIMSA-26/anushka-shinde-2026-27.webp" alt="Anushka Shinde">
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
            <span class="content-card-badge">Recognition</span>
          </div>

          <figure class="aiml-gallery-card mx-auto" style="max-width: 780px;">
            <img src="assets/images/AiMSA/aimsa-nvidia-student-network-recognition.jpg"
              alt="AiMSA Recognised as NVIDIA Student Network"
              data-lightbox-src="assets/images/AiMSA/aimsa-nvidia-student-network-recognition.jpg"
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
            <span class="content-card-badge">4 Batches</span>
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
                    <img class="rounded-lg" src="assets/images/AiMSA/harshad-gholve.webp" width="250px" alt="Pallavi Dhade" style="height: 250px;" />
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
          ["Harshil Biyani", "President (AiMSA)", "AIMSA-26/harshil-biyani-2026-27.webp"],
          ["Anushka Shinde", "Vice- President (AiMSA)", "AIMSA-26/anushka-shinde-2026-27.webp"],
          ["Shruti Jahagirdar", "Secretary", "AIMSA-26/shruti-jahagirdar-2026-27.webp"],
          ["Meet Shah", "Secretary", "AIMSA-26/meet-shah-2026-27.webp"],
          ["Rajan Garudkar", "Treasurer", "AIMSA-26/rajan-garudkar-2026-27.webp"],
          ["Parth Bendre", "Events Head", "AIMSA-26/parth-bendre-2026-27.webp"],
          ["Pratham Bokefode", "Events Head", "AIMSA-26/pratham-bokefode-2026-27.webp"],
          ["Soham Nangare", "Events Head", "AIMSA-26/soham-nangare-2026-27.webp"],
          ["Sayee Shinde", "Events Head", "AIMSA-26/sayee-shinde-2026-27.webp"],
          ["Sanika Gosavi", "Design Head", "AIMSA-26/sanika-gosavi-2026-27.webp"],
          ["Bhumika Jadhav", "Design Head", "AIMSA-26/bhumika-jadhav-2026-27.webp"],
          ["Anuska Misra", "Design Head", "AIMSA-26/anuska-misra-2026-27.webp"],
          ["Tanmayee Gaonkar", "Design Head", "AIMSA-26/tanmayee-gaonkar-2026-27.webp"],
          ["Sharvari Sawarkar", "Design Head", "AIMSA-26/sharvari-sawarkar-2026-27.webp"],
          ["Jatin Patil", "Technical Head", "AIMSA-26/jatin-patil-2026-27.webp"],
          ["Ansh Dudhe", "Technical Head", "AIMSA-26/ansh-dudhe-2026-27.webp"],
          ["Hari Chaudhari", "Technical Head", "AIMSA-26/hari-chaudhari-2026-27.webp"],
          ["Krish Patel", "Technical Head", "AIMSA-26/krish-patel-2026-27.webp"],
          ["Sarfaraz Khan", "Technical Head", "AIMSA-26/sarfaraz-khan-2026-27.webp"],
          ["Hrishikesh Bhande", "Technical Head", "AIMSA-26/hrishikesh-bhande-2026-27.webp"],
          ["Chirag Ferwani", "Technical Head", "AIMSA-26/chirag-ferwani-2026-27.webp"],
          ["Vrushabh Hirap", "Technical Head", "AIMSA-26/vrushabh-hirap-2026-27.webp"],
          ["Ved Dhapodkar", "Social Media Head", "AIMSA-26/ved-dhapodkar-2026-27.webp"],
          ["Prince Kushwaha", "Social Media Head", "AIMSA-26/prince-kushwaha-2026-27.webp"],
          ["Bhumika Jadhav", "Social Media Head", "AIMSA-26/bhumika-jadhav-2026-27.webp"],
          ["Ananya Goutam", "Social Media Head", "AIMSA-26/ananya-goutam-2026-27.webp"],
          ["Anuska Misra", "Marketing & Sponsorship Head", "AIMSA-26/anuska-misra-2026-27.webp"],
          ["Rutuja Rajendra Pawar", "Marketing & Sponsorship Head", "AIMSA-26/rutuja-pawar-2026-27.webp"],
          ["Harshil Biyani", "Marketing & Sponsorship Head", "AIMSA-26/harshil-biyani-2026-27.webp"],
          ["Sayee Shinde", "Marketing & Sponsorship Head", "AIMSA-26/sayee-shinde-2026-27.webp"],
          ["Shamal Dighole", "Marketing & Sponsorship Head", "AIMSA-26/shamal-dighole-2026-27.webp"],
          ["Ved Dhapodkar", "Photography Head", "AIMSA-26/ved-dhapodkar-2026-27.webp"],
          ["Prince Kushwaha", "Photography Head", "AIMSA-26/prince-kushwaha-2026-27.webp"]
        ],
        "aimsa-grid-25": [
          ["Ruturaj Pandharkar", "President (AiMSA)", "AIMSA-25/ruturaj-pandharkar-2025-26.webp"],
          ["Shruti Mahadik", "Vice- President (AiMSA)", "AIMSA-25/shruti-mahadik-2025-26.webp"],
          ["Prithviraj More", "President (GFG Campus Body-PCCOE)", "AIMSA-25/prithviraj-more-2025-26.webp"],
          ["Anuj Chandak", "Vice- President (GFG Campus Body- PCCOE)", "AIMSA-25/anuj-chandak-2025-26.webp"],
          ["Piyush Daspute", "President (INNS)", "AIMSA-25/piyush-daspute-2025-26.webp"],
          ["Om Deshmukh", "Vice- President", "AIMSA-25/om-deshmukh-2025-26.webp"],
          ["Piyush Patil", "President (AAAI)", "AIMSA-25/piyush-patil-2025-26.webp"],
          ["Diksha Bhosale", "Vice- President (AAAI)", "AIMSA-25/diksha-bhosale-2025-26.webp"],
          ["Vaidavi Naik", "Secretary", "AIMSA-25/vaidavi-naik-2025-26.webp"],
          ["Piyush Daspute", "Secretary", "AIMSA-25/piyush-daspute-2025-26.webp"],
          ["Abhishek Nikam", "Treasurer", "AIMSA-25/abhishek-nikam-2025-26.webp"],
          ["Om Pangaonkar", "Treasurer", "AIMSA-25/om-pangaonkar-2025-26.webp"],
          ["Parth Kathane", "Events Head", "AIMSA-25/parth-kathane-2025-26.webp"],
          ["Digvijay Bhadgale", "Events Head", "AIMSA-25/digvijay-bhadgale-2025-26.webp"],
          ["Om Deshmukh", "Events Head", "AIMSA-25/om-deshmukh-2025-26.webp"],
          ["Harshal Raut", "Events Head", "AIMSA-25/harshal-raut-2025-26.webp"],
          ["Shruti Jaggi", "Design Head", "AIMSA-25/shruti-jaggi-2025-26.webp"],
          ["Kosada Bhat", "Design Head", "AIMSA-25/kosada-bhat-2025-26.webp"],
          ["Diya Kote", "Design Head", "AIMSA-25/diya-kote-2025-26.webp"],
          ["Adinna Thaware", "Design Head", "AIMSA-25/adinna-thaware-2025-26.webp"],
          ["Ketan Agrawal", "Technical Head", "AIMSA-25/ketan-agrawal-2025-26.webp"],
          ["Trupti Sukale", "Technical Head", "AIMSA-25/trupti-sukale-2025-26.webp"],
          ["Om Shirigiriwar", "Technical Head", "AIMSA-25/om-shirigiriwar-2025-26.webp"],
          ["Prasad Pawar", "Technical Head", "AIMSA-25/prasad-pawar-2025-26.webp"],
          ["Abhay Ingle", "Technical Head", "AIMSA-25/abhay-ingle-2025-26.webp"],
          ["Ananya Rajankar", "Social Media Head", "AIMSA-25/ananya-rajankar-2025-26.webp"],
          ["Shreyas Bile", "Social Media Head", "AIMSA-25/shreyas-bile-2025-26.webp"],
          ["Mitali Sonkamble", "Social Media Head", "AIMSA-25/mitali-sonkamble-2025-26.webp"],
          ["Siddhika Pujari", "Marketing & Sponsorship Head", "AIMSA-25/siddhika-pujari-2025-26.webp"],
          ["Aditya More", "Marketing & Sponsorship Head", "AIMSA-25/aditya-more-2025-26.webp"],
          ["Harsh Mulimani", "Marketing & Sponsorship Head", "AIMSA-25/harsh-mulimani-2025-26.webp"],
          ["Yash Mulimani", "Marketing & Sponsorship Head", "AIMSA-25/yash-mulimani-2025-26.webp"],
          ["Piyush Patil", "Marketing & Sponsorship Head", "AIMSA-25/piyush-patil-2025-26.webp"],
          ["Diksha Bhosale", "Marketing & Sponsorship Head", "AIMSA-25/diksha-bhosale-2025-26.webp"],
          ["Vinayak Pawara", "Photography Head", "AIMSA-25/vinayak-pawara-2025-26.webp"],
          ["Tejas Shidam", "Photography Head", "AIMSA-25/tejas-shidam-2025-26.webp"]
        ],
        "aimsa-grid-24": [
          ["Khelesh Patil", "President", "AIMSA-24/khelesh-patil-2024-25.webp"],
          ["Saniya Thigale", "Vice President", "AIMSA-24/saniya-thigale-2024-25.webp"],
          ["Soham Mhatre", "Secretary", "AIMSA-24/soham-mhatre-2024-25.webp"],
          ["Felina Mathew", "Secretary", "AIMSA-24/felina-mathew-2024-25.webp"],
          ["Tejas Ubale", "Treasurer", "AIMSA-24/tejas-ubale-2024-25.webp"],
          ["Namish Arora", "Treasurer", "AIMSA-24/namish-arora-2024-25.webp"],
          ["Harshal Mali", "Technical Head", "AIMSA-24/harshal-mali-2024-25.webp"],
          ["Atharva Kamtalwar", "Technical Head", "AIMSA-24/atharva-kamtalwar-2024-25.webp"],
          ["Rutuj Dhongade", "Technical Head", "AIMSA-24/rutuj-dhongade-2024-25.webp"],
          ["Anushka Patil", "Technical Head", "AIMSA-24/anushka-patil-2024-25.webp"],
          ["Pratham Mali", "Events Head", "AIMSA-24/pratham-mali-2024-25.webp"],
          ["Sagar Karatagi", "Events Head", "AIMSA-24/sagar-karatagi-2024-25.webp"],
          ["Pragati Hinge", "Design head", "AIMSA-24/pragati-hinge-2024-25.webp"],
          ["Tejashree Chougule", "Design head", "AIMSA-24/tejashree-chougule-2024-25.webp"],
          ["Arya Singh", "Social Media Head", "AIMSA-24/arya-singh-2024-25.webp"],
          ["Harsh Vahal", "Social Media Head", "AIMSA-24/harsh-vahal-2024-25.webp"],
          ["Supriya Baride", "Social Media Head", "AIMSA-24/supriya-baride-2024-25.webp"],
          ["Swetank Raut", "Social Media and Photography Head", "AIMSA-24/swetank-raut-2024-25.webp"],
          ["Bhavesh Pagare", "Photography Head", "AIMSA-24/bhavesh-pagare-2024-25.webp"],
          ["Yukta Joshi", "Marketing and Publicity Head", "AIMSA-24/yukta-joshi-2024-25.webp"],
          ["Sushant Kabra", "Marketing and Publicity Head", "AIMSA-24/sushant-kabra-2024-25.webp"],
          ["Siddhesh Pohare", "Marketing and Publicity Head", "AIMSA-24/siddhesh-pohare-2024-25.webp"],
          ["Pranav Jagtap", "Marketing and Sponsorship Head", "AIMSA-24/pranav-jagtap-2024-25.webp"],
          ["Nishka Salunkhe", "Membership Chairperson", "AIMSA-24/nishka-salunkhe-2024-25.webp"],
          ["Parth Chitale", "Membership Chairperson", "AIMSA-24/parth-chitale-2024-25.webp"]
        ],
        "aimsa-grid-22": [
          ["Atharva Joshi", "President", "atharva-joshi.webp"],
          ["Parth Singhal", "Vice President", "parth-singhal.webp"],
          ["Lokesh kad", "Secretary", "lokesh-kad.webp"],
          ["Soham Narsale", "Secretary", "soham-narsale.webp"],
          ["Shubham Singh", "Treasurer", "shubham-singh.webp"],
          ["Vaibhav Gangurde", "Treasurer", "vaibhav-gangurde.webp"],
          ["Prathmesh Kolekar", "Web Master", "prathmesh-kolekar.webp"],
          ["Parth Halwane", "Web Master", "parth-halwane.webp"],
          ["Tushar Garad", "Design head", "tushar-garad.webp"],
          ["Om Bhavsar", "Design head", "om-bhavsar.webp"],
          ["Aarya Hire", "Marketing and Sponsorship Head", "aarya-hire.webp"],
          ["Jivan Karande", "Marketing and Sponsorship Head", "jivan-karande.webp"],
          ["Anurag Mishra", "Social Media Head", "anurag-mishra.webp"],
          ["Harshal Nikalje", "Social Media Head", "harshal-nikalje.webp"],
          ["Parth Chitale", "Managing Professional Body chairperson", "parth-chitale.webp"],
          ["Tushar Mahajan", "Photography Head", "AiMSA/tushar-mahajan.webp"],
          ["Anurag Karpe", "Photography Head", "AiMSA/anurag-karpe.webp"],
          ["Harshad Gholve", "Photography Head", "AiMSA/harshad-gholve.webp"]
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
