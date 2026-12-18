# Deployment

## Before you start

The root domain currently runs WordPress, including `/painting/` and `/powerwashing/`, which this app does not replace.

**Recommended first step: launch the two subdomains and leave WordPress alone.**

1. Point `pestcontrol.`, `draincleaning.` and `app.propertyquotedeals.com` at the new app.
2. Set `SITE_MAIN_SUBDOMAIN=app`. The admin, privacy, terms and contact pages are then served from `app.`, which is marked noindex.
3. Moving the root domain (done when `SITE_MAIN_SUBDOMAIN` is empty; `app.` then 301-redirects to the root): recreate or proxy the painting and power-washing pages, point the root here, clear `SITE_MAIN_SUBDOMAIN` and run `php artisan config:cache`. `/about-us` and `/contact-us` already redirect. Export the full WordPress URL list and map every other URL first.

## Server

PHP 8.2+ with the extensions in LOCAL_XAMPP.md, MySQL 8 or MariaDB 10.4+, HTTPS for every host, document root set to `public/`.

## Production .env

    APP_ENV=production
    APP_DEBUG=false
    APP_URL=https://propertyquotedeals.com
    SITE_DOMAIN=propertyquotedeals.com
    SITE_SCHEME=https
    SITE_PORT=
    SITE_COOKIE_DOMAIN=.propertyquotedeals.com
    SITE_MAIN_SUBDOMAIN=app
    SESSION_SECURE_COOKIE=true
    MAIL_MAILER=smtp        # plus host, username, password and a from address on your domain
    RECAPTCHA_SITE_KEY=     # real v2 "checkbox" keys, registered for propertyquotedeals.com
    RECAPTCHA_SECRET_KEY=

The form refuses every submission if the test keys are used in production.

## Steps

    composer install --no-dev --optimize-autoloader
    npm ci && npm run build
    php artisan migrate --force
    php artisan db:seed --force      # first deploy only
    php artisan storage:link
    php artisan config:cache && php artisan route:cache && php artisan view:cache

Run `php artisan queue:work --tries=3` under a process manager (or a cron entry running `php artisan queue:work --stop-when-empty` every minute), and `php artisan queue:restart` after each deploy.

## Also set up

- SPF, DKIM and DMARC for the sending domain.
- Daily backups of the database and `storage/app`.
- Compression and long cache headers for `/build` and `/images`.
- If behind a proxy or CDN, configure trusted proxies so the recorded IP address is the visitor's.

## After go-live

Send a test request on each subdomain, check the email, admin, CRM and GTM preview, then submit each host's `/sitemap.xml` in Google Search Console.
