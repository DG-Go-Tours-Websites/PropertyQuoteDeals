# SEO

## In place

Server-rendered pages, one H1, per-page titles and descriptions, canonicals, Open Graph and Twitter tags, breadcrumbs, descriptive alt text, a sitemap and robots.txt per host, custom 404, and JSON-LD: Organization, Service, BreadcrumbList, FAQPage.

`LocalBusiness` and `PestControlService` markup is deliberately left out: this business matches customers with companies and does not do the work.

## Lighthouse (local, 16 December 2026, `php artisan serve`, after the mockup redesign)

| Page | Mobile performance | Desktop performance |
|---|---|---|
| Home | 76 | 85 (machine heavily loaded) |
| Pest control | 78 | 99 |
| Drain cleaning | 77 | 99 |

Accessibility, best practices and SEO scored 100. Mobile performance is below the 90 target: the main cost is blocking time (0.7 to 1.1 s), which varies a lot with load on this computer. It was 82 to 96 on earlier designs. Re-measure on the live server and fix there if it is still under 90.

## To do at launch

- [ ] Verify all hosts in Search Console and submit sitemaps
- [ ] Write and publish service pages and genuine area pages
- [ ] Set up a Google Business Profile if eligible
- [ ] Validate structured data with Google's Rich Results Test
