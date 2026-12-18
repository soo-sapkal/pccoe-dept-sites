<?php
$pageTitle = 'MCA Research & Development – PCCOE Pune Dept';
$pageDescription = 'Explore research & development at PCCOE Pune\'s MCA department — faculty publications (2018–2025), books, copyrights, patents, Smart City projects, Avishkar, and Data Management SIG.';
$pageKeywords = 'MCA research PCCOE, R&D MCA department, MCA faculty publications, patents copyrights books PCCOE MCA, SIG Data Management';
$ogUrl = 'https://mca.pccoepune.com/research.php';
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
        <span class="breadcrumb-current">Research</span>
      </nav>
      <h1 class="page-title">Research &amp; Development</h1>
      <p class="page-subtitle">Publications, authored books, copyrights, patents, departmental &amp; Smart City projects, and Data Management Special Interest Group.</p>
    </div>
  </section>

  <main class="container py-4" id="main-content">
    <div class="row g-4">
<?php include __DIR__ . '/partials/sidebar.php'; ?>
      <article class="col-lg-9 col-md-8 page-article">

        <!-- Jump Pills Bar -->
        <div class="content-card py-3 px-4 mb-4">
          <div class="d-flex flex-wrap gap-2">
            <a href="#philosophy" class="filter-pill active text-decoration-none"><i class="fa-solid fa-brain me-1"></i> Philosophy</a>
            <a href="#paper-publication" class="filter-pill text-decoration-none"><i class="fa-solid fa-file-lines me-1"></i> Paper Publication</a>
            <a href="#book-publication" class="filter-pill text-decoration-none"><i class="fa-solid fa-book me-1"></i> Book Publication</a>
            <a href="#copyright" class="filter-pill text-decoration-none"><i class="fa-solid fa-copyright me-1"></i> Copyrights</a>
            <a href="#patent" class="filter-pill text-decoration-none"><i class="fa-solid fa-award me-1"></i> Patents</a>
            <a href="#project-head" class="filter-pill text-decoration-none"><i class="fa-solid fa-diagram-project me-1"></i> Project Work</a>
            <a href="#sig" class="filter-pill text-decoration-none"><i class="fa-solid fa-users me-1"></i> SIG</a>
          </div>
        </div>

        <!-- Philosophy -->
        <section class="content-card" id="philosophy">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-brain"></i> Philosophy</h2>
            <span class="content-card-badge">R&amp;D Culture</span>
          </div>
          <p class="lead-paragraph mb-0">The academic is well proven when combined with
                                innovation and research. Students witness research culture in the department. Students
                                are motivated towards innovative ideas and making them realized through their mini
                                projects and major projects. The concept underlying this is that when you dig deep into
                                something, the result will be new discoveries and inventions. We are always in pursuit
                                of the ultimate limits. Research and innovation go hand in hand and it can be a great
                                strength of the Indian economy. We at PCCOE are inculcating the culture of Research and
                                Innovation among students and faculty. Our prime role is to create contacts with the
                                real world and promote research through a range of publications. It enables a congenial
                                environment for technological development and monitors the research activities of the
                                college.The R&D Cell takes upon the responsibility of creating a workplace to attract
                                the best talent and strives continuously in pooling of skills and internal resources,
                                creating strategy, overcoming limitations, and makes the College proud to be amongst the
                                best institutions around the Globe.</p>
        </section>

        <!-- Paper Publication -->
        <section class="content-card" id="paper-publication">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-file-lines"></i> Year Wise Paper Publication</h2>
            <span class="content-card-badge">2018 – 2025</span>
          </div>
          <ul class="nav mca-tabs" id="paperPubTabs" role="tablist">
            <li class="nav-item" role="presentation"><button class="nav-link active" id="pub-2025-tab" data-bs-toggle="tab" data-bs-target="#pub-2025" type="button" role="tab" aria-selected="true">2025 <span class="badge bg-warning text-dark ms-1">5</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2024-tab" data-bs-toggle="tab" data-bs-target="#pub-2024" type="button" role="tab" aria-selected="false">2024 <span class="badge bg-warning text-dark ms-1">8</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2023-tab" data-bs-toggle="tab" data-bs-target="#pub-2023" type="button" role="tab" aria-selected="false">2023 <span class="badge bg-warning text-dark ms-1">7</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2022-tab" data-bs-toggle="tab" data-bs-target="#pub-2022" type="button" role="tab" aria-selected="false">2022 <span class="badge bg-warning text-dark ms-1">3</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2021-tab" data-bs-toggle="tab" data-bs-target="#pub-2021" type="button" role="tab" aria-selected="false">2021 <span class="badge bg-warning text-dark ms-1">8</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2020-tab" data-bs-toggle="tab" data-bs-target="#pub-2020" type="button" role="tab" aria-selected="false">2020 <span class="badge bg-warning text-dark ms-1">5</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2019-tab" data-bs-toggle="tab" data-bs-target="#pub-2019" type="button" role="tab" aria-selected="false">2019 <span class="badge bg-warning text-dark ms-1">8</span></button></li><li class="nav-item" role="presentation"><button class="nav-link" id="pub-2018-tab" data-bs-toggle="tab" data-bs-target="#pub-2018" type="button" role="tab" aria-selected="false">2018 <span class="badge bg-warning text-dark ms-1">8</span></button></li>
          </ul>
          <div class="tab-content" id="paperPubContent">
            <div class="tab-pane fade show active" id="pub-2025" role="tabpanel" aria-labelledby="pub-2025-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Prof. Anjana Arakerimath
                                                    published a paper on “Review and Development of Innopreneurship
                                                    Model to Enhance the University Ecosystem”, International Journal of
                                                    Scientific Research in Engineering and Management (IJSREM), 2024,
                                                    ISSN: 2582-3930.</li><li class="mb-2">Prof. Anjana Arakerimath
                                                    published a paper on “Prediction of Entrepreneurship Spirit and
                                                    Innovation Competency of Post Graduate Students in University”,
                                                    Elsevier SSRN, 2025, SSRN ID: 5103507.</li><li class="mb-2">Prof. Anjana Arakerimath
                                                    published a paper on “Modelling and Fostering Innopreneurship Spirit
                                                    of Students”, International Journal of Environmental Sciences, 2025,
                                                    ISSN: 2229-7359.</li><li class="mb-2">Suchita Nilesh Borkar
                                                    published a paper on “A Review of Advancements and Application of
                                                    the Stock Market in Q-Learning Reward Function Analysis”,
                                                    International Journal of Applied Mathematics, 2025, ISSN: 1314-8060.</li><li class="mb-2">Prof. Bali Shankar Khurana
                                                    published a paper on “CNN-Driven Smart System for Automated Plant
                                                    Disease Detection and Classification”, IEEE Xplore International
                                                    Conference Proceedings, 2025, ISBN: 979-8-3315-4903-9.</li></ul></div><div class="tab-pane fade" id="pub-2024" role="tabpanel" aria-labelledby="pub-2024-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Rajkamal Sangole published
                                                    the paper "Prediction of Selection of Communication Tools and
                                                    Platforms to Support Education 4.0 in India" in Online Learning
                                                    Systems by Taylor and Francis.</li><li class="mb-2">Rajkamal Sangole published
                                                    the paper "A Systematic Literature Review: Effect of Education 4.0
                                                    on Computer Management Students for Studying Different Languages" in
                                                    ANVESHAK-International Journal of Management.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published a paper on “Exploring Recent Advances in Sentiment
                                                    Analysis, Research Methodologies, and Technical Approaches for the
                                                    Study of Bank Nifty Index”, IEEE International Conference
                                                    Proceedings, 2024, Electronic ISSN: 2771-1358, Print on Demand (PoD)
                                                    ISSN: 2771-134X, Electronic ISBN: 979-8-3503-9177-0.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published a paper on “Exploring Investor Sentiment and Nifty 50
                                                    Volatility: A Behavioural Finance Perspective”, IEEE International
                                                    Conference Proceedings, 2024, Electronic ISSN: 2771-1358, Print on
                                                    Demand (PoD) ISSN: 2771-134X, Electronic ISBN: 979-8-3503-9177-0.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published a paper on “Analysis of the Impact of Economic and
                                                    Demographic Factors on Women’s FMCG Perspective and Behavior Using
                                                    Machine Learning Algorithms”, IEEE International Conference
                                                    Proceedings, 2024, Electronic ISSN: 2771-1358, Print on Demand (PoD)
                                                    ISSN: 2771-134X, Electronic ISBN: 979-8-3503-9177-0.</li><li class="mb-2">Suchita Borkar published a
                                                    paper on “Comparative Analysis of Linear Regression, Random Forest
                                                    Regressor and LSTM for Stock Price Prediction”, IEEE International
                                                    Conference Proceedings, 2024, Electronic ISSN: 2771-1358, Print on
                                                    Demand (PoD) ISSN: 2771-134X, Electronic ISBN: 979-8-3503-9177-0.
                                                    <br/>
                                                    Suchita Borkar published a paper on “Reinforcement Learning
                                                    Techniques for Stock Trading: A Survey of Current Research”, Journal
                                                    of Financial Data Science, 2024, ISSN: 2640-3943.</li><li class="mb-2">Prof. Bali Shankar Khurana
                                                    published a paper on “IoT Based Intelligent Parking System for Smart
                                                    Cities”, IEEE International Conference Proceedings, 2024, Electronic
                                                    ISSN: 2771-1358, Print on Demand (PoD) ISSN: 2771-134X, Electronic
                                                    ISBN: 979-8-3503-9177-0.</li><li class="mb-2">Dr. Avinash Chormale
                                                    published a paper on “Clustering-Based Intrusion Detection System
                                                    for High Volume and High Velocity Packet Streams”, IEEE
                                                    International Conference Proceedings, 2024, Electronic ISSN:
                                                    2771-1358, Print on Demand (PoD) ISSN: 2771-134X, Electronic ISBN:
                                                    979-8-3503-9177-0.</li></ul></div><div class="tab-pane fade" id="pub-2023" role="tabpanel" aria-labelledby="pub-2023-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Suchita Borkar published
                                                    the paper "A Systematic Review: Prediction of Students Academic
                                                    Performance Using Machine Learning" in the International Journal of
                                                    All Research Education &amp; Scientific Methods (IJARESM).</li><li class="mb-2">Anand Jain published the
                                                    paper "A Case Study on Use of Blockchain Technology as a Dominant
                                                    Feature to Issue and Verify Documents Required for Admission to
                                                    UG/PG Technical Programs in Maharashtra (India)" in IEEE Xplore
                                                    (2022 IEEE Pune Section International Conference).</li><li class="mb-2">Rajkamal Sangole published
                                                    the paper "Selection of Digital Learning Platforms for Future
                                                    Education 4.0 in India" in IEEE Xplore (2022 IEEE Pune Section
                                                    International Conference).</li><li class="mb-2">Rajkamal Sangole published
                                                    the paper "Education 4.0: Case Study on Selection of Digital
                                                    Learning Platform and Communication Tools for Future Education 4.0
                                                    in India" in IEEE Xplore (2022 IEEE Pune Section International
                                                    Conference).</li><li class="mb-2">Anjana R Arakerimath
                                                    published the paper "Modeling of Innopreneurship Process. A
                                                    Multi-Concept Perspective Education in Universities" in the UGC Care
                                                    journal: International Journal of Management, Technology And
                                                    Engineering.</li><li class="mb-2">Anjana R Arakerimath
                                                    published the paper "Effective Use of Different Phases in Project
                                                    Management Life Cycle and Ecosystem" in the International Journal of
                                                    Latest Engineering and Management Research (IJLEMR).</li><li class="mb-2">Anjana R Arakerimath
                                                    published the paper "Parametric Analysis Of Innopreneurship In
                                                    University System Using Taguchi Method" in the European Chemical
                                                    Bulletin, Scopus Q3 Journal.</li></ul></div><div class="tab-pane fade" id="pub-2022" role="tabpanel" aria-labelledby="pub-2022-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published the paper "A Study on the Changing Role of Internet Of
                                                    Things (IoT) in Businesses and the Various IoT Data Sources Utilized
                                                    to bring Value Addition in Telecom Industry" in the Journal of
                                                    Huazhong University of Science and Technology.</li><li class="mb-2">Prof. Bali Shankar Khurana
                                                    published the paper "Liveness detection in Face Recognition using
                                                    Deep Learning" in the Turkish Journal of Computer and Mathematics
                                                    Education (TURCOMAT).</li><li class="mb-2">Prof. Dipali Railkar
                                                    published the paper "A Comprehensive Literature Review Artificial
                                                    Intelligent Practices in the field of Penetration Testing" in the
                                                    International Journal of Scientific Research in Computer Science,
                                                    Engineering and Information Technology.</li></ul></div><div class="tab-pane fade" id="pub-2021" role="tabpanel" aria-labelledby="pub-2021-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published the paper "Business Intelligence and Analytics: Challenges
                                                    and Opportunities" in the International Journal of Advanced Science
                                                    and Technology.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published the paper "Machine Learning-Based IoT-Enabled Perspective
                                                    Model for Prediction of COVID-19 Test in Early Stage" in the
                                                    International Journal of Advanced Science and Technology.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published the paper "Smart Rain Water Harvesting System (SRWHS)
                                                    Using IoT Enabled Smart Kit for Better Tracking and Management in
                                                    Pune City" in the Allana Management Journal of Research.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published the paper "Augmented Analytics and Modern Business
                                                    Intelligence Adoption to Maximize Business Value" in the Journal of
                                                    University of Shanghai for Science and Technology.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published the paper "Digital Wallet and Mobile Banking Adoption
                                                    Among Rural Bank Customer" in the International Research Journal of
                                                    Business Studies.</li><li class="mb-2">Prof. Suchita Borkar
                                                    published the paper "A Perceptual Study of Data Mining and Machine
                                                    Learning Techniques in Education" in the International Journal of
                                                    All Research Education and Scientific Methods (IJARESM).</li><li class="mb-2">Prof. Suchita Borkar
                                                    published the paper "Study of Stock Market Predictions Using Machine
                                                    Learning" in the International Journal of All Research Education and
                                                    Scientific Methods (IJARESM).</li><li class="mb-2">Dr. Avinash A. Chormale
                                                    published the paper "Development of Cloud based IDS: a security
                                                    enhancement framework using FC-ANN" in the International Journal of
                                                    Physics.</li></ul></div><div class="tab-pane fade" id="pub-2020" role="tabpanel" aria-labelledby="pub-2020-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published paper on “The role of Big data
                                                    in enhancing business value through
                                                    Business Intelligence and Big Data Analytics”, Our Heritage -
                                                    Multidisciplinary UGC Care International
                                                    Indexed and Referred Journal, Vol-68, No. 27 (2020), ISSN: 0474-9030
                                                    SJIF 4.912, Page No. 83-91.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published paper on “How companies are
                                                    effectively using Big Data!”, Our Heritage
                                                    -
                                                    Multidisciplinary UGC Care International Indexed and Referred
                                                    Journal, Vol-68, No. 15 (2020), ISSN:
                                                    0474-9030 SJIF 4.912, Page No. 352-357.</li><li class="mb-2">Prof. Bali S. Khurana
                                                    published paper on " Rooftop Solar Energy
                                                    Start-Ups: Some Issues, Challenges and
                                                    Problems" in Our Heritage journal on 2/2/2020 . (ISSN : 0474-9030,
                                                    Impact Factor : 6.8)</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    presented paper on "Big Data and
                                                    Analytics Use Cases for Banking and Financial
                                                    Services Industry" in Research Review International Journal of
                                                    Multidisciplinary.</li><li class="mb-2">Prof. Poonam Katyare &amp;
                                                    Akshay Karkhile presented paper on
                                                    “Security Aspects in E-Business Applications"
                                                    in
                                                    Research Review International Journal of Multidisciplinary.</li></ul></div><div class="tab-pane fade" id="pub-2019" role="tabpanel" aria-labelledby="pub-2019-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published paper on “Unexpected use of Big
                                                    Data and Analytics in Government and
                                                    Industry Domains”, International Research Journal I4 , Vol.13,
                                                    Issue1, Feb 2019, ISSN No.0975 2757 SJIF
                                                    2018: 6.851. Page No.5-8.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    presented paper on "Big Data and
                                                    Analytics Use Cases for Banking and Financial
                                                    Services Industry" in Research Review International Journal of
                                                    Multidisciplinary.</li><li class="mb-2">Prof. Poonam Katyare &amp;
                                                    Akshay Karkhile presented paper on
                                                    “Security Aspects in E-Business Applications"
                                                    in
                                                    Research Review International Journal of Multidisciplinary.</li><li class="mb-2">Prof Bali S. Khurana
                                                    Presented a Paper titled “Solar Energy
                                                    Start-Up: Some Issues and Challenges with
                                                    reference to Rooftop Solar Business” in National Conference on
                                                    Indian Start-ups: issues, Challenges &amp;
                                                    Opportunities held on 1st &amp; 2nd March, 2019 at IMDR, Pune.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    presented paper on "Unexpected use of Big
                                                    Data and Analytics in Government and
                                                    Industry Domains” in Institute, Industry Integration with Innovative
                                                    Strategies.</li><li class="mb-2">Prof. Sopan Aghav presented
                                                    case study on “A case of growing
                                                    Online Food Delivery sector in
                                                    India-Swiggy”
                                                    in Case Studies in Management (ISBN: 978-81-927423-5-9).</li><li class="mb-2">Prof. Bali S Khurana
                                                    published paper on “IT initiatives in Power
                                                    Distribution Sector” in International
                                                    Journal of Advanced Science and Research (ISSN: 2455-4227)</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    presented paper on “The transformative
                                                    potential benefits of big data in
                                                    government
                                                    and public sector domains” in International Journal of Advanced
                                                    Science and Research (ISSN: 2455-4227)</li></ul></div><div class="tab-pane fade" id="pub-2018" role="tabpanel" aria-labelledby="pub-2018-tab"><ul class="ps-3 mb-0" style="line-height:1.75; color: var(--text-secondary);"><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published paper on “The transformative
                                                    potential benefits of big data in
                                                    government
                                                    and public sector domains” in International Journal of Advanced
                                                    Science and Research, Volume 3; Special
                                                    Issue 1; Mar 2018; ISSN: 2455-4227, Impact Factor: RJIF 5.12, Page
                                                    No. 30-33.</li><li class="mb-2">Mr. Akshay Karkhile from
                                                    SYMCA has participated in 2nd Two Days
                                                    National Conference on “Innovations and
                                                    Developments in Computational &amp; Applied Science” at MIT, Alandi and
                                                    presented his paper on “Security
                                                    Aspects
                                                    of E-Business Applications” on 21/12/2018 and 22/12/2018.</li><li class="mb-2">Prof. Prakash Ukhalkar
                                                    published paper on “Big Data and
                                                    Analytics Use Cases for Banking and Financial
                                                    Services Industry” in RESEARCH REVIEW International Journal of
                                                    Multidisciplinary, NCIDCAS-2018, Dec 2018,
                                                    Special Issue. ISSN: 2455-3085, Page No. 43-45.</li><li class="mb-2">Prof. Bali S. Khurana
                                                    presented paper on ''Research on Detecting
                                                    Faults based on Internet Control
                                                    Message
                                                    Protocol'' in International Journal of Science &amp; Technology.</li><li class="mb-2">Prof. Anjana Arakerimath
                                                    published paper on "Digital Footprint:
                                                    Pros, Cons, and Future" in International
                                                    Journal of Latest Technology in Engineering, Management &amp; Applied
                                                    Science with impact factor of 2.115</li><li class="mb-2">Prof. Poonam Katyare
                                                    published paper on, "The Review on
                                                    Implementation of Circular Stack Data Structure"
                                                    in International Journal of Exploring emerging Trends in Engineering
                                                    (IJEETE), Volume-2.5, Issue: 05, ISSN
                                                    No. 2394-0573</li><li class="mb-2">Mr. Saurbh S. Gadodiya and
                                                    Mr. Amar E. Bhagat of SYMCA presented
                                                    paper on "Review on Prevention and
                                                    Detection of Frauds in Finance Using Data Mining" in National
                                                    Conference UTKARSH-III " Innovative Quest In
                                                    Management and Zest in Information Technology for the Modern Era"
                                                    organized by Dr. D. Y. Patil School of
                                                    MCA, D. Y. Patil Knowledge City, Charholi Bk., Via Lohegaon, Pune</li><li class="mb-2">Prof. Dipali Railkar and
                                                    Prof. Poonam Katyare published research
                                                    paper on: "A Comparative Analysis of
                                                    Computer Literacy in Rural And Urban Schools of Pune Region" in
                                                    International Journal of Innovative
                                                    Research
                                                    in Computer Science &amp; Technology(IJIRCST), Journal Indexing:
                                                    ISSN-2347-5552.</li></ul>
