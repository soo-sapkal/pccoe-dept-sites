<?php
$sidePage = current_page();
$sideVariant = $ENTC_SIDEBAR_PAGES[$sidePage] ?? 'general';
$sideItems = $ENTC_SIDEBAR_SECTIONS[$sideVariant];
$sideTitles = [
    'mtech' => 'M.Tech E&TC Department',
    'phd' => 'Ph.D. E&TC Department',
];
$sideTitle = $sideTitles[$sideVariant] ?? 'E&TC Department';
?>
<aside class="sidebar-wrapper" aria-label="Department navigation">
<?php
$sideIcons = [
    'Home' => 'fa-house',
    'About us' => 'fa-building-columns',
    'People' => 'fa-users',
    'Academics' => 'fa-graduation-cap',
    'Research' => 'fa-microscope',
    'Student Corner' => 'fa-user-graduate',
    'Industry Interaction' => 'fa-industry',
    'Student Satisfaction' => 'fa-star',
    'Staff Satisfaction' => 'fa-users',
    'Contact' => 'fa-envelope',
    'Downloads' => 'fa-download',
];
$sideEscape = static function ($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>
<div class="sidebar-card" id="department-links">
  <div class="sidebar-header"><i class="fa-solid fa-compass" aria-hidden="true"></i> <?= $sideEscape($sideTitle) ?></div>
  <nav class="sidebar-accordion" aria-label="<?= $sideEscape($sideTitle) ?>">
    <?php foreach ($sideItems as $sideIndex => $sideItem):
        [$sideLabel, $sideTarget] = $sideItem;
        $sideGroup = is_array($sideTarget);
        $sideActive = !$sideGroup && $sidePage === $sideTarget;
    ?>
      <div class="sidebar-acc-group">
        <?php if ($sideGroup): ?>
          <button type="button" class="sidebar-acc-trigger" aria-expanded="false" aria-controls="side-group-<?= $sideIndex ?>">
            <span class="side-label">
              <i class="fa-solid <?= $sideIcons[$sideLabel] ?? 'fa-file-lines' ?> text-gold-dark me-1" aria-hidden="true"></i>
              <?= $sideEscape($sideLabel) ?>
            </span>
            <i class="fa-solid fa-chevron-down acc-arrow" aria-hidden="true"></i>
          </button>
          <ul class="sidebar-acc-menu" id="side-group-<?= $sideIndex ?>">
            <?php foreach ($sideTarget as $child): ?>
              <li class="sidebar-nav-item">
                <a class="sitemap-sublink" href="../pccoe-entc/<?= $sideEscape($child[1]) ?>"<?= $sidePage === $child[1] ? ' aria-current="page"' : '' ?><?= !empty($child[2]) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <span><?= $sideEscape($child[0]) ?></span>
                  <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <a class="sidebar-top-link" href="../pccoe-entc/<?= $sideEscape($sideTarget) ?>"<?= $sideActive ? ' aria-current="page"' : '' ?><?= !empty($sideItem[2]) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
            <span class="side-label">
              <i class="fa-solid <?= $sideIcons[$sideLabel] ?? 'fa-file-lines' ?> text-gold-dark me-1" aria-hidden="true"></i>
              <?= $sideEscape($sideLabel) ?>
            </span>
            <i class="fa-solid fa-chevron-right fa-xs" aria-hidden="true"></i>
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </nav>
</div>
</aside>
