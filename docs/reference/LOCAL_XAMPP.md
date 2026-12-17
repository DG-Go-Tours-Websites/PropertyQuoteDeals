# Running locally with XAMPP on Windows

Run `npm run build` from the folder path as Windows shows it (`C:\\...`). A lowercase `c:` drive letter can break the font links in the build.

## Requirements

- XAMPP with PHP 8.2+ (tested: PHP 8.2.12, MariaDB 10.4.32)
- PHP extensions: ctype, curl, dom, fileinfo, gd (with WebP), mbstring, openssl, pdo_mysql, pdo_sqlite (tests), tokenizer, xml. Enable missing ones in `C:\xampp\php\php.ini`.
- Composer 2 (tested 2.11) and Node 22+ with npm (tested Node 26, npm 11)

## Install

1. Start MySQL in the XAMPP control panel.
2. Create the database:

       C:\xampp\mysql\bin\mysql.exe -uroot -e "CREATE DATABASE propertyquotedeals CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

3. In the project folder:

       composer install
       npm install
       copy .env.example .env
       php artisan key:generate

4. In `.env` set `ADMIN_EMAIL` and `ADMIN_PASSWORD` (10+ characters), and check the `DB_*` values.
5. Then:

       php artisan migrate --seed
       php artisan storage:link
       npm run build
       php artisan serve --port=8020

6. In a second window: `php artisan queue:work`

Open http://localhost:8020, http://pestcontrol.localhost:8020 and http://draincleaning.localhost:8020. Chrome, Edge and Firefox resolve `*.localhost` without any hosts-file change. Admin: http://localhost:8020/admin

Locally, email is written to `storage/logs/laravel.log`, and reCAPTCHA uses Google's test keys, which always pass.

## Apache virtual host (optional, not tested on this machine)

In `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

    <VirtualHost *:80>
        ServerName propertyquotedeals.test
        ServerAlias pestcontrol.propertyquotedeals.test draincleaning.propertyquotedeals.test
        DocumentRoot "C:/code/pestcontrol/public"
        <Directory "C:/code/pestcontrol/public">
            AllowOverride All
            Require all granted
        </Directory>
    </VirtualHost>

Add the three names to `C:\Windows\System32\drivers\etc\hosts` pointing at 127.0.0.1, set `SITE_DOMAIN=propertyquotedeals.test`, `SITE_PORT=` and `APP_URL=http://propertyquotedeals.test`, run `php artisan config:clear` and restart Apache.

## Troubleshooting

- **Unstyled page:** run `npm run build`, and delete `public/hot` if a dev server was killed.
- **404 on a subdomain:** `SITE_DOMAIN` must match the address, and the category must be published.
- **No email, CRM sync stuck:** the queue worker is not running.
- **"Column not found":** run `php artisan migrate`.
- **Uploaded images missing:** run `php artisan storage:link`.
- **Port in use:** choose another port and set `SITE_PORT` to match.