<!-- Preserved Commented Publication: Prof. Anjana Arakerimath and Mr. Pankaj Kumar, MCA(II year), "Vital Role of AI in Education", RAICS-2014 (26-27 Sep 2014). --></div>
          </div>
        </section>

        <!-- Book Publication -->
        <section class="content-card" id="book-publication">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-book-open"></i> Book Publication</h2>
            <span class="content-card-badge">10 Books</span>
          </div>
          <div class="mca-book-grid">
            
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Advanced%20DBMS(Prof.%20Bali%20S.%20Khurana).jpg" data-lightbox-caption="Data warehouse and data mining(Prof. Bali S. Khurana)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Advanced%20DBMS(Prof.%20Bali%20S.%20Khurana).jpg" alt="Data warehouse and data mining(Prof. Bali S. Khurana)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Bali S. Khurana</p>
<p><b>Title of Book </b>:<br/><small> Advanced DBMS </small></p>
<p><b>ISBN No. </b>:<br/> 978-93-90646-59-3</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Bali S. Khurana</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Advanced DBMS </small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-93-90646-59-3</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Data%20warehouse%20and%20data%20mining(Prof.%20Bali%20S.%20Khurana).jpg" data-lightbox-caption="Data warehouse and data mining(Prof. Bali S. Khurana)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Data%20warehouse%20and%20data%20mining(Prof.%20Bali%20S.%20Khurana).jpg" alt="Data warehouse and data mining(Prof. Bali S. Khurana)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Bali S. Khurana</p>
<p><b>Title of Book </b>:<br/><small> Data Warehouse and Data Mining
                                                        </small></p>
