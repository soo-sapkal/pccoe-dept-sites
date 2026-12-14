/**
 * PCCOE Department of E&TC Engineering - Master Interactive Script
 * Integrates Element 01-07 logic + Search, Filter, Lightbox & Accessibility
 */

document.addEventListener('DOMContentLoaded', () => {
  initActiveNav();
  initSidebarAccordion();
  initStickyNav();
  initAccessibility();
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
  initSearchModal();
  initBackToTop();
});

/* --------------------------------------------------------------------------
   0. AUTO ACTIVE NAV & SIDEBAR HIGHLIGHTING + ACCORDION
   -------------------------------------------------------------------------- */
function initActiveNav() {
  const current = (window.location.pathname.split('/').pop() || 'index.html').toLowerCase();
  document.querySelectorAll('.nav-item a[href], .sidebar-nav-item a[href], .sidebar-top-link[href]').forEach(a => {
    const href = (a.getAttribute('href') || '').toLowerCase();
    if (href === current) {
      a.classList.add('active');
      const navItem = a.closest('.nav-item');
      if (navItem) navItem.classList.add('active');
      const sideItem = a.closest('.sidebar-nav-item');
      if (sideItem) sideItem.classList.add('active');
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
      // Close other groups so sidebar always fits inside viewport height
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
  const navContainer = nav ? nav.querySelector('.nav-container') : null;
  const navActions = navContainer ? navContainer.querySelector('.nav-actions') : null;
  const toggleBtn = document.getElementById('mobileMenuToggle');
  const navLinks = document.getElementById('navLinksWrapper');
  const isMobileViewport = () => window.innerWidth <= 991.98;

  if (navContainer && !navContainer.querySelector('.mobile-nav-brand')) {
    const mobileBrand = document.createElement('a');
    mobileBrand.href = 'index.html';
    mobileBrand.className = 'mobile-nav-brand';
    mobileBrand.innerHTML = '<i class="fa-solid fa-microchip" aria-hidden="true"></i><span>PCCOE E&amp;TC</span>';
    navContainer.prepend(mobileBrand);
  }

  if (navActions && toggleBtn && !navActions.contains(toggleBtn)) {
    navActions.appendChild(toggleBtn);
  }

  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });
  }

  let backdrop = document.querySelector('.mobile-backdrop');
  if (toggleBtn && navLinks && !backdrop) {
    backdrop = document.createElement('div');
    backdrop.className = 'mobile-backdrop';
    backdrop.style.cssText = 'position:fixed;inset:0;background:rgba(4,24,44,0.55);z-index:1051;display:none;';
    document.body.appendChild(backdrop);
  }

  let drawerCloseBtn = navLinks ? navLinks.querySelector('.mobile-drawer-close') : null;
  if (navLinks && !navLinks.querySelector('.mobile-drawer-header')) {
    const drawerHeader = document.createElement('div');
    drawerHeader.className = 'mobile-drawer-header';
    drawerHeader.innerHTML =
      '<span class="mobile-drawer-title"><i class="fa-solid fa-microchip" aria-hidden="true"></i> E&amp;TC Engg.</span>' +
      '<button type="button" class="mobile-drawer-close" aria-label="Close Navigation Menu">' +
      '<i class="fa-solid fa-xmark" aria-hidden="true"></i></button>';
    navLinks.prepend(drawerHeader);
    drawerCloseBtn = drawerHeader.querySelector('.mobile-drawer-close');
  }

  const syncDrawerAccessibility = (isOpen) => {
    if (!navLinks) return;
    if (isMobileViewport()) {
      navLinks.setAttribute('aria-hidden', String(!isOpen));
    } else {
      navLinks.removeAttribute('aria-hidden');
    }
  };

  const setDrawerState = (open, restoreFocus = false) => {
    if (!navLinks || !toggleBtn) return;
    navLinks.classList.toggle('open', open);
    if (nav) nav.classList.toggle('drawer-open', open);
    if (backdrop) backdrop.style.display = open ? 'block' : 'none';
    document.body.style.overflow = open ? 'hidden' : '';
    toggleBtn.setAttribute('aria-expanded', String(open));
    const icon = toggleBtn.querySelector('i');
    if (icon) {
      icon.classList.toggle('fa-bars', !open);
      icon.classList.toggle('fa-xmark', open);
    }
    syncDrawerAccessibility(open);
    if (open && drawerCloseBtn) {
      drawerCloseBtn.focus();
    } else if (!open && restoreFocus) {
      toggleBtn.focus();
    }
  };

  const closeMobileMenu = (restoreFocus = false) => setDrawerState(false, restoreFocus);

  syncDrawerAccessibility(false);

  if (toggleBtn && navLinks) {
    toggleBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const willOpen = !navLinks.classList.contains('open');
      setDrawerState(willOpen);
    });

    if (drawerCloseBtn) {
      drawerCloseBtn.addEventListener('click', () => closeMobileMenu(true));
    }

    if (backdrop) {
      backdrop.addEventListener('click', () => closeMobileMenu());
    }

    window.addEventListener('resize', () => {
      if (!isMobileViewport() && navLinks.classList.contains('open')) {
        closeMobileMenu();
      } else {
        syncDrawerAccessibility(navLinks.classList.contains('open'));
      }
    });

    document.addEventListener('click', (e) => {
      if (navLinks.classList.contains('open') && !navLinks.contains(e.target) && !toggleBtn.contains(e.target)) {
        closeMobileMenu();
      }
    });

    document.addEventListener('show.bs.modal', () => {
      if (navLinks.classList.contains('open')) closeMobileMenu();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (navLinks.classList.contains('open')) closeMobileMenu(true);
        document.querySelectorAll('.nav-item[data-nav-group] > .nav-link-btn').forEach(b => b.setAttribute('aria-expanded', 'false'));
        if (document.activeElement && document.activeElement.closest('.site-navigation')) {
          document.activeElement.blur();
        }
      }
    });
  }

  // Mobile submenu toggles & desktop aria-expanded sync
  document.querySelectorAll('.nav-item > .nav-link-btn').forEach(link => {
    const dropdown = link.nextElementSibling;
    const item = link.closest('.nav-item');
    if (dropdown && dropdown.classList.contains('nav-dropdown')) {
      link.addEventListener('click', (e) => {
        if (isMobileViewport()) {
          e.preventDefault();
          const shown = dropdown.classList.toggle('show');
          if (item) item.classList.toggle('open', shown);
          link.setAttribute('aria-expanded', String(shown));
        }
      });
      if (item) {
        item.addEventListener('mouseenter', () => {
          if (window.innerWidth > 991.98) link.setAttribute('aria-expanded', 'true');
        });
        item.addEventListener('mouseleave', () => {
          if (window.innerWidth > 991.98) link.setAttribute('aria-expanded', 'false');
        });
        item.addEventListener('focusin', () => {
          if (window.innerWidth > 991.98) link.setAttribute('aria-expanded', 'true');
        });
        item.addEventListener('focusout', (e) => {
          if (window.innerWidth > 991.98 && !item.contains(e.relatedTarget)) {
            link.setAttribute('aria-expanded', 'false');
          }
        });
      }
    } else {
      link.addEventListener('click', () => {
        if (isMobileViewport() && navLinks && navLinks.classList.contains('open')) {
          closeMobileMenu();
        }
      });
    }
  });

  if (navLinks) {
    navLinks.querySelectorAll('.dropdown-item-link').forEach(subLink => {
      subLink.addEventListener('click', () => {
        if (isMobileViewport() && navLinks.classList.contains('open')) {
          closeMobileMenu();
        }
      });
    });
  }
}

