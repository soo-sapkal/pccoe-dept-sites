<?php
$mcaCurrentPage = basename(parse_url($_SERVER['REQUEST_URI'] ?? $_SERVER['PHP_SELF'] ?? 'index.php', PHP_URL_PATH) ?: 'index.php');
if ($mcaCurrentPage === '' || $mcaCurrentPage === '/') {
  $mcaCurrentPage = 'index.php';
}
$mcaIsActive = static function (array $pages) use ($mcaCurrentPage): bool {
  return in_array($mcaCurrentPage, $pages, true);
};
?>
<!-- ==========================================================================
     1. TOP UTILITY STRIP (Direct Contact, Quick Links & Accessibility)
     ========================================================================== -->
<a class="visually-hidden-focusable skip-to-content" href="#article-start">Skip to main content</a>
<header class="top-strip" role="region" aria-label="Top Contact and Admission Strip">
  <div class="container">
    <div class="top-strip-inner">

      <!-- Contact Highlights & Social Links -->
      <div class="top-contact-info">
        <div class="top-contact-item">
          <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
          <a href="tel:+919960984347" title="Call PCCOE Office">+91 - 9960984347</a>
        </div>
        <span class="strip-divider">|</span>
        <div class="top-contact-item">
          <i class="fa-solid fa-envelope" aria-hidden="true"></i>
          <a href="mailto:pccoeadmin@gmail.com" title="Email PCCOE Administration">pccoeadmin@gmail.com</a>
        </div>
        <div class="top-social-group">
          <a href="https://www.facebook.com/pages/PCCOE/725095680876531" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="Facebook" aria-label="PCCOE Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://www.linkedin.com/company/pccoe-pune?trk=biz-companies-cym" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="LinkedIn" aria-label="PCCOE LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="https://twitter.com/pccoe_pune" target="_blank" rel="noopener noreferrer" class="top-social-link"
            title="X (Twitter)" aria-label="PCCOE Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="https://www.instagram.com/pccoepune/" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="Instagram" aria-label="PCCOE Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA" target="_blank" rel="noopener noreferrer"
            class="top-social-link" title="YouTube" aria-label="PCCOE YouTube"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>

      <!-- Fast Institutional Links & Accessibility -->
      <div class="top-links">
        <a class="top-enquiry-link"
          href="https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck"
          target="_blank" rel="noopener noreferrer">
          <i class="fa-solid fa-bolt" aria-hidden="true"></i> Admission Enquiry
        </a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="http://www.pccoepune.com/nirf.php" target="_blank"
          rel="noopener noreferrer">NIRF</a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="http://sig.pccoepune.com/" target="_blank"
          rel="noopener noreferrer">SIG</a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="http://www.pccoepune.com/AlmaConnect.php" target="_blank"
          rel="noopener noreferrer">Alumni</a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="http://www.pccoepune.com/scholarship-details.php" target="_blank"
          rel="noopener noreferrer">Scholarships</a>

        <!-- Accessibility Switchers -->
        <div class="access-tools" title="Accessibility Adjustments">
          <button type="button" class="access-btn" id="fontDecrease" title="Decrease Font Size"
            aria-label="Decrease Font Size">A-</button>
          <button type="button" class="access-btn" id="fontReset" title="Normal Font Size"
            aria-label="Normal Font Size">A</button>
          <button type="button" class="access-btn" id="fontIncrease" title="Increase Font Size"
            aria-label="Increase Font Size">A+</button>
          <button type="button" class="access-btn" id="contrastToggle" title="Toggle High Contrast"
            aria-label="Toggle High Contrast"><i class="fa-solid fa-circle-half-stroke"></i></button>
        </div>
      </div>

    </div>
  </div>
</header>

<!-- ==========================================================================
     2. INSTITUTIONAL BRAND HEADER (Official PCCOE & MCA Identity)
     ========================================================================== -->
<section class="brand-header" role="banner">
  <div class="container">
    <div class="brand-header-grid">

      <!-- PCCOE Main Crest -->
      <div class="brand-logo-left">
        <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" class="logo-link"
          title="PCCOE Official Portal">
          <img src="assets/images/pccoe-logo.webp" alt="PCCOE LOGO" class="main-logo-img" width="300" height="300">
        </a>
      </div>

      <!-- Center Identity Text & Accreditation -->
      <div class="brand-text-center">
        <div class="trust-title">PIMPRI CHINCHWAD EDUCATION TRUST's (PCET)</div>
        <div class="college-name">PIMPRI CHINCHWAD COLLEGE OF ENGINEERING</div>
        <h2 class="dept-title-text">
          <span>DEPARTMENT OF <span class="dept-highlight-name">MASTER OF COMPUTER APPLICATION</span></span>
        </h2>

        <!-- Accreditation Ribbon -->
        <div class="accreditation-ribbon">
          <span class="accreditation-item">
            <i class="fa-solid fa-award" aria-hidden="true"></i>
            <strong>NBA</strong> Accredited
          </span>
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-star" aria-hidden="true"></i>
            <strong>NAAC</strong> Accredited with <strong>'A'</strong> Grade
          </span>
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-building-columns" aria-hidden="true"></i>
            An <strong>Autonomous</strong> Institute
          </span>
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-check-double" aria-hidden="true"></i>
            <strong>AICTE</strong> Approved
          </span>
          <!-- Preserved Commented Accreditation: <span><strong>ISO 9001: 2015</strong> Certified</span> -->
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            <i class="fa-solid fa-university" aria-hidden="true"></i>
            Permanently Affiliated to <strong>SPPU</strong>, Pune
          </span>
        </div>
      </div>

      <!-- PCET Trust Logo -->
      <div class="brand-logo-right">
        <a href="http://pcet.org.in/" class="logo-link" title="PCET Trust Portal" target="_blank"
          rel="noopener noreferrer">
          <img src="assets/images/pcet-trust-logo.webp" alt="PCET TRUST LOGO"
            class="trust-logo-img" width="300" height="300">
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ==========================================================================
     3. PRIMARY STICKY NAVIGATION BAR (Exact MCA Sitemap)
     ========================================================================== -->
