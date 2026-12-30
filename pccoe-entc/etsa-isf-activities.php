<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'ETSA ISF Activities PCCOE Pune | Student Innovation';
$pageDescription = 'ETSA and IETE Student Forum activities, Nexus 2025, FestX 3.0, and Abhiyantrix conferences.';
$pageKeywords    = 'ETSA ISF, Nexus 2025, FestX 3.0, Abhiyantrix, PCCOE';
$sidebarSection  = 'student';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="student-development-welfare.php">Student Corner</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">ETSA ISF Student Activities</span></nav>
<h1 class="page-title">ETSA ISF Student Activities</h1>
<p class="page-subtitle">Year-wise activities, Nexus TechFest, Abhiyantrix Student-Led Conferences, FestX 3.0 &amp; Euphoria (2022 - 2025)</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header"><h2 class="content-card-title"><i class="fa-solid fa-calendar-week"></i> ETSA - ISF Student Forum Activities</h2></div>
<ul class="nav nav-pills entc-tabs mb-3" role="tablist">
<li class="nav-item"><button class="nav-link active" data-bs-target="#isf-2425" data-bs-toggle="pill" type="button">A.Y. 2024-25</button></li>
<li class="nav-item"><button class="nav-link" data-bs-target="#isf-2324" data-bs-toggle="pill" type="button">A.Y. 2023-24</button></li>
<li class="nav-item"><button class="nav-link" data-bs-target="#isf-2223" data-bs-toggle="pill" type="button">A.Y. 2022-23</button></li>
</ul>
<?php
$renderIsfPhotos = static function (array $photos): void {
    if (!$photos) return;
    $cols = count($photos) === 1 ? 'row-cols-1' : 'row-cols-1 row-cols-md-2';
    echo '<div class="row ' . $cols . ' g-3">';
    foreach ($photos as $photo) {
        $src = htmlspecialchars($photo['src'], ENT_QUOTES, 'UTF-8');
        $cap = htmlspecialchars($photo['caption'], ENT_QUOTES, 'UTF-8');
        echo '<div class="col"><div class="gallery-card" data-lightbox-caption="' . $cap . '" data-lightbox-src="' . $src . '">';
        echo '<img alt="' . $cap . '" class="gallery-thumb" decoding="async" loading="lazy" src="' . $src . '"/>';
        echo '<div class="gallery-caption">' . $cap . '</div></div></div>';
    }
    echo '</div>';
};
?>
<div class="tab-content">
<div class="tab-pane fade show active" id="isf-2425">
<div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table">
<thead>
<tr>
<td>
<p><strong><span>Sr No.</span></strong></p>
</td>
<td>
<p><strong><span>Activity</span></strong></p>
</td>
<td>
<p><strong><span>Date</span></strong></p>
</td>
<td>
<p><strong><span>No. of Students Benefited</span></strong></p>
</td>
<td>
<p><strong><span>Organization and Name of Resource Person</span></strong></p>
</td>
</tr>
</thead>
<tbody>
<tr>
<td>
<p><span>1</span></p>
</td>
<td>
<p><span>Induction of ETSA, ISF, IEEE SPS Student Chapter</span></p>
</td>
<td>
<p><span>31/08/2024</span></p>
</td>
<td>
<p><span>152</span></p>
</td>
<td>
<p><span>Mr. Yogiraj Deokar</span></p>
<p><span>Motivational Speaker</span></p>
<p><span> </span></p>
</td>
</tr>
<tr>
<td>
<p><span>2</span></p>
</td>
<td>
<p><span>ML model deployment on Raspberry Pi</span></p>
</td>
<td>
<p><span>22/10/2024</span></p>
</td>
<td>
<p><span>179</span></p>
</td>
<td>
<p><span>Dr. Manish Narkhede</span></p>
<p><span>Asst. Prof.</span></p>
<p><span>(E&amp;TC Dept. PCCoE)</span></p>
<p><span> </span></p>
</td>
</tr>
<tr>
<td>
<p><span>3</span></p>
</td>
<td>
<p><span>Shivkalarang: Poster Competition </span></p>
</td>
<td>
<p><span>16/02/2025</span></p>
</td>
<td>
<p><span>170+</span></p>
</td>
<td>
<p><span>Dr. G. N. Kulkarni</span></p>
<p><span>Dr. K.S. Kinage</span></p>
<p><span>Judge of</span></p>
<p><span>Poster Competition</span></p>
</td>
</tr>
<tr>
<td>
<p><span>4</span></p>
</td>
<td>
<p><span>Nexus 2025-</span></p>
<p><span>PCCOE TechFest 2025</span></p>
<p><span>(E&amp;TC Dept)</span></p>
</td>
<td>
<p><span> 7/3/2025 and 8/3/2025</span></p>
</td>
<td>
<p><span>276</span></p>
</td>
<td>
<p><span>Dr. Varsha Degaonkar,</span></p>
<p><span>Associate Professor, I2IT, Pune</span></p>
<p><span>Mr. Vaibhav Pathrikar</span></p>
<p><span>Industry Expert</span></p>
</td>
</tr>
<tr>
<td>
<p><span>5</span></p>
</td>
<td>
<p><span>Abhiyantrix 2025: Student Led Conference</span></p>
</td>
<td>
<p><span>21/03/2025 and 22/03/2025</span></p>
</td>
<td>
<p><span>240+</span></p>
</td>
<td>
<p><span>Dr. Anik Kumar Samantha, DS and ML Engineer, </span></p>
<p><span>Danfoss India Innovation Centre, IEEE SPS Industry Representative</span></p>
<p><span>External Session Chair:</span></p>
<p><span>Dr. Rishil Chtrala, I2IT Pune</span></p>
<p><span> </span></p>
</td>
</tr>
<tr>
<td>
<p><span>6</span></p>
</td>
<td>
<p><span>Euphoria 2025</span></p>
<p><span>(Farewell Batch 24-25)</span></p>
</td>
<td>
<p><span>18/04/2025 </span></p>
</td>
<td>
<p><span>250+</span></p>
</td>
<td>
<p><span>NA</span></p>
</td>
</tr>
</tbody>
</table></div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">Induction of ETSA, ISF, IEEE SPS Student Chapter (31 August 2024)</h3>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/etsa-induction-yogiraj-deokar-2024.webp', 'caption' => 'Induction: Address by Mr. Yogiraj Deokar'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/etsa-induction-felicitation-2024.webp', 'caption' => 'Induction: Felicitation'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/induction-of-etsa-3.webp', 'caption' => 'Induction: Oath Ceremony'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/induction-of-etsa-4.webp', 'caption' => 'New Office Bearers'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">Nexus 2025 – PCCOE TechFest 2025 by E&amp;TC Dept (7th and 8th March 2025)</h3>
  <ul class="small text-secondary mb-3 ps-3">
    <li>RotorX – Two-days drone workshop conducted in collaboration with Team Maverick India, providing students with hands-on experience in drone technology and aerodynamics.</li>
    <li>12- Hour’s Hardware Hackathon – Organized in partnership with Yorbot, this competition encouraged participants to develop innovative hardware solutions to real-world problems.</li>
    <li>Solo Not Solo – A team-based challenge where participants registered individually and were later grouped into teams. The event consisted of three rounds designed to test problem-solving, communication, and teamwork.</li>
    <li>Raw and Unfiltered – An electrifying talent showcases where students displayed their hidden talents, including singing, dancing, magic, comedy, poetry, beatboxing and more.</li>
  </ul>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-1.webp', 'caption' => 'Nexus-2025 Inauguration'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-2.webp', 'caption' => 'Nexus-2025 Events'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-3.webp', 'caption' => 'RotorX - Two-days Drone Workshop'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-4.webp', 'caption' => '12-Hours Hardware Hackathon'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-5.webp', 'caption' => "Guest Speaker's Address"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-6.webp', 'caption' => "HOD's Address"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-7.webp', 'caption' => '12-Hours Hackathon Winners'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/nexus-2025-8.webp', 'caption' => 'Nexus-2025 Valedictory Ceremony'],
  ]); ?>
