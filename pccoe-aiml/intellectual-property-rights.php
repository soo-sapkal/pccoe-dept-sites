<?php
$pageTitle = 'Intellectual Property Rights - AI & ML Research | PCCOE';
$pageDescription = 'Explore 15 patents and 9 copyrights by PCCOE AI & ML faculty. Discover innovations in IoT, healthcare systems, and machine learning applications.';
$pageKeywords = 'intellectual property rights, AI ML patents, PCCOE research, faculty patents, IoT innovations, healthcare technology, machine learning applications, research publications, NAAC accredited, NBA accredited';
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
        <span>Research</span>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">Intellectual Property Rights</span>
      </nav>
      <h1 class="page-title">Intellectual Property Rights</h1>
      <p class="page-subtitle">
        Patents and copyrights filed, published, and granted across IoT, healthcare systems, and AI &amp; ML innovations.
      </p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">

      <aside class="col-lg-3 col-md-4 sidebar-wrapper" aria-label="Department Sitemap Navigation">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      </aside>

      <article id="article-start" tabindex="-1" class="col-lg-9 col-md-8 page-article">

        <!-- 1. IPR SUMMARY OVERVIEW -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-lightbulb" aria-hidden="true"></i> IPR Overview
            </h2>
            <span class="content-card-badge">10 Patents &bull; 11 Copyrights</span>
          </div>

          <div class="row g-4 align-items-center">
            <div class="col-md-7">
              <div class="aiml-gallery-card"
                data-lightbox-src="assets/images/Research/patents-and-copyrights-overview.svg"
                data-lightbox-caption="Patents &amp; Copyrights Visual Statistics">
                <div class="p-3 bg-white text-center">
                  <img src="assets/images/Research/patents-and-copyrights-overview.svg"
                    alt="Intellectual Property Rights Summary Chart" class="img-fluid mx-auto" style="max-height: 290px;">
                </div>
                <div class="aiml-gallery-caption d-flex justify-content-between align-items-center">
                  <span>IPR Distribution Chart</span>
                  <span class="small text-primary"><i class="fa-solid fa-magnifying-glass-plus me-1"></i> Enlarge</span>
                </div>
              </div>
            </div>
            <div class="col-md-5">
              <div class="d-flex flex-column gap-3">
                <div class="metric-card text-start p-3">
                  <div class="small text-muted fw-semibold mb-1">Total Patents Count till date</div>
                  <div class="metric-number mb-0">10</div>
                </div>
                <div class="metric-card text-start p-3">
                  <div class="small text-muted fw-semibold mb-1">Total Copyrights Count till date</div>
                  <div class="metric-number mb-0">11</div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- 2. PATENTS TABLE -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-certificate" aria-hidden="true"></i> PATENTS &amp; COPYRIGHTS FILED / GRANTED
            </h2>
            <span class="content-card-badge">10 Records</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group aiml-table-search">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control border-start-0 ps-0" data-table-filter="#patentsTable"
                placeholder="Search patents by application no., applicant, title, or status..." aria-label="Search patents table">
            </div>
            <span class="table-count-pill" data-table-count="#patentsTable">Showing 10 of 10</span>
          </div>

          <div class="table-responsive syllabus-batch-table-wrap">
            <table class="table table-hover align-middle syllabus-batch-table" id="patentsTable">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Application Number</th>
                  <th>Name of Applicant/s</th>
                  <th>Title Of Patent</th>
                  <th>Current Application Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th scope="row">1</th>
                  <td class="text-nowrap fw-semibold">202221028427</td>
                  <td>1. Dr. Sonal Abhijeet Gore<br>2. Mohit Sunil Gandhi<br>3. Aniket Dhole<br>4. Shrishail Kumbhar<br>5. Harsh Singhal</td>
                  <td>Iot Based Portable Health Monitoring System Using Edge Computing</td>
                  <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Published</span></td>
                </tr>
                <tr>
                  <th scope="row">2</th>
                  <td class="text-nowrap fw-semibold">202221075232</td>
                  <td>1. Prof. Namita K. Shinde<br>2. Prof. Payal Kadam<br>3. Prof. Priti Chakurkar<br>4. Prof Rupali Vilas Salunke<br>5. Prof. Meenakshi Patil<br>6. Prof. Pallavi Vishnu Dhade</td>
                  <td>Machine Learning And IOT Based Intelligent Wireless Communication System For Solving Real World Security Issues</td>
                  <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Published</span></td>
                </tr>
                <tr>
                  <th scope="row">3</th>
                  <td class="text-nowrap fw-semibold">202321032291</td>
                  <td>1. Sonal Gore<br>2. Shriraj Chinchwade<br>3. Niraj Garudkar<br>4. Sumedh Jadhav<br>5. Prasad Gaikwad<br>6. Rucha Shinde</td>
                  <td>Fruit Maturity Inspection System Using Thermal Imaging And A Method Thereof</td>
                  <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Published</span></td>
                </tr>
                <tr>
                  <th scope="row">4</th>
                  <td class="text-nowrap fw-semibold">202421011211</td>
                  <td>1. Dr. Jyoti S. Kulkarni<br>2. Dr. M. T. Kolte<br>3. Mr. S. S. Ayane<br>4. Dr. K. S. Kinage<br>5. Mr. K. B. Kotangale<br>6. Mrs. A. S. Pawar<br>7. Mrs. S. M. Dhavale<br>8. Mrs. S. V. Patil</td>
                  <td>Wireless Digital Stethoscope With An Integrated Bluetooth</td>
                  <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Published</span></td>
                </tr>
                <tr>
                  <th scope="row">5</th>
                  <td class="text-nowrap fw-semibold">202421011939</td>
                  <td>1. Swapnil Shivram Ayane<br>2. Swaraj Uttam Pashankar<br>3. Shubham B Dhulugade<br>4. Nikhil Ravindra Patil<br>5. Mahesh Janardhan Raut<br>6. Jyoti S. Kulkarni<br>7. Swati V. Patil<br>8. Aarti S. Pawar<br>9. Harshal N. Nimje</td>
                  <td>A Portable Tea Cup Washing Machine</td>
                  <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Published</span></td>
                </tr>
                <tr>
                  <th scope="row">6</th>
                  <td class="text-nowrap fw-semibold">202421014633</td>
                  <td>1. Harshad Gholve<br>2. Minal Azad<br>3. Om Bhavsar<br>4. Tushar Garad<br>5. Pallavi Nikumbh</td>
                  <td>College Preference List Recommendation System And Method</td>
                  <td><span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Granted</span></td>
                </tr>
                <tr>
                  <th scope="row">7</th>
                  <td class="text-nowrap fw-semibold">202421020276</td>
                  <td>1. Atharva Galne<br>2. Utkarsh Patil<br>3. Sarthak Kshirsagar<br>4. Vaibhav Gangurde<br>5. Shailaja Pede</td>
                  <td>Realtime Crowd Distribution System And Method For A Railway Platform</td>
                  <td><span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Granted</span></td>
                </tr>
                <tr>
                  <th scope="row">8</th>
                  <td class="text-nowrap fw-semibold">202421026722</td>
                  <td>1. Atharva Joshi<br>2. Prathmesh Kolekar<br>3. Aditya Metkar<br>4. Shailaja Pede</td>
                  <td>Method And System For Automatic Candidate Assessments Based On Resume For Skill Recommendation</td>
                  <td><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">Published</span></td>
                </tr>
                <tr>
                  <th scope="row">9</th>
                  <td class="text-nowrap fw-semibold">464912-001</td>
                  <td>1. Pradnya Narkhede<br>2. Anuradha Thakare<br>3. Santwana Gudadhe<br>4. Sonal Gore</td>
                  <td>Dog Harness</td>
                  <td><span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Granted</span></td>
                </tr>
                <tr>
                  <th scope="row">10</th>
                  <td class="text-nowrap fw-semibold">202521134642</td>
                  <td>1. Pradnya Narkhede<br>2. Anuradha Thakare<br>3. Debottam Devnath<br>4. Omkar Nikam<br>5. Jay Surana<br>6. Sanchit Patil</td>
                  <td>Integrated Multi-Sensor Health And Gps Monitoring Harness System For Pets</td>
                  <td><span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1">Filed</span></td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="text-center text-muted py-3 mb-0" data-table-empty="#patentsTable" style="display: none;">No matching patent records found.</p>

          <!-- Preserved commented-out patent columns & Dr. Anuradha Thakare accordion from source ipr:
          Commented table columns: Name of Inventor/s, Date of Filing, Date of Publication, Date of Grant:
          Row 1 (202221028427): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 18/05/2022 | Publication 17/06/2022 | Grant -
          Row 2 (202221075232): Inventors Prof. Namita K. Shinde... | Filing 24/12/2022 | Publication 13/01/2023 | Grant -
          Row 3 (202321032291): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 07/05/2023 | Publication 15/09/2023 | Grant -
          Row 4 (202421011211): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 17/02/2024 | Publication 03/05/2024 | Grant -
          Row 5 (202421011939): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 20/02/2024 | Publication 03/05/2024 | Grant -
          Row 6 (202421014633): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 28/02/2024 | Publication 22/03/2024 | Grant 03/09/2025
          Row 7 (202421020276): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 19/03/2024 | Publication 19/04/2024 | Grant 31/12/2025
          Row 8 (202421026722): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 30/03/2024 | Publication 04/05/2024 | Grant -
          Row 9 (464912-001): Applicants 1. Pradnya Narkhede, 2. Anuradha Thakare, 3. Santwana Gudadhe, 4. Sonal Gore | Filing 08/07/2025 | Publication 16/10/2025 | Grant 16/10/2025
          Row 10 (202521134642): Applicant 1. Pimpri Chinchwad College of Engineering | Filing 31/12/2025 | Publication - | Grant -

          Preserved commented-out accordion: Prof. Dr. Anuradha Thakare
          1. Granted International Patent (Australian), "HBT-Temperature and Location Monitor". Patent Number 2020102512
          2. Dr. Anuradha Thakare & Priyanka Lele, registered copyright on “Dataset for Polycystic Ovary Syndrome on 27th December 2019.
          3. A Patent Published (by Govt. of India) on , “A System and Method for detecting medical conditions of an individual” Ref No. E-2/976/2016-MUM.
          4. Filed a Patent, “Road Block Detection And Alert System For Traffic Management”, Ref No. E-2/866/2017-MUM.
          5. Filed a Patent, “A System incorporating optimization of critical rendering path of webpage loading”, RefNo. E-2/2520/2018-MUM.
          6. A copyright published on “Virtual Trial Room for Sari” Ref: 3959/2016-CO/SW.
          7. A copyright published on “ An application for Parent Teacher Interaction”, Diary Number 17051/2018- CO/SW.
          8. A copyright published on “ An improved approach for Sentiment Analysis Using Apache Spark”, Diary Number 5382/2019- CO/SW.
          9. A copyright published, “System for classification of seizures disorder using EEG signals”, diary number-11647/2019- CO/SW.
          10. A copyright published on “Dataset for Polycystic Ovary Syndrome”, Diary Number: 20819/2019-CO/L.
          -->
        </section>

        <!-- 3. COPYRIGHTS TABLE -->
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title">
              <i class="fa-solid fa-copyright" aria-hidden="true"></i> COPYRIGHT FILED AND GRANTED
            </h2>
            <span class="content-card-badge">13 Entries</span>
          </div>

          <div class="aiml-table-toolbar">
            <div class="input-group aiml-table-search">
              <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input type="search" class="form-control border-start-0 ps-0" data-table-filter="#copyrightsTable"
                placeholder="Search copyrights by faculty name, title, or diary no..." aria-label="Search copyrights table">
            </div>
            <span class="table-count-pill" data-table-count="#copyrightsTable">Showing 13 of 13</span>
          </div>

          <div class="table-responsive syllabus-batch-table-wrap">
            <table class="table table-hover align-middle syllabus-batch-table" id="copyrightsTable">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Faculty Name</th>
                  <th>Patent Title</th>
                  <th>Student/ Faculty</th>
                  <th>Copyright Application No. and Status</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <th scope="row">1</th>
                  <td>Dr. Anuradha Thakare</td>
                  <td>Dataset for Polycystic Ovary Syndrome</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 20819/2019-CO/L. (2018-19)</td>
                </tr>
                <tr>
                  <th scope="row">2</th>
                  <td>Dr. Anuradha Thakare</td>
                  <td>Virtual Trial Room for Sari</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 3959/2016-CO/SW (2016-17)</td>
                </tr>
                <tr>
                  <th scope="row">3</th>
                  <td>Dr. Anuradha Thakare</td>
                  <td>An application for Parent Teacher Interaction</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 17051/2018- CO/SW (2018-19)</td>
                </tr>
                <tr>
                  <th scope="row">4</th>
                  <td>Dr. Anuradha Thakare</td>
                  <td>An improved approach for Sentiment Analysis Using Apache Spark</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 5382/2019- CO/SW. (2019-20)</td>
                </tr>
                <tr>
                  <th scope="row">5</th>
                  <td>Dr. Anuradha Thakare</td>
                  <td>System for classification of seizures disorder using EEG signals</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 11647/2019- CO/SW. (2019-20)</td>
                </tr>
                <tr>
                  <th scope="row">6</th>
                  <td>Dr. Anuradha Thakare</td>
                  <td>CONVOLUTIONAL NEURAL NETWORK FOR PNEUMONIA</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. L-103240/2021 (2020-21)</td>
                </tr>
                <tr>
                  <th scope="row">7</th>
                  <td>Dr. Sonal Gore</td>
                  <td>Attendance analysis software for educational organization</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 2150/2019-CO/SW (2019-2020)</td>
                </tr>
                <tr>
                  <th scope="row">8</th>
                  <td>Dr. Sonal Gore</td>
                  <td>Student Performance Analysis and Score Card generation</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 2153/2019-CO/SW. (2019-2020)</td>
                </tr>
                <tr>
                  <th scope="row">9</th>
                  <td>Dr. Sonal Gore</td>
                  <td>Design of Data Management and Prediction about Health Status to Support Health Care System Using QR Code</td>
                  <td>Faculty</td>
                  <td>Filed &amp; Diary No. 5003/2016-CO/SW (2016-17)</td>
                </tr>
                <tr>
                  <th scope="row">8</th>
                  <td>Prof. Pallavi Dhade</td>
                  <td>Presentation on Design and analysis of algorithm</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 2148/2019-CO/L (2019-20)</td>
                </tr>
                <tr>
                  <th scope="row">9</th>
                  <td>Prof. Santwana Gudadhe</td>
                  <td>PhD Research Synopsis</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 1464/2023-CO/L (2022-23)</td>
                </tr>
                <tr>
                  <th scope="row">10</th>
                  <td>Prof. Santwana Gudadhe</td>
                  <td>PhD Research Synopsis</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. 1464/2023-CO/L</td>
                </tr>
                <tr>
                  <th scope="row">11</th>
                  <td>1. Mr. Atharva Kamtalwar <br>2. Dr. A.D. Thakare <br>3. Dr. Jyoti S. Kulkarni</td>
                  <td>Neuronetz-An intelligent whatsapp assistant for corporate productivity</td>
                  <td>Faculty</td>
                  <td>Registered &amp; Diary No. LD-25428/2025-CO</td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="text-center text-muted py-3 mb-0" data-table-empty="#copyrightsTable" style="display: none;">No matching copyright records found.</p>
        </section>

      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
