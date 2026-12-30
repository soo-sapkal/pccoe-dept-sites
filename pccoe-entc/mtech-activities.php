<?php
require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle       = 'M.Tech Activities, STTPs & Workshops | PCCOE';
$pageDescription = 'Workshops, STTPs, conferences, industrial visits, guest lectures, and VEDQuest events for M.Tech VLSI and Embedded Systems at PCCOE.';
$pageKeywords    = 'M.Tech Activities, VLSID 2026, STM32 STTP, ATAL FDP, VEDQuest, PCCOE';
$sidebarSection  = 'mtech';

$recentActivities = [
    [
        'title' => 'STTP on Real-Time Embedded Systems using STM32 & FreeRTOS',
        'desc' => 'The Department of Electronics and Telecommunication Engineering, PCCoE organized a Short Term Training Program (STTP) on “Real-Time Embedded Systems Design using STM32 and FreeRTOS”, technically sponsored by the IEEE SPS Student Branch Chapter. The program was conducted in hybrid mode, with online sessions from 9–13 March and hands-on training on 21–22 March. It was delivered by Mr. Santosh Aiwale (Philips, Pune) and Dr. Manish Narkhede (PCCoE). The STTP covered key areas including STM32 architecture, STM32CubeIDE, bare-metal programming, RTOS fundamentals, multitasking, scheduling, and synchronization techniques, along with real-time project implementation. Open to ENTC students and compulsory for M.Tech (FY & SY), the program enhanced practical skills, industry readiness, and understanding of embedded systems, aligning with PO1, PO3, and PO4. The event was successfully conducted under the guidance of Dr. K. S. Kinage (Convener) and coordinators Dr. M. T. Kolte, Dr. V. K. Harpale, Dr. A. A. Shrivastav, and Dr. R. V. Patil.',
        'imgs' => [['src' => 'assets/images/academics/mtech/activities/sttp-on-real-time.webp', 'cap' => 'STTP on Real-Time Embedded Systems using STM32 & FreeRTOS']],
    ],
    [
        'title' => 'M.Tech VLSI & Embedded Systems Students and Faculty Participation at VLSID 2026',
        'desc' => 'Faculty members and students from the M.Tech VLSI and Embedded Systems program at Pimpri Chinchwad College of Engineering (PCCoE) actively participated in the 38th International Conference on VLSI Design and 24th International Conference on Embedded Systems (VLSID 2026) held from 3rd to 7th January 2026 in Pune. The conference, organized by the VLSI Society of India, focused on the theme “Global Synergy in Silicon: VLSI and Embedded AI for Sustainable Computing and Next-Gen Electrified Mobility”, bringing together researchers, academicians, and industry experts from across the globe. A team of faculty members including Dr. Sheetal Bhandari, Prof. Anjali Shrivastav, Prof. Rashami Patil, and Prof. Ajay Gadhe participated in the conference, contributing to academic engagement and industry interaction. Alongside, M.Tech students Rupam Badhane, Shraddha Desai, Sai Patil, Riddhi Badhel, and Utkarsh Kanawade actively attended technical sessions and networking events. Notably, both faculty members and students were awarded prestigious fellowships for attending the conference, recognizing their academic merit and enabling them to benefit from this international platform. The participation provided valuable exposure to emerging areas such as AI for hardware, advanced IC design, quantum computing, secure connectivity, and automotive electronics. The conference also featured participation from leading global organizations such as Cadence, Synopsys, Qualcomm, NXP, IBM, and Siemens, offering insights into current industry trends and future technologies.',
        'imgs' => [['src' => 'assets/images/academics/mtech/activities/vlsi-embedded-01.webp', 'cap' => 'PCCOE M.Tech Faculty & Students at VLSID 2026']],
    ],
    [
        'title' => 'Visit to iRobotics India Pvt Ltd.',
        'desc' => 'M.Tech students of 2024-26 batch had an enriching industrial visit to iRobotics India Pvt. Ltd. on 28 September 2024, where they explored advanced robotics and automation technologies. The visit provided hands-on exposure to real-world applications, insightful interactions with industry experts, and a deeper understanding of the robotics field. It was an inspiring experience, bridging academic learning with industry practices.',
        'imgs' => [
            ['src' => 'assets/images/academics/mtech/activities/irobotics-visit-1.webp', 'cap' => 'Industrial Visit to iRobotics India Pvt. Ltd. (1)'],
            ['src' => 'assets/images/academics/mtech/activities/irobotics-visit-2.webp', 'cap' => 'Industrial Visit to iRobotics India Pvt. Ltd. (2)'],
        ],
    ],
    [
        'title' => 'Introductory session on Synopsys EDA tool',
        'desc' => 'An introductory session on Synopsis EDA tool was delivered by experts from Synopsis, Bangalore in online mode on September 27, 2024Introductory session on Synopsys EDA tool.',
        'imgs' => [['src' => 'assets/images/academics/mtech/activities/synopsis-online.webp', 'cap' => 'Online Introductory Session on Synopsys EDA Tool']],
    ],
    [
        'title' => 'Workshop on Embedded System Design & Python with BioPython on PYNQ',
        'desc' => 'From January 15-20, 2024, PCCoE hosted an ATAL Academy-sponsored FDP focused on the latest semiconductor trends. Renowned experts from CoreEL, Synopsys, and academia conducted hands-on sessions, industrial visits, and discussions covering FPGA design, ASIC flows, and quantum technologies. The event provided practical exposure and valuable insights for faculty, researchers, and industry professionals.',
        'imgs' => [
            ['src' => 'assets/images/academics/mtech/activities/corel-event2.webp', 'cap' => 'PYNQ & BioPython Workshop (CoreEL Technologies) - 1'],
            ['src' => 'assets/images/academics/mtech/activities/corel-event3.webp', 'cap' => 'PYNQ & BioPython Workshop (CoreEL Technologies) - 2'],
        ],
    ],
    [
        'title' => 'One-Week Faculty Development Programme on Emerging Trends in Semiconductors',
        'desc' => 'On September 28, 2024, Department of E&TC hosted a workshop exploring PYNQ\'s Python-centric environment for embedded systems and BioPython\'s applications in bioinformatics. Led by Mr. Jeevan P URS from CoreEL Technologies, the session highlighted FPGA\'s role in accelerating bioinformatics workflows, fostering innovation in biological research.',
        'imgs' => [
            ['src' => 'assets/images/academics/mtech/activities/atal-2024.webp', 'cap' => 'ATAL FDP on Emerging Trends in Semiconductors (1)'],
            ['src' => 'assets/images/academics/mtech/activities/atal-1-2024.webp', 'cap' => 'ATAL FDP on Emerging Trends in Semiconductors (2)'],
        ],
    ],
];

