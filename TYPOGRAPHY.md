# Typography — PCCOE E&TC Site (Verified Font Audit)

> Verified directly against `revamped-site/assets/css/style.css`, all HTML pages in
> `revamped-site/`, `assets/js/main.js`, and `elements/index.html`.
> Every value below was read from the source; line references are exact as of this writing.

---

## 1. Font classification — what types exist on this site

| Type | Description | Used here? |
|---|---|---|
| **Sans-serif** | No decorative strokes (modern/clean) | ✅ Yes — both main typefaces |
| **Display / headline sans** | Geometric, made for headings & big numbers | ✅ Yes — Outfit |
| **Serif** | Small feet on letters (Times, Georgia) | ❌ No |
| **Monospace** | Fixed-width | ⚠️ Only `elements/index.html:266` (file-name list) |
| **System / UI font** | Built into OS (Segoe UI, Roboto) | ⚠️ Only as fallbacks in `--font-sans` |
| **Icon font** | Symbols instead of letters | ✅ Yes — Font Awesome 6.5.1 |

---

## 2. Fonts actually loaded

Loaded via Google Fonts `<link>` in every page `<head>` — **line 20** of the main pages
(e.g. `revamped-site/index.html:20`; `404.html:13` differs, see below):

```html
family=Outfit:wght@400;500;600;700;800
family=Plus+Jakarta+Sans:wght@400;500;600;700;800
```

| # | Font | Type | Source | Weights loaded | CSS variable | Used for |
|---|---|---|---|---|---|---|
| 1 | **Outfit** | Sans-serif / display | Google Fonts | 400, 500, 600, 700, 800 | `--font-display` | Headings, titles, card names, big numbers, table headers, badges |
| 2 | **Plus Jakarta Sans** | Sans-serif / body | Google Fonts | 400, 500, 600, 700, 800 | `--font-sans` | Body text, paragraphs, nav, buttons, labels |
| 3 | **Font Awesome 6.5.1** | Icon font | cdnjs CDN | solid + brands | — | All `<i class="fa-solid …">` / `fa-brands` icons |
| 4 | Inter, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif | System fallbacks | OS | — | inside `--font-sans` | Only if #1/#2 fail to load |
| 5 | `ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas` | Monospace | OS | — | — | **Only** `elements/index.html:266` (`.entry-file-item`) |
| 6 | **Inter, Playfair Display, Poppins** | — | Google Fonts | Inter 400–700; Playfair 600/700 + italic 400; Poppins 500–800 | — | ⚠️ **Loaded only by `404.html:13` and never referenced by any CSS — dead weight** (Playfair would be the only serif, but it never renders) |

**Font stacks** (`revamped-site/assets/css/style.css:55-56`):

```css
--font-sans:    'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
--font-display: 'Outfit', 'Plus Jakarta Sans', sans-serif;
```

**Base root size:** `html { font-size: 16px }` (`style.css:61`) → **1rem = 16px = 12pt**, so **pt = rem × 12**.

> Note: `Inter` appears in the `--font-sans` stack but is only downloaded on `404.html`;
> on all other pages it silently falls through to the OS system font.

---

## 3. Weights (bold or not)

| Weight | Meaning | Where it's used |
|---|---|---|
| **300** Light | — | ❌ **Not loaded and not used** (the Google Fonts URL requests 400–800 only) |
| **400** Regular | not bold | Body text, paragraphs, table cells, descriptions (default) |
| **500** Medium | slightly bold | Bootstrap default `h1–h6`, `.top-contact-item a`, `.dropdown-item-link`, `.ticker-item`, `.footer-nav-menu li a` |
| **600** Semi-bold | bold-ish | `.nav-link-btn`, `.outcome-desc-text a`, `.page-breadcrumb a`, `.sidebar-nav-item a`, `.gallery-caption`, `.coe-card` |
| **700** Bold | bold | Card sub-titles, table `thead th`, `.dept-title-text`, `.notice-title`, labels, `<strong>`, most buttons |
| **800** Extra-bold | heaviest | All Outfit display titles, page/section headings, badges, metric numbers, uppercase micro-labels |

