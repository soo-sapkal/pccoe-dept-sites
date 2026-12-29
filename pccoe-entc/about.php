<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'E&TC Department - PCCOE Pune Overview';
$pageDescription = 'Explore the NBA & NAAC \'A\' accredited E&TC department at PCCOE.';
$pageKeywords    = 'PCCOE E&TC department, vision, mission, PEO, PO, PSO';
$sidebarSection  = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <span>About us</span> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">About Department</span></nav>
<h1 class="page-title">About E&amp;TC Department</h1>
<p class="page-subtitle">Overview, Vision, Mission, Program Educational Objectives (PEOs), Program Outcomes (POs), PSOs &amp; Academic Advisory Committee</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-building-columns"></i> Welcome to Electronics &amp; Telecommunication Engineering</h2>
</div>
<div class="row g-4 align-items-center">
<div class="col-lg-7">
<p class="text-secondary text-justify">
              The Department of Electronics and Telecommunication Engineering has been playing a vital role in producing engineers of highest skills and caliber. Department of E&amp;TC has highly qualified and experienced faculty with expertise in the areas of Digital Image and Signal Processing, VLSI and Embedded System, Communication Engineering and Process Automation etc. The department has defined the programme outcomes and all the good initiatives are undertaken to facilitate and fulfill the same.
            </p>
