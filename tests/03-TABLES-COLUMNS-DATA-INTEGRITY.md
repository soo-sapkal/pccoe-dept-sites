# 03 — TABLES, COLUMNS, ALIGNMENT & DATA INTEGRITY

Purpose: catch **column mismatches** and any data/layout inconsistency. Pages containing tables (from scan): about (2), board-of-studies (1), btech-entc (7), downloads (3), etsa-isf-activities (4), etsa (1), industry-interaction (2), infrastructure (3), ipr (2), mtech-entc (1), proposals-funding (3), publications-patents (2), staff-achievements (4), student-achievements (1), student-development-welfare (1), syllabi (4), workshops (2). **Total ≈ 47 tables.** Re-scan each page (`document.querySelectorAll('table')`) and confirm the real count; any table not on this list is still in scope.

---
## T-STRUCT — Structural audit of EVERY table (run the script, then inspect visually)
Run this on each table at desktop, and log output:
```js
document.querySelectorAll('table').forEach((t,i)=>{
  const heads=[...t.querySelectorAll('thead tr:last-child th, thead tr:last-child td')];
  const headCols = heads.reduce((n,c)=>n+(+c.colSpan||1),0);
  const rows=[...t.querySelectorAll('tbody tr')];
  rows.forEach((r,ri)=>{
    const cols=[...r.children].reduce((n,c)=>n+(+c.colSpan||1),0);
    if(cols!==headCols) console.warn('MISMATCH table#'+i+' ('+(t.id||t.className)+') row '+(ri+1)+': header='+headCols+' cells='+cols+' → '+r.innerText.slice(0,60));
  });
  if(!t.querySelector('thead')) console.warn('No <thead> table#'+i);
  if(!t.querySelector('caption') && !t.getAttribute('aria-label')) console.info('No caption/aria-label table#'+i);
});
```
- [ ] T-STRUCT-01 **Header cell count == every body row cell count** (accounting for colspan/rowspan). Any mismatch = **FAIL (High)** — list table, row number, header count, cell count, and row text.
- [ ] T-STRUCT-02 `rowspan` cells: following rows have the correct reduced cell count; no shifted columns.
- [ ] T-STRUCT-03 Empty cells (`<td></td>`, `-`, `NA`) — intentional? Flag blank cells in otherwise full columns.
- [ ] T-STRUCT-04 `<thead>`, `<tbody>`, `<th scope="col">` used; header row semantics correct.
- [ ] T-STRUCT-05 Nested tables or tables used for layout → flag.
- [ ] T-STRUCT-06 No duplicate IDs (e.g. `#achTable`, `#bosTable`, `#journalsTable` unique per page).
- [ ] T-STRUCT-07 Unclosed/misnested tags causing cells to fall outside table (validate HTML with the W3C validator for all 28 pages; list errors involving `table, tr, td, th, div`).

## T-ALIGN — Visual column alignment
For every table, at 1440px:
- [ ] T-ALIGN-01 Header text sits directly over its column data (left edges or centers line up); header alignment matches body alignment (left/center/right consistent per column).
- [ ] T-ALIGN-02 Numeric columns (Sr. No., Year, Marks, Count, Amount) are consistently aligned (right or center) and have consistent decimals.
- [ ] T-ALIGN-03 Column widths sensible: no column squeezed to 1 char/line while others have empty space; no overly wide column forcing others to wrap awkwardly.
- [ ] T-ALIGN-04 Sr. No. column: sequential 1..N with no skipped, duplicated, or restarted numbers (unless grouping is intentional).
- [ ] T-ALIGN-05 Same row heights/padding across all tables on the site; consistent border, zebra striping and hover colors.
- [ ] T-ALIGN-06 Header background/color consistent between tables; sticky headers (if any) align with body columns **while scrolling** (check sub-pixel drift when the body has a vertical scrollbar).
- [ ] T-ALIGN-07 Text wrapping: long names/titles wrap inside cell, don't overflow into the next cell, don't get clipped.
- [ ] T-ALIGN-08 Links inside tables (PDF/profile) consistently styled, aligned in their column, same label wording.
- [ ] T-ALIGN-09 Images inside cells (photos/logos) same size and vertically centered with row text.
- [ ] T-ALIGN-10 Table width equals container width; no table sticking out beyond the card/box border.