Bootstrap 5.3.3 also supplies `h1–h6 { font-weight: 500 }` and `strong/b { font-weight: 700 }`.

**Italic:** exactly **one** element on the whole site — `.testi-quote { font-style: italic }` (`style.css:1102`).
Everything else is `normal`.

**Letter-spacing / case:** 35 rules use `text-transform: uppercase` with `letter-spacing: 0.02–0.14em`
(e.g. `.trust-title` 0.14em, `.nav-link-btn` 0.025em, `.metric-label` 0.04em) — a deliberate
"small caps label" pattern for badges, tags and eyebrow text.

---

## 4. Full list of text styles actually on the site

Sizes shown as `rem → px → pt` (at the 16px root; everything scales with the A−/A/A+ control).

### 4.1 Brand header (all Outfit / `--font-display`)

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| PCET trust line | `.trust-title` (371) | 0.8rem → 12.8px → **9.6pt** | 800 | ✅ Extra-bold, uppercase, 0.14em tracking |
| College name | `.college-name` (381) | 1.55rem → 24.8px → **18.6pt** | 800 | ✅ Extra-bold |
| Department title | `.dept-title-text` (391) | 1.08rem → 17.3px → **13pt** | 700 | ✅ Bold, uppercase |
| Accreditation ribbon | `.accreditation-ribbon` (400) | 0.78rem → 12.5px → **9.4pt** | 400 / `<strong>` 700 | mixed |

Responsive overrides: `.college-name` → 1.05rem (≤992px), 0.88rem (≤576px); `.dept-title-text` → 0.85rem / 0.74rem.

### 4.2 Top strip & navigation (Plus Jakarta Sans)

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Top strip bar | `.top-strip` (195) | 0.75rem → 12px → **9pt** | 400 | ❌ Regular |
| Contact link | `.top-contact-item a` (235) | 0.75rem → 12px → **9pt** | 500 | 🔶 Medium |
| Social icon link | `.top-social-link` (256) | 0.75rem → 12px → **9pt** | 400 | ❌ Regular |
| Admission enquiry links | `.top-enquiry-link` (267) | 0.72rem → 11.5px → **8.6pt** | 700 | ✅ Bold |
| Utility links (NIRF/AICTE) | `.top-nav-link` (288) | 0.73rem → 11.7px → **8.8pt** | 400 | ❌ Regular |
| Strip divider `\|` | `.strip-divider` (301) | 0.7rem → 11.2px → **8.4pt** | 400 | ❌ Regular |
| A− / A / A+ buttons | `.access-btn` (315) | 0.65rem → 10.4px → **7.8pt** | 700 | ✅ Bold |
| Main menu item | `.nav-link-btn` (475) | 0.74rem → 11.8px → **8.9pt** | 600 (700 active) | 🔶 Semi-bold |
| Dropdown chevron | `.dropdown-chevron` (504) | 0.62rem → 9.9px → **7.4pt** | 400 | ❌ Regular |
| Dropdown menu link | `.dropdown-item-link` (543) | 0.83rem → 13.3px → **10pt** | 500 (700 hover/active) | 🔶 Medium |
| Apply CTA button | `.nav-cta-apply` (603) | 0.72rem → 11.5px → **8.6pt** | 800 | ✅ Extra-bold, uppercase |
| Mobile hamburger | `.mobile-menu-toggle` (627) | 1.3rem → 20.8px → **15.6pt** | 400 | ❌ (icon) |

### 4.3 Ticker / spotlight strip

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Spotlight badge | `.spotlight-badge` (662) | 0.78rem → 12.5px → **9.4pt** | 800 | ✅ Extra-bold, uppercase |
| Ticker item | `.ticker-item` (705) | 0.82rem → 13.1px → **9.8pt** | 500 | 🔶 Medium |
| Ticker tag (URGENT etc.) | `.ticker-tag` (714) | 0.68rem → 10.9px → **8.2pt** | 800 | ✅ Extra-bold, uppercase |
| Ticker link | `.ticker-item a` (730) | 0.82rem → 13.1px → **9.8pt** | 600 | 🔶 Semi-bold |

