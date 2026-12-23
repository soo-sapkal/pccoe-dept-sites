/**
 * PCCOE Department of Computer Science & Engineering (AI & ML)
 * Frontend Interactions, Navigation, Filters & Accessibility Controller
 */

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
   6. ACTIVE NAV & SITEMAP SIDEBAR ACCORDION
   ========================================================================== */
function initActiveNavAndSidebar() {
  const rawPathname = decodeURIComponent(window.location.pathname || '/');
  const rawParts = rawPathname.split('/').filter(Boolean).map(s => s.toLowerCase());
  const normParts = rawParts.slice();
  const lastPart = normParts[normParts.length - 1] || '';

  if (!normParts.length || rawPathname.endsWith('/') || lastPart === 'ai-ml-pioneer-summit') {
    normParts.push('index.php');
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

    // Root-level links (e.g. index.php) must not match inside nested subdirectories like ai-ml-pioneer-summit/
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

  // Legacy groups start collapsed even when the current link is inside one.
  const buttons = document.querySelectorAll('.sitemap-group-btn');
  buttons.forEach(button => button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    buttons.forEach(other => {
      const show = other === button && open;
      other.closest('.sitemap-group').classList.toggle('open', show);
      other.setAttribute('aria-expanded', String(show));
    });
  }));
}

/* ==========================================================================
   7. BACK TO TOP BUTTON
   ========================================================================== */
function initBackToTop() {
  const btn = document.getElementById('backToTop') || document.querySelector('.back-to-top-btn');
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
   11. INTERACTIVE LIGHTBOX MODAL (#lightboxModal)
   ========================================================================== */
function initLightbox() {
  const modalEl = document.getElementById('lightboxModal');
  const imgEl = document.getElementById('lightboxImage');
  const captionEl = document.getElementById('lightboxCaption');
  const zoomBtn = document.getElementById('lightboxZoomBtn');
  const openOrigEl = document.getElementById('lightboxOpenOriginal');
  if (!modalEl || !imgEl || typeof bootstrap === 'undefined') return;

  const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
  let isZoomed = false;

  function setZoom(zoomed) {
    isZoomed = zoomed;
    if (zoomed) {
      imgEl.style.maxHeight = 'none';
      imgEl.style.width = '150%';
      imgEl.style.maxWidth = 'none';
      imgEl.style.cursor = 'zoom-out';
      if (zoomBtn) zoomBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass-minus me-1"></i> <span>Reset</span>';
    } else {
      imgEl.style.maxHeight = '76vh';
      imgEl.style.width = '';
      imgEl.style.maxWidth = '';
      imgEl.style.cursor = 'zoom-in';
      if (zoomBtn) zoomBtn.innerHTML = '<i class="fa-solid fa-magnifying-glass-plus me-1"></i> <span>Zoom</span>';
    }
  }

  if (zoomBtn) {
    zoomBtn.addEventListener('click', () => setZoom(!isZoomed));
  }
  imgEl.addEventListener('click', () => setZoom(!isZoomed));
  modalEl.addEventListener('hidden.bs.modal', () => setZoom(false));

  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-lightbox-src], .aiml-gallery-card');
    if (!trigger) return;
    if (e.target.closest('a[href]:not([data-lightbox-src]), button:not([data-lightbox-src])')) return;

    const img = trigger.querySelector('img');
    const src = trigger.getAttribute('data-lightbox-src') || (img ? img.src : '');
    const caption = trigger.getAttribute('data-lightbox-caption') || (trigger.querySelector('.aiml-gallery-caption')?.textContent?.trim()) || (img ? img.alt : '');
    if (!src) return;

    e.preventDefault();
    setZoom(false);
    imgEl.src = src;
    imgEl.alt = caption || 'Gallery preview';
    if (captionEl) captionEl.textContent = caption || '';
    if (openOrigEl) openOrigEl.href = src;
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
