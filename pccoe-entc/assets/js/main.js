/**
 * PCCOE Department of E&TC Engineering - Master Interactive Script
 * Integrates Element 01-07 logic + Search, Filter, Lightbox & Accessibility
 */

document.addEventListener('DOMContentLoaded', () => {
  initAccessibility();
  initActiveNav();
  initSidebarAccordion();
  initStickyNav();
  initHeroSlider();
  initGlanceShowcase();
  initTestimonialsCarousel();
  initCounters();
  initAccordions();
  initTableFilters();
  initJournalScrollToggle();
  initFacultyDropdownZIndex();
  initLightbox();
  initVideoModal();
  initBackToTop();
});

/* --------------------------------------------------------------------------
   0. AUTO ACTIVE NAV & SIDEBAR HIGHLIGHTING + ACCORDION
   -------------------------------------------------------------------------- */
function initActiveNav() {
  const raw = (window.location.pathname.split('/').pop() || 'index.php').split('?')[0].split('#')[0].toLowerCase();
  const current = raw === '' ? 'index.php' : (raw.includes('.') ? raw : `${raw}.php`);
  document.querySelectorAll('.nav-item a[href], .sidebar-nav-item a[href], .sidebar-top-link[href], .sidebar-menu li a[href]').forEach(a => {
    const href = (a.getAttribute('href') || '').toLowerCase();
    if (href === current) {
      a.classList.add('active');
      a.setAttribute('aria-current', 'page');
      const navItem = a.closest('.nav-item');
      if (navItem) navItem.classList.add('active');
      const sideItem = a.closest('.sidebar-nav-item');
      if (sideItem) sideItem.classList.add('active');
      const sideMenuLi = a.closest('.sidebar-menu > li');
      if (sideMenuLi) sideMenuLi.classList.add('active');
      const accGroup = a.closest('.sidebar-acc-group');
      if (accGroup) {
        accGroup.classList.add('open');
        const trig = accGroup.querySelector('.sidebar-acc-trigger');
        if (trig) trig.setAttribute('aria-expanded', 'true');
      }
    }
  });
}

function initSidebarAccordion() {
  const triggers = document.querySelectorAll('.sidebar-acc-trigger');
  triggers.forEach(trigger => {
    trigger.addEventListener('click', () => {
      const group = trigger.closest('.sidebar-acc-group');
      if (!group) return;
      const wasOpen = group.classList.contains('open');
      // Collapse other groups to keep the sidebar compact
      document.querySelectorAll('.sidebar-acc-group.open').forEach(openGroup => {
        if (openGroup !== group) {
          openGroup.classList.remove('open');
          const t = openGroup.querySelector('.sidebar-acc-trigger');
          if (t) t.setAttribute('aria-expanded', 'false');
        }
      });
      group.classList.toggle('open', !wasOpen);
      trigger.setAttribute('aria-expanded', String(!wasOpen));
    });
  });
}

/* --------------------------------------------------------------------------
   1. STICKY NAVIGATION & MOBILE SIDEBAR DRAWER
   -------------------------------------------------------------------------- */
function initStickyNav() {
  const nav = document.querySelector('.site-navigation');
  if (!nav) return;
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });
  initMobileNav();
}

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

function initAccessibility() {
  const root = document.documentElement;
  const smaller = document.getElementById('fontDecrease');
  const reset = document.getElementById('fontReset');
  const larger = document.getElementById('fontIncrease');
  const contrast = document.getElementById('contrastToggle');
  const scaleKey = 'pccoeEntcFontScale';
  const contrastKey = 'pccoeEntcContrastHigh';

  // Blocked browser storage must not disable the controls.
  function load(key) {
    try { return localStorage.getItem(key); } catch { return null; }
  }
  function save(key, value) {
    try { localStorage.setItem(key, value); } catch { /* Current page only. */ }
  }

  let scale = 100;
  function setScale(value) {
    scale = Math.min(120, Math.max(80, value));
    root.style.fontSize = scale === 100 ? '' : scale + '%';
    if (smaller) smaller.disabled = scale === 80;
    if (larger) larger.disabled = scale === 120;
    save(scaleKey, String(scale));
  }

  function setContrast(enabled) {
    root.classList.toggle('monochrome', enabled);
    document.body.classList.toggle('high-contrast', enabled);
    if (contrast) {
      contrast.classList.toggle('active', enabled);
      contrast.setAttribute('aria-pressed', String(enabled));
    }
    save(contrastKey, enabled ? '1' : '0');
  }

  setScale(Number(load(scaleKey)) || 100);
  setContrast(load(contrastKey) === '1');
  smaller?.addEventListener('click', () => setScale(scale - 10));
  reset?.addEventListener('click', () => setScale(100));
  larger?.addEventListener('click', () => setScale(scale + 10));
  contrast?.addEventListener('click', () => setContrast(!root.classList.contains('monochrome')));
}