<nav class="site-navigation" role="navigation" aria-label="Main Navigation">
  <div class="container nav-container">

    <!-- Mobile Brand Label (visible <= 992px) -->
    <a href="index.php" class="mobile-nav-brand">
      <span>PCCOE MCA</span>
    </a>

    <!-- Navigation Links -->
    <div class="nav-links-wrapper" id="mobileNavDrawer">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">
          MCA Department
        </span>
        <button type="button" class="mobile-drawer-close" aria-label="Close Navigation Menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <ul class="nav-list">

        <!-- HOME -->
        <li class="nav-item<?php echo $mcaIsActive(['index.php']) ? ' active' : ''; ?>">
          <a href="index.php" class="nav-link-btn<?php echo $mcaIsActive(['index.php']) ? ' active' : ''; ?>">
            <i class="fa-solid fa-house-chimney" aria-hidden="true"></i> Home
          </a>
        </li>

        <!-- ABOUT US -->
        <?php $aboutActive = $mcaIsActive(['about-mca.php', 'hod-desk.php', 'vision-mission-peo.php', 'governance.php', 'newsandmedia.php', 'infrastructure.php', 'faculty.php']); ?>
        <li class="nav-item<?php echo $aboutActive ? ' active' : ''; ?>">
          <a href="about-mca.php" class="nav-link-btn<?php echo $aboutActive ? ' active' : ''; ?>">
            About Us <i class="fa-solid fa-chevron-down dropdown-chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['about-mca.php']) ? ' active' : ''; ?>" href="about-mca.php"><i class="fa-solid fa-angle-right"></i> About MCA</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['hod-desk.php']) ? ' active' : ''; ?>" href="hod-desk.php"><i class="fa-solid fa-angle-right"></i> HOD Desk</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['vision-mission-peo.php']) ? ' active' : ''; ?>" href="vision-mission-peo.php"><i class="fa-solid fa-angle-right"></i> Vision Mission PEO</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['governance.php']) ? ' active' : ''; ?>" href="governance.php"><i class="fa-solid fa-angle-right"></i> Governance</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['faculty.php']) ? ' active' : ''; ?>" href="faculty.php"><i class="fa-solid fa-angle-right"></i> Faculty</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['newsandmedia.php']) ? ' active' : ''; ?>" href="newsandmedia.php"><i class="fa-solid fa-angle-right"></i> News &amp; Media</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['infrastructure.php']) ? ' active' : ''; ?>" href="infrastructure.php"><i class="fa-solid fa-angle-right"></i> Infrastructure</a></li>
          </ul>
        </li>

        <!-- ACADEMICS -->
        <?php $acadActive = $mcaIsActive(['academics.php', 'learning-resources.php', 'academics-administration.php', 'academics-activities.php', 'academics-calendar.php', 'academics-nep.php', 'academics-results.php', 'academics-achievements.php', 'academics-res1.php', 'academics-res2.php', 'academics-res3.php', 'fymca-calendar.php', 'symca-calendar.php', 'gynotsav-2025.php']); ?>
        <li class="nav-item<?php echo $acadActive ? ' active' : ''; ?>">
          <a href="academics.php" class="nav-link-btn<?php echo $acadActive ? ' active' : ''; ?>">
            Academics <i class="fa-solid fa-chevron-down dropdown-chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['academics.php']) ? ' active' : ''; ?>" href="academics.php"><i class="fa-solid fa-angle-right"></i> Academics at MCA</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['learning-resources.php']) ? ' active' : ''; ?>" href="learning-resources.php"><i class="fa-solid fa-angle-right"></i> Learning Resources</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['academics-calendar.php']) ? ' active' : ''; ?>" href="academics-calendar.php"><i class="fa-solid fa-angle-right"></i> Academic Calendar</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['academics-results.php']) ? ' active' : ''; ?>" href="academics-results.php"><i class="fa-solid fa-angle-right"></i> Academic Results</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['academics-achievements.php']) ? ' active' : ''; ?>" href="academics-achievements.php"><i class="fa-solid fa-angle-right"></i> Academics Achievements</a></li>
          </ul>
        </li>

        <!-- RESEARCH -->
        <li class="nav-item<?php echo $mcaIsActive(['research.php']) ? ' active' : ''; ?>">
          <a href="research.php" class="nav-link-btn<?php echo $mcaIsActive(['research.php']) ? ' active' : ''; ?>">Research</a>
        </li>

        <!-- STUDENT CORNER -->
        <?php $studentActive = $mcaIsActive(['student-development.php', 'achievements.php', 'activities.php', 'student-corner.php', 'insperia.php', 'insperia_registration.php', 'downloads.php', 'notices.php', 'pma-student-chapter.php', 'syllabus.php', 'event-calendar.php']); ?>
        <li class="nav-item<?php echo $studentActive ? ' active' : ''; ?>">
          <a href="student-development.php" class="nav-link-btn<?php echo $studentActive ? ' active' : ''; ?>">
            Student Corner <i class="fa-solid fa-chevron-down dropdown-chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['student-development.php']) ? ' active' : ''; ?>" href="student-development.php"><i class="fa-solid fa-angle-right"></i> Student Development</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['achievements.php']) ? ' active' : ''; ?>" href="achievements.php"><i class="fa-solid fa-angle-right"></i> Achievements</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['activities.php']) ? ' active' : ''; ?>" href="activities.php"><i class="fa-solid fa-angle-right"></i> Student Development &amp; Welfare</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['student-corner.php']) ? ' active' : ''; ?>" href="student-corner.php"><i class="fa-solid fa-angle-right"></i> Time Tables &amp; Guides</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['insperia.php']) ? ' active' : ''; ?>" href="insperia.php"><i class="fa-solid fa-angle-right"></i> Insperia 2017</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['insperia_registration.php']) ? ' active' : ''; ?>" href="insperia_registration.php"><i class="fa-solid fa-angle-right"></i> Insperia 2023</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['notices.php']) ? ' active' : ''; ?>" href="notices.php"><i class="fa-solid fa-angle-right"></i> Notices</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['pma-student-chapter.php']) ? ' active' : ''; ?>" href="pma-student-chapter.php"><i class="fa-solid fa-angle-right"></i> PMA Student Chapter</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['syllabus.php']) ? ' active' : ''; ?>" href="syllabus.php"><i class="fa-solid fa-angle-right"></i> Syllabus</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['event-calendar.php']) ? ' active' : ''; ?>" href="event-calendar.php"><i class="fa-solid fa-angle-right"></i> Event Calendar</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['downloads.php']) ? ' active' : ''; ?>" href="downloads.php"><i class="fa-solid fa-angle-right"></i> Downloads</a></li>
          </ul>
        </li>

        <!-- PLACEMENTS -->
        <?php $placeActive = $mcaIsActive(['pccoe-mca-training-and-placement.php', 'tandp.php', 'alumni.php']); ?>
        <li class="nav-item<?php echo $placeActive ? ' active' : ''; ?>">
          <a href="pccoe-mca-training-and-placement.php" class="nav-link-btn<?php echo $placeActive ? ' active' : ''; ?>">
            Placements <i class="fa-solid fa-chevron-down dropdown-chevron" aria-hidden="true"></i>
          </a>
          <ul class="nav-dropdown">
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['pccoe-mca-training-and-placement.php']) ? ' active' : ''; ?>" href="pccoe-mca-training-and-placement.php"><i class="fa-solid fa-angle-right"></i> Training &amp; Placement</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['tandp.php']) ? ' active' : ''; ?>" href="tandp.php"><i class="fa-solid fa-angle-right"></i> Industry Institute Interaction</a></li>
            <li><a class="dropdown-item-link<?php echo $mcaIsActive(['alumni.php']) ? ' active' : ''; ?>" href="alumni.php"><i class="fa-solid fa-angle-right"></i> Alumni</a></li>
          </ul>
        </li>

        <!-- ADMISSION -->
        <li class="nav-item<?php echo $mcaIsActive(['admission.php']) ? ' active' : ''; ?>">
          <a href="admission.php" class="nav-link-btn<?php echo $mcaIsActive(['admission.php']) ? ' active' : ''; ?>">Admission</a>
        </li>

        <!-- CONTACT US -->
        <li class="nav-item<?php echo $mcaIsActive(['contact-us.php']) ? ' active' : ''; ?>">
          <a href="contact-us.php" class="nav-link-btn<?php echo $mcaIsActive(['contact-us.php']) ? ' active' : ''; ?>">Contact Us</a>
        </li>

      </ul>
    </div>

    <!-- Quick Nav Actions -->
    <div class="nav-actions">
      <button type="button" class="mobile-menu-toggle" aria-label="Open Navigation Menu" aria-expanded="false">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>

  </div>
</nav>

<?php require __DIR__ . '/spotlight.php'; ?>
