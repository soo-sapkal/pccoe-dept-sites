<?php
if (!function_exists('e')) {
  require_once __DIR__ . '/../includes/bootstrap.php';
}
$activePage = $currentPage ?? current_page();
?>
<a href="#main-content" class="visually-hidden-focusable skip-to-content">Skip to main content</a>
<div class="elem-header-wrap">
  <!-- 1. Top Utility Strip -->
  <div class="top-strip" role="region" aria-label="Top Contact and Admission Strip">
    <div class="elem-container">
      <div class="top-strip-inner">
        <div class="top-contact-info">
          <span class="top-contact-item">
            <i class="fa-solid fa-phone-volume"></i>
            <a href="tel:+918087174347">+91 - 8087174347</a>
          </span>
          <span class="strip-divider">|</span>
          <span class="top-contact-item">
            <i class="fa-solid fa-envelope"></i>
            <a href="mailto:<?= e(ADMIN_EMAIL) ?>"><?= e(ADMIN_EMAIL) ?></a>
          </span>
          <div class="top-social-group">
            <a href="https://www.facebook.com/pages/PCCOE/725095680876531" class="top-social-link" target="_blank"
              rel="noopener noreferrer" aria-label="PCCOE Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://www.linkedin.com/school/pimpri-chinchwad-college-of-engineering" class="top-social-link"
              target="_blank" rel="noopener noreferrer" aria-label="PCCOE LinkedIn"><i
                class="fa-brands fa-linkedin-in"></i></a>
            <a href="https://twitter.com/pccoe_pune" class="top-social-link" target="_blank" rel="noopener noreferrer"
              aria-label="PCCOE Twitter"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.instagram.com/pccoepune/" class="top-social-link" target="_blank"
              rel="noopener noreferrer" aria-label="PCCOE Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA" class="top-social-link" target="_blank"
              rel="noopener noreferrer" aria-label="PCCOE YouTube"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>

        <div class="top-links">
          <a class="top-enquiry-link" href="https://www.pccoepune.com/international-admissions.php" target="_blank"
            rel="noopener noreferrer">
            <i class="fa-solid fa-globe"></i> International Admission Enquiry
          </a>
          <a class="top-enquiry-link"
            href="https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck"
            target="_blank" rel="noopener noreferrer">
            <i class="fa-solid fa-bolt"></i> Admission Enquiry
          </a>
          <span class="strip-divider">|</span>
          <a class="top-nav-link" href="https://www.pccoepune.com/nirf.php" target="_blank"
            rel="noopener noreferrer">NIRF</a>
          <span class="strip-divider">|</span>
          <a class="top-nav-link" href="https://www.aicte-india.org/feedback/index.php" target="_blank"
            rel="noopener noreferrer">AICTE</a>
          <div class="access-tools" title="Accessibility Controls">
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
  </div>

  <!-- 2. Institutional Brand Header -->
  <header class="brand-header" role="banner">
    <div class="elem-container">
      <div class="brand-header-grid">
        <div class="brand-logo-left">
          <a href="index.php" class="logo-link" title="PCCOE Pune E&amp;TC Department">
            <img src="assets/images/pccoe-logo/pccoe-logo.webp" alt="PCCOE Logo" class="main-logo-img">
          </a>
        </div>

        <div class="brand-text-center">
          <div class="trust-title">PIMPRI CHINCHWAD EDUCATION TRUST'S (PCET)</div>
          <div class="college-name">PIMPRI CHINCHWAD COLLEGE OF ENGINEERING</div>
          <div class="dept-title-text"><span>DEPARTMENT OF <span class="dept-highlight-name">ELECTRONICS AND
                TELECOMMUNICATION ENGINEERING</span></span></div>
          <div class="accreditation-ribbon">
            <span class="accreditation-item"><i class="fa-solid fa-award"></i> <strong>NBA</strong> Accredited</span>
            <span class="accreditation-sep">&bull;</span>
            <span class="accreditation-item"><i class="fa-solid fa-star"></i> <strong>NAAC</strong> A Grade</span>
            <span class="accreditation-sep">&bull;</span>
            <span class="accreditation-item"><i class="fa-solid fa-building-columns"></i> An <strong>Autonomous</strong>
              Institute</span>
            <span class="accreditation-sep">&bull;</span>
            <span class="accreditation-item"><i class="fa-solid fa-check-double"></i> <strong>AICTE</strong>
              Approved</span>
            <span class="accreditation-sep">&bull;</span>
            <span class="accreditation-item"><i class="fa-solid fa-university"></i> Affiliated to <strong>SPPU,
                Pune</strong></span>
          </div>
        </div>

        <div class="brand-logo-right">
          <a href="https://pcet.org.in/" class="logo-link" title="PCET Trust Portal" target="_blank"
            rel="noopener noreferrer">
            <img src="assets/images/pccoe-logo/pcet-trust-logo.webp" alt="PCET Trust Logo" class="trust-logo-img">
          </a>
        </div>
      </div>
    </div>
  </header>
</div>

<!-- 3. Primary Sticky Navigation Bar (Sitemap Structure) -->
<nav class="site-navigation" aria-label="Main Navigation">
  <div class="elem-container nav-container">
    <a href="index.php" class="mobile-nav-brand">
      <span>PCCOE E&amp;TC</span>
    </a>

    <div class="nav-links-wrapper" id="navLinksWrapper">
      <div class="mobile-drawer-header">
        <span class="mobile-drawer-title">
          E&amp;TC Engg.
        </span>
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
                <?php endif; ?>    <?= e($item['label']) ?>
              </a>
            </li>
          <?php else:
            $childHrefs = array_map('strtolower', array_column($item['children'], 'href'));
            $groupActive = in_array($activePage, $childHrefs, true);
            ?>
            <li class="nav-item<?= $groupActive ? ' active' : '' ?>" data-nav-group="<?= e($item['group']) ?>">
              <a href="<?= e($item['href']) ?>" class="nav-link-btn<?= $groupActive ? ' active' : '' ?>"
                aria-haspopup="true" aria-expanded="false">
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

    <div class="nav-actions">
      <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button" aria-label="Toggle Mobile Menu"
        aria-expanded="false" aria-controls="navLinksWrapper">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>
</nav>
