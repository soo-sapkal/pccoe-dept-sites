<?php
if (!function_exists('e')) {
    require_once __DIR__ . '/../includes/bootstrap.php';
}
?>
<footer class="site-master-footer" role="contentinfo">
  <div class="footer-main-body">
    <div class="container">
      <div class="row g-4 footer-columns-grid">

        <!-- Column 1: Direct Contacts -->
        <div class="col-12 col-lg-3 col-md-6 footer-col footer-col-contact">
          <div class="footer-location-title">
            <i class="fa-solid fa-address-book"></i> GET IN TOUCH
          </div>
          <ul class="footer-contact-list">
            <li class="footer-contact-item">
              <i class="fa-solid fa-location-dot"></i>
              <span>Sector 26, Pradhikaran, Nigdi, Pune, 411044 (Near Akurdi Railway Station)</span>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-phone"></i>
              <a href="tel:+919960984347">+91 9960984347</a>
            </li>
            <li class="footer-contact-item">
              <i class="fa-solid fa-envelope"></i>
              <a href="mailto:<?= e(ADMIN_EMAIL) ?>"><?= e(ADMIN_EMAIL) ?></a>
            </li>
          </ul>
          <div class="footer-social-group mt-3" aria-label="PCCOE Social Media Links">
            <a href="https://www.facebook.com/pages/PCCOE/725095680876531" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" title="Facebook" aria-label="PCCOE Facebook"><i
                class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
            <a href="https://www.linkedin.com/school/pimpri-chinchwad-college-of-engineering" target="_blank"
              rel="noopener noreferrer" class="footer-social-link" title="LinkedIn" aria-label="PCCOE LinkedIn"><i
                class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
            <a href="https://twitter.com/pccoe_pune" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" title="X (Twitter)" aria-label="PCCOE Twitter"><i
                class="fa-brands fa-x-twitter" aria-hidden="true"></i></a>
            <a href="https://www.instagram.com/pccoepune/" target="_blank" rel="noopener noreferrer"
              class="footer-social-link" title="Instagram" aria-label="PCCOE Instagram"><i
                class="fa-brands fa-instagram" aria-hidden="true"></i></a>
            <a href="https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA" target="_blank"
              rel="noopener noreferrer" class="footer-social-link" title="YouTube" aria-label="PCCOE YouTube"><i
                class="fa-brands fa-youtube" aria-hidden="true"></i></a>
          </div>
        </div>

        <!-- Column 2: Important Links -->
        <div class="col-12 col-lg-3 col-md-6 footer-col">
          <ul class="footer-nav-menu">
            <li><span class="footer-menu-heading">Important Links</span></li>
            <li><a href="about.php"><i class="fa-solid fa-angle-right"></i> About Department</a></li>
            <li><a href="btech-entc.php"><i class="fa-solid fa-angle-right"></i> B.Tech E&amp;TC</a></li>
            <li><a href="mtech-entc.php"><i class="fa-solid fa-angle-right"></i> M.Tech E&amp;TC</a></li>
            <li><a href="phd-entc.php"><i class="fa-solid fa-angle-right"></i> Ph.D. Research Centre</a></li>
            <li><a href="faculty-profile.php"><i class="fa-solid fa-angle-right"></i> Faculty Profile</a></li>
            <li><a href="contact.php"><i class="fa-solid fa-angle-right"></i> Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 3: Quick Links & Regulatory -->
        <div class="col-12 col-lg-3 col-md-6 footer-col">
          <ul class="footer-nav-menu">
            <li><span class="footer-menu-heading">Quick Links</span></li>
            <li><a href="syllabi.php"><i class="fa-solid fa-angle-right"></i> Autonomous Syllabi</a></li>
            <li><a href="downloads.php"><i class="fa-solid fa-angle-right"></i> Downloads &amp; Reports</a></li>
            <li><a href="ipr.php"><i class="fa-solid fa-angle-right"></i> IPR Cell</a></li>
            <li><a href="industry-interaction.php"><i class="fa-solid fa-angle-right"></i> Industry Interaction</a></li>
            <li><a href="https://www.pccoepune.com/nirf.php" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> NIRF</a></li>
            <li><a href="https://pcet.org.in/" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-angle-right"></i> PCET</a></li>
          </ul>
        </div>

        <!-- Column 4: Location Map -->
        <div class="col-12 col-lg-3 col-md-6 footer-col footer-col-map">
          <div class="footer-location-title">
            <i class="fa-solid fa-location-dot"></i> LOCATION
          </div>
          <div class="footer-map-container">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7560.546565048871!2d73.75211259357907!3d18.651728800000008!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2b9e76c8fa205%3A0x1b210131915734fd!2sPCCOE%20-%20Pimpri%20Chinchwad%20College%20Of%20Engineering%20%7C%20Autonomous%20Engineering%20College%20in%20Pune!5e0!3m2!1sen!2sus!4v1673342758968!5m2!1sen!2sus"
              title="PCCOE Akurdi Campus Map Location" loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

      </div>

      <div class="footer-useful-links text-center">
        <p class="mb-0">
          <strong>Useful Links :</strong>
          <span><a href="http://www.unipune.ac.in" target="_blank" rel="noopener noreferrer">SPPU</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.aicte-india.org" target="_blank" rel="noopener noreferrer">AICTE</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.dtemaharashtra.gov.in" target="_blank" rel="noopener noreferrer">DTE</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.ugc.ac.in" target="_blank" rel="noopener noreferrer">UGC</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="https://mahaeschol.maharashtra.gov.in/MahaEschol/Scholarships" target="_blank" rel="noopener noreferrer">Samaj Kalyan Vibhag</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://antiragging.in/site/affidavits_registration_form.aspx" target="_blank" rel="noopener noreferrer">Anti Ragging</a></span>
          <span aria-hidden="true">|</span>
          <span><a href="http://www.nbaind.org" target="_blank" rel="noopener noreferrer">NBA</a></span>
        </p>
      </div>
    </div>
  </div>

  <!-- Slim Dark Legal Bar -->
  <div class="footer-bottom-strip">
    <div class="container footer-bottom-inner">
      <div>
        <span>Copyright &copy; <?= date('Y') ?> Pimpri Chinchwad College of Engineering <strong>(PCCOE)</strong></span>
      </div>
      <div>
        <span>Designed &amp; Developed by <a href="http://pcet.org.in/digital-marketing-team/" target="_blank"
            rel="noopener noreferrer" class="team-badge-link">Digital Marketing Team, PCET</a></span>
      </div>
    </div>
  </div>
