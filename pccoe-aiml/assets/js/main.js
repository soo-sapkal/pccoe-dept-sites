/**
 * PCCOE Department of Computer Science & Engineering (AI & ML)
 * Frontend Interactions, Navigation, Filters & Accessibility Controller
 */

const AIML_PAGES_INDEX = [
  { title: 'Home', url: 'index.html', category: 'Home', keywords: 'aiml pccoe department home overview news' },
  { title: 'About Department', url: 'about-department.html', category: 'About us', keywords: 'vision mission peo po pso program highlights quality policy' },
  { title: 'HOD Desk', url: 'hod-desk.html', category: 'About us', keywords: 'dr anuradha thakare head of department message' },
  { title: 'Board of Studies', url: 'board-of-studies.html', category: 'About us', keywords: 'bos committee members minutes of meeting mom' },
  { title: 'Faculty Profile', url: 'faculty-profile.html', category: 'People', keywords: 'professors faculty directory google scholar scopus profile' },
  { title: 'Admin Staff Profile', url: 'admin-staff-profile.html', category: 'People', keywords: 'technical administrative staff lab assistants' },
  { title: 'Academic Coordinator', url: 'academic-coordinator.html', category: 'Academics', keywords: 'academic coordinator desk practices' },
  { title: 'Teaching Learning', url: 'teaching-learning.html', category: 'Academics', keywords: 'pedagogy innovative teaching learning methods' },
  { title: 'Academic Calendar', url: 'academic-calendar.html', category: 'Academics', keywords: 'semester academic calendar events schedule pdf' },
  { title: 'Syllabus', url: 'syllabus.html', category: 'Academics', keywords: 'btech curriculum syllabus sy ty final year' },
  { title: 'Academic Results', url: 'academic-results.html', category: 'Academics', keywords: 'result analysis toppers sgpa cgpa' },
  { title: 'Co-Teaching Programs with Industry', url: 'co-teaching-programs-with-industry.html', category: 'Academics', keywords: 'industry experts co-teaching sessions' },
  { title: 'Research and Innovation Coordinator', url: 'research-and-innovation-coordinator.html', category: 'Research', keywords: 'research coordinator sig innovation domains' },
  { title: 'Research Paper Publication', url: 'research-paper-publication.html', category: 'Research', keywords: 'journal conference papers scopus scholar publications' },
  { title: 'Book Publication', url: 'book-publication.html', category: 'Research', keywords: 'books book chapters isbn faculty authors' },
  { title: 'Intellectual Property Rights', url: 'intellectual-property-rights.html', category: 'Research', keywords: 'ipr patents copyrights filed granted' },
  { title: 'Research Funding', url: 'research-funding.html', category: 'Research', keywords: 'grants research funding agencies' },
  { title: 'Consultancy / Sponsored Projects', url: 'consultancy-sponsored-projects.html', category: 'Research', keywords: 'consultancy sponsored projects industry grants' },
  { title: 'Specialized Labs', url: 'specialized-labs.html', category: 'Research', keywords: 'nvidia lab gpu infrastructure workstations' },
  { title: 'Student Development and Welfare', url: 'student-development-and-welfare.html', category: 'Student Corner', keywords: 'sdw cells nss cultural sports scholarship' },
  { title: 'AiMSA (Student Association)', url: 'aimsa.html', category: 'Student Corner', keywords: 'aimsa artimas student association team events' },
  { title: 'GeeksForGeeks Campus Body', url: 'geeksforgeeks-campus-body.html', category: 'Student Corner', keywords: 'gfg geeksforgeeks coding club chapter' },
  { title: 'Abhyudaya E-Cell', url: 'abhyudaya-e-cell.html', category: 'Student Corner', keywords: 'entrepreneurship startup e-cell abhyudaya' },
  { title: 'Student Activities', url: 'student-activities.html', category: 'Student Corner', keywords: 'workshops hackathons seminars events' },
  { title: 'Student Achievement', url: 'student-achievement.html', category: 'Student Corner', keywords: 'awards winners hackathons competitions' },
  { title: 'AI/ML Pioneer Summit', url: 'ai-ml-pioneer-summit/index.html', category: 'Student Corner', keywords: 'pioneer summit conference research tracks winners' },
  { title: 'International Neural Network Society (INNS)', url: 'international-neural-network-society.html', category: 'Student Corner', keywords: 'inns neural network society chapter' },
  { title: 'AAAI Student Chapter', url: 'aaai-student-chapter.html', category: 'Student Corner', keywords: 'aaai student chapter ai community' },
  { title: 'IEEE CS Chapter', url: 'ieee-cs-chapter.html', category: 'Student Corner', keywords: 'ieee computer society chapter' },
  { title: 'IEEE CIS Chapter', url: 'ieee-cis-chapter.html', category: 'Student Corner', keywords: 'ieee computational intelligence society chapter' },
  { title: 'III Coordinator', url: 'iii-coordinator.html', category: 'Industry Interaction', keywords: 'industry institute interaction coordinator' },
  { title: 'Industry Associations', url: 'industry-associations.html', category: 'Industry Interaction', keywords: 'nvidia quantiphi muks robotics mou collaborations' },
  { title: 'Industrial Visits', url: 'industrial-visits.html', category: 'Industry Interaction', keywords: 'industrial visit field exposure' },
  { title: 'Industry Training', url: 'industry-training.html', category: 'Industry Interaction', keywords: 'salesforce quantiphi training bootcamp' },
  { title: 'Internships', url: 'internships.html', category: 'Industry Interaction', keywords: 'summer internship guidelines permission letters' },
  { title: 'Placement', url: 'placement.html', category: 'Industry Interaction', keywords: 'placements salary packages recruiters' },
  { title: 'Student Satisfaction Index', url: 'student-satisfaction-index.html', category: 'Feedback', keywords: 'ssi student satisfaction survey index' },
  { title: 'Contact', url: 'contact.html', category: 'Contact', keywords: 'contact address phone email inquiry form map' }
];