### 4.4 Hero slider

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Slide tag | `.slide-caption-tag` (802) | 0.74rem → 11.8px → **8.9pt** | 800 | ✅ Extra-bold, uppercase |
| Slide title | `.slide-caption-title` (814) — Outfit | 2rem → 32px → **24pt** | 800 | ✅ Extra-bold (largest text; mobile 1.45 / 1.15 / 1.04rem) |
| Slide description | `.slide-caption-desc` (824) | 0.96rem → 15.4px → **11.5pt** | 400 | ❌ Regular (mobile 0.82rem) |
| Gold hero button | `.btn-hero-gold` (837) | 0.85rem → 13.6px → **10.2pt** | 800 | ✅ Extra-bold |
| Outline hero button | `.btn-hero-outline` (859) | 0.85rem → 13.6px → **10.2pt** | 700 | ✅ Bold |

### 4.5 Section headers & metric counters

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Marquee section title | `.marquee-title` (958) — Outfit | 1.15rem → 18.4px → **13.8pt** | 800 | ✅ Extra-bold |
| Stat pill | `.marquee-stat-pill` (969) | 0.74rem → 11.8px → **8.9pt** | 800 | ✅ Extra-bold |
| Metric icon | `.metric-icon-box` (1199) | 1.35rem → 21.6px → **16.2pt** | 400 (icon) | — |
| Metric number (counters) | `.metric-number` (1222) — Outfit | 1.85rem → 29.6px → **22.2pt** | 800 | ✅ Extra-bold (mobile 1.25rem) |
| Metric suffix (+, %) | `.metric-suffix` (1230) — Outfit | 1.15rem → 18.4px → **13.8pt** | 800 | ✅ Extra-bold |
| Metric label | `.metric-label` (1237) | 0.76rem → 12.2px → **9.1pt** | 700 | ✅ Bold, uppercase, 0.04em |
| Metric subtext | `.metric-subtext` (1246) | 0.73rem → 11.7px → **8.8pt** | 400 | ❌ Regular |