$seminarsNoPhoto = [
    ['Faculty Development Programme (FDP) – Emerging Trends in Semiconductor', 'A one-week Faculty Development Programme on “Emerging Trends in Semiconductor”, sponsored by AICTE ATAL Academy, was attended by faculty members to enhance knowledge in advanced semiconductor technologies. The FDP covered key areas aligned with PO1–PO4, strengthening domain knowledge and modern tool usage through expert sessions delivered by industry professionals from CoreEL Technologies and Synopsys.'],
    ['IEEE SPS Seasonal School – Explainable AI for Signal & Image Processing', 'Students participated in the IEEE Signal Processing Society (SPS) Seasonal School on “Explainable AI for Signal and Image Processing”. This national-level program focused on emerging AI techniques and interpretability in signal processing applications, contributing to PO2–PO4. The program enriched students’ analytical and research skills through sessions conducted by eminent academicians and researchers'],
    ['CoreEL Technology Workshop on Vivado', 'An institute-level hands-on workshop on Vivado Design Suite was conducted in collaboration with CoreEL Technologies and Xilinx. The workshop provided practical exposure to FPGA design and implementation, supporting PO1, PO3, and PO4 by enhancing students’ skills in modern EDA tools and digital design methodologies'],
    ['Seminar on Scope of Embedded Systems (with Vector India)', 'A seminar on “Scope of Embedded Systems” was organized in association with Vector India. The session provided insights into career opportunities, industry requirements, and real-world applications of embedded systems, addressing PO1, PO3, and PO4 while motivating students toward industry readiness.'],
    ['Workshop on Industrial Fault Indication System using 8051', 'A three-day hands-on workshop on “Industrial Fault Indication System with SMS alert using 8051 Microcontroller” was conducted to provide practical exposure to embedded system design and industrial applications. The activity supported PO1, PO3, and PO4 by integrating theoretical knowledge with real-time implementation.'],
    ['Case Study on ADAS using CNN', 'A case study session on Advanced Driver Assistance Systems (ADAS) using Convolutional Neural Networks (CNN) was conducted to expose students to AI applications in automotive systems. The activity strengthened analytical and design skills aligned with PO1, PO3, and PO4, emphasizing real-world problem-solving using deep learning techniques'],
    ['Seminar on Deep Learning Deployment on Raspberry Pi', 'A hybrid mode seminar on “Deep Learning Model Deployment on Raspberry Pi 4” was conducted in association with MathWorks and DesignTech Systems. The session demonstrated practical implementation of AI models on embedded platforms, enhancing students’ understanding of real-time deployment and supporting PO1, PO3, and PO4'],
    ['6th International Conference on Computing (2022)', 'Students participated in the 6th International Conference on Computing, gaining exposure to global research trends and innovations. The conference contributed to PO2 and PO4 by enhancing analytical thinking, research aptitude, and understanding of advanced computing domains through interactions with experts from reputed institutes such as IIT Varanasi.'],
];

