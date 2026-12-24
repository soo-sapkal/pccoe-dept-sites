<?php
$pageTitle = 'Board of Studies - CSE AI&ML Department | PCCOE Pune';
$pageDescription = 'Explore the Board of Studies (BoS) for PCCOE\'s CSE (AI & ML) department. Discover committee members from academia and industry shaping our AI & ML curriculum.';
$pageKeywords = 'Board of Studies, BoS CSE AIML, PCCOE Pune, AI ML curriculum, academic governance, industry experts, research representatives, minutes of meeting';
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
        <span>About us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Board of Studies</span>
      </nav>
      <h1 class="page-title">Board of Studies (BoS)</h1>
      <p class="page-subtitle">
        Academic governance committee from PCCOE, SPPU, premier universities, industry &amp; research organizations shaping the CSE (AI &amp; ML) curriculum.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- 1. BOARD OF STUDIES MEMBERS -->
        <section class="content-card" id="bos-members">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-users" aria-hidden="true"></i> BOARD OF STUDIES
            </h2>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group aiml-table-search">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" id="bosSearchInput" class="form-control border-start-0 ps-0"
                placeholder="Search BoS member by name, role, or organization..." aria-label="Search BoS members">
            </div>
            <span class="table-count-pill" id="bosCountBadge">Showing <span class="text-primary fw-bold">22</span> of 22 Members</span>
          </div>

          <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3" id="bosCardsGrid">

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/anuradha-thakare.webp" alt="Prof. Dr. Anuradha Thakare" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Dr. Anuradha Thakare</h3>
                <span class="aiml-year-badge mb-2">BoS Chairman</span>
                <p class="faculty-card-desig">Professor &amp; Head, CSE(AI&amp;ML), PCCOE Pune.</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/parikshit-mahalle.webp" alt="Prof. Dr. Parikshit Mahalle" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Dr. Parikshit Mahalle</h3>
                <span class="aiml-year-badge mb-2">BoS Member - VC Nominee</span>
                <p class="faculty-card-desig">Professor &amp; Dean(R&amp;D), Vishwakarma Institute of Information Technology, Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/jibi-abraham.webp" alt="Prof. Dr. Jibi Abraham" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Dr. Jibi Abraham</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Academia</span>
                <p class="faculty-card-desig">Professor, Department of Computer IT COEP Technological University, Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/mangesh-bedekar.webp" alt="Prof. Dr. Mangesh Bedekar" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Dr. Mangesh Bedekar</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Academia</span>
                <p class="faculty-card-desig">Professor &amp; Dean School of CS&amp;E MIT-WPU, Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/avinash-jadhav.webp" alt="Mr. Avinash Jadhav" loading="lazy"></div>
                <h3 class="faculty-card-name">Mr. Avinash Jadhav</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Alumnus</span>
                <p class="faculty-card-desig">Founder &amp; Director Mindlabz Software Solutions Pvt. Ltd.</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/ajay-deshpande.webp" alt="Mr. Ajay Deshpande" loading="lazy"></div>
                <h3 class="faculty-card-name">Mr. Ajay Deshpande</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Industry</span>
                <p class="faculty-card-desig">Senior Director, Icertis Solutions, Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/hemant-selmokar.webp" alt="Mr. Hemant Selmokar" loading="lazy"></div>
                <h3 class="faculty-card-name">Mr. Hemant Selmokar</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Industry</span>
                <p class="faculty-card-desig">Group Project Manager Infosys, Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/manisha-mantri.webp" alt="Dr. Manisha Mantri" loading="lazy"></div>
                <h3 class="faculty-card-name">Dr. Manisha Mantri</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Research</span>
                <p class="faculty-card-desig">Joint Director, CDAC, Pune &mdash; Project Director &amp; Investigator of National Resource Centre for EHR Standards</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/sachin-pawar.webp" alt="Mr. Sachin Pawar" loading="lazy"></div>
                <h3 class="faculty-card-name">Mr. Sachin Pawar</h3>
                <span class="aiml-year-badge mb-2">BoS Member - Research</span>
                <p class="faculty-card-desig">Scientist, TCS Research, Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/sonal-gore.webp" alt="Dr. Sonal Gore" loading="lazy"></div>
                <h3 class="faculty-card-name">Dr. Sonal Gore</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Associate Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/j-s-kulkarni.webp" alt="Dr. J. S. Kulkarni" loading="lazy"></div>
                <h3 class="faculty-card-name">Dr. J. S. Kulkarni</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Associate Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/shailaja-pede-board-of-studies.webp" alt="Prof. Shailaja Pede" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Shailaja Pede</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/pallavi-dhade-board-of-studies.webp" alt="Prof. Pallavi Dhade" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Pallavi Dhade</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/BOS/santwana-gudadhe-board-of-studies.webp" alt="Prof. Santwana Gudadhe" loading="lazy"></div>
                <h3 class="faculty-card-name">Prof. Santwana Gudadhe</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/puja-pohakar.webp" alt="Mrs Puja Pohakar" loading="lazy"></div>
                <h3 class="faculty-card-name">Mrs Puja Pohakar</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/rajesh-lomte.webp" alt="Mr. Rajesh Lomte" loading="lazy"></div>
                <h3 class="faculty-card-name">Mr. Rajesh Lomte</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/suvarna-bhatsangave.webp" alt="Mrs. Suvarna Bhatsangave" loading="lazy"></div>
                <h3 class="faculty-card-name">Mrs. Suvarna Bhatsangave</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/pranita-s-chaudhary.webp" alt="Ms. Pranita S. Chaudhary" loading="lazy"></div>
                <h3 class="faculty-card-name">Ms. Pranita S. Chaudhary</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/ashwini-deshpande.webp" alt="Mrs. Ashwini Deshpande" loading="lazy"></div>
                <h3 class="faculty-card-name">Mrs. Ashwini Deshpande</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/pradnya-g-narkhede.webp" alt="Mrs. Pradnya G. Narkhede" loading="lazy"></div>
                <h3 class="faculty-card-name">Mrs. Pradnya G. Narkhede</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/madhuri-pagale.webp" alt="Dr. Madhuri Pagale" loading="lazy"></div>
                <h3 class="faculty-card-name">Dr. Madhuri Pagale</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

            <div class="col bos-member-card-item">
              <article class="faculty-card profile-card h-100 text-center">
                <div class="profile-photo-wrap"><img class="profile-photo" src="assets/images/faculty/sarika-milind-bartakke.webp" alt="Mrs. Sarika Milind Bartakke" loading="lazy"></div>
                <h3 class="faculty-card-name">Mrs. Sarika Milind Bartakke</h3>
                <span class="aiml-year-badge mb-2">BoS Member &amp; Subject Head</span>
                <p class="faculty-card-desig">Assistant Professor CSE(AI&amp;ML), PCCOE Pune</p>
              </article>
            </div>

          </div>

          <p id="bosEmptyMsg" class="text-center text-muted py-4 mb-0" style="display: none;">No matching BoS members found.</p>

          <!-- Preserved commented-out BoS Members from source BOS:
          - Prof. Dr. Yogesh Deshpande (BoS Member - Academia, VU Digital, Vishwakarma University, Pune) - https://aiml.pccoepune.com/assets/images/BOS/yogesh-deshpande.jpg
          - Prof. Dr. Sudhir Dhage (BoS Member - Academia, Sardar Patel Institute of Technology, Mumbai) - https://aiml.pccoepune.com/assets/images/BOS/sudhir-dhage.jpg
          - Prof. Dr. Sandhya Arora (BoS Member - Academia, Cummins College of Engineering for Women, Pune) - https://aiml.pccoepune.com/assets/images/BOS/sandhya-arora.jpg
          - Dr. Yogesh Kulkarni (BoS Member - Industry, Principal Architect CTO Office Icertis, GDE ML) - https://aiml.pccoepune.com/assets/images/BOS/yogesh-kulkarni.jpg
          - Mr. Ambrish Dantrey (BoS Member - Industry & Research, Senior Manager, System Software at NVIDIA) - https://aiml.pccoepune.com/assets/images/BOS/ambrish-dantrey.jpg
          - Mr. Shyam Deshmukh (BoS Member - Industry & Alumnus, Tech Lead QA Engineer, NICE, Pune) - https://aiml.pccoepune.com/assets/images/BOS/shyam-deshmukh.jpg
          -->
        </section>

        <!-- 2. MINUTES OF MEETING -->
        <section class="content-card" id="bos-mom">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Minutes Of Meeting
            </h2>
            <span class="content-card-badge">Official Documents</span>
          </div>

          <div class="pdf-download-grid">
            <a class="pdf-card" target="_blank" rel="noopener noreferrer" href="assets/docs/BOS/BoS-MoM-AI%26ML-26-may-2025.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Minutes of Meeting (Dt. 26 May 2025)</span>
                  <span class="pdf-meta">Official BoS MoM PDF</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>

            <a class="pdf-card" target="_blank" rel="noopener noreferrer" href="assets/docs/BOS/BoS-MoM-AI%26ML-30-novenber-2024.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Minutes of Meeting (Dt. 30 November 2024)</span>
                  <span class="pdf-meta">Official BoS MoM PDF</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>

            <a class="pdf-card" target="_blank" rel="noopener noreferrer" href="assets/docs/BOS/BoS-MoM-AI%26ML-7-may-2024.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Minutes of Meeting (Dt. 7 May 2024)</span>
                  <span class="pdf-meta">Official BoS MoM PDF</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>

            <a class="pdf-card" target="_blank" rel="noopener noreferrer" href="assets/docs/BOS/BoS-MoM-AI%26ML-23-may-2023.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Minutes of Meeting (Dt. 23 May 2023)</span>
                  <span class="pdf-meta">Official BoS MoM PDF</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>

            <a class="pdf-card" target="_blank" rel="noopener noreferrer" href="assets/docs/BOS/BoS-MoM-AI%26ML%20%281%29.pdf">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">Minutes of Meeting (Dt. 14 June 2022)</span>
                  <span class="pdf-meta">Official BoS MoM PDF</span>
                </div>
              </div>
              <span class="pdf-download-btn" aria-label="Open PDF"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>
          </div>

          <!-- Preserved commented-out MoM PDFs from source BOS:
          - https://aiml.pccoepune.com/assets/docs/BOS/_MoM_BoS_3_23rd_May_23.docx%20(3).pdf (Minutes of Meeting Dt. 23 May 2023)
          - https://aiml.pccoepune.com/assets/docs/BOS/MoM_BoS2_7thFeb.docx%20(1).pdf (Minutes of Meeting Dt. 7 Feb 2023)
          - https://aiml.pccoepune.com/assets/docs/BOS/BoS-MoM-AI&ML%20(1).pdf (Minutes of Meeting Dt. 14 June 2022)
          -->
        </section>

        <!-- Preserved commented-out 31-row legacy BoS table from source BOS:
        1. Prof. Dr. K. Rajeswari (Chairman, Ex-officio) | 2. Prof. Dr. S. D. Thepade | 3. Prof. Dr. Swati Shinde | 4. Prof. Dr. A. D. Thakare |
        5. Prof. G. B. Sambare | 6. Dr. Reena Kharat | 7. Dr. Rachana Patil | 8. Dr. Neelam Upasani | 9. Mrs. Sonal Gore | 10. Mr. Rahul Patil |
        11. Mrs. B. Mahalaxmi | 12. Mrs. Sushma Vispute | 13. Mrs. Archana Kadam | 14. Ms. Shailaja Pede | 15. Mr. Anand Birajdar | 16. Mrs. Deepa Abin |
        17. Ms. Anagha Chaudhari | 18. Mrs. Priya Surana | 19. Mrs. Harshada Mhaske | 20. Mrs. Pallavi Dhade | 21. Mr. Atul Pawar |
        22. Prof. Dr. Sunita Jahirabadkar (VC-SPPU) | 23. Dr Madhavi Pradhan (VC-SPPU) | 24. Dr. Venkateswasaran (Industry) |
        25. Prof. Dr Ketan Kotecha (Academic Council) | 26. Prof. Dr. Deepak Sharma (Academic Council) | 27. Prof. Dr. Sunil Mane (Invitee) |
        28. Dr. Aniruddha Joshi (Invitee) | 29. Mr. Lokesh Katore (Alumnus) | 30. Dr. Aamod Sane (Invitee) | 31. Dr. Abhijat Vichare (Invitee).
        -->

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.PCCOE_UI) {
        window.PCCOE_UI.bindSearchFilter({
          inputSelector: '#bosSearchInput',
          itemSelector: '.bos-member-card-item',
          emptySelector: '#bosEmptyMsg',
          countSelector: '#bosCountBadge',
          totalLabel: 'Members'
        });
      }
    });
  </script>
</body>

</html>
