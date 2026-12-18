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
<div class="elem-container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="student-development-welfare.php">Student Corner</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">ETSA ISF Student Activities</span></nav>
<h1 class="page-title">ETSA ISF Student Activities</h1>
<p class="page-subtitle">Year-wise activities, Nexus TechFest, Abhiyantrix Student-Led Conferences, FestX 3.0 &amp; Euphoria (2022 - 2025)</p>
</div>
</section>
<div class="elem-container">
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
    $cols = count($photos) === 1 ? 'row-cols-1' : (count($photos) === 2 ? 'row-cols-1 row-cols-md-2' : 'row-cols-1 row-cols-sm-2 row-cols-md-4');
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
<div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table"><caption class="visually-hidden">ETSA - ISF Student Forum Activities — A.Y. 2024-25 (Sr No., Activity, Date, Students)</caption><thead><tr><th>Sr No.</th><th>Activity</th><th>Date</th><th>Students</th><th>Resource Person / Organization</th></tr></thead><tbody><tr><td>1</td><td class="fw-semibold">Induction of ETSA, ISF, IEEE SPS Student Chapter</td><td class="text-nowrap">31/08/2024</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 152</span></td><td>Mr. Yogiraj Deokar, Motivational Speaker</td></tr><tr><td>2</td><td class="fw-semibold">ML model deployment on Raspberry Pi</td><td class="text-nowrap">22/10/2024</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 179</span></td><td>Dr. Manish Narkhede, Asst. Prof. (E&amp;TC Dept. PCCoE)</td></tr><tr><td>3</td><td class="fw-semibold">Shivkalarang: Poster Competition</td><td class="text-nowrap">16/02/2025</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 170+</span></td><td>Dr. G. N. Kulkarni, Dr. K.S. Kinage (Judges)</td></tr><tr><td>4</td><td class="fw-semibold">Nexus 2025 - PCCOE TechFest 2025 (E&amp;TC Dept)</td><td class="text-nowrap">7/3/2025 and 8/3/2025</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 276</span></td><td>Dr. Varsha Degaonkar (I2IT), Mr. Vaibhav Pathrikar</td></tr><tr><td>5</td><td class="fw-semibold">Abhiyantrix 2025: Student Led Conference</td><td class="text-nowrap">21/03/2025 and 22/03/2025</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 240+</span></td><td>Dr. Anik Kumar Samantha (Danfoss India), Dr. Rishil Chtrala (I2IT)</td></tr><tr><td>6</td><td class="fw-semibold">Euphoria 2025 (Farewell Batch 24-25)</td><td class="text-nowrap">18/04/2025</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 250+</span></td><td>NA</td></tr></tbody></table></div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Induction of ETSA, ISF, IEEE SPS Student Chapter (31 August 2024)</h3>
  <p class="small text-secondary mb-3">Induction ceremony and motivational address by Mr. Yogiraj Deokar with oath-taking and felicitation of new office bearers.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/etsa-induction-yogiraj-deokar-2024.png', 'caption' => 'Induction: Address by Mr. Yogiraj Deokar'],
      ['src' => 'assets/images/etsa/etsa-induction-felicitation-2024.png', 'caption' => 'Induction: Felicitation'],
      ['src' => 'assets/images/etsa/etsa-induction-oath-2024.webp', 'caption' => 'Induction: Oath Ceremony'],
      ['src' => 'assets/images/etsa/etsa-induction-office-bearers-2024.webp', 'caption' => 'New Office Bearers'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Nexus 2025 – PCCOE TechFest 2025 by E&amp;TC Dept (7th and 8th March 2025)</h3>
  <ul class="small text-secondary mb-3 ps-3">
    <li><strong>RotorX:</strong> Two-days drone workshop conducted in collaboration with Team Maverick India, providing hands-on experience in drone technology and aerodynamics.</li>
    <li><strong>12-Hour Hardware Hackathon:</strong> Organized in partnership with Yorbot to build hardware solutions for real-world challenges.</li>
    <li><strong>Solo Not Solo:</strong> Team-based three-round challenge testing collaboration and problem solving.</li>
    <li><strong>Raw and Unfiltered:</strong> Cultural talent showcase featuring music, dance, poetry, and more.</li>
  </ul>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/nexus-inauguration-2025.webp', 'caption' => 'Nexus-2025 Inauguration'],
      ['src' => 'assets/images/etsa/nexus-events-2025.webp', 'caption' => 'Nexus-2025 Events'],
      ['src' => 'assets/images/etsa/nexus-rotorx-drone-workshop-2025.webp', 'caption' => 'RotorX - Two-days Drone Workshop'],
      ['src' => 'assets/images/etsa/nexus-hardware-hackathon-2025.webp', 'caption' => '12-Hours Hardware Hackathon'],
      ['src' => 'assets/images/etsa/nexus-guest-address-2025.webp', 'caption' => "Guest Speaker's Address"],
      ['src' => 'assets/images/etsa/nexus-hod-address-2025.webp', 'caption' => "HOD's Address"],
      ['src' => 'assets/images/etsa/nexus-hackathon-winners-2025.webp', 'caption' => '12-Hours Hackathon Winners'],
      ['src' => 'assets/images/etsa/nexus-valedictory-2025.webp', 'caption' => 'Nexus-2025 Valedictory Ceremony'],
  ]); ?>
