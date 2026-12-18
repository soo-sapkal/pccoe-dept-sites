# Pagewise Resources Inventory — PCCOE Department of MCA Portal

> Resource manifest covering all **34 PHP pages** (`index.php` plus departmental, academic archive, and legacy subpages) and **5 shared PHP partials** in `d:/INTERNSHIP/pccoe-dept-sites/pccoe-mca/`.
>
> Page media and PDFs resolve locally under `assets/images/` and `assets/pdf/` (excluded from Git via `.gitignore`, while `assets/css/` and `assets/js/` remain tracked) with zero dependencies on Computer Engineering or AIML servers.

## Global Typography, Frameworks & Icon Libraries (Included via `partials/head.php` & `partials/footer.php`)
- **Bootstrap 5.3.3 CSS & JS Bundle:** `https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css`, `https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js`
- **Font Awesome 6.5.1 Icons:** `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css`
- **Google Fonts (`Outfit` & `Plus Jakarta Sans`):** `https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap`
- **Favicon:** `https://mca.pccoepune.com/assets/img/favicon.png`
- **Analytics:** Google Tag Manager (`https://www.googletagmanager.com/gtag/js?id=G-NCCK4V72EF`)
- **Local Stylesheet & Scripts:** `assets/css/style.css` (8,593 lines), `assets/js/main.js` (753 lines)

## Shared Partial: Document Head, Meta Tags, Fonts, CSS & Analytics
**File:** `partials/head.php`

*No page-specific external images, PDFs, or embeds beyond shared partials & global icons.*

---

## Shared Partial: Header, Top Utility Bar, Brand Strip & Navbar
**File:** `partials/header.php`

### Images & Visual Media (2 unique)
- `https://mca.pccoepune.com/assets/img/pccoe-logo-new.png` — *PCCOE LOGO*
- `https://mca.pccoepune.com/assets/img/pcet-trust-logo-new.png` — *PCET TRUST LOGO*

### External & Email Links (13 unique)
- `mailto:pccoeadmin@gmail.com` — pccoeadmin@gmail.com
- `https://www.facebook.com/pages/PCCOE/725095680876531` — https://www.facebook.com/pages/PCCOE/725095680876531
- `https://www.linkedin.com/company/pccoe-pune?trk=biz-companies-cym` — https://www.linkedin.com/company/pccoe-pune?trk=biz-companies-cym
- `https://twitter.com/pccoe_pune` — https://twitter.com/pccoe_pune
- `https://www.instagram.com/pccoepune/` — https://www.instagram.com/pccoepune/
- `https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA` — https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA
- `https://forms.zohopublic.in/dmteampcco1/form/PCETForm/formperma/tYvqjs2MVyQV3phz1vyaomCABN2zsmOV12BKDcKD3ck` — Admission Enquiry
- `http://www.pccoepune.com/nirf.php` — NIRF
- `http://sig.pccoepune.com/` — SIG
- `http://www.pccoepune.com/AlmaConnect.php` — Alumni
- `http://www.pccoepune.com/scholarship-details.php` — Scholarships
- `http://www.pccoepune.com/` — http://www.pccoepune.com/
- `http://pcet.org.in/` — http://pcet.org.in/

### Icon Classes Used (21)
`fa-angle-right, fa-award, fa-bars, fa-bolt, fa-brands, fa-building-columns, fa-check-double, fa-chevron-down, fa-circle-half-stroke, fa-envelope, fa-facebook-f, fa-house-chimney, fa-instagram, fa-linkedin-in, fa-phone-volume, fa-solid, fa-star, fa-university, fa-x-twitter, fa-xmark, fa-youtube`

### Preserved Commented-Out Source Blocks & URLs (2 HTML comment block(s))
- Preserved commented source blocks with historical cards/tables/notes inline in HTML comments.

---

## Shared Partial: Spotlight Highlights Ticker
**File:** `partials/spotlight.php`

### PDFs & Downloadable Circulars (1 unique)
- `https://mca.pccoepune.com/assets/pdf/List-of-MCA-Toppers-24-25.PDF` — Congratulations to FYMCA and SYMCA MCA TOPPERS (2024-25) →

### External & Email Links (1 unique)
- `https://mca.pccoepune.com/assets/img/Topper_Card.jpg` — Congratulations to PCCOE MCA TOPPERS →

### Icon Classes Used (2)
`fa-bullhorn, fa-solid`

### Preserved Commented-Out Source Blocks & URLs (1 HTML comment block(s))
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/Commencement%20of%20Academic%20Session%20of%20MCA%20A.Y.2024-25.pdf`

---

## Shared Partial: Full-Sitemap Accordion, Important Links & Announcements Sidebar
**File:** `partials/sidebar.php`

### PDFs & Downloadable Circulars (4 unique)
- `https://mca.pccoepune.com/assets/pdf/academics-download/MCA-R%26R%202023.pdf` — MCA Rules & Regulations (2023-24)
- `https://mca.pccoepune.com/assets/pdf/academics-download/MCA_RR_2024_V2_29_July_2024.pdf` — MCA Rules & Regulations (2024-25)
- `https://mca.pccoepune.com/assets/pdf/MCA%20Brochure%202023-24.pdf` — Department Brochure (2023-24)
- `https://mca.pccoepune.com/assets/pdf/List-of-MCA-Toppers-24-25.PDF` — Congratulations to FYMCA and SYMCA MCA TOPPERS (2024-25)

### External & Email Links (4 unique)
- `https://mca.pccoepune.com/infrastructure.php` — Infrastructure
- `https://mca.pccoepune.com/assets/img/timetable/FYMCA-Time-Table.jpeg` — Time Table for 2025-2026
- `http://www.pccoepune.com/direct-downloads.php` — Downloads
- `https://mca.pccoepune.com/newsandmedia.php` — News and Media

### Icon Classes Used (23)
`fa-angle-right, fa-arrow-up-right-from-square, fa-bell, fa-book-open, fa-briefcase, fa-building-columns, fa-calendar-days, fa-chevron-down, fa-clock, fa-compass, fa-download, fa-envelope, fa-file-pdf, fa-file-signature, fa-flask, fa-headset, fa-house-chimney, fa-link, fa-newspaper, fa-phone, fa-regular, fa-solid, fa-user-graduate`

### Preserved Commented-Out Source Blocks & URLs (2 HTML comment block(s))
- *Commented URL:* `https://www.pceterp.in`
- *Commented URL:* `https://learner.pceterp.in`
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%85%E0%A4%B2%E0%A5%8D%E0%A4%AA%E0%A4%B8%E0%A4%82%E0%A4%96%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%95%20%E0%A4%B6%E0%A4%BF%E0%A4%B7%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A5%83%E0%A4%A4%E0%A5%8D%E0%A4%A4%E0%A5%80%E0%A4%B8%E0%A4%BE%E0%A4%A0%E0%A5%80%20-%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.PDF`
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%B0%E0%A4%BE%E0%A4%9C%E0%A4%B0%E0%A5%8D%E0%A4%B7%E0%A5%80%20%E0%A4%9B%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%AA%E0%A4%A4%E0%A5%80%20%E0%A4%B6%E0%A4%BE%E0%A4%B9%E0%A5%82%20%E0%A4%AE%E0%A4%B9%E0%A4%BE%E0%A4%B0%E0%A4%BE%E0%A4%9C%20%E0%A4%B6%E0%A4%BF%E0%A4%95%E0%A5%8D%E0%A4%B7%E0%A4%A3%20%E0%A4%B6%E0%A5%81%E0%A4%B2%E0%A5%8D%E0%A4%95%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%A4%E0%A4%BF%E0%A4%AA%E0%A5%82%E0%A4%B0%E0%A5%8D%E0%A4%A4%E0%A5%80%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A4%BE%20(EBC)%20-%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf`
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/scholarship/2021/%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20-%E0%A4%85%E0%A4%A8%E0%A5%81%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%BF%E0%A4%A4%20%E0%A4%9C%E0%A4%AE%E0%A4%BE%E0%A4%A4%E0%A5%80%20%E0%A4%8F%E0%A4%B8%E0%A4%9F%E0%A5%80%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%95%E0%A4%B0%E0%A4%BF%E0%A4%A4%E0%A4%BE%20%E0%A4%AA%E0%A4%82%E0%A4%A1%E0%A4%BF%E0%A4%A4%20%E0%A4%A6%E0%A5%80%E0%A4%A8%E0%A4%A6%E0%A4%AF%E0%A4%BE%E0%A4%B3%20%E0%A4%89%E0%A4%AA%E0%A4%BE%E0%A4%A7%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%AF%20%E0%A4%B8%E0%A5%8D%E0%A4%B5%E0%A4%AF%E0%A4%82%E0%A4%AE%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A4%BE.pdf`
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%B8%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%A7%E0%A4%BE%E0%A4%B0%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A5%87%E0%A4%AC%E0%A4%BE%E0%A4%AC%E0%A4%A4%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.PDF`
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%B6%E0%A4%BF%E0%A4%B7%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A5%83%E0%A4%A4%E0%A5%8D%E0%A4%A4%E0%A5%80%20%E0%A4%AE%E0%A4%BF%E0%A4%B3%E0%A4%A3%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%95%E0%A4%B0%E0%A4%BF%E0%A4%A4%E0%A4%BE%20%E0%A4%A8%E0%A4%BF%E0%A4%B5%E0%A4%BE%E0%A4%B8%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%AE%E0%A4%BE%E0%A4%A3%E0%A4%AA%E0%A4%A4%E0%A5%8D%E0%A4%B0%20(Domicile%20Certificate)%20%E0%A4%B5%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%E0%A4%A8%E0%A4%BE%E0%A4%B5%E0%A4%BE%E0%A4%9A%E0%A5%87%20%E0%A4%B8%E0%A5%8D%E0%A4%B5%E0%A4%A4%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0.pdf`
- *Commented URL:* `https://mca.pccoepune.com/assets/pdf/scholarship/2024/%E0%A4%95%E0%A4%BE%E0%A4%B8%E0%A5%8D%E0%A4%9F%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%A8%E0%A4%BE%20%E0%A4%85%E0%A4%A4%E0%A4%BF%E0%A4%AE%E0%A4%B9%E0%A4%A4%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%9A%E0%A5%80%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf`