function initPortalInteractions() {
  if (window.__pccoePortalInteractionsReady) return;
  window.__pccoePortalInteractionsReady = true;
  initStickyNav();
  initHeroSlider();
  initTestimonialSlider();
  initCounters();
  initMobileNav();
  initActiveNavAndSidebar();
  initBackToTop();
  initAccessibility();
  initImageFallbacks();
  initPageTransitions();
  initGlobalSearch();
  initLightbox();
  initTableFilters();
  initContactForm();
}

document.addEventListener('DOMContentLoaded', initPortalInteractions);
document.addEventListener('pccoe:site-shell-ready', initPortalInteractions);

/* ==========================================================================
   1. STICKY NAV ELEVATION
   ========================================================================== */
function initStickyNav() {
  const nav = document.querySelector('.site-navigation');
  if (!nav) return;

  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });
}

/* ==========================================================================
   2. HERO INTERACTIVE SLIDER
   ========================================================================== */
function initHeroSlider() {
  const slides = document.querySelectorAll('.slide-item');
  const dots = document.querySelectorAll('.indicator-dot');
  const prevBtn = document.querySelector('.slider-arrow-btn.prev, .slider-clean-arrow.prev, .slider-arrow.prev');
  const nextBtn = document.querySelector('.slider-arrow-btn.next, .slider-clean-arrow.next, .slider-arrow.next');
  const sliderContainer = document.querySelector('.hero-slider');
  const captionEl = document.getElementById('slideCaptionText');

  if (!slides.length) return;

  let currentSlide = 0;
  let slideInterval = null;
  const slideDuration = 5000;

  function showSlide(index) {
    slides.forEach((s, i) => s.classList.toggle('active', i === index));
    dots.forEach((d, i) => d.classList.toggle('active', i === index));
    if (captionEl) {
      const activeSlide = slides[index];
      const cap = activeSlide.getAttribute('data-caption') || activeSlide.querySelector('img')?.alt || '';
      if (cap) captionEl.textContent = cap;
    }
    currentSlide = index;
  }

  function nextSlide() {
    showSlide((currentSlide + 1) % slides.length);
  }

  function prevSlide() {
    showSlide((currentSlide - 1 + slides.length) % slides.length);
  }

  function startAutoplay() {
    stopAutoplay();
    slideInterval = setInterval(nextSlide, slideDuration);
  }

  function stopAutoplay() {
    if (slideInterval) clearInterval(slideInterval);
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      nextSlide();
      startAutoplay();
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      prevSlide();
      startAutoplay();
    });
  }

  dots.forEach((dot, idx) => {
    dot.addEventListener('click', () => {
      showSlide(idx);
      startAutoplay();
    });
  });

  if (sliderContainer) {
    sliderContainer.addEventListener('mouseenter', stopAutoplay);
    sliderContainer.addEventListener('mouseleave', startAutoplay);

    let touchStartX = 0;
    sliderContainer.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
      stopAutoplay();
    }, { passive: true });

    sliderContainer.addEventListener('touchend', (e) => {
      const touchEndX = e.changedTouches[0].screenX;
      if (touchStartX - touchEndX > 50) nextSlide();
      else if (touchEndX - touchStartX > 50) prevSlide();
      startAutoplay();
    }, { passive: true });
  }

  showSlide(0);
  startAutoplay();
}

