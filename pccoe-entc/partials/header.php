<?php
if (!function_exists('e')) {
  require_once __DIR__ . '/../includes/bootstrap.php';
}
$activePage = $currentPage ?? current_page();
?>
<a href="#main-content" class="visually-hidden-focusable skip-to-content">Skip to main content</a>

<!-- ==========================================================================
       1. TOP UTILITY STRIP
       ========================================================================== -->
<header class="top-strip" role="region" aria-label="Top Contact and Admission Strip">
  <div class="container">
    <div class="top-strip-inner">

      <!-- Contact Highlights & Social Links -->
      <div class="top-contact-info">
        <div class="top-contact-item">
          <i class="fa-solid fa-phone-volume"></i>
          <a href="tel:+918087174347" title="Call Admissions Office">+91 - 8087174347</a>
        </div>
        <span class="strip-divider">|</span>
        <div class="top-contact-item">
          <i class="fa-solid fa-envelope"></i>
          <a href="mailto:<?= e(ADMIN_EMAIL) ?>" title="Email PCCOE Pune"><?= e(ADMIN_EMAIL) ?></a>
        </div>
      </div>

      <!-- Fast Admission Links & Accessibility -->
      <div class="top-links">
        <a class="top-enquiry-link" href="https://www.pccoepune.com/international-admissions.php" target="_blank"
          rel="noopener noreferrer">
          <i class="fa-solid fa-globe"></i> International Admissions
        </a>
        <a class="top-enquiry-link"
          href="https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck"
          target="_blank" rel="noopener noreferrer">
          <i class="fa-solid fa-bolt"></i> Admission Enquiry 2026-27
        </a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="https://www.pccoepune.com/nirf.php" target="_blank"
          rel="noopener noreferrer">NIRF</a>
        <span class="strip-divider">|</span>
        <a class="top-nav-link" href="https://www.aicte-india.org/feedback/index.php" target="_blank"
          rel="noopener noreferrer">AICTE</a>

        <!-- Accessibility Switchers -->
        <div class="access-tools" title="Accessibility Adjustments">
          <button class="access-btn" id="fontDecrease" type="button" title="Decrease Font Size"
            aria-label="Decrease Font Size">A-</button>
          <button class="access-btn" id="fontReset" type="button" title="Normal Font Size"
            aria-label="Normal Font Size">A</button>
          <button class="access-btn" id="fontIncrease" type="button" title="Increase Font Size"
            aria-label="Increase Font Size">A+</button>
          <button class="access-btn" id="contrastToggle" type="button" title="Toggle High Contrast"
            aria-label="Toggle High Contrast"><i class="fa-solid fa-circle-half-stroke"></i></button>
        </div>
      </div>

    </div>
  </div>
</header>

<!-- ==========================================================================
       2. BRAND IDENTITY HEADER (Institutional Centerpiece)
       ========================================================================== -->
<section class="brand-header" role="banner">
  <div class="container">
    <div class="brand-header-grid">

      <!-- PCCOE Main Emblem -->
      <div class="brand-logo-left">
        <a href="index.php" class="logo-link" title="PCCOE Pune E&amp;TC Department">
          <img src="assets/images/shared/branding/pccoe-logo-pccoe-logo.webp" alt="PCCoE Logo" class="main-logo-img" width="300" height="300">
        </a>
      </div>

      <!-- Center Identity Text & Accreditation -->
      <div class="brand-text-center">
        <div class="trust-title">PIMPRI CHINCHWAD EDUCATION TRUST's</div>
        <?php if ($activePage === 'index.php'): ?>
          <h1 class="college-name">PIMPRI CHINCHWAD COLLEGE OF ENGINEERING</h1>
        <?php else: ?>
          <div class="college-name">PIMPRI CHINCHWAD COLLEGE OF ENGINEERING</div>
        <?php endif; ?>
        <h2 class="dept-title-text">
          <span>DEPARTMENT OF <span class="dept-highlight-name">ELECTRONICS AND TELECOMMUNICATION
              ENGINEERING</span></span>
        </h2>

        <!-- Accreditation Ribbon -->
        <div class="accreditation-ribbon">
          <span class="accreditation-item">
            <strong>NBA</strong> Accredited
          </span>
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            <strong>NAAC</strong> A Grade
          </span>
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            Autonomous Institute
          </span>
          <span class="accreditation-sep">&bull;</span>
          <span class="accreditation-item">
            AICTE Approved
          </span>
        </div>
      </div>

      <!-- PCET Trust Logo -->
      <div class="brand-logo-right">
        <a href="https://pcet.org.in/" class="logo-link" title="PCET Trust Portal" target="_blank"
          rel="noopener noreferrer">
          <img src="assets/images/shared/branding/pcet-trust-logo.webp" alt="PCET Trust Logo" class="trust-logo-img" width="300" height="300">
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ==========================================================================
       3. PRIMARY NAVIGATION BAR
       ========================================================================== -->