---

## Shared Partial: Mayur-Aligned 4-Column Portal Footer, Useful Links Strip, Lightbox Modal & Scripts
**File:** `partials/footer.php`

### Images & Visual Media (1 unique)
- `https://hitwebcounter.com/counter/counter.php?page=7913467&style=0025&nbdigits=6&type=ip&initCount=0` — *Visitors Counter*

### Embedded Video / Map Iframes (1)
- `https://maps.google.co.in/maps?f=q&source=s_q&hl=en&geocode=&q=Pimpri+Chinchwad+College+Of+Engineering,+Sector+No.+26,+Pimpri+Chinchwad,+Maharashtra&aq=0&oq=pccoe+pune&sll=18.815427,76.775144&sspn=12.002265,14.128418&ie=UTF8&hq=&hnear=&ll=18.658505,73.769374&spn=0.006295,0.006295&t=m&iwloc=A&output=embed` — *PCCOE Akurdi Campus Map Location*

### External & Email Links (16 unique)
- `mailto:mcadept@pccoepune.org` — mcadept@pccoepune.org
- `https://mca.pccoepune.com/infrastructure.php` — Infrastructure
- `http://www.pccoepune.com` — PCCOE
- `http://pcet.org.in` — PCET
- `https://www.facebook.com/pages/PCCOE/725095680876531` — https://www.facebook.com/pages/PCCOE/725095680876531
- `https://www.instagram.com/pccoepune/` — https://www.instagram.com/pccoepune/
- `https://www.linkedin.com/company/pccoe-pune?trk=biz-companies-cym` — https://www.linkedin.com/company/pccoe-pune?trk=biz-companies-cym
- `https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA` — https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA
- `http://www.unipune.ac.in` — SPPU
- `https://www.aicte-india.org` — AICTE
- `http://www.dtemaharashtra.gov.in/index.html` — DTE
- `http://www.ugc.ac.in` — UGC
- `https://mahaeschol.maharashtra.gov.in/MahaEschol/Scholarships` — Samaj Kalyan Vibhag
- `http://antiragging.in/site/affidavits_registration_form.aspx` — Anti Ragging
- `http://www.nbaind.org` — NBA
- `https://pcet.org.in/digital-marketing-team/` — Digital Marketing Team, PCET

### Icon Classes Used (11)
`fa-address-book, fa-brands, fa-chevron-up, fa-envelope, fa-facebook-f, fa-instagram, fa-linkedin-in, fa-location-dot, fa-phone, fa-solid, fa-youtube`

---

## Home (Department of MCA Portal)
**File:** `index.php`

### Images & Visual Media (9 unique)
- `https://mca.pccoepune.com/assets/img/staff/HOD-Dr-Anjana-Arakerimath.webp` — *Dr. Anjana Arakerimath - Head of MCA Department*
- `https://mca.pccoepune.com/data1/images/ataglance.jpg` — *MCA Department*
- `https://mca.pccoepune.com/data1/images/state_level_event____xbing.jpg` — *Insperia — State Level Event*
- `https://mca.pccoepune.com/data1/images/pccoe_mca_students_p_r57xg.jpg` — *Our Students*
- `https://mca.pccoepune.com/data1/images/industry_visit.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/data1/images/pccoe_mca_faculties__tbacz.jpg` — *Our Staff*
- `https://mca.pccoepune.com/data1/images/felicitation_of_achi_cblth.jpg` — *Felicitation of Achievers*
- `https://mca.pccoepune.com/assets/img/testimonials/anupam-sharma.jpg` — *Anupam Sharma*
- `https://mca.pccoepune.com/assets/img/testimonials/ajinkya-pathak.jpg` — *Ajinkya Pathak*

### Icon Classes Used (15)
`fa-arrow-right, fa-award, fa-briefcase, fa-calendar-check, fa-chart-line, fa-circle-check, fa-comments, fa-compass, fa-graduation-cap, fa-indian-rupee-sign, fa-shapes, fa-solid, fa-star, fa-user-graduate, fa-user-tie`

### Preserved Commented-Out Source Blocks & URLs (1 HTML comment block(s))
- *Commented URL:* `https://mca.pccoepune.com/assets/img/Topper_Card.png`

---

## About Us — About MCA & HOD Desk
**File:** `about-mca.php`

### Images & Visual Media (1 unique)
- `https://mca.pccoepune.com/assets/img/staff/HOD-Dr-Anjana-Arakerimath.webp` — *Dr. Anjana Arakerimath*

### Icon Classes Used (11)
`fa-align-justify, fa-building, fa-building-columns, fa-circle-info, fa-handshake, fa-house-chimney, fa-key, fa-magnifying-glass, fa-solid, fa-user-shield, fa-user-tie`

---

## About Us — Vision, Mission, PEOs & POs
**File:** `vision-mission-peo.php`

### Icon Classes Used (12)
`fa-angles-down, fa-angles-up, fa-bullseye, fa-chevron-down, fa-eye, fa-graduation-cap, fa-house-chimney, fa-layer-group, fa-list-check, fa-paper-plane, fa-solid, fa-tasks`

*No page-specific external images, PDFs, or embeds beyond shared partials & global icons.*

---

## About Us — Governance (Board of Studies & MoM)
**File:** `governance.php`

### PDFs & Downloadable Circulars (5 unique)
- `https://mca.pccoepune.com/assets/pdf/MoM%207th%20Meeting%20of%20BoS.docx.pdf` — 7th Meeting of Board of Studies Date : 11 May 2024
- `https://mca.pccoepune.com/assets/pdf/MoM%206th%20Meeting%20of%20BoS.pdf` — 6th Meeting of Board of Studies Date : 27 May 2023
- `https://mca.pccoepune.com/assets/pdf/MoM%205th%20Meeting%20of%20BoS.pdf` — 5th Meeting of Board of Studies Date : 18 Jan 2023
- `https://mca.pccoepune.com/assets/pdf/MCA-MoM-Second_BoS-23.06.2021.pdf` — 2nd Meeting of Board of Studies Date : 23 June 2021
- `https://mca.pccoepune.com/assets/pdf/MOM-MCA.pdf` — 1st Meeting of Board of Studies Date : 6 Jan 2021

### Icon Classes Used (13)
`fa-arrow-down, fa-bullseye, fa-calendar-days, fa-cogs, fa-file-pdf, fa-gears, fa-house-chimney, fa-landmark, fa-magnifying-glass, fa-pencil-alt, fa-regular, fa-solid, fa-users`

---

## About Us — Faculty & Admin Staff
**File:** `faculty.php`

### Images & Visual Media (10 unique)
- `https://mca.pccoepune.com/assets/img/staff/HOD-Dr-Anjana-Arakerimath.webp` — *Dr. Anjana R. Arakerimath*
- `https://mca.pccoepune.com/assets/img/staff/R.%20C.%20Sangole.jpg` — *Dr. Rajkamal C. Sangole*
- `https://mca.pccoepune.com/assets/img/staff/avinash-chormale.webp` — *Dr. Avinash A. Chormale*
- `https://mca.pccoepune.com/assets/img/staff/B.%20S.%20Khurana.jpg` — *Mr. Bali S. Khurana*
- `https://mca.pccoepune.com/assets/img/staff/A.%20A.%20Jain.jpg` — *Mr. Anand A. Jain*
- `https://mca.pccoepune.com/assets/img/staff/Suchita%20Borkar.jpg` — *Mrs. Suchita N. Borkar*
- `https://mca.pccoepune.com/assets/img/staff/P.%20K.%20Ukhalkar.jpg` — *Mr. Prakash K. Ukhalkar*
- `https://mca.pccoepune.com/assets/img/staff/admin-staff/Prachiti%20Ballal.jpg` — *Mrs. Prachiti S. Ballal*
- `https://mca.pccoepune.com/assets/img/staff/admin-staff/smhaske-149x150.jpg` — *Mr. Sandesh Mahske*
- `https://mca.pccoepune.com/assets/img/staff/admin-staff/abhishek-gudhekar.png` — *Abhishek Gudhekar*

