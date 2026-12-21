# Rebuild prompt: quote-matching lead-gen site

How to use: start a new Claude Code session in an empty folder. Paste everything under "THE PROMPT" and fill in the `<…>` parts. Never paste passwords, API tokens or keys into the prompt: give them only when Claude asks, and rotate them afterwards.

---

## THE PROMPT

You are building a lead-generation site for Ireland. It is a **quote-matching service**: it does not do the work. Visitors fill in a short quiz form, staff send each lead to up to 3 local companies, and the visitor chooses one or none.

**Brand:** `<brand name>` · **Domain:** `<domain>` · **Services:** `<service 1>`, `<service 2>` · **Look:** `<attach logo, colours, reference screenshots>` · **Copy:** `<link to the content document>`

### Stack
Laravel 12, PHP 8.2, Blade, Tailwind v4 + Vite, Alpine.js, MariaDB/MySQL. No WordPress, Filament or SPA. Tests run on SQLite in memory.

### Hard rules (put them in CLAUDE.md)
- Never invent reviews, numbers, licences, prices, guarantees or service areas. Put open items in `docs/reference/CONTENT_TO_CONFIRM.md`.
- Never present the business as the company doing the work.
- Keep visitor text out of Markdown unescaped.
- If consent wording changes, bump a `consent_version` in config.
- After changing a migration, also migrate against MariaDB.
- Keep secrets out of the repo. They live in the server `.env` or encrypted settings.

### Architecture
- One app serves all hosts: the root domain (home, admin, legal pages) and one subdomain per service. A `ResolveSite` middleware reads the host and sets the current category.
- A category row holds its landing copy and its quiz questions. One form component and one request class serve every category.
- Admin content screens are defined in one `AdminResources` class and handled by one `ResourceController`.
- Design tokens (colours, radius, fonts) live in `resources/css/app.css`. Each service sets one accent colour.

### Build in this order
1. **Public site:** home, one landing page per service, about, contact, FAQs, privacy, terms, thank-you, sitemap, schema.org markup. Sections: hero with the quiz, trust row, how it works, why use us, job cards, FAQs, final call to action. On phones, turn rows of boxes into swipeable carousels and keep the hero form above the fold.
2. **Quiz form:** multi-step, last step collects first name, last name, phone, email (optional), county, Eircode (optional). reCAPTCHA v2 checkbox, consent tick with stored wording and version, honeypot, rate limits, photo uploads.
3. **Admin:** login by email or username. Roles: Administrator (everything), Editor (enquiries and website content), Contributor (enquiries only). Dashboard, enquiries with status pipeline, notes, "send to up to 3 companies" by email, CSV export, content screens, media library, Settings split into sections (Business, Home page and SEO, Page sections, Tracking, Integrations).
4. **CRM:** GoHighLevel via API v2 (`/contacts/upsert`), custom fields created by an artisan command, retry button in the admin.
5. **Backup log:** every lead appended to a Google Sheet through an Apps Script web app, one tab per service, deduplicated by reference, connected from an admin page (URL, encrypted secret, "send a test row").
6. **Tracking:** Google Consent Mode v2 with a cookie banner. Meta Pixel and the Google Ads tag are loaded by the site itself, once, with IDs set in Settings. Lead events fire once on the thank-you page, with the lead reference as the event or transaction ID. Capture UTM and click IDs (first and last touch) and store them on the lead.
7. **Tests** for each of the above, run with `php artisan test`, and Pint for formatting.
8. **Deployment** (below).

### Lessons from the first build: avoid these
- **No queue worker on shared hosting.** Queued jobs and emails never ran, so leads stayed "pending" in the CRM. Send the CRM call and emails right after the response is sent (`app()->terminating` or `dispatchAfterResponse`) and give every lead a retry button. Do not rely on `queue:work`.
- **Google Ads snippets:** the loader for an `AW-` ID is `gtag/js?id=AW-…` plus `gtag('config', …)`. A pasted snippet that loads `gtm.js` with an `AW-` ID will not work. Never run the same tag in Tag Manager and in code, or conversions count twice.
- **Do not overwrite an existing Blade component** (for example `x-icon`) when adding a new one. Check the file exists first.
- **Do not run `git checkout <file>` to undo a formatter change** on a file that has uncommitted work.
- Pasted credentials are shared secrets: tell the user to rotate them, and never write them to files in the repo. Pass server passwords only through a temporary `SSH_ASKPASS` script that is deleted afterwards.
- A usernames rule that uses `alpha_dash` rejects dots and spaces. Use an explicit regex.
- Screenshots: use headless Chrome with a device-metrics override for phone widths (the browser minimum is about 500px), and disable smooth scrolling before capturing.
- `git push` can hang for a minute on a Git sign-in prompt. Retry with `GIT_TERMINAL_PROMPT=0 timeout 100 git push -v`.

### Deployment method (Hostinger shared hosting)
- The server is not a git checkout and has no Node. Build locally (`npm run build`), then upload changed folders over SSH:
  `tar czf - app resources/views public/build | ssh -p <port> <user>@<ip> 'cd ~/apps/<app> && tar xzf - && php artisan view:clear'`
- After a deploy run `view:clear`, `route:clear`, `config:cache`. Run `php artisan migrate --force` when there are migrations.
- Take a backup (`tar` of the app and a database dump) before anything risky, such as moving the root domain from WordPress to the app.
- The domain folders for the subdomains are symlinks to `apps/<app>/public`. To make the root domain the main site, move the old site aside into `~/backups/`, symlink the app's `public/` entries into the root folder, and set `SITE_MAIN_SUBDOMAIN=` empty.
- Always ask before deploying, deleting or switching a live domain, and report what was and was not verified on the live site.

### How to work
Plan first, build in the order above, run the tests after each step, and show screenshots at desktop and phone widths. Commit in small steps. End each step with what is done, what is not verified, and what the user must do (for example creating the Apps Script web app).

---

## Things the user must provide (checklist)
- [ ] Logo (light and dark versions), brand colours, reference screenshots
- [ ] The content document (headlines, steps, FAQs, form questions)
- [ ] Domain, server SSH details, database
- [ ] reCAPTCHA v2 keys (registered for the domain)
- [ ] GoHighLevel location ID and private integration token (scopes for contacts and custom fields)
- [ ] Google Sheet and the published Apps Script web app URL and secret
- [ ] Meta Pixel ID, Google Ads tag ID and conversion label
- [ ] Notification email, SMTP account, public phone number
- [ ] Legal company details, reviewed Privacy Policy and Terms
