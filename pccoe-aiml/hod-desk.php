<?php
$pageTitle = 'HOD Message - AI & ML Department | PCCOE Pune';
$pageDescription = 'Message from Dr. Anuradha Thakare, HOD of AI & ML Department at PCCOE Pune. Discover our innovative approach to AI and ML education and industry collaboration.';
$pageKeywords = 'HOD AI & ML, Dr. Anuradha Thakare, PCCOE CSE AI ML, AI ML course, Less Teaching More Learning, robotics, computer vision, natural language processing, co-teaching industry experts';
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
        <span>About us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">HOD Desk</span>
      </nav>
      <h1 class="page-title">HOD Desk</h1>
      <p class="page-subtitle">
        Official message from Dr. Anuradha Thakare, Professor &amp; Head of Computer Science &amp; Engineering (AI &amp; ML).
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-quote-left" aria-hidden="true"></i> MESSAGE FROM HOD
            </h2>
          </div>

          <div class="hod-profile-layout">

            <article class="faculty-card profile-card text-center">
              <div class="profile-photo-wrap">
                <img class="profile-photo" src="assets/images/about-us/hod-desk/anuradha-thakare-hod.webp"
                  alt="Dr. Anuradha Thakare - Professor &amp; Head CSE (AI &amp; ML)">
              </div>
              <h3 class="faculty-card-name">Dr. Anuradha Thakare</h3>
              <p class="faculty-card-desig mb-1">Professor &amp; Head CSE (AI &amp; ML)</p>
              <div class="faculty-card-email text-muted text-break mb-2">anuradha.thakare@pccoepune.org</div>
              <div class="mt-3">
                <a href="https://www.anuradhathakare.in" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                  <i class="fa-solid fa-globe me-1"></i> Personal Website
                </a>
              </div>
              <!-- Preserved commented-out research links from source aiml-hod:
              <a href="https://www.scopus.com/authid/detail.uri?authorId=6601981341" class="card-link">Scopus Profile</a>
              <a href="https://scholar.google.com/citations?hl=en&user=g6rOllcAAAAJ" class="card-link">Google Scholar Profile</a>
              -->
            </article>

            <div class="profile-message text-justify">
              <p>
                The CSE (AI&amp;ML) program at PCCOE follows: <strong class="text-navy-dark">&ldquo; Less Teaching, More Learning! &rdquo;</strong>
                Department aims to produce the graduates who will demonstrate world-class expertise in AI and ML
                and emerging technologies which help them to stands in crowd and grow careers in the technological era.
              </p>
              <p>
                A four-year under-graduate B.Tech course in <strong>CSE (AI&amp;ML)</strong> aims to develop a strong
                foundation by using the principles and technologies that consist of many facets of Artificial Intelligence.
                The curriculum provides opportunities to learn modern AI tools and technologies. Students tackle real-world
                problems in robotics, computer vision, and natural language processing etc, gaining expertise in machine
                learning pipeline, data handling, knowledge representation, probabilistic models, and maximum practical
                implementations. The state-of-the-art curriculum is delivered in collaboration with industry experts through
                Co-teaching program. We believe that the collaboration with stakeholders from education, industry, and
                other sectors, produces skilled and ethically responsible engineers to benefit the society.
              </p>
            </div>

          </div>
        </section>

        <!-- Preserved commented-out Best Practices at Department block from source aiml-hod -->
        <!--
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">Best practices at department</h2>
          </div>
          <ul>
            <li>Academic Coordinators</li>
            <li>Honours Courses</li>
            <li>Research and Development</li>
            <li>Research Special Interest Groups</li>
            <li>Specialized Labs</li>
            <li>Parent Teacher Guardian</li>
          </ul>
        </section>
        -->

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