/* --------------------------------------------------------------------------
   3. HERO SLIDER
   -------------------------------------------------------------------------- */
function initHeroSlider() {
  const heroSlider = document.querySelector('.hero-slider');
  if (!heroSlider) return;

  const slides = heroSlider.querySelectorAll('.slide-item');
  const prevBtn = heroSlider.querySelector('.slider-arrow-btn.prev');
  const nextBtn = heroSlider.querySelector('.slider-arrow-btn.next');
  const dotsContainer = heroSlider.querySelector('.broad-slider-dots');

  if (slides.length === 0) return;

  let currentSlide = 0;
  let slideInterval = null;

  if (dotsContainer && dotsContainer.children.length === 0) {
    slides.forEach((_, idx) => {
      const dot = document.createElement('button');
      dot.className = `indicator-dot ${idx === 0 ? 'active' : ''}`;
      dot.setAttribute('aria-label', `Go to slide ${idx + 1}`);
      dot.addEventListener('click', () => {
        goToSlide(idx);
        resetAutoSlide();
      });
      dotsContainer.appendChild(dot);
    });
  }

  const dots = dotsContainer ? dotsContainer.querySelectorAll('.indicator-dot') : [];

  const slideCaptionText = document.getElementById('slideCaptionText');

  function updateSlideUI() {
    slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
    dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
    if (slideCaptionText && slides[currentSlide]?.dataset.caption) {
      slideCaptionText.textContent = slides[currentSlide].dataset.caption;
    }
  }

  function goToSlide(index) {
    currentSlide = (index + slides.length) % slides.length;
    updateSlideUI();
  }

  if (nextBtn) nextBtn.addEventListener('click', () => { goToSlide(currentSlide + 1); resetAutoSlide(); });
  if (prevBtn) prevBtn.addEventListener('click', () => { goToSlide(currentSlide - 1); resetAutoSlide(); });

  function startAutoSlide() {
    clearInterval(slideInterval);
    if (slides.length > 1) {
      slideInterval = setInterval(() => goToSlide(currentSlide + 1), 5500);
    }
  }

  function resetAutoSlide() {
    clearInterval(slideInterval);
    startAutoSlide();
  }

  heroSlider.addEventListener('mouseenter', () => clearInterval(slideInterval));
  heroSlider.addEventListener('mouseleave', startAutoSlide);
  startAutoSlide();
}

/* --------------------------------------------------------------------------
   4. TESTIMONIALS CAROUSEL
   -------------------------------------------------------------------------- */
function initTestimonialsCarousel() {
  const track = document.querySelector('.testimonial-track');
  const pages = document.querySelectorAll('.testimonial-slide-page');
  const prevBtn = document.querySelector('.testi-nav-btn.prev');
  const nextBtn = document.querySelector('.testi-nav-btn.next');
  const bullets = document.querySelectorAll('.testi-bullet');

  if (!track || pages.length === 0) return;

  let currentPage = 0;
  const updateUI = () => {
    track.style.transform = `translateX(-${currentPage * 100}%)`;
    bullets.forEach((b, i) => b.classList.toggle('active', i === currentPage));
  };

  if (nextBtn) nextBtn.addEventListener('click', () => { currentPage = (currentPage + 1) % pages.length; updateUI(); });
  if (prevBtn) prevBtn.addEventListener('click', () => { currentPage = (currentPage - 1 + pages.length) % pages.length; updateUI(); });
  bullets.forEach((b, i) => b.addEventListener('click', () => { currentPage = i; updateUI(); }));
}

/* --------------------------------------------------------------------------
   5. ANIMATED METRIC COUNTERS
   -------------------------------------------------------------------------- */