/* ==========================================================================
   3. TESTIMONIAL SLIDER
   ========================================================================== */
function initTestimonialSlider() {
  const track = document.querySelector('.testimonial-track');
  const pages = document.querySelectorAll('.testimonial-slide-page');
  const prevBtn = document.querySelector('.testi-nav-btn.prev');
  const nextBtn = document.querySelector('.testi-nav-btn.next');
  const bullets = document.querySelectorAll('.testi-bullet');

  if (!track || !pages.length) return;

  let currentPage = 0;

  function updateTestimonials(pageIndex) {
    track.style.transform = `translateX(-${pageIndex * 100}%)`;
    bullets.forEach((b, i) => b.classList.toggle('active', i === pageIndex));
    currentPage = pageIndex;
  }

  if (nextBtn) {
    nextBtn.addEventListener('click', () => updateTestimonials((currentPage + 1) % pages.length));
  }
  if (prevBtn) {
    prevBtn.addEventListener('click', () => updateTestimonials((currentPage - 1 + pages.length) % pages.length));
  }
  bullets.forEach((bullet, idx) => {
    bullet.addEventListener('click', () => updateTestimonials(idx));
  });
}

/* ==========================================================================
   4. ANIMATED KPI COUNTERS
   ========================================================================== */
function initCounters() {
  const counters = document.querySelectorAll('.metric-number');
  if (!counters.length) return;

  let animated = false;

  function countUp(el) {
    const target = parseInt(el.getAttribute('data-target'), 10);
    if (Number.isNaN(target)) return;
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1600;
    const startTime = performance.now();

    function update(currentTime) {
      const progress = Math.min((currentTime - startTime) / duration, 1);
      const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
      const current = Math.floor(ease * target);
      el.textContent = `${prefix}${current}${suffix}`;
      if (progress < 1) requestAnimationFrame(update);
      else el.textContent = `${prefix}${target}${suffix}`;
    }

    requestAnimationFrame(update);
  }

  const metricsSection = document.querySelector('.metrics-section');
  if (!metricsSection || !('IntersectionObserver' in window)) {
    counters.forEach(countUp);
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting && !animated) {
        animated = true;
        counters.forEach(countUp);
      }
    });
  }, { threshold: 0.25 });

  observer.observe(metricsSection);
}

/* ==========================================================================
   5. MOBILE NAVIGATION & SUBMENUS
   ========================================================================== */