</div>

<div>
  <h3 class="h5 fw-bold mb-2 text-primary">Euphoria 2025: Farewell for Batch 24-25 (18th April 2025)</h3>
  <p class="small text-secondary mb-3">In Euphoria 2025, Mr. Tejas Bhonde and Mr. Tushar Sadanad Alande grabbed the Best Outgoing student Award of 24_25 batch of E&amp;TC Department.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/euphoria-2025-1.webp', 'caption' => 'Euphoria 2025: Lamp Lighting'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/euphoria-2025-2.webp', 'caption' => 'Euphoria 2025: Farewell Performance'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/euphoria-2025-3.webp', 'caption' => 'Winners of Abhiyantrix-2025'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/euphoria-2025-4.webp', 'caption' => 'Best Student of the Year Award'],
  ]); ?>
</div>
</div>

<div class="tab-pane fade" id="isf-2324">
<div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table">
<thead>
<tr>
<td>
<p><strong>Sr. No.</strong></p>
</td>
<td>
<p><strong>Activity</strong></p>
</td>
<td>
<p><strong>Date</strong></p>
</td>
<td>
<p><strong>No. of Students Benefited</strong></p>
</td>
<td>
<p><strong>Organization and Name of Resource Person</strong></p>
</td>
</tr>
</thead>
<tbody>
<tr>
<td>
<p>1</p>
</td>
<td>
<p>ETSA-ISF and IEEE-SPS Induction Program</p>
</td>
<td>
<p>13/09/2023</p>
</td>
<td>
<p>228</p>
</td>
<td>
<p>Mr. Sahil Hemnani (Full stack Software Developer &amp; machine learning enthusiasts)</p>
</td>
</tr>
<tr>
<td>
<p>2.</p>
</td>
<td>
<p>Insights into Jetson Xavier Nx and its Applications</p>
</td>
<td>
<p>22/08/2023</p>
</td>
<td>
<p>12</p>
</td>
<td>
<p>Mr. Aditya Yadav, Software Development Engineer at Josh Software Inc</p>
</td>
</tr>
<tr>
<td>
<p>3</p>
</td>
<td>
<p>Auto Expo (Publicity event FestX 3.0</p>
</td>
<td>
<p>12/01/2024</p>
</td>
<td>
<p>2000+</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>4</p>
</td>
<td>
<p>FestX 3.0: Embedded AI Poster Competition</p>
</td>
<td>
<p>18/01/2024 and 19/01/2024</p>
</td>
<td>
<p>200+</p>
</td>
<td>
<p>Dr. Usha Mehta, Nirama University, Gandhinagar</p>
</td>
</tr>
<tr>
<td>
<p>5.</p>
</td>
<td>
<p>Hardware integration with Matlab for Deep learning</p>
</td>
<td>
<p>20/01/2024</p>
</td>
<td>
<p>75</p>
<p> </p>
</td>
<td>
<p>Mr. Kunal Khandelwal (Application Engineer MathWorks, DesignTech Systems Pvt. Ltd)</p>
</td>
</tr>
<tr>
<td>
<p>6</p>
</td>
<td>
<p>Abhiyantrix 2024:</p>
<p>Student Led Conference</p>
</td>
<td>
<p>16/04/2024</p>
</td>
<td>
<p>213</p>
</td>
<td>
<p>-</p>
</td>
</tr>
</tbody>
</table></div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">ETSA-ISF-IEEE-SPS Induction Program (13th September 2023)</h3>
  <p class="small text-secondary mb-3">ETSA-ISF-IEEE-SPS Induction, Address by Mr. Sahil Hemnani, Full stack Software Developer &amp; machine learning enthusiasts (13th September 2023)</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/sps-induction-1.webp', 'caption' => 'ETSA-ISF-IEEE-SPS Induction (13 Sep 2023)'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/etsa-induction-sahil-hemnani-2023.webp', 'caption' => 'Address by Mr. Sahil Hemnani'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">Insights into Jetson Xavier Nx and its Applications (22nd August 2023)</h3>
  <p class="small text-secondary mb-3">Session on “Insights into Jetson Xavier Nx and its Applications by Mr. Aditya Yadav, Software Development Engineer at Josh Software(12th August 2023)</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/josh-software-jetson-xavier-nx-2023.webp', 'caption' => 'Insights into Jetson Xavier Nx - Josh Software'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/josh-software-aditya-yadav-2023.webp', 'caption' => 'Mr. Aditya Yadav Session'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">Two Day’s Technical Symposium FestX 3.0: Poster Competition on Embedded AI (18th-19th January 2024)</h3>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/festx-embedded-ai-first-prize-2024.webp', 'caption' => 'FestX 3.0: 1st Prize Winning Poster'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/festx-embedded-ai-second-prize-2024.webp', 'caption' => 'FestX 3.0: 2nd Prize Winning Poster'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/festx-embedded-ai-third-prize-2024.webp', 'caption' => 'FestX 3.0: 3rd Prize Winning Poster'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/technical-symposium-festx-3-4.webp', 'caption' => 'Embedded AI Poster Competition'],
  ]); ?>