/* --------------------------------------------------------------------------
   2. ACCESSIBILITY CONTROLS (A-, A, A+, High Contrast)
   -------------------------------------------------------------------------- */
function initAccessibility() {
  const htmlEl = document.documentElement;
  const decreaseBtn = document.getElementById('fontDecrease');
  const resetBtn = document.getElementById('fontReset');
  const increaseBtn = document.getElementById('fontIncrease');
  const contrastBtn = document.getElementById('contrastToggle');

  let currentScale = parseFloat(localStorage.getItem('entc_font_scale') || '1');
  const applyScale = (scale) => {
    currentScale = Math.min(1.2, Math.max(0.85, scale));
    htmlEl.style.fontSize = `${16 * currentScale}px`;
    localStorage.setItem('entc_font_scale', String(currentScale));
  };

  if (currentScale !== 1) applyScale(currentScale);

  if (decreaseBtn) decreaseBtn.addEventListener('click', () => applyScale(currentScale - 0.05));
  if (resetBtn) resetBtn.addEventListener('click', () => applyScale(1));
  if (increaseBtn) increaseBtn.addEventListener('click', () => applyScale(currentScale + 0.05));

  if (localStorage.getItem('entc_high_contrast') === 'true') {
    document.body.classList.add('high-contrast');
    if (contrastBtn) contrastBtn.classList.add('active');
  }

  if (contrastBtn) {
    contrastBtn.addEventListener('click', () => {
      const active = document.body.classList.toggle('high-contrast');
      contrastBtn.classList.toggle('active', active);
      localStorage.setItem('entc_high_contrast', String(active));
    });
  }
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

  function updateSlideUI() {
    slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
    dots.forEach((d, i) => d.classList.toggle('active', i === currentSlide));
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
    });
  }

  if (collapseAllBtn) {
    collapseAllBtn.addEventListener('click', () => {
      document.querySelectorAll('.collapsible-card').forEach(card => {
        card.classList.remove('open');
        const hdr = card.querySelector('.collapsible-header');
        if (hdr) hdr.setAttribute('aria-expanded', 'false');
      });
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

    const container = anchorEl ? anchorEl.closest('.content-block-card, section') : items[0].closest('.content-block-card, section');
    if (container) {
      let emptyBanner = container.querySelector('.filter-empty-state');
      if (visibleCount === 0) {
        if (!emptyBanner) {
          emptyBanner = document.createElement('div');
          emptyBanner.className = 'filter-empty-state alert alert-light border text-muted text-center py-3 mt-3 mb-0 small';
          emptyBanner.setAttribute('role', 'status');
          emptyBanner.innerHTML = '<i class="fa-solid fa-magnifying-glass me-2"></i>No matching records found. Clear search or choose another filter.';
          const refTable = container.querySelector('.entc-table-card, .row');
          if (refTable && refTable.parentNode) {
            refTable.parentNode.insertBefore(emptyBanner, refTable.nextSibling);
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

    input.addEventListener('input', () => {
      getState(targetSelector).query = input.value.trim().toLowerCase();
      applyFilter(targetSelector, input);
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
   9. INSTANT SITEWIDE SEARCH MODAL (All 28 Sitemap Pages)
   -------------------------------------------------------------------------- */
const ENTC_PAGES_INDEX = [
  { title: 'Home - E&TC Department', url: 'index.html', cat: 'Home', keys: 'home highlights ticker vision values recruiters testimonials' },
  { title: 'About Department', url: 'about.html', cat: 'About us', keys: 'about vision mission peo po pso overview autonomy nba naac' },
  { title: 'HOD Desk', url: 'hod-desk.html', cat: 'About us', keys: 'hod head of department message dr patil desk' },
  { title: 'Infrastructure & Labs', url: 'infrastructure.html', cat: 'About us', keys: 'labs infrastructure classrooms seminar library equipment' },
  { title: 'Board of Studies (BOS)', url: 'board-of-studies.html', cat: 'About us', keys: 'bos board of studies members curriculum committee' },
  { title: 'Faculty Profile', url: 'faculty-profile.html', cat: 'People', keys: 'faculty professors assistant associate phd qualifications email' },
  { title: 'Admin Staff Profile', url: 'admin-staff.html', cat: 'People', keys: 'admin staff lab assistant technician support' },
  { title: 'Faculty & Staff Achievements', url: 'staff-achievements.html', cat: 'People', keys: 'faculty achievements awards patents nptel recognition' },
  { title: 'Staff Satisfaction Index', url: 'staff-satisfaction.html', cat: 'People', keys: 'staff satisfaction index feedback survey report' },
  { title: 'B.Tech E&TC Engineering', url: 'btech-entc.html', cat: 'Academics', keys: 'btech undergraduate intake toppers result curriculum outcomes' },
  { title: 'M.Tech E&TC Engineering', url: 'mtech-entc.html', cat: 'Academics', keys: 'mtech vlsi embedded systems postgraduate curriculum' },
  { title: 'Ph.D E&TC Engineering', url: 'phd-entc.html', cat: 'Academics', keys: 'phd research center supervisors scholars admissions' },
  { title: 'Syllabi', url: 'syllabi.html', cat: 'Academics', keys: 'syllabus syllabi curriculum 2025 2024 pattern nep autonomy' },
  { title: 'Research and Innovation', url: 'research-innovation.html', cat: 'Research', keys: 'research innovation labs projects centers excellence' },
  { title: 'Publications and Patents', url: 'publications-patents.html', cat: 'Research', keys: 'publications journals patents ieee scopus copyright' },
  { title: 'Workshops & STTP', url: 'workshops.html', cat: 'Research', keys: 'workshops fdp sttp seminars training conferences' },
  { title: 'Proposals and Funding', url: 'proposals-funding.html', cat: 'Research', keys: 'proposals funding grants aicte dst serb consultancy' },
  { title: 'IPR Cell', url: 'ipr.html', cat: 'IPR', keys: 'ipr intellectual property rights patents copyrights cell' },
  { title: 'Industry Interaction', url: 'industry-interaction.html', cat: 'Industry', keys: 'industry mous placements internships industrial visits' },
  { title: 'Student Development & Welfare', url: 'student-development-welfare.html', cat: 'Student Corner', keys: 'sdw student development welfare mentoring counseling' },
  { title: 'Student Achievements', url: 'student-achievements.html', cat: 'Student Corner', keys: 'student achievements robocon hackathons sports awards' },
  { title: 'ETSA (E&TC Student Association)', url: 'etsa.html', cat: 'Student Corner', keys: 'etsa student association festx nexus events team' },
  { title: 'Art Circle', url: 'art-circle.html', cat: 'Student Corner', keys: 'art circle cultural purushottam firodiya drama music' },
  { title: 'Student Satisfaction Index', url: 'student-satisfaction-index.html', cat: 'Student Corner', keys: 'student satisfaction index ssi survey reports 2020 2024' },
  { title: 'IEEE SPS Student Branch Chapter', url: 'ieee-sps-chapter.html', cat: 'Student Corner', keys: 'ieee sps signal processing chapter events grants' },
  { title: 'ETSA ISF Student Activities', url: 'etsa-isf-activities.html', cat: 'Student Corner', keys: 'etsa isf iete student forum activities workshops' },
  { title: 'Downloads', url: 'downloads.html', cat: 'Downloads', keys: 'downloads forms academic calendar timetable formats' },
  { title: 'Contact Us', url: 'contact.html', cat: 'Contact', keys: 'contact address phone email map akurdi pune' }
];

function initSearchModal() {
  const modalEl = document.getElementById('searchModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  modalEl.classList.remove('fade');
  const searchModal = new bootstrap.Modal(modalEl);
  const inputEl = document.getElementById('siteSearchInput');
  const resultsEl = document.getElementById('searchResults');

  const renderResults = (query) => {
    if (!resultsEl) return;
    const q = (query || '').trim().toLowerCase();
    const matches = ENTC_PAGES_INDEX.filter(p =>
      !q || p.title.toLowerCase().includes(q) || p.cat.toLowerCase().includes(q) || p.keys.includes(q)
    ).slice(0, 12);

    if (matches.length === 0) {
      resultsEl.innerHTML = '<div class="text-muted text-center py-3">No matching pages found. Try keywords like faculty, syllabus, etsa, or research.</div>';
      return;
    }

    resultsEl.innerHTML = matches.map(m => `
      <a href="${m.url}" class="search-result-item">
        <div>
          <div class="fw-bold" style="color: var(--pccoe-navy); font-size: 0.92rem;">${m.title}</div>
          <small class="text-muted">${m.cat}</small>
        </div>
        <span class="badge rounded-pill" style="background: var(--pccoe-navy-subtle); color: var(--pccoe-navy);">Open <i class="fa-solid fa-arrow-right ms-1"></i></span>
      </a>
    `).join('');
  };

  document.querySelectorAll('.trigger-search-modal').forEach(btn => {
    btn.addEventListener('click', () => {
      renderResults('');
      searchModal.show();
      setTimeout(() => inputEl && inputEl.focus(), 200);
    });
  });

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      renderResults('');
      searchModal.show();
      setTimeout(() => inputEl && inputEl.focus(), 200);
    }
  });

  if (inputEl) {
    inputEl.addEventListener('input', () => renderResults(inputEl.value));
  }
}

/* --------------------------------------------------------------------------
   10. BACK TO TOP BUTTON
   -------------------------------------------------------------------------- */
function initBackToTop() {
  const btn = document.getElementById('backToTop');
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
