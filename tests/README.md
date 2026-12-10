# QA Checklist Pack — PCCOE E&TC Website

Give **all files in this folder** to your AI agent along with `revamped-site/`. Tell it:

> Read `00-MASTER-RUNBOOK.md` first and follow it exactly. Execute files 01 → 06 in order against every page, then write `QA-FINAL-REPORT.md` using `07-FINAL-REPORT-TEMPLATE.md`. Do not modify the site.

| File | Covers |
|---|---|
| 00-MASTER-RUNBOOK.md | Setup, viewport matrix, rules, severity scale, order |
| 01-FUNCTIONAL-FEATURES.md | Nav, search, sliders, counters, filters, accordions, lightbox, forms, downloads |
| 02-RESPONSIVENESS-LAYOUT.md | 20+ viewports × 28 pages, header/sidebar/footer/cards, page matrix |
| 03-TABLES-COLUMNS-DATA-INTEGRITY.md | Column mismatch scripts, alignment, mobile tables, data consistency |
| 04-LINKS-MEDIA-EMBEDS.md | Links, images, PDFs, iframes, CDN failure simulation |
| 05-PERFORMANCE-LAG.md | Core Web Vitals, scroll/filter/slider lag, page weight |
| 06-ACCESSIBILITY-SEO-BROWSER-SECURITY.md | a11y, SEO, cross-browser, HTML hygiene, security, PHP-migration readiness |
| 07-FINAL-REPORT-TEMPLATE.md | Report format: failures, mismatches, what worked |
