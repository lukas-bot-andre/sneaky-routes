<?php

declare(strict_types=1);

return [
    'version' => env('APP_VERSION', '0.1.0'),

    'repo_url' => 'https://github.com/lukas-bot-andre/sneaky-routes',

    /*
    | The User-Agent sneaky-routes identifies itself with. The Transitous
    | usage policy asks for app name, version and a contact URL. This value
    | is already prepared here; wiring it into the underlying
    | motis-php-client is on the roadmap and tracked in an issue.
    */
    'user_agent' => env(
        'MOTIS_USER_AGENT',
        'sneaky-routes/'.env('APP_VERSION', '0.1.0').' (+https://github.com/lukas-bot-andre/sneaky-routes)',
    ),

    /*
    | When false, the settings page only accepts public http(s) MOTIS base
    | URLs (SSRF guard). Enable it only for local instances behind a trusted
    | network. Base URLs from .env are never restricted by this flag.
    */
    'allow_private_motis_base_urls' => (bool) env('MOTIS_ALLOW_PRIVATE_BASE_URLS', false),

    'locales' => ['en', 'de', 'fr', 'es'],
];