</div>

<div>
  <h3 class="h5 fw-bold mb-2 text-primary">Deep Learning Model Deployment on Raspberry Pi (20th January 2024)</h3>
  <p class="small text-secondary mb-3">Online session on Demonstration on Deep Learning Model Deployment on Raspberry Pi by Mr. Kunal Khandelwal, Application Engineer MathWorks, DesignTech Systems Pvt. Ltd. (14th October 2023)</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/raspberry-pi-deep-learning-2023-01.webp', 'caption' => 'DL Model Deployment on Raspberry Pi (1)'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/raspberry-pi-deep-learning-2023-02.webp', 'caption' => 'DL Model Deployment on Raspberry Pi (2)'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/raspberry-pi-deep-learning-2023-03.webp', 'caption' => 'DL Model Deployment on Raspberry Pi (3)'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/raspberry-pi-deep-learning-2023-04.webp', 'caption' => 'DL Model Deployment on Raspberry Pi (4)'],
  ]); ?>
</div>
</div>

<div class="tab-pane fade" id="isf-2223">
<div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table">
<thead>
<tr>
<td>
<p><strong>Sr. No.</strong></p>
</td>
<td>
<p><strong>Activity</strong></p>
</td>
<td>
<p><strong>Date</strong></p>
</td>
<td>
<p><strong>No. of Students Benefited</strong></p>
</td>
<td>
<p><strong>Organization and Name of Resource Person</strong></p>
</td>
</tr>
</thead>
<tbody>
<tr>
<td>
<p>1.</p>
</td>
<td>
<p>ISF Membership Drive and ETSA Induction Program</p>
</td>
<td>
<p>20<sup>th</sup> August 2022.</p>
<p> </p>
</td>
<td>
<p>80</p>
</td>
<td>
<p>Dr. D.G. Bhalke</p>
<p>Hon. Secretary, ISF Pune Centre</p>
</td>
</tr>
<tr>
<td>
<p>2.</p>
</td>
<td>
<p>Teacher’s Day</p>
</td>
<td>
<p>08th Sept 2022</p>
</td>
<td>
<p>45</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>3.</p>
</td>
<td>
<p>Engineer’s Day Event: Kahoot Quiz</p>
</td>
<td>
<p>14<sup>th</sup> Sept 2022</p>
</td>
<td>
<p>28</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>4.</p>
</td>
<td>
<p>Engineer’s Day Event- Hackerrank </p>
</td>
<td>
<p>14<sup>th</sup> Sept 2022</p>
</td>
<td>
<p>23</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>5.</p>
</td>
<td>
<p>Engineer’s Day Event- E-poster/poster</p>
<p>presentation</p>
</td>
<td>
<p>15<sup>th</sup> Sept 2022</p>
</td>
<td>
<p>45</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>6.</p>
</td>
<td>
<p>Engineer’s Day Event Valedictory and Guest Lecture on “Opportunities in Semiconductor Industry”</p>
</td>
<td>
<p>16<sup>th</sup> Sept 2022</p>
</td>
<td>
<p>69</p>
</td>
<td>
<p>Mr. Sunil Kharate sir (Seagate pvt Ltd.)</p>
</td>
</tr>
<tr>
<td>
<p>7.</p>
</td>
<td>
<p> </p>
<p>Posterator</p>
</td>
<td>
<p>1<sup>st</sup>&amp; 2<sup>nd</sup> March 2023</p>
</td>
<td>
<p>35</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>8</p>
</td>
<td>
<p>E-Crossword</p>
</td>
<td>
<p>2nd March 2023</p>
</td>
<td>
<p>86</p>
</td>
<td>
<p>-</p>
</td>
</tr>
<tr>
<td>
<p>9</p>
</td>
<td>
<p>Abhiyantrix 23</p>
<p>Guest lecture on “Who will survive in the world of AI? ”</p>
</td>
<td>
<p>10th April 2023</p>
</td>
<td>
<p>185</p>
</td>
<td>
<p>Mr. Vinayak Pachlag, CEO Vedbiz technologies</p>
</td>
</tr>
<tr>
<td>
<p>10</p>
</td>
<td>
<p>Abhiyantrix 23</p>
<p>Student Led Conference</p>
<p>Paper Presentation</p>
</td>
<td>
<p>10<sup>th</sup>, 11<sup>th</sup>  April 2023</p>
</td>
<td>
<p>165</p>
</td>
<td>
<p>All Session Chairs</p>
</td>
</tr>
<tr>
<td>
<p>11</p>
</td>
<td>
<p>Abhiyantrix 23</p>
<p>Session on “Industry Use Cases of Data Analytics”</p>
</td>
<td>
<p>11<sup>th</sup> April 2023</p>
</td>
<td>
<p>118</p>
</td>
<td>
<p>Mr. Vishal Jain, Deputy General Manager, VOIS</p>
</td>
</tr>
<tr>
<td>
<p>12</p>
</td>
<td>
<p>Farewell 2023</p>
</td>
<td>
<p>26<sup>th</sup> May 2023</p>
</td>
<td>
<p>210</p>
</td>
<td>
<p>-</p>
</td>
</tr>
</tbody>
</table></div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">1. ETSA Induction Program &amp; ISF Membership Drive (20th August 2022)</h3>
  <p class="small text-secondary mb-3">1. ETSA Induction Program, ISF Membership Drive followed by address by Dr.D.G.Bhalke (20th August 2022)</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/induction-program-1.webp', 'caption' => 'ETSA Induction & ISF Membership Drive (2022)'],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/induction-program-2.webp', 'caption' => 'Address by Dr. D.G. Bhalke'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">2. Teachers Day Celebration (08th Sept, 2022)</h3>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/teachers-day-celebration.webp', 'caption' => 'Teachers Day Celebration (08 Sep 2022)'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2 text-primary">3. Engineer’s Day Celebration (14th and 15th September 2022)</h3>
  <p class="small text-secondary mb-3">3. Engineer’s Day Celebration (14th and 15th September 2022) Organised online quiz (kahoot) competition, E-poster/ poster presentation competition, Hacker rank(online), Project Prototype/Idea etc. These competitions conducted on On 16th September 2022 ETSA-ISF organised the Prize distribution ceremony followed by guest lecture delivered by Mr. Sunil Kharate, Seagate pvt Ltd.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/engineers-day-celebration-1.webp', 'caption' => "Engineer's Day Celebration (14-15 Sep 2022)"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/engineers-day-celebration-2.webp', 'caption' => "Engineer's Day Prize Distribution"],
  ]); ?>