<p><b>ISBN No. </b>:<br/> 978-81-947753-6-2</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Bali S. Khurana</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Data Warehouse and Data Mining
                                                        </small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-81-947753-6-2</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Mobile%20Technologies(Prof.%20Rajkamal%20Sangole).jpg" data-lightbox-caption="Mobile Technologies(Prof. Rajkamal Sangole)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Mobile%20Technologies(Prof.%20Rajkamal%20Sangole).jpg" alt="Mobile Technologies(Prof. Rajkamal Sangole)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Rajkamal Sangole</p>
<p><b>Title of Book </b>:<br/><small> Mobile Technologies</small></p>
<p><b>ISBN No. </b>:<br/> 978-81--944620-8-8</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Rajkamal Sangole</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Mobile Technologies</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-81--944620-8-8</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Recent%20Trends%20in%20IT(Prof.%20Bali%20S.%20Khurana).jpg" data-lightbox-caption="Recent Trends in IT(Prof. Bali S. Khurana)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Recent%20Trends%20in%20IT(Prof.%20Bali%20S.%20Khurana).jpg" alt="Recent Trends in IT(Prof. Bali S. Khurana)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Bali S. Khurana</p>
<p><b>Title of Book </b>:<br/><small> Recent Trends in IT</small></p>
<p><b>ISBN No. </b>:<br/> 978-93-906463-2-6</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Bali S. Khurana</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Recent Trends in IT</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-93-906463-2-6</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/fundamentals-of-computer(Prof.%20Anand%20Jain).jpg" data-lightbox-caption="fundamentals-of-computer(Prof. Anand Jain)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/fundamentals-of-computer(Prof.%20Anand%20Jain).jpg" alt="fundamentals-of-computer(Prof. Anand Jain)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Anand Jain</p>
<p><b>Title of Book </b>:<br/><small> Fundamentals of
                                                            Computer</small></p>