<nav class="site-navigation" role="navigation" aria-label="Main Navigation">
  <div class="container nav-container">

    <!-- Mobile Quick Menu Strip in Header (visible <= 1100px) -->
    <div class="mobile-quick-menu" aria-label="Quick Mobile Navigation">
      <a href="index.php" class="mobile-quick-link">Home</a>
      <a href="about.php" class="mobile-quick-link">About Us</a>
      <a href="faculty-profile.php" class="mobile-quick-link">Faculty</a>
      <a href="btech-entc.php" class="mobile-quick-link">Academics</a>
      <a href="research-innovation.php" class="mobile-quick-link">Research</a>
      <a href="etsa-isf-activities.php" class="mobile-quick-link">Students</a>
      <a href="industry-interaction.php" class="mobile-quick-link">Industry</a>
      <a href="contact.php" class="mobile-quick-link">Contact</a>
    </div>

    <!-- Navigation Links -->
    <div class="nav-links-wrapper" id="mobileNavDrawer">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">E&amp;TC Engineering</span>
        <button type="button" class="mobile-drawer-close" aria-label="Close Navigation Menu">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>
      <ul class="nav-list">
        <?php foreach ($ENTC_NAV_ITEMS as $item): ?>
          <?php if ($item['type'] === 'link'):
            $isActive = ($activePage === strtolower($item['href']));
            ?>
            <li class="nav-item<?= $isActive ? ' active' : '' ?>" data-nav="<?= e($item['nav']) ?>">
              <a href="<?= e($item['href']) ?>" class="nav-link-btn<?= $isActive ? ' active' : '' ?>" <?= $isActive ? ' aria-current="page"' : '' ?>>
                <?php if (!empty($item['icon'])): ?><i class="<?= e($item['icon']) ?>"></i>
                <?php endif; ?>        <?= e($item['label']) ?>
              </a>
            </li>
          <?php else:
            $childHrefs = array_map('strtolower', array_column($item['children'], 'href'));
            $groupActive = in_array($activePage, $childHrefs, true);
            ?>
            <li class="nav-item<?= $groupActive ? ' active' : '' ?>" data-nav-group="<?= e($item['group']) ?>">
              <a href="<?= e($item['href']) ?>" class="nav-link-btn<?= $groupActive ? ' active' : '' ?>">
                <?= e($item['label']) ?> <i class="fa-solid fa-chevron-down dropdown-chevron"></i>
              </a>
              <ul class="nav-dropdown">
                <?php foreach ($item['children'] as $child):
                  $childActive = ($activePage === strtolower($child['href']));
                  ?>
                  <li>
                    <a class="dropdown-item-link<?= $childActive ? ' active' : '' ?>" href="<?= e($child['href']) ?>"
                      <?= $childActive ? ' aria-current="page"' : '' ?>>
                      <i class="fa-solid fa-angle-right"></i> <?= e($child['label']) ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Quick Nav Actions -->
    <div class="nav-actions">
      <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="Open Navigation Menu"
        aria-expanded="false" aria-controls="mobileNavDrawer">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>

  </div>
</nav>

<?php require __DIR__ . '/spotlight.php'; ?>