# 07 — FINAL REPORT TEMPLATE

Produce `QA-FINAL-REPORT.md` in exactly this structure. Be factual, specific, and concise. Every FAIL must be reproducible from the information given. Do not pad; do not invent results. If something was not tested, mark it `BLOCKED` with the reason.

---

```markdown
# QA Final Report — PCCOE E&TC Website (`revamped-site/`)

**Test date:** <date>  
**Tested by:** <agent/tool>  
**Build tested:** <zip name / commit / hash>  
**Browsers:** <list + versions>  
**Viewports:** <list>  
**Tooling:** <Playwright / Lighthouse / axe / validator versions>

## 1. Executive Summary
- Overall verdict: **<READY / READY WITH FIXES / NOT READY>**
- Checks executed: <N> | PASS: <n> | FAIL: <n> | WARN: <n> | BLOCKED: <n> | N/A: <n>
- Failures by severity: Critical <n> · High <n> · Medium <n> · Low <n>
- Pages tested: 28 / 28   |   Viewports per page: <n>
- Top 3 risks (one line each):
  1. …
  2. …
  3. …

## 2. ❌ FAILED ITEMS (grouped by severity)

### 2.1 Critical
| # | Check ID | Page(s) | Viewport / Browser | What failed (expected vs actual) | Steps to reproduce | Evidence | Suspected cause (file / selector) | Suggested fix |
|---|---|---|---|---|---|---|---|---|
| 1 | | | | | | | | |

### 2.2 High
(same table)

### 2.3 Medium
(same table)

### 2.4 Low
(same table)

## 3. ❌ Column / Table Mismatch Findings (dedicated section)
| Page | Table (id/class/heading) | Row # | Header cols | Row cells | Row content | Issue (missing cell / extra cell / shifted data / colspan error) | Screenshot |
|---|---|---|---|---|---|---|---|

Also list: tables that overflow on mobile, header/body alignment drift, data-in-wrong-column cases, Sr. No. sequence breaks.

## 4. ❌ Responsiveness Failures (dedicated section)
| Page | Viewport(s) | Element | Symptom (overflow / overlap / clipped / wrong columns / unreadable) | Screenshot |
|---|---|---|---|---|

Include the filled **Page × Viewport matrix** from `02-RESPONSIVENESS-LAYOUT.md` (R-PAGEMATRIX).

## 5. ⚠️ Warnings (works, but should be improved)
Short bullets, each with check ID and page(s).

## 6. 🐢 Performance & Lag Results
- Filled table from P-REPORT (all pages × mobile/desktop).
- Top 10 heaviest resources.
- Top 5 slowest interactions (filter typing, scroll jank, slider, lightbox…).
- Pages failing Core Web Vitals: <list>.
- Verdict: <smooth / acceptable / laggy> with reasons.

## 7. ✅ What Worked Perfectly (short points)
Short bullets only. Examples of format:
- Main navigation (desktop dropdowns + active state) correct on all 28 pages
- Mobile hamburger menu opens/closes and navigates correctly at all tested widths
- Search modal (Ctrl/Cmd+K) returns correct results; all 28 index links valid
- Hero slider, testimonials, counters work with no console errors
- Sidebar accordion + highlighting correct on all pages
- Lightbox opens correct image on all galleries
- All internal links resolve (no 404)
- No horizontal scroll on any page at any viewport
- …(only list things actually verified)

## 8. 📋 Coverage Notes
- BLOCKED items and why:
- N/A items and why:
- Anything not tested and why:
- Known limitation (not a failure): contact form is front-end only until PHP handler is installed.

## 9. 🔧 Recommended Fix Order
1. <Critical items>
2. <High items>
3. <Quick wins (low effort, high impact)>
4. <Medium/Low backlog>

## 10. Appendix
- Console error log (deduplicated, with page/URL)
- Network failures list (URL, status, referrer page)
- Broken-link list
- Missing/placeholder alt text list
- Validator errors per page
- Evidence folder index (`qa-evidence/…`)
```

---

## Reporting rules
1. **Sections 2, 3, 4, 7 are mandatory** and must be accurate. Section 7 lists only what was genuinely verified at runtime.
2. A page is "PASS" only if every applicable check for it passed; list partial passes as WARN with specifics.
3. Group duplicate symptoms (e.g. "same header wrap on 12 pages") into one row listing all affected pages — but still list each page.
4. Use consistent check IDs from files 01–06 so results can be traced.
5. Attach/refer to screenshots for **every** FAIL in sections 2–4.
6. The verdict rule:
   - **NOT READY** if any Critical failure exists, or ≥ 5 High failures, or any horizontal scroll on mobile, or any broken main navigation/search/contact validation.
   - **READY WITH FIXES** if there are no Critical and 1–4 High failures.
   - **READY** if only Medium/Low/WARN remain.
