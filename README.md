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
- Installable PWA: offline app shell, cached map tiles, offline fallback page
- UI in English, German, French and Spanish
- No accounts, no tracking, no ads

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

## Running with Docker

```bash
docker compose up -d --build
```

Then open <http://localhost:8080>. Change the host port with
`SNEAKY_ROUTES_PORT=9000 docker compose up -d --build`. The image is stateless
by design; sneaky-routes stores no user data.

## Running with ddev (development)

```bash
ddev start
ddev composer install
ddev artisan key:generate
ddev artisan migrate
```

Then open <http://sneaky-routes.ddev.site:8080>. The ddev router uses ports
8080/8443 (see `.ddev/config.yaml`) so it coexists with other local services;
the project uses SQLite, so no database container is started.

## Running on a server (single command)

On a fresh Debian server:

```bash
curl -fsSL https://raw.githubusercontent.com/lukas-bot-andre/sneaky-routes/main/install.sh \
  | bash -s -- --domain=routes.example.com
```

The installer (nginx, PHP-FPM, SQLite, certbot, ufw) is idempotent and doubles
as the update path. Details, Docker/ddev notes and troubleshooting live in
[docs/deployment.md](docs/deployment.md).

## Configuration

All configuration lives in `.env`:

| Variable | Default | Description |
| --- | --- | --- |
| `APP_NAME` | `sneaky-routes` | App name shown in the UI |
| `APP_VERSION` | `0.2.0` | Version shown in the footer |
| `MOTIS_BASE_URL` | `https://api.transitous.org` | MOTIS server used for all lookups |
| `MOTIS_ALLOW_PRIVATE_BASE_URLS` | `false` | Allow private/loopback MOTIS base URLs on the settings page (local instances only) |

The MOTIS server can also be switched at runtime on the settings page; the
override is stored in the session and takes precedence over `MOTIS_BASE_URL`.

## Progressive web app

sneaky-routes can be installed like a native app ("Add to home screen" /
"Install app" in the browser). A service worker precaches the app shell and
caches OpenStreetMap tiles, so visited pages and map sections keep working
offline; new searches require a connection and fall back to an offline page.

Service workers require a secure context: the PWA works on `https://` and on
`http://localhost`. When serving the app over plain http on another host, the
install and offline features are silently unavailable.


## Android app (NativePHP)

sneaky-routes can be packaged as an Android app with
[NativePHP for Mobile](https://nativephp.com/docs/mobile/4/). The app embeds
the complete Laravel runtime and this codebase, serves the existing web
application inside a full-screen web view, and declares the geolocation
permissions in the Android manifest. A GitHub Actions workflow builds a
debug APK on every version tag (Actions -> Android APK) or on demand.
See [docs/nativephp.md](docs/nativephp.md) for local builds, configuration
and security notes.

## Testing

```bash
composer install
vendor/bin/phpunit --coverage-text
node --test tests/frontend/
```

The PHP suite mocks the MOTIS API with recorded response fixtures from
`tests/fixtures`. The frontend suite covers the pure helpers in
`public/js/core.js` (polyline decoding, debounce, autocomplete URLs) and the
PWA wiring (manifest, service worker, bundled assets). Neither suite needs
network access.

## Translations

The UI is translated into English, German, French and Spanish
(`lang/<locale>/app.php`). Additional languages are welcome.

## Roadmap

- User-Agent configuration in the upstream motis-php-client
- Favorites and recent searches
- Browser speech recognition for input fields

## Security

- All responses carry `Content-Security-Policy`, `X-Content-Type-Options`,
  `X-Frame-Options`, `Referrer-Policy` and `Permissions-Policy` headers. The CSP
  only allows self-hosted assets: Font Awesome and Leaflet are bundled locally,
  the sole third-party origin is OpenStreetMap map tiles.
- The MOTIS base URL configured on the settings page must be a public http(s)
  URL; private and loopback addresses are rejected (SSRF guard). For local
  MOTIS instances set `MOTIS_ALLOW_PRIVATE_BASE_URLS=true` - do not enable
  this on public deployments.
- Place autocomplete and trip search are rate limited (60 and 30 requests
  per minute per client).
- No accounts, no tracking cookies, no analytics; the only cookie is the
  session cookie.
- Please report vulnerabilities via
  [private vulnerability reporting](https://github.com/lukas-bot-andre/sneaky-routes/security/advisories/new),
  see [SECURITY.md](SECURITY.md).

## License

Published under `AGPL-3.0-only`. See [LICENSE](LICENSE).

The bundled frontend assets keep their own licenses: Leaflet
(BSD-2-Clause) and Font Awesome Free (icons: CC BY 4.0, fonts: SIL OFL 1.1,
code: MIT) in `public/vendor/`.

## Credits

- [Transitous](https://transitous.org) for free and open public transport routing data
- [MOTIS](https://github.com/motis-project/MOTIS) for the routing engine
- [Laravel](https://laravel.com), [Leaflet](https://leafletjs.com) and
  [Font Awesome](https://fontawesome.com) for the building blocks
- [OpenStreetMap](https://www.openstreetmap.org) contributors for map tiles

Routing data © Transitous contributors, map tiles © OpenStreetMap contributors.