### 4.6 Cards (glance / program / faculty / lab / notice / collapsible)

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Glance badge tag | `.glance-badge-tag` (1306) | 0.68rem → 10.9px → **8.2pt** | 800 | ✅ Extra-bold, uppercase |
| Glance card title | `.glance-title` (1329) — Outfit | 1.05rem → 16.8px → **12.6pt** | 800 | ✅ Extra-bold |
| Glance text | `.glance-text` (1337) | 0.85rem → 13.6px → **10.2pt** | 400 | ❌ Regular |
| Glance button | `.glance-btn` (1344) | 0.76rem → 12.2px → **9.1pt** | 700 | ✅ Bold, uppercase |
| Program badge | `.program-badge` (1387) | 0.72rem → 11.5px → **8.6pt** | 800 | ✅ Extra-bold, uppercase |
| Program title | `.program-title` (1399) — Outfit | 1.18rem → 18.9px → **14.2pt** | 800 | ✅ Extra-bold |
| Program meta line | `.program-meta` (1407) | 0.8rem → 12.8px → **9.6pt** | 400 | ❌ Regular |
| Program feature list | `.program-features li` (1430) | 0.83rem → 13.3px → **10pt** | 400 | ❌ Regular |
| Program footer link | `.program-footer-link` (1444) | 0.84rem → 13.4px → **10.1pt** | 700 | ✅ Bold |
| Faculty name | `.faculty-name` (1486) — Outfit | 1.02rem → 16.3px → **12.2pt** | 800 | ✅ Extra-bold |
| Faculty designation | `.faculty-designation` (1494) | 0.74rem → 11.8px → **8.9pt** | 700 | ✅ Bold, uppercase |
| Faculty degree | `.faculty-degree` (1503) | 0.8rem → 12.8px → **9.6pt** | 400 | ❌ Regular |
| Faculty tag | `.faculty-tag` (1517) | 0.7rem → 11.2px → **8.4pt** | 700 | ✅ Bold |
| Faculty action button | `.faculty-btn` (1534) | 0.74rem → 11.8px → **8.9pt** | 700 | ✅ Bold, uppercase |
| Lab badge | `.lab-badge` (1591) | 0.7rem → 11.2px → **8.4pt** | 800 | ✅ Extra-bold, uppercase |
| Lab title | `.lab-title` (1611) — Outfit | 1.05rem → 16.8px → **12.6pt** (inline override 0.98rem in `infrastructure.html`) | 800 | ✅ Extra-bold |
| Lab spec list | `.lab-specs` (1619) | 0.82rem → 13.1px → **9.8pt** | 400 | ❌ Regular |
| Notice date day | `.notice-day` (1671) — Outfit | 1.15rem → 18.4px → **13.8pt** | 800 | ✅ Extra-bold |
| Notice date month | `.notice-month` (1679) | 0.64rem → 10.2px → **7.7pt** | 800 | ✅ Extra-bold, uppercase |
| Notice category tag | `.notice-category-tag` (1686) | 0.66rem → 10.6px → **7.9pt** | 800 | ✅ Extra-bold, uppercase |
| Notice title | `.notice-title` (1698) | 0.92rem → 14.7px → **11pt** | 700 | ✅ Bold |
| Notice description | `.notice-desc` (1706) | 0.8rem → 12.8px → **9.6pt** | 400 | ❌ Regular |
| Collapsible title | `.collapsible-title` (1803) — Outfit | 1.02rem → 16.3px → **12.2pt** | 800 | ✅ Extra-bold |
| Collapsible meta tag | `.collapsible-meta-tag` (1811) | 0.7rem → 11.2px → **8.4pt** | 800 | ✅ Extra-bold, uppercase |
| Outcome code tag (PO/PSO) | `.outcome-code-tag` (1864) — Outfit | 0.78rem → 12.5px → **9.4pt** | 800 | ✅ Extra-bold, uppercase |
| Outcome description | `.outcome-desc-text` (1876) | 0.86rem → 13.8px → **10.3pt** | 400, links 600 | ❌ / links 🔶 |
| About action title | `.about-action-title` (2627) — Outfit | 0.94rem → 15px → **11.3pt** | 800 | ✅ Extra-bold |
| Highlight tag | `.highlight-tag` (2539) | 0.66rem → 10.6px → **7.9pt** | 800 | ✅ Extra-bold, uppercase |
| Highlight title | `.highlight-title` (2555) | 0.84rem → 13.4px → **10.1pt** | 600 | 🔶 Semi-bold |
| MOU number | `.mou-num` (2915) — Outfit | 0.74rem → 11.8px → **8.9pt** | 800 | ✅ Extra-bold |
| AGPA topper pill | `.agpa-pill` (2833) — Outfit | 0.8rem → 12.8px → **9.6pt** | 800 | ✅ Extra-bold |
| Student count pill | `.student-count-pill` (2985) | 0.78rem → 12.5px → **9.4pt** | 700 | ✅ Bold |

### 4.7 Testimonials

| Element | Selector (line) | Size | Weight / style | Bold? |
|---|---|---|---|---|
| Name | `.testi-name` (1085) — Outfit | 0.98rem → 15.7px → **11.8pt** | 800 | ✅ Extra-bold |
| Role | `.testi-role` (1093) | 0.75rem → 12px → **9pt** | 700 | ✅ Bold, uppercase |
| Quote | `.testi-quote` (1100) | 0.83rem → 13.3px → **10pt** | 400, **italic** | ❌ Regular + italic (only italic on site) |
| Stars | `.testi-stars` (1108) | 0.82rem → 13.1px → **9.8pt** | 400 (icon) | — |