</div>

<div>
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Euphoria 2025: Farewell for Batch 24-25 (18th April 2025)</h3>
  <p class="small text-secondary mb-3">In Euphoria 2025, Mr. Tejas Bhonde and Mr. Tushar Sadanand Alande received the Best Outgoing Student Award of the 2024–25 batch of E&amp;TC Department, alongside Abhiyantrix-2025 winner felicitations.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/euphoria-lamp-lighting-2025.webp', 'caption' => 'Euphoria 2025: Lamp Lighting'],
      ['src' => 'assets/images/etsa/euphoria-farewell-2025.webp', 'caption' => 'Euphoria 2025: Farewell Performance'],
      ['src' => 'assets/images/etsa/abhiyantrix-winners-2025.webp', 'caption' => 'Winners of Abhiyantrix-2025'],
      ['src' => 'assets/images/etsa/euphoria-best-student-award-2025.webp', 'caption' => 'Best Student of the Year Award'],
  ]); ?>
</div>
</div>

<div class="tab-pane fade" id="isf-2324">
<div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table"><caption class="visually-hidden">ETSA - ISF Student Forum Activities — A.Y. 2023-24 (Sr No., Activity, Date, Students)</caption><thead><tr><th>Sr No.</th><th>Activity</th><th>Date</th><th>Students</th><th>Resource Person / Organization</th></tr></thead><tbody><tr><td>1</td><td class="fw-semibold">ETSA-ISF and IEEE-SPS Induction Program</td><td class="text-nowrap">13/09/2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 228</span></td><td>Mr. Sahil Hemnani (Full stack Software Developer &amp; ML)</td></tr><tr><td>2</td><td class="fw-semibold">Insights into Jetson Xavier Nx and its Applications</td><td class="text-nowrap">22/08/2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 12</span></td><td>Mr. Aditya Yadav, SDE at Josh Software Inc</td></tr><tr><td>3</td><td class="fw-semibold">Auto Expo (Publicity event FestX 3.0)</td><td class="text-nowrap">12/01/2024</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 2000+</span></td><td>-</td></tr><tr><td>4</td><td class="fw-semibold">FestX 3.0: Embedded AI Poster Competition</td><td class="text-nowrap">18/01/2024 and 19/01/2024</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 200+</span></td><td>Dr. Usha Mehta, Nirma University, Gandhinagar</td></tr><tr><td>5</td><td class="fw-semibold">Hardware integration with Matlab for Deep learning</td><td class="text-nowrap">20/01/2024</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 75</span></td><td>Mr. Kunal Khandelwal (MathWorks, DesignTech Systems)</td></tr><tr><td>6</td><td class="fw-semibold">Abhiyantrix 2024: Student Led Conference</td><td class="text-nowrap">16/04/2024</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 213</span></td><td>-</td></tr></tbody></table></div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">ETSA-ISF-IEEE-SPS Induction Program (13th September 2023)</h3>
  <p class="small text-secondary mb-3">Address by Mr. Sahil Hemnani, Full Stack Software Developer &amp; Machine Learning Enthusiast.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/etsa-isf-ieee-sps-induction-2023.webp', 'caption' => 'ETSA-ISF-IEEE-SPS Induction (13 Sep 2023)'],
      ['src' => 'assets/images/etsa/etsa-induction-sahil-hemnani-2023.jpg', 'caption' => 'Address by Mr. Sahil Hemnani'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Insights into Jetson Xavier Nx and its Applications (22nd August 2023)</h3>
  <p class="small text-secondary mb-3">Session conducted by Mr. Aditya Yadav, Software Development Engineer at Josh Software Inc.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/josh-software-jetson-xavier-nx-2023.jpg', 'caption' => 'Insights into Jetson Xavier Nx - Josh Software'],
      ['src' => 'assets/images/etsa/josh-software-aditya-yadav-2023.jpg', 'caption' => 'Mr. Aditya Yadav Session'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Two Day’s Technical Symposium FestX 3.0: Poster Competition on Embedded AI (18th–19th Jan 2024)</h3>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/festx-embedded-ai-first-prize-2024.jpg', 'caption' => 'FestX 3.0: 1st Prize Winning Poster'],
      ['src' => 'assets/images/etsa/festx-embedded-ai-second-prize-2024.jpg', 'caption' => 'FestX 3.0: 2nd Prize Winning Poster'],
      ['src' => 'assets/images/etsa/festx-embedded-ai-third-prize-2024.jpg', 'caption' => 'FestX 3.0: 3rd Prize Winning Poster'],
      ['src' => 'assets/images/etsa/festx-embedded-ai-poster-competition-2024.webp', 'caption' => 'Embedded AI Poster Competition'],
  ]); ?>
