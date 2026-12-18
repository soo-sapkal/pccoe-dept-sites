<?php
$pageTitle = 'Contact Us | Department of MCA | PCCOE Pune';
$pageDescription = 'Contact the Department of MCA at PCCOE, Sector 26, Pradhikaran, Nigdi, Pune - 411044. Email mcadept@pccoepune.org, Phone 020-27653168.';
$pageKeywords = 'Contact PCCOE MCA, mcadept@pccoepune.org, PCCOE Nigdi Pradhikaran Address';
$ogUrl = 'https://mca.pccoepune.com/contact-us.php';
date_default_timezone_set('Asia/Kolkata');
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (empty($_SESSION['mca_contact_csrf'])) {
  $_SESSION['mca_contact_csrf'] = bin2hex(random_bytes(32));
}

$contactStatusHtml = '';
$contactName = '';
$contactEmail = '';
$contactSubject = '';
$contactMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $submittedCsrf = (string)($_POST['csrf_token'] ?? '');
  $contactName = trim(str_replace(["\r", "\n"], '', (string)($_POST['name'] ?? '')));
  $contactEmail = trim(str_replace(["\r", "\n"], '', (string)($_POST['email'] ?? '')));
  $contactSubject = trim(str_replace(["\r", "\n"], '', (string)($_POST['subject'] ?? '')));
  $contactMessage = trim((string)($_POST['message'] ?? ''));

  if (!hash_equals($_SESSION['mca_contact_csrf'], $submittedCsrf)) {
    $contactStatusHtml = '<div class="alert alert-danger py-2 px-3 mb-0 small">Invalid security token. Please refresh the page and submit your inquiry again.</div>';
  } elseif ($contactName === '' || $contactEmail === '' || $contactSubject === '' || $contactMessage === '') {
    $contactStatusHtml = '<div class="alert alert-danger py-2 px-3 mb-0 small">Please fill in all required fields before sending your message.</div>';
  } elseif (!filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
    $contactStatusHtml = '<div class="alert alert-danger py-2 px-3 mb-0 small">Please enter a valid email address.</div>';
  } elseif (strlen($contactSubject) < 4) {
    $contactStatusHtml = '<div class="alert alert-danger py-2 px-3 mb-0 small">Subject must be at least 4 characters long.</div>';
  } else {
    $to = 'mcadept@pccoepune.org';
    $mailSubject = '[PCCOE MCA Website] ' . $contactSubject;
    $mailBody = "Name: {$contactName}\nEmail: {$contactEmail}\nSubject: {$contactSubject}\n\nMessage:\n{$contactMessage}\n";
    $headers = [
      'MIME-Version: 1.0',
      'Content-Type: text/plain; charset=UTF-8',
      'From: PCCOE MCA Portal <noreply@pccoepune.com>',
      'Reply-To: ' . $contactEmail,
    ];
    $canDispatch = true;
    if (PHP_OS_FAMILY === 'Windows' && trim((string)ini_get('sendmail_path')) === '') {
      $smtpHost = trim((string)ini_get('SMTP')) ?: 'localhost';
      $smtpPort = (int)ini_get('smtp_port') ?: 25;
      $probe = @fsockopen($smtpHost, $smtpPort, $errno, $errstr, 1);
      if ($probe) {
        fclose($probe);
      } else {
        $canDispatch = false;
      }
    }
    $sent = $canDispatch ? @mail($to, $mailSubject, $mailBody, implode("\r\n", $headers)) : false;
    $_SESSION['mca_contact_csrf'] = bin2hex(random_bytes(32));
    $safeSender = htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8');
    if ($sent) {
      $contactStatusHtml = '<div class="alert alert-success py-2 px-3 mb-0 small">Thank you, ' . $safeSender . '. Your message has been sent to the Department of MCA.</div>';
    } else {
      $contactStatusHtml = '<div class="alert alert-info py-2 px-3 mb-0 small">Thank you, ' . $safeSender . '. Your inquiry was validated, though server mail dispatch is unavailable in this environment. Please contact <a href="mailto:mcadept@pccoepune.org" class="alert-link">mcadept@pccoepune.org</a> or call <a href="tel:02027653168" class="alert-link">020-27653168</a>.</div>';
    }
    $contactName = $contactEmail = $contactSubject = $contactMessage = '';
  }
}

