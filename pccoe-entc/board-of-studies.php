<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Board of Studies - Electronics & Telecom | PCCoE';
$pageDescription = 'Composition, functions and Minutes of Meetings of BOS E&TC at PCCOE Pune.';
$pageKeywords = 'BOS, Board of Studies, PCCOE E&TC';
$sidebarSection = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>

<body>
  <?php include __DIR__ . '/partials/header.php'; ?>
  <section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
    <div class="container">
      <nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i>
          Home</a> <span class="breadcrumb-sep">/</span> <a href="about.php">About us</a> <span
          class="breadcrumb-sep">/</span> <span class="breadcrumb-current">Board of Studies</span></nav>
      <h1 class="page-title">Board of Studies (BOS)</h1>
      <p class="page-subtitle">Composition, functions, and official Minutes of Meetings of the Autonomous Board of
        Studies in E&amp;TC</p>
    </div>
  </section>
  <div class="container">
    <div class="internal-page-grid">
      <?php include __DIR__ . '/partials/sidebar.php'; ?>
      <main class="page-article" id="main-content" tabindex="-1">
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-scale-balanced"></i> BOS – E&amp;TC</h2>
          </div>
          <p class="text-secondary">The Board of Studies of Pimpri Chinchwad College of Engineering (PCCoE) has been
            constituted for a term of three years commencing from 2nd January 2021 to 31st Dec 2023 as per UGC
            Guidelines for Autonomous Colleges.</p>
        </section>
        <section class="content-card">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-users"></i> Composition of Board of Studies</h2>
          </div>
          <div class="faculty-search-bar">
            <div class="faculty-search-box"><i aria-hidden="true" class="fa-solid fa-magnifying-glass"></i><input
                class="faculty-search-input" data-filter-input="#bosTable tbody tr"
                placeholder="Search BOS members or category..." type="text" /><button aria-label="Clear search"
                class="faculty-search-clear" type="button"><i class="fa-solid fa-xmark"></i></button></div>
          </div>
          <div class="bos-table-wrap table-responsive">
            <table class="bos-table" id="bosTable">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Name of Member</th>
                  <th>Category</th>
                  <th>Nominated by</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Dr. K. S. Kinage, Professor Head of Department</td>
                  <td>Chairman</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>2</td>
                  <td>Dr. N. B. Chopade, Professor Subject Head – Signal Processing</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>3</td>
                  <td>Dr. S. U. Bhandari, Professor Subject Head – Microelectronics</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>4</td>
                  <td>Dr. M. T. Kolte, Professor Subject Head- Embedded Systems</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>5</td>
                  <td>Dr. A. B. Patil, Associate Professor Subject Head – Energy Systems</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>6</td>
                  <td>Dr. A. R. Suryawanshi, Associate Professor Subject Head - Control and Automation</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>7</td>
                  <td>Dr. S. L. Tade, Professor Subject Head – Image processing</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>8</td>
                  <td>Dr. V. K. Harpale, Associate Professor Subject Head – PG – Embedded Systems</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>9</td>
                  <td>Dr. P. K. Rajani, Associate Professor Subject Head- Soft Computing</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>10</td>
                  <td>Dr. Varsha Bendre, Associate Professor Subject Head – UG VLSI</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>11</td>
                  <td>Dr. Deepti Khurge, Associate Professor Subject Head – PG VLSI</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>12</td>
                  <td>Prof. V. A. Kulkarni, Assistant Professor Subject Head- Devices and Circuits</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>13</td>
                  <td>Prof. G. R. Rahate, Assistant Professor Subject Head - Communication</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>14</td>
                  <td>Prof. Anjali Shrivastav, Assistant Professor Subject Head – Humanities and Sciences</td>
                  <td>Subject Head</td>
                  <td>Ex-officio</td>
                </tr>
                <tr>
                  <td>15</td>
                  <td>Dr. D. S. Bormane, Principal, AISSMS, Pune</td>
                  <td>University Nominee</td>
                  <td>VC - SPPU</td>
                </tr>
                <tr>
                  <td>16</td>
                  <td>Mr. Amit Babalal Nahar, Knorr-Bremse Technology Center India Private Limited, Pune</td>
                  <td>Industry Representative</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td>17</td>
                  <td>Mr. Sunil Kharate, C-Gate, Pune</td>
                  <td>Industry Representative</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td>18</td>
                  <td>Dr. S. E. Talole. Professor. Defense Institute of Advanced Technology, Pune</td>
                  <td>Subject Expert other than Parent University</td>
                  <td>Academic Council</td>
                </tr>
                <tr>
                  <td>19</td>
                  <td>Dr. Deepak Bhoir, Professor and Head, Dept. of Electronics at Fr. Conceicao Rodrigues College of
                    Engineering, Mumbai, Maharashtra</td>
                  <td>Subject Expert other than Parent University Subject Expert other than Parent University</td>
                  <td>Academic Council</td>
                </tr>
                <tr>
                  <td>20</td>
                  <td>Dr. Deepak S. Bankar, Department of Electrical Engineering, BVDUCOE, Pune</td>
                  <td>Subject Expert other than Parent University</td>
                  <td>Academic Council</td>
                </tr>
                <tr>
                  <td>21</td>
                  <td>Mrs. Archana Lalge, Content Management Executive at Jugaadfunda Innovations LLP, Kapil Malhar,
                    Baner, Pune, Maharashtra 411045</td>
                  <td>PG Meritorious Alumnus</td>
                  <td>Chairman</td>
                </tr>
                <tr>
                  <td>22</td>
                  <td>Dr. M. S. Sutaone, Govt. College of Engineering, Pune</td>
                  <td>Subject Expert</td>
                  <td>Invitee</td>
                </tr>
                <tr>
                  <td>23</td>
                  <td>Dr. Mrs. Subbaraman, Professor in Electronics Engineering (PG Side) WCE, Sangli</td>
                  <td>Subject Expert other than Parent University</td>
                  <td>Invitee</td>
                </tr>
                <tr>
                  <td>24</td>
                  <td>Mr. Ravindra Peerannawar, Program Manager, Capgemini, Pune, India</td>
                  <td>Industry Representative</td>
                  <td>Invitee</td>
                </tr>
                <tr>
                  <td>25</td>
                  <td>Mr. Kiran Bacchav, John Deere, Pune</td>
                  <td>Industry Representative</td>
                  <td>Invitee</td>
                </tr>
                <tr>
                  <td>26</td>
                  <td>Mr.Talware Yogendra Vasant, Strom Energie Pvt.Ltd Pune</td>
                  <td>Industry Representative</td>
                  <td>Invitee</td>
                </tr>
                <tr>
                  <td>27</td>
                  <td>Mr. Arun Jangam, Nayan Electronics, Pune</td>
                  <td>Industry Representative</td>
                  <td>Invitee</td>
                </tr>
                <tr>
                  <td>28</td>
                  <td>Academics Coordinators</td>
                  <td>Academics</td>
                  <td>Invitee</td>
                </tr>
              </tbody>
            </table>
          </div>
        </section>
        <div class="row g-4">
          <div class="col-lg-7">
            <section class="content-card h-100">
              <div class="content-card-header">
                <h2 class="content-card-title"><i class="fa-solid fa-list-check"></i> Functions Of Board Of Studies</h2>
              </div>
              <div class="pccoe-outcome-card">
                <div class="pccoe-outcome-item"><span class="pccoe-outcome-code">1</span>
                  <div class="pccoe-outcome-body">To assist in preparing syllabi for various courses keeping in view the
                    objectives of the college, interest of the stakeholders and national requirement for consideration
                    and approval of the Academic Council.</div>
                </div>
                <div class="pccoe-outcome-item"><span class="pccoe-outcome-code">2</span>
                  <div class="pccoe-outcome-body">Suggest methodologies for innovative teaching and evaluation
                    techniques.</div>
                </div>
                <div class="pccoe-outcome-item"><span class="pccoe-outcome-code">3</span>
                  <div class="pccoe-outcome-body">Suggest panel of names to the Academic Council for appointment of
                    examiners.</div>
                </div>
                <div class="pccoe-outcome-item"><span class="pccoe-outcome-code">4</span>
                  <div class="pccoe-outcome-body">Co-ordinate research, teaching, extension and other academic activities
                    in the department/college.</div>
                </div>
              </div>
            </section>
          </div>
          <div class="col-lg-5">
            <section class="content-card h-100">
              <div class="content-card-header">
                <h2 class="content-card-title"><i class="fa-solid fa-file-pdf"></i> Minutes Of Meetings</h2>
              </div>
              <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 mt-1">
                <div class="col">
                  <a class="pdf-card h-100" href="assets/images/pdf/E%26TC_SYB.Tech_2nd_BoS_MoM.pdf" rel="noopener"
                    target="_blank">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info"><span class="pdf-title">Minutes of Meeting (Dt. 19 &amp; 26 June
                          2021)</span>                      </div>
                    </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                        class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
                <div class="col">
                  <a class="pdf-card h-100" href="assets/images/pdf/E%26TC_BoS_meeting_MoM-1-5.pdf" rel="noopener"
                    target="_blank">
                    <div class="pdf-card-left">
                      <div class="pdf-icon"><i aria-hidden="true" class="fa-solid fa-file-pdf"></i></div>
                      <div class="pdf-info"><span class="pdf-title">Minutes of Meeting (Dt. 5 Jan 2021)</span></div>
                    </div><span class="pdf-download-btn" title="Open or download PDF"><i aria-hidden="true"
                        class="fa-solid fa-arrow-down"></i></span>
                  </a>
                </div>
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