<p><b>ISBN No. </b>:<br/> 978-93-5016-457-0</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Anand Jain</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Fundamentals of
                                                            Computer</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-93-5016-457-0</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/business-communication-skills(Prof.%20Anand%20Jain).jpg" data-lightbox-caption="business-communication-skills(Prof. Anand Jain)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/business-communication-skills(Prof.%20Anand%20Jain).jpg" alt="business-communication-skills(Prof. Anand Jain)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Anand Jain</p>
<p><b>Title of Book </b>:<br/><small> Business Communication
                                                            Skills</small></p>
<p><b>ISBN No. </b>:<br/> 978-93-5016-463-1</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Anand Jain</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Business Communication
                                                            Skills</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-93-5016-463-1</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/software-engineering-with-uml(Prof.%20Anand%20Jain).jpg" data-lightbox-caption="software-engineering-with-uml(Prof. Anand Jain)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/software-engineering-with-uml(Prof.%20Anand%20Jain).jpg" alt="software-engineering-with-uml(Prof. Anand Jain)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Anand Jain</p>
<p><b>Title of Book </b>:<br/><small> Software Engineering using
                                                            UML</small></p>
<p><b>ISBN No. </b>:<br/> 978-93-5016-451-8</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Anand Jain</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Software Engineering using
                                                            UML</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-93-5016-451-8</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/mobile-computing(Prof.%20Rajkamal%20Sangole).jpg" data-lightbox-caption="mobile-computing(Prof. Rajkamal Sangole)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/mobile-computing(Prof.%20Rajkamal%20Sangole).jpg" alt="mobile-computing(Prof. Rajkamal Sangole)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Rajkamal Sangole</p>