### External & Email Links (21 unique)
- `mailto:a.anjana@pccoepune.org` — Email
- `https://dranjana.vercel.app/` — Website
- `mailto:rajkamal.sangole@pccoepune.org` — Email
- `https://rajkamalsangole.weebly.com/` — Website
- `mailto:avinash.chormale@pccoepune.org` — Email
- `https://dravinashchormale.weebly.com/` — Personal Website
- `https://scholar.google.com/citations?user=KkiIhk8AAAAJ&hl` — Google Scholar
- `https://orcid.org/0009-0007-7792-4542` — ORCID Profile
- `mailto:bali.khurana@pccoepune.org` — Email
- `https://sites.google.com/pccoepune.org/baliskhurana/home` — Website
- `mailto:anand.jain@pccoepune.org` — Email
- `https://anandkumarjain.netlify.app/` — Website
- `mailto:suchita.borkar@pccoepune.org` — Email
- `https://sites.google.com/pccoepune.org/suchita-nilesh-borkar/home` — Personal Website
- `https://scholar.google.com/citations?user=zEuKW9gAAAAJ&hl=en` — Google Scholar
- `mailto:prakash.ukhalkar@pccoepune.org` — Email
- `https://sites.google.com/view/prakashu` — Personal Website
- `https://scholar.google.com/citations?user=aA9xbwIAAAAJ&hl=en` — Google Scholar
- `mailto:ballal.prachiti79@gmail.com` — Email
- `mailto:sandesh.mhaske@gmail.com` — Email
- `mailto:abhishek.gudhekar@pccoepune.org` — Email

### Icon Classes Used (14)
`fa-arrow-up-right-from-square, fa-briefcase, fa-chalkboard-user, fa-clock-rotate-left, fa-envelope, fa-globe, fa-graduation-cap, fa-house-chimney, fa-link, fa-magnifying-glass, fa-rotate-left, fa-solid, fa-users-gear, fa-xmark`

---

## Academics — Academics at MCA & Coordinator Desk
**File:** `academics.php`

### Images & Visual Media (17 unique)
- `https://mca.pccoepune.com/assets/img/academic-coordinator.jpg` — *Prof. Suchita N. Borkar*
- `https://mca.pccoepune.com/assets/img/tnpactivities/1.jpg` — *PCCOE MCA Academics Activity 1*
- `https://mca.pccoepune.com/assets/img/tnpactivities/2.jpg` — *PCCOE MCA Academics Activity 2*
- `https://mca.pccoepune.com/assets/img/tnpactivities/3.jpg` — *PCCOE MCA Academics Activity 3*
- `https://mca.pccoepune.com/assets/img/tnpactivities/4.jpg` — *PCCOE MCA Academics Activity 4*
- `https://mca.pccoepune.com/assets/img/tnpactivities/5.jpg` — *PCCOE MCA Academics Activity 5*
- `https://mca.pccoepune.com/assets/img/tnpactivities/6.jpg` — *PCCOE MCA Academics Activity 6*
- `https://mca.pccoepune.com/assets/img/tnpactivities/7.jpg` — *PCCOE MCA Academics Activity 7*
- `https://mca.pccoepune.com/assets/img/tnpactivities/8.jpg` — *PCCOE MCA Academics Activity 8*
- `https://mca.pccoepune.com/assets/img/tnpactivities/9.jpg` — *PCCOE MCA Academics Activity 9*
- `https://mca.pccoepune.com/assets/img/tnpactivities/10.jpg` — *PCCOE MCA Academics Activity 10*
- `https://mca.pccoepune.com/assets/img/tnpactivities/11.jpg` — *PCCOE MCA Academics Activity 11*
- `https://mca.pccoepune.com/assets/img/tnpactivities/12.jpg` — *PCCOE MCA Academics Activity 12*
- `https://mca.pccoepune.com/assets/img/tnpactivities/13.jpg` — *PCCOE MCA Academics Activity 13*
- `https://mca.pccoepune.com/assets/img/tnpactivities/14.jpg` — *PCCOE MCA Academics Activity 14*
- `https://mca.pccoepune.com/assets/img/tnpactivities/15.jpg` — *PCCOE MCA Academics Activity 15*
- `https://mca.pccoepune.com/assets/img/tnpactivities/16.jpg` — *PCCOE MCA Academics Activity 16*

### PDFs & Downloadable Circulars (1 unique)
- `https://mca.pccoepune.com/assets/pdf/mooc-seminar-project-calender.pdf` — Project / MOOC / Seminar Calendar (PDF)

### External & Email Links (12 unique)
- `mailto:suchita.borkar@pccoepune.org` — suchita.borkar@pccoepune.org
- `https://sites.google.com/pccoepune.org/suchita-nilesh-borkar/home` — Website
- `https://mca.pccoepune.com/gynotsav-2025.php` — Gynotsav - 2025
- `https://mca.pccoepune.com/academics-administration.php` — Academics Administration
- `https://mca.pccoepune.com/academics-activities.php` — Activities
- `https://mca.pccoepune.com/academics-res1.php` — Results (2023-25)
- `https://mca.pccoepune.com/academics-res2.php` — Results (2022-24)
- `https://mca.pccoepune.com/academics-res3.php` — Results (2021-23)
- `https://mca.pccoepune.com/fymca-calendar.php` — FYMCA Calendar
- `https://mca.pccoepune.com/symca-calendar.php` — SYMCA Calendar
- `https://mca.pccoepune.com/academics-nep.php` — NEP Projection
- `https://mca.pccoepune.com/assets/img/timetable/FYMCA-Time-Table.jpeg` — Time Table (FYMCA)

### Icon Classes Used (19)
`fa-angle-right, fa-arrow-up-right-from-square, fa-award, fa-calendar, fa-calendar-check, fa-chart-column, fa-diagram-project, fa-file-pdf, fa-folder-open, fa-globe, fa-graduation-cap, fa-house, fa-house-chimney, fa-images, fa-magnifying-glass-plus, fa-solid, fa-table, fa-user-gear, fa-video`

---

## Academics — Learning Resources (Video Lectures)
**File:** `learning-resources.php`

### Embedded Video / Map Iframes (18)
- `https://www.youtube.com/embed/nBxL1WgfpgY` — *AI Lecture Session 1*
- `https://www.youtube.com/embed/tSu3eW-Px1U` — *AI Lecture Session 2*
- `https://www.youtube.com/embed/0ISYody77GU` — *AI Lecture Session 3*
- `https://www.youtube.com/embed/OnypV9FoCjs` — *Cloud Computing Session 1*
- `https://www.youtube.com/embed/6HBStPS7vB8` — *Cloud Computing Session 2*
- `https://www.youtube.com/embed/ube9_Oyrj24` — *Cloud Computing Session 3*
- `https://www.youtube.com/embed/Y6E_PzBfCEw` — *Cloud Computing Session 4*
- `https://www.youtube.com/embed/WcB1Z8QzqwA` — *Cloud Computing Session 5*
- `https://www.youtube.com/embed/gyI7sSBmAbs` — *Cloud Computing Session 6*
- `https://www.youtube.com/embed/WzOezu9D3H8` — *Cloud Computing Session 7*
- `https://www.youtube.com/embed/KFusXk4R9LU` — *Cloud Computing Session 8*
- `https://www.youtube.com/embed/CzfiriQsYHs` — *Cloud Computing Session 9*
- `https://www.youtube.com/embed/W1qQt0fubzE` — *Cloud Computing Session 10*
- `https://www.youtube.com/embed/TgiqreoZSzY` — *Cloud Computing Session 11*
- `https://www.youtube.com/embed/1ojY8F_XiEE` — *Cloud Computing Session 12*
- `https://www.youtube.com/embed/WqfWk_U9Bts` — *Android Session 1*
- `https://www.youtube.com/embed/tQGs68lbLOs` — *Android Session 2*
- `https://www.youtube.com/embed/SW-q0mdTSoU` — *Android Session 3*

### Icon Classes Used (7)
`fa-android, fa-brands, fa-cloud, fa-house-chimney, fa-robot, fa-solid, fa-youtube`

---

## Research — R&D, Publications, Books, Patents, Projects & SIG
**File:** `research.php`

### Images & Visual Media (10 unique)
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Advanced%20DBMS(Prof.%20Bali%20S.%20Khurana).jpg` — *Data warehouse and data mining(Prof. Bali S. Khurana)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Data%20warehouse%20and%20data%20mining(Prof.%20Bali%20S.%20Khurana).jpg` — *Data warehouse and data mining(Prof. Bali S. Khurana)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Mobile%20Technologies(Prof.%20Rajkamal%20Sangole).jpg` — *Mobile Technologies(Prof. Rajkamal Sangole)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/Recent%20Trends%20in%20IT(Prof.%20Bali%20S.%20Khurana).jpg` — *Recent Trends in IT(Prof. Bali S. Khurana)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/fundamentals-of-computer(Prof.%20Anand%20Jain).jpg` — *fundamentals-of-computer(Prof. Anand Jain)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/business-communication-skills(Prof.%20Anand%20Jain).jpg` — *business-communication-skills(Prof. Anand Jain)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/software-engineering-with-uml(Prof.%20Anand%20Jain).jpg` — *software-engineering-with-uml(Prof. Anand Jain)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/mobile-computing(Prof.%20Rajkamal%20Sangole).jpg` — *mobile-computing(Prof. Rajkamal Sangole)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/web-technology(Prof.%20Rajkaml%20Sangole).jpg` — *web-technology(Prof. Rajkaml Sangole)*
- `https://mca.pccoepune.com/assets/img/R%26D%20resources/book%20publication/programming-with-dot-net(Prof.%20Anand%20Jain).jpg` — *programming-with-dot-net(Prof. Anand Jain)*

