#!/bin/sh
set -e

cd /var/www/html

# The image is stateless by design; sneaky-routes stores no user data,
# so a fresh .env and APP_KEY per container is acceptable.
if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

mkdir -p database
touch database/database.sqlite

php artisan package:discover --ansi
php artisan migrate --force
php artisan optimize

chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