function initCounters() {
  const counters = document.querySelectorAll('.metric-number[data-target]');
  if (counters.length === 0) return;

  const animateCounter = (counter) => {
    if (counter.dataset.animated === 'true') return;
    counter.dataset.animated = 'true';
    const target = parseFloat(counter.getAttribute('data-target') || '0');
    const isDecimal = String(target).includes('.');
    const duration = 900;
    const startTime = performance.now();

    const step = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      const val = target * (1 - Math.pow(1 - progress, 3));
      counter.textContent = isDecimal ? val.toFixed(1) : String(Math.round(val));
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        counter.textContent = String(target);
      }
    };
    requestAnimationFrame(step);
  };

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.25 });
    counters.forEach(c => observer.observe(c));
  } else {
    counters.forEach(animateCounter);
  }
}

/* --------------------------------------------------------------------------
   6. COLLAPSIBLE ACCORDIONS (Element 07)
   -------------------------------------------------------------------------- */
function initAccordions() {
  document.querySelectorAll('.collapsible-header').forEach(header => {
    if (header.tagName !== 'BUTTON' && !header.hasAttribute('tabindex')) {
      header.setAttribute('tabindex', '0');
      header.setAttribute('role', 'button');
    }
    const toggleCard = () => {
      const card = header.closest('.collapsible-card');
      if (!card) return;
      const isOpen = card.classList.toggle('open');
      header.setAttribute('aria-expanded', String(isOpen));
    };
    header.addEventListener('click', toggleCard);
    header.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        toggleCard();
      }
    });
  });

  const expandAllBtn = document.getElementById('expandAllBtn');
  const collapseAllBtn = document.getElementById('collapseAllBtn');

  if (expandAllBtn) {
    expandAllBtn.addEventListener('click', () => {
      document.querySelectorAll('.collapsible-card').forEach(card => {
        card.classList.add('open');
        const hdr = card.querySelector('.collapsible-header');
        if (hdr) hdr.setAttribute('aria-expanded', 'true');
      });
      if (window.bootstrap) {
        document.querySelectorAll('.accordion .accordion-collapse').forEach(el => {
          window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).show();
        });
      }
    });
  }

  if (collapseAllBtn) {
    collapseAllBtn.addEventListener('click', () => {
      document.querySelectorAll('.collapsible-card').forEach(card => {
        card.classList.remove('open');
        const hdr = card.querySelector('.collapsible-header');
        if (hdr) hdr.setAttribute('aria-expanded', 'false');
      });
      if (window.bootstrap) {
        document.querySelectorAll('.accordion .accordion-collapse').forEach(el => {
          window.bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }).hide();
        });
      }
    });
  }
}

/* --------------------------------------------------------------------------
   7. LIVE SEARCH & FILTER FOR TABLES / CARDS
   -------------------------------------------------------------------------- */