### Icon Classes Used (13)
`fa-award, fa-book, fa-book-open, fa-brain, fa-certificate, fa-copyright, fa-diagram-project, fa-file-lines, fa-house-chimney, fa-lightbulb, fa-magnifying-glass, fa-solid, fa-users`

---

## Student Corner — Student Development & Welfare (SDW, PSC, MCASA, Insperia, Activities, Achievements, SSI)
**File:** `student-development.php`

### Images & Visual Media (195 unique)
- `https://mca.pccoepune.com/assets/img/activitiespage/17.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/18.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/19.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/20.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/21.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/22.png` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/23.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/24.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/1.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/2.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/3.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/4.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/5.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/6.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/7.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/8.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/9.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/10.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/11.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/12.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/13.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/14.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/15.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/activitiespage/16.jpg` — *PCCOE MCA Student Activity*
- `https://mca.pccoepune.com/assets/img/avinash-chormale.jpeg` — *Dr. Avinash Chormale*
- `https://mca.pccoepune.com/assets/img/PMA-student-chapter.jpg` — *Professional Student Chapter*
- `https://mca.pccoepune.com/assets/img/mcasa_logo.png` — *MCASA Logo*
- `https://mca.pccoepune.com/assets/img/department_image_teachers.jpg` — *MCASA*
- `https://mca.pccoepune.com/assets/img/department_image_students.jpg` — *MCASA*
- `https://mca.pccoepune.com/assets/img/MCASA-TEAM-2024-25.jpg` — *MCASA Team 2024-25*
- `https://mca.pccoepune.com/assets/img/mcasa/Emerging-IT-1.jpeg` — *Guest Lecture On*
- `https://mca.pccoepune.com/assets/img/mcasa/Emerging-IT-2.jpeg` — *Guest Lecture On*
- `https://mca.pccoepune.com/assets/img/mcasa/Emerging-IT-3.jpeg` — *Guest Lecture On*
- `https://mca.pccoepune.com/assets/img/mcasa/Emerging-IT-4.jpeg` — *Guest Lecture On*
- `https://mca.pccoepune.com/assets/img/mcasa/connect-with-care-1.png` — *Be Aware... Connect With Care...*
- `https://mca.pccoepune.com/assets/img/mcasa/flood2019.jpg` — *Flood Relief Donation Drive*
- `https://mca.pccoepune.com/assets/img/insperia/2026/insperia-2026-1.jpg` — *Insperia 2026*
- `https://mca.pccoepune.com/assets/img/insperia/2026/insperia-2026-2.jpg` — *Insperia 2026*
- `https://mca.pccoepune.com/assets/img/insperia/2026/insperia-2026-3.jpg` — *Insperia 2026*
- `https://mca.pccoepune.com/assets/img/insperia/2026/insperia-2026-4.jpg` — *Insperia 2026*
- `https://mca.pccoepune.com/assets/img/insperia/2026/insperia-2026-5.jpg` — *Insperia 2026*
- `https://mca.pccoepune.com/assets/img/insperia/2025/insperia-2025-1.jpg` — *Felicitation of the Chief Guest, Mr. Nikhil Pol by HOD MCA Dr. Ashivini Ladekar*
- `https://mca.pccoepune.com/assets/img/insperia/2025/insperia-2025-2.jpg` — *Dean SDW Dr. P. A. Deshmukh and Associate Dean SDW Prof. Santosh Pacharne Inaugurated the Human Ludo Event in INSPERIA 2025*
- `https://mca.pccoepune.com/assets/img/insperia/2025/insperia-2025-3.jpg` — *Team of MCA Faculty Members during the event*
- `https://mca.pccoepune.com/assets/img/insperia/2025/insperia-2025-4.jpg` — *Team of MCA Students during the event*
- `https://mca.pccoepune.com/assets/img/insperia/2023/mca-activities-2023-1.png` — *Insperia 2023*
- `https://mca.pccoepune.com/assets/img/insperia/2023/mca-activities-2023-2.png` — *Insperia 2023*
- `https://mca.pccoepune.com/assets/img/insperia/2023/mca-activities-2023-3.png` — *Insperia 2023*
- `https://mca.pccoepune.com/assets/img/insperia/2023/mca-activities-2023-4.png` — *Insperia 2023*
- `https://mca.pccoepune.com/assets/img/insperia/2020/mca-activities-2020-1.jpg` — *Insperia 2020*
- `https://mca.pccoepune.com/assets/img/insperia/2020/mca-activities-2020-2.jpg` — *Insperia 2020*
- `https://mca.pccoepune.com/assets/img/insperia/2020/mca-activities-2020-3.jpg` — *Insperia 2020*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-01.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-02.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-03.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-04.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-05.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-06.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/pma-student-chapter-07.jpg` — *PCCoE PMA Student Chapter formation*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-01.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-02.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-03.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-04.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-05.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-06.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-07.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-09.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-10.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-11.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-12.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-13.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-14.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-15.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/farewell-2K25-16.jpg` — *Farewell 2K25*
- `https://mca.pccoepune.com/assets/img/department/co-teaching-session-01.jpeg` — *Co- Teaching Session with Industry Expert*
- `https://mca.pccoepune.com/assets/img/department/co-teaching-session-02.jpeg` — *Co- Teaching Session with Industry Expert*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-01.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-02.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-03.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-04.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-05.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-06.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-07.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-08.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-09.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-10.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-11.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/gyanotsav-2K25-12.jpg` — *Gyanotsav 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-01.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-02.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-03.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-04.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-05.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-06.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-07.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-08.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-09.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-10.JPG` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-11.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/insperia-2K25-12.jpg` — *Insperia 2K25*
- `https://mca.pccoepune.com/assets/img/department/swartarang-1.jpg` — *Swartarang*
- `https://mca.pccoepune.com/assets/img/department/swartarang-2.jpg` — *Swartarang*
- `https://mca.pccoepune.com/assets/img/department/swartarang-3.jpg` — *Swartarang*
- `https://mca.pccoepune.com/assets/img/department/swartarang-4.jpg` — *Swartarang*
- `https://mca.pccoepune.com/assets/img/department/swartarang-5.jpg` — *Swartarang*
- `https://mca.pccoepune.com/assets/img/department/swartarang-6.jpg` — *Swartarang*
- `https://mca.pccoepune.com/assets/img/department/ghoradeshwar-trek.jpg` — *Ghoradeshwar Trek*
- `https://mca.pccoepune.com/assets/img/department/glimpse-online-expert-session-mcasa.jpg` — *Online Expert Session*
- `https://mca.pccoepune.com/assets/img/department/MCASA-reformation-ceremony.jpg` — *MCASA Reformation Ceremony*
- `https://mca.pccoepune.com/assets/img/department/day1-expert-session-se.jpg` — *Co- Teaching Session with Industry Expert*
- `https://mca.pccoepune.com/assets/img/department/day2-expert-session-se.jpg` — *Co- Teaching Session with Industry Expert*
- `https://mca.pccoepune.com/assets/img/department/induction-program-2024-25-1.png` — *Induction Program 2024-25*
- `https://mca.pccoepune.com/assets/img/department/induction-program-2024-25-2.png` — *Induction Program 2024-25*
- `https://mca.pccoepune.com/assets/img/department/induction-program-2024-25-3.png` — *Induction Program 2024-25*
- `https://mca.pccoepune.com/assets/img/department/induction-program-2024-25-4.png` — *Induction Program 2024-25*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-1.png` — *Induction Program 2023-24*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-2.png` — *Induction Program 2023-24*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-3.png` — *Induction Program 2023-24*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-4.png` — *Induction Program 2023-24*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-5.png` — *Induction Program 2023-24*
- `https://mca.pccoepune.com/assets/img/department/guest-lecture-saini-1.jpg` — *Guest Lecture Organised*
- `https://mca.pccoepune.com/assets/img/department/guest-lecture-saini-2.jpg` — *Guest Lecture Organised*
- `https://mca.pccoepune.com/assets/img/department/guest-lecture-sopan-1.jpg` — *Guest Lecture Organised*
- `https://mca.pccoepune.com/assets/img/department/guest-lecture-sopan-2.jpg` — *Guest Lecture Organised*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-1.jpg` — *Parent Meet*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-2.jpg` — *Parent Meet*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-3.jpg` — *Parent Meet*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-4.jpg` — *Parent Meet*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-5.jpg` — *Parent Meet*
- `https://mca.pccoepune.com/assets/img/department/Parent-Meet-6.jpg` — *Parent Meet*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-1.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-2.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-3.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-4.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-20.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-21.jpg` — *Industry Visit*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-5.jpg` — *Mock Recruitment Drive*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-6.jpg` — *Mock Recruitment Drive*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-7.jpg` — *Mock Recruitment Drive*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-14.jpg` — *Campus Recruitment Training*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-15.jpg` — *Campus Recruitment Training*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-16.jpg` — *Two Days Workshop on Internet Of Things*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-17.jpg` — *Two Days Workshop on Internet Of Things*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-18.jpg` — *Alumni Interaction on Angular JS 4+*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-19.jpg` — *Alumni Interaction on Angular JS 4+*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-22.jpg` — *Industrial Talk*
- `https://mca.pccoepune.com/assets/img/department/IndustryInstituteInteraction/Industry-visit-23.jpg` — *Industrial Talk*
- `https://mca.pccoepune.com/assets/img/department/ED/Personality-Development.jpg` — *Session on Personality Development:*
- `https://mca.pccoepune.com/assets/img/department/ED/Industry-visit-8.jpg` — *Workshop on Entrepreneurship Development and Soft Skill:*
- `https://mca.pccoepune.com/assets/img/department/ED/Industry-visit-9.jpg` — *Workshop on Entrepreneurship Development and Soft Skill:*
- `https://mca.pccoepune.com/assets/img/department/ED/Industry-visit-10.jpg` — *Workshop on Entrepreneurship Development and Soft Skill:*
- `https://mca.pccoepune.com/assets/img/department/ED/Industry-visit-11.jpg` — *Workshop on Entrepreneurship Development and Soft Skill:*
- `https://mca.pccoepune.com/assets/img/department/ED/Industry-visit-12.jpg` — *Workshop on Entrepreneurship Development and Soft Skill:*
- `https://mca.pccoepune.com/assets/img/department/ED/Industry-visit-13.jpg` — *Workshop on Entrepreneurship Development and Soft Skill:*
- `https://mca.pccoepune.com/assets/img/department/ED/Achievement-Motivating-1.jpg` — *Achievement Motivation Training:*
- `https://mca.pccoepune.com/assets/img/department/ED/Achievement-Motivating-2.jpg` — *Achievement Motivation Training:*
- `https://mca.pccoepune.com/assets/img/mcasa/mca-activities-2020-4.jpg` — *Notebook Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/mca-activities-2020-5.jpg` — *Notebook Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/mca-activities-2020-6.jpg` — *Notebook Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/blood-1.jpg` — *Blood Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/blood-2.jpg` — *Blood Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/blood-3.jpg` — *Blood Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/flood-1.jpg` — *Flood Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/flood-2.jpg` — *Flood Donation Activity*
- `https://mca.pccoepune.com/assets/img/mcasa/flood-3.jpg` — *Flood Donation Activity*
- `https://mca.pccoepune.com/assets/img/department/achievements/book-review-winners-poster.jpg` — *Book Review Competition Winners*
- `https://mca.pccoepune.com/assets/img/department/achievements/national-level-student-conference.jpg` — *National Level Student Conference*
- `https://mca.pccoepune.com/assets/img/department/achievements/earn-and-learn-1.jpg` — *Earn & Learn Scheme Achievers*
- `https://mca.pccoepune.com/assets/img/department/achievements/cybage-khsuhboo-2.png` — *Cybage Khushboo Scholarship Recipients*
- `https://mca.pccoepune.com/assets/img/department/achievements/abishek-moodIndigo-iitbombay-3.jpg` — *IIT Bombay Mood Indigo Participation*
- `https://mca.pccoepune.com/assets/img/department/achievements/student-achievements-4.jpg` — *MCA Student Achievements Highlight*
- `https://mca.pccoepune.com/assets/img/sss/0.%20Overall%20Student%20Satisfaction%20Index%20at%20MCA%20-%20SEM-2%20AY%202024-25.png` — *Overall Student Satisfaction Index (2024-25)*
- `https://mca.pccoepune.com/assets/img/sss/1.%20Academics%20at%20MCA%20-%20SEM-2%20AY%202024-25.png` — *Academics at MCA (2024-25)*
- `https://mca.pccoepune.com/assets/img/sss/2.%20Skill%20Development%20at%20MCA%20-%20SEM-2%20AY%202024-25.png` — *Skill Development at MCA (2024-25)*
- `https://mca.pccoepune.com/assets/img/sss/3.%20Infrastructural%20Facilities%20at%20MCA%20-%20SEM-2%20AY%202024-25.png` — *Infrastructural Facilities (2024-25)*
- `https://mca.pccoepune.com/assets/img/sss/4.%20Scope%20and%20Facilities%20for%20Innovation-RnD%20at%20MCA%20-%20SEM-2%20AY%202024-25.png` — *Innovation & R&D Scope (2024-25)*
- `https://mca.pccoepune.com/assets/img/sss/5.%20Placement%20and%20Higher%20Studies%20at%20MCA%20-%20SEM-2%20AY%202024-25.png` — *Placement & Higher Studies (2024-25)*
- `https://mca.pccoepune.com/assets/img/sss/00%20-%20Overall%20Student%20Satisfaction%20Index%20at%20MCA%20-%202023-24.png` — *Overall Student Satisfaction Index (2023-24)*
- `https://mca.pccoepune.com/assets/img/sss/01%20-%20Academics%20at%20MCA%20-%202023-24.png` — *Academics at MCA (2023-24)*
- `https://mca.pccoepune.com/assets/img/sss/02-Skill%20Development%20Individual%20Growth%20and%20Overall%20Personality%20at%20MCA%202023-24.png` — *Skill Development & Personality (2023-24)*
- `https://mca.pccoepune.com/assets/img/sss/03-Infrastructural%20Facilities%20at%20MCA%202023-24.png` — *Infrastructural Facilities (2023-24)*
- `https://mca.pccoepune.com/assets/img/sss/04%20-%20Scope%20and%20Facilities%20for%20Innovation%20Research%20and%20Development%20at%20MCA%20-%202023-24.png` — *Innovation & R&D Scope (2023-24)*
- `https://mca.pccoepune.com/assets/img/sss/05%20-%20Placement%20and%20Higher%20Studies%20at%20MCA%20-%202023-24.png` — *Placement & Higher Studies (2023-24)*
- `https://mca.pccoepune.com/assets/img/sss/00%20-%20Overall%20Student%20Satisfaction%20Index%20at%20MCA%20-%202022-23.png` — *Overall Student Satisfaction Index (2022-23)*
- `https://mca.pccoepune.com/assets/img/sss/01%20-%20Academics%20at%20MCA%20-%202022-23.png` — *Academics at MCA (2022-23)*
- `https://mca.pccoepune.com/assets/img/sss/02-Skill%20Development%20Individual%20Growth%20and%20Overall%20Personality%20at%20MCA%202022-23.png` — *Skill Development & Personality (2022-23)*
- `https://mca.pccoepune.com/assets/img/sss/03-Infrastructural%20Facilities%20at%20MCA%202022-23.png` — *Infrastructural Facilities (2022-23)*
- `https://mca.pccoepune.com/assets/img/sss/04%20-%20Scope%20and%20Facilities%20for%20Innovation%20Research%20and%20Development%20at%20MCA%20-%202022-23.png` — *Innovation & R&D Scope (2022-23)*
- `https://mca.pccoepune.com/assets/img/sss/05%20-%20Placement%20and%20Higher%20Studies%20at%20MCA%20-%202022-23.png` — *Placement & Higher Studies (2022-23)*
- `https://mca.pccoepune.com/assets/img/sss/00%20-%20Overall%20Student%20Satisfaction%20Index%20at%20MCA%20-%202021-22.png` — *Overall Student Satisfaction Index (2021-22)*
- `https://mca.pccoepune.com/assets/img/sss/01%20-%20Academics%20at%20MCA%20-%202021-22.png` — *Academics at MCA (2021-22)*
- `https://mca.pccoepune.com/assets/img/sss/02-Skill%20Development%20Individual%20Growth%20and%20Overall%20Personality%20at%20MCA%202021-22.png` — *Skill Development & Personality (2021-22)*
- `https://mca.pccoepune.com/assets/img/sss/03-Infrastructural%20Facilities%20at%20MCA%202021-22.png` — *Infrastructural Facilities (2021-22)*
- `https://mca.pccoepune.com/assets/img/sss/04%20-%20Scope%20and%20Facilities%20for%20Innovation%20Research%20and%20Development%20at%20MCA%20-%202021-22.png` — *Innovation & R&D Scope (2021-22)*
- `https://mca.pccoepune.com/assets/img/sss/05%20-%20Placement%20and%20Higher%20Studies%20at%20MCA%20-%202021-22.png` — *Placement & Higher Studies (2021-22)*

