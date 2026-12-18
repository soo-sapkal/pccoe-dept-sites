<?php
$pageTitle = 'Contact AI & ML Department - PCCOE Pune | Get in Touch';
$pageDescription = 'Contact PCCOE\'s AI & ML Department in Pune. Send inquiries about admissions, programs, or research. Call 020-27653168-2153 or email head.cse@pccoepune.org.';
$pageKeywords = 'contact AI ML department, PCCOE Pune contact, admission inquiries, head.cse@pccoepune.org, PCCOE Akurdi address, contact form';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

  <?php include __DIR__ . '/partials/header.php'; ?>

  <section class="page-header-banner" aria-label="Page Title &amp; Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Contact</span>
      </nav>
      <h1 class="page-title">Contact Us</h1>
      <p class="page-subtitle">
        Get in touch with the Department of Computer Science &amp; Engineering (AI &amp; ML) at PCCOE, Pune.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article class="col-lg-9 col-md-8 page-article">

        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <div class="card-header bg-info text-white py-3 px-4">
            <h5 class="m-0 fw-bold text-uppercase d-flex align-items-center gap-2">
              <i class="fa-solid fa-envelope text-warning" aria-hidden="true"></i> Contact us
            </h5>
          </div>
          <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold text-center mb-3" style="color: var(--pccoe-navy-darkest);">Contact us</h2>
            <p class="text-center text-muted mx-auto mb-5" style="max-width: 680px;">
              Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you
              within a matter of hours to help you.
            </p>

            <div class="row g-4 align-items-stretch">
              <!-- Contact Form Column -->
              <div class="col-lg-8 col-md-7">
                <form id="contact-form" method="POST" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="name" class="form-label contact-form-label">Your name</label>
                      <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name"
                        required>
                    </div>
                    <div class="col-md-6">
                      <label for="email" class="form-label contact-form-label">Your email</label>
                      <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email"
                        required>
                    </div>
                    <div class="col-12">
                      <label for="subject" class="form-label contact-form-label">Subject</label>
                      <input type="text" id="subject" name="subject" class="form-control"
                        placeholder="Subject of your inquiry">
                    </div>
                    <div class="col-12">
                      <label for="message" class="form-label contact-form-label">Your message</label>
                      <textarea id="message" name="message" rows="4" class="form-control"
                        placeholder="Write your message here..." required></textarea>
                    </div>
                    <div class="col-12 pt-2">
                      <button class="btn btn-danger px-4 py-2" type="submit" name="send">
                        <i class="fa-solid fa-paper-plane me-1"></i> Send
                      </button>
                    </div>
                    <div class="col-12">
                      <div class="status"></div>
                    </div>
                  </div>
                </form>
              </div>

              <!-- Contact Info Column -->
              <div class="col-lg-4 col-md-5">
                <div class="contact-info-box text-center d-flex flex-column justify-content-center">
                  <ul class="list-unstyled mb-0">
                    <li class="contact-info-item">
                      <i class="fa-solid fa-location-dot fa-2x contact-info-icon" aria-hidden="true"></i>
                      <p class="contact-info-text">India</p>
                    </li>
                    <li class="contact-info-item">
                      <i class="fa-solid fa-phone fa-2x contact-info-icon" aria-hidden="true"></i>
                      <p class="contact-info-text"><a href="tel:02027653168"
                          style="color: inherit;">020-27653168-2153</a></p>
                    </li>
                    <li class="contact-info-item">
                      <i class="fa-solid fa-envelope fa-2x contact-info-icon" aria-hidden="true"></i>
                      <!-- <p class="contact-info-text"><a href="mailto:head.cse@pccoepune.org" -->
                      <p class="contact-info-text"><a href="mailto:soham.sapkal24@pccoepune.org"
                          style="color: inherit;">head.cse@pccoepune.org</a></p>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

          </div>
        </div>

      </article>
    </div>
  </main>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>