<p><b>Title of Book </b>:<br/><small> Mobile Computing</small></p>
<p><b>ISBN No. </b>:<br/> 978-81-944620-8-8</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Rajkamal Sangole</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Mobile Computing</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-81-944620-8-8</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/web-technology(Prof.%20Rajkaml%20Sangole).jpg" data-lightbox-caption="web-technology(Prof. Rajkaml Sangole)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/web-technology(Prof.%20Rajkaml%20Sangole).jpg" alt="web-technology(Prof. Rajkaml Sangole)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Rajkamal Sangole</p>
<p><b>Title of Book </b>:<br/><small> Web Technology</small></p>
<p><b>ISBN No. </b>:<br/> 978-81-945104-2-0</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Rajkamal Sangole</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Web Technology</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-81-945104-2-0</div>
            </div>
          </div>
          <div class="mca-book-card">
            <div class="mca-book-cover" data-lightbox-src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/programming-with-dot-net(Prof.%20Anand%20Jain).jpg" data-lightbox-caption="programming-with-dot-net(Prof. Anand Jain)">
              <img src="https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/programming-with-dot-net(Prof.%20Anand%20Jain).jpg" alt="programming-with-dot-net(Prof. Anand Jain)" loading="lazy">
            </div>
            <div class="mca-book-body">
              <div class="mb-1"><p><b>Name of Faculty </b>:<br/> Prof. Anand Jain</p>
<p><b>Title of Book </b>:<br/><small> Programming with Dot
                                                            Net</small></p>
