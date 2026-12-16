<?php
http_response_code(404);
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = '404 Page Not Found | E&TC Department - PCCOE Pune';
$pageDescription = 'Page not found - Department of Electronics and Telecommunication Engineering, PCCOE Pune.';
$pageRobots      = 'noindex';
$pageNoCanonical = true;
$pageNoOg        = true;
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="elem-container">
<nav aria-label="Breadcrumbs" class="breadcrumbs-nav">
<a href="index.php"><i class="fa-solid fa-house"></i> Home</a> <i class="fa-solid fa-chevron-right mx-2 small"></i> <span class="current-page">404 Not Found</span>
</nav>
<h1 class="page-title">404 — Page Not Found</h1>
<p class="page-subtitle">The requested department page or document could not be located on this server.</p>
</div>
</section>
<main class="main-content-stream py-5" id="main-content" tabindex="-1">
<div class="container">
<div class="content-block-card text-center py-5">
<div class="mb-3" style="font-size: 3rem; color: var(--pccoe-blue);">
<i aria-hidden="true" class="fa-solid fa-compass"></i>
</div>
<h2 class="content-card-title justify-content-center mb-3">
<span>Return to Department Resources</span>
</h2>
<p class="text-secondary mx-auto mb-4" style="max-width: 580px;">
          The link you followed may have been moved or renamed. Use the department navigation or the shortcuts below to locate academic programs, faculty profiles, labs, and circulars.
        </p>
<div class="d-flex flex-wrap justify-content-center gap-3">
<a class="btn btn-primary px-4 py-2 fw-semibold" href="index.php">
<i aria-hidden="true" class="fa-solid fa-house me-2"></i>Back to Home
          </a>
<a class="btn btn-outline-primary px-4 py-2 fw-semibold" href="faculty-profile.php">
<i aria-hidden="true" class="fa-solid fa-users me-2"></i>Faculty Directory
          </a>
<a class="btn btn-outline-secondary px-4 py-2 fw-semibold" href="contact.php">
<i aria-hidden="true" class="fa-solid fa-envelope me-2"></i>Contact Department
          </a>
</div>
</div>
</div>
</main>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
