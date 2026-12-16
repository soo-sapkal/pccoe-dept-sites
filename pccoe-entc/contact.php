<?php
require_once __DIR__ . '/includes/bootstrap.php';
ensure_session();

$pageTitle = 'Contact E&TC Department - PCET | PCCOE Pune';
$pageDescription = 'Reach PCCOE\'s E&TC department for admissions, research & industry collaboration.';
$sidebarSection = 'portal';

// Single point of configuration for contact form recipient & mailto links.
// Original production emails commented out for testing:
// $contactEmail = DEPT_EMAIL; // 'hod.entc@pccoepune.org'
// $hodPersonalEmail = 'ajit.patil@pccoepune.org';
$contactEmail = 'soham.sapkal24@pccoepune.org';
$pageKeywords = 'Contact PCCOE E&TC, Akurdi Pune, ' . $contactEmail;

$formData = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'phone' => '',
    'message' => '',
];
$contactErrors = [];
$contactFlash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    foreach ($formData as $field => $default) {
        $value = $_POST[$field] ?? '';
        if (!is_string($value) || strpos($value, "\0") !== false || !preg_match('//u', $value)) {
            $contactErrors[] = 'Invalid form field. Please check your submission.';
            continue;
        }
        $formData[$field] = trim($value);
    }
    $honeypot = $_POST['website'] ?? '';
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (!verify_csrf_token(is_string($submittedToken) ? $submittedToken : null)) {
        $contactErrors[] = 'Your session expired or the security token was invalid. Please reload and try again.';
    } elseif ($honeypot !== '') {
        // Silently ignore automated bot submissions
        $_SESSION['contact_flash'] = [
            'type' => 'success',
            'message' => 'Thank you for contacting the Department of E&TC Engineering. Your inquiry has been received.',
        ];
        header('Location: contact.php#entcContactForm');
        exit;
    } else {
        if (utf8_strlen($formData['name']) < 2 || utf8_strlen($formData['name']) > 100) {
            $contactErrors[] = 'Please enter your full name (2 to 100 characters).';
        }
        $validEmail = filter_var($formData['email'], FILTER_VALIDATE_EMAIL);
        if ($validEmail === false) {
            $contactErrors[] = 'Please enter a valid email address.';
        }
        if (utf8_strlen($formData['subject']) < 2 || utf8_strlen($formData['subject']) > 150) {
            $contactErrors[] = 'Please enter a subject (2 to 150 characters).';
        }
        if ($formData['phone'] !== '' && !preg_match('/^[0-9+ ()\-]{7,18}$/', $formData['phone'])) {
            $contactErrors[] = 'Please enter a valid 7 to 15 digit phone number.';
        }
        if (utf8_strlen($formData['message']) < 5 || utf8_strlen($formData['message']) > 3000) {
            $contactErrors[] = 'Please enter a message (at least 5 characters).';
        }

        if (empty($contactErrors) && $validEmail !== false) {
            $cleanSubject = preg_replace('/[\r\n]+/', ' ', $formData['subject']);
            $cleanName = preg_replace('/[\r\n]+/', ' ', $formData['name']);
            $cleanPhone = preg_replace('/[\r\n]+/', ' ', $formData['phone']);
            $safeEmail = str_replace(["\r", "\n"], '', $validEmail);

            $headers = implode("\r\n", [
                'From: PCCOE E&TC Portal <no-reply@entc.pccoepune.com>',
                'Reply-To: ' . $safeEmail,
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
            ]);

            $body = "Name: {$cleanName}\n"
                . "Email: {$safeEmail}\n"
                . "Phone: " . ($cleanPhone !== '' ? $cleanPhone : 'Not provided') . "\n\n"
                . "Message:\n{$formData['message']}\n";

            $sent = function_exists('mail')
                && mail($contactEmail, '[PCCOE E&TC Contact] ' . $cleanSubject, $body, $headers);
            if ($sent) {
                $_SESSION['contact_flash'] = [
                    'type' => 'success',
                    'message' => 'Thank you! Your message has been sent to ' . $contactEmail . '. We will respond shortly.',
                ];
            } else {
                $_SESSION['contact_flash'] = [
                    'type' => 'warning',
                    'message' => 'Your inquiry was validated, but the server mail service is currently unavailable. Please email ' . $contactEmail . ' directly.',
                ];
            }
            header('Location: contact.php#entcContactForm');
            exit;
        }
    }
}

