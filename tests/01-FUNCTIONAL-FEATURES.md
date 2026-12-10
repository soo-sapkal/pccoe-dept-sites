# 01 — FUNCTIONAL FEATURE CHECKS

Test each feature **by interaction** on a desktop (1440×900) first, then repeat the marked ones at mobile (390×844) and tablet (820×1180). Log result per page where the feature exists. Selectors are hints from `main.js`/partials.

---
## F-GLOBAL — Page load (all 28 pages)
- [ ] F-GLOBAL-01 Page returns HTTP 200; no 404/500 for any HTML, CSS, JS, font, image.
- [ ] F-GLOBAL-02 Zero uncaught JS errors in console on load, on scroll to bottom, and after interacting with every control.
- [ ] F-GLOBAL-03 `<title>` unique and meaningful per page; favicon loads (or note missing).
- [ ] F-GLOBAL-04 Bootstrap CSS+JS, Font Awesome, Google Fonts all load (check network). Icons render as icons, **not** empty squares/missing glyphs.
- [ ] F-GLOBAL-05 No "flash of unstyled content" or layout jump when fonts load.
- [ ] F-GLOBAL-06 Header, sidebar, footer render on every page and are **identical** to `partials/*.html` content (diff the DOM text). Report any page where nav items/links differ.
- [ ] F-GLOBAL-07 Page works with JS disabled at a basic level: content readable, links usable (note which features degrade).
- [ ] F-GLOBAL-08 Reload preserves page; browser Back/Forward work correctly.

## F-STRIP — Top utility strip
- [ ] F-STRIP-01 Phone link `tel:+918087174347` triggers dial handler; text matches.
- [ ] F-STRIP-02 Email `mailto:pccoeadmin@gmail.com` opens mail client; text matches.
- [ ] F-STRIP-03 Facebook, LinkedIn, X/Twitter, Instagram, YouTube icons: each opens in a **new tab**, `rel="noopener noreferrer"`, correct destination, icon visible, aria-label present.
- [ ] F-STRIP-04 "International Admission Enquiry", "Admission Enquiry", "NIRF", "AICTE" links open in new tab and resolve (not 404).
- [ ] F-STRIP-05 Dividers `|` render correctly and don't wrap awkwardly at any width.

## F-ACC — Accessibility tools (A-, A, A+, contrast)
- [ ] F-ACC-01 `A+` increases text size visibly; click repeatedly — find the **max** limit; layout must not break at max.
- [ ] F-ACC-02 `A-` decreases; find the **min** limit; text stays readable.
- [ ] F-ACC-03 `A` resets to default exactly.
- [ ] F-ACC-04 Contrast toggle enables high-contrast mode; **every** section (header, nav, cards, tables, footer, modals, forms) remains readable; no text becomes invisible (e.g. dark-on-dark).
- [ ] F-ACC-05 Toggle contrast off restores original look.
- [ ] F-ACC-06 Persistence: note whether font size/contrast persists after navigating to another page/reload (record behavior; flag if inconsistent between pages).
- [ ] F-ACC-07 At A+ max, check **tables, sidebar, navbar, cards** for overflow/overlap at 1440, 768, 390.
- [ ] F-ACC-08 Buttons are keyboard-focusable and show a visible focus ring.

## F-NAV — Primary navigation (desktop ≥ 992px)
- [ ] F-NAV-01 All top-level items present: Home, About us, People, Academics, Research, IPR, Industry Interaction, Student Corner, Downloads, Contact.
- [ ] F-NAV-02 Hover opens each dropdown; mouse-out closes it; no flicker or gap that closes the menu while moving cursor from link to dropdown.
- [ ] F-NAV-03 Dropdown contents (verify every link and its destination):
  - About: About Department, HOD Desk, Infrastructure, Board of Studies
  - People: Faculty Profile, Admin Staff Profile, Faculty & Staff Achievements, Staff Satisfaction
  - Academics: B.Tech, M.Tech, Ph.D, Syllabi
  - Research: Research and Innovation, Publications and Patents, Workshops, Proposals and Funding
  - Student Corner: Student Development and Welfare, Student Achievements, ETSA, Art Circle, Student Satisfaction Index, IEEE SPS Student Branch Chapter, ETSA ISF Student Activities
