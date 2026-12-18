<?php
$pageTitle = 'PCCOE MCA | Master of Computer Applications in Pune | PCCOE';
$pageDescription = 'Explore the MCA programme at PCCOE Pune: check eligibility, curriculum, fees & placement records for the Master of Computer Applications course.';
$pageKeywords = 'MCA admissions PCCOE, MCA course Pune, Master of Computer Applications PCCOE, MCA eligibility fees, MCA placements PCCOE, MCA department Pune';
$ogUrl = 'https://mca.pccoepune.com/';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>

<?php include __DIR__ . '/partials/header.php'; ?>


  <!-- Preserved Commented Topper Modal & Assets:
  <div class="modal fade mt-5" id="TopperModal" tabindex="-1">
    <h5 class="modal-title">Congratulations to MCA Toppers!</h5>
    <img class="img-fluid" src="https://mca.pccoepune.com/assets/img/Topper_Card.png" width="470" height="470">
  </div>
  Preserved Commented Director's Desk:
  Dr. Govind N. Kulkarni | https://mca.pccoepune.com/assets/img/PCCOE-director.jpg | http://www.pccoepune.com/director.php
  Preserved Commented Tooltip Thumbnails:
  https://mca.pccoepune.com/data1/tooltips/ataglance.jpg, https://mca.pccoepune.com/data1/tooltips/state_level_event____xbing.jpg, https://mca.pccoepune.com/data1/tooltips/pccoe_mca_students_p_r57xg.jpg, https://mca.pccoepune.com/data1/tooltips/industry_visit.jpg, https://mca.pccoepune.com/data1/tooltips/pccoe_mca_faculties__tbacz.jpg, https://mca.pccoepune.com/data1/tooltips/felicitation_of_achi_cblth.jpg
  -->

  <!-- ========================================================================
       5. MCA HERO STAGE
       ======================================================================== -->
  <section class="mca-hero-stage" style="background-image: url('https://mca.pccoepune.com/assets/img/hero-bg.jpg');" aria-label="PCCOE MCA Department Hero">
    <div class="container">
      <div class="mca-hero-content">
        <div class="mca-hero-kicker">
          <i class="fa-solid fa-award"></i> NAAC Accredited &bull; Autonomous &bull; DTE Code - 6175
        </div>
        <h1 class="mca-hero-title">Welcome to <span>PCCOE - MCA</span> Department</h1>
        <p class="mca-hero-subtitle">
          Master of Computer Applications (Est. 2007) — Strengthening core computing concepts with practical learning, research, innovation, and industry excellence.
        </p>
        <div class="mca-hero-actions">
          <a href="about-mca.php" class="btn btn-warning fw-bold px-4 py-2 text-dark">
            <i class="fa-solid fa-compass"></i> Explore Department
          </a>
          <a href="admission.php" class="btn btn-outline-light fw-semibold px-4 py-2">
            <i class="fa-solid fa-graduation-cap"></i> Admissions 2026-27
          </a>
          <a href="pccoe-mca-training-and-placement.php" class="btn btn-outline-light fw-semibold px-4 py-2">
            <i class="fa-solid fa-briefcase"></i> Placements
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       6. KEY METRICS COUNTER SECTION
       ======================================================================== -->
  <section class="container metrics-section my-4" aria-label="MCA Department Key Metrics">
    <div class="row g-3 metrics-grid">
      <div class="col-6 col-lg-3">
        <div class="metric-card accent-red h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-calendar-check"></i></div>
          <div>
            <div class="metric-number" data-target="2007">2007</div>
            <div class="metric-label">Year of Establishment</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="metric-card h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-user-graduate"></i></div>
          <div>
            <div class="metric-number" data-target="60">60</div>
            <div class="metric-label">Annual MCA Intake</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="metric-card accent-gold h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-indian-rupee-sign"></i></div>
          <div>
            <div class="metric-number" data-target="20" data-prefix="&#8377;" data-suffix=" LPA">&#8377;20 LPA</div>
            <div class="metric-label">Highest Package (2026 Batch)</div>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="metric-card accent-cyan h-100">
          <div class="metric-icon-box"><i class="fa-solid fa-chart-line"></i></div>
          <div>
            <div class="metric-number" data-target="90.57" data-suffix="%">90.57%</div>
            <div class="metric-label">5-Year Avg. Placement</div>
          </div>
        </div>
      </div>
    </div>
    <!-- Preserved Commented Counts Section from source home:
    500 Our Alumni | 50 Projects | 50 Publications | 50 Recruiters
    -->
  </section>

  <!-- ========================================================================
       7. MAIN PORTAL 2-COLUMN GRID (Sidebar + Content Stream)
       ======================================================================== -->
  <div class="container main-layout-grid py-3" id="main-content">
    <div class="row g-4">