function initMobileNav() {
  const siteNav = document.querySelector('.site-navigation');
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const closeBtn = document.querySelector('.mobile-drawer-close');
  const navDrawer = document.querySelector('.nav-links-wrapper');
  const navItems = document.querySelectorAll('.nav-item');

  if (!toggleBtn || !navDrawer) return;

  let backdrop = document.querySelector('.mobile-backdrop');
  if (!backdrop) {
    backdrop = document.createElement('div');
    backdrop.className = 'mobile-backdrop';
    backdrop.style.cssText = 'position:fixed;inset:0;background:rgba(4,24,44,0.55);z-index:1040;display:none;';
    document.body.appendChild(backdrop);
  }

  function openDrawer() {
    navDrawer.classList.add('open');
    if (siteNav) siteNav.classList.add('drawer-open');
    backdrop.style.display = 'block';
    document.body.style.overflow = 'hidden';
    toggleBtn.setAttribute('aria-expanded', 'true');
  }

  function closeDrawer() {
    navDrawer.classList.remove('open');
    if (siteNav) siteNav.classList.remove('drawer-open');
    backdrop.style.display = 'none';
    document.body.style.overflow = '';
    toggleBtn.setAttribute('aria-expanded', 'false');
  }

  toggleBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    navDrawer.classList.contains('open') ? closeDrawer() : openDrawer();
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      closeDrawer();
    });
  }

  backdrop.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && navDrawer.classList.contains('open')) closeDrawer();
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 992 && navDrawer.classList.contains('open')) closeDrawer();
  });

  navItems.forEach(item => {
    const dropdown = item.querySelector('.nav-dropdown');
    const trigger = item.querySelector('.nav-link-btn');
    if (dropdown && trigger) {
      trigger.addEventListener('click', (e) => {
        if (window.innerWidth <= 992) {
          e.preventDefault();
          const isOpen = item.classList.toggle('open');
          trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
      });
    } else if (trigger) {
      trigger.addEventListener('click', () => {
        if (window.innerWidth <= 992) closeDrawer();
      });
    }
  });

  navDrawer.querySelectorAll('.dropdown-item-link').forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth <= 992) closeDrawer();
    });
  });
}

/* ==========================================================================
   6. ACTIVE NAV & SITEMAP SIDEBAR ACCORDION
   ========================================================================== */
function initActiveNavAndSidebar() {
  const rawPathname = decodeURIComponent(window.location.pathname || '/');
  const rawParts = rawPathname.split('/').filter(Boolean).map(s => s.toLowerCase());
  const normParts = rawParts.slice();
  const lastPart = normParts[normParts.length - 1] || '';

  if (!normParts.length || rawPathname.endsWith('/') || lastPart === 'ai-ml-pioneer-summit') {
    normParts.push('index.html');
  }
  const currentLastBase = normParts[normParts.length - 1].replace(/\.(html|php)$/i, '');
  const currentParent = (normParts[normParts.length - 2] || '');

  function linkMatches(href) {
    if (!href || href === '#' || href.startsWith('http://') || href.startsWith('https://')) return false;
    const cleanHref = href.split('#')[0].split('?')[0].replace(/^\.\//, '').toLowerCase();
    const hrefParts = cleanHref.split('/').filter(Boolean);
    if (!hrefParts.length) return false;

    const hrefLastBase = hrefParts[hrefParts.length - 1].replace(/\.(html|php)$/i, '');
    if (hrefParts.length > 1) {
      if (normParts.length < hrefParts.length) return false;
      const slice = normParts.slice(normParts.length - hrefParts.length);
      return slice.every((seg, i) => {
        const s = seg.replace(/\.(html|php)$/i, '');
        const h = hrefParts[i].replace(/\.(html|php)$/i, '');
        return s === h;
      });
    }

    // Root-level links (e.g. index.html) must not match inside nested subdirectories like ai-ml-pioneer-summit/
    if (currentParent === 'ai-ml-pioneer-summit') return false;
    return Boolean(hrefLastBase && hrefLastBase === currentLastBase);
  }

  // Highlight top navbar
  document.querySelectorAll('.site-navigation a.nav-link-btn, .site-navigation a.dropdown-item-link').forEach(link => {
    if (linkMatches(link.getAttribute('href'))) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
      const navItem = link.closest('.nav-item');
      if (navItem) navItem.classList.add('active');
    }
  });

  // Highlight & expand sitemap sidebar accordion
  const sidebar = document.querySelector('.sitemap-accordion');
  if (sidebar) {
    let anyMatched = false;
    sidebar.querySelectorAll('.sitemap-direct-link, .sitemap-sublink').forEach(link => {
      if (linkMatches(link.getAttribute('href'))) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
        anyMatched = true;
        const group = link.closest('.sitemap-group');
        if (group) {
          group.classList.add('open', 'active');
          const btn = group.querySelector('.sitemap-group-btn');
          if (btn) btn.setAttribute('aria-expanded', 'true');
        }
      }
    });

    // If on home page and no group opened, keep everything tidy; bind accordion clicks
    sidebar.querySelectorAll('.sitemap-group-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const group = btn.closest('.sitemap-group');
        if (!group) return;
        const willOpen = !group.classList.contains('open');
        sidebar.querySelectorAll('.sitemap-group.open').forEach(other => {
          if (other !== group) {
            other.classList.remove('open');
            const otherBtn = other.querySelector('.sitemap-group-btn');
            if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
          }
        });
        group.classList.toggle('open', willOpen);
        btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      });
    });

    if (!anyMatched && currentLastBase === 'index' && currentParent !== 'ai-ml-pioneer-summit') {
      const homeLink = sidebar.querySelector('.sitemap-direct-link[href*="index"]');
      if (homeLink) homeLink.classList.add('active');
    }
  }
}