function initTableFilters() {
  const filterStates = new Map();

  const getState = (sel) => {
    if (!filterStates.has(sel)) filterStates.set(sel, { query: '', category: 'all' });
    return filterStates.get(sel);
  };

  const applyFilter = (targetSelector, anchorEl) => {
    const state = getState(targetSelector);
    const items = document.querySelectorAll(targetSelector);
    if (!items.length) return;

    let visibleCount = 0;
    items.forEach(el => {
      const textMatch = !state.query || el.textContent.toLowerCase().includes(state.query);
      const itemCat = (el.getAttribute('data-category') || '').toLowerCase();
      const catMatch = state.category === 'all' || itemCat.split(/\s+/).includes(state.category.toLowerCase());
      const show = textMatch && catMatch;
      el.style.display = show ? '' : 'none';
      if (show) visibleCount++;
    });

    const container = anchorEl ? anchorEl.closest('.content-block-card, .content-card, section') : items[0].closest('.content-block-card, .content-card, section');
    if (container) {
      container.querySelectorAll('[data-visible-count]').forEach(cntEl => {
        cntEl.textContent = String(visibleCount);
      });
      const resetBtn = container.querySelector('.reset-filters-btn');
      if (resetBtn) {
        resetBtn.style.display = (state.query || state.category !== 'all') ? 'inline-flex' : 'none';
      }
      const targetKey = targetSelector.replace(/[^a-z0-9_-]/gi, '');
      let emptyBanner = container.querySelector(`.filter-empty-state[data-empty-for="${targetKey}"]`) || container.querySelector('.filter-empty-state');
      if (visibleCount === 0) {
        if (!emptyBanner) {
          emptyBanner = document.createElement('div');
          emptyBanner.className = 'filter-empty-state alert alert-light border text-muted text-center py-3 mt-3 mb-0 small';
          emptyBanner.setAttribute('role', 'status');
          emptyBanner.setAttribute('data-empty-for', targetKey);
          emptyBanner.innerHTML = '<i class="fa-solid fa-magnifying-glass me-2"></i>No matching records found. Clear search or choose another filter.';
          const itemWrap = items[0].closest('.journals-scroll-wrap, .bos-table-wrap, .dab-table-wrap, .entc-table-card, .pdf-grid, .pdf-download-grid, .row, table');
          const searchBar = anchorEl ? anchorEl.closest('.faculty-search-bar, .faculty-toolbar-card') : null;
          const refEl = itemWrap || searchBar;
          if (refEl && refEl.parentNode) {
            refEl.parentNode.insertBefore(emptyBanner, refEl.nextSibling);
          } else {
            container.appendChild(emptyBanner);
          }
        }
        emptyBanner.style.display = '';
      } else if (emptyBanner) {
        emptyBanner.style.display = 'none';
      }
    }
  };

  document.querySelectorAll('[data-filter-input]').forEach(input => {
    const targetSelector = input.getAttribute('data-filter-input');
    const items = document.querySelectorAll(targetSelector);
    if (!items.length) return;

    const searchWrap = input.closest('.faculty-search-box');
    const clearBtn = searchWrap ? searchWrap.querySelector('.faculty-search-clear') : null;

    const handleSearchChange = () => {
      getState(targetSelector).query = input.value.trim().toLowerCase();
      if (clearBtn) clearBtn.classList.toggle('visible', input.value.length > 0);
      applyFilter(targetSelector, input);
    };

    input.addEventListener('input', handleSearchChange);
    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        input.value = '';
        handleSearchChange();
        input.focus();
      });
    }
  });

  document.querySelectorAll('.reset-filters-btn').forEach(btn => {
    btn.style.display = 'none';
    btn.addEventListener('click', () => {
      const container = btn.closest('.content-block-card, .content-card, section');
      if (!container) return;
      container.querySelectorAll('[data-filter-input]').forEach(inp => {
        inp.value = '';
        const targetSelector = inp.getAttribute('data-filter-input');
        getState(targetSelector).query = '';
        getState(targetSelector).category = 'all';
        const clr = inp.closest('.faculty-search-box')?.querySelector('.faculty-search-clear');
        if (clr) clr.classList.remove('visible');
        container.querySelectorAll('[data-category-filter]').forEach(p => {
          p.classList.toggle('active', p.getAttribute('data-category-filter') === 'all');
        });
        applyFilter(targetSelector, btn);
      });
    });
  });

  document.querySelectorAll('[data-category-filter]').forEach(btn => {
    btn.addEventListener('click', () => {
      const group = btn.closest('[data-filter-group]');
      const targetSelector = group ? group.getAttribute('data-filter-group') : '';
      const cat = btn.getAttribute('data-category-filter') || 'all';

      if (group) {
        group.querySelectorAll('[data-category-filter]').forEach(b => b.classList.remove('active'));
      }
      btn.classList.add('active');

      getState(targetSelector).category = cat;
      applyFilter(targetSelector, group || btn);
    });
  });
}

/* --------------------------------------------------------------------------
   8. LIGHTBOX MODAL FOR PHOTO GALLERIES & TOUR VIDEO CLEANUP
   -------------------------------------------------------------------------- */
function initLightbox() {
  const modalEl = document.getElementById('lightboxModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  modalEl.classList.remove('fade');
  const imgEl = document.getElementById('lightboxImg');
  const capEl = document.getElementById('lightboxCaption');
  const modal = new bootstrap.Modal(modalEl);

  document.querySelectorAll('[data-lightbox-src]').forEach(trigger => {
    if (trigger.tagName !== 'BUTTON' && trigger.tagName !== 'A') {
      if (!trigger.hasAttribute('tabindex')) trigger.setAttribute('tabindex', '0');
      if (!trigger.hasAttribute('role')) trigger.setAttribute('role', 'button');
    }
    const openLightbox = () => {
      if (imgEl) imgEl.src = trigger.getAttribute('data-lightbox-src') || '';
      if (capEl) capEl.textContent = trigger.getAttribute('data-lightbox-caption') || '';
      modal.show();
    };
    trigger.addEventListener('click', openLightbox);
    trigger.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openLightbox();
      }
    });
  });
}

