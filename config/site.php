<?php

return [
    /*
    | Root domain. Each service category is served from <subdomain>.<domain>.
    | Local: "localhost" (browsers resolve *.localhost to 127.0.0.1).
    | Production: "propertyquotedeals.com".
    */
    'domain' => env('SITE_DOMAIN', 'localhost'),
    /*
    | Host for the main site and admin. Empty = the root domain. Set to e.g. "app" to launch
    | the service subdomains while another site still owns the root domain.
    */
    'main_subdomain' => env('SITE_MAIN_SUBDOMAIN') ?: null,

    'scheme' => env('SITE_SCHEME', 'http'),
    'port' => env('SITE_PORT'),

    // Cookie domain for consent/attribution so it is shared across subdomains. Null on localhost.
    'cookie_domain' => env('SITE_COOKIE_DOMAIN'),

    'recaptcha' => [
        'site_key' => env('RECAPTCHA_SITE_KEY'),
        'secret' => env('RECAPTCHA_SECRET_KEY'),
    ],

    // Bump the version whenever consent wording changes.
    'consent_version' => '2026-12-v1',

    'seed_admin' => [
        'email' => env('ADMIN_EMAIL', 'admin@example.com'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
