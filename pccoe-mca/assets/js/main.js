/**
 * PCCOE Department of Master of Computer Applications (MCA)
 * Portal Logic & Interactivity (Adapted from PCCOE Computer Engineering Design System)
 */

const MCA_PAGES_INDEX = [
  { title: 'Home', url: 'index.php', category: 'Home', keywords: 'mca home overview hod desk at a glance testimonials quick links notices' },
  { title: 'About MCA', url: 'about-mca.php', category: 'About Us', keywords: 'about mca overview 2007 intake 60 dte code 6175 sppu hod desk anjana arakerimath' },
  { title: 'Vision, Mission & PEOs', url: 'vision-mission-peo.php', category: 'About Us', keywords: 'vision mission peo program educational objectives program outcomes pos' },
  { title: 'Governance (Board of Studies)', url: 'governance.php', category: 'About Us', keywords: 'governance bos board of studies members functions minutes of meetings mom pdf' },
  { title: 'Faculty & Admin Staff', url: 'faculty.php', category: 'About Us', keywords: 'faculty teaching staff admin staff professors hod anjana arakerimath sangole chormale khurana jain borkar ukhalkar' },
  { title: 'Academics at MCA', url: 'academics.php', category: 'Academics', keywords: 'academics coordinator suchita borkar curriculum outcomes timetable mooc seminar project calendar' },
  { title: 'Learning Resources', url: 'learning-resources.php', category: 'Academics', keywords: 'learning resources videos artificial intelligence cloud computing android lectures' },
  { title: 'Research & Development', url: 'research.php', category: 'Research', keywords: 'research r&d philosophy paper publication book isbn copyright patent project smart city coursera sig data management' },
  { title: 'Student Development & Welfare', url: 'student-development.php', category: 'Student Corner', keywords: 'sdw avinash chormale psc mcasa insperia 2026 2025 2023 2020 student activities achievements satisfaction index ssi' },
  { title: 'Notices & Circulars', url: 'notices.php', category: 'Student Corner', keywords: 'notices circulars scholarship vjnt sbc obc ebc ews opac library academic session' },
  { title: 'PMA Student Chapter', url: 'pma-student-chapter.php', category: 'Student Corner', keywords: 'pma pune management association mou signing student chapter activities' },
  { title: 'Syllabus', url: 'syllabus.php', category: 'Student Corner', keywords: 'syllabus batch fymca symca regulations 2023 2024 2026 pdf download' },
  { title: 'Event Calendar', url: 'event-calendar.php', category: 'Student Corner', keywords: 'event calendar symca semester academic schedule dates fa sa exam' },
  { title: 'Training & Placement', url: 'pccoe-mca-training-and-placement.php', category: 'Placements', keywords: 'training placement tpo rajkamal sangole workday 20 lpa recruiters stats team' },
  { title: 'Alumni', url: 'alumni.php', category: 'Placements', keywords: 'alumni meet 2024 2023 photos placement coordinator contact' },
  { title: 'Admission', url: 'admission.php', category: 'Admission', keywords: 'admission dte code 6175 cet cell eligibility cutoff documents required fee structure hostel dd details' },
  { title: 'Contact Us', url: 'contact-us.php', category: 'Contact Us', keywords: 'contact address email mcadept phone 020-27653168 map inquiry form' }
];

function initPortalInteractions() {
  if (window.__pccoeMcaReady || !document.querySelector('.site-navigation')) return;
  window.__pccoeMcaReady = true;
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
  initTableFilters();
  initLightbox();
  initCollapsibleCards();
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
    if (window.scrollY > 40) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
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

  const slideCaptions = [
    'MCA Department — Pimpri Chinchwad College of Engineering',
    'Insperia — State Level Techno-Management Event',
    'PCCOE MCA Students',
    'Industry Visit & Practical Exposure',
    'PCCOE MCA Faculty Team',
    'Felicitation of Achievers'
  ];

  if (!slides.length) return;

  let currentSlide = 0;
  let slideInterval = null;
  const slideDuration = 5500;

  function showSlide(index) {
    slides.forEach((s, i) => s.classList.toggle('active', i === index));
    dots.forEach((d, i) => d.classList.toggle('active', i === index));
    if (captionEl && slideCaptions[index]) {
      captionEl.textContent = slideCaptions[index];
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
    let touchEndX = 0;
    sliderContainer.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
      stopAutoplay();
    }, { passive: true });

    sliderContainer.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      if (touchStartX - touchEndX > 50) nextSlide();
      else if (touchEndX - touchStartX > 50) prevSlide();
      startAutoplay();
    }, { passive: true });
  }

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
    nextBtn.addEventListener('click', () => {
      updateTestimonials((currentPage + 1) % pages.length);
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      updateTestimonials((currentPage - 1 + pages.length) % pages.length);
    });
  }

  bullets.forEach((bullet, idx) => {
    bullet.addEventListener('click', () => updateTestimonials(idx));
  });
}