### External & Email Links (3 unique)
- `mailto:avinash.chormale@pccoepune.org` — avinash.chormale@pccoepune.org
- `https://dravinashchormale.weebly.com/` — Website
- `https://mca.pccoepune.com/insperia.php` — Explore More

### Icon Classes Used (17)
`fa-arrow-up-right-from-square, fa-calendar-check, fa-calendar-days, fa-chart-pie, fa-circle-check, fa-globe, fa-handshake, fa-house-chimney, fa-images, fa-layer-group, fa-magnifying-glass, fa-magnifying-glass-plus, fa-medal, fa-people-group, fa-solid, fa-trophy, fa-users-rectangle`

---

## Student Corner — Notices & Circulars
**File:** `notices.php`

### PDFs & Downloadable Circulars (7 unique)
- `https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20-%E0%A4%95%E0%A4%BE%E0%A4%B8%E0%A5%8D%E0%A4%9F%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%A8%E0%A4%BE%20%20(VJNT,SBC%20%26OBC)%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%A5%E0%A4%AE%20%E0%A4%A4%E0%A5%87%20%E0%A4%85%E0%A4%82%E0%A4%A4%E0%A4%BF%E0%A4%AE%20%E0%A4%B5%E0%A4%B0%E0%A5%8D%E0%A4%B7%20%E0%A4%B8%E0%A4%B0%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%82%E0%A4%B8%E0%A4%BE%E0%A4%A0%E0%A5%80.pdf` — सूचना -कास्टच्या विद्यार्थ्यांना (VJNT,SBC &OBC) प्रथम ते अंतिम वर्ष सर्वांसाठी Scholarship Circular
- `https://mca.pccoepune.com/assets/pdf/notices/OPAC%20(Online%20Public%20Access%20Catalogue).pdf` — OPAC-Online Public Access Catalogue Library Resource
- `https://mca.pccoepune.com/assets/pdf/notices/Dr.Panjabrao%20Deshmukh%20Vastigruh%20Nirvah%20Bhatta%20Yojna%20-Notice.pdf` — Dr.Panjabrao Deshmukh Vastigruh Nirvah Bhatta Yojna -Notice DTE Scholarship
- `https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%85%E0%A4%B2%E0%A5%8D%E0%A4%AA%E0%A4%B8%E0%A4%82%E0%A4%96%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%95%20%E0%A4%B6%E0%A4%BF%E0%A4%B7%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A5%83%E0%A4%A4%E0%A5%8D%E0%A4%A4%E0%A5%80%E0%A4%B8%E0%A4%BE%E0%A4%A0%E0%A5%80%20-%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf` — अल्पसंख्यांक शिष्यवृत्तीसाठी -सूचना Minority Scholarship
- `https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%95%E0%A4%BE%E0%A4%B8%E0%A5%8D%E0%A4%9F%E0%A4%9A%E0%A5%8D%E0%A4%AF%E0%A4%BE%20%20%E0%A4%B5%E0%A4%BF%E0%A4%A6%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%A5%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%A8%E0%A4%BE%20%E0%A4%85%E0%A4%A4%E0%A4%BF%E0%A4%AE%E0%A4%B9%E0%A4%A4%E0%A5%8D%E0%A4%B5%E0%A4%BE%E0%A4%9A%E0%A5%80%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20.pdf` — कास्टच्या विद्यार्थ्यांना अतिमहत्वाची सूचना Important Circular
- `https://mca.pccoepune.com/assets/pdf/notices/%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE-(EWS,EBC,Open)%20%E0%A4%B0%E0%A4%BE%E0%A4%9C%E0%A4%B0%E0%A5%8D%E0%A4%B7%E0%A5%80%20%E0%A4%9B%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%AA%E0%A4%A4%E0%A5%80%20%E0%A4%B6%E0%A4%BE%E0%A4%B9%E0%A5%82%20%E0%A4%AE%E0%A4%B9%E0%A4%BE%E0%A4%B0%E0%A4%BE%E0%A4%9C%20%E0%A4%B6%E0%A4%BF%E0%A4%95%E0%A5%8D%E0%A4%B7%E0%A4%A3%20%E0%A4%B6%E0%A5%81%E0%A4%B2%E0%A5%8D%E0%A4%95%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A4%A4%E0%A4%BF%E0%A4%AA%E0%A5%82%E0%A4%B0%E0%A5%8D%E0%A4%A4%E0%A5%80%20%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%E0%A4%BE%20(EBC).pdf` — सूचना-(EWS,EBC,Open) राजर्षी छत्रपती शाहू महाराज शिक्षण शुल्क प्रतिपूर्ती योजना (EBC) EBC / EWS Scheme
- `https://mca.pccoepune.com/assets/pdf/notices/Notice%20-%20Commencement%20of%20Academic%20Session%20(A.Y.%202024-25%20Sem%20-%20II).PDF` — Commencement of Academic Session (A.Y. 2024-25 Sem - II) Academic Circular

