#!/usr/bin/env bash
#
# sneaky-routes single-command installer for Debian servers.
#
# Installs nginx + PHP-FPM + SQLite and serves sneaky-routes on the given
# domain. Idempotent: safe to re-run for updates.
#
# Usage:
#   curl -fsSL https://raw.githubusercontent.com/lukas-bot-andre/sneaky-routes/main/install.sh \
#     | bash -s -- --domain=routes.example.com
#
# Special case: --domain=localhost skips certbot and the firewall, e.g. for
# tests, containers, or installs behind an existing reverse proxy.

set -euo pipefail

DOMAIN=""
for arg in "$@"; do
    case "$arg" in
        --domain=*) DOMAIN="${arg#--domain=}" ;;
        *) echo "Usage: install.sh --domain=<fqdn>" >&2; exit 1 ;;
    esac
done

if [ -z "$DOMAIN" ]; then
    echo "Usage: install.sh --domain=<fqdn>" >&2
    exit 1
fi

if [ "$DOMAIN" = "localhost" ]; then
    NO_HTTPS=1
else
    NO_HTTPS=0
fi

if [ ! -f /etc/os-release ] || ! grep -q '^ID=debian' /etc/os-release; then
    echo "This installer targets Debian; use the Docker setup on other systems (docs/deployment.md)." >&2
    exit 1
fi

APP_DIR="/var/www/sneaky-routes"
REPO_URL="https://github.com/lukas-bot-andre/sneaky-routes.git"
export DEBIAN_FRONTEND=noninteractive COMPOSER_ALLOW_SUPERUSER=1

echo ">>> Preparing base packages..."
apt-get update -qq
apt-get install -y -qq ca-certificates curl >/dev/null

. /etc/os-release
case "${VERSION_CODENAME:-}" in
    trixie) PHP="php8.4" ;;
    bookworm)
        # Debian 12 ships PHP 8.2; sneaky-routes requires 8.3+. Use the sury.org repo.
        if [ ! -f /etc/apt/sources.list.d/php.list ]; then
            echo ">>> Adding the sury.org PHP repository..."
            curl -fsSLo /usr/share/keyrings/deb.sury.org-php.gpg https://packages.sury.org/php/apt.gpg
            echo "deb [signed-by=/usr/share/keyrings/deb.sury.org-php.gpg] https://packages.sury.org/php/ bookworm main" > /etc/apt/sources.list.d/php.list
        fi
        PHP="php8.3"
        ;;
    *) echo "Unsupported Debian release: ${VERSION_CODENAME:-unknown} (use Docker, docs/deployment.md)" >&2; exit 1 ;;
esac

echo ">>> Installing system packages..."
apt-get update -qq
apt-get install -y -qq ca-certificates curl git unzip sqlite3 nginx certbot python3-certbot-nginx ufw \
    "$PHP" "$PHP-cli" "$PHP-fpm" "$PHP-sqlite3" "$PHP-mbstring" "$PHP-xml" "$PHP-curl" "$PHP-zip" >/dev/null

if ! command -v composer >/dev/null 2>&1; then
    echo ">>> Installing Composer..."
    curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
    "$PHP" /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
    rm -f /tmp/composer-setup.php
fi

echo ">>> Fetching the application..."
if [ -d "$APP_DIR/.git" ]; then
    git -C "$APP_DIR" fetch origin main --quiet
    git -C "$APP_DIR" reset --hard origin/main --quiet
    cd "$APP_DIR"
else
    git clone --quiet "$REPO_URL" "$APP_DIR"
    cd "$APP_DIR"
fi

echo ">>> Installing application dependencies..."
composer install --no-interaction --prefer-dist --no-progress

if [ ! -f .env ]; then
    cp .env.example .env
fi

SCHEME="https"
[ "$NO_HTTPS" -eq 1 ] && SCHEME="http"
if grep -q '^APP_URL=' .env; then
    sed -i "s|^APP_URL=.*|APP_URL=${SCHEME}://${DOMAIN}|" .env
else
    echo "APP_URL=${SCHEME}://${DOMAIN}" >> .env
fi

grep -q '^APP_KEY=base64:' .env || "$PHP" artisan key:generate --force

mkdir -p database
touch database/database.sqlite

"$PHP" artisan migrate --force
"$PHP" artisan optimize

chown -R www-data:www-data storage bootstrap/cache database
chmod -R ug+rwX storage bootstrap/cache database

echo ">>> Configuring nginx..."
cat > /etc/nginx/sites-available/sneaky-routes <<EOF
server {
    listen 80;
    server_name ${DOMAIN};

    root ${APP_DIR}/public;
    index index.php;

    charset utf-8;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php\$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/${PHP}-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.\.(?!well-known).* {
        deny all;
    }
}
EOF

ln -sf /etc/nginx/sites-available/sneaky-routes /etc/nginx/sites-enabled/sneaky-routes
rm -f /etc/nginx/sites-enabled/default

if [ "$NO_HTTPS" -eq 0 ] && command -v certbot >/dev/null 2>&1; then
    echo ">>> Requesting a Let's Encrypt certificate..."
    if certbot certificates 2>/dev/null | grep -q " ${DOMAIN}\$"; then
        certbot --nginx -d "$DOMAIN" --non-interactive --keep-until-expiring --quiet
    else
        certbot --nginx -d "$DOMAIN" --non-interactive --agree-tos --register-unsafely-without-email --quiet
    fi
fi

nginx -t

echo ">>> Starting services..."
if [ -f /.dockerenv ] || ! command -v systemctl >/dev/null 2>&1; then
    # SysV restart races in containers; stop, then start explicitly.
    service "${PHP}-fpm" stop >/dev/null 2>&1 || true
    service "${PHP}-fpm" start >/dev/null 2>&1 || service "${PHP}-fpm" restart >/dev/null 2>&1
    service nginx stop >/dev/null 2>&1 || true
    service nginx start >/dev/null 2>&1 || service nginx restart >/dev/null 2>&1
else
    systemctl restart "${PHP}-fpm"
    systemctl restart nginx
fi

# Wait for the FPM socket before the smoke test.
for _ in 1 2 3 4 5 6 7 8 9 10; do
    [ -S "/run/php/${PHP}-fpm.sock" ] && break
    sleep 1
done

if command -v ufw >/dev/null 2>&1 && [ ! -f /.dockerenv ]; then
    echo ">>> Configuring the firewall..."
    ufw allow 22/tcp >/dev/null
    ufw allow 80/tcp >/dev/null
    ufw allow 443/tcp >/dev/null
    ufw --force enable >/dev/null
fi

echo ">>> Smoke test..."
curl -fsS --retry 5 --retry-connrefused -H "Host: ${DOMAIN}" http://127.0.0.1/ -o /dev/null

echo ">>> Done. sneaky-routes is running on ${SCHEME}://${DOMAIN}"