/* ==========================================================================
   7. BACK TO TOP BUTTON
   ========================================================================== */
function initBackToTop() {
  const btn = document.querySelector('.back-to-top-btn');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 350);
  }, { passive: true });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/* ==========================================================================
   8. ACCESSIBILITY CONTROLS
   ========================================================================== */
function initAccessibility() {
  const fontInc = document.getElementById('fontIncrease');
  const fontDec = document.getElementById('fontDecrease');
  const fontReset = document.getElementById('fontReset');
  const contrastToggle = document.getElementById('contrastToggle');

  const MIN_SCALE = 86;
  const MAX_SCALE = 121;
  const STEP = 7;

  let currentScale = parseInt(localStorage.getItem('pccoeAimlFontScale') || '100', 10);
  if (Number.isNaN(currentScale) || currentScale < MIN_SCALE || currentScale > MAX_SCALE) {
    currentScale = 100;
  }

  function applyScale(scale) {
    currentScale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, scale));
    document.documentElement.style.fontSize = currentScale === 100 ? '' : `${currentScale}%`;
    localStorage.setItem('pccoeAimlFontScale', String(currentScale));
  }

  function applyContrast(enabled) {
    document.body.classList.toggle('contrast-high', enabled);
    if (contrastToggle) {
      contrastToggle.classList.toggle('active', enabled);
      contrastToggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
    }
    localStorage.setItem('pccoeAimlContrastHigh', enabled ? '1' : '0');
  }

  applyScale(currentScale);
  applyContrast(localStorage.getItem('pccoeAimlContrastHigh') === '1');

  if (fontInc) fontInc.addEventListener('click', () => applyScale(currentScale + STEP));
  if (fontDec) fontDec.addEventListener('click', () => applyScale(currentScale - STEP));
  if (fontReset) {
    fontReset.addEventListener('click', () => {
      applyScale(100);
      applyContrast(false);
    });
  }
  if (contrastToggle) {
    contrastToggle.addEventListener('click', () => {
      applyContrast(!document.body.classList.contains('contrast-high'));
    });
  }
}

/* ==========================================================================
   9. IMAGE FALLBACKS
   ========================================================================== */