</div>

<div>
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Deep Learning Model Deployment on Raspberry Pi (20th January 2024)</h3>
  <p class="small text-secondary mb-3">Online session by Mr. Kunal Khandelwal, Application Engineer (MathWorks, DesignTech Systems Pvt. Ltd.).</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/raspberry-pi-deep-learning-2023-01.jpg', 'caption' => 'DL Model Deployment on Raspberry Pi (1)'],
      ['src' => 'assets/images/etsa/raspberry-pi-deep-learning-2023-02.jpg', 'caption' => 'DL Model Deployment on Raspberry Pi (2)'],
      ['src' => 'assets/images/etsa/raspberry-pi-deep-learning-2023-03.jpg', 'caption' => 'DL Model Deployment on Raspberry Pi (3)'],
      ['src' => 'assets/images/etsa/raspberry-pi-deep-learning-2023-04.jpg', 'caption' => 'DL Model Deployment on Raspberry Pi (4)'],
  ]); ?>
</div>
</div>

<div class="tab-pane fade" id="isf-2223">
<div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table"><caption class="visually-hidden">ETSA - ISF Student Forum Activities — A.Y. 2022-23 (Sr No., Activity, Date, Students)</caption><thead><tr><th>Sr No.</th><th>Activity</th><th>Date</th><th>Students</th><th>Resource Person / Organization</th></tr></thead><tbody><tr><td>1</td><td class="fw-semibold">ISF Membership Drive and ETSA Induction Program</td><td class="text-nowrap">20 Aug 2022</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 80</span></td><td>Dr. D.G. Bhalke, Hon. Secretary, ISF Pune Centre</td></tr><tr><td>2</td><td class="fw-semibold">Teacher’s Day</td><td class="text-nowrap">08 Sept 2022</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 45</span></td><td>-</td></tr><tr><td>3</td><td class="fw-semibold">Engineer’s Day Event: Kahoot Quiz</td><td class="text-nowrap">14 Sept 2022</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 28</span></td><td>-</td></tr><tr><td>4</td><td class="fw-semibold">Engineer’s Day Event: Hackerrank</td><td class="text-nowrap">14 Sept 2022</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 23</span></td><td>-</td></tr><tr><td>5</td><td class="fw-semibold">Engineer’s Day Event: E-poster/poster presentation</td><td class="text-nowrap">15 Sept 2022</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 45</span></td><td>-</td></tr><tr><td>6</td><td class="fw-semibold">Engineer’s Day Valedictory &amp; Guest Lecture: Opportunities in Semiconductor Industry</td><td class="text-nowrap">16 Sept 2022</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 69</span></td><td>Mr. Sunil Kharate (Seagate Pvt. Ltd.)</td></tr><tr><td>7</td><td class="fw-semibold">Posterator</td><td class="text-nowrap">1 &amp; 2 March 2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 35</span></td><td>-</td></tr><tr><td>8</td><td class="fw-semibold">E-Crossword</td><td class="text-nowrap">2 March 2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 86</span></td><td>-</td></tr><tr><td>9</td><td class="fw-semibold">Abhiyantrix 23: Who will survive in the world of AI?</td><td class="text-nowrap">10 April 2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 185</span></td><td>Mr. Vinayak Pachlag, CEO Vedbiz Technologies</td></tr><tr><td>10</td><td class="fw-semibold">Abhiyantrix 23: Student Led Conference Paper Presentation</td><td class="text-nowrap">10 &amp; 11 April 2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 165</span></td><td>All Session Chairs</td></tr><tr><td>11</td><td class="fw-semibold">Abhiyantrix 23: Industry Use Cases of Data Analytics</td><td class="text-nowrap">11 April 2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 118</span></td><td>Mr. Vishal Jain, DGM, VOIS</td></tr><tr><td>12</td><td class="fw-semibold">Farewell 2023</td><td class="text-nowrap">26 May 2023</td><td><span class="student-count-pill"><i class="fa-solid fa-users"></i> 210</span></td><td>-</td></tr></tbody></table></div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">1. ETSA Induction Program &amp; ISF Membership Drive (20th August 2022)</h3>
  <p class="small text-secondary mb-3">ETSA Induction Program followed by address by Dr. D. G. Bhalke (Hon. Secretary, ISF Pune Centre).</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/etsa-induction-isf-membership-2022.webp', 'caption' => 'ETSA Induction & ISF Membership Drive (2022)'],
      ['src' => 'assets/images/etsa/etsa-induction-d-g-bhalke-2022.webp', 'caption' => 'Address by Dr. D.G. Bhalke'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">2. Teachers Day Celebration (08th September 2022)</h3>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/teachers-day-2022.webp', 'caption' => 'Teachers Day Celebration (08 Sep 2022)'],
  ]); ?>
