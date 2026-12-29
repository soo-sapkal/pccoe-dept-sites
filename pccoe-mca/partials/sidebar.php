<?php
$sidePage = basename($_SERVER['SCRIPT_NAME']);
?>
<aside class="col-lg-3 sidebar-wrapper" aria-label="MCA navigation">
<?php if ($sidePage === 'index.php'): ?>
  <div id="department-links">
  <!-- 2. Quick Links & Department Documents -->
  <div class="sidebar-card">
    <div class="sidebar-header accent">
      <i class="fa-solid fa-link" aria-hidden="true"></i> Quick Links
    </div>
    <div class="important-links-feed">
      <!-- Preserved Commented ERP Login:
      <a href="https://www.pceterp.in" target="_blank" rel="noopener noreferrer">Faculty Login</a>
      <a href="https://learner.pceterp.in" target="_blank" rel="noopener noreferrer">Student Login</a>
      -->
      <a href="infrastructure.php"
        class="important-link-item">
        <span>Infrastructure</span>
        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </a>
      <a href="assets/pdf/academics-download/MCA-R%26R%202023.pdf" target="_blank"
        rel="noopener noreferrer" class="important-link-item">
        <span>MCA Rules &amp; Regulations (2023-24)</span>
        <i class="fa-solid fa-file-pdf text-danger" aria-hidden="true"></i>
      </a>
      <a href="assets/pdf/academics-download/MCA_RR_2024_V2_29_July_2024.pdf" target="_blank"
        rel="noopener noreferrer" class="important-link-item">
        <span>MCA Rules &amp; Regulations (2024-25)</span>
        <i class="fa-solid fa-file-pdf text-danger" aria-hidden="true"></i>
      </a>
      <a href="assets/images/fymca-timetable-2025-26.webp" target="_blank"
        rel="noopener noreferrer" class="important-link-item">
        <span>Time Table for 2025-2026</span>
        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
      </a>
      <a href="http://www.pccoepune.com/direct-downloads.php"
        class="important-link-item">
        <span>Downloads</span>
        <i class="fa-solid fa-download" aria-hidden="true"></i>
      </a>
      <a href="newsandmedia.php"
        class="important-link-item">
        <span>News and Media</span>
        <i class="fa-solid fa-newspaper" aria-hidden="true"></i>
      </a>
      <a href="assets/pdf/MCA%20Brochure%202023-24.pdf" target="_blank"
        rel="noopener noreferrer" class="important-link-item">
        <span>Department Brochure (2023-24)</span>
        <i class="fa-solid fa-file-pdf text-danger" aria-hidden="true"></i>
      </a>
      <a href="syllabus.php" class="important-link-item">
        <span>Syllabi</span>
        <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
      </a>
    </div>
  </div>

  </div>
  <div class="department-resources">
  <!-- 3. Announcements & Notices Feed -->
  <div class="sidebar-card">
    <div class="sidebar-header">
      <i class="fa-solid fa-bell" aria-hidden="true"></i> Announcements &amp; News
    </div>
    <div class="d-flex flex-column gap-3 p-3">
      <div class="pb-2 border-bottom">
        <div class="badge bg-info-subtle text-primary text-uppercase mb-1"><i class="fa-regular fa-clock"></i> Academic Results</div>
        <a href="assets/pdf/List-of-MCA-Toppers-24-25.PDF" target="_blank"
          rel="noopener noreferrer" class="notice-link">Congratulations to FYMCA and SYMCA MCA TOPPERS (2024-25)</a>
      </div>
      <div class="pb-2 border-bottom">
        <div class="badge bg-info-subtle text-primary text-uppercase mb-1"><i class="fa-regular fa-clock"></i> Student Notices</div>
        <a href="notices.php" class="notice-link">View All Scholarship, Library OPAC &amp; Session Circulars</a>
      </div>
      <div>
        <div class="badge bg-info-subtle text-primary text-uppercase mb-1"><i class="fa-regular fa-clock"></i> Admissions 2026-27</div>
        <a href="admission.php" class="notice-link">DTE Code 6175: Eligibility, Cut Off &amp; Fee Structure Details</a>
      </div>
      <!-- Preserved Commented Scholarship Announcements from original home:
      <a href="https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%85%E0%A4%B2%E0%A5%8D%E0%A4%AA%E0%A4%B8%E0%A4%82%E0%A4%96%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%95%20%E0%A4%B6%E0%A4%BF%E0%A4%B7%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A5%83%E0%A4%A4%E0%A5%8D%E0%A4%A4%E0%A5%80%E0%A4%B8%E0%A4%BE%E0%A4%A0%E0%A5%80%20-%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.PDF">अल्पसंख्यांक शिष्यवृत्तीसाठी -सूचना</a>
      <a href="https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%B0%E0%A4%BE%E0%A4%9C%E0%A4%B0%E0%A5%8D%E0%A4%B7%E0%A5%80%20%E0%A4%9B%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%AA%E0%A4%A4%E0%A5%80%20%E0%A4%B6%E0%A4%BE%E0%A4%B9%E0%A5%82%20%E0%A4%AE%E0%A4%B9%E0%A4%BE%E0%A4%B0%E0%A4%BE%E0%A4%9C%20%E0%A4%B6%E0%A4%BF%E0%A4%95%E0%A5%8D%E0%A4%B7%E0%A4%A3%20%E0%A4%B6%E0%A5%81%E0%A4%B2%E0%A5%8D%E0%A4%95%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%A4%E0%A4%BF%E0%A4%AA%E0%A5%82%E0%A4%B0%E0%A5%8D%E0%A4%A4%E0%A5%80%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A4%BE%20(EBC)%20-%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf">सूचना - राजर्षी छत्रपती शाहू महाराज शिक्षण शुल्क प्रतिपूर्ती योजना (EBC) A.Y.2023-24</a>
      <a href="https://mca.pccoepune.com/assets/pdf/scholarship/2021/%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20-%E0%A4%85%E0%A4%A8%E0%A5%81%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%BF%E0%A4%A4%20%E0%A4%9C%E0%A4%AE%E0%A4%BE%E0%A4%A4%E0%A5%80%20%E0%A4%8F%E0%A4%B8%E0%A4%9F%E0%A5%80%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%95%E0%A4%B0%E0%A4%BF%E0%A4%A4%E0%A4%BE%20%E0%A4%AA%E0%A4%82%E0%A4%A1%E0%A4%BF%E0%A4%A4%20%E0%A4%A6%E0%A5%80%E0%A4%A8%E0%A4%A6%E0%A4%AF%E0%A4%BE%E0%A4%B3%20%E0%A4%89%E0%A4%AA%E0%A4%BE%E0%A4%A7%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%AF%20%E0%A4%B8%E0%A5%8D%E0%A4%B5%E0%A4%AF%E0%A4%82%E0%A4%AE%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A4%BE.pdf">पंडित दीनदयाळ उपाध्याय स्वयंम योजना</a>
      <a href="https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%B8%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%A7%E0%A4%BE%E0%A4%B0%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A5%87%E0%A4%AC%E0%A4%BE%E0%A4%AC%E0%A4%A4%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.PDF">स्वाधार योजनेबाबत सूचना</a>
      <a href="https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%B6%E0%A4%BF%E0%A4%B7%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A5%83%E0%A4%A4%E0%A5%8D%E0%A4%A4%E0%A5%80%20%E0%A4%AE%E0%A4%BF%E0%A4%B3%E0%A4%A3%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%95%E0%A4%B0%E0%A4%BF%E0%A4%A4%E0%A4%BE%20%E0%A4%A8%E0%A4%BF%E0%A4%B5%E0%A4%BE%E0%A4%B8%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%AE%E0%A4%BE%E0%A4%A3%E0%A4%AA%E0%A4%A4%E0%A5%8D%E0%A4%B0%20(Domicile%20Certificate)%20%E0%A4%B5%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%E0%A4%A8%E0%A4%BE%E0%A4%B5%E0%A4%BE%E0%A4%9A%E0%A5%87%20%E0%A4%B8%E0%A5%8D%E0%A4%B5%E0%A4%A4%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0.pdf">Domicile Certificate सूचना</a>
      <a href="https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%95%E0%A4%BE%E0%A4%B8%E0%A5%8D%E0%A4%9F%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%A8%E0%A4%BE%20%E0%A4%85%E0%A4%A4%E0%A4%BF%E0%A4%AE%E0%A4%B9%E0%A4%A4%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%9A%E0%A5%80%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf">कास्टच्या विद्यार्थ्यांना अतिमहत्वाची सूचना</a>
      -->
    </div>
  </div>

  </div>