<p><b>ISBN No. </b>:<br/> 978-93-5016-370-2</p></div><div class="mb-1"><b>Name of Faculty </b>:<br/> Prof. Anand Jain</div><div class="mb-1"><b>Title of Book </b>:<br/><small> Programming with Dot
                                                            Net</small></div><div class="mb-1"><b>ISBN No. </b>:<br/> 978-93-5016-370-2</div>
            </div>
          </div>
          </div>
          <!-- Preserved Commented Book Card from source Research:
          Prof. Rajkamal Sangole | Web Frameworks | ISBN: 978-81-947753-8-6 | https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Web%20Frameworks(Prof.%20Rajkamal%20Sangole).jpg
          -->
        </section>

        <!-- Copyrights -->
        <section class="content-card" id="copyright">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-copyright"></i> Copyrights</h2>
            <span class="content-card-badge">3 Filed</span>
          </div>
          <ul class="spec-list mb-0">
            <li class="spec-item"><i class="fa-solid fa-copyright text-primary"></i><span>Prof. Anand Jain filed a copyright on "Form Validation using HTML and JavaScript" in
                                2023.</span></li><li class="spec-item"><i class="fa-solid fa-copyright text-primary"></i><span>Prof. Suchita Borkar filed a copyright on "Permutation and Combination" in 2020.</span></li><li class="spec-item"><i class="fa-solid fa-copyright text-primary"></i><span>Prof. Poonam Katyare filed a copyright on “Applications of an
                                Array Data Structure” in May 2020.</span></li>
          </ul>
        </section>

        <!-- Patents -->
        <section class="content-card" id="patent">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-certificate"></i> Patents</h2>
            <span class="content-card-badge">6 Patents</span>
          </div>
          <div class="mca-table-toolbar">
            <div class="input-group mca-table-search">
              <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
              <input type="search" class="form-control" placeholder="Filter patents by inventor or title..."
                aria-label="Filter Patents"
                data-table-filter="#patentTable" data-table-count="#patentCount" data-table-empty="#patentEmpty">
            </div>
            <span class="table-count-pill" id="patentCount">Showing 6 of 6</span>
          </div>
          <div class="bos-table-wrap">
            <table class="bos-table" id="patentTable">
              <thead>
                <tr>
                  <th style="width:75px; text-align:center;">Sr. No.</th>
                  <th>Name of Inventor</th>
                  <th>Patent Title</th>
                </tr>
              </thead>
              <tbody><tr><td class="text-center fw-bold">1</td><td>Prof. Anjana Arakerimath</td><td>AI-powered Cardiac Health Monitoring Device</td></tr><tr><td class="text-center fw-bold">2</td><td>Prof. Prakash Ukhalkar</td><td>Stock Market Analysis Device</td></tr><tr><td class="text-center fw-bold">3</td><td>Prof. Prakash Ukhalkar</td><td>Advanced Nanotechnology-Based Drug Delivery Apparatus</td></tr><tr><td class="text-center fw-bold">4</td><td>Prof. Prakash Ukhalkar</td><td>The Vibrational Ear Cleaning Device With Ayurvedic Herb</td></tr><tr><td class="text-center fw-bold">5</td><td>Prof. Prakash Ukhalkar</td><td>System and Method For Marking Layout Coordinates On A Geographic Area</td></tr><tr><td class="text-center fw-bold">6</td><td>Prof. Prakash Ukhalkar</td><td>Layout Marking Vehicle</td></tr></tbody>
            </table>
          </div>
          <div id="patentEmpty" class="alert alert-warning mt-3 mb-0 small" style="display:none;">No matching patent records found.</div>
        </section>

        <!-- Project Work At Department -->
        <section class="content-card" id="project-head">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-diagram-project"></i> Project Work At Department</h2>
            <span class="content-card-badge">In-House, Avishkar &amp; Smart City</span>
          </div>

          <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">
            Software Project Development (Developed by Department)
          </h3>
          <div class="mca-table-toolbar">
            <div class="input-group mca-table-search">
              <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
              <input type="search" class="form-control" placeholder="Filter software projects..."
                aria-label="Filter Software Projects"
                data-table-filter="#swProjectTable" data-table-count="#swCount" data-table-empty="#swEmpty">
            </div>
            <span class="table-count-pill" id="swCount">Showing 10 of 10</span>
          </div>
          <div class="bos-table-wrap mb-4">
            <table class="bos-table" id="swProjectTable">
              <thead>
                <tr>
                  <th style="width:75px; text-align:center;">Sr. No.</th>
                  <th>Title of Project</th>
                  <th>Faculty Coordinator</th>
                </tr>
              </thead>
              <tbody><tr><td class="text-center fw-bold">1</td><td>Design and Development of the website for Fabrication Management
                                                    System</td><td>Prof. Suchita Borkar</td></tr><tr><td class="text-center fw-bold">2</td><td>Raw Material Management System</td><td>Prof. Anjana R. A</td></tr><tr><td class="text-center fw-bold">3</td><td>PCCoE Insperia App</td><td>Prof. Rajkamal Sangole</td></tr><tr><td class="text-center fw-bold">4</td><td>Result Analysis Tool</td><td>Prof. Anjana Arakerimath</td></tr><tr><td class="text-center fw-bold">5</td><td>Salary Management System</td><td>Prof. Anjana R.A</td></tr><tr><td class="text-center fw-bold">6</td><td>Portal for Sharing Study Material</td><td>Prof. Anjana Arakerimath</td></tr><tr><td class="text-center fw-bold">7</td><td>Online exam Tool</td><td>Prof. Anand Jain</td></tr><tr><td class="text-center fw-bold">8</td><td>Equipment Management System</td><td>Prof. Poonam Katyare and Prof. Suchita Borkar</td></tr><tr><td class="text-center fw-bold">9</td><td>Circular Management System</td><td>Prof. Bali Shankar Khurana</td></tr><tr><td class="text-center fw-bold">10</td><td>Designing a Framework for Analyzing the Research Publications Data
                                                    of Academic Staff</td><td>Prof. Bali Shankar Khurana</td></tr></tbody>
            </table>
          </div>
          <div id="swEmpty" class="alert alert-warning mb-4 small" style="display:none;">No matching software projects found.</div>
          <!-- Preserved Commented Columns from source Research: Name of Students Associated, Industry/Organization, Status (Mandar Phadke/Pride AluFab, Harshvardhan Joshi Tejas/Softbiszol, Allan M., Nivrutti B., Manjusha Viraj Akshay/Virdahsk, Amey Taksale, Lalit Sonawane, Yash Patekar). -->

          <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">
            List of Projects Selected for Zonal Level and University Level in Avishkar State Level Project Competition
          </h3>
          <div class="bos-table-wrap mb-4">
            <table class="bos-table" id="avishkarTable">
              <thead>
                <tr>
                  <th style="width:75px; text-align:center;">Sr. No.</th>
                  <th>Name of Students</th>
                  <th>Title of Project</th>
                  <th style="width:90px;">Year</th>
                </tr>
              </thead>
              <tbody><tr><td class="text-center fw-bold">1</td><td>Amaan Mulla (SYMCA)</td><td>AI Enabled Automated Admissions System</td><td><span class="mca-year-badge">2023</span></td></tr><tr><td class="text-center fw-bold">2</td><td>Pratik Naik & Nitish Kumar Roy (TYMCA)</td><td>Web Portal for Earn and Learn Scheme</td><td><span class="mca-year-badge">2019</span></td></tr><tr><td class="text-center fw-bold">3</td><td>Rajkiran Nadar (SYMCA)</td><td>Web Coding System</td><td><span class="mca-year-badge">2018</span></td></tr><tr><td class="text-center fw-bold">4</td><td>Sumeet Karpe</td><td>DigiPanchayat</td><td><span class="mca-year-badge">2017</span></td></tr></tbody>
            </table>
          </div>

          <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">
            Smart City Projects (12 Projects)
          </h3>
          <div class="row g-3 mb-4">
            
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Gift Life Saving Medicines</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Anjana R. Arakerimath<br><strong>Students :</strong><br>a) Ankeeta Zore<br>b) Anjali Jagtap<br>c) Shivani<br><strong>Focus Area:</strong><br>Health & Hygiene</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Bus Pass Management System</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Bali S. Khurana<br><strong>Students :</strong><br>a) Rachana Kumar<br>b) Nikita Tajane<br><strong>Focus Area:</strong><br>Transport & Mobility</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Water Absorbing Roads</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Prashant B. Kulkarni<br><strong>Students :</strong><br>a) Dinesh Chormale<br>b) Suraj Ganage<br><strong>Focus Area:</strong><br>Transport & Mobility</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Health Record Dashboard and Reminder System
                                                    for Women</div>
              <div class="outcome-desc small" style="line-height: 1.55;">Health Record Dashboard and Reminder System<br>for Women<br><strong>Faculty Coordinator :</strong><br>Prof. Anand Jain<br><strong>Students :</strong><br>a) Pratiksha Hajarge<br>b) Ruchita Nevgire<br>c) Prachi Kedar<br><strong>Focus Area:</strong><br>Health & Hygiene</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Smart Traffic Signal</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Sopan S. Aghav<br><strong>Students :</strong><br>a) Shudhanshu<br>b) Ashish<br>c) Mayuri<br><strong>Focus Area:</strong><br>Transport & Mobility</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Automatic Generation of Health Record
                                                    Of PCMC School Children</div>
              <div class="outcome-desc small" style="line-height: 1.55;">Automatic Generation of Health Record<br>Of PCMC School Children<br><strong>Faculty Coordinator :</strong><br>Prof. Dipali Railkar<br><strong>Students :</strong><br>a) Vivek Sharma<br>b) Ankit Jaiswal<br>c) Jayesh Yadav<br><strong>Focus Area:</strong><br>Health & Hygiene</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Traffic Light (LED)</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Poonam P. Katyare<br><strong>Students :</strong><br>a) Dinesh Chormale<br>b) Suraj Ganage<br><strong>Focus Area:</strong><br>Transport & Mobility</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Food Management System (Hunger Investment)</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Suchita N. Borkar<br><strong>Students :</strong><br>a) Ninad Pujary<br>b) Utkarsh<br>c) Aniket<br><strong>Focus Area:</strong><br>Waste Management</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Map Based Information on Various Aspects of PCMC</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Rajkamal C. Sangole<br><strong>Students :</strong><br>a) Yogita<br>b) Ragini<br>c) Sayali<br><strong>Focus Area:</strong><br>Transport & Mobility</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Electricity Production from Organic and Waste
                                                    Management</div>
              <div class="outcome-desc small" style="line-height: 1.55;">Electricity Production from Organic and Waste<br>Management<br><strong>Faculty Coordinator :</strong><br>Prof. Rajkamal C. Sangole<br><strong>Students :</strong><br>a) Abhishek Bidkar<br>b) Ashlesh Ghore<br>c) Akash Sarode<br><strong>Focus Area:</strong><br>Waste Management</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Smart Garbage Bin</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Prakash K. Ukhalkar<br><strong>Students :</strong><br>a) Vivek Sharma<br>b) Ninad Pujary<br>c) Prabhat<br><strong>Focus Area:</strong><br>Waste Management</div>
            </div>
          </div>
          <div class="col-md-6 col-xl-4">
            <div class="outcome-card h-100">
              <div class="outcome-tag mb-2"><i class="fa-solid fa-lightbulb me-1"></i> Geo Tag System</div>
              <div class="outcome-desc small" style="line-height: 1.55;"><strong>Faculty Coordinator :</strong><br>Prof. Suchita Borkar<br><strong>Students :</strong><br>a) Viren<br>b) Sahil<br><strong>Focus Area:</strong><br>Transport & Mobility</div>
            </div>
          </div>
          </div>

          <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--pccoe-navy-darkest);">
            Coursera Project Network
          </h3>
          <p class="small text-secondary mb-2">Prof. Prakash Ukhalkar has successfully completed the following projects on Coursera Project Networks:</p>
          <ul class="spec-list mb-0">
            <li class="spec-item"><i class="fa-solid fa-certificate text-warning"></i><span>COVID19 Data Analysis Using Python on June 01, 2020</span></li><li class="spec-item"><i class="fa-solid fa-certificate text-warning"></i><span>Build Data Analysis tools using R and DPLYR on June 02, 2020</span></li><li class="spec-item"><i class="fa-solid fa-certificate text-warning"></i><span>Predicting House Prices with Regression using TensorFlow on June 04, 2020</span></li><li class="spec-item"><i class="fa-solid fa-certificate text-warning"></i><span>Predict Future Product Prices Using Facebook Prophet on June 06, 2020</span></li>
          </ul>
        </section>

        <!-- Special Interest Groups (SIG) -->
        <section class="content-card" id="sig">
          <div class="content-card-header">
            <h2 class="content-card-title"><i class="fa-solid fa-users"></i> Special Interest Groups (Data Management)</h2>
            <span class="content-card-badge">SIG</span>
          </div>
          <p class="lead-paragraph">
            Forming a Special Interest Group (SIG) for 'Data Management' is a great way to encourage faculty and students participation for creativity and learning.
          </p>
          <!-- Preserved Commented Coordinator: Dr. Avinash Chormale, SIG Coordinator -->

          <h3 class="h6 fw-bold text-uppercase mb-2" style="color: var(--pccoe-navy-darkest);">Philosophy</h3>
          <p class="text-secondary mb-4" style="line-height: 1.75; text-align: justify;">
            The Data Management Special Interest Group is founded on the belief that data is a vital asset in the modern world, driving decision-making, innovation and research across all fields. Our philosophy is to cultivate an environment where students and faculty can collaborate, share knowledge and advance the understanding and application of data management principles and technologies. Our goal is to successfully bridge the gap between theoretical understanding and real-world application while encouraging a collaborative, rigorous and curious community.
          </p>

          <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">SIG Committee</h3>
          <div class="bos-table-wrap mb-4">
            <table class="bos-table" id="sigCommitteeTable">
              <thead>
                <tr>
                  <th style="width:75px; text-align:center;">Sr No.</th>
                  <th>SIG Committee</th>
                  <th>Name of Faculty</th>
                </tr>
              </thead>
              <tbody><tr><td class="text-center fw-bold">1</td><td>Convener</td><td>Dr. Avinash Chormale</td></tr><tr><td class="text-center fw-bold">2</td><td>Secretary</td><td>Dr. Ashvini Ladekar</td></tr><tr><td class="text-center fw-bold">3</td><td>Convener</td><td>Prof. Anjana Arakerimath</td></tr><tr><td class="text-center fw-bold">4</td><td>Member</td><td>Prof. Bali Khurana</td></tr><tr><td class="text-center fw-bold">5</td><td>Member</td><td>Prof. Suchita Borkar</td></tr><tr><td class="text-center fw-bold">6</td><td>Member</td><td>Prof. Anand Jain</td></tr><tr><td class="text-center fw-bold">7</td><td>Member</td><td>Prof. Rajkamal Sangole</td></tr><tr><td class="text-center fw-bold">8</td><td>Member</td><td>Prof. Prakash Ukhalkar</td></tr></tbody>
            </table>
          </div>

          <div class="row g-4">
            <div class="col-lg-6">
              <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">Objectives</h3>
              <div class="d-flex flex-column gap-3 small text-secondary" style="line-height:1.6;">
                <div><strong>1. To Promote Research and Innovation:</strong><ul class="mb-0 mt-1"><li>Encourage a cooperative atmosphere where participants can engage in innovative data management studies.</li><li>Encourage interdisciplinary research by collaborating with other SIGs, departments and external organizations.</li></ul></div>
                <div><strong>2. To Enhance Learning and Skills Development:</strong><ul class="mb-0 mt-1"><li>Organize workshops, seminars and guest lectures on various topics related to data management, including data analytics, data warehousing, big data technologies and data governance.</li><li>Provide hands-on training sessions and tutorials on popular data management tools and technologies such as SQL, NoSQL databases, Hadoop, Spark and data visualization tools.</li></ul></div>
                <div><strong>3. To Support Academic and Industry Projects:</strong><ul class="mb-0 mt-1"><li>Facilitate the development of academic projects that apply data management techniques to solve real-world problems.</li><li>Partner with industry to provide students with opportunities to work on live projects, internships and case studies.</li></ul></div>
                <div><strong>4. To Encourage Knowledge Sharing and Networking:</strong><ul class="mb-0 mt-1"><li>Create a platform for members to share their research findings, project experiences and industry insights through regular meetups, presentations and discussion forums.</li><li>Build a network of professionals, alumni and experts in the field of data management to provide mentorship and career guidance to members.</li></ul></div>
                <div><strong>5. To Publish and Spread Knowledge:</strong><ul class="mb-0 mt-1"><li>Encourage members to publish their research in reputed journals, conferences and SIG publications.</li><li>Develop and maintain an online repository of resources, research papers, project reports and presentations accessible to all members.</li></ul></div>
                <div><strong>6. To Stay Updated with Emerging Trends and Technologies:</strong><ul class="mb-0 mt-1"><li>Regularly update the SIG curriculum and activities to reflect the latest trends and advancements in data management.</li><li>Promote continuous learning by subscribing to relevant journals, attending conferences and participating in online courses and webinars.</li></ul></div>
              </div>
            </div>
            <div class="col-lg-6">
              <h3 class="h6 fw-bold text-uppercase mb-3" style="color: var(--pccoe-navy-darkest);">Activities and Initiatives</h3>
              <div class="d-flex flex-column gap-3 small text-secondary" style="line-height:1.6;">
                <div><strong>1. Research Groups:</strong><ul class="mb-0 mt-1"><li>Form small research groups focused on specific areas within data management such as data mining, data security, data analytics and data ethics.</li></ul></div>
                <div><strong>2. Annual Data Management Symposium:</strong><ul class="mb-0 mt-1"><li>Host an annual symposium where members can present their research, participate in panel discussions and network with industry experts.</li></ul></div>
                <div><strong>3. Hackathons and Competitions:</strong><ul class="mb-0 mt-1"><li>Organize hackathons, coding competitions and data challenges to encourage practical problem-solving skills and innovation.</li></ul></div>
                <div><strong>4. Collaborative Projects:</strong><ul class="mb-0 mt-1"><li>Work on collaborative projects with other academic institutions, industry partners and research organizations to tackle complex data management problems.</li></ul></div>
                <div><strong>5. Mentorship Programs:</strong><ul class="mb-0 mt-1"><li>Establish a mentorship program where experienced members and alumni can guide new members in their research and career development.</li></ul></div>
              </div>
            </div>
          </div>
        </section>

      </article>
    </div>
  </main>


<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