### Icon Classes Used (7)
`fa-arrow-down, fa-bell, fa-file-pdf, fa-house-chimney, fa-magnifying-glass, fa-solid, fa-tag`

---

## Student Corner — PMA Student Chapter
**File:** `pma-student-chapter.php`

### Images & Visual Media (17 unique)
- `https://mca.pccoepune.com/assets/img/pma/pma.png` — *PMA Logo*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-1.JPG` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-2.JPG` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-3.JPG` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-4.JPG` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-5.jpg` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-6.jpg` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-7.JPG` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-8.JPG` — *MOU Signing Glimpses*
- `https://mca.pccoepune.com/assets/img/pma/mou-signing-day-poster.jpg` — *PMA MoU Signing Day Poster*
- `https://mca.pccoepune.com/assets/img/pma/scm-pma-poster.jpg` — *PMA Poster*
- `https://mca.pccoepune.com/assets/img/pma/past-student-chapter-6.jpeg` — *Past glimpses of PMA student chapter*
- `https://mca.pccoepune.com/assets/img/pma/past-student-chapter-5.jpg` — *Past glimpses of PMA student chapter*
- `https://mca.pccoepune.com/assets/img/pma/past-student-chapter-4.jpeg` — *Past glimpses of PMA student chapter*
- `https://mca.pccoepune.com/assets/img/pma/past-student-chapter-3.jpeg` — *Past glimpses of PMA student chapter*
- `https://mca.pccoepune.com/assets/img/pma/past-student-chapter-2.jpg` — *Past glimpses of PMA student chapter*
- `https://mca.pccoepune.com/assets/img/pma/past-student-chapter-1.png` — *Past glimpses of PMA student chapter*

### External & Email Links (2 unique)
- `https://punemanagementassociation.org/` — Visit PMA Website
- `https://www.youtube.com/watch?v=MI1fzta6abA` — Campus Tour Video

### Icon Classes Used (12)
`fa-brands, fa-camera, fa-circle-check, fa-globe, fa-handshake, fa-house-chimney, fa-images, fa-magnifying-glass-plus, fa-rocket, fa-solid, fa-user-tie, fa-youtube`

---

## Student Corner — Syllabus (Batches 2020-2022 to 2026-2028)
**File:** `syllabus.php`

### PDFs & Downloadable Circulars (12 unique)
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA_Syllabus_2026-2027-(Regulations-2026).pdf` — FYMCA Syllabus 2026-2027 (Regulations 2026) Batch 2026-2028
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA%20Syllabus%20(V1.0)%20for%202024-2025%20(Cycle-3%202024-2025%20Pattern).pdf` — FYMCA Syllabus 2025-2026 (Regulations 2024, Version 1.0) Batch 2025-2027
- `https://mca.pccoepune.com/assets/pdf/syllabus/SYMCA_Syllabus_2026-2027_(Regulations-2024).pdf` — SYMCA Syllabus 2026-2027 (Regulations 2024) Batch 2025-2027
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA%20Syllabus%202024-2025%20(Cycle-3%202024-2025%20Pattern).pdf` — FYMCA Syllabus 2024-2025 (Regulations 2024) Batch 2024-2026
- `https://mca.pccoepune.com/assets/pdf/syllabus/SYMCA%20Syllabus%20for%202025-2026%20(Cycle-3%20Regulation%202024%20Batch24-26).pdf` — SYMCA Syllabus 2025-2026 (Regulations 2024) Batch 2024-2026
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA%20Syllabus%202023-2024%20(Cycle-2%202023-2024%20Pattern).pdf` — FYMCA Syllabus 2023-2024 Batch 2023-2025
- `https://mca.pccoepune.com/assets/pdf/syllabus/SYMCA%20Syllabus%202024-2025%20(Cycle-2%202023-2024%20Pattern).pdf` — SYMCA Syllabus 2024-2025 Batch 2023-2025
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA%20Syllabus%202022-2023.pdf` — FYMCA Syllabus 2022-2023 Batch 2022-2024
- `https://mca.pccoepune.com/assets/pdf/syllabus/SYMCA%20Syllabus%202023-2024.pdf` — SYMCA Syllabus 2023-2024 Batch 2022-2024
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA%20Syllabus%202021-2022.pdf` — FYMCA Syllabus 2021-2022 Batch 2021-2023
- `https://mca.pccoepune.com/assets/pdf/syllabus/SYMCA%20Syllabus%202022-2023.pdf` — SYMCA Syllabus 2022-2023 Batch 2021-2023
- `https://mca.pccoepune.com/assets/pdf/syllabus/FYMCA%20Syllabus%202020-2021.pdf` — FYMCA Syllabus 2020-2021 Batch 2020-2022

### Icon Classes Used (7)
`fa-arrow-down, fa-book, fa-file-pdf, fa-folder-open, fa-house-chimney, fa-regular, fa-solid`