/* ==========================================================================
   4. ANIMATED KPI COUNTERS
   ========================================================================== */
function initCounters() {
  const counters = document.querySelectorAll('.metric-number[data-target]');
  if (!counters.length) return;

  let animated = false;

  function countUp(el) {
    const rawTarget = el.getAttribute('data-target') || '0';
    const isFloat = rawTarget.includes('.');
    const target = parseFloat(rawTarget) || 0;
    const prefix = el.getAttribute('data-prefix') || '';
    const suffix = el.getAttribute('data-suffix') || '';
    const duration = 1600;
    const startTime = performance.now();

    function update(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const ease = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
      const current = ease * target;
      el.textContent = isFloat
        ? `${prefix}${current.toFixed(2)}${suffix}`
        : `${prefix}${Math.floor(current)}${suffix}`;

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        el.textContent = `${prefix}${rawTarget}${suffix}`;
      }
    }

    requestAnimationFrame(update);
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting && !animated) {
        animated = true;
        counters.forEach((counter) => countUp(counter));
      }
    });
  }, { threshold: 0.25 });

  const metricsSection = document.querySelector('.metrics-section');
  if (metricsSection) {
    observer.observe(metricsSection);
  }
}

/* ==========================================================================
   5. MOBILE NAVIGATION & SUBMENUS
   ========================================================================== */
