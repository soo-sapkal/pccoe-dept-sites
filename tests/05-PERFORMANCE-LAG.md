# 05 — PERFORMANCE, LAG & SMOOTHNESS

Use Lighthouse (mobile + desktop), Chrome DevTools Performance panel, and `PerformanceObserver`. Run on **at least**: index, faculty-profile, art-circle, etsa-isf-activities, ieee-sps-chapter, syllabi, downloads, publications-patents, contact, btech-entc (the heaviest pages), then a quick Lighthouse on the remaining 18. Run each 3 times, report the **median**.

Profiles: **Mobile** (Moto G Power-class, Slow 4G / Fast 4G, 4× CPU) and **Desktop** (no throttle).

---
## P-CWV — Core Web Vitals targets
| Metric | Good | Needs work | Poor |
|---|---|---|---|
| LCP | ≤ 2.5 s | ≤ 4 s | > 4 s |
| INP | ≤ 200 ms | ≤ 500 ms | > 500 ms |
| CLS | ≤ 0.1 | ≤ 0.25 | > 0.25 |
| FCP | ≤ 1.8 s | ≤ 3 s | > 3 s |
| TBT | ≤ 200 ms | ≤ 600 ms | > 600 ms |
| TTFB | ≤ 0.8 s | ≤ 1.8 s | > 1.8 s |
- [ ] P-CWV-01 Record all six metrics + Lighthouse Performance score per page (mobile & desktop).
- [ ] P-CWV-02 Identify the **LCP element** per page (hero image? logo?). Hero image must not be lazy-loaded; should be preloaded/priority.
- [ ] P-CWV-03 Identify the **layout-shift sources** (images without dimensions, fonts, late-injected header, slider).
- [ ] P-CWV-04 Lighthouse Accessibility / Best Practices / SEO scores recorded (details in file 06).

## P-LOAD — Page weight & requests
- [ ] P-LOAD-01 Total transferred bytes and request count per page. Flag pages > 3 MB or > 80 requests (WARN); > 6 MB (FAIL).
- [ ] P-LOAD-02 Largest 10 resources per heavy page; list image sizes; flag unoptimized images.
- [ ] P-LOAD-03 Render-blocking resources: CSS/JS in `<head>` without `defer`/`async`; Bootstrap JS and `main.js` should be `defer` or at end of body.
- [ ] P-LOAD-04 Gzip/Brotli compression on HTML/CSS/JS (check `content-encoding`).
- [ ] P-LOAD-05 Caching headers on static assets (`cache-control`/ETag) – INFO.
- [ ] P-LOAD-06 Third-party cost: Google Fonts, YouTube iframe (should be lazy / facade), Maps iframes (lazy). Measure their JS/KB cost.
- [ ] P-LOAD-07 Pages with 40+ images (faculty-profile 44, etsa-isf-activities 42, ieee-sps-chapter 43, art-circle 27): confirm lazy-loading — initial load should fetch only above-the-fold images.
- [ ] P-LOAD-08 DOM size: nodes < 1,500 ideal, > 3,000 WARN, > 5,000 FAIL. Max DOM depth < 32. (faculty-profile.html is ~120 KB — check specifically.)
- [ ] P-LOAD-09 HTML duplication: header/sidebar/footer inlined into every page (~20 KB each) → INFO for maintainability/caching.

