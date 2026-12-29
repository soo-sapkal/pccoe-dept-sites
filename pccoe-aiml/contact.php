<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (bool) ini_get('session.cookie_secure'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$esc = static function (?string $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$utf8Len = static function (string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    if (function_exists('iconv_strlen')) {
        $len = iconv_strlen($value, 'UTF-8');
        if ($len !== false) {
            return $len;
        }
    }
    return strlen($value);
};

$contactEmail = 'head.cse@pccoepune.org';
// Temporary test routing. Set to $contactEmail after testing.
$formRecipient = 'soham.sapkal24@pccoepune.org';

$pageTitle = 'Contact AI & ML Department - PCCOE Pune | Get in Touch';
$pageDescription = 'Contact PCCOE\'s AI & ML Department in Pune. Send inquiries about admissions, programs, or research. Call 020-27653168-2153 or email ' . $contactEmail . '.';
$pageKeywords = 'contact AI ML department, PCCOE Pune contact, admission inquiries, ' . $contactEmail . ', PCCOE Akurdi address, contact form';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$formData = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => '',
];
$contactErrors = [];
$contactFlash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['send'])) {
    foreach ($formData as $field => $default) {
        $value = $_POST[$field] ?? '';
        if (!is_string($value) || strpos($value, "\0") !== false || !preg_match('//u', $value)) {
            $contactErrors[] = 'Invalid form field. Please check your submission.';
            continue;
        }
        $formData[$field] = trim($value);
    }

    $honeypot = $_POST['website'] ?? '';
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!is_string($submittedToken) || $submittedToken === '' || !hash_equals($_SESSION['csrf_token'], $submittedToken)) {
        $contactErrors[] = 'Your session expired or the security token was invalid. Please reload and try again.';
    } elseif ($honeypot !== '') {
        // Silently ignore automated bot submissions
        $_SESSION['contact_flash'] = [
            'type' => 'success',
            'message' => 'Thank you for contacting the Department of CSE (AI & ML). Your inquiry has been received.',
        ];
        header('Location: contact.php#contact-form');
        exit;
    } else {
        if ($utf8Len($formData['name']) < 2 || $utf8Len($formData['name']) > 100) {
            $contactErrors[] = 'Please enter your full name (2 to 100 characters).';
        }
        $validEmail = filter_var($formData['email'], FILTER_VALIDATE_EMAIL);
        if ($validEmail === false) {
            $contactErrors[] = 'Please enter a valid email address.';
        }
        if ($utf8Len($formData['subject']) < 2 || $utf8Len($formData['subject']) > 150) {
            $contactErrors[] = 'Please enter a subject (2 to 150 characters).';
        }
        if ($utf8Len($formData['message']) < 5 || $utf8Len($formData['message']) > 3000) {
            $contactErrors[] = 'Please enter a message (at least 5 characters).';
        }

        if (empty($contactErrors) && $validEmail !== false) {
            $cleanSubject = preg_replace('/[\r\n]+/', ' ', $formData['subject']);
            $cleanName = preg_replace('/[\r\n]+/', ' ', $formData['name']);
            $safeEmail = str_replace(["\r", "\n"], '', $validEmail);

            $headers = implode("\r\n", [
                'From: PCCOE CSE (AI & ML) Portal <no-reply@aiml.pccoepune.com>',
                'Reply-To: ' . $safeEmail,
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
            ]);

            $body = "Name: {$cleanName}\n"
                . "Email: {$safeEmail}\n"
                . "Message:\n{$formData['message']}\n";

            $sent = function_exists('mail')
                && @mail($formRecipient, '[PCCOE AIML Contact] ' . $cleanSubject, $body, $headers);
            if ($sent) {
                $_SESSION['contact_flash'] = [
                    'type' => 'success',
                    'message' => 'Thank you! Your message has been sent. We will respond shortly.',
                ];
            } else {
                $_SESSION['contact_flash'] = [
                    'type' => 'warning',
                    'message' => 'Your inquiry was validated, but the server mail service is currently unavailable. Please email ' . $contactEmail . ' directly.',
                ];
            }
            header('Location: contact.php#contact-form');
            exit;
        }
    }
}