$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>
    <?php include __DIR__ . '/partials/header.php'; ?>
    <section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
        <div class="elem-container">
            <nav aria-label="Breadcrumbs" class="breadcrumbs-nav"><a href="index.php"><i class="fa-solid fa-house"></i>
                    Home</a> <i class="fa-solid fa-chevron-right fa-2xs mx-1"></i> <span
                    class="current-page">Contact</span></nav>
            <h1 class="page-title">Contact Us</h1>
            <p class="page-subtitle">Get in touch with the Department of Electronics &amp; Telecommunication
                Engineering, PCCOE Pune</p>
        </div>
    </section>
    <div class="elem-container">
        <div class="internal-page-grid">
            <?php include __DIR__ . '/partials/sidebar.php'; ?>
            <main class="page-article" id="main-content" tabindex="-1">
                <div class="row g-4 align-items-start">
                    <div class="col-xl-7">
                        <section class="content-card" id="contactFormCard">
                            <div class="content-card-header">
                                <h2 class="content-card-title"><i class="fa-solid fa-paper-plane"></i> Get in Touch</h2>
                            </div>
                            <?php if (is_array($contactFlash)): ?>
                                <div aria-live="polite"
                                    class="alert alert-<?= e($contactFlash['type'] ?? 'info') ?> mb-3 small" role="alert">
                                    <i
                                        class="fa-solid <?= ($contactFlash['type'] ?? '') === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?> me-2"></i><?= e($contactFlash['message'] ?? '') ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($contactErrors)): ?>
                                <div aria-live="polite" class="alert alert-danger mb-3 small" role="alert">
                                    <ul class="mb-0 ps-3">
                                        <?php foreach ($contactErrors as $err): ?>
                                            <li><?= e($err) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <form action="contact.php" id="entcContactForm" method="post">
                                <input name="csrf_token" type="hidden" value="<?= e($csrfToken) ?>" />
                                <div aria-hidden="true" class="visually-hidden">
                                    <label for="contactWebsite">Website</label>
                                    <input autocomplete="off" id="contactWebsite" name="website" tabindex="-1"
                                        type="text" value="" />
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold" for="contactName">Your Name</label>
                                        <input class="form-control" id="contactName" name="name"
                                            placeholder="Enter your full name" required="" type="text"
                                            value="<?= e($formData['name']) ?>" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold" for="contactEmail">Email Address</label>
                                        <input class="form-control" id="contactEmail" name="email"
                                            placeholder="Enter your email" required="" type="email"
                                            value="<?= e($formData['email']) ?>" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold" for="contactSubject">Subject</label>
                                        <input class="form-control" id="contactSubject" name="subject"
                                            placeholder="Admission / Research / General" required="" type="text"
                                            value="<?= e($formData['subject']) ?>" />
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold" for="contactPhone">Phone Number</label>
                                        <input class="form-control" id="contactPhone" name="phone"
                                            pattern="[0-9+ \(\)\-]{7,18}" placeholder="+91 XXXXX XXXXX"
                                            title="Enter a valid 7 to 15 digit phone number" type="tel"
                                            value="<?= e($formData['phone']) ?>" />
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-bold" for="contactMessage">Message</label>
                                        <textarea class="form-control" id="contactMessage" name="message"
                                            placeholder="Write your message here..." required=""
                                            rows="4"><?= e($formData['message']) ?></textarea>
                                    </div>
                                    <div
                                        class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                        <button class="glance-btn border-0" name="send" type="submit"><i
                                                class="fa-solid fa-paper-plane"></i> Send Message</button>
                                        <a class="faculty-btn outline"
                                            href="mailto:<?= e($contactEmail) ?>?subject=E%26TC%20Department%20Inquiry"><i
                                                class="fa-solid fa-envelope"></i> Email Directly</a>
                                    </div>
                                </div>
                            </form>
                            <div class="mt-4 pt-3 border-top">
                                <div class="row g-2 small text-secondary">
                                    <div class="col-sm-6"><i
                                            class="fa-solid fa-clock text-warning me-2"></i><strong>Office
                                            Hours:</strong> Mon – Fri, 9:00 AM – 5:00 PM</div>
                                    <div class="col-sm-6"><i
                                            class="fa-solid fa-building text-warning me-2"></i><strong>DTE
                                            Code:</strong> 6175 • SPPU Affiliated</div>
                                </div>
                            </div>
                        </section>
                    </div>
                    <div class="col-xl-5">
                        <section class="content-card mb-4">
                            <div class="content-card-header">
                                <h2 class="content-card-title"><i class="fa-solid fa-address-book"></i> Contact Details
                                </h2>
                            </div>
                            <div class="outcome-items-list">
                                <div class="outcome-row">
                                    <span class="outcome-code-tag"><i class="fa-solid fa-location-dot"></i></span>
                                    <div class="outcome-desc-text"><strong>Address:</strong><br />E&amp;TC Engg Dept,
                                        Pimpri Chinchwad College Of Engineering, Sector - 26, Pradhikaran, Nigdi, Near
                                        Akurdi Railway Station, Pune - 411 044.</div>
                                </div>
                                <div class="outcome-row">
                                    <span class="outcome-code-tag"><i class="fa-solid fa-phone"></i></span>
                                    <div class="outcome-desc-text"><strong>HoD Office:</strong>
                                        020-27600000-2101<br /><strong>Mobile:</strong> +91 9960984347</div>
                                </div>
                                <div class="outcome-row">
                                    <span class="outcome-code-tag"><i class="fa-solid fa-envelope"></i></span>
                                    <div class="outcome-desc-text">
                                        <strong>Email:</strong><br /><?php /* Original emails commented out for testing: <a href="mailto:hod.entc@pccoepune.org">hod.entc@pccoepune.org</a><br/><a href="mailto:ajit.patil@pccoepune.org">ajit.patil@pccoepune.org</a> */ ?><a
                                            href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a></div>
                                </div>
                            </div>
                        </section>
                        <section class="content-card p-2">
                            <div class="ratio ratio-16x9 rounded overflow-hidden">
                                <iframe allowfullscreen="" loading="lazy"
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3780.2732828065427!2d73.75945111484475!3d18.651728787332683!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2b9e76c8fa205%3A0x1b210131915734fd!2sPCCOE%20-%20Pimpri%20Chinchwad%20College%20Of%20Engineering!5e0!3m2!1sen!2sin!4v1633337820818!5m2!1sen!2sin"
                                    title="PCCOE Campus Location Map"></iframe>
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>