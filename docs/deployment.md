# Deployment

sneaky-routes is a small Laravel app without accounts or stored user data,
which keeps deployments simple: one PHP-FPM pool, one web server, one SQLite
file. There are three supported ways to run it:

| Setup | Use case |
| --- | --- |
| `install.sh` (Debian, nginx + PHP-FPM) | Production server |
| Docker / docker compose | Any system with Docker |
| ddev | Local development |

## One-command install (Debian server)

On a fresh Debian 13 (trixie) or Debian 12 (bookworm) server, run:

```bash
curl -fsSL https://raw.githubusercontent.com/lukas-bot-andre/sneaky-routes/main/install.sh \
  | bash -s -- --domain=routes.example.com
```

The script is idempotent and doubles as the update path:

```bash
bash /var/www/sneaky-routes/install.sh --domain=routes.example.com
```

What it does:

1. Installs apt packages: nginx, PHP-FPM (8.4 on trixie, 8.3 on bookworm),
   SQLite, certbot, ufw, Composer (if missing).
2. Clones the repository to `/var/www/sneaky-routes` (or `git fetch` +
   `git reset --hard origin/main` on re-runs).
3. Creates `.env` from `.env.example` only if it does not exist; sets
   `APP_URL`; generates `APP_KEY` only when missing. Your edits to `.env`
   survive updates.
4. Runs `migrate` and `optimize`, fixes ownership of writable directories.
5. Installs the nginx vhost and removes the default site.
6. Requests a Let's Encrypt certificate via `certbot --nginx`
   (`--keep-until-expiring` on re-runs so an existing certificate is
   re-installed into the fresh vhost).
7. Allows 22/80/443 through ufw and enables it.
8. Ends with a local smoke test (`curl` against 127.0.0.1).

### DNS

Point an A/AAAA record for your domain at the server before running the
installer; certbot needs to reach port 80 to issue the certificate.

### `--domain=localhost`

Use `--domain=localhost` to skip certbot and ufw. This is meant for tests,
containers, or instances behind an existing reverse proxy that already
terminates TLS.

## Docker

```bash
docker compose up -d --build
```

The app is then available on <http://localhost:8080>. Change the host port
with `SNEAKY_ROUTES_PORT=9000 docker compose up -d --build`.

The image is stateless by design: sneaky-routes stores no user data, so a
fresh `.env` and `APP_KEY` per container is acceptable. If you change the
session or cache driver to something persistent, mount the corresponding
paths in `docker-compose.yml`.

## ddev (development)

```bash
ddev start
ddev composer install
ddev artisan key:generate
ddev artisan migrate
```

The app is then available on <http://sneaky-routes.ddev.site:8080> (the ddev
router is configured to ports 8080/8443 in `.ddev/config.yaml` so it
coexists with other local services). The ddev setup uses SQLite like the
default quickstart; no database container is started (`omit_containers`),

## Operations

- Application logs: `/var/www/sneaky-routes/storage/logs/laravel.log`
- nginx logs: `/var/log/nginx/access.log`, `error.log`
- Certificate renewal happens automatically via the `certbot.timer`
  systemd timer.
- Updates: re-run `install.sh` (see above) or `docker compose up -d --build`.

## Troubleshooting

- **502 from nginx:** PHP-FPM is not running; check
  `systemctl status php8.4-fpm` and the socket path in the vhost.
- **Certificate errors:** `certbot certificates` shows the issued
  certificates; re-run the installer, it re-installs existing certificates
  with `--keep-until-expiring`.
- **Blank page / 500:** check `storage/logs/laravel.log`; make sure
  `storage/`, `bootstrap/cache/` and `database/` are writable by
  `www-data`.

## Security notes

- Serve the app over HTTPS: the PWA (service worker, install prompt)
  requires a secure context.
- Keep `MOTIS_ALLOW_PRIVATE_BASE_URLS=false` on public installs (SSRF
  guard, see SECURITY.md).
- For busy public instances, review the [OpenStreetMap tile usage
  policy](https://operations.osmfoundation.org/policies/tiles/) and
  consider a commercial tile provider or your own tile server.
