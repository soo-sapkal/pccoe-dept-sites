<?php
$pageTitle = 'MCA Department Governance – PCCOE Pune Structure';
$pageDescription = 'View the Board of Studies (BOS) committee members, statutory functions, and Minutes of Meetings (MoM) of the MCA Department at PCCOE Pune.';
$pageKeywords = 'MCA Governance PCCOE, Board of Studies MCA, BOS Minutes of Meeting PCCOE';
$ogUrl = 'https://mca.pccoepune.com/governance.php';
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
        <span>About Us</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Governance</span>
      </nav>
      <h1 class="page-title">Governance &amp; Board of Studies</h1>
      <p class="page-subtitle">Board of Studies (BOS) constitution, functions under autonomous college guidelines, and official Minutes of Meetings.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
      <article id="article-start" tabindex="-1" class="col-12 page-article">

        <!-- Jump Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <a href="#governance" class="metric-card h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-landmark"></i></div>
              <div>
                <div class="fw-bold text-navy-dark">Governance</div>
                <div class="small text-muted">15 BOS Members</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#functions" class="metric-card accent-gold h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-gears"></i></div>
              <div>
                <div class="fw-bold text-navy-dark">Functions of BOS</div>
                <div class="small text-muted">Academic Mandate</div>
              </div>
            </a>
          </div>
          <div class="col-md-4">
            <a href="#meetings" class="metric-card accent-cyan h-100 text-decoration-none">
              <div class="metric-icon-box"><i class="fa-solid fa-file-pdf"></i></div>
              <div>
                <div class="fw-bold text-navy-dark">Minutes of Meetings</div>
                <div class="small text-muted">5 BOS MoM PDFs</div>
              </div>
            </a>
          </div>
        </div>

        <!-- BOS Members Table -->
        <section class="content-card" id="governance">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-users"></i> Governance — Board of Studies</h2>
          </div>
          <p class="lead-paragraph">
            The Board of Studies of Pimpri Chinchwad College of Engineering (PCCoE) has been constituted for a term of three years commencing from 2023-2024 and 2025-2026 as per UGC Guidelines for Autonomous Colleges.
          </p>
          <div class="bos-table-wrap table-responsive">
            <table class="bos-table" id="bosGovernanceTable">
              <thead>
                <tr>
                  <th style="width: 75px; text-align: center;">Sr. No.</th>
                  <th>Name of Member</th>
                  <th>Category</th>
                  <th>Nominated by</th>
                  <th>Designation</th>
                </tr>
              </thead>
              <tbody>
                
              <tr>
                <td class="text-center fw-bold">1</td>
                <td>Dr. Ashvini Chandrkishor Ladekar<br/>
                        Head of Department</td>
                <td>HoD-MCA and  Subject Head</td>
                <td>Ex-officio</td>
                <td><span class="pccoe-pill-tag mca-year-badge">Chairman</span></td>
              </tr>
              <tr>
                <td class="text-center fw-bold">2</td>
                <td>Prof. Anjana R. Arakerimath<br/>
                        Specialization: Software Engineering</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">3</td>
                <td>Prof. Bali S. Khurana<br/>
                        Specialization: Data Analytics</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">4</td>
                <td>Prof. Anand A. Jain<br/>
                        Specialization: Programming</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">5</td>
                <td>Prof. Suchita Borkar<br/>
                        Specialization: Mathematics</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">6</td>
                <td>Prof. Rajkamal C. Sangole<br/>
                        Specialization: Programming</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">7</td>
                <td>Prof. Prakash Ukhalkar<br/>
                        Specialization: Data Analytics</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">8</td>
                <td>Dr. Avinash Chormale<br/>
                        Specialization: Data Analytics</td>
                <td>Subject Head</td>
                <td>Ex-officio</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">9</td>
                <td>Dr. Manisha Kumbhar<br/>
                        Head-MCA, SIMMC, Pune</td>
                <td>VC Nominee</td>
                <td>VC-SPPU</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">10</td>
                <td>Dr. Suhasini Vijaykumar<br/>
                        Professor, Bhartee Vidyapeeth, Mumbai</td>
                <td>Expert from Academia</td>
                <td>Academic Council</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">11</td>
                <td>Dr. Pooja Raundale<br/>
                      Head, SPIT, Mumbai</td>
                <td>Expert from Academia</td>
                <td>Academic Council</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">12</td>
                <td>Mr. Bhupendra Somwanshi<br/>
                      Manager, Accenture, Pune</td>
                <td>Expert from Industry</td>
                <td>Director</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">13</td>
                <td>Mr. Prashant Shinde<br/>
                      Team Lead, Zorient, Pune</td>
                <td>PG Meritorious Alumni</td>
                <td>Director</td>
                <td>Member</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">14</td>
                <td>Dr. Rahul Kulkarni, Head of Department<br/>
                      B.P. Arts, SMA Science &amp; KKC Commerce College, Chalisgaon.</td>
                <td>"Special Invitee <br/>(Expert from Academia)"</td>
                <td>Director</td>
                <td>Invitee</td>
              </tr>
              <tr>
                <td class="text-center fw-bold">15</td>
                <td>Dr. Ravi Patki, Founder<br/>
                      LogiPool, Pune</td>
                <td>"Special Invitee <br/>(Expert from Industry)"</td>
                <td>Director</td>
                <td>Invitee</td>
              </tr>
              </tbody>
            </table>
          </div>
          <div id="bosEmptyAlert" class="alert alert-warning mt-3 mb-0 small" style="display:none;">No BOS members match your search.</div>
        </section>

        <!-- Functions of BOS -->
        <section class="content-card" id="functions">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-gears"></i> Functions of Board of Studies</h2>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="facility-chip-card align-items-start">
                <div class="facility-chip-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></div>
                <p class="mb-0 small text-secondary lh-relaxed">To assist in preparing syllabi for various courses keeping in view the objectives of the college, interest of the stakeholders and national requirement for consideration and approval of the Academic Council.</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="facility-chip-card align-items-start">
                <div class="facility-chip-icon"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i></div>
                <p class="mb-0 small text-secondary lh-relaxed">Suggest methodologies for innovative teaching and evaluation techniques.</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="facility-chip-card align-items-start">
                <div class="facility-chip-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div>
                <p class="mb-0 small text-secondary lh-relaxed">Suggest panel of names to the Academic Council for appointment of examiners.</p>
              </div>
            </div>

            <div class="col-md-6">
              <div class="facility-chip-card align-items-start">
                <div class="facility-chip-icon"><i class="fa-solid fa-gears" aria-hidden="true"></i></div>
                <p class="mb-0 small text-secondary lh-relaxed">Co-ordinate research, teaching, extension and other academic activities in the department/college.</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Minutes Of Meetings -->
        <section class="content-card" id="meetings">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-file-pdf text-danger"></i> Minutes Of Meetings</h2>
          </div>
          <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
            
            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/about-us/governance/MoM%207th%20Meeting%20of%20BoS.docx.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">7th Meeting of Board of Studies (11 May 2024)</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/about-us/governance/MoM%206th%20Meeting%20of%20BoS.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">6th Meeting of Board of Studies (27 May 2023)</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/about-us/governance/MoM%205th%20Meeting%20of%20BoS.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">5th Meeting of Board of Studies (18 Jan 2023)</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/about-us/governance/MCA-MoM-Second_BoS-23.06.2021.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">2nd Meeting of Board of Studies (23 June 2021)</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>

            <div class="col">
              <a class="pdf-card h-100" href="assets/pdf/about-us/governance/MOM-MCA.pdf" target="_blank" rel="noopener noreferrer">
              <div class="pdf-card-left">
                <div class="pdf-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <div class="pdf-info">
                  <span class="pdf-title">1st Meeting of Board of Studies (6 Jan 2021)</span>
                </div>
              </div>
              <div class="pdf-download-btn" title="Open PDF"><i class="fa-solid fa-arrow-down"></i></div>
            </a>
            </div>
          </div>
          <!-- Preserved Commented MoM List from source governance:
          assets/pdf/about-us/governance/MCA-MoM-Second_BoS-23.06.2021.pdf (Dt. 23 June 2021)
          assets/pdf/about-us/governance/MOM-MCA.pdf (Dt. 6 Jan 2021)
          -->
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