## T-RESP — Table responsiveness (the most common failure)
For every table at 320, 375, 414, 600, 768, 992:
- [ ] T-RESP-01 Table is wrapped in a scroll container (`.table-responsive` / `overflow-x:auto`) **or** reflows to cards. Page body must **never** scroll horizontally because of a table.
- [ ] T-RESP-02 When the table scrolls inside its wrapper: scrollbar visible/affordance present (shadow, hint) so users know there's more; first column readable; all columns reachable.
- [ ] T-RESP-03 `white-space: nowrap` (found in CSS) doesn't force header/cell text to run beyond the wrapper without scroll.
- [ ] T-RESP-04 Column count at mobile: if > 4 columns, is data still comprehensible? WARN if scroll-only with no sticky first column.
- [ ] T-RESP-05 Nothing is hidden at mobile via `d-none` that makes headers and cells **mismatch** (e.g. hiding a `<th>` but not its `<td>`s, or vice versa) → FAIL.
- [ ] T-RESP-06 Tables inside **collapsible panels**, **modals**, **tabs**: widths computed correctly after opening (no 0-width/overflow).
- [ ] T-RESP-07 Tables inside the 2-column layout (sidebar + content) do not push the sidebar or squash it at 992–1199.
- [ ] T-RESP-08 Zoom 200% and A+ max: still within wrapper, no overlap.