### 4.8 Page hero (inner pages), breadcrumb, sidebar

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Page H1 title | `.page-hero-title` (1927) — Outfit | 1.95rem → 31.2px → **23.4pt** | 800 | ✅ Extra-bold |
| Page subtitle | `.page-hero-subtitle` (1935) | 0.94rem → 15px → **11.3pt** | 400 | ❌ Regular |
| Breadcrumb | `.page-breadcrumb` (1907) | 0.78rem → 12.5px → **9.4pt** | 400, links 600 | mixed |
| Sidebar card header | `.sidebar-header` (1972) — Outfit | 0.84rem → 13.4px → **10.1pt** | 800 | ✅ Extra-bold, uppercase |
| Sidebar accordion trigger | `.sidebar-acc-trigger` (1996) | 0.82rem → 13.1px → **9.8pt** | 700 | ✅ Bold |
| Sidebar nav link | `.sidebar-nav-item a` (2047) | 0.78rem → 12.5px → **9.4pt** | 600 (800 active) | 🔶 Semi-bold |
| Helpdesk mini link | `.sidebar-helpdesk-mini` (2070) | 0.76rem → 12.2px → **9.1pt** | 400 | ❌ Regular |

### 4.9 Content blocks, tables, tabs

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Block header title | `.block-header-title` (2103) — Outfit | 1.28rem → 20.5px → **15.4pt** | 800 | ✅ Extra-bold |
| Block badge | `.block-badge` (2118) | 0.72rem → 11.5px → **8.6pt** | 800 | ✅ Extra-bold, uppercase |
| Table search input | `.table-search-input` (2140) | 0.86rem → 13.8px → **10.3pt** | 400 | ❌ Regular |
| Table body cells | `.entc-table` (2161) | 0.85rem → 13.6px → **10.2pt** | 400 | ❌ Regular |
| Table header cells | `.entc-table thead th` (2167) — Outfit | 0.8rem → 12.8px → **9.6pt** | 700 | ✅ Bold, uppercase, 0.03em |
| PDF download pill | `.pdf-pill-btn` (2191) | 0.74rem → 11.8px → **8.9pt** | 700 | ✅ Bold |
| Tab link | `.entc-tabs .nav-link` (2215) — Outfit | 0.85rem → 13.6px → **10.2pt** | 700 | ✅ Bold, uppercase |
| Gallery caption | `.gallery-caption` (2259) | 0.82rem → 13.1px → **9.8pt** | 600 | 🔶 Semi-bold |

### 4.10 Footer

| Element | Selector (line) | Size | Weight | Bold? |
|---|---|---|---|---|
| Counter label (visitors etc.) | `.footer-counter-label` (2337) | 0.72rem → 11.5px → **8.6pt** | 700 | ✅ Bold, uppercase |
| Contact item | `.footer-contact-item` (2354) | 0.82rem → 13.1px → **9.8pt** | 400 | ❌ Regular |
| Menu link | `.footer-nav-menu li a` (2387) | 0.83rem → 13.3px → **10pt** | 500 | 🔶 Medium |
| Menu heading | `.footer-menu-heading` (2408) — Outfit | 0.86rem → 13.8px → **10.3pt** | 800 | ✅ Extra-bold, uppercase, 0.05em |
| Bottom strip | `.footer-bottom-strip` (2461) | 0.78rem → 12.5px → **9.4pt** | 400 | ❌ Regular |

### 4.11 Bootstrap heading defaults (Plus Jakarta Sans, inherited)

