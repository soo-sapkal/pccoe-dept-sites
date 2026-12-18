<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'E&TC Student Awards - Patents, Robocon & Sports | PCCOE';
$pageDescription = 'Student achievements in Avishkar, SIH, Robocon, Formula Bharat, SAE Drone, IEEE SPS, and GATE.';
$pageKeywords = 'student achievements, Avishkar, Robocon, SIH, PCCOE E&TC';
$sidebarSection = 'student';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>
  <?php include __DIR__ . '/partials/header.php'; ?>
  <section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
    <div class="elem-container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i>
          Home</a> <span class="breadcrumb-sep">/</span> <a href="student-development-welfare.php">Student Corner</a>
        <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Student Achievements</span>
      </nav>
      <h1 class="page-title">Student Achievements</h1>
      <p class="page-subtitle">National &amp; international recognitions across IEEE SPS, Avishkar, Smart India
        Hackathon, Robocon, Formula Bharat, and GATE</p>
    </div>
  </section>
  <div class="elem-container">
    <div class="internal-page-grid">
      <?php include __DIR__ . '/partials/sidebar.php'; ?>
      <main class="page-article" id="main-content" tabindex="-1">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"></i> E&amp;TC - Student Achievements</h2>
          </div>
          <div class="faculty-search-bar">
            <div class="faculty-search-box"><i aria-hidden="true" class="fa-solid fa-magnifying-glass"></i><input
                class="faculty-search-input" data-filter-input="#achTable tbody tr"
                placeholder="Search competitions, teams, awards..." type="text" /><button aria-label="Clear search"
                class="faculty-search-clear" type="button"><i class="fa-solid fa-xmark"></i></button></div>
          </div>
          <div class="bos-table-wrap table-responsive mb-4">
            <table class="bos-table" id="achTable">
              <caption class="visually-hidden">E&amp;TC - Student Achievements (Category / Team / Initiative,
                Achievement / Recognition)</caption>
              <thead>
                <tr>
                  <th style="width: 34%;">Category / Team / Initiative</th>
                  <th>Achievement / Recognition</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="fw-bold">IEEE Young Professionals Funding – TinyML Workshop (2026)</td>
                  <td>Received $250 funding for conducting “Young Professionals in the Making: A Hands-On TinyML
                    Workshop.”</td>
                </tr>
                <tr>
                  <td class="fw-bold">State Level Avishkar Competition – SPPU (2026)</td>
                  <td>First Prize – State Level for the project “Wireless Landmine Friend or Foe Authentication System.”
                    The project progressed through multiple competitive rounds among nearly 7000 projects.</td>
                </tr>
                <tr>
                  <td class="fw-bold">IEEE SPS PCCOE Student Chapter (2026)</td>
                  <td>Received Best Chapter Award (2025) for membership growth and impactful technical events.</td>
                </tr>
                <tr>
                  <td class="fw-bold">International Rover Challenge (IRC) 2026 – Kartikeya 2.0</td>
                  <td>World Rank 12 at the International Rover Challenge and awarded “Best Emerging Team of the Year.”
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">Formula Bharat 2025 – Team Kratos Racing</td>
                  <td>Overall Winner – First Prize, including wins in Dynamics, Endurance, Efficiency, Skidpad,
                    Acceleration, Autocross, and Cost &amp; Manufacturing, with Business Plan (3rd Prize) and special
                    awards such as Best Driver and Cleanest Pit.</td>
                </tr>
                <tr>
                  <td class="fw-bold">La Trobe University – TIGC Grant (2025)</td>
                  <td>International participation with AUD $200 funding (~₹11,487) under the Technology Infusion Grand
                    Innovation Challenge.</td>
                </tr>
                <tr>
                  <td class="fw-bold">SIH 2025</td>
                  <td>E&amp;TC students’ team was Finalist in Smart India Hackathon 2025.</td>
                </tr>
                <tr>
                  <td class="fw-bold">Team Maverick – SAE ADC WEST 2025</td>
                  <td>World Ranking 10, Mission Requirement Rank 4, Design Report Rank 16 at the international
                    competition.</td>
                </tr>
                <tr>
                  <td class="fw-bold">IEEE SPS Membership Growth Reward (2024)</td>
                  <td>Received $250 reward from IEEE for significant membership growth and student chapter activities.
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">Team Maverick – SAE Aero Design Challenge 2024 (USA)</td>
                  <td>4th Place in Mission Requirements at international aero design competition in California.</td>
                </tr>
                <tr>
                  <td class="fw-bold">Team Maverick (2023)</td>
                  <td>AIR 1 Rank in the national drone development competition SAE Drone Development Challenge 2023.
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">Team Solarium (2023)</td>
                  <td>AIR 3 – Electric Solar Vehicle Championship (ESVC) and AIR 1 – National Solar Vehicle Challenge
                    (NSVC).</td>
                </tr>
                <tr>
                  <td class="fw-bold">Team Kratos</td>
                  <td>International participation at Hockenheim ring, Germany - Formula Student Electric – Germany 2023.
                  </td>
                </tr>
                <tr>
                  <td class="fw-bold">SIH 2023</td>
                  <td>Winner – AIR 1 with ₹1,00,000 prize in Smart India Hackathon 2023 – Hardware Edition.</td>
                </tr>
                <tr>
                  <td class="fw-bold">COEP MindSpark 2024 – MicroApps</td>
                  <td>Winner at state-level technical competition.</td>
                </tr>
                <tr>
                  <td class="fw-bold">COEP MindSpark 2024 – Electrade</td>
                  <td>Runner-Up at state-level technical competition.</td>
                </tr>
                <tr>
                  <td class="fw-bold">Team Automatons</td>
                  <td>Runner-Up in the national robotics competition DD Robocon India 2024.</td>
                </tr>
                <tr>
                  <td class="fw-bold">EdgeAI Innovation Challenge 2024</td>
                  <td>Prototype presented in Stage II and shortlisted for advanced evaluation rounds at national level
                    competition.</td>
                </tr>
                <tr>
                  <td class="fw-bold">E-BAJA SAEINDIA 2023</td>
                  <td>All India Rank 2 (AIR-2) in the national motorsport competition.</td>
                </tr>
                <tr>
                  <td class="fw-bold">La Trobe University - Team Saviours – TIGC Grant (2022)</td>
                  <td>Received AUD $200 grant for the project “Accident Impact Reducing Road Dividers.”</td>
                </tr>
                <tr>
                  <td class="fw-bold">La Trobe University - Team Titans – TIGC Grant (2022)</td>
                  <td>Received AUD $1000 grant for the project “Smart Solar Street Lamp.”</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="text-center">
            <div class="gallery-card d-inline-block mb-3" style="max-width: 720px;"
              data-lightbox-caption="Avishkar 2025-26 State Level First Prize"
              data-lightbox-src="assets/images/avishkar-first-prize-2025-26.webp">
              <img alt="Avishkar 2025-26 State Level First Prize" class="img-fluid rounded border shadow-sm"
                decoding="async" loading="lazy" src="assets/images/avishkar-first-prize-2025-26.webp"
                style="cursor: zoom-in;" />
            </div>
            <p class="text-secondary mb-0"><strong>Avishkar 2025–26 Success:</strong> E&amp;TC department of Pimpri
              Chinchwad College of Engineering won the first prize at the State-Level Avishkar Competition representing
              Savitribai Phule Pune University (SPPU), chosen from approximately 7,000 entries.</p>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"></i> Motorsports Teams at PCCOE Pune</h2>
          </div>

          <div class="mb-4 pb-4 border-bottom">
            <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Team Automatons — DD Robocon India 2024</h3>
            <p class="text-secondary small mb-3">Pimpri Chinchwad College of Engineering (PCCOE) Team Automatons in
              Pune, Maharashtra – Runner-Up in the DD Robocon India 2024.</p>
            <div class="row row-cols-1 row-cols-md-2 g-3">
              <div class="col">
                <div class="gallery-card" data-lightbox-caption="Team Automatons - DD Robocon India 2024 Runner-Up"
                  data-lightbox-src="assets/images/achievements/team-automatons-robocon-2024.webp">
                  <img alt="Team Automatons - DD Robocon India 2024 Runner-Up" class="gallery-thumb" decoding="async"
                    loading="lazy" src="assets/images/achievements/team-automatons-robocon-2024.webp" />
                  <div class="gallery-caption">Team Automatons — DD Robocon India 2024 Runner-Up</div>
                </div>
              </div>
              <div class="col">
                <div class="gallery-card" data-lightbox-caption="Team Automatons Robotics Showcase"
                  data-lightbox-src="assets/images/achievements/team-automatons-robotics-showcase.webp">
                  <img alt="Team Automatons Robotics Showcase" class="gallery-thumb" decoding="async" loading="lazy"
                    src="assets/images/achievements/team-automatons-robotics-showcase.webp" />
                  <div class="gallery-caption">Team Automatons Robotics Showcase</div>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-4 pb-4 border-bottom">
            <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">NIDAR 2026: Silver Winner in Disaster
              Management (Team Maverick)</h3>
            <div class="row g-3 align-items-center">
              <div class="col-md-6">
                <div class="gallery-card"
                  data-lightbox-caption="NIDAR 2026: Silver Winner in Disaster Management (Team Maverick)"
                  data-lightbox-src="assets/images/achievements/team-maverick-nidar-2026.webp">
                  <img alt="NIDAR 2026: Silver Winner in Disaster Management (Team Maverick)"
                    class="img-fluid rounded border shadow-sm w-100" decoding="async" loading="lazy"
                    src="assets/images/achievements/team-maverick-nidar-2026.webp" style="cursor: zoom-in;" />
                </div>
              </div>
              <div class="col-md-6">
                <p class="text-secondary mb-0">Team Maverick received a cash prize of Rs 4 lakhs and electronic
                  components worth Rs 3 lakhs at NIDAR 2026. The team is led by Third Year E&amp;TC students Ritik Lipte
                  and Nimisha Halabe.</p>
              </div>
            </div>
          </div>

          <div>
            <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Team SOLARIUM: ISIE-Electric Solar Vehicle
              Championship 2023-ESVC 3000+</h3>
            <div class="row g-3 align-items-center">
              <div class="col-md-6">
                <div class="gallery-card" data-lightbox-caption="Team Solarium - ISIE ESVC 3000+"
                  data-lightbox-src="assets/images/achievements/team-solarium-esvc-2023.webp">
                  <img alt="Team Solarium - ISIE ESVC 3000+" class="img-fluid rounded border shadow-sm w-100"
                    decoding="async" loading="lazy" src="assets/images/achievements/team-solarium-esvc-2023.webp"
                    style="cursor: zoom-in;" />
                </div>
              </div>
              <div class="col-md-6">
                <h4 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy);">Achievements</h4>
                <ul class="small text-secondary mb-0 ps-3">
                  <li>Second Runner Up</li>
                  <li>Best Solar Performance</li>
                  <li>Best Vehicle Interior &amp; Exterior</li>
                  <li>Best Design Award</li>
                  <li>Runner Up B-plan &amp; Cost Award</li>
                  <li>Runner Up Endurance Award</li>
                  <li>Runner Up Cross Pad Award</li>
                </ul>
              </div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"></i> Higher Study Cell Achievements
            </h2>
          </div>
          <div class="text-center">
            <div class="gallery-card d-inline-block" style="max-width: 720px;"
              data-lightbox-caption="Higher Study Cell: GATE Qualified Students 2024"
              data-lightbox-src="assets/images/achievements/gate-qualified-students-2024.webp">
              <img alt="Higher Study Cell: GATE Qualified Students 2024" class="img-fluid rounded border shadow-sm"
                decoding="async" loading="lazy" src="assets/images/achievements/gate-qualified-students-2024.webp"
                style="cursor: zoom-in;" />
              <div class="gallery-caption">Higher Study Cell — GATE Qualified Students (2024)</div>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"></i> Professional Chapter Achievements</h2>
          </div>
          <div class="row g-4">
            <div class="col-md-6">
              <article class="glance-card h-100">
                <div class="gallery-card border-0 rounded-0"
                  data-lightbox-caption="IEEE Best Student Chapter Award of the Year 2025"
                  data-lightbox-src="assets/images/achievements/ieee-sps-best-student-chapter-2025.jpg">
                  <img alt="IEEE SPS Best Student Chapter Award 2025" class="gallery-thumb" decoding="async"
                    loading="lazy" src="assets/images/achievements/ieee-sps-best-student-chapter-2025.jpg" />
                </div>
                <div class="glance-content">
                  <h3 class="glance-title">IEEE Best Student Chapter Award 2025</h3>
                  <p class="glance-text mb-0">PCCOE IEEE Signal Processing Society (SPS) Student Branch Chapter formed
                    by E&amp;TC Department won <strong>IEEE Best Student Chapter Award of the Year 2025</strong>.</p>
                </div>
              </article>
            </div>
            <div class="col-md-6">
              <article class="glance-card h-100">
                <div class="gallery-card border-0 rounded-0"
                  data-lightbox-caption="2023 IEEE SPS Online Seasonal School on Explainable AI"
                  data-lightbox-src="assets/images/achievements/ieee-sps-explainable-ai-school-2023.jpg">
                  <img alt="IEEE SPS Seasonal School on Explainable AI" class="gallery-thumb" decoding="async"
                    loading="lazy" src="assets/images/achievements/ieee-sps-explainable-ai-school-2023.jpg" />
                </div>
                <div class="glance-content">
                  <h3 class="glance-title">2023 IEEE SPS Seasonal School Funding</h3>
                  <p class="glance-text mb-0">Received funding of US$2000 from IEEE for 2023 IEEE SPS Online Seasonal
                    School on <strong>“Explainable AI for Signal and Image Processing”</strong>.</p>
                </div>
              </article>
            </div>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-file-pdf"></i> Students Participation and Awards in
              Various National, International Events</h2>
          </div>
          <div class="p-3 rounded-3 border bg-light d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
              <h3 class="h6 fw-bold mb-1" style="color: var(--pccoe-navy);">Event Participation &amp; Awards Record</h3>
              <p class="small text-secondary mb-0">Complete list of student participation and recognitions at national
                &amp; international technical events.</p>
            </div>
            <a class="glance-btn" href="assets/pdf/Event-Participants-List.pdf" rel="noopener" target="_blank"><i
                class="fa-solid fa-file-pdf"></i> Click Here to See Details</a>
          </div>
        </section>
      </main>
    </div>
  </div>
  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>