---

## Student Corner — Event Calendar (SYMCA AY 2025-26)
**File:** `event-calendar.php`

### Icon Classes Used (4)
`fa-calendar-days, fa-house-chimney, fa-magnifying-glass, fa-solid`

*No page-specific external images, PDFs, or embeds beyond shared partials & global icons.*

---

## Placements — Training & Placement Cell
**File:** `pccoe-mca-training-and-placement.php`

### Images & Visual Media (42 unique)
- `https://mca.pccoepune.com/assets/img/staff/R.%20C.%20Sangole.jpg` — *Prof. Rajkamal Sangole*
- `https://mca.pccoepune.com/assets/img/placement/plaement-students-stats.JPG` — *PCCOE MCA Placement Statistics Chart*
- `https://mca.pccoepune.com/assets/img/tnpactivities/17.jpg` — *Training and Placement Activity 1*
- `https://mca.pccoepune.com/assets/img/tnpactivities/18.jpg` — *Training and Placement Activity 2*
- `https://mca.pccoepune.com/assets/img/tnpactivities/19.jpg` — *Training and Placement Activity 3*
- `https://mca.pccoepune.com/assets/img/tnpactivities/20.jpg` — *Training and Placement Activity 4*
- `https://mca.pccoepune.com/assets/img/tnpactivities/1.jpg` — *Training and Placement Activity 5*
- `https://mca.pccoepune.com/assets/img/tnpactivities/2.jpg` — *Training and Placement Activity 6*
- `https://mca.pccoepune.com/assets/img/tnpactivities/3.jpg` — *Training and Placement Activity 7*
- `https://mca.pccoepune.com/assets/img/tnpactivities/4.jpg` — *Training and Placement Activity 8*
- `https://mca.pccoepune.com/assets/img/tnpactivities/5.jpg` — *Training and Placement Activity 9*
- `https://mca.pccoepune.com/assets/img/tnpactivities/6.jpg` — *Training and Placement Activity 10*
- `https://mca.pccoepune.com/assets/img/tnpactivities/7.jpg` — *Training and Placement Activity 11*
- `https://mca.pccoepune.com/assets/img/tnpactivities/8.jpg` — *Training and Placement Activity 12*
- `https://mca.pccoepune.com/assets/img/tnpactivities/9.jpg` — *Training and Placement Activity 13*
- `https://mca.pccoepune.com/assets/img/tnpactivities/10.jpg` — *Training and Placement Activity 14*
- `https://mca.pccoepune.com/assets/img/tnpactivities/11.jpg` — *Training and Placement Activity 15*
- `https://mca.pccoepune.com/assets/img/tnpactivities/12.jpg` — *Training and Placement Activity 16*
- `https://mca.pccoepune.com/assets/img/tnpactivities/13.jpg` — *Training and Placement Activity 17*
- `https://mca.pccoepune.com/assets/img/tnpactivities/14.jpg` — *Training and Placement Activity 18*
- `https://mca.pccoepune.com/assets/img/tnpactivities/15.jpg` — *Training and Placement Activity 19*
- `https://mca.pccoepune.com/assets/img/tnpactivities/16.jpg` — *Training and Placement Activity 20*
- `https://mca.pccoepune.com/assets/img/team/shreyashka-mishra.jpg` — *Shreyashkar Mishra*
- `https://mca.pccoepune.com/assets/img/team/chirag-gajare.jpg` — *Chirag Gajare*
- `https://mca.pccoepune.com/assets/img/team/ansh-gupta.jpg` — *Ansh Gupta*
- `https://mca.pccoepune.com/assets/img/team/rohan-paramanad.jpg` — *Rohan Paramanand*
- `https://mca.pccoepune.com/assets/img/team/swati-sharm.jpeg` — *Swati Sharma*
- `https://mca.pccoepune.com/assets/img/team/najmunnisa-jamadar.jpg` — *Najmunnisa Jamadar*
- `https://mca.pccoepune.com/assets/img/team/sohel-shaikh.jpg` — *Sohel Shaikh*
- `https://mca.pccoepune.com/assets/img/team/bhakti-agrawal.jpg` — *Bhakti Agrawal*
- `https://mca.pccoepune.com/assets/img/company-logos/KPIT.png` — *KPIT logo*
- `https://mca.pccoepune.com/assets/img/company-logos/IBM.png` — *IBM logo*
- `https://mca.pccoepune.com/assets/img/company-logos/Microsoft.png` — *MICROSOFT logo*
- `https://mca.pccoepune.com/assets/img/company-logos/infosys.png` — *INFOSYS logo*
- `https://mca.pccoepune.com/assets/img/company-logos/wipro.png` — *WIPRO logo*
- `https://mca.pccoepune.com/assets/img/company-logos/zensar.png` — *ZENSAR logo*
- `https://mca.pccoepune.com/assets/img/company-logos/synechron.png` — *SYNECHRON logo*
- `https://mca.pccoepune.com/assets/img/company-logos/nvidia.png` — *NVIDIA logo*
- `https://mca.pccoepune.com/assets/img/company-logos/integrichain-logo.png` — *INTEGRICHAIN logo*
- `https://mca.pccoepune.com/assets/img/company-logos/ivalua-logo.png` — *IVALUA logo*
- `https://mca.pccoepune.com/assets/img/company-logos/tcs.png` — *TCS logo*
- `https://mca.pccoepune.com/assets/img/company-logos/capgemini.png` — *CAPGEMINI logo*

### External & Email Links (18 unique)
- `mailto:rajkamal.sangole@pccoepune.org` — rajkamal.sangole@pccoepune.org
- `https://rajkamalsangole.weebly.com/` — Faculty Website
- `mailto:shreyashkar.mishra25@pccoepune.org` — mailto:shreyashkar.mishra25@pccoepune.org
- `https://www.linkedin.com/in/shreyashkar-mishra/` — https://www.linkedin.com/in/shreyashkar-mishra/
- `mailto:chirag.gajare25@pccoepune.org` — mailto:chirag.gajare25@pccoepune.org
- `https://www.linkedin.com/in/chiraggajare/` — https://www.linkedin.com/in/chiraggajare/
- `mailto:ansh.gupta25@pcooepune.org` — mailto:ansh.gupta25@pcooepune.org
- `https://www.linkedin.com/in/ansh1gupta/` — https://www.linkedin.com/in/ansh1gupta/
- `mailto:rohan.paramanand25@pccoepune.org` — mailto:rohan.paramanand25@pccoepune.org
- `https://www.linkedin.com/in/rohan-paramanand/` — https://www.linkedin.com/in/rohan-paramanand/
- `mailto:swati.sharma25@pccoepune.org` — mailto:swati.sharma25@pccoepune.org
- `https://www.linkedin.com/in/swati--sharma/` — https://www.linkedin.com/in/swati--sharma/
- `mailto:najmunnisa.jamadar@pccoepune.org` — mailto:najmunnisa.jamadar@pccoepune.org
- `https://www.linkedin.com/in/najmunnisa-jamadar-1a526a304/` — https://www.linkedin.com/in/najmunnisa-jamadar-1a526a304/
- `mailto:sohel.shaikh25@pccoepune.org` — mailto:sohel.shaikh25@pccoepune.org
- `https://www.linkedin.com/in/sohel-shaikh-9978a3355/` — https://www.linkedin.com/in/sohel-shaikh-9978a3355/
- `mailto:bhakti.agrawal25@pccoepune.org` — mailto:bhakti.agrawal25@pccoepune.org
- `https://www.linkedin.com/in/bhakti-agrawal-776197263/` — https://www.linkedin.com/in/bhakti-agrawal-776197263/

### Icon Classes Used (19)
`fa-brands, fa-briefcase, fa-building, fa-building-columns, fa-bullhorn, fa-calendar-check, fa-chart-column, fa-chart-line, fa-envelope, fa-globe, fa-handshake, fa-house-chimney, fa-images, fa-indian-rupee-sign, fa-linkedin-in, fa-magnifying-glass, fa-magnifying-glass-plus, fa-solid, fa-users`

---

## Placements — Alumni Meets & Coordinator
**File:** `alumni.php`

### Images & Visual Media (19 unique)
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-1.jpg` — *MCA Alumni Meet 2024 — Photo 1*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-2.jpg` — *MCA Alumni Meet 2024 — Photo 2*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-3.jpg` — *MCA Alumni Meet 2024 — Photo 3*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-4.jpg` — *MCA Alumni Meet 2024 — Photo 4*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-5.jpg` — *MCA Alumni Meet 2024 — Photo 5*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-6.jpg` — *MCA Alumni Meet 2024 — Photo 6*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-7.jpg` — *MCA Alumni Meet 2024 — Photo 7*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-8.jpg` — *MCA Alumni Meet 2024 — Photo 8*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-9.jpg` — *MCA Alumni Meet 2024 — Photo 9*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-10.jpg` — *MCA Alumni Meet 2024 — Photo 10*
- `https://mca.pccoepune.com/assets/img/alumnimeet24/AM24-11.jpg` — *MCA Alumni Meet 2024 — Photo 11*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-1.png` — *MCA Alumni Meet 2023 — Photo 1*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-2.png` — *MCA Alumni Meet 2023 — Photo 2*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-3.png` — *MCA Alumni Meet 2023 — Photo 3*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-4.png` — *MCA Alumni Meet 2023 — Photo 4*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-5.png` — *MCA Alumni Meet 2023 — Photo 5*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-6.png` — *MCA Alumni Meet 2023 — Photo 6*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-7.png` — *MCA Alumni Meet 2023 — Photo 7*
- `https://mca.pccoepune.com/assets/img/alumnimeet23/AM23-8.png` — *MCA Alumni Meet 2023 — Photo 8*

