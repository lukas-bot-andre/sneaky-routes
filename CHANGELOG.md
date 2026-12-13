# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.3.0] - 2026-12-13

### Added

- Android packaging via NativePHP for Mobile v4: the complete Laravel app runs
  on-device inside a full-screen web view (`WebViewScreen`, `routes/mobile.php`).
- Local NativePHP plugin declaring the geolocation permissions for the mobile
  builds (Android `ACCESS_COARSE_LOCATION`/`ACCESS_FINE_LOCATION`, iOS usage description).
- GitHub Actions workflow producing a signed debug APK artifact on version
  tags and on demand, using first-party setup actions only.
- Documentation for local mobile builds, configuration and security notes
  (docs/nativephp.md).
- Feature tests covering the native screen, route registration, plugin
  discovery and the permission manifest.

## [0.2.0] - 2026-12-13

### Added

- Trip search against a MOTIS server (default: Transitous) with departure time,
  arrive-by mode and interactive Leaflet map of the route.
- Place autocomplete for stops, addresses and points of interest.
- Departure boards with real-time delays, cancellations and tracks.
- Nearby-stop search via browser geolocation or manual coordinates.
- Settings page with a configurable MOTIS server URL, health check and
  session-based override of `.env` configuration.
- UI translations for English, German, French and Spanish.
- PHPUnit test suite with recorded API fixtures and GitHub Actions CI.
- Installable progressive web app: web app manifest, generated icons and a
  service worker that precaches the app shell, caches OpenStreetMap tiles and
  serves an `/offline` fallback page (translated into all four UI languages).
- Font Awesome 6.7.2 and Leaflet 1.9.4 are bundled locally under
  `public/vendor/` instead of being loaded from CDNs.
- Frontend test suite (`node --test tests/frontend/`) covering the pure
  helpers in `public/js/core.js` and the PWA wiring, run in CI as a dedicated
  job alongside the PHP matrix.
- Deployment: `Dockerfile` + `docker-compose.yml`, ddev configuration
  (`.ddev/config.yaml`, SQLite, no database container), and an idempotent
  single-command installer for Debian servers (`install.sh`), documented in
  `docs/deployment.md`.

### Security

- Security headers on all responses (Content-Security-Policy, X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy).
- SSRF guard on the settings page: only public http(s) MOTIS base URLs are accepted; opt-in for private addresses via `MOTIS_ALLOW_PRIVATE_BASE_URLS`.
- Rate limiting for place autocomplete (60/min) and trip search (30/min).
- SECURITY.md with a private vulnerability reporting policy.
- Content-Security-Policy tightened to self-hosted assets only after bundling
  Font Awesome and Leaflet locally; `unpkg.com` and `cdnjs.cloudflare.com` are
  no longer allowed origins.

### Fixed

- Times and dates are rendered in the timezone carried by the MOTIS response instead of the server timezone.