function initMobileNav() {
  const nav = document.querySelector('.site-navigation');
  const drawer = document.getElementById('mobileNavDrawer');
  const toggle = nav?.querySelector('.mobile-menu-toggle');
  if (!drawer || !toggle) return;

  const compact = matchMedia('(max-width: 1199.98px)');
  const close = drawer.querySelector('.mobile-drawer-close');
  const backdrop = document.createElement('div');
  backdrop.className = 'mobile-backdrop';
  backdrop.hidden = true;
  document.body.append(backdrop);
  toggle.setAttribute('aria-controls', drawer.id);

  // Keep landing links navigable independently of their submenu buttons.
  const groups = [...drawer.querySelectorAll('.nav-dropdown')];
  function expand(menu, open) {
    const item = menu.parentElement;
    item.classList.toggle('open', open);
    item.querySelector('.submenu-button').setAttribute('aria-expanded', String(open));
    menu.hidden = !open;
    if (open && !compact.matches) {
      menu.style.translate = '';
      const bounds = menu.getBoundingClientRect();
      const shift = Math.max(8 - bounds.left, Math.min(0, innerWidth - 8 - bounds.right));
      menu.style.translate = shift + 'px 0';
    }
  }
  function collapseOthers(except) {
    groups.forEach(menu => { if (menu !== except) expand(menu, false); });
  }
  groups.forEach((menu, index) => {
    const item = menu.parentElement;
    const link = item.querySelector('.nav-link-btn');
    const button = document.createElement('button');
    button.className = 'submenu-button';
    button.type = 'button';
    menu.id = 'nav-group-' + index;
    button.setAttribute('aria-controls', menu.id);
    button.setAttribute('aria-label', link.textContent.trim() + ' submenu');
    button.append(link.querySelector('.dropdown-chevron'));
    link.after(button);
    expand(menu, false);
    button.addEventListener('click', () => {
      collapseOthers(menu);
      expand(menu, menu.hidden);
    });
    item.addEventListener('pointerenter', event => {
      if (!compact.matches && event.pointerType === 'mouse') {
        collapseOthers(menu);
        expand(menu, true);
      }
    });
    item.addEventListener('pointerleave', () => {
      if (!compact.matches && !item.contains(document.activeElement)) expand(menu, false);
    });
    item.addEventListener('focusout', event => {
      if (!compact.matches && !item.contains(event.relatedTarget)) expand(menu, false);
    });
  });

  const background = [];
  function setDrawer(open, restore = false) {
    collapseOthers();
    drawer.classList.toggle('open', open);
    nav.classList.toggle('drawer-open', open);
    document.documentElement.classList.toggle('nav-drawer-open', open);
    backdrop.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
    drawer.inert = compact.matches && !open;
    if (open) {
      drawer.setAttribute('role', 'dialog');
      drawer.setAttribute('aria-modal', 'true');
      drawer.setAttribute('aria-label', 'Main navigation');
      close.focus({preventScroll: true});
      // Inert only siblings along the drawer's ancestor chain.
      for (let node = drawer; node !== document.body; node = node.parentElement) {
        for (const sibling of node.parentElement.children) {
          if (sibling !== node && sibling !== backdrop && !sibling.inert) {
            sibling.inert = true;
            background.push(sibling);
          }
        }
      }
    } else {
      background.splice(0).forEach(node => { node.inert = false; });
      ['role', 'aria-modal', 'aria-label'].forEach(name => drawer.removeAttribute(name));
      if (restore) toggle.focus({preventScroll: true});
    }
  }
  toggle.addEventListener('click', () => setDrawer(true));
  close.addEventListener('click', () => setDrawer(false, true));
  backdrop.addEventListener('click', () => setDrawer(false, true));
  drawer.addEventListener('click', event => {
    if (event.target.closest('a') && compact.matches) setDrawer(false, true);
  });
  document.addEventListener('click', event => {
    if (!drawer.contains(event.target)) collapseOthers();
  });
  document.addEventListener('keydown', event => {
    const modal = drawer.classList.contains('open');
    if (event.key === 'Escape') {
      if (modal) setDrawer(false, true);
      else {
        const menu = groups.find(group => !group.hidden);
        if (menu) {
          menu.previousElementSibling.focus();
          expand(menu, false);
        }
      }
    }
    if (modal && event.key === 'Tab') {
      const stops = [...drawer.querySelectorAll('a[href],button')].filter(el => el.getClientRects().length);
      const first = stops[0], last = stops.at(-1);
      if (document.activeElement === (event.shiftKey ? first : last)) {
        event.preventDefault();
        (event.shiftKey ? last : first).focus();
      }
    }
  });
  compact.addEventListener('change', () => setDrawer(false));
  setDrawer(false);

  // Retain contact and accessibility tools on narrow screens without duplicating IDs.
  const strip = document.querySelector('.top-strip');
  if (strip) {
    const marker = document.createComment('Utility strip');
    strip.before(marker);
    const small = matchMedia('(max-width: 768px)');
    function placeStrip() {
      if (small.matches) drawer.append(strip);
      else marker.after(strip);
    }
    placeStrip();
    small.addEventListener('change', placeStrip);
  }

  const article = document.querySelector('.page-article, .main-content-stream');
  const panel = document.getElementById('department-links');
  if (panel && article) {
    const narrow = matchMedia('(max-width: 991.98px)');
    const resources = document.querySelector('.department-resources');
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'department-toggle';
    button.textContent = panel.querySelector('.sidebar-header, .card-header')?.textContent.trim() || 'Department links';
    button.setAttribute('aria-controls', panel.id);
    panel.before(button);
    function showPanel(show) {
      panel.hidden = !show;
      button.setAttribute('aria-expanded', String(show));
    }
    function layout() {
      button.hidden = !narrow.matches;
      showPanel(!narrow.matches);
      if (resources) {
        if (narrow.matches) article.after(resources);
        else panel.after(resources);
      }
    }
    button.addEventListener('click', () => showPanel(panel.hidden));
    narrow.addEventListener('change', layout);
    layout();
  }

  const ticker = document.querySelector('.spotlight-ticker-viewport');
  if (ticker) {
    const pause = document.createElement('button');
    pause.className = 'ticker-control';
    pause.type = 'button';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    function setPaused(paused) {
      ticker.classList.toggle('manual', paused);
      ticker.scrollLeft = 0;
      pause.textContent = paused ? '▶' : 'Ⅱ';
      pause.setAttribute('aria-label', (paused ? 'Resume' : 'Pause') + ' Spotlight');
    }
    pause.addEventListener('click', () => setPaused(!ticker.classList.contains('manual')));
    ticker.addEventListener('focusin', event => {
      setPaused(true);
      event.target.scrollIntoView({block: 'nearest', inline: 'nearest'});
    });
    ticker.before(pause);
    motion.addEventListener('change', () => setPaused(motion.matches));
    setPaused(motion.matches);
  }
}