</div>

<div class="mb-4 pb-4 border-bottom">
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">3. Engineer’s Day Celebration (14th and 15th September 2022)</h3>
  <p class="small text-secondary mb-3">Organized Kahoot Quiz, E-Poster presentation, HackerRank online coding, and Project Prototype showcase.</p>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/engineers-day-2022.webp', 'caption' => "Engineer's Day Celebration (14-15 Sep 2022)"],
      ['src' => 'assets/images/etsa/engineers-day-prizes-2022.webp', 'caption' => "Engineer's Day Prize Distribution"],
  ]); ?>
</div>

<div>
  <h3 class="h5 fw-bold mb-2" style="color: var(--pccoe-navy);">Abhiyantrix’23: Student-Led Conference (10th–11th April 2023)</h3>
  <ul class="small text-secondary mb-3 ps-3">
    <li>Inauguration &amp; session on “Who will survive in the world of AI?” by Mr. Vinayak Pachlag (CEO, Vedbiz Technologies).</li>
    <li>Six technical tracks covering VLSI &amp; Embedded Systems, Communication &amp; Signal Processing, AIML &amp; Cloud Computing, Energy &amp; Automation, Research Case Study, and Emerging Technology.</li>
    <li>Valedictory Keynote by Mr. Vishal Jain (DGM, VoIS) on “Industry Use Cases of Data Analytics.”</li>
  </ul>
  <h4 class="h6 fw-bold mb-2" style="color: var(--pccoe-navy);">Abhiyantrix'23 Conference Winners (6 Tracks)</h4>
  <div class="bos-table-wrap mb-4 table-responsive"><table class="bos-table"><caption class="visually-hidden">Abhiyantrix'23 Conference Winners (6 Tracks) — A.Y. 2022-23 (Group Id, Participants, Track Name, Position)</caption><thead><tr><th>Group Id</th><th>Participants</th><th>Track Name</th><th>Position</th><th>Guide</th></tr></thead><tbody><tr><td><code>VES1</code></td><td>Tushar Alase, Riddhi Jagtap, Rushikesh Patil</td><td>VLSI And Embedded System</td><td><span class="badge bg-warning text-dark">Winner</span></td><td>Mr. M M Narkhede</td></tr><tr><td><code>VES5</code></td><td>Om Sarulkar</td><td>VLSI And Embedded System</td><td><span class="badge bg-warning text-dark">Runner Up</span></td><td>Mrs. Mrunalini Bhandarkar</td></tr><tr><td><code>CSP5</code></td><td>Shruti Bhavsar, Rugved Futane, Khusendra Patil</td><td>Communication And Signal Processing</td><td><span class="badge bg-warning text-dark">Winner</span></td><td>A S Pawar</td></tr><tr><td><code>CSP2</code></td><td>Uday Badhe, Snehal Pande, Atharva Lele</td><td>Communication And Signal Processing</td><td><span class="badge bg-warning text-dark">Runner Up</span></td><td>S Y Sawant</td></tr><tr><td><code>AM4</code></td><td>Vaishnavi Mali, Pushkar Mahajan, Darshan Khope</td><td>AIML And Cloud Computing</td><td><span class="badge bg-warning text-dark">Winner</span></td><td>Dr Rajani P K</td></tr><tr><td><code>AM5</code></td><td>Guruprasad Deshpande, Jayesh Kolhe, Vishal</td><td>AIML And Cloud Computing</td><td><span class="badge bg-warning text-dark">Runner Up</span></td><td>Dr Rajani P K</td></tr><tr><td><code>EA17</code></td><td>Vaishnavi Patil, Sejal Rathod, Mukund Suravase</td><td>Energy And Automation</td><td><span class="badge bg-warning text-dark">Winner</span></td><td>Dr D S Khurge</td></tr><tr><td><code>EA20</code></td><td>Vaishnavi Patil, Sejal Rathod, Mukund Suravase</td><td>Energy And Automation</td><td><span class="badge bg-warning text-dark">1st Runner Up</span></td><td>P R Sonawane</td></tr><tr><td><code>EA7</code></td><td>Pratik Shetti, Rudresh Shrirao, Madhav Pujari</td><td>Energy And Automation</td><td><span class="badge bg-warning text-dark">2nd Runner Up</span></td><td>P V Sontakke</td></tr><tr><td><code>RS1</code></td><td>Aishwarya Dhol, Vaishnavi Avhad, Pravin Choure</td><td>Research Case Study</td><td><span class="badge bg-warning text-dark">Winner</span></td><td>Mr G R. Rahate</td></tr><tr><td><code>ET8</code></td><td>Arnav Kulkarni, Shubham Joshi</td><td>Emerging Technology</td><td><span class="badge bg-warning text-dark">Winner</span></td><td>Dr M T Kolte</td></tr><tr><td><code>ET7</code></td><td>Disha Kolte, Vaishnavi Nikam, Vaishnavi Dube</td><td>Emerging Technology</td><td><span class="badge bg-warning text-dark">Runner Up</span></td><td>A. S. Gadhe</td></tr></tbody></table></div>
  <?php $renderIsfPhotos([
      ['src' => 'assets/images/etsa/abhiyantrix-2023-01.webp', 'caption' => "Abhiyantrix'23 Glimpses (1)"],
      ['src' => 'assets/images/etsa/abhiyantrix-2023-02.webp', 'caption' => "Abhiyantrix'23 Glimpses (2)"],
      ['src' => 'assets/images/etsa/abhiyantrix-2023-03.webp', 'caption' => "Abhiyantrix'23 Glimpses (3)"],
      ['src' => 'assets/images/etsa/abhiyantrix-2023-04.webp', 'caption' => "Abhiyantrix'23 Glimpses (4)"],
      ['src' => 'assets/images/etsa/abhiyantrix-2023-05.webp', 'caption' => "Abhiyantrix'23 Glimpses (5)"],
      ['src' => 'assets/images/etsa/abhiyantrix-2023-06.webp', 'caption' => "Abhiyantrix'23 Glimpses (6)"],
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