<?php else:
$sideTitle = 'Academics';
$sideItems = [
    ['Academics Home', 'academics.php'],
    ['Gynotsav - 2025', 'gynotsav-2025.php'],
    ['Academics Administration', 'academics-administration.php'],
    ['Project/MOOC/Seminar Calendar', 'assets/pdf/mooc-seminar-project-calender.pdf', true],
    ['Activities', 'academics-activities.php'],
    ['Results', [
        ['2023-25', 'academics-res1.php'],
        ['2022-24', 'academics-res2.php'],
        ['2021-23', 'academics-res3.php'],
    ]],
    ['Event', [
        ['FYMCA Calendar', 'fymca-calendar.php'],
        ['SYMCA Calendar', 'symca-calendar.php'],
    ]],
    ['NEP Projection', 'academics-nep.php'],
    ['Time Table', 'assets/images/fymca-timetable-2025-26.webp', true],
];
?>
<?php
$sideIcons = [
    'Academics Home' => 'fa-house',
    'Results' => 'fa-chart-column',
    'Event' => 'fa-calendar',
    'Activities' => 'fa-users',
    'Time Table' => 'fa-clock',
    'Academics Administration' => 'fa-building-columns',
    'Gynotsav - 2025' => 'fa-award',
    'NEP Projection' => 'fa-book',
];
$sideEscape = static function ($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>
<div class="sitemap-sidebar-card" id="department-links">
  <div class="sidebar-header"><i class="fa-solid fa-compass" aria-hidden="true"></i> <?= $sideEscape($sideTitle) ?></div>
  <nav class="sitemap-accordion" aria-label="<?= $sideEscape($sideTitle) ?>">
    <?php foreach ($sideItems as $sideIndex => $sideItem):
        [$sideLabel, $sideTarget] = $sideItem;
        $sideGroup = is_array($sideTarget);
        $sideActive = !$sideGroup && $sidePage === $sideTarget;
    ?>
      <div class="sitemap-group">
        <?php if ($sideGroup): ?>
          <button type="button" class="sitemap-group-btn" aria-expanded="false" aria-controls="side-group-<?= $sideIndex ?>">
            <span class="sitemap-group-label">
              <i class="fa-solid <?= $sideIcons[$sideLabel] ?? 'fa-file-lines' ?> me-1" aria-hidden="true"></i>
              <?= $sideEscape($sideLabel) ?>
            </span>
            <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
          </button>
          <ul class="sitemap-sublist" id="side-group-<?= $sideIndex ?>">
            <?php foreach ($sideTarget as $child): ?>
              <li class="sidebar-nav-item">
                <a class="sitemap-sublink" href="<?= $sideEscape($child[1]) ?>"<?= $sidePage === $child[1] ? ' aria-current="page"' : '' ?><?= !empty($child[2]) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <i class="fa-solid fa-angle-right" aria-hidden="true"></i> <?= $sideEscape($child[0]) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <a class="sitemap-direct-link" href="<?= $sideEscape($sideTarget) ?>"<?= $sideActive ? ' aria-current="page"' : '' ?><?= !empty($sideItem[2]) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
            <span class="sitemap-group-label">
              <i class="fa-solid <?= $sideIcons[$sideLabel] ?? 'fa-file-lines' ?> me-1" aria-hidden="true"></i>
              <?= $sideEscape($sideLabel) ?>
            </span>
            <i class="fa-solid fa-chevron-right fa-xs" aria-hidden="true"></i>
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </nav>
</div>
<?php endif; ?>
</aside>
