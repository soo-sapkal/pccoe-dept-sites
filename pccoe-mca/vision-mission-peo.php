<?php
$pageTitle = 'MCA Vision, Mission & PEOs – PCCOE Pune Department';
$pageDescription = 'Explore the Vision, Mission, 4 Program Educational Objectives (PEOs), and 12 Program Outcomes (POs) of PCCOE MCA Department.';
$pageKeywords = 'MCA Vision Mission PEO, PCCOE MCA Program Outcomes, Outcome Based Education MCA';
$ogUrl = 'https://mca.pccoepune.com/vision-mission-peo.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

  <!-- ========================================================================
       PAGE HEADER BANNER (Breadcrumb & Title)
       ======================================================================== -->
  <section class="page-header-banner" aria-label="Page Title &amp; Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span>About Us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Vision Mission PEO</span>
      </nav>
      <h1 class="page-title">Vision, Mission &amp; PEOs</h1>
      <p class="page-subtitle">Outcome-based educational goals, Program Educational Objectives (PEOs), and Program Outcomes (POs) guiding the MCA programme.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <!-- Jump Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <a href="#visionMission" class="metric-card h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-paper-plane"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">Vision &amp; Mission</div>
                <div class="small text-muted">Guiding Principles</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#peos" class="metric-card accent-gold h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-list-check"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">PEOs (4)</div>
                <div class="small text-muted">Program Educational Objectives</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#pos" class="metric-card accent-cyan h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-graduation-cap"></i></div>
              <div>
                <div class="fw-bold" style="color: var(--pccoe-navy-darkest);">POs (12)</div>
                <div class="small text-muted">Program Outcomes</div>
              </div>
            </a>
          </div>
        </div>

        <!-- Vision & Mission -->
        <section class="content-card" id="visionMission">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-eye"></i> Vision &amp; Mission</h2>
            <span class="content-card-badge">Core Philosophy</span>
          </div>

          <div class="mb-4">
            <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--pccoe-navy-darkest);">
              <i class="fa-solid fa-eye text-warning me-2"></i> Vision
            </h3>
            <blockquote style="font-size: 0.98rem; line-height: 1.65; background: #fffbeb; border-left: 4px solid var(--pccoe-gold-primary); padding: 14px 18px; border-radius: 6px; color: var(--pccoe-navy-darkest); margin: 0;">
              To be a renowned hub in Computer Application education dedicated to provide Ethical, Sustainable, and Value-Added Education, nurturing skilled professionals equipped for successful careers in the digital world.
            </blockquote>
          </div>

          <div>
            <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">
              <i class="fa-solid fa-bullseye text-primary me-2"></i> Mission
            </h3>
            <div class="mission-pillar-list">
              <div class="mission-pillar-item">
                <span class="mission-tag">M1</span>
                <div class="mission-text">Cultivate a responsive community that addresses the evolving needs of society by providing essential learning environment and culture</div>
              </div>
              <div class="mission-pillar-item m2">
                <span class="mission-tag">M2</span>
                <div class="mission-text">Empower students with the right Attitude, Skills, and Knowledge by providing a comprehensive curriculum in computer applications development and management</div>
              </div>
              <div class="mission-pillar-item m3">
                <span class="mission-tag">M3</span>
                <div class="mission-text">Foster the growth of globally competent and thoughtful graduates, researchers, and entrepreneurs who excel in demanding scenarios</div>
              </div>
            </div>
          </div>
        </section>

        <!-- Accordion Toolbar -->
        <div class="section-toggle-toolbar">
          <div class="section-toggle-info">
            <i class="fa-solid fa-layer-group"></i>
            <span>Program Educational Objectives &amp; Outcomes</span>
          </div>
          <div class="section-toggle-actions">
            <button type="button" class="section-toggle-btn" id="expandAllBtn"><i class="fa-solid fa-angles-down"></i> Expand All</button>
            <button type="button" class="section-toggle-btn" id="collapseAllBtn"><i class="fa-solid fa-angles-up"></i> Collapse All</button>
          </div>
        </div>

        <!-- PEOs -->
        <section class="collapsible-card open" id="peos">
          <button class="collapsible-trigger" type="button" aria-expanded="true" aria-controls="peos-body">
            <div class="collapsible-trigger-content">
              <h2 class="collapsible-title"><i class="fa-solid fa-tasks"></i> Program Educational Objectives (PEOs)</h2>
              <span class="content-card-badge">4 Objectives</span>
            </div>
            <div class="collapsible-chevron-box"><i class="fa-solid fa-chevron-down"></i></div>
          </button>
          <div class="collapsible-body" id="peos-body">
            <div class="outcomes-grid">
              
            <div class="outcome-card">
              <div class="outcome-tag">PEO 1</div>
              <div class="outcome-desc">The post graduates of the program will be able to apply computer application development fundamentals in their profession.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PEO 2</div>
              <div class="outcome-desc">The post graduates of the program will be able to demonstrate the analytical and technical competencies in computer applications all through their careers.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PEO 3</div>
              <div class="outcome-desc">The post graduates of the program will be able to exhibit professional skills and life-long learning as an employee and /or as an entrepreneur</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PEO 4</div>
              <div class="outcome-desc">The post graduates of the program will be able to demonstrate the social values in their professional careers.</div>
            </div>
            </div>
          </div>
        </section>

        <!-- POs -->
        <section class="collapsible-card open" id="pos">
          <button class="collapsible-trigger" type="button" aria-expanded="true" aria-controls="pos-body">
            <div class="collapsible-trigger-content">
              <h2 class="collapsible-title"><i class="fa-solid fa-graduation-cap"></i> Program Outcomes (POs)</h2>
              <span class="content-card-badge">12 Outcomes</span>
            </div>
            <div class="collapsible-chevron-box"><i class="fa-solid fa-chevron-down"></i></div>
          </button>
          <div class="collapsible-body" id="pos-body">
            <p class="fw-bold mb-3" style="color: var(--pccoe-navy-darkest);">Students in the Programme will attain:</p>
            <div class="outcomes-grid">
              
            <div class="outcome-card">
              <div class="outcome-tag">PO 1</div>
              <div class="outcome-desc">An ability to apply knowledge of computing fundamentals, programming concepts, mathematics and management in the field of computer applications.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 2</div>
              <div class="outcome-desc">An ability to identify, analyze and formulate the computing requirements appropriate to its solution.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 3</div>
              <div class="outcome-desc">An ability to design and develop computer-based system, process, component, or program to meet requirements with consideration to the real life problem.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 4</div>
              <div class="outcome-desc">An ability to use analytical and technical skills to interpret data and provide suitable solutions.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 5</div>
              <div class="outcome-desc">An ability to use the new techniques, skill and tools necessary for computing practices.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 6</div>
              <div class="outcome-desc">An ability to understand professional, legal, social responsibilities and ethical values.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 7</div>
              <div class="outcome-desc">The ability of lifelong and self-motivated learning in the pursuit of knowledge for either personal or professional reasons.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 8</div>
              <div class="outcome-desc">An ability to manage the projects through the appropriate project management techniques.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 9</div>
              <div class="outcome-desc">An ability to communicate effectively in verbal, technical writing and formal means with range of audiences.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 10</div>
              <div class="outcome-desc">An ability to understand the IT needs of Industrial environment and the impact of computational solutions in a global, economic, environmental and societal context.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 11</div>
              <div class="outcome-desc">An ability to get readiness to collaborate in a multidisciplinary team.</div>
            </div>

            <div class="outcome-card">
              <div class="outcome-tag">PO 12</div>
              <div class="outcome-desc">Ability to exhibit skills for creating value/opportunity for the betterment of the individual and society at large.</div>
            </div>
            </div>
          </div>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