- [ ] F-NAV-04 Dropdown does not get clipped by viewport edge, hidden behind hero/slider/cards (z-index), or cut off by `overflow`.
- [ ] F-NAV-05 Keyboard: Tab reaches each item; Enter activates; Esc closes dropdown; `aria-expanded` toggles correctly.
- [ ] F-NAV-06 **Active state:** on every one of the 28 pages, exactly the correct top-nav item (and parent group) is highlighted. Dropdown child pages must highlight their **parent group**. Report any page with none/wrong highlight.
- [ ] F-NAV-07 Sticky behavior: scroll down — nav sticks; scroll class toggles (shadow/shrink); no content jump when it sticks; nav never overlaps anchor targets.
- [ ] F-NAV-08 Nav does not wrap to two rows or overflow between **992–1366px** (test 992, 1024, 1100, 1199, 1280, 1366).
- [ ] F-NAV-09 "Apply Now" button opens admissions page in new tab.
- [ ] F-NAV-10 Logo links (left → `index.html`, right → PCET trust site in new tab).

## F-MOB — Mobile navigation (< 992px)
- [ ] F-MOB-01 Hamburger (`#mobileMenuToggle`) is visible and tappable (≥ 44×44px target).
- [ ] F-MOB-02 Click opens menu; icon changes (bars ↔ close); click again closes.
- [ ] F-MOB-03 Dropdown groups expand/collapse on tap (not hover); chevron rotates; only intended group opens.
- [ ] F-MOB-04 Tapping a leaf link navigates and the menu is closed on the new page.
- [ ] F-MOB-05 Menu scrolls internally if taller than the viewport; last item reachable; nothing cut off at 320×568 and landscape 667×375.
- [ ] F-MOB-06 Background page does not scroll awkwardly behind open menu (note behavior).
- [ ] F-MOB-07 Search icon and Apply Now remain visible/usable on mobile.
- [ ] F-MOB-08 Resize across 992px boundary with menu open → no broken state (menu stuck open/closed, doubled scrollbars).

## F-SEARCH — Site search modal
- [ ] F-SEARCH-01 Click magnifier opens modal; input auto-focuses.
- [ ] F-SEARCH-02 `Ctrl+K` (Win/Linux) and `Cmd+K` (Mac) open it; browser's default is suppressed.
- [ ] F-SEARCH-03 Empty query shows default list (max 12 results).
- [ ] F-SEARCH-04 Search each keyword and verify correct results: `faculty`, `syllabus`, `etsa`, `research`, `patents`, `labs`, `ipr`, `contact`, `downloads`, `hod`, `robocon`, `ieee`, `art`, `workshop`, `m.tech`, `phd`.
- [ ] F-SEARCH-05 Case-insensitive (`FACULTY`, `Faculty`), leading/trailing spaces, special chars (`&`, `<script>`, `'`, `"`, `%`) → no crash, no HTML injection, shows "No matching pages" gracefully.
- [ ] F-SEARCH-06 Every entry in the search index (28 entries in `ENTC_PAGES_INDEX`): click result → lands on the **correct existing page**. Verify none point to a missing page, and every one of the 28 pages is reachable via search.
- [ ] F-SEARCH-07 Results list is scrollable when long, doesn't overflow modal; modal close via ✕, Esc, backdrop click.
- [ ] F-SEARCH-08 Works identically on every page (search button present in header everywhere).
- [ ] F-SEARCH-09 Mobile: on-screen keyboard doesn't hide input/results; modal fits 320px width.

## F-SIDE — Sidebar accordion ("E&TC Department Portal")
- [ ] F-SIDE-01 Sidebar visible on every inner page that should have it; confirm which pages lack it and whether that's intentional (flag inconsistencies).
- [ ] F-SIDE-02 Each group (About Us, People, Academics, Research, Student Corner, etc.) expands/collapses on click; chevron rotates; `aria-expanded` updates.
- [ ] F-SIDE-03 Opening one group closes the others (per `initSidebarAccordion`) — confirm actual behavior is consistent.
- [ ] F-SIDE-04 Group containing the current page is auto-opened with the current link highlighted — on **all 28 pages**.
- [ ] F-SIDE-05 Every sidebar link resolves to the right page; labels match the top-nav labels exactly (spelling, capitalization, ampersands).
- [ ] F-SIDE-06 Sidebar items equal top-nav items — no page present in one but missing from the other.
- [ ] F-SIDE-07 Long labels (e.g. "ETSA ISF Student Activities", "Student Development and Welfare") wrap cleanly with no overflow or icon misalignment.
- [ ] F-SIDE-08 Mobile/tablet: sidebar placement (stacked above/below content or hidden) is sensible, not covering content, and still operable.
- [ ] F-SIDE-09 Sidebar sticky/scroll behavior on tall pages (faculty-profile) — doesn't overlap footer or the sticky nav.

