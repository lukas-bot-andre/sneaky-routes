# AGENTS.md

Guidance for AI coding agents (Claude Code, Codex, Cursor, …) working on
sneaky-routes.

## Project

sneaky-routes is a Laravel web app providing public transport routing via a
MOTIS server (default: Transitous). The MOTIS integration lives in the sibling
packages `sneakyx/motis-php-client` and `sneakyx/motis-laravel-client`,
installed as VCS repositories (`minimum-stability: dev`, `prefer-stable: true`).

## Conventions

- All repository content (code comments, commits, issues, PRs, docs) is
  written in English.
- Branch names follow `<issue-number>-<short-slug>`.
- Pull requests must reference the issue they close ("Closes #n"); a maintainer
  reviews and merges.
- PHP 8.3+, Laravel 13. Code style is enforced by Pint.
- The app version comes from `config('sneakyroutes.version')` (env `APP_VERSION`).

## Testing

- `vendor/bin/phpunit` must pass; keep coverage of `app/` at 80% or above.
- Feature tests mock the MOTIS API with recorded fixtures in `tests/fixtures`.
- `node --test tests/frontend/` covers the pure JS helpers and the PWA wiring
  (manifest, service worker shell list, bundled assets); it runs in CI too.
- Never make live API calls from tests.

## Deployment

- Three supported setups, all documented in `docs/deployment.md` and README:
  `install.sh` (Debian server, the supported production path), Docker
  (`docker compose up -d --build`) and ddev (development).
- `install.sh` is idempotent; `.env` is only created when missing and never
  overwritten. Certificates are re-installed with `certbot --keep-until-expiring`.
- When adding public files that the Docker image needs, check `.dockerignore`
  (note: `/vendor` is anchored; `public/vendor` must stay in the build context).

## UI

- Blade views live in `resources/views`, shared layout in
  `resources/views/layouts/app.blade.php`.
- Translations live in `lang/{en,de,fr,es}/app.php`; add new keys to all four.
- Frontend assets are plain CSS/JS in `public/` — there is no build step on
  purpose. Keep it that way unless a maintainer decides otherwise.
- Frontend logic that is pure (no DOM access) belongs in `public/js/core.js`
  so it can be imported by the browser and by the Node test suite.
- `public/vendor/` contains pinned third-party assets (Leaflet 1.9.4,
  Font Awesome 6.7.2) committed to the repo; update them deliberately.
- `public/sw.js` precaches the shell listed in `SHELL_ASSETS`; bump its
  `VERSION` constant whenever shipped assets change, so clients pick up a
  fresh cache.
