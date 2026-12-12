# sneaky-routes

Open public transport routing app: trip search, departure boards and nearby-stop
lookup, powered by a [MOTIS](https://github.com/motis-project/MOTIS) server such
as [Transitous](https://transitous.org). Built with Laravel as a lightweight web
app; a NativePHP wrapper for Android is a planned follow-up.

sneaky-routes started as a fresh, actively maintained alternative for users of
apps like Transportr whose HAFAS-based data sources keep breaking. Because it
speaks MOTIS, it works with the worldwide, community-driven Transitous platform
and needs no per-provider API maintenance.

## Features

- Trip search from A to B: depart now, at a chosen time, or arrive by
- Interactive map of the full route (Leaflet with OpenStreetMap tiles)
- Place autocomplete for stops, addresses and points of interest
- Departure boards with real-time delays and cancellations
- Nearby-stop search via browser geolocation or manual coordinates
- Configurable MOTIS server (default: the public Transitous instance)
- UI in English, German, French and Spanish
- No accounts, no tracking, no ads

## Requirements

- PHP 8.3+ with the usual Laravel extensions
- Composer
- SQLite (default) or any other database supported by Laravel

## Quickstart

```bash
git clone https://github.com/lukas-bot-andre/sneaky-routes.git
cd sneaky-routes
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Then open <http://localhost:8000> in your browser.

## Configuration

All configuration lives in `.env`:

| Variable | Default | Description |
| --- | --- | --- |
| `APP_NAME` | `sneaky-routes` | App name shown in the UI |
| `APP_VERSION` | `0.1.0` | Version shown in the footer |
| `MOTIS_BASE_URL` | `https://api.transitous.org` | MOTIS server used for all lookups |

The MOTIS server can also be switched at runtime on the settings page; the
override is stored in the session and takes precedence over `MOTIS_BASE_URL`.

## Testing

```bash
composer install
vendor/bin/phpunit --coverage-text
```

The test suite mocks the MOTIS API with recorded response fixtures from
`tests/fixtures`, so it needs no network access.

## Translations

The UI is translated into English, German, French and Spanish
(`lang/<locale>/app.php`). Additional languages are welcome.

## Roadmap

- NativePHP wrapper for Android
- User-Agent configuration in the upstream motis-php-client
- PWA: installable app with an offline shell
- Favorites and recent searches
- Bundle Font Awesome and Leaflet locally instead of loading them from a CDN
- Docker/ddev setup documentation

## License

Published under `AGPL-3.0-only`. See [LICENSE](LICENSE).

## Credits

- [Transitous](https://transitous.org) for free and open public transport routing data
- [MOTIS](https://github.com/motis-project/MOTIS) for the routing engine
- [Laravel](https://laravel.com), [Leaflet](https://leafletjs.com) and
  [Font Awesome](https://fontawesome.com) for the building blocks
- [OpenStreetMap](https://www.openstreetmap.org) contributors for map tiles

Routing data © Transitous contributors, map tiles © OpenStreetMap contributors.
