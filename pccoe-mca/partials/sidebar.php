<?php
$mcaCurrentPage = $mcaCurrentPage ?? basename(parse_url($_SERVER['REQUEST_URI'] ?? $_SERVER['PHP_SELF'] ?? 'index.php', PHP_URL_PATH) ?: 'index.php');
if ($mcaCurrentPage === '' || $mcaCurrentPage === '/') {
  $mcaCurrentPage = 'index.php';
}
$mcaSideActive = static function (array $pages) use ($mcaCurrentPage): bool {
  return in_array($mcaCurrentPage, $pages, true);
};
?>
<aside class="col-lg-3 col-md-4 sidebar-wrapper" role="complementary" aria-label="MCA Department Navigation &amp; Quick Links">

  <!-- 1. Full Sitemap Accordion Card -->
  <div class="sitemap-sidebar-card">
    <div class="sidebar-header">
      <i class="fa-solid fa-compass" aria-hidden="true"></i> MCA Department Portal
    </div>
    <div class="sitemap-accordion" id="mcaSitemapSidebar">

      <div class="sitemap-group">
        <a href="index.php" class="sitemap-direct-link<?php echo $mcaSideActive(['index.php']) ? ' active' : ''; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-house-chimney"></i> Home</span>
        </a>
      </div>

      <?php $sAbout = $mcaSideActive(['about-mca.php', 'vision-mission-peo.php', 'governance.php', 'newsandmedia.php', 'infrastructure.php', 'faculty.php']); ?>
      <div class="sitemap-group<?php echo $sAbout ? ' open active' : ''; ?>">
        <button type="button" class="sitemap-group-btn" aria-expanded="<?php echo $sAbout ? 'true' : 'false'; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-building-columns"></i> About Us</span>
          <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
        </button>
        <ul class="sitemap-sublist">
          <li><a href="about-mca.php" class="sitemap-sublink<?php echo $mcaSideActive(['about-mca.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> About MCA</a></li>
          <li><a href="vision-mission-peo.php" class="sitemap-sublink<?php echo $mcaSideActive(['vision-mission-peo.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Vision Mission PEO</a></li>
          <li><a href="governance.php" class="sitemap-sublink<?php echo $mcaSideActive(['governance.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Governance</a></li>
          <li><a href="faculty.php" class="sitemap-sublink<?php echo $mcaSideActive(['faculty.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Faculty</a></li>
          <li><a href="newsandmedia.php" class="sitemap-sublink<?php echo $mcaSideActive(['newsandmedia.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> News &amp; Media</a></li>
          <li><a href="infrastructure.php" class="sitemap-sublink<?php echo $mcaSideActive(['infrastructure.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Infrastructure</a></li>
        </ul>
      </div>

      <?php $sAcad = $mcaSideActive(['academics.php', 'learning-resources.php', 'academics-administration.php', 'academics-activities.php', 'academics-calendar.php', 'academics-nep.php', 'academics-results.php', 'academics-res1.php', 'academics-res2.php', 'academics-res3.php', 'fymca-calendar.php', 'symca-calendar.php', 'gynotsav-2025.php']); ?>
      <div class="sitemap-group<?php echo $sAcad ? ' open active' : ''; ?>">
        <button type="button" class="sitemap-group-btn" aria-expanded="<?php echo $sAcad ? 'true' : 'false'; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-book-open"></i> Academics</span>
          <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
        </button>
        <ul class="sitemap-sublist">
          <li><a href="academics.php" class="sitemap-sublink<?php echo $mcaSideActive(['academics.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Academics at MCA</a></li>
          <li><a href="learning-resources.php" class="sitemap-sublink<?php echo $mcaSideActive(['learning-resources.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Learning Resources</a></li>
          <li><a href="academics-calendar.php" class="sitemap-sublink<?php echo $mcaSideActive(['academics-calendar.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Academic Calendar</a></li>
          <li><a href="academics-results.php" class="sitemap-sublink<?php echo $mcaSideActive(['academics-results.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Academic Results</a></li>
        </ul>
      </div>

      <div class="sitemap-group">
        <a href="research.php" class="sitemap-direct-link<?php echo $mcaSideActive(['research.php']) ? ' active' : ''; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-flask"></i> Research</span>
        </a>
      </div>

      <?php $sStud = $mcaSideActive(['student-development.php', 'student-corner.php', 'insperia.php', 'insperia_registration.php', 'downloads.php', 'notices.php', 'pma-student-chapter.php', 'syllabus.php', 'event-calendar.php']); ?>
      <div class="sitemap-group<?php echo $sStud ? ' open active' : ''; ?>">
        <button type="button" class="sitemap-group-btn" aria-expanded="<?php echo $sStud ? 'true' : 'false'; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-user-graduate"></i> Student Corner</span>
          <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
        </button>
        <ul class="sitemap-sublist">
          <li><a href="student-development.php" class="sitemap-sublink<?php echo $mcaSideActive(['student-development.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Student Development</a></li>
          <li><a href="student-corner.php" class="sitemap-sublink<?php echo $mcaSideActive(['student-corner.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Time Tables &amp; Guides</a></li>
          <li><a href="insperia.php" class="sitemap-sublink<?php echo $mcaSideActive(['insperia.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Insperia 2017</a></li>
          <li><a href="insperia_registration.php" class="sitemap-sublink<?php echo $mcaSideActive(['insperia_registration.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Insperia 2023</a></li>
          <li><a href="notices.php" class="sitemap-sublink<?php echo $mcaSideActive(['notices.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Notices</a></li>
          <li><a href="pma-student-chapter.php" class="sitemap-sublink<?php echo $mcaSideActive(['pma-student-chapter.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> PMA Student Chapter</a></li>
          <li><a href="syllabus.php" class="sitemap-sublink<?php echo $mcaSideActive(['syllabus.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Syllabus</a></li>
          <li><a href="event-calendar.php" class="sitemap-sublink<?php echo $mcaSideActive(['event-calendar.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Event Calendar</a></li>
          <li><a href="downloads.php" class="sitemap-sublink<?php echo $mcaSideActive(['downloads.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Downloads</a></li>
        </ul>
      </div>

      <?php $sPlace = $mcaSideActive(['pccoe-mca-training-and-placement.php', 'alumni.php']); ?>
      <div class="sitemap-group<?php echo $sPlace ? ' open active' : ''; ?>">
        <button type="button" class="sitemap-group-btn" aria-expanded="<?php echo $sPlace ? 'true' : 'false'; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-briefcase"></i> Placements</span>
          <i class="fa-solid fa-chevron-down sitemap-chevron" aria-hidden="true"></i>
        </button>
        <ul class="sitemap-sublist">
          <li><a href="pccoe-mca-training-and-placement.php" class="sitemap-sublink<?php echo $mcaSideActive(['pccoe-mca-training-and-placement.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Training &amp; Placement</a></li>
          <li><a href="alumni.php" class="sitemap-sublink<?php echo $mcaSideActive(['alumni.php']) ? ' active' : ''; ?>"><i class="fa-solid fa-angle-right"></i> Alumni</a></li>
        </ul>
      </div>

      <div class="sitemap-group">
        <a href="admission.php" class="sitemap-direct-link<?php echo $mcaSideActive(['admission.php']) ? ' active' : ''; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-file-signature"></i> Admission</span>
        </a>
      </div>

      <div class="sitemap-group">
        <a href="contact-us.php" class="sitemap-direct-link<?php echo $mcaSideActive(['contact-us.php']) ? ' active' : ''; ?>">
          <span class="sitemap-group-label"><i class="fa-solid fa-envelope"></i> Contact Us</span>
        </a>
      </div>

    </div>
  </div>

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
      <a href="assets/images/fymca-timetable-2025-26.jpeg" target="_blank"
        rel="noopener noreferrer" class="important-link-item">
        <span>Time Table for 2025-2026</span>
        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
      </a>
      <a href="downloads.php"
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

  <!-- 3. Announcements & Notices Feed -->
  <div class="sidebar-card">
    <div class="sidebar-header">
      <i class="fa-solid fa-bell" aria-hidden="true"></i> Announcements &amp; News
    </div>
    <div class="notice-feed">
      <div class="notice-item">
        <div class="notice-date"><i class="fa-regular fa-clock"></i> Academic Results</div>
        <a href="assets/pdf/List-of-MCA-Toppers-24-25.PDF" target="_blank"
          rel="noopener noreferrer" class="notice-link">Congratulations to FYMCA and SYMCA MCA TOPPERS (2024-25)</a>
      </div>
      <div class="notice-item">
        <div class="notice-date"><i class="fa-regular fa-clock"></i> Student Notices</div>
        <a href="notices.php" class="notice-link">View All Scholarship, Library OPAC &amp; Session Circulars</a>
      </div>
      <div class="notice-item">
        <div class="notice-date"><i class="fa-regular fa-clock"></i> Admissions 2026-27</div>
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

  <!-- 4. Department Helpdesk -->
  <div class="sidebar-card" style="background: linear-gradient(135deg, var(--pccoe-navy-wash) 0%, #ffffff 100%);">
    <div class="sidebar-header" style="background: var(--pccoe-navy); border-bottom: 2px solid var(--pccoe-gold-primary);">
      <i class="fa-solid fa-headset" aria-hidden="true"></i> MCA Helpdesk
    </div>
    <div style="padding: 16px; font-size: 0.825rem;">
      <p class="mb-2"><strong>Department Inquiries:</strong></p>
      <p style="color: var(--pccoe-navy); font-weight: 700;" class="mb-1">
        <i class="fa-solid fa-phone" style="color: var(--pccoe-gold-dark);"></i> 020-27653168
      </p>
      <p style="color: var(--text-secondary);" class="mb-3">
        <i class="fa-solid fa-envelope" style="color: var(--pccoe-gold-dark);"></i> mcadept@pccoepune.org
      </p>
      <a href="contact-us.php" class="glance-btn w-100">Contact Us &rarr;</a>
    </div>
  </div>

</aside>