<div class="row row-cols-1 row-cols-sm-3 g-3 mt-2">
<div class="col"><div class="metric-card flex-column align-items-start gap-1 p-3 h-100"><div class="metric-number-wrap"><span class="metric-number" data-target="45">45</span><span class="metric-suffix">+</span></div><div class="metric-label">Faculties</div></div></div>
<div class="col"><div class="metric-card accent-gold flex-column align-items-start gap-1 p-3 h-100"><div class="metric-number-wrap"><span class="metric-number" data-target="25000">25000</span><span class="metric-suffix">+</span></div><div class="metric-label">Library Books</div></div></div>
<div class="col"><div class="metric-card accent-sky flex-column align-items-start gap-1 p-3 h-100"><div class="metric-number-wrap"><span class="metric-number" data-target="20">20</span><span class="metric-suffix">+</span></div><div class="metric-label">Laboratories</div></div></div>
</div>
</div>
<div class="col-lg-5">
<img alt="About E&amp;TC Department" class="img-fluid rounded-3 shadow-sm border" decoding="async" loading="lazy" src="assets/images/about/new2.webp"/>
</div>
</div>
</div>
</section>
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-circle-info"></i> Overview of Department</h2>
</div>
<div class="dab-table-wrap table-responsive">
<table class="dab-table">
<caption class="visually-hidden">Department Overview and Accreditation Details</caption>
<thead class="visually-hidden"><tr><th scope="col">Attribute</th><th scope="col">Details</th></tr></thead>
<tbody>
<tr><th style="width: 32%;">Year of Establishment</th><td>U.G. : 1999 - 2000  |  P.G. (VLSI) : 2012 - 2013</td></tr>
<tr><th>Intake</th><td>First Shift - 120, Second Shift - 60, P.G. - 18</td></tr>
<tr><th>PhD Research Center</th><td>2017</td></tr>
<tr><th>DTE Code</th><td>6175</td></tr>
<tr><th>Affiliated to</th><td>Savitribai Phule Pune University, Pune</td></tr>
</tbody>
</table>
</div>
</section>
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-eye"></i> Our Vision and Mission</h2>
</div>
<div class="row g-4">
<div class="col-lg-5">
<div class="p-4 rounded-3 h-100 border bg-navy-gradient">
<span class="badge bg-warning text-dark fw-bold mb-2">VISION</span>
<p class="mb-0" style="line-height: 1.7;">To be recognized as a distinguished department in the field of electronics and telecommunication transforming students into competent technocrats by providing an Ethical, Sustainable and Value-Added Quality Education.</p>
</div>
</div>
<div class="col-lg-7">
<div class="pccoe-outcome-card">
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">M1</span><div class="pccoe-outcome-body">To create competent Electronics and Tele-communication engineers with Knowledge, Skill and Attitude by establishing a conducive learning environment.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">M2</span><div class="pccoe-outcome-body">To nurture technical competency, entrepreneurship skills and promote higher studies through the state-of-art facilities for building successful careers.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">M3</span><div class="pccoe-outcome-body">To facilitate research by engaging in projects of industrial requirement and national importance.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">M4</span><div class="pccoe-outcome-body">To impart Life skills, Ethical and Social values for self-sustainability.</div></div>
</div>
</div>
</div>
</section>
<!-- Element 07: Collapsible Accordions for PEOs, POs, PSOs -->
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-bullseye"></i> Outcomes &amp; Objectives</h2>
<div class="accordion-toolbar mb-0">
<button class="accordion-tool-btn" id="expandAllBtn" type="button"><i class="fa-solid fa-angles-down"></i> Expand All</button>
<button class="accordion-tool-btn" id="collapseAllBtn" type="button"><i class="fa-solid fa-angles-up"></i> Collapse All</button>
</div>
</div>
<div class="accordion" id="aboutOutcomesAccordion">
<div class="accordion-item">
<h3 class="accordion-header" id="aboutH1"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#aboutB1" aria-expanded="true" aria-controls="aboutB1"><i class="fa-solid fa-bullseye text-primary me-2"></i> Programme Educational Objectives (PEO's)</button></h3>
<div id="aboutB1" class="accordion-collapse collapse show" aria-labelledby="aboutH1">
<div class="accordion-body">
<div class="pccoe-outcome-card">
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PEO-1</span><div class="pccoe-outcome-body">Establish a strong base in mathematics, basic sciences, and the fundamental principles of Electronics and Telecommunication Engineering for the students.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PEO-2</span><div class="pccoe-outcome-body">Equip students with a comprehensive understanding of Electronics and Telecommunication Engineering, enabling them to effectively comprehend, analyse, design, and to innovate practical solutions for real-world challenges.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PEO-3</span><div class="pccoe-outcome-body">Foster the development of effective communication skills, teamwork, and professional ethics among students, in order to meet the demands of employers and prepare them for higher studies and successful careers.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PEO-4</span><div class="pccoe-outcome-body">Promote social consciousness and a sense of responsibility among students, creating awareness about their commitment and obligations to society.</div></div>
</div>
</div>
</div>
<div class="accordion-item">
<h3 class="accordion-header" id="aboutH2"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutB2" aria-expanded="false" aria-controls="aboutB2"><i class="fa-solid fa-list-check text-primary me-2"></i> Program Outcomes (PO's)</button></h3>
<div id="aboutB2" class="accordion-collapse collapse" aria-labelledby="aboutH2">
<div class="accordion-body">
<p class="small text-muted mb-3">Engineering Graduates will be able to:</p>
<div class="pccoe-outcome-card"><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO1</span><div class="pccoe-outcome-body"><strong>Engineering knowledge:</strong> Apply the knowledge of mathematics, science, engineering fundamentals, and an engineering specialization to the solution of complex engineering problems.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO2</span><div class="pccoe-outcome-body"><strong>Problem analysis:</strong> Identify, formulate, review research literature, and analyze complex engineering problems reaching substantiated conclusions using first principles of mathematics, natural sciences, and engineering sciences.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO3</span><div class="pccoe-outcome-body"><strong>Design/development of solutions:</strong> Design solutions for complex engineering problems and design system components or processes that meet the specified needs with appropriate consideration for the public health and safety, and the cultural, societal, and environmental considerations.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO4</span><div class="pccoe-outcome-body"><strong>Conduct investigations of complex problems:</strong> Use research-based knowledge and research methods including design of experiments, analysis and interpretation of data, and synthesis of the information to provide valid conclusions.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO5</span><div class="pccoe-outcome-body"><strong>Modern tool usage:</strong> Create, select, and apply appropriate techniques, resources, and modern engineering and IT tools including prediction and modeling to complex engineering activities with an understanding of the limitations.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO6</span><div class="pccoe-outcome-body"><strong>The engineer and society:</strong> Apply reasoning informed by the contextual knowledge to assess societal, health, safety, legal and cultural issues and the consequent responsibilities relevant to the professional engineering practice.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO7</span><div class="pccoe-outcome-body"><strong>Environment and sustainability:</strong> Understand the impact of the professional engineering solutions in societal and environmental contexts, and demonstrate the knowledge of, and need for sustainable development.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO8</span><div class="pccoe-outcome-body"><strong>Ethics:</strong> Apply ethical principles and commit to professional ethics and responsibilities and norms of the engineering practice.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO9</span><div class="pccoe-outcome-body"><strong>Individual and team work:</strong> Function effectively as an individual, and as a member or leader in diverse teams, and in multidisciplinary settings.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO10</span><div class="pccoe-outcome-body"><strong>Communication:</strong> Communicate effectively on complex engineering activities with the engineering community and with society at large, such as, being able to comprehend and write effective reports and design documentation, make effective presentations, and give and receive clear instructions.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO11</span><div class="pccoe-outcome-body"><strong>Project management and finance:</strong> Demonstrate knowledge and understanding of the engineering and management principles and apply these to one’s own work, as a member and leader in a team, to manage projects and in multidisciplinary environments.</div></div><div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PO12</span><div class="pccoe-outcome-body"><strong>Life-long learning:</strong> Recognize the need for, and have the preparation and ability to engage in independent and life-long learning in the broadest context of technological change.</div></div></div>
</div>
</div>
<div class="accordion-item">
<h3 class="accordion-header" id="aboutH3"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aboutB3" aria-expanded="false" aria-controls="aboutB3"><i class="fa-solid fa-compass-drafting text-primary me-2"></i> Program Specific Outcomes (PSOs)</button></h3>
<div id="aboutB3" class="accordion-collapse collapse" aria-labelledby="aboutH3">
<div class="accordion-body">
<div class="pccoe-outcome-card">
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PSO1</span><div class="pccoe-outcome-body">Ability to exhibit the competency to solve the problems related to Electronics &amp; Telecommunications Engineering by applying advanced knowledge in the fields of VLSI, Embedded Systems, Signal Processing, Communication, Computing and Automation.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PSO2</span><div class="pccoe-outcome-body">Ability to design and analyse Electronics &amp; Telecommunications systems using state of the art hardware and software tools to address the needs of the industry and society.</div></div>
<div class="pccoe-outcome-item"><span class="pccoe-outcome-code">PSO3</span><div class="pccoe-outcome-body">Ability to build research and problem-solving attitude through Project based learning to address the societal, environmental, health and safety issues.</div></div>
</div>
</div>
</div>
</div>
</section>
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-users-gear"></i> Academic Advisory Committee</h2>
</div>
<div class="dab-table-wrap table-responsive">
<table class="dab-table"><caption class="visually-hidden">Academic Advisory Committee (Role, Member Details)</caption>
<thead><tr><th>Role</th><th>Member Details</th></tr></thead>
<tbody>
<tr><td><strong>Chairman</strong></td><td>Dr. G.N. Kulkarni (Director, PCCOE PUNE)</td></tr>
<tr><td><strong>Member Secretary</strong></td><td>Dr. M T Kolte, Professor and Head, Department of Electronics and Telecommunication Engineering, PCCoE Pune</td></tr>
<tr><td><strong>Member (Academic)</strong></td><td>Dr. R. A. Patil, Professor, Department of Electronics and Telecommunication Engineering, COEP, Pune</td></tr>
<tr><td><strong>Member (Academic)</strong></td><td>Dr. N B Chopade, Department of Electronics and Telecommunication Engineering, PCCoE Pune</td></tr>
<tr><td><strong>Member (Parents)</strong></td><td>Mr. Hemant J Jadhav, Domain Powers, Bhosari, Pune</td></tr>
<tr><td><strong>Member (Industry)</strong></td><td>Mr. Sunil Kharate, Segate, Pune</td></tr>
<tr><td><strong>Member (Alumni)</strong></td><td>Mr. Hrishikesh Gore, Menkar Energy Pvt Ltd, Aundh, Pune</td></tr>
<tr><td><strong>Member (R &amp; D Organization)</strong></td><td>Mr. S. G. Kulkarni, Sr. Scientist, Bhabha Atomic Research Centre, Mumbai</td></tr>
<tr><td><strong>Member (Student)</strong></td><td>Diksha Dubey TE(A), Department of Electronics and Telecommunication Engineering, PCCoE Pune</td></tr>
</tbody>
</table>
</div>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