### External & Email Links (1 unique)
- `http://www.pccoepune.com/AlmaConnect.php` — PCET AlmaConnect

### Icon Classes Used (9)
`fa-arrow-right, fa-arrow-up-right-from-square, fa-expand, fa-house-chimney, fa-id-badge, fa-images, fa-phone, fa-solid, fa-user-graduate`

---

## Admission — MCA Admission (DTE 6175, Eligibility, Documents, Fees, Hostel)
**File:** `admission.php`

### PDFs & Downloadable Circulars (3 unique)
- `https://mca.pccoepune.com/assets/pdf/MCA-Cut-Off-2025-26.pdf` — MCA CAP - 1 Cut Off (AY 2025-26)
- `https://mca.pccoepune.com/assets/pdf/Prospectus/Boys-Hostel-prospectus-2019-20.pdf` — Download Boys Hostel Prospectus
- `https://mca.pccoepune.com/assets/pdf/Prospectus/Girls-Hostel.pdf` — Download Girls Hostel Prospectus

### External & Email Links (5 unique)
- `https://cetcell.mahacet.org/` — Visit CET CELL Home
- `mailto:bali.khurana@pccoepune.org` — bali.khurana@pccoepune.org
- `mailto:anand.jain@pccoepune.org` — anand.jain@pccoepune.org
- `http://www.dtemaharashtra.gov.in/mca2016/StaticPages/HomePage.aspx?did=842` — DTE Maharashtra website
- `https://learner.pceterp.in` — learner.pceterp.in

### Icon Classes Used (15)
`fa-arrow-up-right-from-square, fa-award, fa-building-user, fa-circle-check, fa-circle-info, fa-envelope, fa-file-lines, fa-file-pdf, fa-graduation-cap, fa-headset, fa-house-chimney, fa-indian-rupee-sign, fa-magnifying-glass, fa-phone, fa-solid`

### Preserved Commented-Out Source Blocks & URLs (8 HTML comment block(s))
- *Commented URL:* `#about`
- *Commented URL:* `https://youtu.be/FKXRu9yoPh4`
- *Commented URL:* `assets/pdf/MCA-Cut-Off-2023-24.pdf`

---

## Contact Us — Campus Map, Contact Info & PHP Contact Form
**File:** `contact-us.php`

### Embedded Video / Map Iframes (1)
- `https://maps.google.co.in/maps?f=q&source=s_q&hl=en&geocode=&q=Pimpri+Chinchwad+College+Of+Engineering,+Sector+No.+26,+Pimpri+Chinchwad,+Maharashtra&aq=0&oq=pccoe+pune&sll=18.815427,76.775144&sspn=12.002265,14.128418&ie=UTF8&hq=&hnear=&ll=18.658505,73.769374&spn=0.006295,0.006295&t=m&iwloc=A&output=embed` — *PCCOE Campus Google Map*

### External & Email Links (2 unique)
- `mailto:mcadept@pccoepune.org` — mcadept@pccoepune.org
- `https://www.youtube.com/watch?v=MI1fzta6abA` — Watch PCCOE Campus Tour

### Icon Classes Used (9)
`fa-address-book, fa-brands, fa-envelope, fa-house-chimney, fa-location-dot, fa-paper-plane, fa-phone, fa-solid, fa-youtube`

### Preserved Commented-Out Source Blocks & URLs (1 HTML comment block(s))
- *Commented URL:* `#about`

---


## Student Downloads & Application Forms
**File:** `downloads.php`

### PDFs & Downloadable Circulars (10 unique)
- `assets/pdf/downloads/BonafideCerttificate.pdf` — Bonafide Certificate
- `assets/pdf/downloads/Transcript.Pdf` — Transcript Application
- `assets/pdf/downloads/L.C.-Application.Pdf` — L.C. Application
- `assets/pdf/downloads/L.C.-for-Migration.Pdf` — L.C. For Migration
- `assets/pdf/downloads/L.C.-without-completing-course.Pdf` — L.C. Without Completing Course
- `assets/pdf/downloads/railway_consession_form.pdf` — Railway Concession Form
- `assets/pdf/downloads/anti_ragging_affidavit_1_.pdf` — Anti-Ragging Affidavit
- `assets/pdf/downloads/T.C.-Application.Pdf` — T.C. Application
- `assets/pdf/downloads/T.C.-for-Migration.Pdf` — T.C. For Migration
- `assets/pdf/downloads/T.C.-Without-Completing-Course.Pdf` — T.C. Without Completing Course

### External & Video Links (2 unique)
- `http://www.pccoepune.com/direct-downloads.php` — PCCOE Central Downloads
- `https://youtu.be/FKXRu9yoPh4` — Campus Tour

---

## Student Corner — Time Tables, Calendar & Mini Project Guide Allocation
**File:** `student-corner.php`

### PDFs & Local Schedules (6 unique)
- `assets/pdf/timetables/TIME%20TABLE_2021-2022%28Term-I%29Final.pdf` — Master Time Table
- `assets/pdf/timetables/ACAD-R-13%28CLASS%20TIME%20TABLE%20MCA-II%29.pdf` — Class Time Table MCA-II
- `assets/pdf/timetables/ACAD-R-13%28CLASS%20TIME%20TABLE%20MCA-III%29.pdf` — Class Time Table MCA-III
- `assets/pdf/SYMCA%20Time%20Table%202024-2025%20Sem%20I.pdf` — SYMCA Time Table (2024–25 Sem I)
- `assets/pdf/academics-download/Academic%20calendar%20F.Y.B.Tech%2CF.Y.M.Tech%20and%20FY%20MCA%20%28Academic%20Year%202023-24%29.pdf` — Calendar Year 2023–24
- `assets/pdf/mini-project/2021-2022%20Sem%20I%20SYMCA%20Mini%20Project%20Guide%20Allocation.pdf` — Second Year Project Guide Allocation

### Images & Internal Links
- `assets/images/fymca-timetable-2025-26.jpeg` — FYMCA Time Table (2025–26)
- *Commented URLs preserved:* `https://youtu.be/FKXRu9yoPh4`, `assets/pdf/academics/TYMCA%20Semester%20I%20Event%20calendar%202021-22%20%282%29.pdf`

---

## Academics — Results Summary (2021–23)
**File:** `academics-results.php`

### PDFs & Sub-Portals
- `assets/pdf/SYMCA%20Time%20Table%202024-2025%20Sem%20I.pdf` — SYMCA Time Table (2024–25 Sem I)

---

## Academics — Academic Calendar & Historical Archive
**File:** `academics-calendar.php`

### Images & Visual Media (2 unique)
- `assets/images/academics-calendar-page-1.jpg` — *Academic Calendar — Page 1*
- `assets/images/academics-calendar-page-2.jpg` — *Academic Calendar — Page 2*

### PDFs & Downloadable Archive (4 unique)
- `assets/pdf/academics-download/MCA%20Rules%20and%20Regulations%202020-2021.pdf` — MCA Rules and Regulations (2020–2021)
- `assets/pdf/academics-download/MCA%20Syllabus%202020-2021.pdf` — MCA Syllabus for 2020–2021
- `assets/pdf/academics-download/MCA%20Syllabus%202021-2022.pdf` — MCA Syllabus for 2021–2022
- `assets/pdf/academics-download/Time%20Table%202021-2022%20Sem-I.pdf` — Time Table for 2021–2022 (Sem I)

---

## Student Corner — Insperia 2023 Registration & Rulebooks
**File:** `insperia_registration.php`

### Images & Visual Media (1 unique)
- `assets/images/insperia-2023-main-poster.png` — *Insperia – 2023 Main Promotional Poster*

### PDFs & Downloadable Rulebooks (4 unique)
- `assets/pdf/INSPERIA-2023-Code-Scuffle-Rules.pdf` — Code Scuffle Guide & Rulebook
- `assets/pdf/INSPERIA-2023-IdeaIgnition-X-Rules.pdf` — Idea X Ignition Guide & Rulebook
- `assets/pdf/INSPERIA-2023-Valorant-Rules.pdf` — Magicians Ashes (Valorant) Rulebook
- `assets/pdf/Valorant_challangermode-guide-book.pdf` — ChallengerMode Guide

### External Registration Links (3 unique)
- `https://forms.gle/HMUtWp1tfEYLBEXn9` — Code Scuffle Registration Form
- `https://forms.gle/BBuREaRNkyYzML596` — Idea X Ignition Registration Form
- `https://forms.gle/Fx7JW6uk6gxLv1nd9` — Magicians Ashes Registration Form