/* ==========================================================================
   6. ACTIVE ROUTE HIGHLIGHTER & ACCORDION SIDEBAR (PHP + HTML Compatible)
   ========================================================================== */
function normalizeRouteName(href) {
  if (!href) return '';
  const cleaned = href.split('#')[0].split('?')[0].trim().toLowerCase();
  if (!cleaned || cleaned === './' || cleaned === '/' || cleaned === 'index.html') return 'index.php';
  const file = cleaned.split('/').pop() || 'index.php';
  return file.replace(/\.html$/i, '.php');
}

function initActiveNavAndSidebar() {
  const pathParts = decodeURIComponent(window.location.pathname).split('/').filter(Boolean);
  let currentFile = (pathParts.pop() || 'index.php').toLowerCase();
  if (!currentFile || !currentFile.includes('.')) currentFile = 'index.php';
  const currentPage = currentFile.replace(/\.html$/i, '.php');

  document.querySelectorAll('.site-navigation a.nav-link-btn, .site-navigation a.dropdown-item-link').forEach((link) => {
    const href = link.getAttribute('href');
    if (!href || href === '#' || href.startsWith('http://') || href.startsWith('https://')) return;
    if (normalizeRouteName(href) === currentPage) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
      const parentItem = link.closest('.nav-item');
      if (parentItem) parentItem.classList.add('active');
    }
  });

  const sidebarGroups = document.querySelectorAll('.sitemap-group');
  sidebarGroups.forEach((group) => {
    const btn = group.querySelector('.sitemap-group-btn');
    if (btn) {
      btn.addEventListener('click', () => {
        const isOpen = group.classList.toggle('open');
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    }
  });

  document.querySelectorAll('.sitemap-direct-link, .sitemap-sublink').forEach((link) => {
    const href = link.getAttribute('href');
    if (!href || href === '#') return;
    if (normalizeRouteName(href) === currentPage) {
      link.classList.add('active');
      link.setAttribute('aria-current', 'page');
      const group = link.closest('.sitemap-group');
      if (group) {
        group.classList.add('open', 'active');
        const btn = group.querySelector('.sitemap-group-btn');
        if (btn) btn.setAttribute('aria-expanded', 'true');
      }
    }
  });
}

/* ==========================================================================
   7. BACK TO TOP BUTTON
   ========================================================================== */
function initBackToTop() {
  const btn = document.getElementById('backToTop') || document.querySelector('.back-to-top-btn');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 350) btn.classList.add('visible');
    else btn.classList.remove('visible');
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

  let currentScale = parseInt(localStorage.getItem('pccoeMcaFontScale') || '100', 10);
  if (Number.isNaN(currentScale) || currentScale < MIN_SCALE || currentScale > MAX_SCALE) {
    currentScale = 100;
  }

  function applyScale(scale) {
    currentScale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, scale));
    document.documentElement.style.fontSize = currentScale === 100 ? '' : `${currentScale}%`;
    localStorage.setItem('pccoeMcaFontScale', String(currentScale));
  }

  function applyContrast(enabled) {
    document.body.classList.toggle('contrast-high', enabled);
    document.body.classList.toggle('high-contrast', enabled);
    if (contrastToggle) {
      contrastToggle.classList.toggle('active', enabled);
      contrastToggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
    }
    localStorage.setItem('pccoeMcaContrastHigh', enabled ? '1' : '0');
  }

  applyScale(currentScale);
  applyContrast(localStorage.getItem('pccoeMcaContrastHigh') === '1');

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
      const currentlyOn = document.body.classList.contains('contrast-high') || document.body.classList.contains('high-contrast');
      applyContrast(!currentlyOn);
    });
  }
}

/* ==========================================================================
   9. IMAGE FALLBACKS
   ========================================================================== */