<?php include __DIR__ . '/partials/sidebar.php'; ?>

      <main class="col-lg-9 col-md-8 main-content-stream" role="main">

        <!-- HOD's Desk -->
        <section class="content-block-card" id="hod-desk">
          <div class="block-header">
            <h2 class="block-header-title">
              <i class="fa-solid fa-user-tie"></i> HOD's Desk
            </h2>
          </div>
          <div class="block-body">
            <div class="row g-4 align-items-center">
              <div class="col-md-4 text-center">
                <div class="p-3 rounded-3 border bg-light">
                  <img src="https://mca.pccoepune.com/assets/img/staff/HOD-Dr-Anjana-Arakerimath.webp"
                    alt="Dr. Anjana Arakerimath - Head of MCA Department"
                    class="img-fluid rounded-3 shadow-sm mx-auto mb-3" style="max-height: 240px; object-fit: cover;">
                  <h3 class="h5 fw-bold mb-1" style="color: var(--pccoe-navy-darkest);">Dr. Anjana Arakerimath</h3>
                  <div class="small fw-semibold text-muted">Head of Department (MCA)</div>
                </div>
              </div>
              <div class="col-md-8">
                <p class="about-dept-intro">
                  Leading the Department of MCA today comes with the responsibility of preparing students for a rapidly evolving technological world. Our focus is to ensure that students are not only academically strong but also capable of applying their knowledge in real-world situations.
                </p>
                <p class="about-dept-intro mb-3">
                  The programme is structured to strengthen core concepts while encouraging practical learning, innovation, and continuous skill development. We emphasize industry relevance, problem-solving ability, and adaptability so that our students are well-prepared for professional challenges.
                </p>
                <a href="about-mca.php#hodDesk" class="glance-btn">
                  Read More <i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </section>

        <!-- Master of Computer Application | At a Glance -->
        <section class="content-block-card" id="at-a-glance">
          <div class="block-header">
            <h2 class="block-header-title">
              <i class="fa-solid fa-shapes"></i> Master of Computer Application | At a Glance
            </h2>
            <span class="block-badge">DTE Code: 6175</span>
          </div>
          <div class="block-body">
            <div class="row g-4 align-items-start">
              <div class="col-lg-6">
                <div id="mcaGlanceCarousel" class="carousel slide rounded-3 overflow-hidden border shadow-sm" data-bs-ride="carousel">
                  <div class="carousel-indicators">
                    <button type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide-to="0" class="active" aria-label="MCA Department"></button><button type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide-to="1" class="" aria-label="Insperia — State Level Event"></button><button type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide-to="2" class="" aria-label="Our Students"></button><button type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide-to="3" class="" aria-label="Industry Visit"></button><button type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide-to="4" class="" aria-label="Our Staff"></button><button type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide-to="5" class="" aria-label="Felicitation of Achievers"></button>
                  </div>
                  <div class="carousel-inner">
                    
                  <div class="carousel-item active">
                    <div class="mca-gallery-card border-0 rounded-0" data-lightbox-src="https://mca.pccoepune.com/data1/images/ataglance.jpg" data-lightbox-caption="MCA Department">
                      <img src="https://mca.pccoepune.com/data1/images/ataglance.jpg" class="d-block w-100" alt="MCA Department" style="height: 360px; object-fit: cover;">
                    </div>
                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded px-3 py-2 mb-2">
                      <h5 class="mb-0 fs-6 fw-bold text-warning">MCA Department</h5>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="mca-gallery-card border-0 rounded-0" data-lightbox-src="https://mca.pccoepune.com/data1/images/state_level_event____xbing.jpg" data-lightbox-caption="Insperia — State Level Event">
                      <img src="https://mca.pccoepune.com/data1/images/state_level_event____xbing.jpg" class="d-block w-100" alt="Insperia — State Level Event" style="height: 360px; object-fit: cover;">
                    </div>
                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded px-3 py-2 mb-2">
                      <h5 class="mb-0 fs-6 fw-bold text-warning">Insperia — State Level Event</h5>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="mca-gallery-card border-0 rounded-0" data-lightbox-src="https://mca.pccoepune.com/data1/images/pccoe_mca_students_p_r57xg.jpg" data-lightbox-caption="Our Students">
                      <img src="https://mca.pccoepune.com/data1/images/pccoe_mca_students_p_r57xg.jpg" class="d-block w-100" alt="Our Students" style="height: 360px; object-fit: cover;">
                    </div>
                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded px-3 py-2 mb-2">
                      <h5 class="mb-0 fs-6 fw-bold text-warning">Our Students</h5>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="mca-gallery-card border-0 rounded-0" data-lightbox-src="https://mca.pccoepune.com/data1/images/industry_visit.jpg" data-lightbox-caption="Industry Visit">
                      <img src="https://mca.pccoepune.com/data1/images/industry_visit.jpg" class="d-block w-100" alt="Industry Visit" style="height: 360px; object-fit: cover;">
                    </div>
                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded px-3 py-2 mb-2">
                      <h5 class="mb-0 fs-6 fw-bold text-warning">Industry Visit</h5>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="mca-gallery-card border-0 rounded-0" data-lightbox-src="https://mca.pccoepune.com/data1/images/pccoe_mca_faculties__tbacz.jpg" data-lightbox-caption="Our Staff">
                      <img src="https://mca.pccoepune.com/data1/images/pccoe_mca_faculties__tbacz.jpg" class="d-block w-100" alt="Our Staff" style="height: 360px; object-fit: cover;">
                    </div>
                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded px-3 py-2 mb-2">
                      <h5 class="mb-0 fs-6 fw-bold text-warning">Our Staff</h5>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="mca-gallery-card border-0 rounded-0" data-lightbox-src="https://mca.pccoepune.com/data1/images/felicitation_of_achi_cblth.jpg" data-lightbox-caption="Felicitation of Achievers">
                      <img src="https://mca.pccoepune.com/data1/images/felicitation_of_achi_cblth.jpg" class="d-block w-100" alt="Felicitation of Achievers" style="height: 360px; object-fit: cover;">
                    </div>
                    <div class="carousel-caption d-block bg-dark bg-opacity-75 rounded px-3 py-2 mb-2">
                      <h5 class="mb-0 fs-6 fw-bold text-warning">Felicitation of Achievers</h5>
                    </div>
                  </div>
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#mcaGlanceCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                  </button>
                </div>
              </div>
              <div class="col-lg-6">
                <ul class="spec-list">
                  <li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Best Placements among top MCA Colleges</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Active Cell for Entrepreneurship Skill Development and Support for Students to become Entrepreneur</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Best Result among top MCA Colleges in Savitribai Phule Pune University</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Support for Participation at State and National Level Competitions</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Care and Concern for Academic Excellence, Soft Skills and Personality</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Conduction of Technical Competitions, Symposiums, Guest Lectures, Seminars and Workshops — Student Development activities through MCA Student Association (MCASA)</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Organization of International Conference ICCUBEA Every Year</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Organization of State Level Techno-Management Event “Insperia”</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Organization of Annual Gathering “Swartarang” and other Events</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Annual Sports Week and Sports Tournaments for Cricket, Football, Handball etc.</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Involvement of students in social activities of NSS</span></li>