## T-DATA — Data correctness & consistency (read the content)
- [ ] T-DATA-01 Column headings match the data in each column (e.g. a "Year" column actually contains years; a "Name" column doesn't contain a designation; "Award" column doesn't contain dates). Open each table and **read at least the first, middle, and last rows plus any row that looks odd**.
- [ ] T-DATA-02 No data shifted by one column (value in the wrong column), no value duplicated across two columns unintentionally.
- [ ] T-DATA-03 Totals/sums: where a table shows totals, compute and verify. Counts quoted in text ("25 patents") match the number of rows.
- [ ] T-DATA-04 Dates/years: consistent format (`2025-26` vs `2025–2026` vs `2025/26`), chronological ordering consistent, no future dates unintentionally, academic year labels match the section.
- [ ] T-DATA-05 Names/spelling: consistent across pages (same person's name, designation, qualification in faculty-profile vs staff-achievements vs board-of-studies vs hod-desk). Record contradictions.
- [ ] T-DATA-06 Counter metrics on home (students, faculty, labs, patents, placements…) match numbers stated on other pages (about, research, industry, infrastructure, faculty count vs cards in faculty-profile). Record any mismatch.
- [ ] T-DATA-07 Contact details (phone, email, address, HOD name) identical across header, footer, contact, hod-desk, about.
- [ ] T-DATA-08 Placeholder text ("Lorem ipsum", "TBD", "XXXX", "Coming soon", "Add text here", "undefined", "NaN", "null", "[object Object]", "#") — search every page; any hit is a finding.
- [ ] T-DATA-09 Duplicate rows/cards within a table or gallery.
- [ ] T-DATA-10 Typos & encoding problems: `â€™`, `Ã©`, `�`, `&amp;amp;`, stray HTML entities, double spaces, inconsistent capitalization ("E&TC" vs "ENTC" vs "E & TC" vs "EnTC").
- [ ] T-DATA-11 Units/currency formatting consistent (₹ vs Rs. vs INR; lakhs formatting) in proposals-funding and research-innovation.
- [ ] T-DATA-12 Link text vs destination: "View PDF" actually goes to the labeled doc; "More" links are not empty/`#`.

## T-LISTS — Cards, lists, grids ("column mismatch" outside tables)
- [ ] T-LISTS-01 Bootstrap grid sums: each `.row` has columns summing to ≤ 12 per breakpoint; no accidental wrapping (e.g. `col-md-4 + col-md-4 + col-md-5`); look for rows that visually wrap with an orphan column.
- [ ] T-LISTS-02 Columns in the same row have equal heights where intended (`h-100`), and content within aligns (titles on same baseline).
- [ ] T-LISTS-03 Two-column text layouts (about, hod-desk, phd, mtech) – column widths and gutters are consistent with other pages.
- [ ] T-LISTS-04 Lists (`ul/ol`) bullets aligned; nested lists indented consistently; no stray empty `<li>`.
- [ ] T-LISTS-05 Definition-like rows (label : value) align their colons/values across rows.
- [ ] T-LISTS-06 Stats/metric boxes: identical box sizes, equal gutters, number/label aligned.
- [ ] T-LISTS-07 Badges/tags in a row have equal height & spacing; wrap correctly.
- [ ] T-LISTS-08 Timeline/step components (if any) alternate sides correctly on desktop and collapse to a single column on mobile with the connector line aligned to markers.

## T-PERPAGE — Per-page deep checks (do each)
| Page | Specific focus |
|---|---|
| about | 2 tables + 3 collapsibles: headers vs cells, collapsible content widths; embedded video ratio |
| board-of-studies | BoS member table (filter `#bosTable`): columns Name/Designation/Role/Institute etc. aligned; 2 PDF links open; filter across all columns |
| btech-entc | **7 tables**: toppers/results/curriculum — year labels vs data, ranks sequential, marks format; gallery/lightbox image |
| mtech-entc | table + 2 accordions: content inside accordions renders at mobile; M.Tech VLSI & Embedded title consistent with page content |
| phd-entc | no tables; eligibility/admission lists: bullets, numbering continuity |
| syllabi | **4 tables, 33 doc links**: course code/title/credits columns; each link ↔ label; semester ordering |
| downloads | **3 tables, 22 doc links**: filter `.dl-filter-row`; date/title/link columns; hidden rows keep structure |
| infrastructure | 3 tables (labs, equipment, filter): lab names, room numbers, area/capacity columns; numbers sequential |
| publications-patents | `#journalsTable` + scroll toggle: authors/title/journal/year/DOI columns; sticky header alignment; long DOI/URL wrap |
| proposals-funding | 3 tables: PI, title, agency, amount, year; amount formatting & totals |
| staff-achievements | 4 tables + `#achTable` filter; 7 lightbox images |
| student-achievements | table + filter + 8 lightbox images; event/date/award/student columns |
| student-development-welfare | table; 14 images alignment |
| industry-interaction | 2 tables (MoUs/placements): company, date, scope columns; logos in cells |
| ipr | 2 tables (patents/copyrights): application no., title, inventors, status columns; date format |
| workshops | 2 tables + 6 lightbox images; date/resource person/participants columns |
| etsa / etsa-isf-activities | 1 / 4 tables; 39 lightbox thumbnails; event/date/coordinator columns |
| faculty-profile / admin-staff | no tables; card grid alignment (see R-FACULTY) |
| student-satisfaction-index | 6 collapsibles + 6 lightbox: year labels 2020-2026 complete and in order, report images match their year |
| staff-satisfaction | lightbox, text blocks: consistency with student SI page |
| hod-desk | image + message layout; name/designation matches faculty-profile |
| research-innovation | 14 images, 4 lightbox; project cards equal heights; grant amounts consistent with proposals-funding |
| art-circle / ieee-sps-chapter | big galleries: uniform tiles, no missing images, captions/events match photos |
| contact | form column grid, map iframes, details match footer |
| index | metrics, slider, showcase, testimonial, marquee — cross-check numbers with other pages |