function initImageFallbacks() {
  document.querySelectorAll('img').forEach((img) => {
    img.addEventListener('error', function () {
      if (this.dataset.fallbackApplied) return;
      this.dataset.fallbackApplied = 'true';
      const altText = this.alt || 'PCCOE MCA Dept';
      this.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect fill="%23092540" width="100%" height="100%"/><text fill="%23ffffff" x="50%" y="45%" font-family="sans-serif" font-weight="bold" font-size="18" text-anchor="middle">PCCOE MCA Dept</text><text fill="%23fbbf24" x="50%" y="60%" font-family="sans-serif" font-size="13" text-anchor="middle">${encodeURIComponent(altText)}</text></svg>`;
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
    if (!isInternal) return;

    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    const targetPath = href.split('#')[0].split('?')[0].split('/').pop() || 'index.html';
    if (currentPath === targetPath && href.includes('#')) return;

    if (document.startViewTransition) return;

    e.preventDefault();
    if (content) content.classList.add('page-transitioning');
    setTimeout(() => {
      window.location.href = href;
    }, 150);
  });
}

/* ==========================================================================
   11. GLOBAL PORTAL SEARCH MODAL (#searchModal, Ctrl+K)
   ========================================================================== */
function initGlobalSearch() {
  const modalEl = document.getElementById('searchModal');
  const inputEl = document.getElementById('globalSearchInput');
  const resultsEl = document.getElementById('globalSearchResults');
  if (!modalEl || !inputEl || !resultsEl || typeof bootstrap === 'undefined') return;

  const modal = new bootstrap.Modal(modalEl);

  function renderResults(query) {
    const q = (query || '').trim().toLowerCase();
    const matches = MCA_PAGES_INDEX.filter((item) => {
      if (!q) return true;
      return item.title.toLowerCase().includes(q)
        || item.category.toLowerCase().includes(q)
        || item.keywords.toLowerCase().includes(q);
    });

    if (!matches.length) {
      resultsEl.innerHTML = '<div class="alert alert-warning mb-0 small">No matching MCA portal pages found. Try keywords like <em>faculty</em>, <em>syllabus</em>, <em>notices</em>, <em>placements</em>, or <em>admission</em>.</div>';
      return;
    }

    resultsEl.innerHTML = matches.map((item) => `
      <a href="${item.url}" class="search-result-item text-decoration-none">
        <div>
          <div class="fw-bold" style="color: var(--pccoe-navy-darkest); font-size: 0.92rem;">${item.title}</div>
          <div class="text-muted small">${item.url}</div>
        </div>
        <span class="search-result-cat">${item.category}</span>
      </a>
    `).join('');
  }

  document.querySelectorAll('.trigger-search-modal').forEach((btn) => {
    btn.addEventListener('click', () => {
      renderResults(inputEl.value);
      modal.show();
    });
  });

  modalEl.addEventListener('shown.bs.modal', () => {
    inputEl.focus();
    renderResults(inputEl.value);
  });

  inputEl.addEventListener('input', () => renderResults(inputEl.value));

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      renderResults(inputEl.value);
      modal.show();
    }
  });
}

/* ==========================================================================
   12. SEARCHABLE DATA TABLES TOOLBAR (data-table-filter)
   ========================================================================== */
function initTableFilters() {
  document.querySelectorAll('[data-table-filter]').forEach((input) => {
    const targetSel = input.getAttribute('data-table-filter');
    const targetTable = document.querySelector(targetSel);
    if (!targetTable) return;

    const countEl = document.querySelector(input.getAttribute('data-table-count') || '');
    const emptyEl = document.querySelector(input.getAttribute('data-table-empty') || '');
    const rows = Array.from(targetTable.querySelectorAll('tbody tr, .important-link-item'));

    const updateFilter = () => {
      const q = input.value.toLowerCase().trim();
      let visible = 0;
      rows.forEach((row) => {
        const match = !q || row.textContent.toLowerCase().includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
      });
      if (countEl) countEl.textContent = `Showing ${visible} of ${rows.length}`;
      if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
    };

    input.addEventListener('input', updateFilter);
    updateFilter();
  });
}

/* ==========================================================================
   13. INTERACTIVE PHOTO LIGHTBOX MODAL (#lightboxModal)
   ========================================================================== */
function initLightbox() {
  const modalEl = document.getElementById('lightboxModal');
  const imgEl = document.getElementById('lightboxImage');
  const captionEl = document.getElementById('lightboxCaption');
  if (!modalEl || !imgEl || typeof bootstrap === 'undefined') return;

  const modal = new bootstrap.Modal(modalEl);

  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.mca-gallery-card, [data-lightbox-src]');
    if (!trigger) return;

    const img = trigger.querySelector('img');
    const src = trigger.getAttribute('data-lightbox-src') || (img ? img.getAttribute('src') : '');
    if (!src) return;

    const captionNode = trigger.querySelector('figcaption, .mca-gallery-caption');
    const caption = trigger.getAttribute('data-lightbox-caption')
      || (captionNode ? captionNode.textContent.trim() : (img ? img.getAttribute('alt') : ''))
      || 'PCCOE MCA Gallery';

    imgEl.src = src;
    imgEl.alt = caption;
    if (captionEl) captionEl.textContent = caption;
    modal.show();
  });
}

/* ==========================================================================
   14. COLLAPSIBLE CARDS & EXPAND / COLLAPSE ALL
   ========================================================================== */
function initCollapsibleCards() {
  const cards = document.querySelectorAll('.collapsible-card');
  if (!cards.length) return;

  cards.forEach((card) => {
    const trigger = card.querySelector('.collapsible-trigger');
    if (!trigger) return;
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const isOpen = card.classList.toggle('open');
      trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  });

  const expandAllBtn = document.getElementById('expandAllBtn');
  const collapseAllBtn = document.getElementById('collapseAllBtn');

  if (expandAllBtn) {
    expandAllBtn.addEventListener('click', () => {
      cards.forEach((card) => {
        card.classList.add('open');
        const trigger = card.querySelector('.collapsible-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', 'true');
      });
    });
  }

  if (collapseAllBtn) {
    collapseAllBtn.addEventListener('click', () => {
      cards.forEach((card) => {
        card.classList.remove('open');
        const trigger = card.querySelector('.collapsible-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      });
    });
  }
}

/* ==========================================================================
   15. PHP-READY CONTACT FORM HANDLER
   ========================================================================== */
function initContactForm() {
  const form = document.getElementById('contact-form');
  const statusEl = document.getElementById('contact-status');
  if (!form || !statusEl || form.dataset.phpSubmit === 'true') return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = (form.querySelector('[name="name"]')?.value || '').trim();
    const email = (form.querySelector('[name="email"]')?.value || '').trim();
    const subject = (form.querySelector('[name="subject"]')?.value || '').trim();
    const message = (form.querySelector('[name="message"]')?.value || '').trim();

    if (!name || !email || !subject || !message) {
      statusEl.innerHTML = '<div class="alert alert-danger py-2 px-3 mb-0 small">Please fill in all fields before sending your message.</div>';
      return;
    }

    const safeName = name.replace(/[<>&"']/g, '');
    statusEl.innerHTML = `<div class="alert alert-success py-2 px-3 mb-0 small">Thank you, ${safeName}. Your inquiry has been noted. For immediate assistance, please email <a href="mailto:mcadept@pccoepune.org" class="alert-link">mcadept@pccoepune.org</a> or call <a href="tel:02027653168" class="alert-link">020-27653168</a>.</div>`;
    form.reset();
  });
}

/* ==========================================================================
   16. REUSABLE DIRECTORY ACCORDION & SEARCH HELPERS (window.PCCOE_UI)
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
        container.querySelectorAll('.faculty-accordion-item').forEach((item) => {
          item.classList.add('open');
          const btn = item.querySelector('.faculty-accordion-header');
          if (btn) btn.setAttribute('aria-expanded', 'true');
        });
      });
    }

    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        container.querySelectorAll('.faculty-accordion-item').forEach((item) => {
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
      items.forEach((el) => {
        const match = !q || el.textContent.toLowerCase().includes(q);
        el.style.display = match ? '' : 'none';
        if (match) visible++;
      });
      if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';
      if (countEl) countEl.innerHTML = `Showing <span class="text-primary fw-bold">${visible}</span> of ${items.length} ${totalLabel}`;
    });
  }
};
