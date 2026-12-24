<?php
$pageTitle = 'AI & ML Engineering Department - PCCOE Pune | About Us';
$pageDescription = 'Learn about PCCOE\'s AI & ML Engineering department. Vision, mission, PEOs, POs, and PSOs for B.Tech students. NAAC A grade autonomous institute in Pune.';
$pageKeywords = 'PCCOE AI ML department, B.Tech AI ML Pune, vision and mission, PEOs, POs, PSOs, NAAC A grade, autonomous engineering institute, PCCOE CSE AIML, technical education';
$extraHead = '<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>';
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
        <span class="breadcrumb-current">About Department</span>
      </nav>
      <h1 class="page-title">About Department</h1>
      <p class="page-subtitle">
        Department of Computer Science &amp; Engineering (Artificial Intelligence and Machine Learning) &mdash; Vision, Mission, Program Highlights, PEOs, POs, PSOs &amp; DAB.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- 1. ABOUT DEPARTMENT -->
        <section class="content-card" id="about-dept">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-building-columns" aria-hidden="true"></i> ABOUT DEPARTMENT
            </h2>
          </div>
          <div class="row g-4 align-items-center">
            <div class="col-lg-8">
              <p class="lead-paragraph mb-0" style="text-align: justify;">
                The Department of <strong>Computer Science &amp; Engineering(Artificial Intelligence and Machine Learning)</strong> at PCCOE aim to be one of the leading program to provide value-added quality education in Computer Science and Engineering with specialization in Artificial Intelligence and Machine Learning. The department plans efforts to develop technically proficient CSE graduates by disseminating in-depth knowledge of various domains. Moreover, the department cater holistic development of our students by providing conducive environment for academics and research, state-of-the-art curriculum, modern infrastruture, activities for co-curricular/extra-curricular development. Involvement of various stakeholders from Education, Industry, other sectors help us to build skilled and ethically responsible engineers in order to serve the society at large.
              </p>
            </div>
            <div class="col-lg-4">
              <div class="aiml-lottie-box">
                <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_zrqthn6o.json"
                  background="transparent" speed="1" style="width: 240px; height: 240px;" loop autoplay></lottie-player>
              </div>
            </div>
          </div>
        </section>

        <!-- Curriculum & Governance Section Banner -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 px-4 py-3 mb-3 rounded-3 shadow-sm"
          style="background: linear-gradient(135deg, var(--pccoe-navy-darkest) 0%, var(--pccoe-navy) 100%); border-left: 4px solid var(--pccoe-gold-primary); color: #ffffff;">
          <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-layer-group text-warning fs-5" aria-hidden="true"></i>
            <span class="fw-bold text-uppercase" style="letter-spacing: 0.04em; font-size: 0.95rem;">Curriculum &amp; Governance Sections</span>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="#program-highlights" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: rgba(255,255,255,0.14); color: #fff;">Highlights</a>
            <a href="#vision-mission" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: rgba(255,255,255,0.14); color: #fff;">Vision &amp; Mission</a>
            <a href="#peos" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: rgba(255,255,255,0.14); color: #fff;">PEOs</a>
            <a href="#pos" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: rgba(255,255,255,0.14); color: #fff;">POs</a>
            <a href="#psos" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: rgba(255,255,255,0.14); color: #fff;">PSOs</a>
            <a href="#dab" class="badge rounded-pill text-decoration-none px-3 py-2" style="background: rgba(255,255,255,0.14); color: #fff;">DAB</a>
          </div>
        </div>

        <div id="aboutAccordionContainer">

          <!-- 2. PROGRAM HIGHLIGHTS -->
          <div class="faculty-accordion-item open mb-3" id="program-highlights">
            <button type="button" class="faculty-accordion-header" aria-expanded="true">
              <span><i class="fa-solid fa-sparkles me-2 text-warning"></i> PROGRAM HIGHLIGHTS</span>
              <i class="fa-solid fa-chevron-down accordion-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="outcomes-grid" style="grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr));">
                <div class="outcome-card"><div class="outcome-desc">Builds a solid foundation in advanced technologies of machine learning through industry-oriented curriculum.</div></div>
                <div class="outcome-card"><div class="outcome-desc">&lsquo;Industry-Academia Collaboration Framework&rsquo; encourages students to Learn, Collaborate and Discover.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Exposure of In-house Incubation Cell nurturing various Startups.</div></div>
                <div class="outcome-card"><div class="outcome-desc">The graduates of the program can pursue higher education and research at premier national or international universities with a great future in research.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Strong emphasis on Project, Labs, and Case Study based learning.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Opportunity to gain expertise in advanced topics such as robotics, machine learning components, intelligent reasoning, deep learning, pattern recognition, computer vision, cognitive computing, human-computer interaction, various AI tools and technologies etc.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Hands-on with industry projects and sessions by industry experts.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Acquire ability to design models, intelligent solutions in variety of domains &amp; business applications.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Unique in-depth learning on emerging technologies.</div></div>
                <div class="outcome-card"><div class="outcome-desc">Student participation in global competitions.</div></div>
              </div>
              <!-- Preserved commented-out Program Overview block from source about_dept -->
              <!--
              Program Overview:
              This course is best suited for students seeking to build world-class expertise in Artificial Intelligence and Machine Learning...
              The Student shall be:
              - Able to apply AI/ML methods, techniques and tools to the applications.
              - Explore the practical components of developing AI apps and platforms.
              - Demonstrate strong problem-solving and analytical skills as this degree requires proficiency in mathematics.
              - Able to acquire the ability to design intelligent solutions for various business problems in a variety of domains and business applications.
              - Explore fields such as neural networks, natural language processing, robotics, deep learning, computer vision, reasoning and problem-solving.
              - Identify logic and reasoning methods from a computational perspective, learn about agent, search, probabilistic models, perception and cognition, and machine learning.
              - Able to target focused career prospects.
              Program Highlights (legacy): Stringent & disciplined academics; Quality placements.
              -->
            </div>
          </div>

          <!-- 3. VISION AND MISSION -->
          <div class="faculty-accordion-item open mb-3" id="vision-mission">
            <button type="button" class="faculty-accordion-header" aria-expanded="true">
              <span><i class="fa-solid fa-bullseye me-2 text-warning"></i> VISION AND MISSION</span>
              <i class="fa-solid fa-chevron-down accordion-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <!-- Preserved commented-out Lottie inside Vision & Mission:
              <lottie-player src="https://assets10.lottiefiles.com/packages/lf20_zrqthn6o.json" background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay></lottie-player>
              -->
              <div class="row g-3">
                <div class="col-md-5">
                  <div class="p-4 rounded h-100" style="background: linear-gradient(135deg, var(--pccoe-navy-wash) 0%, #ffffff 100%); border: 1px solid var(--pccoe-navy-subtle); border-left: 4px solid var(--pccoe-navy);">
                    <h4 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);"><i class="fa-solid fa-eye me-2 text-primary"></i> Vision</h4>
                    <p class="mb-0" style="color: var(--text-secondary); line-height: 1.7;">
                      To be a leading hub for AI &amp; ML education and research, producing technically competent CSE professionals with ethical and social responsibility.
                    </p>
                  </div>
                </div>
                <div class="col-md-7">
                  <div class="p-4 rounded h-100" style="background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%); border: 1px solid var(--pccoe-gold-wash); border-left: 4px solid var(--pccoe-gold-primary);">
                    <h4 class="fw-bold mb-2" style="color: var(--pccoe-navy-darkest);"><i class="fa-solid fa-compass me-2 text-warning"></i> Mission</h4>
                    <ul class="mb-0 ps-3" style="color: var(--text-secondary); line-height: 1.7;">
                      <li class="mb-2">To develop technically competent and innovative computer science engineers with in-depth knowledge of Artificial Intelligence and Machine Learning.</li>
                      <li class="mb-2">To build ethically responsible, knowledgeable and skilled engineers to serve the needs of industry and society at large.</li>
                      <li>To provide conducive environment and opportunities for holistic development of students.</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 4. PROGRAM EDUCATIONAL OBJECTIVES (PEO'S) -->
          <div class="faculty-accordion-item open mb-3" id="peos">
            <button type="button" class="faculty-accordion-header" aria-expanded="true">
              <span><i class="fa-solid fa-award me-2 text-warning"></i> PROGRAM EDUCATIONAL OBJECTIVES (PEO'S)</span>
              <i class="fa-solid fa-chevron-down accordion-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="outcomes-grid">
                <div class="outcome-card">
                  <div class="outcome-tag">PEO-1</div>
                  <div class="outcome-desc">Graduates of the program will demonstrate world-class expertise in AI and ML and emerging technologies which help them to stands in crowd and grow careers in the technological era.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PEO-2</div>
                  <div class="outcome-desc">Graduates of the program will exhibit technical competency with learning attitude.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PEO-3</div>
                  <div class="outcome-desc">Graduates of the program will practice their professional career with ethical and social responsibilities.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PEO-4</div>
                  <div class="outcome-desc">Graduates of the program will demonstrate research aptitude and innovation throughout their career.</div>
                </div>
              </div>
            </div>
          </div>

          <!-- 5. PROGRAM OUTCOMES (PO'S) -->
          <div class="faculty-accordion-item mb-3" id="pos">
            <button type="button" class="faculty-accordion-header" aria-expanded="false">
              <span><i class="fa-solid fa-list-check me-2 text-warning"></i> PROGRAM OUTCOMES (PO'S)</span>
              <i class="fa-solid fa-chevron-down accordion-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="outcomes-grid">
                <div class="outcome-card"><div class="outcome-tag">PO-1</div><div class="outcome-title">Engineering knowledge</div><div class="outcome-desc">Apply the knowledge of mathematics, science, engineering fundamentals, and an engineering specialization to the solution of complex engineering problems.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-2</div><div class="outcome-title">Problem analysis</div><div class="outcome-desc">Identify, formulate, review research literature, and analyze complex engineering problems reaching substantiated conclusions using first principles of mathematics, natural sciences, and engineering sciences.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-3</div><div class="outcome-title">Design/development of solutions</div><div class="outcome-desc">Design solutions for complex engineering problems and design system components or processes that meet the specified needs with appropriate consideration for the public health and safety, and the cultural, societal, and environmental considerations.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-4</div><div class="outcome-title">Conduct investigations of complex problems</div><div class="outcome-desc">Use research-based knowledge and research methods including design of experiments, analysis and interpretation of data, and synthesis of the information to provide valid conclusions.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-5</div><div class="outcome-title">Modern tool usage</div><div class="outcome-desc">Create, select, and apply appropriate techniques, resources, and modern engineering and IT tools including prediction and modeling to complex engineering activities with an understanding of the limitations.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-6</div><div class="outcome-title">The engineer and society</div><div class="outcome-desc">Apply reasoning informed by the contextual knowledge to assess societal, health, safety, legal and cultural issues and the consequent responsibilities relevant to the professional engineering practice.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-7</div><div class="outcome-title">Environment and sustainability</div><div class="outcome-desc">Understand the impact of the professional engineering solutions in societal and environmental contexts, and demonstrate the knowledge of, and need for sustainable development.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-8</div><div class="outcome-title">Ethics</div><div class="outcome-desc">Apply ethical principles and commit to professional ethics and responsibilities and norms of the engineering practice.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-9</div><div class="outcome-title">Individual and team work</div><div class="outcome-desc">Function effectively as an individual, and as a member or leader in diverse teams, and in multidisciplinary settings.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-10</div><div class="outcome-title">Communication</div><div class="outcome-desc">Communicate effectively on complex engineering activities with the engineering community and with society at large, such as, being able to comprehend and write effective reports and design documentation, make effective presentations, and give and receive clear instructions.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-11</div><div class="outcome-title">Project management and finance</div><div class="outcome-desc">Demonstrate knowledge and understanding of the engineering and management principles and apply these to one&rsquo;s own work, as a member and leader in a team, to manage projects and in multidisciplinary environments.</div></div>
                <div class="outcome-card"><div class="outcome-tag">PO-12</div><div class="outcome-title">Life-long learning</div><div class="outcome-desc">Recognize the need for, and have the preparation and ability to engage in independent and life-long learning in the broadest context of technological change.</div></div>
              </div>
            </div>
          </div>

          <!-- 6. PROGRAM SPECIFIC OUTCOMES (PSO'S) -->
          <div class="faculty-accordion-item open mb-3" id="psos">
            <button type="button" class="faculty-accordion-header" aria-expanded="true">
              <span><i class="fa-solid fa-microchip me-2 text-warning"></i> PROGRAM SPECIFIC OUTCOMES (PSO'S)</span>
              <i class="fa-solid fa-chevron-down accordion-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="outcomes-grid">
                <div class="outcome-card">
                  <div class="outcome-tag">PSO-1</div>
                  <div class="outcome-desc">Graduates will be able to design and develop intelligent, efficient, and scalable computing solutions by applying Computer Science and AI-ML fundamentals.</div>
                </div>
                <div class="outcome-card">
                  <div class="outcome-tag">PSO-2</div>
                  <div class="outcome-desc">Graduates will be able to integrate AI&amp;ML with Robotics, cloud computing, cyber security, IoT, Agentic AI and other contemporary technologies to develop innovative, sustainable and secure applications.</div>
                </div>
              </div>
            </div>
          </div>

          <!-- 7. ADVISORY COMMITTEE (DEPARTMENT ADVISORY BOARD) (DAB) -->
          <div class="faculty-accordion-item open mb-3" id="dab">
            <button type="button" class="faculty-accordion-header" aria-expanded="true">
              <span><i class="fa-solid fa-people-group me-2 text-warning"></i> Advisory Committee (Department Advisory Board) (DAB)</span>
              <i class="fa-solid fa-chevron-down accordion-chevron"></i>
            </button>
            <div class="faculty-accordion-body">
              <div class="aiml-table-toolbar">
                <div class="input-group aiml-table-search">
                  <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                  <input type="search" class="form-control border-start-0 ps-0" data-table-filter="#dabTable"
                    placeholder="Search DAB member by name, organization, or role..." aria-label="Search DAB members">
                </div>
                <span class="table-count-pill" data-table-count="#dabTable">Showing 13 of 13</span>
              </div>

              <div class="table-responsive dab-table-wrap">
                <table class="table table-hover align-middle dab-table" id="dabTable">
                  <thead>
                    <tr>
                      <th>Name of the Member</th>
                      <th class="text-center" style="width: 240px;">Representative as - Category</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><strong>Dr. Govind N. Kulkarni</strong><br><span class="text-muted small">Director, PCCOE, Pune</span></td>
                      <td class="text-center"><span class="aiml-year-badge">Chairman</span></td>
                    </tr>
                    <tr>
                      <td><strong>Dr. Anuradha D. Thakare</strong><br><span class="text-muted small">Professor &amp; Head of Department CSE(AI&amp;ML), PCCOE, Pune</span></td>
                      <td class="text-center"><span class="aiml-year-badge">Secretary</span></td>
                    </tr>
                    <tr>
                      <td><strong>Dr. Pramod Patil</strong><br><span class="text-muted small">Dean Science and Technology, SPPU, Pune<br>Professor, Department of Computer Engineering, D.Y. Patil Institute of Technology, Pimpri, Pune</span></td>
                      <td class="text-center">Member (Academics)</td>
                    </tr>
                    <tr>
                      <td><strong>Dr. Yogesh Deshpande</strong><br><span class="text-muted small">Professor, Department of Information Technology, Vishwakarma Institute Of Information Technology, Pune</span></td>
                      <td class="text-center">Member (Academics)</td>
                    </tr>
                    <tr>
                      <td><strong>Dr. Sunita Jahirabadkar</strong><br><span class="text-muted small">Professor &amp; Head of Department, Department of Computer Engineering, Cummins College of Engineering for Women, Pune</span></td>
                      <td class="text-center">Member (Academics)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr Ambarish Deshpande</strong><br><span class="text-muted small">AI Enterprise Architect, LTIMindtree (insurance), Pune</span></td>
                      <td class="text-center">Member (Industry)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr. Pratap Sanap</strong><br><span class="text-muted small">Head of Research and Innovation, NeilsoftPvt Ltd, Pune</span></td>
                      <td class="text-center">Member (Research Organization)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr. Mandar Bhatwadekar</strong><br><span class="text-muted small">TCS Research, Pune</span></td>
                      <td class="text-center">Member (Research Organization)</td>
                    </tr>
                    <tr>
                      <td><strong>Dr. Amar Buchade</strong><br><span class="text-muted small">Chair IEEE Pune Section, Pune</span></td>
                      <td class="text-center">Member (Research Organization)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr. Jayesh Dave</strong><br><span class="text-muted small">Business Development Head, CnergeeTechnologies, Pune</span></td>
                      <td class="text-center">Member (Parent)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr. Nandkumar B. Mahajan</strong><br><span class="text-muted small">DGM Tata Motors Ltd., Pune</span></td>
                      <td class="text-center">Member (Parent)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr. Parth Singhal</strong><br><span class="text-muted small">Batch 2025 Student, Department of CSE(AI&amp;ML), PCCoE</span></td>
                      <td class="text-center">Member (Student Representative)</td>
                    </tr>
                    <tr>
                      <td><strong>Mr. Atharva Joshi</strong><br><span class="text-muted small">Batch 2025 Student, Department of CSE(AI&amp;ML), PCCoE</span></td>
                      <td class="text-center">Member (Student Representative)</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <p class="text-center text-muted py-3 mb-0" data-table-empty="#dabTable" style="display: none;">No matching DAB members found.</p>
            </div>
          </div>

        </div>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.PCCOE_UI) {
        window.PCCOE_UI.bindAccordion('#aboutAccordionContainer');
      }
    });
  </script>
</body>

</html>
