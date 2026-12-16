<?php
if (!function_exists('e')) {
    require_once __DIR__ . '/../includes/bootstrap.php';
}
$activePage = $currentPage ?? current_page();
$sectionKey = $sidebarSection ?? 'about';
?>
<?php if ($sectionKey === 'home'): ?>
<aside aria-label="Department Quick Navigation" class="sidebar-wrapper">
  <div class="sidebar-card">
    <div class="sidebar-header">
      <i class="fa-solid fa-compass"></i> E&amp;TC Department Portal
    </div>
    <div class="sidebar-accordion" id="sidebarAccordion">
      <a class="sidebar-top-link<?= $activePage === 'index.php' ? ' active' : '' ?>" href="index.php"<?= $activePage === 'index.php' ? ' aria-current="page"' : '' ?>>
        <span><i class="fa-solid fa-house-chimney me-2 text-warning"></i>Home</span>
        <i class="fa-solid fa-chevron-right fa-xs"></i>
      </a>

      <?php
      $homeGroups = [
          'about'     => ['icon' => 'fa-solid fa-building-columns', 'label' => 'About Us'],
          'people'    => ['icon' => 'fa-solid fa-users',            'label' => 'People'],
          'academics' => ['icon' => 'fa-solid fa-graduation-cap',   'label' => 'Academics'],
          'research'  => ['icon' => 'fa-solid fa-microscope',       'label' => 'Research'],
      ];
      foreach ($homeGroups as $key => $meta):
          $items = $ENTC_SIDEBAR_SECTIONS[$key]['items'] ?? [];
      ?>
        <div class="sidebar-acc-group">
          <button aria-expanded="false" class="sidebar-acc-trigger" type="button">
            <span><i class="<?= e($meta['icon']) ?> me-2 text-warning"></i><?= e($meta['label']) ?></span>
            <i class="fa-solid fa-chevron-down acc-arrow fa-xs"></i>
          </button>
          <ul class="sidebar-acc-menu">
            <?php foreach ($items as $item): ?>
              <li class="sidebar-nav-item"><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>

      <a class="sidebar-top-link" href="ipr.php">
        <span><i class="fa-solid fa-shield-halved me-2 text-warning"></i>IPR Cell</span>
        <i class="fa-solid fa-chevron-right fa-xs"></i>
      </a>
      <a class="sidebar-top-link" href="industry-interaction.php">
        <span><i class="fa-solid fa-industry me-2 text-warning"></i>Industry Interaction</span>
        <i class="fa-solid fa-chevron-right fa-xs"></i>
      </a>

      <div class="sidebar-acc-group">
        <button aria-expanded="false" class="sidebar-acc-trigger" type="button">
          <span><i class="fa-solid fa-user-graduate me-2 text-warning"></i>Student Corner</span>
          <i class="fa-solid fa-chevron-down acc-arrow fa-xs"></i>
        </button>
        <ul class="sidebar-acc-menu">
          <?php foreach ($ENTC_SIDEBAR_SECTIONS['student']['items'] as $item): ?>
            <li class="sidebar-nav-item"><a href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <a class="sidebar-top-link" href="downloads.php">
        <span><i class="fa-solid fa-download me-2 text-warning"></i>Downloads</span>
        <i class="fa-solid fa-chevron-right fa-xs"></i>
      </a>
      <a class="sidebar-top-link" href="contact.php">
        <span><i class="fa-solid fa-envelope me-2 text-warning"></i>Contact Us</span>
        <i class="fa-solid fa-chevron-right fa-xs"></i>
      </a>
    </div>
    <div class="sidebar-helpdesk-mini">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <span class="fw-bold" style="color: var(--pccoe-navy);"><i class="fa-solid fa-headset text-warning me-1"></i> HoD Office</span>
        <span class="text-muted">020-27600000-2101</span>
      </div>
      <a class="small text-decoration-none d-block text-truncate" href="mailto:<?= e(DEPT_EMAIL) ?>"><?= e(DEPT_EMAIL) ?></a>
    </div>
  </div>
</aside>
<?php else:
  $section = $ENTC_SIDEBAR_SECTIONS[$sectionKey] ?? $ENTC_SIDEBAR_SECTIONS['about'];
?>
<aside aria-label="Section Quick Navigation" class="internal-sidebar">
  <div class="sidebar-box">
    <div class="sidebar-heading"><i class="<?= e($section['icon']) ?>"></i> <?= e($section['title']) ?></div>
    <ul class="sidebar-menu">
      <?php foreach ($section['items'] as $item):
        $isActive = ($activePage === strtolower($item['href']));
      ?>
        <li<?= $isActive ? ' class="active"' : '' ?>>
          <a href="<?= e($item['href']) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid fa-chevron-right"></i> <?= e($item['label']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <?php if (!empty($section['show_quick_links'])): ?>
    <div class="sidebar-box">
      <div class="sidebar-heading"><i class="fa-solid fa-link"></i> Portal Quick Links</div>
      <ul class="sidebar-menu">
        <?php foreach ($ENTC_PORTAL_QUICK_LINKS as $qLink): ?>
          <li>
            <a href="<?= e($qLink['href']) ?>"><i class="fa-solid fa-chevron-right"></i> <?= e($qLink['label']) ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="sidebar-info-card">
    <h4><i class="fa-solid fa-headset text-warning"></i> HoD Office</h4>
    <p class="mb-1">Phone: 020-27600000-2101</p>
    <a class="small text-decoration-none fw-semibold d-block text-truncate" href="mailto:<?= e(DEPT_EMAIL) ?>"><?= e(DEPT_EMAIL) ?></a>
  </div>
</aside>
<?php endif; ?>