</div>

<div>
  <h3 class="h5 fw-bold mb-2 text-primary">Abhiyantrix’23 (10th April 2023 and 11th April 2023)</h3>
<p class="small text-secondary">First two days student led Conference, “Abhiyantrix’23,” organized by Electronics and Telecommunication Student Association (ETSA) in association with IETE-PCCOE Student Forum and Technically sponsored by IEEE SPS Chapter on 10th April 2023 and 11th April 2023.</p>
  <ul class="small text-secondary mb-3 ps-3">
    <li>Inauguration and a session on “Who will survive in the world of AI?” by Mr. Vinayak Pachlag (CEO of Vedbiz Technologies, YouTube Channel Think Bank).</li>
    <li>In this conference, there were 6 tracks; VLSI and Embedded systems, Communication, and Signal Processing, AIML and Cloud Computing, Energy and Automation</li>
    <li>Valedictory Keynote session was there by Mr. Vishal Jain, Deputy General Manager of VoIS, on “Industry use cases of Data Analytics.”</li>
  </ul>
  <h4 class="h6 fw-bold mb-2 text-primary">Glimpses of the Event:</h4>
  <div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table">
<thead>
<tr>
<td>
<p><strong>Sr No.</strong></p>
</td>
<td>
<p><strong>Group Id</strong></p>
</td>
<td>
<p><strong>Name of Participants</strong></p>
</td>
<td>
<p><strong>Track Name</strong></p>
</td>
<td>
<p><strong>Position</strong></p>
</td>
<td>
<p><strong>Guide Name</strong></p>
</td>
</tr>
</thead>
<tbody>
<tr>
<td rowspan="2">
<p>1.</p>
</td>
<td>
<p>VES1</p>
</td>
<td>
<p>Tushar Alase, Riddhi</p>
<p>Jagtap, Rushikesh Patil.</p>
</td>
<td rowspan="2">
<p>VlSI And Embedded System</p>
</td>
<td>
<p>Winner</p>
</td>
<td>
<p>Mr. M M Narkhede</p>
</td>
</tr>
<tr>
<td>
<p>VES5</p>
</td>
<td>
<p>Om Sarulkar</p>
</td>
<td>
<p>Runner Up</p>
</td>
<td>
<p>Mrs. Mrunalini</p>
<p>Bhandarkar</p>
</td>
</tr>
<tr>
<td rowspan="2">
<p>2</p>
</td>
<td>
<p>CSP5</p>
</td>
<td>
<p>Shruti Bhavsar, Rugved Futane,</p>
<p>Khusendra Patil</p>
</td>
<td rowspan="2">
<p>Communication And Signal Processing</p>
</td>
<td>
<p>Winner</p>
</td>
<td>
<p>A S Pawar</p>
</td>
</tr>
<tr>
<td>
<p>CSP2</p>
</td>
<td>
<p>Uday Badhe, Snehal</p>
<p>Pande, Atharva Lele</p>
</td>
<td>
<p>Runner Up</p>
</td>
<td>
<p>S Y Sawant</p>
</td>
</tr>
<tr>
<td rowspan="2">
<p>3</p>
</td>
<td>
<p>AM4</p>
</td>
<td>
<p>Vaishnavi Mali, Pushkar Mahajan,</p>
<p>Darshan Khope</p>
</td>
<td rowspan="2">
<p>Aiml And Cloud Computing</p>
</td>
<td>
<p>Winner</p>
</td>
<td>
<p>Dr Rajani P K</p>
</td>
</tr>
<tr>
<td>
<p>AM5</p>
</td>
<td>
<p>Guruprasad</p>
<p>Deshpande, Jayesh Kolhe, Vishal</p>
</td>
<td>
<p>Runner Up</p>
</td>
<td>
<p>Dr Rajani P K</p>
</td>
</tr>
<tr>
<td rowspan="3">
<p>4</p>
</td>
<td>
<p>EA17</p>
</td>
<td>
<p>Vaishnavi Patil, Sejal Rathod, Mukund</p>
<p>Suravase</p>
</td>
<td rowspan="3">
<p>Energy And Automation</p>
</td>
<td>
<p>Winner</p>
</td>
<td>
<p>Dr D S Khurge</p>
</td>
</tr>
<tr>
<td>
<p>EA20</p>
</td>
<td>
<p>Vaishnavi Patil, Sejal Rathod, Mukund</p>
<p>Suravase</p>
</td>
<td>
<p>1st Runner Up</p>
</td>
<td>
<p>P R Sonawane</p>
</td>
</tr>
<tr>
<td>
<p>EA7</p>
</td>
<td>
<p>Pratik Shetti,</p>
<p>Rudresh Shrirao, Madhav Pujari</p>
</td>
<td>
<p>2nd Runner Up</p>
</td>
<td>
<p>P V Sontakke</p>
</td>
</tr>
<tr>
<td>
<p>5</p>
</td>
<td>
<p>RS1</p>
</td>
<td>
<p>Aishwarya Dhol,</p>
<p>Vaishnavi Avhad, Pravin Choure</p>
</td>
<td>
<p>Research Case Study</p>
</td>
<td>
<p>Winner</p>
</td>
<td>
<p>Mr G R. Rahate</p>
</td>
</tr>
<tr>
<td rowspan="2">
<p>6</p>
</td>
<td>
<p>ET8</p>
</td>
<td>
<p>Arnav Kulkarni,</p>
<p>Shubham Joshi</p>
</td>
<td rowspan="2">
<p>Emerging Technology</p>
</td>
<td>
<p>Winner</p>
</td>
<td>
<p>Dr M T Kolte</p>
</td>
</tr>
<tr>
<td>
<p>ET7</p>
</td>
<td>
<p>Disha Kolte,</p>
<p>Vaishnavi Nikam And Vaishnavi Dube.</p>
</td>
<td>
<p>Runner Up</p>
</td>
<td>
<p>A. S. Gadhe</p>
</td>
</tr>
</tbody>
</table></div>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/student-corner/etsa-isf-activities/abhiyantrix-23-1.webp', 'caption' => "Abhiyantrix'23 Glimpses (1)"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/abhiyantrix-23-2.webp', 'caption' => "Abhiyantrix'23 Glimpses (2)"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/abhiyantrix-23-3.webp', 'caption' => "Abhiyantrix'23 Glimpses (3)"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/abhiyantrix-23-4.webp', 'caption' => "Abhiyantrix'23 Glimpses (4)"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/abhiyantrix-23-5.webp', 'caption' => "Abhiyantrix'23 Glimpses (5)"],
      ['src' => 'assets/images/student-corner/etsa-isf-activities/abhiyantrix-23-6.webp', 'caption' => "Abhiyantrix'23 Glimpses (6)"],
  ]); ?>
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