## F-HERO — Home hero slider (`index.html`)
- [ ] F-HERO-01 Auto-advances at a consistent interval; wraps from last → first smoothly.
- [ ] F-HERO-02 Next/Prev arrows work; wrap-around works in **both** directions.
- [ ] F-HERO-03 Dots: count equals slide count; clicking jumps to the right slide; active dot matches visible slide.
- [ ] F-HERO-04 Hover pauses auto-slide; mouse-leave resumes; manual click resets the timer (no double-skip).
- [ ] F-HERO-05 Rapid clicking (10× fast) doesn't break state or show blank/mid-transition slide.
- [ ] F-HERO-06 Slide text/CTAs are readable over each image (contrast); CTAs link correctly.
- [ ] F-HERO-07 Images load, aren't distorted/stretched; slide height doesn't jump between slides.
- [ ] F-HERO-08 Mobile: swipe gesture (note if unsupported), arrows/dots reachable and not overlapping text; text not clipped at 320px.
- [ ] F-HERO-09 Tab hidden then returned → slider doesn't fire a burst of queued transitions.

## F-METRIC — Animated counters (`.metric-number[data-target]`)
- [ ] F-METRIC-01 Counters start at 0 (or initial) and animate only when scrolled into view (threshold 25%).
- [ ] F-METRIC-02 Each ends at **exactly** its `data-target` value (decimals show 1 decimal; integers have none).
- [ ] F-METRIC-03 Animates only once (no re-run on scroll away/back).
- [ ] F-METRIC-04 Labels beside counters match numbers (e.g. no "NaN", "undefined", `0` stuck).
- [ ] F-METRIC-05 If counters are above the fold at page load on tall screens, they still animate.
- [ ] F-METRIC-06 Number width changes during animation don't cause layout shift.
- [ ] F-METRIC-07 Verify counters on **all** pages that have them (grep for `.metric-number`).

## F-GLANCE — "At a Glance" showcase (index)
- [ ] F-GLANCE-01 Clicking each tab/button updates stage image, badge, title, description and link together.
- [ ] F-GLANCE-02 Active button style follows selection; only one active at a time.
- [ ] F-GLANCE-03 The stage link goes to the correct page for each item.
- [ ] F-GLANCE-04 Image swap shows no broken image, stretch, or height jump; description lengths don't break layout.
- [ ] F-GLANCE-05 Mobile layout: buttons wrap/scroll properly and stage remains aligned.

## F-TESTI — Testimonials carousel (index)
- [ ] F-TESTI-01 Prev/Next cycle pages and wrap in both directions.
- [ ] F-TESTI-02 Bullets count = pages; clicking jumps; active bullet correct.
- [ ] F-TESTI-03 All testimonial cards in a page are the same height; avatar, name, designation aligned.
- [ ] F-TESTI-04 Cards per page adapt by viewport (desktop vs mobile) with no half-cut card.
- [ ] F-TESTI-05 Long quotes don't overflow or get clipped.

## F-MARQ — Marquee / logo slider (index)
- [ ] F-MARQ-01 Scrolls continuously and seamlessly (no gap/jump at loop point).
- [ ] F-MARQ-02 Pauses on hover if designed so; logos not distorted; all logos load.
- [ ] F-MARQ-03 `prefers-reduced-motion` respected (note behavior).
- [ ] F-MARQ-04 No CPU spike (see perf file).

## F-COLL — Collapsible accordions (`.collapsible-header`)
Pages: about, mtech-entc, student-satisfaction-index (verify others via DOM scan).
- [ ] F-COLL-01 Click header toggles open/close; arrow/icon animates; content height animates without jump.
- [ ] F-COLL-02 Multiple can be open simultaneously (or one at a time — record which, flag if inconsistent between pages).
- [ ] F-COLL-03 `#expandAllBtn` expands **all**; `#collapseAllBtn` collapses **all** (where present).
- [ ] F-COLL-04 Content inside (tables, images, lists) renders correctly when opened, including **tables inside collapsed panels at mobile width**.
- [ ] F-COLL-05 Keyboard operable (Enter/Space), `aria-expanded` correct.
- [ ] F-COLL-06 Opening a panel then resizing viewport → content not clipped (fixed max-height bug check).
- [ ] F-COLL-07 Panels that load with an image/lightbox inside still work after expand.