$csrfToken = $_SESSION['csrf_token'];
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
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <div class="card shadow-sm border-0 mb-4 overflow-hidden">
          <div class="card-header bg-info text-white py-3 px-4">
            <h5 class="m-0 fw-bold text-uppercase d-flex align-items-center gap-2">
              <i class="fa-solid fa-envelope text-warning" aria-hidden="true"></i> Contact us
            </h5>
          </div>
          <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold text-center mb-3 text-navy-dark">Contact us</h2>
            <p class="text-center text-muted mx-auto mb-5 mw-680">
              Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you
              within a matter of hours to help you.
            </p>

            <div class="row g-4 align-items-stretch">
              <!-- Contact Form Column -->
              <div class="col-lg-8 col-md-7">
                <?php if (is_array($contactFlash)): ?>
                  <div aria-live="polite"
                    class="alert alert-<?= $esc($contactFlash['type'] ?? 'info') ?> mb-3 small" role="alert">
                    <i class="fa-solid <?= ($contactFlash['type'] ?? '') === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> me-2"></i><?= $esc($contactFlash['message'] ?? '') ?>
                  </div>
                <?php endif; ?>
                <?php if (!empty($contactErrors)): ?>
                  <div aria-live="polite" class="alert alert-danger mb-3 small" role="alert">
                    <ul class="mb-0 ps-3">
                      <?php foreach ($contactErrors as $err): ?>
                        <li><?= $esc($err) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                <?php endif; ?>

                <form id="contact-form" action="contact.php" method="POST">
                  <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
                  <div aria-hidden="true" class="visually-hidden">
                    <label for="contactWebsite">Website</label>
                    <input autocomplete="off" id="contactWebsite" name="website" tabindex="-1" type="text" value="">
                  </div>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="name" class="form-label contact-form-label">Your name</label>
                      <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name"
                        value="<?= $esc($formData['name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                      <label for="email" class="form-label contact-form-label">Your email</label>
                      <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email"
                        value="<?= $esc($formData['email']) ?>" required>
                    </div>
                    <div class="col-12">
                      <label for="subject" class="form-label contact-form-label">Subject</label>
                      <input type="text" id="subject" name="subject" class="form-control"
                        placeholder="Subject of your inquiry" value="<?= $esc($formData['subject']) ?>" required>
                    </div>
                    <div class="col-12">
                      <label for="message" class="form-label contact-form-label">Your message</label>
                      <textarea id="message" name="message" rows="4" class="form-control"
                        placeholder="Write your message here..." required><?= $esc($formData['message']) ?></textarea>
                    </div>
                    <div class="col-12 pt-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
                      <button class="btn btn-danger px-4 py-2" type="submit" name="send">
                        <i class="fa-solid fa-paper-plane me-1"></i> Send
                      </button>
                      <a class="btn btn-outline-primary btn-sm"
                        href="mailto:<?= $esc($contactEmail) ?>?subject=CSE%20(AI%20%26%20ML)%20Department%20Inquiry">
                        <i class="fa-solid fa-envelope me-1"></i> Email Directly
                      </a>
                    </div>
                    <div class="col-12">
                      <div class="status"></div>
                    </div>
                  </div>
                </form>
              </div>

              <!-- Contact Info Column -->
              <div class="col-lg-4 col-md-5">
                <div class="pccoe-contact-list h-100 justify-content-center">
                  <div class="pccoe-contact-item">
                    <span class="pccoe-contact-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                    <div>
                      <h3 class="h6 fw-bold text-navy-dark mb-1">Address</h3>
                      <p class="small text-secondary mb-0">CSE (AI &amp; ML) Dept, Pimpri Chinchwad College Of Engineering, Sector - 26, Pradhikaran, Nigdi, Pune - 411 044.</p>
                    </div>
                  </div>
                  <div class="pccoe-contact-item">
                    <span class="pccoe-contact-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                    <div>
                      <h3 class="h6 fw-bold text-navy-dark mb-1">Phone</h3>
                      <p class="small mb-0"><a href="tel:02027653168" class="fw-semibold text-decoration-none">020-27653168-2153</a></p>
                    </div>
                  </div>
                  <div class="pccoe-contact-item">
                    <span class="pccoe-contact-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                    <div>
                      <h3 class="h6 fw-bold text-navy-dark mb-1">Email</h3>
                      <p class="small mb-0"><a href="mailto:<?= $esc($contactEmail) ?>" class="fw-semibold text-decoration-none text-break"><?= $esc($contactEmail) ?></a></p>
                    </div>
                  </div>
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