function initVideoModal() {
  const tourModal = document.getElementById('collegeTourModal');
  if (!tourModal) return;
  const ifr = tourModal.querySelector('iframe');
  if (!ifr) return;
  const savedSrc = ifr.dataset.videoSrc || ifr.getAttribute('src') || '';
  if (savedSrc && savedSrc !== 'about:blank') ifr.dataset.videoSrc = savedSrc;

  tourModal.addEventListener('show.bs.modal', () => {
    const targetSrc = ifr.dataset.videoSrc;
    if (targetSrc && ifr.getAttribute('src') !== targetSrc) {
      ifr.setAttribute('src', targetSrc);
    }
  });
  tourModal.addEventListener('hidden.bs.modal', () => {
    ifr.setAttribute('src', 'about:blank');
  });
}

/* --------------------------------------------------------------------------
   10. BACK TO TOP BUTTON
   -------------------------------------------------------------------------- */
function initBackToTop() {
  const btn = document.getElementById('backToTop') || document.querySelector('.back-to-top-btn');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 300);
  }, { passive: true });
  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/* --------------------------------------------------------------------------
   11. INTERACTIVE DEPARTMENT AT A GLANCE SHOWCASE (Home Page)
   -------------------------------------------------------------------------- */
function initGlanceShowcase() {
  const navItems = document.querySelectorAll('.glance-nav-item[data-glance-title]');
  const stageImg = document.getElementById('glanceStageImg');
  const stageBadge = document.getElementById('glanceStageBadge');
  const stageTitle = document.getElementById('glanceStageTitle');
  const stageDesc = document.getElementById('glanceStageDesc');
  const stageLink = document.getElementById('glanceStageLink');

  if (!navItems.length || !stageImg || !stageTitle) return;

  const activate = (btn) => {
    navItems.forEach(b => {
      b.classList.remove('active');
      b.setAttribute('aria-selected', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-selected', 'true');
    stageImg.src = btn.getAttribute('data-glance-img') || '';
    stageImg.alt = btn.getAttribute('data-glance-title') || '';
    if (stageBadge) stageBadge.textContent = btn.getAttribute('data-glance-badge') || '';
    stageTitle.textContent = btn.getAttribute('data-glance-title') || '';
    if (stageDesc) stageDesc.textContent = btn.getAttribute('data-glance-desc') || '';
    if (stageLink) stageLink.href = btn.getAttribute('data-glance-href') || '#';
  };

  navItems.forEach(btn => {
    btn.addEventListener('click', () => activate(btn));
  });
}

/* --------------------------------------------------------------------------
   12. JOURNALS TABLE COMPACT SCROLL / EXPAND TOGGLE (Infrastructure Page)
   -------------------------------------------------------------------------- */
function initJournalScrollToggle() {
  const toggleBtn = document.getElementById('toggleJournalsBtn');
  const scrollWrap = document.getElementById('journalsScrollWrap');
  if (!toggleBtn || !scrollWrap) return;

  toggleBtn.addEventListener('click', () => {
    const expanded = scrollWrap.dataset.expanded === 'true';
    scrollWrap.dataset.expanded = String(!expanded);
    scrollWrap.style.maxHeight = expanded ? '440px' : 'none';
    toggleBtn.innerHTML = expanded
      ? '<i class="fa-solid fa-expand me-1"></i> Expand All 27 Journals'
      : '<i class="fa-solid fa-compress me-1"></i> Compact View (10 Rows)';
  });
}

/* --------------------------------------------------------------------------
   13. FACULTY CARD DROPDOWN STACKING CONTEXT FIX
   -------------------------------------------------------------------------- */
function initFacultyDropdownZIndex() {
  document.querySelectorAll('.faculty-card').forEach(card => {
    card.addEventListener('show.bs.dropdown', () => card.classList.add('dropdown-open'));
    card.addEventListener('hide.bs.dropdown', () => card.classList.remove('dropdown-open'));
  });
}
