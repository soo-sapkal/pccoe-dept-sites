<?php
$pageTitle = 'Academic Administration | PCCOE MCA Pune';
$pageDescription = 'Programme Assessment Committee members and faculty coordinators for MCA modules.';
$pageKeywords = 'PCCOE MCA, Academic Administration, Pune';
$ogUrl = 'https://mca.pccoepune.com/academics-administration.php';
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
        <a href="academics.php">Academics</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Academic Administration</span>
      </nav>
      <h1 class="page-title">Academic Administration</h1>
      <p class="page-subtitle">Programme Assessment Committee members and faculty coordinators for MCA modules.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">
        <?php $showAcademicCalendar = true; include __DIR__ . '/partials/academic-photos.php'; ?>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-users"></i> Programme Assessment Committee (PAC) Members</h2>
          </div>
          <div class="bos-table-wrap table-responsive">
            <table class="bos-table" aria-label="Programme Assessment Committee (PAC) Members">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Staff Name</th><th scope="col">Designation</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Dr. Ashvini C. Ladekar</td><td>HOD-MCA, PAC In Charge</td></tr>
                <tr><td>2</td><td>Prof. Anjana R. Arakerimath</td><td>Associate Professor, PAC Member</td></tr>
                <tr><td>3</td><td>Prof. Bali S. Khurana</td><td>Assistant Professor, PAC Member</td></tr>
                <tr><td>4</td><td>Prof. Rajkamal Sangole</td><td>Assistant Professor, PAC Member</td></tr>
                <tr><td>5</td><td>Prof. Anand A. Jain</td><td>Assistant Professor, PAC Member</td></tr>
                <tr><td>6</td><td>Prof. Suchita Borkar</td><td>Assistant Professor, PAC Member</td></tr>
                <tr><td>7</td><td>Prof. Prakash Ukhalkar</td><td>Assistant Professor, PAC Member</td></tr>
                <tr><td>8</td><td>Dr. Avinash Chormale</td><td>Assistant Professor, PAC Member</td></tr>
              </tbody>
            </table>
          </div>
        </section>

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-users"></i> Module Coordinators</h2>
          </div>
          <div class="bos-table-wrap table-responsive">
            <table class="bos-table" aria-label="Module Coordinators">
              <thead>
                <tr><th scope="col">Sr. No.</th><th scope="col">Staff Name</th><th scope="col">Module</th></tr>
              </thead>
              <tbody>
                <tr><td>1</td><td>Prof. Anjana R. Arakerimath</td><td>Software Engineering</td></tr>
                <tr><td>2</td><td>Prof. Bali S. Khurana</td><td>Data Analytics</td></tr>
                <tr><td>3</td><td>Prof. Anand A. Jain</td><td>Platform Based Development</td></tr>
                <tr><td>4</td><td>Prof. Rajkamal Sangole</td><td>Platform Based Development</td></tr>
                <tr><td>5</td><td>Prof. Suchita Borkar</td><td>Mathematics and Statistics</td></tr>
                <tr><td>6</td><td>Prof. Prakash Ukhalkar</td><td>Network and Security</td></tr>
                <tr><td>7</td><td>Dr. Avinash Chormale</td><td>Data Analytics</td></tr>
              </tbody>
            </table>
          </div>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