function initImageFallbacks() {
  document.querySelectorAll('img').forEach(img => {
    img.addEventListener('error', function () {
      if (this.dataset.fallbackApplied) return;
      this.dataset.fallbackApplied = 'true';
      const altText = this.alt || 'PCCOE CSE (AI & ML)';
      this.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="260" viewBox="0 0 400 260"><rect fill="%23073860" width="100%" height="100%"/><text fill="%23ffffff" x="50%" y="44%" font-family="sans-serif" font-weight="bold" font-size="17" text-anchor="middle">PCCOE CSE (AI %26 ML)</text><text fill="%23fbbf24" x="50%" y="60%" font-family="sans-serif" font-size="12" text-anchor="middle">${encodeURIComponent(altText.slice(0, 42))}</text></svg>`;
    });
  });
}

/* ==========================================================================
   10. SEAMLESS PAGE TRANSITIONS
   ========================================================================== */
function initPageTransitions() {
  const content = document.querySelector('main') || document.querySelector('.page-content-wrapper');

  document.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (!link) return;

    const href = link.getAttribute('href');
    const target = link.getAttribute('target');
    if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:') || target === '_blank') {
      return;
    }

    const isInternal = !href.startsWith('http://') && !href.startsWith('https://') && !href.startsWith('//');
    if (!isInternal || href.toLowerCase().endsWith('.pdf')) return;

    const currentPath = window.location.pathname.replace(/^\//, '').toLowerCase();
    const cleanHref = href.split('#')[0].split('?')[0].replace(/^\.\//, '').toLowerCase();
    if (href.includes('#') && (!cleanHref || currentPath.endsWith(cleanHref))) return;

    if (document.startViewTransition) return;

    e.preventDefault();
    if (content) content.classList.add('page-transitioning');
    setTimeout(() => {
      window.location.href = href;
    }, 150);
  });
}

/* ==========================================================================
   11. GLOBAL SEARCH MODAL (#searchModal, Ctrl+K)
   ========================================================================== */
function initGlobalSearch() {
  const modalEl = document.getElementById('searchModal');
  const inputEl = document.getElementById('globalSearchInput');
  const resultsEl = document.getElementById('globalSearchResults');
  if (!modalEl || !inputEl || !resultsEl || typeof bootstrap === 'undefined') return;

  const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);

  function renderResults(query) {
    const q = query.toLowerCase().trim();
    const matches = AIML_PAGES_INDEX.filter(p =>
      !q || p.title.toLowerCase().includes(q) || p.category.toLowerCase().includes(q) || p.keywords.toLowerCase().includes(q)
    ).slice(0, 12);

    if (!matches.length) {
      resultsEl.innerHTML = '<div class="text-center text-muted py-4"><i class="fa-solid fa-circle-info me-1"></i> No matching pages found for "' + query.replace(/</g, '&lt;') + '".</div>';
      return;
    }

    resultsEl.innerHTML = matches.map(item => `
      <a href="${item.url}" class="search-result-item">
        <div>
          <div class="fw-bold" style="color: var(--pccoe-navy-darkest); font-size: 0.92rem;">${item.title}</div>
          <div class="small text-muted">${item.url}</div>
        </div>
        <span class="search-result-cat">${item.category}</span>
      </a>
    `).join('');
  }

  document.querySelectorAll('.trigger-search-modal').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      renderResults(inputEl.value);
      modalInstance.show();
    });
  });

  modalEl.addEventListener('shown.bs.modal', () => {
    inputEl.focus();
    inputEl.select();
  });

  inputEl.addEventListener('input', () => renderResults(inputEl.value));

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      renderResults(inputEl.value);
      modalInstance.show();
    }
  });
}

/* ==========================================================================
   12. INTERACTIVE LIGHTBOX MODAL (#lightboxModal)
   ========================================================================== */
function initLightbox() {
  const modalEl = document.getElementById('lightboxModal');
  const imgEl = document.getElementById('lightboxImage');
  const captionEl = document.getElementById('lightboxCaption');
  if (!modalEl || !imgEl || typeof bootstrap === 'undefined') return;

  const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);

  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-lightbox-src], .aiml-gallery-card');
    if (!trigger) return;
    if (e.target.closest('a[href]:not([data-lightbox-src])')) return;

    const img = trigger.querySelector('img');
    const src = trigger.getAttribute('data-lightbox-src') || (img ? img.src : '');
    const caption = trigger.getAttribute('data-lightbox-caption') || (trigger.querySelector('.aiml-gallery-caption')?.textContent?.trim()) || (img ? img.alt : '');
    if (!src) return;

    e.preventDefault();
    imgEl.src = src;
    imgEl.alt = caption || 'Gallery preview';
    if (captionEl) captionEl.textContent = caption || '';
    modalInstance.show();
  });
}

/* ==========================================================================
   13. GENERIC TABLE SEARCH & YEAR FILTER ([data-table-filter])
   ========================================================================== */
function initTableFilters() {
  document.querySelectorAll('[data-table-filter]').forEach(input => {
    const targetSelector = input.getAttribute('data-table-filter');
    const table = document.querySelector(targetSelector);
    if (!table) return;

    const countEl = document.querySelector(`[data-table-count="${targetSelector}"]`);
    const emptyEl = document.querySelector(`[data-table-empty="${targetSelector}"]`);
    const yearSelect = document.querySelector(`[data-table-year="${targetSelector}"]`);
    const rows = Array.from(table.querySelectorAll('tbody tr'));

    function applyFilter() {
      const q = input.value.toLowerCase().trim();
      const y = yearSelect ? yearSelect.value.toLowerCase().trim() : '';
      let visible = 0;

      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const rowYear = (row.getAttribute('data-year') || text).toLowerCase();
        const matchQuery = !q || text.includes(q);
        const matchYear = !y || y === 'all' || rowYear.includes(y);
        const show = matchQuery && matchYear;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
      });

      if (countEl) countEl.textContent = `Showing ${visible} of ${rows.length}`;
      if (emptyEl) {
        emptyEl.classList.toggle('d-none', visible !== 0);
        emptyEl.style.display = visible === 0 ? 'block' : 'none';
      }
    }

    input.addEventListener('input', applyFilter);
    if (yearSelect) yearSelect.addEventListener('change', applyFilter);
    applyFilter();
  });
}

/* ==========================================================================
   14. CONTACT FORM PHP-READY HANDLER (#contact-form)
   ========================================================================== */
function initContactForm() {
  const form = document.getElementById('contact-form');
  if (!form) return;

  const statusBox = form.querySelector('.status');
  form.addEventListener('submit', (e) => {
    // Allow normal POST if form has a non-empty .php action configured later
    const action = (form.getAttribute('action') || '').trim();
    if (action && action.endsWith('.php')) return;

    e.preventDefault();
    const name = (form.querySelector('#name')?.value || '').trim();
    const email = (form.querySelector('#email')?.value || '').trim();
    const subject = (form.querySelector('#subject')?.value || '').trim();
    const message = (form.querySelector('#message')?.value || '').trim();

    if (!name || !email || !message) {
      if (statusBox) {
        statusBox.innerHTML = '<div class="alert alert-danger py-2 mb-0"><i class="fa-solid fa-triangle-exclamation me-1"></i> Please fill in your name, email, and message.</div>';
      }
      return;
    }

    const mailtoHref = `mailto:head.cse@pccoepune.org?subject=${encodeURIComponent(subject || 'AIML Department Inquiry from ' + name)}&body=${encodeURIComponent(`Name: ${name}\nEmail: ${email}\n\n${message}`)}`;
    if (statusBox) {
      statusBox.innerHTML = `<div class="alert alert-success py-2 mb-0"><i class="fa-solid fa-circle-check me-1"></i> Inquiry validated! Connect a PHP mail handler on form <code>action</code> or <a href="${mailtoHref}" class="fw-bold text-decoration-underline">click here to send via email</a>.</div>`;
    }
  });
}

/* ==========================================================================
   15. REUSABLE DIRECTORY ACCORDION & SEARCH HELPERS (window.PCCOE_UI)
   ========================================================================== */
window.PCCOE_UI = {
  bindAccordion(containerSelector, expandBtnSelector, collapseBtnSelector) {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    container.addEventListener('click', (e) => {
      const btn = e.target.closest('.faculty-accordion-header');
      if (!btn || btn.dataset.accordionBound) return;
      const item = btn.closest('.faculty-accordion-item');
      if (!item) return;
      const isOpen = item.classList.toggle('open');
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    const expandBtn = expandBtnSelector ? document.querySelector(expandBtnSelector) : null;
    const collapseBtn = collapseBtnSelector ? document.querySelector(collapseBtnSelector) : null;

    if (expandBtn) {
      expandBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach(item => {
          item.classList.add('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'true');
        });
      });
    }

    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach(item => {
          item.classList.remove('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'false');
        });
      });
    }
  },

  bindSearchFilter({ inputSelector, itemSelector, emptySelector, countSelector, totalLabel = 'Items' }) {
    const input = document.querySelector(inputSelector);
    if (!input) return;
    const items = Array.from(document.querySelectorAll(itemSelector));
    const emptyEl = emptySelector ? document.querySelector(emptySelector) : null;
    const countEl = countSelector ? document.querySelector(countSelector) : null;

    input.addEventListener('input', () => {
      const q = input.value.toLowerCase().trim();
      let visible = 0;
      items.forEach(el => {
        const match = !q || el.textContent.toLowerCase().includes(q);
        el.style.display = match ? '' : 'none';
        if (match) visible++;
      });
      if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
      if (countEl) countEl.innerHTML = `Showing <span class="text-primary fw-bold">${visible}</span> of ${items.length} ${totalLabel}`;
    });
  }
};
