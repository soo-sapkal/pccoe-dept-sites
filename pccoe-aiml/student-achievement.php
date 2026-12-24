<?php
$pageTitle = 'Student Achievements - CSE AI & ML | PCCOE Pune';
$pageDescription = 'Discover exceptional student achievements at PCCOE\'s AI & ML department. From national robotics championships to hackathon wins and international certifications. Explore success stories!';
$pageKeywords = 'student achievements, PCCOE AI ML, robotics competition, hackathon winners, GATE qualifiers, international certifications, placement success, technical competitions, academic excellence';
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
        <span class="breadcrumb-current">Student Achievements</span>
      </nav>
      <h1 class="page-title">Student Achievements</h1>
      <p class="page-subtitle">
        Celebrating international robotics victories, national hackathons, GATE qualifiers, motorsport engineering, and cultural accolades.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- Preserved commented Highlighted Achievements marquee from source stud-achievements:
        <h5><u>Highlighted Achievements</u></h5>
        <marquee>
          <div class="highlighted-achievements">
            <div class="ha-content">
              <img src="https://aiml.pccoepune.com/assets/images/achievements/Arya%20jagtap.webp" class="ha-content">
              <div><h6><b>Arya Jagtap</b> Got Selected In<br> SPPU Basket ball team</h6></div>
            </div>
            <div class="ha-content"><img src="https://aiml.pccoepune.com/assets/images/achievements/on_ACM_India_Student_Chapter_Website.webp" height="250px"></div>
          </div>
        </marquee>
        -->

        <!-- Student Achievements Highlights Accordion -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-trophy" aria-hidden="true"></i> Student Achievements
            </h2>
            <span class="content-card-badge">19 Highlights</span>
          </div>

          <div class="accordion bos-accordion" id="achHighlightsAccordion"></div>
        </section>

        <!-- Table 1: 2025-26 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-award" aria-hidden="true"></i> Student Achievement CSE (AI &amp; ML) Department 2025-26
            </h2>
            <span class="content-card-badge">2025-26</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group input-group-sm" style="max-width: 320px;">
              <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control" placeholder="Filter 2025-26 achievements..."
                aria-label="Filter 2025-26 achievements" data-table-filter="#ach2526Table">
            </div>
            <span class="small text-muted fw-semibold" data-table-count="#ach2526Table">10 entries</span>
          </div>

          <div class="syllabus-batch-table-wrap">
            <table class="syllabus-batch-table" id="ach2526Table">
              <thead>
                <tr>
                  <th>Sr. No</th>
                  <th>Name</th>
                  <th>Nature of Competition</th>
                  <th>Level (College/University/ State/National/ International)</th>
                  <th>Achievement Description</th>
                  <th>Prize description</th>
                  <th>Organized by</th>
                </tr>
              </thead>
              <tbody id="ach2526Body"></tbody>
            </table>
          </div>
          <p class="small text-muted mt-2 mb-0 d-none" data-table-empty="#ach2526Table">No matching records found.</p>
        </section>

        <!-- Table 2: Extraordinary Achievements 2024-25 -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-medal" aria-hidden="true"></i> Extraordinary achievements Department of CSE (AI &amp; ML) (2024-25)
            </h2>
            <span class="content-card-badge">2024-25</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group input-group-sm" style="max-width: 320px;">
              <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control" placeholder="Filter 2024-25 achievements..."
                aria-label="Filter 2024-25 achievements" data-table-filter="#ach2425Table">
            </div>
            <span class="small text-muted fw-semibold" data-table-count="#ach2425Table">27 entries</span>
          </div>

          <div class="syllabus-batch-table-wrap">
            <table class="syllabus-batch-table" id="ach2425Table">
              <thead>
                <tr>
                  <th>Sr. No</th>
                  <th>Name</th>
                  <th>Nature of Competition</th>
                  <th>Level (State,National, International)</th>
                  <th>Achievement Description</th>
                  <th>Prize description</th>
                </tr>
              </thead>
              <tbody id="ach2425Body"></tbody>
            </table>
          </div>
          <p class="small text-muted mt-2 mb-0 d-none" data-table-empty="#ach2425Table">No matching records found.</p>
        </section>

        <!-- Table 3: Third Year -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-star" aria-hidden="true"></i> Third Year - Student Achievements
            </h2>
            <span class="content-card-badge">TY B.Tech</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group input-group-sm" style="max-width: 320px;">
              <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control" placeholder="Filter Third Year achievements..."
                aria-label="Filter Third Year achievements" data-table-filter="#achTyTable">
            </div>
            <span class="small text-muted fw-semibold" data-table-count="#achTyTable">9 entries</span>
          </div>

          <div class="syllabus-batch-table-wrap">
            <table class="syllabus-batch-table" id="achTyTable">
              <thead>
                <tr>
                  <th>Sr. No</th>
                  <th>Name of the Student</th>
                  <th>Event</th>
                  <th>Organized By</th>
                  <th>Prize Details</th>
                </tr>
              </thead>
              <tbody id="achTyBody"></tbody>
            </table>
          </div>
          <p class="small text-muted mt-2 mb-0 d-none" data-table-empty="#achTyTable">No matching records found.</p>
        </section>

        <!-- Table 4: Second Year -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-star-half-stroke" aria-hidden="true"></i> Second Year - Student Achievements
            </h2>
            <span class="content-card-badge">SY B.Tech</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group input-group-sm" style="max-width: 320px;">
              <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control" placeholder="Filter Second Year achievements..."
                aria-label="Filter Second Year achievements" data-table-filter="#achSyTable">
            </div>
            <span class="small text-muted fw-semibold" data-table-count="#achSyTable">10 entries</span>
          </div>

          <div class="syllabus-batch-table-wrap">
            <table class="syllabus-batch-table" id="achSyTable">
              <thead>
                <tr>
                  <th>Sr. No</th>
                  <th>Name Of The Student</th>
                  <th>Event</th>
                  <th>Organized By</th>
                  <th>Prize Details</th>
                </tr>
              </thead>
              <tbody id="achSyBody"></tbody>
            </table>
          </div>
          <p class="small text-muted mt-2 mb-0 d-none" data-table-empty="#achSyTable">No matching records found.</p>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>

  <script>
    (function () {
      const BASE = "";

      function renderGallery(imgs, caption) {
        if (!imgs || !imgs.length) return "";
        return `<div class="aiml-gallery-grid mb-3">` + imgs.map((p, i) => `
          <figure class="aiml-gallery-card">
            <img src="${BASE}${p}" alt="${caption} photo ${i + 1}"
              data-lightbox-src="${BASE}${p}"
              data-lightbox-caption="${caption}">
          </figure>
        `).join("") + `</div>`;
      }

      const MOTORSPORT_HTML = `
        <!-- Preserved commented gallery paths from source stud-achievements Motorsport block:
        https://aiml.pccoepune.com/assets/images/Student%20Achievements/gate-toppers.webp
        https://aiml.pccoepune.com/assets/images/Student%20Achievements/quiz2.jpg
        https://aiml.pccoepune.com/assets/images/Students%20Activities/Photography-Cell-Workshop/photography-cell-workshop-02.jpg
        -->
        <h4 class="h5 fw-bold text-center mb-3" style="color: var(--pccoe-navy-darkest);">Second Year Students</h4>
        <div class="text-center mb-3">
          <figure class="aiml-gallery-card mx-auto" style="max-width: 520px;">
            <img src="${BASE}assets/images/Student%20Achievements/team-automatons-2024.webp" alt="Team Automatons"
              data-lightbox-src="${BASE}assets/images/Student%20Achievements/team-automatons-2024.webp"
              data-lightbox-caption="Team Automatons - DD Robocon 2024">
            <figcaption>Team Automatons</figcaption>
          </figure>
        </div>
        <div class="fdp-meta-box mb-3">
          <h5 class="h6 fw-bold">Samiksha Suresh Dhurve - Team Automatons</h5>
          <p class="mb-1"><strong>Competition:</strong> DD Robocon 2024</p>
          <p class="mb-2"><strong>Achievement:</strong> National Runner-Up (All India Rank 2)</p>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Trained the model for object detection.</li>
            <li>Developed strategy and path planning using OpenCV.</li>
            <li>Integrated sensor feedback for navigation.</li>
            <li>Set up the operating system for hardware input/output management.</li>
          </ul>
        </div>
        <div class="text-center mb-3">
          <figure class="aiml-gallery-card mx-auto" style="max-width: 520px;">
            <img src="${BASE}assets/images/Student%20Achievements/team-maverick-2024.webp" alt="Team Maverick"
              data-lightbox-src="${BASE}assets/images/Student%20Achievements/team-maverick-2024.webp"
              data-lightbox-caption="Team Maverick - SAE International AeroDesign Challenge West 2024">
            <figcaption>Team Maverick</figcaption>
          </figure>
        </div>
        <div class="fdp-meta-box mb-3">
          <h5 class="h6 fw-bold">Aniruddha Patil - Team Maverick</h5>
          <p class="mb-1"><strong>Competition:</strong> SAE International AeroDesign Challenge West 2024</p>
          <p class="fw-bold mb-1">Achievement:</p>
          <ul class="mb-2 ps-3">
            <li>Mission Requirement Ranking: 4th</li>
            <li>Overall World Ranking: 10th</li>
          </ul>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Worked as junior autonomous and avionics engineer in the team to develop a electric propulsion system involving speed controllers with appropriate propellers under a 750W power limitation.</li>
            <li>Manufacturing three UAVs and carried multiple testings for assembly and payload lifting capacity. Approached various electronic motors and UAV marketplaces for sponsorship and marketing</li>
          </ul>
        </div>
        <div class="fdp-meta-box mb-4">
          <h5 class="h6 fw-bold">Aayush Bodhke - Team Maverick</h5>
          <p class="mb-1"><strong>Competition:</strong> SAE International AeroDesign Challenge West 2024</p>
          <p class="fw-bold mb-1">Achievement:</p>
          <ul class="mb-2 ps-3">
            <li>Mission Requirement Ranking: 4th</li>
            <li>Overall World Ranking: 10th</li>
          </ul>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Worked as Avionics and Autonomous Engineer</li>
          </ul>
        </div>

        <hr class="my-4">
        <h4 class="h5 fw-bold text-center mb-3" style="color: var(--pccoe-navy-darkest);">Third Year Students</h4>
        <div class="text-center mb-3">
          <figure class="aiml-gallery-card mx-auto" style="max-width: 520px;">
            <img src="${BASE}assets/images/Student%20Achievements/team-red-baron-2023.webp" alt="Team Red Baron"
              data-lightbox-src="${BASE}assets/images/Student%20Achievements/team-red-baron-2023.webp"
              data-lightbox-caption="Team Red Baron - E-BAJA SAE INDIA 2023">
            <figcaption>Team Red Baron</figcaption>
          </figure>
        </div>
        <div class="fdp-meta-box mb-3">
          <h5 class="h6 fw-bold">Parth Singhal - Team Red Baron</h5>
          <p class="mb-1"><strong>Competition:</strong> E-BAJA SAE INDIA 2023</p>
          <p class="fw-bold mb-1">Achievements:</p>
          <ul class="mb-2 ps-3">
            <li>All India Rank: 12th</li>
            <li>CAE Event: 2nd</li>
            <li>Sledge Pull Event: 1st</li>
            <li>Best 4WD Vehicle: 3rd</li>
            <li>Green Efficient Vehicle: 1st</li>
            <li>Cost Event: 5th</li>
          </ul>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Electric Powertrain, DAQ (DATA ACQUISITION) and Marketing</li>
            <li>Revamped the battery pack configuration to achieve maximum capacity using ML algorithms.</li>
            <li>Developed a live data logging system for an e-ATV which continuously tracked the sensors on the vehicle, leveraging the entire racing experience as it updated the database in real time while giving the driver the correct status of the vehicle.</li>
            <li>Secured significant manufacturing sponsorships for the team.</li>
          </ul>
        </div>
        <div class="fdp-meta-box mb-3">
          <h5 class="h6 fw-bold">Sakshi Jambhulkar - Team Red Baron</h5>
          <p class="mb-1"><strong>Competition:</strong> E-BAJA SAE INDIA 2023</p>
          <p class="fw-bold mb-1">Achievements:</p>
          <ul class="mb-2 ps-3">
            <li>All India Rank: 12th</li>
            <li>CAE Event: 2nd</li>
            <li>Sledge Pull Event: 1st</li>
            <li>Best 4WD Vehicle: 3rd</li>
            <li>Green Efficient Vehicle: 1st</li>
            <li>Cost Event: 5th</li>
          </ul>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Integrated various sensors &amp; micro-controllers like ESP32 &amp; Arduino UNO</li>
            <li>Validated the readings for Low Voltage</li>
            <li>Contributed in the testing of over 800 cells which were used to build the accumulator for the Electric Vehicle</li>
            <li>Contributed in the domain of Data acquisition by using ThingSpeak and explored the dual core nature of ESP32</li>
            <li>Performed data analysis using MATLAB on the real-time data received by the sensors</li>
          </ul>
        </div>

        <div class="text-center mb-3">
          <figure class="aiml-gallery-card mx-auto" style="max-width: 520px;">
            <img src="${BASE}assets/images/Student%20Achievements/team-automatons-2023.webp" alt="Team Automatons 2023"
              data-lightbox-src="${BASE}assets/images/Student%20Achievements/team-automatons-2023.webp"
              data-lightbox-caption="Team Automatons - National ABU Robocon 2023">
            <figcaption>Team Automatons</figcaption>
          </figure>
        </div>
        <div class="fdp-meta-box mb-3">
          <!-- Preserved commented photo placeholder: path_to_sayali_image.jpg -->
          <h5 class="h6 fw-bold">Aparna Hatte - Team Automatons</h5>
          <p class="mb-1"><strong>Competition:</strong> National ABU Robocon 2023 (DD Robocon India 2023)</p>
          <p class="mb-2"><strong>Achievement:</strong> All India Rank 14</p>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>On-the-go learning/Rapid Prototyping</li>
            <li>Proficiently coded Arduino systems for sensor integration in robotics projects.</li>
            <li>Implemented depth cameras using Jetson Nano and Mega for advanced computer vision.</li>
            <li>Trained a deep learning model for pole detection, aligning with the 2023 Robocon theme.</li>
          </ul>
        </div>
        <div class="fdp-meta-box mb-3">
          <!-- Preserved commented photo placeholder: path_to_sayali_image.jpg -->
          <h5 class="h6 fw-bold">Sayali Jadhav - Team Automatons</h5>
          <p class="mb-1"><strong>Competition:</strong> National ABU Robocon 2023 (DD Robocon India 2023)</p>
          <p class="mb-2"><strong>Achievement:</strong> All India Rank 14</p>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>On-the-go learning/Rapid Prototyping</li>
            <li>Proficiently coded Arduino systems for sensor integration in robotics projects.</li>
            <li>Implemented depth cameras using Jetson Nano and Mega for advanced computer vision.</li>
            <li>Trained a deep learning model for pole detection, aligning with the 2023 Robocon theme.</li>
          </ul>
        </div>
        <div class="fdp-meta-box mb-3">
          <!-- Preserved commented photo placeholder: path_to_aditya_image.jpg -->
          <h5 class="h6 fw-bold">Aditya Pokharna - Team Automatons</h5>
          <p class="mb-1"><strong>Competition:</strong> National ABU Robocon 2023 (DD Robocon India 2023)</p>
          <p class="mb-2"><strong>Achievement:</strong> All India Rank 14</p>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Marketing Department</li>
            <li>Spreading awareness: Generating excitement for Team Automatons and the competition through posters, social media campaigns, or presentations.</li>
            <li>Securing sponsorships: Identifying potential sponsors, drafting proposals, or coordinating with sponsors to secure funding.</li>
            <li>Building team image: Creating a strong visual identity for Team Automatons through logos, t-shirts, or managing the team's online presence.</li>
          </ul>
        </div>
        <div class="fdp-meta-box mb-3">
          <!-- Preserved commented photo placeholder: path_to_ashirwad_image.jpg -->
          <h5 class="h6 fw-bold">Ashirwad Kankaria - Team Automatons</h5>
          <p class="mb-1"><strong>Competition:</strong> National ABU Robocon 2023 (DD Robocon India 2023)</p>
          <p class="mb-2"><strong>Achievement:</strong> All India Rank 14</p>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Embedded Systems Programmer</li>
            <li>Served as an Embedded Systems Programmer, contributing to the development of a robot for participation in ABU Robocon 2023.</li>
            <li>Part of the Navigation section of the bot participating at Robocon 2023 programming the navigation and PS4 controller for controlling the robot.</li>
            <li>Utilized Arduino, Raspberry Pi, and Jetson Nano to implement key functionalities, collaborating on integrating software and hardware for optimal Robotic System performance, reducing system latency.</li>
          </ul>
        </div>

        <div class="text-center mb-3">
          <figure class="aiml-gallery-card mx-auto" style="max-width: 520px;">
            <img src="${BASE}assets/images/Student%20Achievements/team-maverick-2022.webp" alt="Team Maverick 2022"
              data-lightbox-src="${BASE}assets/images/Student%20Achievements/team-maverick-2022.webp"
              data-lightbox-caption="Team Maverick - SAEISS Aero Design Challenge 2022">
            <figcaption>Team Maverick</figcaption>
          </figure>
        </div>
        <div class="fdp-meta-box mb-0">
          <h5 class="h6 fw-bold">Shreeraj Patil - Team Maverick</h5>
          <p class="mb-1"><strong>Competition:</strong> SAEISS Aero Design Challenge (ADC) 2022</p>
          <p class="mb-2"><strong>Achievement:</strong> AIR 16, Max Payload Lifted: 7.5 kg</p>
          <p class="fw-bold mb-1">Contributions:</p>
          <ul class="mb-0 ps-3">
            <li>Worked as junior engineer under Avionics division. Designed most optimal avionics system for the UAV.</li>
            <li>Effectively acquired substantial manufacturing sponsorships to support the team’s endeavors as Marketing Team Member.</li>
          </ul>
        </div>
      `;

      const ACH_ITEMS = [
        {
          title: "1st Runner-Up at IIT Bombay Koita Health-a-thon 2026",
          open: true,
          imgs: ["assets/images/Student%20Achievements/team-matru-seva-koita-health-a-thon-2026.webp"],
          html: `
            <p class="fw-bold mb-2">Student Achievement: Team MatruSeva Wins 1st Runner-Up at IIT Bombay Koita Health-a-thon 2026</p>
            <p style="text-align: justify;">
              The Department of Computer Science &amp; Engineering (AI&amp;ML) at PCET’s Pimpri Chinchwad College of Engineering (PCCOE), Pune, proudly congratulates <b>Team Matru Seva</b> on securing the <b>1st Runner-Up</b> position and a <b>cash prize of ₹2.5 Lakhs</b> at the <b>Health-a-thon 2026</b>, organized by the <b>Koita Foundation</b> and the <b>Koita Centre for Digital Health (KCDH), IIT Bombay,</b> with the Grand Finale held on <b>November 28, 2026, at IIT Bombay, Powai</b>.
            </p>
            <p class="fw-bold mb-2">Winning Team Members:</p>
            <ul class="mb-0 ps-3">
              <li><b>1. Hari Chaudhari</b> – TY CSE (AI&amp;ML)</li>
              <li><b>2. Divyani Papalkar</b> – SY CSE (AI&amp;ML)</li>
              <li><b>3. Madhav Zanwar</b> – SY CSE (AI&amp;ML)</li>
              <li><b>4. Veerbhadra Mahant</b> – TY IT</li>
            </ul>`
        },
        {
          title: "Google Student Ambassador",
          open: true,
          imgs: [
            "assets/images/Student%20Achievements/google-student-ambassador-01.webp",
            "assets/images/Student%20Achievements/google-student-ambassador-02.webp"
          ]
        },
        {
          title: "IEEE SYP TECHX Ambassador.",
          open: true,
          imgs: ["assets/images/Student%20Achievements/ieee-syp-techx-ambassador.webp"]
        },
        {
          title: "Amazon ML Summer School",
          imgs: ["assets/images/Student%20Achievements/amazon-ml-summer-school.webp"]
        },
        {
          title: "GATE 2026 Qualifiers",
          imgs: ["assets/images/Student%20Achievements/gate-qualifiers-2026.webp"]
        },
        {
          title: "Students Awards and Recognitions",
          html: `
            <p style="text-align: justify;">Abhishek Nikam (Team Lead), Trupti Sukale, Kosada Bhat, Harshil Biyani, Ansh Dudhe PCCOE - CSE (AI&amp;ML) are Winners, secured 1st Prize in PS3 with a cash award of ₹5,00,000* competing against talented participants and startups from across the country. The team has achieved an outstanding milestone at the NHCX Hackathon 2026 – Accelerating Health Claims Journey, organized by the National Health Authority (NHA) in collaboration with IIT Hyderabad, NRCeS, General Insurance Council (GIC), Google, India Insurtech Association (IIA), and NATHealth.</p>
            ${renderGallery(["assets/images/Student%20Achievements/nhcx-hackathon-ps3-first-prize-2026.webp"], "NHCX Hackathon 2026 - 1st Prize in PS3")}
            <p style="text-align: justify;">Soham Devidas Mhatre from CSE (AI &amp; ML) Department secure 2nd RunnerUp position at National Level Hackathon -AMD AI Sprint with 50000 Rs Cash Prize.</p>
            ${renderGallery(["assets/images/Student%20Achievements/amd-ai-sprint-second-runner-up.webp"], "AMD AI Sprint - 2nd Runner-Up")}
            <p style="text-align: justify;">Anish Patade from Department of CSE (AI &amp; ML) secured 3rd Rank in International Level Techfiesta Hackathon 2025 with Cash prize of Rs. 10,000, trophy and certificates.</p>
            ${renderGallery(["assets/images/Student%20Achievements/techfiesta-hackathon-third-place-2025.webp"], "International Level Techfiesta Hackathon 2025 - 3rd Rank")}
          `
        },
        {
          title: "Vinodottam Karandak - Best Writing Award for Marriage Academy",
          imgs: [
            "assets/images/Student%20Achievements/jivan-karande-vinodottam-karandak-2024-01.webp",
            "assets/images/Student%20Achievements/jivan-karande-vinodottam-karandak-2024-02.webp"
          ],
          html: `
            <ul class="mb-0 ps-3">
              <li><b>Jivan Karande from Final year B - tech CSE(AI &amp; ML) won the State Level Prestigious theatre Competition VINODOTTAM KARANDAK 2024</b> for "<b>Marriage Academy.</b> Play. <b>Written and Directed by, Jivan Santosh Karande.</b></li>
            </ul>`
        },
        {
          title: "Winners - Pulzion 24-Tech Across Ages",
          imgs: [
            "assets/images/Student%20Achievements/pulzion-tech-across-ages-2024-01.webp",
            "assets/images/Student%20Achievements/pulzion-tech-across-ages-2024-02.webp"
          ],
          html: `
            <ul class="mb-0 ps-3">
              <li><b>Mr. Manthan Barhate from T.Y.B.Tech CSE (AI &amp; ML)</b> student secured <b>1st Victory place in the “DataQuest” event during Pulzion 24-Tech Across Ages,</b> Conducted by PICT ACM Student Chapter (PASC) from Oct 3rd 2024 to Oct 5th 2024</li>
              <li><b>Mr. Soham Mhatre from T.Y.B.Tech CSE (AI &amp; ML)</b> student secured <b>2nd place in the “DataQuest” event during Pulzion 24-Tech Across Ages,</b> Conducted by PICT ACM Student Chapter (PASC) from Oct 3rd 2024 to Oct 5th 2024</li>
            </ul>`
        },
        {
          title: "German Language Certification",
          imgs: ["assets/images/Student%20Achievements/harsh-vahal-german-certification.webp"],
          html: `<p class="mb-0" style="text-align: justify;"><b>Harsh Vahal, student from T.Y B- tech CSE(AI &amp; ML)</b> completed the <b>Goethe-Zertifikat A1 Start Deutsch 1</b> (German language certification) with a score of <b>93/100</b>.</p>`
        },
        {
          title: "Winners Mindshot",
          imgs: [
            "assets/images/Student%20Achievements/mindshot-winners-2024-01.webp",
            "assets/images/Student%20Achievements/mindshot-winners-2024-02.webp"
          ],
          html: `
            <ul class="mb-0 ps-3">
              <li><b>Mr. Pranav Ukhade from Department of CSE (AI &amp; ML) &amp; Team won</b> the <b>Mindshot</b> event organized by Department of CSE (AI &amp; ML) on Engineer’s Day 19th September 2024 for the theme <b>“Lack of Urban planning &amp; Limited law enforcement leads higher crime rate ”</b></li>
              <li><b>Mr. Shriniwas Kulkarni from Department of CSE (AI &amp; ML) &amp; Team won</b> the <b>Mindshot</b> event organized by Department of CSE (AI &amp; ML) on Engineer’s Day 19th September 2024 for theme <b>“Fair Distribution of Government Subsidies”</b></li>
            </ul>`
        },
        {
          title: "Winners - FixFrenzy",
          imgs: ["assets/images/Student%20Achievements/fixfrenzy-winners-2024.webp"],
          html: `<p class="mb-0" style="text-align: justify;"><b>Mr. Abhishek Gangurde , Anish Patade and Pranav Ukhade</b> achieved <b>Second Rank in “FixFrenzy event”</b> organized by Department of CSE (AI &amp; ML) on <b>Engineer’s Day celebration 19th September 2024</b></p>`
        },
        {
          title: "Cloud head and ML Head for the Institute Level Google Developer Groups (GDG)",
          html: `<p class="mb-0" style="text-align: justify;"><b>Mr. Atharva Kamtalwar and Ganesh Gaikwad from T.Y.Btech of Department of CSE (AI &amp; ML)</b> selected as a <b>Cloud head and ML Head</b> for the Institute Level <b>Google Developer Groups (GDG)</b></p>`
        },
        {
          title: "Recognition in Acting at Prestigious State-Level Competitions",
          imgs: [
            "assets/images/Student%20Achievements/jivan-karande-acting-award.webp",
            "assets/images/Student%20Achievements/jivan-karande-daji-kaka-award.webp"
          ],
          html: `
            <ul class="mb-0 ps-3">
              <li><b>Jeevan karande from T.Y.B.Tech</b> got Consolation prize in Acting at <b>Daji Kaka Gadgil Karandak</b></li>
              <li><b>Jeevan karande from T.Y.B.Tech</b> received <b>First State Level Award</b> at Satara nagarparishad, satara sponsored <b>Dada Maharaj Karandak on the “Moon without sky”</b></li>
            </ul>`
        },
        {
          title: "Student Achievements under PCCOE Motorsport Teams",
          html: MOTORSPORT_HTML
        },
        {
          title: "GATE 2024 Qualifiers",
          imgs: ["assets/images/Student%20Achievements/gate-qualifiers-2024.webp"],
          html: `<p class="mb-0" style="text-align: justify;"><b>Students of T.Y. B. Tech CSE (AI &amp; ML) department</b>, have Qualified GATE-2024 Exam for <b>DA (Data Science And Artificial Intellience) Paper and CS (Computer Science and Information Technology) Paper</b> with good Scores.</p>`
        },
        {
          title: "Best Speaker Prose and Code | Josh Software - MASTERING THE ART OF LEADERSHIP",
          imgs: [
            "assets/images/Student%20Achievements/atharva-joshi-best-speaker-01.webp",
            "assets/images/Student%20Achievements/atharva-joshi-best-speaker-02.webp",
            "assets/images/Student%20Achievements/atharva-joshi-best-speaker-03.webp"
          ],
          html: `
            <div class="ratio ratio-16x9 mb-3" style="max-width: 560px;">
              <iframe src="https://youtube.com/embed/UntanPU7tfk" title="Best Speaker Prose and Code - Atharva Joshi" allowfullscreen loading="lazy"></iframe>
            </div>
            <p class="mb-0" style="text-align: justify;">
              <b>Atharva Joshi</b> from <b>T.Y.B.Tech of CSE (AI &amp; ML) department</b> secured <b>1st Prize and a Cash Prize of Rs 5000/- in the Best Speaker competition</b> held by <b>Josh Software via Prose and Code</b> at <b>PCET/PCU/University level</b> for the topic <b>"MASTERING THE ART OF LEADERSHIP"</b>.
            </p>`
        },
        {
          title: "Quiz Glory : PCCOE Champions Crowned Winners !",
          imgs: [
            "assets/images/Student%20Achievements/pccoe-quiz-winners-2024-01.webp",
            "assets/images/Student%20Achievements/pccoe-quiz-winners-2024-02.webp"
          ],
          html: `<p class="mb-0" style="text-align: justify;"><b>Pranav Ukhade and Khelesh Patil, from the S.Y. B. Tech CSE (AI &amp; ML) department</b>, clinched the Winner's title in the <b>Quiz Competition at the PCCOE Champions event</b> organized by the <b>Art Circle on January 23, 2024</b>. Their exceptional performance during this prestigious college bash, Swartarang, deserves commendation for navigating both a fun and professional setting.</p>`
        },
        {
          title: "SIH Finalists - Runner up",
          imgs: ["assets/images/Student%20Achievements/smart-india-hackathon-finalists-2023.webp"],
          html: `<p class="mb-0" style="text-align: justify;"><b>Gautam Bhagat, Pranav Kale and team from CSE (AI &amp; ML) department</b> qualified as <b>Finalist of Smart India Hackathon 2023</b> to represent their solution for problem statement <b>“AI-ML based intelligent de-smoking/de-hazing algorithm”</b> and participated in a 36-hour offline Hackathon Finale at Kolhapur Institute of Technology, Kolhapur securing the spot of <b>runner up in the Finale</b>. The team interacted with industry professionals from around the globe and got insights about their solution.</p>`
        },
        {
          title: "Winners - AI tools used in the industry and Chandrayan - 3",
          imgs: ["assets/images/Student%20Achievements/ai-tools-chandrayaan-winners-2023.webp"],
          html: `
            <p class="mb-2" style="text-align: justify;"><b>Pranav Ukhade and team</b> from CSE (AI &amp; ML ) department secured <b>Winner’s</b> place in the activity <b>“AI tools used in the industry and Chandrayan - 3”</b> conducted by Team AIMSA (Artificial Intelligence and Machine learning Student’s Association) of Department of CSE (AI &amp; ML) on the occasion of <b>Engineer’s day</b> 15th Sept 2023.</p>
            <p class="mb-0" style="text-align: justify;"><b>Shravani Deshpande and team</b> from CSE (AI &amp; ML ) department secured <b>Runners's</b> place in the activity <b>“AI tools used in the industry and Chandrayan - 3”</b> conducted by Team AIMSA (Artificial Intelligence and Machine learning Student’s Association) of Department of CSE (AI &amp; ML) on the occasion of <b>Engineer’s day</b> 15th Sept 2023.</p>`
        }
      ];

      const accEl = document.getElementById("achHighlightsAccordion");
      if (accEl) {
        accEl.innerHTML = ACH_ITEMS.map((item, idx) => {
          const hId = `achH${idx}`;
          const bId = `achB${idx}`;
          const isOpen = idx < 3;
          const gallery = renderGallery(item.imgs, item.title);
          return `
            <div class="accordion-item">
              <h3 class="accordion-header" id="${hId}">
                <button class="accordion-button${isOpen ? "" : " collapsed"}" type="button" data-bs-toggle="collapse"
                  data-bs-target="#${bId}" aria-expanded="${isOpen}" aria-controls="${bId}">
                  ${item.title}
                </button>
              </h3>
              <div id="${bId}" class="accordion-collapse collapse${isOpen ? " show" : ""}" aria-labelledby="${hId}"
                data-bs-parent="#achHighlightsAccordion">
                <div class="accordion-body">${gallery}${item.html || ""}</div>
              </div>
            </div>
          `;
        }).join("");
      }

      const ROWS_25_26 = [
        ["1", "Sujata Swami", "International Rover Challenge : A premier space robotics competition to design and operate Mars-analog rovers", "International Level", "World Rank 12 & Emerging Team of the Year Award", "Emerging Team of the Year Trophy + Certificate of Participation", "Space Robotics Society(SPROS) at Manipal Institute of Technology in Udupi, Karnataka, India"],
        ["2", "Adinna Thaware", "Non - Technical (Competition of Performing Arts)", "State Level", "2nd Runner - up", "Trophy + Certificate", "Firodiya Karandak 2026"],
        ["3", "Saish Walavalkar", "University Cricket Matches", "University Level", "2nd Runner-up", "Trophy", "SPPU"],
        ["4", "Prathamesh Sonwalkar", "International Rover Challenge : A premier space robotics competition to design and operate Mars-analog rovers", "International Level", "World Rank 12 & Emerging Team of the Year Award", "Emerging Team of the Year Trophy + Certificate of Participation", "Space Robotics Society(SPROS) at Manipal Institute of Technology in Udupi, Karnataka,India"],
        ["13", "Soham Devidas Mhatre", "INDOML 2025", "International level conference & datathon", "2nd RunnerUp in IndoML 2025 BEA Shared Task Datahon & Received Travel Grant with Sponsored Stay for The Sixth Indian Symposium on Machine Learning (Dec 19–21, 2025, BITS Pilani Hyderabad).", "Certificate & Travel Grant", "BITS Pilani Hyderabad & IIT Kharagpur"],
        ["15", "Soham Devidas Mhatre", "Technology Infusion Grand Challenge", "International Level", "Investment Award in International level Prototype Building- Latrobe Technology Grand Infusion Challenge", "Investment of 250 AUD", "La Trobe University, Melbourne"],
        ["16", "Soham Devidas Mhatre", "AMD AI Sprint - Hackathon", "National Level Hackathon", "2nd RunnerUp", "50000 Rs Cash Prize", "AMD & IIT Bombay"],
        ["17", "Omkar Kisan Khoche", "Technology Infusion Grand Challenge", "International Level", "Investment Award in International level Prototype Building- Latrobe Technology Grand Infusion Challenge", "Investment of 250 AUD", "La Trobe University, Melbourne"],
        ["18", "Anish Kailas Patade", "ICPC 2025", "International Level", "Prelims Rank: 142 out of 3000; Kanpur Rank: 52 out of 100; Amritapuri Rank: 124 out of 300", "Certificate and Goodies", "ICPC Foundation"],
        ["19", "Sakshi Jadhav", "Non - Technical (Competition of Performing Arts)", "State Level", "2nd Runner - up", "Trophy + Certificate", "Firodiya Karandak 2026"]
      ];

      const ROWS_24_25 = [
        ["1", "Pranav Kale, Gautam Bhagat, Chetan Indlukar", "La Trobe TIGS", "INTERNATIONAL", "Secured 400 AUD Funding", "Cash Prize and certificate"],
        ["2", "Parth Singhal", "La Trobe TIGS", "INTERNATIONAL", "Secured 500 AUD Funding", "Cash Prize and certificate"],
        ["3", "&nbsp;", "La Trobe TIGS", "INTERNATIONAL", "Secured 400 AUD Funding", "Cash Prize and certificate"],
        ["4", "&nbsp;", "La Trobe TIGS", "INTERNATIONAL", "Secured 400 AUD Funding", "Cash Prize and certificate"],
        ["5", "Rutuj Dhongade", "Bluebit Hackathon", "National", "Hackathon 2nd Runner up", "Certificate and Cash Prize"],
        ["6", "Sairaj Deshmukh", "Blue bit Hackathon 2025", "NATIONAL", "3rd rank", "cash prize and certificate"],
        ["7", "Pratham Mali", "President of GFG Student Chapter", "NATIONAL", "Shortlisted as President of GFG Student Chapter through rigorius interview process", "-"],
        ["8", "Manthan Vijay Barhate", "INDO-ML Datathon", "National Level", "10th Rank (AIR)", "Cash prize and Certificate"],
        ["9", "Manthan Vijay Barhate", "Vultr Cloud Innovate Hackathon", "National Level", "40th Rank", "Certificate & GFG Premium"],
        ["10", "Soham Devidas Mhatre", "INDO-ML Datathon", "National Level", "AIR 10", "Cash prize,Travel Grant and certificate"],
        ["11", "Soham Devidas Mhatre", "Vultr Cloud Innovate Hackathon", "National Level", "AIR 40", "Certificate and GFG Premium"],
        ["12", "Jivan Santosh Karande", "Fintech Product Strategy Competition by Master's Union", "National Level", "AIR 10", "Certificate"],
        ["13", "Manthan Vijay Barhate", "PICT Datathon", "State Level", "1st Rank", "Cash prize and Certificate"],
        ["14", "Atharva Rajesh Kamtalwar", "Best Paper Award in IEEE Scopus Conference", "International Level", "Best Paper Award for the Paper - A Hybrid CNN-GLCM Framework for Fetal Brain Abnormality Detection in Low-Quality Images", "Certificate"],
        ["15", "Aryan Ajay Agarkar", "Best Paper Award in IEEE Scopus Conference", "International Level", "Best Paper Award for the Paper - A Hybrid CNN-GLCM Framework for Fetal Brain Abnormality Detection in Low-Quality Images", "Certificate"],
        ["16", "Anish Patade", "Techfiesta Hackathon 2025", "International", "3rd Prize", "Trophy, certificate and cash prize"],
        ["17", "Manthan Vijay Barhate", "MLSC Datathon", "State Level", "2nd Rank", "Cash prize and Certificate"],
        ["18", "Soham Devidas Mhatre", "PICT Datathon", "State Level", "2nd Rank", "Cash prize and certificate"],
        ["19", "Soham Devidas Mhatre", "MLSC Datathon", "State Level", "2nd Rank", "Cash prize and certificate"],
        ["20", "Jivan Santosh Karande", "PCMC Youth Icon", "State Level", "3rd Rank", "Cash prize RS. 12,000, Trophy, Certificate, Goodies"],
        ["21", "Jivan Santosh Karande", "Vinodottam Karandak 2024 Best Writing Award", "State Level", "1st Prize", "Cash prize RS. 3,000 , Trophy, Certificate"],
        ["22", "Atharva Rajesh Kamtalwar", "MLSC Datathon", "State Level", "3rd Rank", "Cash prize and certificate"],
        ["23", "Anish Patade", "Hackmatrix Hackathon 2025", "Institute", "Winner", "Cash prize, certificates and goodies"],
        ["24", "Anish Patade", "CODIGO coding contest 2024", "Institute", "3rd Prize", "Cash prize and certificates"],
        ["25", "Manthan Vijay Barhate", "Cavista Hackathon", "Institute Level", "4th Rank (Special Recognition)", "Cash prize and Certificate"],
        ["26", "Soham Devidas Mhatre", "Cavista Hackathon", "Institute Level", "4th Rank (Special Recognition)", "Cash prize 15K and certificate"],
        ["27", "Soham Devidas Mhatre", "Hactopia by ACM Pccoe", "Institute Level", "Rank 1", "Certifcate,Cash Prize and Headphones"]
      ];

      const ROWS_TY = [
        ["1", "Varad Sawant", "Japanese Language Examination", "The Japan Foundation", "JLPT N5 Certificate"],
        ["2", "Sana Sampson", "International Piano Examination", "Trinity College London", "Grade 8 (Piano) Certificate"],
        ["3", "Dhanashree Yadav", "Japanese Language Examination", "The Japan Foundation", "JLPT N5 Certificate"],
        ["4", "Pranav Kale", "Smart India Hackathon 2023", "Kolhapur Institute of Technology, Kolhapur", "Participant & witnessed the final round, won the Trophy with certificate"],
        ["5", "Gautam Bhagat", "Smart India Hackathon 2023", "Kolhapur Institute of Technology, Kolhapur", "Participant & witnessed the final round, won the Trophy with certificate"],
        ["6", "Shaikh Zavi", "Japanese Language Examination", "The Japan Foundation", "JLPT N5 Certificate"],
        ["7", "Atharva Joshi", "Prose & code best speaker competition", "Josh Software, Pune", "First Place"],
        ["8", "Dhanashree Yadav", "INNOSPARK Technical", "Chandigarh University", "Participant"],
        ["9", "Ayush Dongardive", "'FestX'", "E&TC Dept., PCCOE", "2nd Runner Up"]
      ];

      const ROWS_SY = [
        ["1", "Pranav Ukhade", "PCCOE Champions Quiz", "PCCOE", "Winner"],
        ["2", "Pranav Ukhade", "Auction Avenue", "Scit", "Winner"],
        ["3", "Nishka Salunkhe", "Hobby Exhibition", "PCCOE", "Certificate"],
        ["4", "Pranav Ukhade <br>Prajyot Kale <br> Vinay Sawant <br> Abhishek Gangurde", "Ai Tools Used In The Industry And Chandrayan -3", "PCCOE", "Winner"],
        ["5", "Shravani Deshpande", "Ai Tools Used In The Industry And Chandrayan -3", "PCCOE", "Runner"],
        ["6", "Yukta Joshi", "German A1 Certification", "PCCOE", "Certificate"],
        ["7", "Sushant Kabra", "Debate Competition", "PCCOE Green Club", "Winner"],
        ["8", "Swetank Raut", "Debate Competition", "PCCOE Green Club", "Runner"],
        ["9", "Shrinivas Kulkarni", "Aws Cloud-Foundations, Aws Knowledge: Cloud Essentials", "PCCOE,AWS", "Completion Badges"],
        ["10", "Swetank Raut", "Aws Cloud-Foundation, Ml", "IIT Bombay Techfest", "Badges"]
      ];

      function mountRows(tbodyId, rows) {
        const el = document.getElementById(tbodyId);
        if (!el) return;
        el.innerHTML = rows.map(r => `<tr>${r.map(c => `<td>${c}</td>`).join("")}</tr>`).join("");
      }

      mountRows("ach2526Body", ROWS_25_26);
      mountRows("ach2425Body", ROWS_24_25);
      mountRows("achTyBody", ROWS_TY);
      mountRows("achSyBody", ROWS_SY);
    })();
  </script>
</body>

</html>