## F-FILTER — Live text filters (`[data-filter-input]`)
Targets found: `#achTable tbody tr`, `#bosTable tbody tr`, `#journalsTable tbody tr`, `.dl-filter-row`, `.faculty-filter-item`, `.staff-filter-item`.
For **each** filter (pages: staff-achievements, board-of-studies, publications-patents, downloads, faculty-profile, admin-staff, infrastructure, student-achievements — confirm via DOM scan):
- [ ] F-FILTER-01 Typing filters rows/cards instantly (no lag) and case-insensitively.
- [ ] F-FILTER-02 Partial matches work; matching searches across **all** columns, not only first.
- [ ] F-FILTER-03 Clearing input restores **all** rows/cards.
- [ ] F-FILTER-04 No-result state: check for an empty message; if none, the table/card area collapses with no explanation → log as WARN.
- [ ] F-FILTER-05 Special chars and leading/trailing spaces behave sensibly.
- [ ] F-FILTER-06 After filtering, table header/zebra striping/borders remain correct (hidden rows break `:nth-child` striping — log if visible).
- [ ] F-FILTER-07 Row counters/serial numbers (if any "Sr. No.") — note whether numbering stays consistent while filtered.
- [ ] F-FILTER-08 Filter input placeholder/label is correct and the input is not clipped on mobile.
- [ ] F-FILTER-09 Filtering one section does not accidentally hide rows in another table on the same page (selector scope check).
- [ ] F-FILTER-10 Parent containers/headings of fully-hidden groups: do empty headings remain orphaned? Log as WARN.

## F-CAT — Faculty category filter (`[data-category-filter]`)
Buttons: `all`, `assistant`, `associate`, `senior`.
- [ ] F-CAT-01 Each button shows only matching designation cards; `all` restores everything.
- [ ] F-CAT-02 Active button style correct; only one active.
- [ ] F-CAT-03 **Verify classification correctness:** each faculty card is shown under the right category (e.g. an Associate Professor must not appear under "assistant" because of substring matching — `includes()` is used so e.g. "senior" or "assistant" substrings can mis-match). Compare designation text on each card to the filter it appears under. Count cards per filter and make sure sum is consistent with total.
- [ ] F-CAT-04 Combining category filter + text search: define & record behavior (the two filters operate independently and may override each other — flag any confusing state like a card hidden by one filter being re-shown by the other).
- [ ] F-CAT-05 Faculty count text (if shown) matches visible cards.

## F-FAC — Faculty profile cards & dropdowns
- [ ] F-FAC-01 Every faculty card shows photo, name, designation, qualification/contact as designed; no missing photo (broken image icon) or placeholder mismatch.
- [ ] F-FAC-02 Per-card dropdowns (Bootstrap) open, close on outside click, and **do not get hidden behind neighbouring cards** (z-index class `dropdown-open` toggles).
- [ ] F-FAC-03 Dropdown links (profiles, Google Scholar, etc.) work and open correctly.
- [ ] F-FAC-04 Cards in same row equal height; text lengths don't misalign buttons/icons.
- [ ] F-FAC-05 Duplicate/mismatched person (name vs photo vs designation) — spot-check all cards for obvious mismatches (e.g., photo filename suggests another person).

## F-LB — Lightbox / photo galleries
Pages with galleries: art-circle (13), etsa-isf-activities (39), ieee-sps-chapter (24), student-achievements, research-innovation, staff-achievements, workshops, student-satisfaction-index, ipr, industry-interaction, staff-satisfaction, btech-entc.
- [ ] F-LB-01 Clicking **every** thumbnail opens the modal with the **correct** full image.
- [ ] F-LB-02 Caption shows and matches the image.
- [ ] F-LB-03 Close via ✕, Esc, backdrop click; page scroll position preserved; body scroll locked while open and **restored** after.
- [ ] F-LB-04 Image scales to viewport without overflow on 320×568 and landscape phones; very tall/wide images fit.
- [ ] F-LB-05 Loading state: no blank flash of the previous image when switching items.
- [ ] F-LB-06 No next/prev arrows? Record (feature gap, not failure) and test keyboard if provided.
- [ ] F-LB-07 Thumbnails: uniform grid, consistent aspect ratio (`object-fit`), no stretched images, hover effect doesn't cause layout shift.
- [ ] F-LB-08 Open/close lightbox 20× → no memory/scroll lock leak, no stuck backdrop.

