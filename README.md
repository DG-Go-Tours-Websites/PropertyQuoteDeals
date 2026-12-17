# Property Quote Deals

Website and admin for propertyquotedeals.com and its pest control and drain cleaning subdomains.

## Quick start (Windows, XAMPP)

See [docs/reference/LOCAL_XAMPP.md](docs/reference/LOCAL_XAMPP.md).

## Pages

| Host | Pages |
|---|---|
| Main | Home, Contact, About, FAQs, Reviews, Privacy, Terms, Thank You, 404, area pages |
| pestcontrol. | Landing page with form, FAQs, Reviews, 8 service pages (drafts), area pages, Thank You |
| draincleaning. | Landing page with form, FAQs, Reviews, 6 service pages (drafts), area pages, Thank You |
| Main `/admin` | Dashboard, Enquiries, Services, Categories, Areas, Pages, FAQs, Testimonials, Companies, Users, Media, Settings |

## Database

| Table | Holds |
|---|---|
| categories | A service line and its subdomain, landing copy, form questions, SEO |
| services, related_services | Service pages |
| faqs, areas, pages, testimonials, media, settings | Content and settings |
| enquiries, enquiry_files, enquiry_notes | Requests, consent evidence, attribution, CRM status |
| companies, category_company, company_enquiry | Partner companies and which leads they were sent |
| users | Admin and staff accounts |

## Documentation

Admin guide, deployment, forms and tracking, GoHighLevel, SEO, design system, image credits and open content questions are in [docs/reference/](docs/reference/).
