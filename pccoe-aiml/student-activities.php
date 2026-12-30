<?php
$pageTitle = 'Student Activities & Events - CSE AI & ML Department | PCCOE';
$pageDescription = 'Explore vibrant student activities, technical events, workshops & flagship ARTIMAS festival at PCCOE\'s AI & ML Department. Join AiMSA & GFG chapters today!';
$pageKeywords = 'student activities, ARTIMAS, AiMSA, GeeksforGeeks chapter, technical events, workshops, hackathons, AI ML events, PCCOE';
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
        <span class="breadcrumb-current">Student Activities</span>
      </nav>
      <h1 class="page-title">Student Activities &amp; Events</h1>
      <p class="page-subtitle">
        Technical workshops, ARTIMAS flagship symposiums, Higher Studies guidance, Life Skills, NSS, and cultural celebrations.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- EVENTS GALLERY Carousel -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-images" aria-hidden="true"></i> EVENTS GALLERY
            </h2>
          </div>

          <div id="eventsGalleryCarousel" class="carousel slide fdp-carousel" data-bs-ride="carousel"
            aria-label="Events Gallery Carousel">
            <div class="carousel-inner" id="eventsGalleryInner"></div>
            <button class="carousel-control-prev" type="button" data-bs-target="#eventsGalleryCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#eventsGalleryCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </section>

        <!-- Recent Event - ARTIMAS 2024 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-star" aria-hidden="true"></i> Recent Event - ARTIMAS 2024
            </h2>
          </div>

          <div class="row g-4 align-items-center">
            <div class="col-lg-7">
              <p class="mb-3 text-justify">
                The students’ association of CSE (AI &amp; ML) Department - <b>PCCOE’s AiMSA</b>
                along with <b>PCCOE’s GFG Pccoe Student Chapter</b> had organized
                a flagship event <b>“ARTIMAS 2024”</b> from <b>22nd February to 24th February
                2024</b>. It is an annual technical event with various activities. It help students to enhance
                their technical and non-technical skills.
              </p>
              <p class="fw-semibold mb-2">The Events of ARTIMAS 2024 were:</p>
              <ol class="mb-3 ps-3">
                <li>HackMatrix (Hackathon).</li>
                <li>Neurodrain (Quiz).</li>
                <li>Adrenaline Rush (VR Gaming)</li>
                <li>Among Us (in Real Life)</li>
                <li>Houdini Heist (Escape the Room).</li>
                <li>Pixel Perfect (Photography Contest).</li>
              </ol>
              <span class="aiml-year-badge"><i class="fa-solid fa-users"></i> Total number of Registrations - 1800+</span>
            </div>
            <div class="col-lg-5 text-center">
              <!-- Preserved commented poster from source stud-activities:
              <img src="assets/images/unused-images/AiMSA/ARTIMAS%202024/POSTERMAIN.webp" width="300px" alt="ARTIMAS">
              -->
              <div class="ratio ratio-16x9 rounded-3 overflow-hidden border bg-dark">
                <video class="w-100 h-100 object-fit-contain" controls muted playsinline>
                  <source src="https://aiml.pccoepune.com/assets/images/AiMSA/ARTIMAS%202024/trailer.mkv" type="video/mp4">
                </video>
              </div>
            </div>
          </div>
        </section>

        <!-- Student Activities by Academic Year -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> Student Activities
            </h2>
          </div>

          <!-- AY 2025-26 -->
          <div class="mb-4">
            <h3 class="h5 fw-bold text-center mb-3 text-navy-dark">Academic Year 2025 - 26</h3>
            <div class="bg-navy-wash border border-start border-4 border-warning rounded-3 p-3 mb-3 small lh-lg d-flex flex-wrap align-items-center justify-content-between gap-2">
              <span class="fw-bold">SDW Activities 2025-26 :</span>
              <a class="pccoe-pill-pdf pdf-pill-btn" href="assets/pdf/student-corner/student-activities/sdw-activities-2025-26.pdf" target="_blank" rel="noopener">
                <i class="fa-solid fa-file-pdf"></i> Click Here
              </a>
            </div>
          </div>

          <!-- AY 2024-25 -->
          <div class="mb-4">
            <h3 class="h5 fw-bold text-center mb-3 text-navy-dark">Academic Year 2024 - 25</h3>
            <div class="accordion bos-accordion" id="actAy2425Accordion"></div>
          </div>

          <!-- AY 2023-24 -->
          <div class="mb-4">
            <h3 class="h5 fw-bold text-center mb-3 text-navy-dark">Academic Year 2023 - 24</h3>
            <div class="accordion bos-accordion" id="actAy2324Accordion"></div>
          </div>

          <!-- AY 2022-23 -->
          <div>
            <h3 class="h5 fw-bold text-center mb-3 text-navy-dark">Academic Year 2022 - 23</h3>
            <div class="accordion bos-accordion" id="actAy2223Accordion"></div>
          </div>

        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>

  <script>
    (function () {
      const BASE = "";

      const GALLERY_SLIDES = [
        "assets/images/student-corner/student-activities/artimas-neurodrain-round-1-2024.webp",
        "assets/images/student-corner/student-activities/artimas-houdini-heist-round-2-2024.webp",
        "assets/images/student-corner/student-activities/artimas-hack-matrix-2024-highlight.webp",
        "assets/images/student-corner/student-activities/artimas-inauguration-2024.webp",
        "assets/images/student-corner/shared/student-groups/artimas-sandeep-jain-2024-01.webp",
        "assets/images/student-corner/student-activities/artimas-highlights-01.webp",
        "assets/images/student-corner/student-activities/artimas-highlights-02.webp",
        "assets/images/student-corner/student-activities/artimas-highlights-03.webp",
        "assets/images/student-corner/student-activities/artimas-highlights-04.webp",
        "assets/images/student-corner/student-activities/build-your-own-website/website-workshop-highlight-2023.webp",
        "assets/images/student-corner/student-activities/tree-plantation/tree-plantation-highlight-2023.webp",
        "assets/images/student-corner/student-activities/student-activities-highlight-01.webp",
        "assets/images/student-corner/student-activities/python-data-science-highlight-2022.webp",
        "assets/images/student-corner/student-activities/student-activities-highlight-2023.webp",
        "assets/images/student-corner/student-activities/healthcare-ai-highlight-2022.webp"
      ];

      const galleryInner = document.getElementById("eventsGalleryInner");
      if (galleryInner) {
        galleryInner.innerHTML = GALLERY_SLIDES.map((p, idx) => `
          <div class="carousel-item${idx === 0 ? " active" : ""}">
            <img src="${BASE}${p}" class="d-block w-100" alt="Student Activity Highlight ${idx + 1}"
              data-lightbox-src="${BASE}${p}"
              data-lightbox-caption="Student Activities &amp; ARTIMAS Gallery - Photo ${idx + 1}">
          </div>
        `).join("");
      }

      function renderGallery(imgs, caption) {
        if (!imgs || !imgs.length) return "";
        return `<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-3">` + imgs.map((p, i) => `
          <div class="col">
              <figure class="aiml-gallery-card h-100 mb-0">
            <img src="${BASE}${p}" alt="${caption} photo ${i + 1}"
              data-lightbox-src="${BASE}${p}"
              data-lightbox-caption="${caption}">
          </figure>
            </div>
        `).join("") + `</div>`;
      }

      function renderSubEvents(subEvents) {
        return subEvents.map(ev => `
          <div class="bg-navy-wash border border-start border-4 border-warning rounded-3 p-3 mb-3 small lh-lg mb-3">
            <div class="row g-3 align-items-center">
              <div class="col-md-4 text-center">
                <div class="col">
              <figure class="aiml-gallery-card m-0 h-100 mb-0">
                  <img src="${BASE}${ev.img}" alt="${ev.name}"
                    data-lightbox-src="${BASE}${ev.img}"
                    data-lightbox-caption="${ev.name}">
                </figure>
            </div>
              </div>
              <div class="col-md-8">
                <p class="mb-3 text-justify">${ev.desc}</p>
                <div class="row g-2 text-center">
                  <div class="col-4">
                    <div class="p-2 rounded border bg-white h-100 d-flex flex-column justify-content-center">
                      <div class="small text-muted">Registrations</div>
                      <div class="fw-bold fs-5">${ev.reg}</div>
                      <div class="small text-muted">Students</div>
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="p-2 rounded border bg-white h-100 d-flex flex-column justify-content-center">
                      <div class="small text-muted">Rounds</div>
                      <div class="fw-bold fs-5">${ev.rounds}</div>
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="p-2 rounded border bg-white h-100 d-flex flex-column justify-content-center">
                      <div class="small text-muted">Prize Pool</div>
                      <div class="fw-bold fs-5">${ev.prize}</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        `).join("");
      }

      const AY_24_25 = [
        {
          title: "Session Higher Studies Cell - Placement and Higher study opportunities through GATE and other competitive exam",
          open: true,
          imgs: [
            "assets/images/student-corner/student-activities/higher-studies-cell-session/gate-higher-studies-2024-01.webp",
            "assets/images/student-corner/student-activities/higher-studies-cell-session/gate-higher-studies-2024-02.webp"
          ],
          body: `<b>Higher studies Cell of department</b> has conducted session on <b>“Placement and Higher study opportunities through GATE and other competitive exam ”</b> by <b>Mr. Paresh Gugale from Imperial Institute of Excellence</b> , for CSE (AI &amp; ML) Students on <b>24th September 2024</b>`
        },
        {
          title: "Session - “Preparing for a job in computer science - Industry Expectation”",
          imgs: [
            "assets/images/student-corner/student-activities/preparing-for-jobs/preparing-for-computer-science-jobs-2024-01.webp",
            "assets/images/student-corner/student-activities/preparing-for-jobs/preparing-for-computer-science-jobs-2024-02.webp",
            "assets/images/student-corner/student-activities/preparing-for-jobs/preparing-for-computer-science-jobs-2024-03.webp"
          ],
          body: `<b>AiMSA &amp; GFG Student Chapter of Department of CSE (AI &amp; ML)</b> successfully organized a Guest session on <b>“Preparing for a job in computer science - Industry Expectation”</b> on Engineer’s day Celebration on 19th September 2024 by <b>Mr. Ajay Deshpande, Senior Director, Icertis Solutions Pvt. Ltd.</b> Pune`
        },
        {
          title: "FixFrenzy | Engineer’s Day",
          imgs: [
            "assets/images/student-corner/student-activities/fixfrenzy/fixfrenzy-2024-01.webp",
            "assets/images/student-corner/student-activities/fixfrenzy/fixfrenzy-2024-02.webp"
          ],
          body: `<b>GFG Student Chapter of Department of CSE (AI &amp; ML)</b> successfully organized <b>“FixFrenzy” event on Engineer’s day</b> celebration 19th september 2024`
        },
        {
          title: "Mindshot | Engineer’s Day",
          imgs: [
            "assets/images/student-corner/student-activities/mindshot/mindshot-2024-01.webp",
            "assets/images/student-corner/student-activities/mindshot/mindshot-2024-02.webp"
          ],
          body: `<b>AiMSA Team of Department of CSE (AI &amp; ML)</b> successfully organized <b>“Mindshot” event on Engineer’s day</b> celebration 19th september 2024`
        },
        {
          title: "Teachers' Day Celebration",
          imgs: [
            "assets/images/student-corner/student-activities/teachers-day/teachers-day-2024-01.webp",
            "assets/images/student-corner/student-activities/teachers-day/teachers-day-2024-02.webp",
            "assets/images/student-corner/student-activities/teachers-day/teachers-day-2024-03.webp",
            "assets/images/student-corner/student-activities/teachers-day/teachers-day-2024-04.webp"
          ],
          body: `<b>AiMSA &amp; GFG Chapter of of CSE (AI &amp; ML) Department</b> organized a heartwarming <b>“Teachers' Day Celebration” on September 5th , 2024,</b> to honor the dedicated <b>Teaching and Non-teaching staff.</b>`
        },
        {
          title: "Session - Future of Technology and Generative AI",
          imgs: [
            "assets/images/student-corner/student-activities/future-of-technology/future-of-technology-generative-ai-2024-01.webp",
            "assets/images/student-corner/student-activities/future-of-technology/future-of-technology-generative-ai-2024-02.webp"
          ],
          body: `<b>AiMSA &amp; GFG Student Chapter of Department of CSE (AI &amp; ML)</b> successfully organized a Guest session on <b>“Future of Technology &amp; Generative AI”</b> in the Induction program of AiMSA &amp; GFG Student Chapter on <b>29th August 2024 by Mr. Hemant Selmokar , Delivery Manager , Infosys Pune</b>`
        },
        {
          title: 'Session - "Menstrual Hygiene and Personality Development"',
          imgs: [
            "assets/images/student-corner/student-activities/menstrual-hygiene/menstrual-hygiene-personality-development-2024-01.webp",
            "assets/images/student-corner/student-activities/menstrual-hygiene/menstrual-hygiene-personality-development-2024-02.webp"
          ],
          body: `A session on <b>"Menstrual Hygiene and Personality Development"</b> in collaboration with <b>Whisper's Campus Connect initiative organized on 28th August 2024</b> for the Girl students of PCCoE`
        },
        {
          title: "Candle March Organised by NSS Pccoe",
          imgs: [
            "assets/images/student-corner/student-activities/candle-march/nss-candle-march-2024-01.webp",
            "assets/images/student-corner/student-activities/candle-march/nss-candle-march-2024-02.webp"
          ],
          body: `<b>Candle March to raise awareness about sexual harassment and advocate for a safer, more respectful campus environment</b> organized by <b>NSS Team at Pimpri Chinchwad College of Engineering, Pune on 27th August 2024</b><br><br><b>Student Coordinator: Mr. Hari Padalwar , CSE (AI &amp; ML) Department<br>Faculty Coordinator: Prof. Pallavi Nikumbh (Dhade), CSE (AI &amp; ML) Department</b>`
        },
        {
          title: "Full day workshop on “Learn Generative AI” - Joint initiative of Capgemini, SAP & Edubridge learning",
          imgs: [
            "assets/images/student-corner/student-activities/learning-generative-ai/generative-ai-workshop-2024-01.webp",
            "assets/images/student-corner/student-activities/learning-generative-ai/generative-ai-workshop-2024-02.webp"
          ],
          body: `<b>Department of CSE (AI &amp; ML)</b> Conducted the Full day <b>workshop on “Learn Generative AI”</b> in association with a <b>joint initiative of Capgemini, SAP &amp; Edubridge learning Pvt. Ltd on 6th August 2024</b> for the students of CSE (AI &amp; ML)`
        }
      ];

      const ARTIMAS_2024_EXTRA = renderGallery([
        "assets/images/student-corner/shared/student-groups/artimas-sandeep-jain-2024-02.webp",
        "assets/images/student-corner/shared/student-groups/artimas-sandeep-jain-2024-01.webp"
      ], "ARTIMAS 2024 - Mr. Sandeep Jain") +
      `<p class="mb-4 text-justify">On <b>February 24th 2024 , Mr. Sandeep Jain, Founder and CEO of GeeksforGeeks</b>, shared his journey in building GFG. His inspiring tale of overcoming challenges resonated with attendees. The session ended with an engaging Q&amp;A followed by <b>Price Distribution</b> for the Events Conducted in ARTIMAS.</p>` +
      renderSubEvents([
        {
          name: "Hack Matrix",
          img: "assets/images/student-corner/student-activities/artimas-hack-matrix-2024.webp",
          desc: `<b>PCCOE’s GeeksforGeeks Student Chapter</b> hosted a Hackathon named <b>Hack Matrix</b> which was held on <b>17-18 February 2024 and 22-23 February 2024.</b> The event was coordinated by Gautam Bhagat and Atharv Powalkar as a part of their Annual Technical Event named ARTIMAS. The event was organized with the aim to bring people with technical backgrounds together for problem-solving and developing new ideas.`,
          reg: "280+", rounds: "2", prize: "₹1.5 L"
        },
        {
          name: "Adrenaline Rush",
          img: "assets/images/student-corner/student-activities/artimas-adrenaline-rush-2024.webp",
          desc: `<b>PCCOE’s AiMSA</b> hosted a Gaming Event named <b>Adrenaline Rush</b> which was held on <b>February 22nd and 23rd, 2024.</b> The event was coordinated by Lokesh Kad and Parth Chitale as a part of their Annual Technical Event named ARTIMAS. The event was organized to provide the experience of virtual reality gaming, centered around the wildly popular game, Beat Saber.`,
          reg: "230+", rounds: "Offline - 2 Days", prize: "Experience"
        },
        {
          name: "Among Us in Real Life",
          img: "assets/images/student-corner/student-activities/artimas-among-us-2024.webp",
          desc: `<b>PCCOE’s AiMSA</b> hosted an event named <b>Among Us in Real Life</b> which was held on <b>22nd February 2024</b>. The event was coordinated by Piyush Agarwal and Minal Azad as a part of their Annual Flagship Event named ARTIMAS. The final round of this event was a real life version of a popular mobile game called Among Us.`,
          reg: "290+", rounds: "2", prize: "₹7000"
        },
        {
          name: "Houdini Heist",
          img: "assets/images/student-corner/student-activities/artimas-houdini-heist-2024.webp",
          desc: `<b>PCCOE’s AiMSA</b> hosted an Escape room named <b>Houdini Heist</b> which was held on <b>23rd February 2024</b>. The event was coordinated by Piyush Agarwal and Minal Azad as a part of their Annual Flagship Event named ARTIMAS. The final round of this event was an escape room which tests participants’ out-of-the-box thinking capability and problem solving ability.`,
          reg: "510+", rounds: "3", prize: "Finalists’ Certificates"
        },
        {
          name: "Pixel Perfect",
          img: "assets/images/student-corner/student-activities/artimas-pixel-perfect-2024.webp",
          desc: `<b>PCCOE’s AiMSA</b> hosted a Photography Event named <b>Pixel Perfect</b> which was held from <b>February 17th to 22rd, 2024</b>. The event was coordinated by Anurag Karpe, Harshad Gholve, Tushar Mahajan and Swetank Raut as a part of their Annual Technical Event named ARTIMAS. The event was organized to provide a medium to showcase the storytelling skills and creativity using Photography.`,
          reg: "230+", rounds: "1", prize: "₹1500"
        },
        {
          name: "Neurodrain",
          img: "assets/images/student-corner/student-activities/artimas-neurodrain-2024.webp",
          desc: `<b>PCCOE’s AiMSA</b> hosted a Quiz named <b>Neurodrain</b> which was held on <b>23rd February 2024</b>. The event was coordinated by Soham Narsale and Sayali Jadhao as a part of their Annual Technical Event named ARTIMAS. The event was organized with the aim to test the general knowledge of the participants in the fields of Artificial Intelligence (AI), Machine Learning (ML) and Data Structures.`,
          reg: "270+", rounds: "2", prize: "₹4500"
        }
      ]);

      const AY_23_24 = [
        {
          title: "Flagship Event of AiMSA - ARTIMAS 2024",
          customHtml: ARTIMAS_2024_EXTRA
        },
        {
          title: "Session Higher Studies Cell - MBA As a career after Engineering By TIME Institutes",
          imgs: [
            "assets/images/student-corner/student-activities/higher-studies-cell-session/mba-careers-session-2024-01.webp",
            "assets/images/student-corner/student-activities/higher-studies-cell-session/mba-careers-session-2024-02.webp"
          ],
          body: `<b>Higher studies Cell of department</b> has conducted session on <b>“MBA As a career after Engineering”</b> by TIMES Institutes for CSE (AI &amp; ML) Students on <b>16th Feb 2024</b>.`
        },
        {
          title: "Pccoe GFG Chapter - Three90 Challenge Kiosk",
          imgs: [
            "assets/images/student-corner/student-activities/gfg-three90-kiosk/gfg-three90-kiosk-2024-01.webp",
            "assets/images/student-corner/student-activities/gfg-three90-kiosk/gfg-three90-kiosk-2024-02.webp"
          ],
          body: `<b>PCCOE’s GFG Chapter </b>of Department of CSE (AI &amp; ML) successfully conducted the <b>Three90 Challenge Kiosk</b> <b> on 24th January 2024</b> The event aimed to promote upskilling through <b>GeeksforGeeks</b> courses at a 90% discount. Quiz questions were asked to participants and goodies were provided to the participants and winners. In this event participants actively collaborated, enhancing the event's learning environment.`
        },
        {
          title: "Session Higher Studies Cell - International Research Internships and Placement and Higher Studies",
          imgs: [
            "assets/images/student-corner/student-activities/higher-studies-cell-session/international-research-internships-2024-01.webp",
            "assets/images/student-corner/student-activities/higher-studies-cell-session/international-research-internships-2024-02.webp"
          ],
          body: `<b>Higher studies Cell of department</b> has conducted session on <b>“International Research Internships and Opportunities”</b> by <b>Dr. Ujjwal Baid, P.hD, Assistant Research Professor</b> at Indiana University, USA , Also a session on <b>“Placement and Higher study opportunities through GATE and other competitive exam”</b> by <b>Mr. Paresh Gugale</b> from Imperial Institute , for CSE (AI &amp; ML) Students on <b>9th January 2024</b>.`
        },
        {
          title: "Session - AI in Radiology",
          imgs: [
            "assets/images/student-corner/student-activities/ai-in-radiology/ai-in-radiology-2023-01.webp",
            "assets/images/student-corner/student-activities/ai-in-radiology/ai-in-radiology-2023-02.webp",
            "assets/images/student-corner/student-activities/ai-in-radiology/ai-in-radiology-2023-03.webp",
            "assets/images/student-corner/student-activities/ai-in-radiology/ai-in-radiology-2023-04.webp",
            "assets/images/student-corner/student-activities/ai-in-radiology/ai-in-radiology-2023-05.webp",
            "assets/images/student-corner/student-activities/ai-in-radiology/ai-in-radiology-2023-06.webp"
          ],
          body: `<b>Team AIMSA (Artificial Intelligence and Machine learning Student’s Association) </b>of Department of CSE (AI &amp; ML) successfully celebrated <b>Engineer’s day on 15th September 2023</b>. On this occasion of Engineer’s day , we have invited <b>Dr. Abhijit Pawar, Director of Nucleus Diagnostics and Medimap Healthcare as an esteemed guest</b> in the field of Radiology who gave us an informative talk on the use of <b>“AI in Radiology.”</b>`
        },
        {
          title: 'Presentations on "AI tools used in the industry and Chandrayan - 3" | Engineer’s Day',
          imgs: [
            "assets/images/student-corner/student-activities/ai-tools/ai-tools-chandrayaan-3-2023-01.webp",
            "assets/images/student-corner/student-activities/ai-tools/ai-tools-chandrayaan-3-2023-02.webp"
          ],
          body: `<b>Team AIMSA (Artificial Intelligence and Machine learning Student’s Association)</b> of Department of CSE (AI &amp; ML) successfully conducted an activity on <b>“AI tools used in the industry and Chandrayan -3”</b> on the Engineer’s day 15th Sept 2023. Many teams from Institute has participated in the activity.`
        },
        {
          title: "Teacher's Day Celebration",
          imgs: [
            "assets/images/student-corner/student-activities/gfg-induction/teachers-day-2023-01.webp",
            "assets/images/student-corner/student-activities/gfg-induction/teachers-day-2023-02.webp"
          ],
          body: `Team <b>AiMSA</b> and <b>GFG</b> organized an event on <b>5th September 2023</b> in honor of <b>Teacher's Day.</b> Teacher's Day celebration was a touching tribute to our educators, featuring <b>warm messages</b>, a heartfelt <b>video greeting</b>, and a fun <b>'Guess the Link' game</b>. The highlight was a moving <b>musical performance</b>, symbolizing the enduring bond between teachers and students, showcasing their profound impact on our lives.`
        },
        {
          title: "Webinar on Resume Building",
          imgs: [
            "assets/images/student-corner/student-activities/resume-building/resume-building-webinar-2023-01.webp",
            "assets/images/student-corner/student-activities/resume-building/resume-building-webinar-2023-02.webp"
          ],
          body: `<b>GeeksForGeeks Student Chapter</b> of our college organized a highly successful webinar on the topic of <b>"Resume Building."</b> The distinguished speaker for the webinar was from GeeksforGeeks <b>“Mr. Chirag Vaishnav,”</b> that took place on <b>16th September 2023 from 3:00 PM to 4:00 PM.</b>`
        },
        {
          title: "Photography Cell Workshop - Pixel Perfect",
          imgs: [
            "assets/images/student-corner/student-activities/photography-cell-workshop/pixel-perfect-photography-workshop-2023-01.webp",
            "assets/images/student-corner/student-activities/photography-cell-workshop/pixel-perfect-photography-workshop-2023-02.webp",
            "assets/images/student-corner/student-activities/photography-cell-workshop/pixel-perfect-photography-workshop-2023-03.webp",
            "assets/images/student-corner/student-activities/photography-cell-workshop/pixel-perfect-photography-workshop-2023-04.webp",
            "assets/images/student-corner/student-activities/photography-cell-workshop/pixel-perfect-photography-workshop-2023-05.webp"
          ],
          body: `The Photography Cell of the AiMSA conducted a workshop on <b>PixelPerfect on 25th August 2023</b> for the registered candidates. The speakers for this workshop were the Photography Cell Incharges Anurag Karpe, Harshad Golve and Tushar Mahajan`
        },
        {
          title: "Higher Studies Cell Session",
          imgs: [
            "assets/images/student-corner/student-activities/higher-studies-cell-session/study-abroad-scholarships-2023-01.webp",
            "assets/images/student-corner/student-activities/higher-studies-cell-session/study-abroad-scholarships-2023-02.webp"
          ],
          body: `The <b>Higher Studies Cell of the AiMSA</b> conducted a session on <b>100% scholarship to study abroad</b> by Mr. Subhash Pol ,Business Development Manager at Edwise International on <b>17th August 2023</b>`
        }
      ];

      const ARTIMAS_2023_EXTRA = `
        <div class="text-center mb-3">
          <!-- Preserved commented poster from source ARTIMAS 2023:
          <img src="assets/images/unused-images/AiMSA/ARTIMAS%202024/POSTERMAIN.webp" width="300px" alt="ARTIMAS">
          -->
          <div class="ratio ratio-16x9 rounded-3 overflow-hidden border bg-dark mw-680 mx-auto">
            <video class="w-100 h-100 object-fit-contain" controls muted playsinline>
              <source src="${BASE}assets/images/AiMSA/ARTIMAS/final%20bts.mp4" type="video/mp4">
            </video>
          </div>
          <p class="fw-bold mt-2 mb-0">ARTIMAS 2023</p>
        </div>` +
        renderSubEvents([
          {
            name: "Hack Matrix (ARTIMAS 2023)",
            img: "assets/images/student-corner/student-activities/artimas-hack-matrix-2023.webp",
            desc: `PCCOE AiMSA, hosted an AI-based hackathon named <b>"Hack Matrix"</b> coordinated by Atharva Joshi, Parth Halwane and Prathmesh Kolekar as part of their Annual Technical Event named "ARTIMAS" . The hackathon comprised two rounds, the first being online and the second being offline. Participation was accepted in Teams (3-4 members per team). The objective of the hackathon was to create a chatbot which could perform basic tasks like answering questions by Round 1 and then advanced tasks like text detection by Round 2.`,
            reg: "69", rounds: "2", prize: "₹7500"
          },
          {
            name: "Adrenaline Rush (ARTIMAS 2023)",
            img: "assets/images/student-corner/student-activities/artimas-adrenaline-rush-2023.webp",
            desc: `CSE (AI&amp;ML) Department's student association (AiMSA), hosted an AI-based gaming competition named <b>"Adrenaline Rush"</b> consisting the game Valorant coordinated by Lokesh Kad, Kartik Jagtap and Ayush Dongardive as part of their Annual Technical Event named "ARTIMAS". Valorant is a team-based tactical first-person shooter game that has gained popularity in the esports community. The competition consisted of two rounds, the first being online and the second being offline`,
            reg: "130", rounds: "2", prize: "₹7500"
          },
          {
            name: "Cybernetic Visions (ARTIMAS 2023)",
            img: "assets/images/student-corner/student-activities/artimas-cybernetic-visions-2023.webp",
            desc: `<b>Cybernetic</b> Visions is a poster-making competition organized by PCCOE’s AiMSA and the event coordinators were Om Bhavsar and Tushar Garad. The competition was designed to showcase the creative talents of participants in the field of cybernetics. This event was held in two rounds, where participants were given specific topics to create a poster on.`,
            reg: "80", rounds: "2", prize: "₹1950"
          },
          {
            name: "Houdini Heist (ARTIMAS 2023)",
            img: "assets/images/student-corner/student-activities/artimas-houdini-heist-2023.webp",
            desc: `The PCCOE AiMSA's annual technical flagship event "ARTIMAS" featured an exciting and challenging escape room challenge called <b>"Houdini Heist"</b>, coordinated by Piyush Agarwal, Shubham Singh, and Parth Singhal, where teams of three participated in multiple rounds, including an aptitude test and a buzzer round called "Guess the Link," before being locked in three separate rooms simultaneously for the final round, where they had to work together to find clues, solve some puzzles and riddles and escape within an hour to win.`,
            reg: "378", rounds: "3", prize: "Finalists’ Certificates"
          },
          {
            name: "Pixel Perfect (ARTIMAS 2023)",
            img: "assets/images/student-corner/student-activities/artimas-pixel-perfect-2023.webp",
            desc: `CSE (AI&amp;ML) Department student association (AiMSA), hosted a photography competition named <b>"Pixel Perfect"</b> coordinated by Harshad Gholve, Anurag Karpe and Tushar Mahajan as part of their Annual Technical Event named "ARTIMAS". The Pixel Perfect comprised one round, which was online`,
            reg: "124", rounds: "1", prize: "₹1950"
          },
          {
            name: "Neurodrain (ARTIMAS 2023)",
            img: "assets/images/student-corner/student-activities/artimas-neurodrain-2023.webp",
            desc: `PCCOE AiMSA hosted a Quiz named <b>"Neurodrain"</b> which was held on 17th April 2023. The event was coordinated by Soham Narsale as a part of their Annual Technical Event named ARTIMAS. The event was organized with the aim to test the general knowledge of the participants in the fields of Artificial Intelligence (AI), Machine Learning (ML) and Data Structures.`,
            reg: "137", rounds: "2", prize: "₹4500"
          }
        ]);

      const AY_22_23 = [
        {
          title: "Flagship Event of AiMSA - ARTIMAS 2023",
          customHtml: ARTIMAS_2023_EXTRA
        },
        {
          title: "One day workshop - Build Your Own Website",
          imgs: [
            "assets/images/student-corner/student-activities/build-your-own-website/build-your-own-website-2023-01.webp",
            "assets/images/student-corner/student-activities/build-your-own-website/build-your-own-website-2023-02.webp",
            "assets/images/student-corner/student-activities/build-your-own-website/build-your-own-website-2023-03.webp"
          ],
          body: `Our students and faculty has successfully conducted the workshop on "Build Your Own Website" on 11th March 2023 for non-teaching faculty of various departments of PCCOE and outside institutions. Total 40+ participants are benefitted from this workshop. Few participants from other institues has attended and learnt how to build their own website`
        },
        {
          title: "Industry expert session - Impact of AI & ML on Future of Healthcare",
          imgs: [
            "assets/images/student-corner/student-activities/impact-of-ai-ml-on-future-of-healthcare/ai-ml-healthcare-2022-01.webp",
            "assets/images/student-corner/student-activities/impact-of-ai-ml-on-future-of-healthcare/ai-ml-healthcare-2022-02.webp",
            "assets/images/student-corner/student-activities/impact-of-ai-ml-on-future-of-healthcare/ai-ml-healthcare-2022-03.webp"
          ],
          body: `Guest Session on "Impact of AI &amp; ML on Future of Healthcare" by Mrs Manisha Mantri, Joint Director, CDAC, Pune on 12th December 2022 at induction program of Student Association of CSE (AI &amp; ML) Department, PCCoE, Pune.`
        },
        {
          title: "Two days workshop - Python for Data science",
          imgs: [
            "assets/images/student-corner/student-activities/python-for-data-science/python-data-science-2022-01.webp",
            "assets/images/student-corner/student-activities/python-for-data-science/python-data-science-2022-02.webp",
            "assets/images/student-corner/student-activities/python-for-data-science/python-data-science-2022-03.webp"
          ],
          body: `Two days workshop on “Python for Data science” by Mr. Vivek Deshpande and team from AI Adventures solution Pvt Ltd. Pune from 6th - 7th October 2022 for the students of S.Y.B.Tech CSE (AI &amp; ML)`
        },
        {
          title: "Five days Bootcamp - Demystifying the Secret to Coding with Data and Storage Structures",
          imgs: [
            "assets/images/student-corner/student-activities/coding-data-structures-bootcamp/coding-data-structures-bootcamp-2022-01.webp",
            "assets/images/student-corner/student-activities/coding-data-structures-bootcamp/coding-data-structures-bootcamp-2022-02.webp"
          ],
          body: `Five days Boot Camp on “Demystifying the Secret to Coding with Data and Storage Structures” by Prof. Anuradha Laxminarayan from Magnus Pvt Ltd. Pune dated 7th - 11th November 2022 for the students of S.Y.B.Tech CSE (AI &amp; ML)`
        },
        {
          title: "Activity under Life Skills course - CPR Training",
          imgs: [
            "assets/images/student-corner/student-activities/cpr-training/cpr-training-2023-01.webp",
            "assets/images/student-corner/student-activities/cpr-training/cpr-training-2023-02.webp",
            "assets/images/student-corner/student-activities/cpr-training/cpr-training-2023-03.webp"
          ],
          body: `Department of CSE (AI&amp;ML), Pimpri Chinchwad College of Engineering , Pune organized Expert session on <b>“CPR Training”</b> for S.Y.B.Tech students on 12th April 2023 in association with Lions club, under Life Skills Course activity . All the students enthusiastically participated in the session. They elaborated to students on CPR Guidelines, Actions and Precautions to be taken while giving CPR, Demo and Practice given on a dummy Body, many other topics related to essential life saving Activities. The session and live demo was really useful for the students. The session was conducted by Dr Sonali Vazarkar, M.B.B.S ,D.A. F.C.P.S anaesthesia, Private practising anaesthesiologist and by Dr Madhuri Ingole, Freelancer anaesthetist, also attached to Niramay hospital as a consultant.`
        },
        {
          title: "Activity under Life Skills course - Organic Farming",
          imgs: [
            "assets/images/student-corner/student-activities/organic-farming/organic-farming-2023-01.webp",
            "assets/images/student-corner/student-activities/organic-farming/organic-farming-2023-02.webp",
            "assets/images/student-corner/student-activities/organic-farming/organic-farming-2023-03.webp"
          ],
          body: `Department of CSE (AI&amp;ML), Pimpri Chinchwad College of Engineering , Pune organized Expert session on <b>“Organic Farming”</b> for S.Y.B.Tech students on 21st April, 2023 in association with Lions club, under life skill event . The session was delivered by Mr Ganesh Bora, Software Engineer, Director at Rotary club of Walhekarwadi. <br>All the students enthusiastically participated in the session. He elaborated to students on Compost fertilizer, Procedure to Prepare Compost and Benefits after using Compost, Global Warming many other topics related to essential Soil conservation.`
        },
        {
          title: "Activity under Life Skills course - Tree plantation",
          imgs: [
            "assets/images/student-corner/student-activities/tree-plantation/tree-plantation-2023-01.webp",
            "assets/images/student-corner/student-activities/tree-plantation/tree-plantation-2023-02.webp",
            "assets/images/student-corner/student-activities/tree-plantation/tree-plantation-2023-03.webp"
          ],
          body: `The department has successfully conducted "Tree plantation" activity under Life Skills course on 30th March 2023.`
        }
      ];

      function mountAccordion(containerId, prefix, items) {
        const el = document.getElementById(containerId);
        if (!el) return;
        el.innerHTML = items.map((item, idx) => {
          const hId = `${prefix}H${idx}`;
          const bId = `${prefix}B${idx}`;
          const isOpen = !!item.open;
          const inner = item.customHtml || (renderGallery(item.imgs, item.title) + `<p class="mb-0 text-justify">${item.body}</p>`);
          return `
            <div class="accordion-item">
              <h4 class="accordion-header" id="${hId}">
                <button class="accordion-button${isOpen ? "" : " collapsed"}" type="button" data-bs-toggle="collapse"
                  data-bs-target="#${bId}" aria-expanded="${isOpen}" aria-controls="${bId}">
                  ${item.title}
                </button>
              </h4>
              <div id="${bId}" class="accordion-collapse collapse${isOpen ? " show" : ""}" aria-labelledby="${hId}"
                data-bs-parent="#${containerId}">
                <div class="accordion-body">${inner}</div>
              </div>
            </div>
          `;
        }).join("");
      }

      mountAccordion("actAy2425Accordion", "ay24", AY_24_25);
      mountAccordion("actAy2324Accordion", "ay23", AY_23_24);
      mountAccordion("actAy2223Accordion", "ay22", AY_22_23);
    })();
  </script>
</body>

</html>