</footer>

<!-- Sticky Right-Side Quick Access Bar -->
<aside class="pccoe-quick-access-bar" aria-label="Quick Access Bar">
  <a href="https://www.facebook.com/pages/PCCOE/725095680876531" target="_blank" rel="noopener noreferrer"
    class="quick-access-link facebook" title="Facebook" aria-label="PCCOE Facebook">
    <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
  </a>
  <a href="https://www.linkedin.com/school/pimpri-chinchwad-college-of-engineering" target="_blank"
    rel="noopener noreferrer" class="quick-access-link linkedin" title="LinkedIn" aria-label="PCCOE LinkedIn">
    <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
  </a>
  <a href="https://twitter.com/pccoe_pune" target="_blank" rel="noopener noreferrer"
    class="quick-access-link twitter" title="X (Twitter)" aria-label="PCCOE Twitter">
    <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
  </a>
  <a href="https://www.instagram.com/pccoepune/" target="_blank" rel="noopener noreferrer"
    class="quick-access-link instagram" title="Instagram" aria-label="PCCOE Instagram">
    <i class="fa-brands fa-instagram" aria-hidden="true"></i>
  </a>
  <a href="https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA" target="_blank" rel="noopener noreferrer"
    class="quick-access-link youtube" title="YouTube" aria-label="PCCOE YouTube">
    <i class="fa-brands fa-youtube" aria-hidden="true"></i>
  </a>
</aside>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top-btn" type="button" title="Back to top" aria-label="Back to top">
  <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Gallery Lightbox Modal -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered lightbox-dialog">
    <div class="modal-content bg-dark text-white border-0 shadow-lg overflow-hidden">
      <div class="modal-header border-secondary py-2 px-3">
        <h6 class="modal-title text-truncate mb-0" id="lightboxCaption">Preview</h6>
        <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-2">
        <img id="lightboxImg" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='1' height='1'/%3E" alt="Gallery Preview" class="img-fluid rounded mx-auto">
      </div>
    </div>
  </div>
</div>

<script crossorigin="anonymous" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js?v=<?= e(ASSET_VERSION) ?>"></script>