$archiveEvents = [
    ['VEDQuest 2019 (5–9 March 2019)', 'VEDQuest 2019, A five days workshop was organized by the department for PG students from 5th March to 9th March 2019and coordinated by Dr. Varsha Harpale and Prof. Anjali Shrivastav', ['assets/images/academics/mtech/activities/act1.webp', 'assets/images/academics/mtech/activities/act2.webp']],
    ['LaTeX Workshop by PG Students (23 March 2019)', 'Latex Workshop: One day workshop is conducted by PG Students Mr. Darshit Suratwala and Aishwarya Samudra on 23rd March 2019 for undergraduate students of Computer Engg, PCCOE.', ['assets/images/academics/mtech/activities/act3.webp', 'assets/images/academics/mtech/activities/act4.webp']],
    ['VLSI Design and Submicron Technology (18–22 Feb 2019)', 'A week Program on “VLSI Design and Submicron technology” at MIT, WPU in association with IIT Guwahati attended by 07 PG students on 18th to 22nd Feb 2019', ['assets/images/academics/mtech/activities/act5.webp']],
    ['Guest Lecture Series (23–24 April 2019)', 'Guest Lectures Series was arranged on 23rd April and 24th April 2019 for PG students on following Topics: Microelectronics: Dr. Abhay Chopade , Vishwakarma Institute of Technology, Pune Machine Learning for Embedded System: Mrs. Deepa Abin, Computer Department, PCCOE Electronics Automotive Systems: P.V.Sontakke , E&TC Department, PCCOE RTOS: Manish Narkhede , E&TC Department, PCCOE', ['assets/images/academics/mtech/activities/act6.webp', 'assets/images/academics/mtech/activities/act7.webp', 'assets/images/academics/mtech/activities/act8.webp']],
    ['System Design Flow Using Zynq (28–29 June 2016)', '1. System Design Flow Using Zynq Two days Workshop on \'\'System Design Flow Using Zynq\'\' was organized on 28th and 29th June 2016. The event was conducted in association with CoreEL Technologies, Pune by resource person Mr. Mayur Deshmukh (Senior Application Engineer, CoreEL Technologies, Pune. ) Coordinated by Mrs. V. K. Harpale.', ['assets/images/academics/mtech/activities/act9.webp']],
    ['Low Power IC Design using HSPICE (26–27 Feb 2016)', '2. Design and simulation of Low power Integrated circuits using HPSICE at Deep Submicron Technology Two days state Level Workshop on \'\'Design and simulation of Low power Integrated circuits using HPSICE at Deep Submicron Technology\'\' was organized under QIP (Quality improvement Program) of SPPU (Savitribai Phule, Pune University), Pune cheduled during 26th and 27th February 2016. Coordinated by Mrs. V.S.Bendre and Mr. U. R. Shirode.', ['assets/images/academics/mtech/activities/act10.webp']],
    ['Exploring Signal Processing Workshops (2015 & 2016)', '3. Exploring Signal Processing One day workshop on \'\'Exploring Signal Processing\'\' was organized on 30th March 2016 for TE and ME Students and all staff members by Mrs. Rajani P.K., Mrs. Swati Jagtap and Mrs. M. H. Murai along with BE and ME Students 4. Exploring Signal Processing Mrs. Rajani P. K, Mrs. Swati Jagtap, and Mrs. Ashwini Shinde along with BE and ME students organized a one day workshop for TE and ME (E&TC) students and all staff members titled \'\'Exploring Signal Processing" on 13th February 2015 in ME(E&TC) Lab under Signal Processing SIG.', ['assets/images/academics/mtech/activities/act11.webp', 'assets/images/academics/mtech/activities/act12.webp', 'assets/images/academics/mtech/activities/act13.webp', 'assets/images/academics/mtech/activities/act14.webp']],
    ['Reconfigurable Computing Workshops (2013 & 2014)', '5. Reconfigurable Computing RC Workshop: 26th to 28th Sept. 2014 A Three Days workshop on \'\'Reconfigurable Computing\'\' was organized under the SIG (VLSI and Embedded Systems) of E&TC Dept. for ME faculty, students and researchers across Pune. Dr. S. U. Bhandari was the speaker. The event was coordinated by Prof. V. K. Harpale and Prof. D. S. Khurge. All first Year PG Students actively participated in the organization of event.', ['assets/images/academics/mtech/activities/act15.webp', 'assets/images/academics/mtech/activities/act16.webp', 'assets/images/academics/mtech/activities/act18.webp', 'assets/images/academics/mtech/activities/act19.webp']],
    ['Mini Project & LaTeX Workshops (2013)', '6. Mini Project Workshop Workshop for ME E&TC Students to aware and guide them in the available resources in the Department in the area of signal processing. It is also to motivate and encourage them to do MiniProject/Project in the field of signal processing using DSP Processor, MATLAB and Simulink. Organized on 24th Sept. 2013. 7. Reconfigurable Computing RC Workshop: 19th to 21st Sept.. 2013 A Three Days workshop on \'\'Reconfigurable Computing\'\' was organized under the SIG (VLSI and Embedded Systems) of E&TC Dept. for ME faculty, students and researchers across Pune . Dr. S. U. Bhandari was the speaker. The event was coordinated by Prof. V. K. Harpale and Prof. V. S. Bendre. All first Year PG Students actively participated in the organization of even. 8. Latex Workshop Latex Workshop: The SIG VLSI and Embedded Systems, has successfully organized Workshop on Latex for the faculty and PG students of E & TC Dept. on 10thOct. 2013. No. of Participants for the workshop was 30 (14 Faculty + 16 PG Students). Dr. J. S. Umale & Dr. S. U. Bhandari conducted the workshop. It was coordinated by Mrs. V. S. Bendre & Mrs. Pavithra S.', ['assets/images/academics/mtech/activities/act17.webp', 'assets/images/academics/mtech/activities/act20.webp']],
    ['VED-QUEST 2014 (11–13 April 2014)', 'A three days event \'\'VED-Quest-Quenching thirst of Embedded and VLSI Technocrat\'\' was organized for the students of M.E.VLSI and Embedded Systems under VLSI and Embedded SIG activity from 11th to 13th April 2014. Eleven participants from other colleges also attended the event along with internal students. The event was convened by Dr. S. U. Bhandari and coordinated by Prof. V.K.Harpale and Prof. A. S. Pawar. Students were provided with industry interface through various sessions organized during these three days as follows: Journey From Project To Product, Mr. Manish Patil. RLARD Changeology: A Transformation To A Win Win Situation., Mrs. Radhi Nair. Memory Design And Optimization Techniques, Mr. Rama Krishna , Xilinx, Hydrabad Embedded System Design Using System-On-A-Programmable-Chip, Mr. Parikshit Godbole , C-DAC,Pune Workshop was also included with various demonstrations such as Demonstration Of \'\'OMAP Soc\'\' Visual TCAD & GENIUS 3D Device Simulator Tools Flow Xilinx System Generator And Chip Scope Pro Tool Flow', ['assets/images/academics/mtech/activities/act21.webp', 'assets/images/academics/mtech/activities/act22.webp']],
];
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/partials/head.php'; ?>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>
<section aria-label="Page Title &amp; Hierarchy" class="page-header-banner">
<div class="container">
<nav class="breadcrumbs-nav" aria-label="Breadcrumb"><a href="index.php"><i class="fa-solid fa-house-chimney"></i> Home</a> <span class="breadcrumb-sep">/</span> <a href="mtech-entc.php">M.Tech E&amp;TC</a> <span class="breadcrumb-sep">/</span> <span class="breadcrumb-current">M.Tech Activities</span></nav>
<h1 class="page-title">M.Tech Activities</h1>
<p class="page-subtitle">STTPs, Conferences, Industrial Visits, Workshops, and Guest Lectures</p>
</div>
</section>
<div class="container">
<div class="internal-page-grid">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
<main class="page-article" id="main-content" tabindex="-1">
<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-calendar-days"></i> Recent Workshops, STTPs &amp; Industrial Visits</h2>
</div>
<?php foreach ($recentActivities as $idx => $act): ?>
  <div class="<?= $idx < count($recentActivities) - 1 ? 'mb-4 pb-4 border-bottom' : '' ?>">
    <h3 class="h5 fw-bold mb-2 text-primary"><?= e($act['title']) ?></h3>
    <p class="small text-secondary mb-3 text-justify"><?= e($act['desc']) ?></p>
    <div class="row <?= count($act['imgs']) === 1 ? 'row-cols-1' : 'row-cols-1 row-cols-md-2' ?> g-3">
      <?php foreach ($act['imgs'] as $im): ?>
        <div class="col">
          <div class="gallery-card" data-lightbox-caption="<?= e($im['cap']) ?>" data-lightbox-src="<?= e($im['src']) ?>">
            <img alt="<?= e($im['cap']) ?>" class="gallery-thumb" decoding="async" loading="lazy" src="<?= e($im['src']) ?>"/>
            <div class="gallery-caption"><?= e($im['cap']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-chalkboard"></i> Seminars, FDPs &amp; Technical Trainings</h2>
</div>
<div class="pccoe-outcome-card">
<?php foreach ($seminarsNoPhoto as $idx => [$title, $desc]): ?>
  <div class="pccoe-outcome-item"><span class="pccoe-outcome-code"><?= e(str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT)) ?></span><div class="pccoe-outcome-body"><strong><?= e($title) ?>:</strong> <?= e($desc) ?></div></div>
<?php endforeach; ?>
</div>
</section>

<section class="content-card">
<div class="content-card-header">
<h2 class="content-card-title"><i class="fa-solid fa-clock-rotate-left"></i> Archive: VEDQuest, Guest Lectures &amp; PG Workshops</h2>
</div>
<?php foreach ($archiveEvents as $idx => [$title, $desc, $imgs]): ?>
  <div class="<?= $idx < count($archiveEvents) - 1 ? 'mb-4 pb-4 border-bottom' : '' ?>">
    <h3 class="h6 fw-bold mb-1 text-primary"><?= e($title) ?></h3>
    <p class="small text-secondary mb-3"><?= e($desc) ?></p>
    <div class="row row-cols-1 row-cols-sm-2 <?= count($imgs) > 2 ? 'row-cols-md-4' : '' ?> g-3">
      <?php foreach ($imgs as $i => $src): ?>
        <div class="col">
          <div class="gallery-card" data-lightbox-caption="<?= e($title . ' (' . ($i + 1) . ')') ?>" data-lightbox-src="<?= e($src) ?>">
            <img alt="<?= e($title) ?>" class="gallery-thumb" decoding="async" loading="lazy" src="<?= e($src) ?>"/>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
</section>
</main>
</div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