<li class="spec-item"><i class="fa-solid fa-circle-check"></i><span>Strong and Active Students Welfare Cell</span></li>
                </ul>
              </div>
            </div>
          </div>
        </section>

        <!-- Alumni Testimonials -->
        <section class="content-block-card" id="testimonials">
          <div class="block-header">
            <h2 class="block-header-title">
              <i class="fa-solid fa-comments"></i> Alumni Testimonials
            </h2>
            <span class="block-badge">Voices of MCA Alumni</span>
          </div>
          <div class="block-body">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="testimonial-modern-card h-100">
                  <div class="testi-avatar-frame">
                    <img src="https://mca.pccoepune.com/assets/img/testimonials/anupam-sharma.jpg" alt="Anupam Sharma" class="testi-avatar-img">
                  </div>
                  <h3 class="testi-name">Anupam Sharma</h3>
                  <div class="testi-role">Alumni</div>
                  <p class="testi-quote">
                    &ldquo;This is the best college as the perspective of education and this college provides experienced and good understanding staff. They help students in all possible way.&rdquo;
                  </p>
                  <div class="testi-stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="testimonial-modern-card h-100">
                  <div class="testi-avatar-frame">
                    <img src="https://mca.pccoepune.com/assets/img/testimonials/ajinkya-pathak.jpg" alt="Ajinkya Pathak" class="testi-avatar-img">
                  </div>
                  <h3 class="testi-name">Ajinkya Pathak</h3>
                  <div class="testi-role">Alumni</div>
                  <p class="testi-quote">
                    &ldquo;PCCOE is one of the best college in pune university, College provides all the facilities to students. All the faculty members are very help-full and very good in their respective area. Placement cell of this college is very good. college provides all the Internet facilities and provides full access to use-full educational sites.&rdquo;
                  </p>
                  <div class="testi-stars">
                    <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
