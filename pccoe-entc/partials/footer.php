<?php
if (!function_exists('e')) {
    require_once __DIR__ . '/../includes/bootstrap.php';
}
?>
<footer class="site-master-footer" role="contentinfo">
  <div class="footer-main-body">
    <div class="elem-container">
      <div class="row g-4 align-items-start">
        <!-- Col 1: Campus Address & Contact -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-menu-heading"><i class="fa-solid fa-address-card"></i> Contact E&amp;TC Dept</div>
          <div class="footer-counter-wrap mt-2">
            <span class="footer-counter-label"><i class="fa-solid fa-tower-broadcast"></i> Department Portal</span>
          </div>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <i class="fa-solid fa-location-dot"></i>
              <span>Pimpri Chinchwad College Of Engineering, Sector - 26, Pradhikaran, Nigdi, Near Akurdi Railway Station, Pune - 411 044.</span>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-phone"></i>
              <span><a href="tel:+919960984347">+91 9960984347</a> / HoD Office: 020-27600000-2101</span>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-envelope"></i>
              <span><a href="mailto:<?= e(DEPT_EMAIL) ?>"><?= e(DEPT_EMAIL) ?></a> &bull; <a href="mailto:<?= e(ADMIN_EMAIL) ?>"><?= e(ADMIN_EMAIL) ?></a></span>
            </li>
          </ul>
        </div>

        <!-- Col 2: Quicklinks -->
        <div class="col-lg-3 col-md-6">
          <ul class="footer-nav-menu">
            <li class="footer-menu-heading"><i class="fa-solid fa-compass"></i> Quicklinks</li>
            <li><a href="index.php"><i class="fa-solid fa-angle-right"></i> Home</a></li>
            <li><a href="about.php"><i class="fa-solid fa-angle-right"></i> About Department</a></li>
            <li><a href="hod-desk.php"><i class="fa-solid fa-angle-right"></i> HOD Desk</a></li>
            <li><a href="faculty-profile.php"><i class="fa-solid fa-angle-right"></i> Faculty Profile</a></li>
            <li><a href="syllabi.php"><i class="fa-solid fa-angle-right"></i> Autonomous Syllabi</a></li>
            <li><a href="downloads.php"><i class="fa-solid fa-angle-right"></i> Downloads</a></li>
            <li><a href="contact.php"><i class="fa-solid fa-angle-right"></i> Contact Us</a></li>
          </ul>
        </div>

        <!-- Col 3: Institutional & Statutory -->
        <div class="col-lg-3 col-md-6">
          <ul class="footer-nav-menu">
            <li class="footer-menu-heading"><i class="fa-solid fa-building-columns"></i> Institutional</li>
            <li><a href="https://www.pccoepune.com/" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> PCCOE Main Website</a></li>
            <li><a href="https://www.pccoepune.com/best-engineering-college-in-akurdi.php" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> About PCCOE</a></li>
            <li><a href="https://pcet.org.in/" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> PCET Trust</a></li>
            <li><a href="https://www.pccoepune.com/nirf.php" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> NIRF Portal</a></li>
            <li><a href="https://www.aicte-india.org/feedback/index.php" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> AICTE Feedback</a></li>
            <li><a href="ipr.php"><i class="fa-solid fa-angle-right"></i> IPR Cell</a></li>
            <li><a href="industry-interaction.php"><i class="fa-solid fa-angle-right"></i> Industry Interaction</a></li>
          </ul>
        </div>

        <!-- Col 4: Campus Map & Socials -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-menu-heading"><i class="fa-solid fa-map-location-dot"></i> Location</div>
          <div class="footer-map-container mt-2">
            <iframe title="PCCOE Campus Map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3780.2732828065427!2d73.75945111484475!3d18.651728787332683!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2b9e76c8fa205%3A0x1b210131915734fd!2sPCCOE%20-%20Pimpri%20Chinchwad%20College%20Of%20Engineering!5e0!3m2!1sen!2sin!4v1633337820818!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
          </div>
          <div class="footer-social-row">
            <a href="https://www.facebook.com/pages/PCCOE/725095680876531" target="_blank" rel="noopener noreferrer" class="footer-social-icon" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="https://twitter.com/pccoe_pune" target="_blank" rel="noopener noreferrer" class="footer-social-icon" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
            <a href="https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA" target="_blank" rel="noopener noreferrer" class="footer-social-icon" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://www.instagram.com/pccoepune/" target="_blank" rel="noopener noreferrer" class="footer-social-icon" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-bottom-strip">
    <div class="elem-container">
      <div class="footer-bottom-inner">
        <span>Copyright &copy; <?= date('Y') ?> Pimpri Chinchwad College of Engineering <strong>(PCCOE)</strong> &bull; Department of E&amp;TC Engineering</span>
        <span>Designed &amp; Developed by <strong>Digital Marketing Team, PCET</strong></span>
      </div>
    </div>
  </div>
</footer>

<!-- Back to Top -->
<button id="backToTop" class="back-to-top-btn" type="button" aria-label="Back to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<!-- Gallery Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark text-white border-0">
      <div class="modal-header border-secondary">
        <h6 class="modal-title" id="lightboxCaption">Preview</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-2">
        <img id="lightboxImg" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1' height='1'/%3E" alt="Gallery Preview" class="img-fluid rounded" style="max-height: 75vh;">
      </div>
    </div>
  </div>
</div>

<script crossorigin="anonymous" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js?v=<?= e(ASSET_VERSION) ?>"></script>
