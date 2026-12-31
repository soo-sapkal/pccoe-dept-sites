<?php
$sidePage = basename($_SERVER['SCRIPT_NAME']);
$sideTitle = 'CSE (AI & ML) Portal';
$sideItems = [
    ['Home', 'index.php'],
    ['About us', [
        ['About Department', 'about-department.php'],
        ['HOD Desk', 'hod-desk.php'],
        ['Board Of Studies', 'board-of-studies.php'],
    ]],
    ['People', [
        ['Faculty Profile', 'faculty-profile.php'],
        ['Admin Staff Profile', 'admin-staff-profile.php'],
    ]],
    ['Academics', [
        ['Academic Coordinator', 'academic-coordinator.php'],
        ['Teaching Learning', 'teaching-learning.php'],
        ['Academic calendar', 'academic-calendar.php'],
        ['Syllabus', 'syllabus.php'],
        ['Academic Results', 'academic-results.php'],
        ['Co-Teaching Programs with Industry', 'co-teaching-programs-with-industry.php'],
    ]],
    ['Research', [
        ['Research and Innovation Coordinator', 'research-and-innovation-coordinator.php'],
        ['Research Publication', 'research-paper-publication.php'],
        ['Book Publication', 'book-publication.php'],
        ['Intellectual Property Rights', 'intellectual-property-rights.php'],
        ['Research Funding', 'research-funding.php'],
        ['Consultancy/Sponsored Projects', 'consultancy-sponsored-projects.php'],
        ['Specialized Labs', 'specialized-labs.php'],
    ]],
    ['Student Corner', [
        ['Student Development and Welfare', 'student-development-and-welfare.php'],
        ['AiMSA', 'aimsa.php'],
        ['GFG Student Chapter', 'geeksforgeeks-campus-body.php'],
        ['Abhyudaya E-Cell', 'abhyudaya-e-cell.php'],
        ['Student Activities', 'student-activities.php'],
        ['Student Achievements', 'student-achievement.php'],
        ['AI/ML Pioneer Summit', 'ai-ml-pioneer-summit/index.php'],
        ['INNS', 'international-neural-network-society.php'],
        ['AAAI Student Chapter', 'aaai-student-chapter.php'],
        ['IEEE CS Chapter', 'ieee-cs-chapter.php'],
        ['IEEE CIS Chapter', 'ieee-cis-chapter.php'],
    ]],
    ['Industry Interaction', [
        ['III Coordinator', 'iii-coordinator.php'],
        ['Industry Associations', 'industry-associations.php'],
        ['Industrial Visits', 'industrial-visits.php'],
        ['Industry Training', 'industry-training.php'],
        ['Internships', 'internships.php'],
    ]],
    ['Student Satisfaction', 'student-satisfaction-index.php'],
    ['Staff Satisfaction', 'staff-satisfaction.php'],
];
?>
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
<div class="sitemap-sidebar-card" id="department-links">
  <div class="card-header bg-info text-white text-uppercase py-3 px-3 fw-bold"><i class="fa-solid fa-compass" aria-hidden="true"></i> <?= $sideEscape($sideTitle) ?></div>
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
              <i class="fa-solid <?= $sideIcons[$sideLabel] ?? 'fa-file-lines' ?>" aria-hidden="true"></i>
              <span><?= $sideEscape($sideLabel) ?></span>
            </span>
            <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
          </button>
          <ul class="sitemap-sublist" id="side-group-<?= $sideIndex ?>">
            <?php foreach ($sideTarget as $child): ?>
              <li class="sidebar-nav-item">
                <a class="sitemap-sublink" href="<?= $sideEscape($child[1]) ?>"<?= $sidePage === $child[1] ? ' aria-current="page"' : '' ?><?= !empty($child[2]) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <span><?= $sideEscape($child[0]) ?></span>
                  <i class="fa-solid fa-angle-right" aria-hidden="true"></i>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <a class="sitemap-direct-link" href="<?= $sideEscape($sideTarget) ?>"<?= $sideActive ? ' aria-current="page"' : '' ?><?= !empty($sideItem[2]) ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
            <span class="sitemap-group-label">
              <i class="fa-solid <?= $sideIcons[$sideLabel] ?? 'fa-file-lines' ?>" aria-hidden="true"></i>
              <span><?= $sideEscape($sideLabel) ?></span>
            </span>
            <i class="fa-solid fa-chevron-right fa-xs sitemap-chevron-direct" aria-hidden="true"></i>
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </nav>
</div>
<div class="department-resources">
<!-- Important Links & Video Section -->
<div class="card shadow-sm border-0 mb-4 overflow-hidden">
  <h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">
    <i class="fa-solid fa-link text-warning" aria-hidden="true"></i> <b>Important Links</b>
  </h6>
  <div class="vertical-marquee-viewport important-links-scroll-box p-2" aria-label="Important Links Feed">
    <div class="vertical-marquee-track">
      <div class="important-links-feed vertical-marquee-group p-0">
        <a href="https://www.aicte.gov.in/schemes" target="_blank" rel="noopener noreferrer" class="important-link-item">
          <span>AICTE Funding Scheme</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="http://www.unipune.ac.in/" target="_blank" rel="noopener noreferrer" class="important-link-item">
          <span>Savitribai Phule Pune University</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" class="important-link-item">
          <span>Pimpri Chinchwad College Of Engineering</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="https://www.aicte-india.org/" target="_blank" rel="noopener noreferrer" class="important-link-item">
          <span>All India Council for Technical Education</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="https://pcu.edu.in/" target="_blank" rel="noopener noreferrer" class="important-link-item">
          <span>Pimpri Chinchwad University</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="https://dst.gov.in/" target="_blank" rel="noopener noreferrer" class="important-link-item">
          <span>Department of Science and Technology</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
      </div>
      <div class="important-links-feed vertical-marquee-group p-0" aria-hidden="true">
        <a href="https://www.aicte.gov.in/schemes" target="_blank" rel="noopener noreferrer" tabindex="-1" class="important-link-item">
          <span>AICTE Funding Scheme</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="http://www.unipune.ac.in/" target="_blank" rel="noopener noreferrer" tabindex="-1" class="important-link-item">
          <span>Savitribai Phule Pune University</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="http://www.pccoepune.com/" target="_blank" rel="noopener noreferrer" tabindex="-1" class="important-link-item">
          <span>Pimpri Chinchwad College Of Engineering</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="https://www.aicte-india.org/" target="_blank" rel="noopener noreferrer" tabindex="-1" class="important-link-item">
          <span>All India Council for Technical Education</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="https://pcu.edu.in/" target="_blank" rel="noopener noreferrer" tabindex="-1" class="important-link-item">
          <span>Pimpri Chinchwad University</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a href="https://dst.gov.in/" target="_blank" rel="noopener noreferrer" tabindex="-1" class="important-link-item">
          <span>Department of Science and Technology</span>
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Video Section -->
<div class="card shadow-sm border-0 mb-4 overflow-hidden">
  <h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">
    <i class="fa-solid fa-video text-warning" aria-hidden="true"></i> <b>Video Section</b>
  </h6>
  <div class="card-body p-2">
    <div class="aiml-video-item card border shadow-xs">
      <div class="ratio ratio-16x9 aiml-video-frame">
        <iframe src="https://drive.google.com/file/d/1_IItQfIKuRyARV58DSNJiU2TV9LfFAt2/preview"
          title="ARTIMAS 2024" loading="lazy" allow="autoplay; encrypted-media; fullscreen"
          referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <div class="card-body py-2 px-3 text-center">
        <a href="https://drive.google.com/file/d/1_IItQfIKuRyARV58DSNJiU2TV9LfFAt2/view?usp=drive_link"
          target="_blank" rel="noopener noreferrer" class="aiml-video-link">
          <i class="fa-solid fa-play-circle" aria-hidden="true"></i> ARTIMAS 2024
        </a>
      </div>
    </div>

    <div class="aiml-video-item card border shadow-xs">
      <div class="ratio ratio-16x9 aiml-video-frame">
        <iframe src="https://drive.google.com/file/d/17Te-rBdNtFqrdw_ik_OVaphNV9ySGe3A/preview"
          title="ARTIMAS 2023" loading="lazy" allow="autoplay; encrypted-media; fullscreen"
          referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      </div>
      <div class="card-body py-2 px-3 text-center">
        <a href="https://drive.google.com/file/d/17Te-rBdNtFqrdw_ik_OVaphNV9ySGe3A/view?usp=drivesdk"
          target="_blank" rel="noopener noreferrer" class="aiml-video-link">
          <i class="fa-solid fa-play-circle" aria-hidden="true"></i> ARTIMAS 2023
        </a>
      </div>
    </div>

    <!-- <a href="https://www.youtube.com/embed/eYlLB8Pz87s" target="_blank">
      <div class="card hover-shadow my-4">
        <iframe src="https://www.youtube.com/embed/eYlLB8Pz87s"></iframe>
        <div class="card-body">
          <h5 class="card-title">ACM PCL 2.0</h5>
        </div>
      </div>
    </a> -->
  </div>
</div>

<!-- Preserved commented Visitors Count card (removed from visible sidebar; visitor counter kept in footer):
<div class="card shadow-sm border-0 mb-4 overflow-hidden">
  <h6 class="card-header bg-info text-white text-uppercase py-3 px-3 m-0 d-flex align-items-center gap-2">
    <i class="fa-solid fa-chart-simple text-warning" aria-hidden="true"></i> <b>Visitors Count</b>
  </h6>
  <div class="card-body p-3 text-center">
    <a href="https://www.freecounterstat.com" title="website counter" target="_blank" rel="noopener noreferrer">
      <img src="https://counter4.optistats.ovh/private/freecounterstat.php?c=6sd7blzj6cde5byrawufyddxfhcxmlzm"
        alt="website counter" class="mx-auto">
    </a>
  </div>
</div>
-->
</div>