## F-JRN — Journals scroll toggle (`#toggleJournalsBtn`, `#journalsScrollWrap`) — publications-patents
- [ ] F-JRN-01 Button toggles between compact scrollable and expanded view; label/icon text updates accordingly.
- [ ] F-JRN-02 In scroll mode the table scrolls inside its wrapper, **sticky header** (if any) stays aligned with columns.
- [ ] F-JRN-03 In expanded mode no inner scrollbar remains; page height updates; footer not overlapped.
- [ ] F-JRN-04 Works with the filter input active.

## F-BTT — Back to top (`#backToTop`)
- [ ] F-BTT-01 Hidden at top; appears after scrolling threshold.
- [ ] F-BTT-02 Click scrolls smoothly to top; button hides again.
- [ ] F-BTT-03 Doesn't overlap footer text, chat widgets, cookie bars, or mobile browser toolbars; tap target ≥ 44px.
- [ ] F-BTT-04 Present on every page.

## F-CONTACT — Contact form (`#entcContactForm`)
- [ ] F-CONTACT-01 Fields present: Name*, Email*, Subject*, Phone, Message*; labels match input purpose; `name` attributes: `name,email,subject,phone,message,send`.
- [ ] F-CONTACT-02 Submit empty → browser validation blocks, highlights first invalid field, message readable.
- [ ] F-CONTACT-03 Invalid email (`abc`, `a@b`, `a@b.`) blocked; valid email accepted.
- [ ] F-CONTACT-04 Phone accepts digits/+/spaces; check if letters are allowed (WARN if no pattern validation).
- [ ] F-CONTACT-05 Valid submit → success message (`#contactSuccessMsg`) appears, form resets, message is visible without scrolling off-screen on mobile, and is accessible (`role="alert"`/aria-live).
- [ ] F-CONTACT-06 **Known limitation:** the static page uses `onsubmit=preventDefault` (no real send). Report as `INFO`: no email is actually delivered until the PHP handler is installed. Confirm that the success message is not misleading to real visitors (WARN if so).
- [ ] F-CONTACT-07 Very long message (5000+ chars), emoji, HTML tags `<b>`, quotes → no layout break.
- [ ] F-CONTACT-08 Double-click on Send doesn't duplicate or glitch.
- [ ] F-CONTACT-09 Textarea resize doesn't break layout; inputs full width on mobile; no zoom-on-focus on iOS (font-size ≥ 16px).
- [ ] F-CONTACT-10 Contact details block (address, phone, email) matches header/footer details exactly.
- [ ] F-CONTACT-11 Both Google Map iframes render at correct location (Akurdi, Pune), are interactive, and don't trap scroll on mobile.

## F-DL — Downloads / Syllabi
- [ ] F-DL-01 Every PDF/DOC link (downloads: 22, syllabi: 33, board-of-studies: 2, student-achievements: 1, publications: 1, index: 5) → HTTP 200, `Content-Type` is PDF/doc, file opens, not an HTML error page, not empty.
- [ ] F-DL-02 Link label matches the document actually opened (year, semester, class). Flag mislabeled documents (e.g. label says "2025-26 Sem1" but PDF is for another year).
- [ ] F-DL-03 Links open in a new tab consistently (or download) — flag inconsistency.
- [ ] F-DL-04 Filenames with spaces/parentheses (`%20`, `(1)`) resolve.
- [ ] F-DL-05 Date/year ordering in lists is logical (newest first or consistent).
- [ ] F-DL-06 Duplicate entries (same PDF listed twice) — log.

## F-FOOT — Footer
- [ ] F-FOOT-01 All footer links valid and match header/sidebar destinations.
- [ ] F-FOOT-02 Address, phone, email, copyright year correct (current year 2026 or intended).
- [ ] F-FOOT-03 Columns align; heights balanced; social icons consistent with header.
- [ ] F-FOOT-04 Footer sits at the bottom of viewport on short pages (no floating footer with blank space under it).
- [ ] F-FOOT-05 Footer identical on all 28 pages.

## F-VID — Embedded video & maps
- [ ] F-VID-01 YouTube iframe (`MI1fzta6abA`) loads, plays, keeps 16:9 ratio at all widths, has `title`.
- [ ] F-VID-02 Maps on index and contact load, interactive, correct pin.
- [ ] F-VID-03 Videos/maps don't overflow container at 320px.