## P-RUNTIME — Runtime smoothness (the "lag" checks)
- [ ] P-RUNTIME-01 **Scroll jank:** record a Performance trace while scrolling the full page on index, faculty-profile, art-circle, etsa-isf-activities (mobile 4× CPU). Frame rate ≥ 55 fps typical; no long tasks > 50 ms during scroll; no forced reflow spikes.
- [ ] P-RUNTIME-02 **Scroll listeners:** `main.js` attaches `scroll` handlers (sticky nav, back-to-top). Verify they are cheap (no layout thrash) and ideally `passive`/throttled. Record scripting time per scroll second.
- [ ] P-RUNTIME-03 **Hero slider** auto-play: transitions smooth (60 fps, uses transform/opacity not width/left), no CPU > 30 % idle when static.
- [ ] P-RUNTIME-04 **Marquee**: CSS transform animation, GPU-friendly; check idle CPU, battery impact; paused when tab hidden/off-screen.
- [ ] P-RUNTIME-05 **Counters** animate without dropping frames; `requestAnimationFrame` completes within ~900 ms.
- [ ] P-RUNTIME-06 **Sticky nav** shrink/shadow transition causes no layout shift of content below.
- [ ] P-RUNTIME-07 **Live filters:** type quickly in each filter input on the largest dataset (faculty-profile cards, downloads rows, journals table). Measure input→DOM-update latency; ≤ 100 ms desired; flag > 200 ms. Hold a key down: no input stutter.
- [ ] P-RUNTIME-08 **Accordions** (collapsibles + sidebar): open/close animation smooth; no layout thrashing on pages with large content; "Expand all" with many panels < 300 ms.
- [ ] P-RUNTIME-09 **Lightbox:** open delay < 150 ms; large image decode doesn't freeze UI; repeated open/close 30× doesn't increase JS heap (DevTools Memory: growth < 10 %).
- [ ] P-RUNTIME-10 **Search modal:** opens < 150 ms; typing in search updates results < 50 ms.
- [ ] P-RUNTIME-11 **Hover/dropdown:** nav dropdown appears instantly; transitions ≤ 250 ms; no flicker.
- [ ] P-RUNTIME-12 **CSS cost:** `backdrop-filter`, large `box-shadow`s, `filter: blur`, many gradients/animations on low-end device → check paint time; flag any with > 16 ms paint.
- [ ] P-RUNTIME-13 **Resize performance:** drag window between 320 and 1920 — no stuttering, no layout "stairs".
- [ ] P-RUNTIME-14 **Animations idle load:** with page idle for 30 s, CPU usage in Task Manager should be near 0 (except visible slider/marquee).
- [ ] P-RUNTIME-15 **Memory:** open index → navigate through all 28 pages → heap stable (static MPA, so resets per page; check for leaks on long-lived index with slider running 5 min).
- [ ] P-RUNTIME-16 **Long tasks:** list all tasks > 50 ms at load; attribute to script; main-thread blocking time per page.
- [ ] P-RUNTIME-17 **Tab visibility:** auto-slide/counters don't burn CPU while the tab is hidden (`visibilitychange`).

## P-NET — Network conditions
- [ ] P-NET-01 Slow 3G: page becomes readable (text) before images; nav usable within 5 s; no blank screen > 3 s.
- [ ] P-NET-02 Fast 4G: LCP numbers above.
- [ ] P-NET-03 Offline mid-session: no JS crash when an image/iframe fails.
- [ ] P-NET-04 Navigation between pages: back/forward uses bfcache (check `pageshow` persisted; INFO if `unload`/`beforeunload` handlers block it).
- [ ] P-NET-05 HTTP/2 or HTTP/3 enabled on host (INFO, after deploy).

## P-LOAD-TEST — Light stress
- [ ] P-STRESS-01 Rapid-click every interactive component (sliders, dropdowns, accordions, filters, lightbox) 30× in 5 s → no freezes, stuck states, console errors.
- [ ] P-STRESS-02 Open 10 tabs of heavy pages at once → each still renders.
- [ ] P-STRESS-03 Throttle CPU 6× and repeat P-RUNTIME-01/07 → still usable (< 100 ms input delay on filters is ideal; otherwise WARN).

## P-REPORT — Performance table to fill
| Page | Device | Perf score | LCP | FCP | CLS | TBT | INP | Weight (MB) | Requests | DOM nodes | Verdict |
|---|---|---|---|---|---|---|---|---|---|---|---|
| (one row per page × device) | | | | | | | | | | | |

Finish with **Top 10 heaviest resources** and **Top 5 slowest interactions** across the site.
