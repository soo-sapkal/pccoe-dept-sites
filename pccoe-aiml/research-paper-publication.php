<?php
$pageTitle = 'Research Publications - AI & ML Department | PCCOE';
$pageDescription = 'Explore 245+ Scopus and 425+ Google Scholar research publications from PCCOE\'s AI & ML faculty. Access faculty profiles, research papers, and academic achievements.';
$pageKeywords = 'research publications, AI ML research, faculty profiles, Scopus publications, Google Scholar, PCCOE research, academic papers, computer science research, NBA accredited, NAAC accredited';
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
        <span class="breadcrumb-current">Research Paper Publication</span>
      </nav>
      <h1 class="page-title">Research Paper Publication</h1>
      <p class="page-subtitle">
        Quality research publications by CSE (AI &amp; ML) faculty across SCIE, Scopus, IEEE, Springer, Elsevier, and Web of Science journals.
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
              <i class="fa-solid fa-file-lines" aria-hidden="true"></i> PUBLICATION
            </h2>
            <span class="content-card-badge">Research Summary</span>
          </div>

          <div class="aiml-gallery-card"
            data-lightbox-src="assets/images/Research/Publications/research-publications.webp"
            data-lightbox-caption="Department of CSE (AI &amp; ML) Research Publications Summary">
            <div class="p-3 bg-white text-center">
              <img src="assets/images/Research/Publications/research-publications.webp"
                alt="Research Publications Statistics" class="img-fluid rounded mx-auto">
            </div>
            <div class="aiml-gallery-caption d-flex justify-content-between align-items-center">
              <span>Research Publications Summary Chart</span>
              <span class="small text-primary"><i class="fa-solid fa-magnifying-glass-plus me-1"></i> Click to enlarge</span>
            </div>
          </div>

          <!-- Preserved commented-out Chart.js script, summary stats, faculty profile links table, and 5 faculty accordion publication lists from source research-publication:
          1. Commented Chart.js bar chart:
             labels: ['Scholar', 'Scopus'], data: [425, 245], Title: 'Quality Publications Count'
             Scopus Publications Count till date: 245+ | Google Scholar Publications Count till date: 425+
             Image: https://aiml.pccoepune.com/assets/images/Research/Publications/publicationstats.png
             Patent image: https://aiml.pccoepune.com/assets/images/Research/Publications/patents.png (Total Patent Count till date: 24+, Total Copyrights Count till date: 12+)

          2. Commented Faculty Scopus & Google Scholar Table (12 rows):
             1. Dr. Anuradha Thakare | Scopus: http://www.scopus.com/authid/detail.uri?authorId=55995624200 | Scholar: https://scholar.google.com/citations?user=sjE0ZZAAAAAJ&hl=en
             2. Dr. Sanjay Talbar | Scopus: https://www.scopus.com/authid/detail.uri?authorId=12800615100 | Scholar: https://scholar.google.co.in/citations?user=reJV8jUAAAAJ&hl=en
             3. Dr. Sonal Gore | Scopus: https://www.scopus.com/authid/detail.uri?authorId=57188586156 | Scholar: https://scholar.google.co.in/citations?&user=Tu0QwBEAAAAJ&hl=en
             4. Prof. Shailaja Pede | Scopus: https://www.scopus.com/authid/detail.uri?authorId=57223099774 | Scholar: https://scholar.google.com/citations?user=1Ks5ulIAAAAJ&hl=en
             5. Prof. Pallavi Dhade | Scopus: https://www.scopus.com/authid/detail.uri?authorId=57700530500 | Scholar: https://scholar.google.com/citations?user=T4Uue_EAAAAJ
             6. Prof. Santwana Gudadhe | Scopus: https://www.scopus.com/authid/detail.uri?authorId=55823545200 | Scholar: https://scholar.google.com/citations?user=j9bRJzAAAAAJ
             7. Dr. Vishal Patil | Scopus: https://www.scopus.com/authid/detail.uri?authorId=57217279808 | Scholar: https://scholar.google.com/citations?user=VN0105EAAAAJ&hl=en&authuser=1
             8. Dr. Sayali Deshmukh | Scopus: https://www.scopus.com/authid/detail.uri?authorId=57208578162 | Scholar: https://scholar.google.com/citations?user=EXNBXHYAAAAJ&hl=en
             9. Mrs. Suvarna Bhatsangave | Scopus: https://www.scopus.com/authid/detail.uri?authorId=57874743600 | Scholar: https://scholar.google.com/citations?user=LJeDnBEAAAAJ&hl=en&authuser=1
             10. Ms. Pranita Chaudhary | Scopus: http://www.scopus.com/authid/detail.uri?authorId=55995624200 | Scholar: https://scholar.google.com/citations?hl=en&user=4v9XJtEAAAAJ
             11. Prof. Pradnya Narkhede | Scopus: http://www.scopus.com/authid/detail.uri?authorId=55995624200 | Scholar: https://scholar.google.com/citations?user=9z7NQZoAAAAJ&hl=en
             12. Prof. Madhuri Pagale | Scopus: # | Scholar: https://scholar.google.co.in/citations?user=MEc2-NkAAAAJ&hl=en&oi=ao

          3. Commented Faculty Publication Accordions:
             === Prof. Dr. Anuradha Thakare ===
             - A Thakare et.al. “Aspect-based sentiment analysis employing linguistics content over social media for Web of Things”, IET Communications 2022. (SCIE and Scopus)
             - A Thakare et.al. “An Intelligent Classification System for Cancer Detection Based on DNA Methylation Using ML and Semantic Knowledge in Healthcare”, Computational Intelligence and Neuroscience 2022 (SCIE and Scopus)
             - A Thakare et.al. "Integrating Multiclass Light Weighted BiLSTM Model for Classifying Negative Emotions", Computational Intelligence and Neuroscience (SCIE and Scopus)
             - A Thakare et.al. "Attention Layer-Based Multidimensional Feature Extraction for Diagnosis of Lung Cancer", BioMed Research International 2022 (SCIE and Scopus)
             - A Thakare et.al. "Deep Learning-Based Real-Time Discriminate Correlation Analysis for Breast Cancer Detection", BioMed Research International 2022 (SCIE and Scopus)
             - A Thakare et.al. "Identification and Classification of Depressed Mental State for End-User over Social Media", Computational Intelligence and Neuroscience 2022 (SCIE and Scopus)
             - A Thakare et.al. "Classification of Bioinformatics EEG Data Signals to Identify Depressed Brain State Using CNN Model", BioMed Research International 2022 (SCIE and Scopus)
             - AFCM-LSMA: New Intelligent Model based on Lévy Slime Mould Algorithm and Adaptive Fuzzy C-means for Identification of COVID-19 Infection from Chest X-ray Images, Advanced Engineering Informatics, 101317 (SCIE and Scopus), Elsevier, Impact Factor 5.6
             - A Thakare et.al. "Application Of Reverse Engineering in the Process of Utilization of Human Brain in Artificial Intelligence" Journal of Optoelectronics Laser 41 (3), 89-93 (WoS)
             - S Gudadhe, A Thakare, "Classification of Intracranial Hemorrhage CT images for Stroke Analysis with Transformed and Image-based GLCM Features", (Scopus)
             - S Gore, P Bhosale, A George, A Mohan, P Joshi, A Thakare, "Multimodal MRI Analysis for Segmentation of Intra-tumoral Regions of High-Grade Glioma Using VNet and WNet Based Deep Models, Computational Intelligence in Data Mining, 89-101 (Scopus)
             - S Nimbolkar, A Thakare, S Mitra, O Biranje, A Sutar, "MetaEfficientNet: A Few-Shot Learning Approach for Lung Disease Classification", Proceeding of International Conference on Computational Science and Applications.(Scopus)
             - R Nemane, A Thakare, S Pillai, N Shiturkar, A Nair, "Comparative Analysis of Intelligent Learning Techniques for Diagnosis of Liver Tumor from CT Images" Advances in Data Computing, Communication and Security, 27-37 (Scopus)
             - A Thakare, S Gore, P Kulkarni, "An Intelligent Approach for Prediction of Life Style Conditions in Adolescent Girls by Analyzing Health Parameters" Handbook of Research on Applied Intelligence for Health and Clinical Informatics (Scopus)
             - H Baheti, A Thakare, Y Bhople, S Darekar, O Dodmani, “Machine Learning Algorithm for Detection And Classification of Tomato Plant Leaf Disease”, 2022 IEEE 7th International conference for Convergence in Technology (I2CT), 1-7 (Scopus)
             - N Mule, A Thakare, A Kadam, "Classification of Diabetic Retinopathy based on Curvelet, Scale Invariant, and Firefly Feature Extraction using CNN and MLP" 2021 IEEE Bombay Section Signature Conference (IBSSC), 1-6 (Scopus)
             - K Shinde, A Thakare, "Deep Hybrid Learning Method for Classification of Fetal Brain Abnormalities" 2021 International Conference on Artificial Intelligence and Machine Vision, (Scopus)
             - K Shinde, A Thakare, "Significance of Dimensionality Reduction Techniques for Fetal Brain MRI Analysis" Available at SSRN 3916302 (Scopus)
             - A Thakare, M Burkule, S Nimbolkar, M Khakifirooz, "Introducing self-sustainable cloud platform for data management and extraction of actionable knowledge for smart healthcare industry: a COVID-19 case study" IET Digital Library (Scopus)
             - Anant Sutar, Anuradha Thakare, Omkar Biranje, Shravani Nimbolkar, Subhradeep Mitra, Computational Analysis of Deep Learning Models for classification of EEG data related to Cognitive Impairment, International Journal of Future Generation Communication and Networking, Web of Science (ESCI).
             - Abhishek Gokhale, Anuradha Thakare, Sayali Babar, Srushti Gawade, Computational models for identifying Indian Medicinal Plants, International Journal of Future Generation Communication and Networking, Web of Science (ESCI).
             - Pranita Garde, Anuradha Thakare, Aishwarya Biradar, Neha Pawar, Web application development for Seizure Detection based on Electroencephalogram signal Classification, International Journal of Future Generation Communication and Networking, Web of Science (ESCI).
             - Sayali Babar, Anuradha Thakre, Srushti Gawade, Abhishek Gokhale Genetic Plant Identifier for Identification of Medicinal Plants, International Journal of Future Generation Communication and Networking, Web of Science (ESCI).
             - Kavita Shinde, Anuradha Thakare, Study And Analysis Of Machine Learning Techniques For Classification Of Fetal Brain Abnormalities, Healthcare 2020, Springer Nature, Scopus Book Chapter. (Scopus)
             - Neha Mule, Anuradha Thakare, Archana Kadam, Comparative Analysis of various Deep Learning algorithms for Medical Image Analysis, Healthcare 2020, Springer Nature, Scopus Book Chapter. (Scopus)
             - Anuradha Thakare, Santawana Gudadhe, Novel GenNB for classification of Clinically Actionable Genetic Mutations in Cancer Patients, Healthcare 2020, Springer Nature, Scopus Book Chapter. (Scopus)
             - Prajakta Joshi, Prajakta Bhosale, Ashwin Mohan, Ashley George, Sonal Gore, Anuradha Thakare, A review of Brain Tumor Detection and Segmentation: Inferences, Key achievement and future roadmap, International Research Journal of Engineering and Technology. (Scopus)
             - Anuradha Thakare, Sonal Gore, An Intelligent Approach for Prediction of LifeStyle Conditions in Adolescent Girls by Analyzing Health Parameters, Taylor and Francis Book Chapter. (Scopus)
             - Data clustering for optimized Information Search with Hybrid Evolutionary Approaches, in Journal of Computational and Theoretical Nanoscience, Scopus Indexed Journal, ISSN- 15461963, SJR-0.22, H-Index – 40. (Scopus)
             - Comparative Analysis of Evolutionary approaches and Computational methods for optimization in Data Clustering, in International Conference on Computational Vision and Bio-Inspired Computing 2018, Publication in Scopus Indexed Springer - Lecture Notes in Computational Science and Engineering. ISSN- 1439-7358, SJR-0.22, H-Index – 26. (Scopus)
             - Probabilistic Particle Swarm Optimization for Classification of EEG Signals to detect seizure Disorder in IEEE International Conference, ICCUBEA 2019. (Scopus)
             - Parallel Palm Print Identification Using Fractional Coefficients of Palm Edge Transformed Images on GPU, Advances in Intelligent Systems and Computing, Springer, Scopus Publication, ISSN: 2194-5357, Pg No. 107-117 (Scopus)
             - ACPSO: Hybridization of ant colony and particle swarm algorithm for optimization in data clustering using multiple objective functions, Communication Technologies (GCCT), 2015 Global Conference on, IEEE Xplore, Pages 854-859(Scopus)
             - An efficient hybrid data clustering method based on Candidate Group Search and Genetic Algorithm, International Conference on Reliability, Infocom Technologies and Optimization (ICRITO), IEEE Xplore2015. (Scopus)
             - An Improved k-means Algorithm with simultaneous optimization of clustering objectives, International Conference on Emerging Research in Computing, Information, Communication and Applications’ - ERCICA-2014. Publication in Elsevier and Elsevier digital library 2014. (Scopus)
             - New Unification Matching Scheme for efficient information retrieval using Genetic, International Conference on Advances in Computing, communications and Informatics (ICACCI-2014) Algorithm, IEEE Xplore (Scopus)
             - A Two-Stage Genetic K-harmonic means method for data clustering, Third International Symposium on Intelligent Informatics (ISI'14) Publication in the prestigious Advances in Intelligent and Soft Computing (Springer) Series. Volume Title: Advances in Intelligent Informatics. (Scopus)
             - Novel Multi Stage Genetic Clustering method for multi-objective optimization in Data Clustering, ICCUBEA 2015, IEEE Xplore. (Scopus)
             - An Improved Matching Functions for Information Retrieval Using Genetic algorithm, ICACCI-2013, IEEE Xplore. Digital Object Identifier: 10.1109/ICACCI.2013.6637271 Publication Year: 2013 , Page(s): 770. (Scopus)
             - Data Clustering Using Particle Swarm Optimization and Bee Algorithm, ICCCNT-2013,IEEEXplore,DigitalObjectIdentifier: 10.1109/ICCCNT.2013.6726828 Publication Year: 2013 , Page(s): 1-5. (Scopus)
             - GA Based Information Retrieval System Using Dimensionality Reduction Techniques, ARTCom- 2013, IEEE Xplore Intelligent Hybrid Approach for Data Clustering.(Scopus)
             - Evolutionary Approach for Clustering and Information Retrieval Published in ICCTD- 2011, Chengdu China. Indexed in ASME Journal. (Scopus)
             - Data clustering for optimized Information Search with Hybrid Evolutionary Approaches, in Journal of Computational and Theoretical Nanoscience, Scopus Indexed Journal, ISSN- 15461963,SJR-0.22, H-Index – 40 (Scopus)
             - Comparative Analysis of Evolutionary approaches and Computational methods for optimization in Data Clustering, in International Conference on Computational Vision and Bio Inspired Computing 2018, , Publication in Scopus Indexed Springer - Lecture Notes in Computational Science and Engineering. ISSN- 1439-7358, SJR-0.22, H-Index – 26. (Scopus)
             - Probabilistic Particle Swarm Optimization for Classification of EEG Signals to detect seizure Disorder in IEEE International Conference, ICCUBEA 2019. (Scopus)
             - Parallel Palm Print Identification Using Fractional Coefficients of Palm Edge Transformed Images on GPU, Advances in Intelligent Systems and Computing, Springer, Scopus Publication, ISSN: 2194-5357, Pg No. 107-117 (Scopus)
             - Data clustering using hybrid swarm intelligence method with multi objective functions, International Journal of Control Theory and Applications, Volume : No.10 (2017) Issue No.:8 (2017), Pages : 177-183, Serials Publication, ISSN- 0974-5572 , Scopus Indexed Journal, Impact Factor- 1.466, SJR-0.104, H-Index – 13 (Scopus)
             - DigiBoard—A Smart Display Notice Board, International Journal of Control Theory and Applications, 9(10), 2016, pp. 1-11, Serials Publication, ISSN- 0974-5572 , Scopus Indexed Journal, Impact Factor- 1.466, SJR-0.104, H-Index – 13 (Scopus)
             - An Automated Medical Support System for detecting human health conditions based on Noval Bicluster Method, International Journal of Control Theory and Applications, 10(8), 2017, pp. 223-228, Serials Publication, ISSN- 0974-5572 , Scopus Indexed Journal, Impact Factor- 1.466, SJR-0.104, H-Index – 13 (Scopus)
             - Intelligent classification of clinically actionable Genetic Mutations based on clinical evidences, ICCUBEA2018, Scopus Indexed IEEE Conference. (Publication by IEEE Xplore in process) (Scopus)
             - System and method for early detection of Mild Cognitive Impairment, ICCUBEA2018, Scopus Indexed IEEE Conference. (Publication by IEEE Xplore in process) (Scopus)
             - Automated System for Farming With Hydroponic Style, ICCUBEA2018, Scopus Indexed IEEE Conference. (Publication by IEEE Xplore in process) (Scopus)
             - Parallel Palm Print Identification Using Fractional Coefficients of Palm Edge Transformed Images on GPU, Book Publication - International Conference on Intelligent Computing and Applications, 2018,Publisher Springer, Singapore (Scopus)
             - Intelligent classification of clinically actionable Genetic Mutations based on clinical evidences, ICCUBEA 2018, IEEE Xplore (Scopus)
             - Obstacle Detection and Avoidance Algorithm for Autonomous Mobile Robot using 2D LiDAR, 2017 International Conference on Computing, Communication, Control and Automation (ICCUBEA) Year: 2017 Publication in IEEE Digital Library, Page s: 1 – 6, ISBN: 978-1-5386-4008-1 (Scopus)
             - Human Skin Colour Detection Algorithm Optimization with CUDA, 2017 International Conference on Computing, Communication, Control and Automation (ICCUBEA) Year: 2017 Publication in IEEE Digital Library, Page s: 1 –6, ISBN: 978-1-5386-4008-1 (Scopus)
             - Lung cancer detection using Genetic approach, Computing Communication Control and automation (ICCUBEA), 2016 International Conference on, Publication in IEEE Digital Library: 23 February 2017, Page s: 1 –5, ISBN: 978-1-5090-3291-4, (Scopus)
             - Design of quick response system for road network in emergency services, Intelligent Systems and Information Management (ICISIM), 2017 1st International Conference on, Pages 332-335, IEEE Xplore (Scopus)
             - Detection of lung cancer stages using image processing and data classification techniques, Convergence in Technology (I2CT), 2017 2nd International Conference for, IEEE Xplore, Pages 402-404 (Scopus)
             - A survey on shortest path algorithm for road network in emergency services, Convergence in Technology (I2CT), 2017 2nd International Conference for, IEEE Xplore, Pages 393- 396 (Scopus)
             - Hybrid Swarm Intelligence Method for Post clustering Content Based Image Retrieval, International Conference on Communication, Computing & Virtualization 2016, Publication by Elsevier (Scopus)

             === Dr. Sonal Gore ===
             - S. Gore, and J. Jagtap, "Radiogenomic analysis: 1p/19q codeletion based subtyping of glioma by analysing advanced biomedical texture descriptors", Journal of King Saud University – Computer and Information Sciences, In Press, September 2021. Elsevier. https://doi.org/10.1016/j.jksuci.2021.08.024
             - S. Gore, and J. Jagtap, "MRI based genomic analysis of glioma using three pathways deep convolutional neural networks for IDH classification", Turkish Journal of Electrical Engineering and Computer Sciences, volume 29(8), pp. 2728-2741, 2021. https://doi.org/10.3906/elk-2104-180
             - Anuradha Thakare, Sonal Gore, Prajakta Kulkarni, An Intelligent Approach for Prediction of Life Style Conditions in Adolescent Girls by Analyzing Health Parameters, Handbook of Research on Applied Intelligence for Health and Clinical Informatics, 17-30, IGI Global
             - Sonal Gore, Jayant Jagtap, IDH-Based Radiogenomic Characterization of Glioma Using Local Ternary Pattern Descriptor Integrated with Radiographic Features and Random Forest Classifier, International Journal of Image and Graphics, Vol. 21 (2021) 2140013 (22 pages) https://doi.org/10.1142/S0219467821400131
             - Gore S., Chougule T., Saini J., Ingalhalikar M., Jagtap J. (2020) Local Binary and Ternary Patterns Based Quantitative Texture Analysis for Assessment of IDH Genotype in Gliomas on Multi-modal MRI. Lecture Notes in Computer Science, vol 12449. Springer, Cham. https://doi.org/10.1007/978-3-030-66843-3_23
             - Sonal Gore, Tanay Chougule, Jayant Jagtap, Jitender Saini, Madhura Ingalhalikar, A Review of Radiomics and Deep Predictive Modeling in Glioma Characterization, Academic Radiology, 2020, ISSN 1076-6332, https://doi.org/10.1016/j.acra.2020.06.016.
             - Akash Akash A. Nitnaware, Sonal Gore. 2020. Brain Tumor Segmentation using UNET deep neural network. Journal of Critical Reviews, 7 (19), 4211-4215. doi:10.31838/jcr.07.19.494
             - Sonal Gore, Urvashi Chadha, Manthan Jetwan, Devika Ranade, Nayana Talreja. 2020. Design and development of recruitment support system for placement drive related activities. Journal of Critical Reviews, 7 (19), 1148-1151. doi:10.31838/jcr.07.19.142
             - Prajakta Joshi, Prajakta Bhosale, Ashwin Mohan, Ashley George, Sonal Gore, Dr Anuradha Thakare, A Review on Brain Tumor Detection and Segmentation: Inferences, Key Achievements and Future Road Map, International Research Journal of Engineering and Technology, Volume: 07 Issue: 05 | May 2020, e-ISSN: 2395-0056, 5820-5826.
             - Prof. Sonal Gore, Urvashi Chadha, Manthan Jetwan, Devika Ranade, Nayana Talreja, Design and development of recruitment support system for placement drive related activities, International Research Journal of Engineering and Technology, Volume 06 Issue 12, Dec 2019, e-ISSN: 2395-0056, 5820-5826.
             - A Ahmad, S Sarkar, A Shah, S Gore, V Santosh, J Saini, M Ingalhalikar, "Predictive and discriminative localization of IDH genotype in high grade gliomas using deep convolutional neural nets," 2019 IEEE 16th International Symposium on Biomedical Imaging (ISBI 2019), 2019, pp. 372-375, doi: 10.1109/ISBI.2019.8759313.
             - Asodekar, Bhagyashri and Gore, Prof. Sonal, Brain Tumor Classification Using Shape Analysis of MRI Images (May 18, 2019). ICCIP 2019, SSRN: https://ssrn.com/abstract=3425335 or http://dx.doi.org/10.2139/ssrn.3425335
             - B. H. Asodekar, S. A. Gore and A. D. Thakare, "Brain Tumor analysis Based on Shape Features of MRI using Machine Learning," 2019 5th ICCUBEA, 2019, pp. 1-5, doi: 10.1109/ICCUBEA47591.2019.9129512.
             - S Joshi, S Gore, (2018), Ishemic Stroke Lesion Segmentation by Analyzing MRI Images Using Dilated and Transposed Convolutions in Convolutional Neural Networks, IEEE ICCUBEA, Pune.
             - S Joshi, S Gore, (2018), Ischemic Stroke Lesion Segmentation by Analyzing MRI Images Using Deep Convolutional Neural Networks, HELIX 8 (5), 3721-3725.
             - Ganesh B Solanke, Sonal Gore , (2017), GPU Accelerated Computing for Human Skin Colour Detection Using YCbCr Colour Model, IEEE ICCUBEA, Pune.
             - K Bhongale, S Gore 2017 , Design of robot navigation monitoring system using image feature analysis and omnidirectional camera images, 2nd I2CT, 405-409.
             - Pooja Patil, Sonal Gore, (2016), Study of Recommendation System for Yoga and Raga for Personalized Health based on Constitution (Prakriti), International Journal of Computer Applications, 136(4), 25-27.
             - Gayatri Chavan, Sonal Gore , (2016), Design of the effective question answering system by performing question analysis using the classifier, International Journal of Computer Applications, 139(14), 1-4.
             - Gayatri Chavan, Sonal Gore, (2016), Two tier approach for automatic retrieval of MRI brain image by feature extraction, International Journal of Computer Applications, 132(14),46-48.

             === Mrs. Shailaja V. Pede ===
             - A Brief Bibliometric Analysis and Visualization of Scopus and WoS databases on Blockchain Technology in Healthcare Domain.
             - Detecting and Tracking Objects in a Live Video Stream
             - Smart lock: A locking system using Bluetooth technology & Camera verification.
             - Detection of an Epidemics through GPS and Clinical Data
             - An Abuse-Free Optimistic Signature Exchange Protocol Using Block Cipher
             - Feature selection for Classification in Medical data mining .
             - A Survey on Farmer’s Need and Feedback Analysis System
             - Traffic Sign Recognition System: A Survey
             - A Comparative Study of Chatbot Implementation Techniques
             - System for Prediction of Human Emotions and Depression level with Recommendation of Suitable Therapy
             - A Survey on Farmer’s Need and Feedback Analysis System

             === Mrs. Pallavi V. Dhade ===
             - Published the paper in Quality SCIE Journal named "Security and communication networks" on the title “Robust Authentication System with Privacy preservation of Biometrics” , publisher Hindawi
             - Accepted the paper on “Chronic kidney disease prediction using different machine learning models” in IEEE conference 10 th IEEE International Conference on Emerging Trends in Engineering & Technology Signal and Information Processing
             - Published the paper on “A Survey on Precision Agriculture: Crop Health Monitoring and Protection ” in International Journal of Engineering Research and Technology (IJERT) , https://www.ijert.org/a-survey-on-precision-agriculture-crop-health-monitoring-and-protection
             - Published the paper on “Artificial Vision for the Visually Impaired” in Journal of Critical Review 2020; 7(15): 3136-3145, DoI: 10.31838/jcr.07.15.429
             - Published the paper on “Technical Proficiency Assessment and Enhancement System” in Journal of Critical Review, 2020, 7(19): 1096-1105, DoI: 10.31838/jcr.07.19.136
             - Published the Quality Web of science paper on “Integrated Multi-Biometric Template Security based On Hybridization of Feature Transformation and Image Transformation” at Global Conference on Artificial Intelligence and Applications (GCAIA 2020) published by Springer as a Book chapter
             - Published the paper on “Smart emergent approach towards Civic and Social services” in International Journal of Disaster Recovery and Business Continuity, 2020, Vol. 11 No . 2 (2020)
             - Published the paper on “Using Convolutional Neural Network to Avoid Redundancy for Big Data at Data Centers” in International Journal of Engineering Research & Technology (IJERT), Volume 09, Issue 07 (July 2020), ISSN (Online) : 2278-0181, DOI http://dx.doi.org/10.17577/IJERTV9IS070169

             === Mrs. Santwana S. Gudadhe ===
             - Gender Aware CNN for Speech Emotion Recognition, Springer Nature, Health Informatics: A Computational Perspective in Healthcare, 978-981-15-9734-3, 494934_1-18, 2021.
             - Novel Machine Learning Approach for Classifying Clinically Actionable Genetic Mutations in Cancer Patients, Springer Nature, Health Informatics: A Computational Perspective in Healthcare, 978-981-15-9734-3, 494934_1-16, 2021.
             - Digi-Board A Smart Display Notice Board, Joint International Conference ICPCIT 2016 and ICICA 2019. IJCTA ISSN: 0974-5572.
             - Parallel Palm Print Identification using Fractional Coefficients of Transformed Edge Images on GPU, Springer Proceedings, Joint International Conference ICPCIT 2016 and ICICA 2018. IJCTA.
             - Hybrid Swarm Intelligence Method for Post Clustering Content Based Image Retrieval, Elsevier, 7th International Conference on Communication, Computing and Virtualization 2016. DOI: 10.1016/j.procs.2017.03.065.
             - Genetic Candidate Group Search Approach for Post Clustering Content based Image Retrieval, IJCA, Dec 2015 DOI: 10.5120/ijca2015907677.
             - Web Based Application of Virtual Trial Room for Sari, International Journal of Engg Technology and Research Nov. 2015. ISSN: 2321-0869.
             - Digi Board-A Smart Notice Board, International Journal of Engg Technology and Research Nov. 2015, ISSN: 2321-0869 .
             - Parallel palm print identification on GPU, International Journal of Advanced Research in Computer and Communication Engineering Vol. 4, Issue 1, January 2015
             - Window ReFS File system: A study, International Journal of Advanced Research in Computer and Communication Engineering Vol. 4, Issue 4, April 2015
             - Fingerprint Matcher System, International Journal of Scientific & Engineering Research, Volume 5, Issue 10, October -2014 ISSN 2229- 5518
             - Palm Print Identification using Fractional Coefficient of Transformed Edge Palm Images with Cosine, Haar and Kekre Transform, IEEE Conference on Information and Communication Technologies, ICT-2013, ISBN: 978-1-4673- 5759-3, Page No. 1232 – 1236.
             - Fractional Coefficients of Transformed Edge Palm Images with Cosine, Kekre, and Slant Wavelet Transforms for Palm Print Identification, Proceedings of IEEE conference on Advances in computing, communication and Informatics ICACCI- 2013.
             - Palm Print Identification using Walsh and Hartley Wavelet Transformed Palm Edge Images with Fractional Coefficients”. Published in International Journal of Computer Engineering Research and Technology (IJERT), ISSN: 2278-0181, Vol. 2 Issue 6, June – 2013.
          -->
        </section>
      </article>
    </div>
  </main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