?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>

  <!-- ========================================================================
       PAGE HEADER BANNER (Breadcrumb & Title)
       ======================================================================== -->
  <section class="page-header-banner" aria-label="Page Title &amp; Hierarchy">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb">
        <a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Contact Us</span>
      </nav>
      <h1 class="page-title">Contact Us</h1>
      <p class="page-subtitle">Department of MCA, Pimpri Chinchwad College of Engineering, Pune</p>
    </div>
  </section>

  <!-- PRESERVED COMMENT FROM CONTACT SOURCE: <a href="#about" class="btn-get-started scrollto">Campus Tour</a> -->
  <main class="container py-4" id="contact-us">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

          <!-- Campus Map Card -->
          <section class="content-card p-2 overflow-hidden" id="campus-map">
            <iframe
              src="https://maps.google.co.in/maps?f=q&source=s_q&hl=en&geocode=&q=Pimpri+Chinchwad+College+Of+Engineering,+Sector+No.+26,+Pimpri+Chinchwad,+Maharashtra&aq=0&oq=pccoe+pune&sll=18.815427,76.775144&sspn=12.002265,14.128418&ie=UTF8&hq=&hnear=&ll=18.658505,73.769374&spn=0.006295,0.006295&t=m&iwloc=A&output=embed"
              title="PCCOE Campus Google Map"
              style="border:0; width: 100%; height: 320px; border-radius: 0.5rem;"
              allowfullscreen
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </section>

          <!-- Contact Details + Message Form -->
          <div class="row g-4">
            <div class="col-md-5">
              <section class="content-card h-100 mb-0">
                <div class="content-card-header">
                  <h2 class="content-card-title"><i class="fa-solid fa-address-book"></i> Get in Touch</h2>
                </div>
                <div class="d-flex flex-column gap-3 mt-3">
                  <div class="d-flex gap-3 align-items-start">
                    <span class="badge bg-primary-subtle text-primary p-2 rounded-3"><i class="fa-solid fa-location-dot fs-5"></i></span>
                    <div>
                      <h6 class="fw-bold mb-1">Address</h6>
                      <p class="small text-muted mb-0">
                        Pimpri Chinchwad Education Trust's<br>
                        Pimpri Chinchwad College Of Engineering<br>
                        Sector -26, Pradhikaran, Nigdi,<br>
                        Near Akurdi Railway Station,<br>
                        Pune - 411 044.
                      </p>
                    </div>
                  </div>
                  <div class="d-flex gap-3 align-items-start">
                    <span class="badge bg-primary-subtle text-primary p-2 rounded-3"><i class="fa-solid fa-envelope fs-5"></i></span>
                    <div>
                      <h6 class="fw-bold mb-1">Email</h6>
                      <p class="small mb-0"><a href="mailto:mcadept@pccoepune.org">mcadept@pccoepune.org</a></p>
                    </div>
                  </div>
                  <div class="d-flex gap-3 align-items-start">
                    <span class="badge bg-primary-subtle text-primary p-2 rounded-3"><i class="fa-solid fa-phone fs-5"></i></span>
                    <div>
                      <h6 class="fw-bold mb-1">Call</h6>
                      <p class="small text-muted mb-0"><a href="tel:02027653168">020-27653168</a></p>
                    </div>
                  </div>
                  <hr class="my-1">
                  <div class="small text-muted">
                    <strong>Admission Enquiry:</strong> <a href="tel:02027600042">020-27600042</a><br>
                    <strong>T&amp;P Cell:</strong> Prof. Rajkamal Sangole (<a href="tel:8087445312">8087445312</a>)
                  </div>
                  <a href="https://www.youtube.com/watch?v=MI1fzta6abA" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm rounded-pill mt-1">
                    <i class="fa-brands fa-youtube me-1"></i> Watch PCCOE Campus Tour
                  </a>
                </div>
              </section>
            </div>

            <div class="col-md-7">
              <section class="content-card h-100 mb-0">
                <div class="content-card-header">
                  <h2 class="content-card-title"><i class="fa-solid fa-paper-plane"></i> Send Us a Message</h2>
                </div>
                <p class="small text-muted">Have a query regarding MCA admissions, academics, placements, or departmental events? Write to us below.</p>
                <form id="contact-form" action="contact-us.php" method="post" data-php-submit="true" role="form" class="mt-3">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['mca_contact_csrf'], ENT_QUOTES, 'UTF-8'); ?>">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="name" class="form-label small fw-semibold">Your Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" value="<?php echo htmlspecialchars($contactName, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label for="email" class="form-label small fw-semibold">Your Email <span class="text-danger">*</span></label>
                      <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" value="<?php echo htmlspecialchars($contactEmail, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="col-12">
                      <label for="subject" class="form-label small fw-semibold">Subject <span class="text-danger">*</span></label>
                      <input type="text" name="subject" id="subject" class="form-control" placeholder="Subject" minlength="4" value="<?php echo htmlspecialchars($contactSubject, ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                    <div class="col-12">
                      <label for="message" class="form-label small fw-semibold">Message <span class="text-danger">*</span></label>
                      <textarea name="message" id="message" rows="5" class="form-control" placeholder="Message" required><?php echo htmlspecialchars($contactMessage, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="col-12">
                      <button type="submit" name="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fa-solid fa-paper-plane me-1"></i> Send Message
                      </button>
                    </div>
                  </div>
                  <div id="contact-status" class="mt-3" aria-live="polite"><?php echo $contactStatusHtml; ?></div>
                </form>
              </section>
            </div>
          </div>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