| Element | Size at 16px root | Weight | Bold? |
|---|---|---|---|
| `h1` | calc(1.375rem + 1.5vw) → **40px / 30pt** at desktop | 500 | 🔶 Medium |
| `h2` | 32px / 24pt (32px → calc scales) | 500 | 🔶 Medium |
| `h3` | 28px / 21pt | 500 | 🔶 Medium |
| `h4` | 24px / 18pt | 500 | 🔶 Medium |
| `h5` | 20px / 15pt | 500 | 🔶 Medium |
| `h6` | 16px / 12pt | 500 | 🔶 Medium |
| `body` | 16px / 12pt, line-height 1.6 | 400 | ❌ Regular |

> In practice, page headings override these with Outfit 800 via component classes
> (`.page-hero-title`, `.block-header-title`, `.slide-caption-title`, …) or the
> Bootstrap utilities `fw-bold` / `h4`/`h5` combined with inline `font-size`.

### 4.12 Inline styles in HTML (overrides)

| Where | Value |
|---|---|
| `index.html:447` | `font-size: 1.02rem` + `font-family: var(--font-display)` on a section `h3` |
| `index.html:449` | `font-size: 0.68rem` on "7 Updates" pill |
| `index.html:540,556` | `font-size: 0.78rem` on hero outline buttons |
| `index.html:596` | `font-size: 1.3rem` on "Meet Our Team" (`glance-title` override) |
| `infrastructure.html:336-448` | `font-size: 0.98rem` on all lab titles (overrides 1.05rem) |
| `infrastructure.html:463-526` | `font-size: 0.72rem` on equipment `<small>` labels |
| `infrastructure.html:576-579` | `font-size: 0.7rem` on e-journal `<small>` labels |
| `mtech-entc.html:330-375` | `font-size: 0.98rem` on feature `h3`s |
| `industry-interaction.html:330-438` | `font-size: 0.66rem` on partner badges |
| `404.html:202` | `font-size: 3rem` (48px) — the 404 icon, **largest fixed size on the site** |

All inline sizes are **rem-based** (no hard-coded px font sizes exist in any HTML file).

---

## 5. Size & weight summary

- **Typefaces in real use: 2** — Outfit (display) + Plus Jakarta Sans (body), both sans-serif, both Google Fonts.
- **Icon font: 1** — Font Awesome 6.5.1.
- **Monospace:** only in the `elements/` style-guide page (`.entry-file-item`).
- **Weights in use:** 400, 500, 600, 700, 800 (nothing lighter than 400; 300 is not even loaded).
- **Size range (rem-based):** 0.62rem (7.4pt) → 2rem (24pt) for component text; page `h1` up to 40px (30pt); fixed 48px only on the 404 icon.
- **Italics:** 1 rule (`.testi-quote`).
- **No serif, no custom/self-hosted `@font-face`** — everything is CDN-loaded.

---

## 6. Interactive behavior

- **A− / A / A+ font scaler** (`assets/js/main.js:164-175`): sets
  `document.documentElement.style.fontSize = 16 × scale px`, persists in
  `localStorage.entc_font_scale`. Because everything is `rem`, **all sizes above scale together**.
- **High-contrast mode** (`body.high-contrast`, `style.css:103+`) changes colors only — no font changes.

---

## 7. Known issues / cleanup candidates

1. **`404.html` loads 3 unused fonts** (Inter, Playfair Display, Poppins) — no CSS references them; Playfair would be the only serif but never renders. Safe to remove that `<link>`.
2. **`Inter` sits in `--font-sans` but is never downloaded** on the 27 main pages — silently falls back to OS system font. Either add it to the Google Fonts request or drop it from the stack.
3. **Uppercase micro-labels drift:** badge/tag sizes cluster at 0.64–0.78rem with 8 different values; could be consolidated into a design token (e.g. `--fs-badge: 0.72rem`).
4. **Inline `font-size` overrides** (14 instances listed in §4.12) duplicate component values — candidates to move into `style.css` responsive rules.

---

*Generated as a verified replacement for an earlier audit that contained several
inaccurate selectors and values (e.g. `.page-title`, `.college-name 1.65rem`,
`.metric-number 1.75rem`, "weight 300 loaded", "no italic") — see §2–§4 for the
correct figures read from source.*
