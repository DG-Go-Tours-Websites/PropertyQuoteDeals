# Property Quote Deals

A quote-matching site for Ireland. It does **not** do pest or drain work: it collects requests and staff send each one to up to 3 local companies.

Stack: Laravel 12, PHP 8.2, Blade, Tailwind v4 + Vite, Alpine.js, MariaDB/MySQL. No WordPress, Filament or SPA.

## Commands

    php artisan serve --port=8020     # http://localhost:8020, pestcontrol.localhost:8020, draincleaning.localhost:8020
    php artisan queue:work            # email and CRM sync
    npm run dev | npm run build
    php artisan test                  # SQLite in memory
    vendor/bin/pint app config database routes tests

## How it fits together

- One app serves three hosts. `ResolveSite` reads the subdomain and sets the current category on `App\Support\Site`.
- A category row holds its landing copy (`content`) and enquiry questions (`form`). One form component and one request class serve every category.
- Admin content screens are defined in `app/Support/AdminResources.php` and handled by one `ResourceController`.
- Design tokens are in `resources/css/app.css`.

## Rules

- Never invent reviews, numbers, licences, prices, guarantees or service areas. Add open items to `docs/reference/CONTENT_TO_CONFIRM.md`.
- Never present the business as the company doing the work.
- Keep visitor text out of Markdown unescaped (`Enquiry::plain()`).
- Changing consent wording means bumping `config/site.php` `consent_version`.
- Tests use SQLite, so after changing a migration also run `php artisan migrate` against MariaDB and check for errors.

## CRO reviews

When asked to rate, audit, diagnose or improve a landing page, read `docs/reference/CRO_ANALYST.md` and follow it. The rules above still apply: its example figures and claims are never to be used as this business's own.
