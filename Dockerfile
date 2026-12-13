FROM php:8.3-apache

# Serve public/ as the document root and allow the .htaccess rewrites.
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN a2enmod rewrite headers \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
        /etc/apache2/sites-available/000-default.conf /etc/apache2/apache2.conf \
    && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf

# Composer needs unzip (dist archives); git covers VCS fallbacks.
RUN apt-get update -qq \
    && apt-get install -y -qq --no-install-recommends unzip git \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install dependencies first so this layer caches independently of the app code.
COPY composer.json composer.lock ./
# The composer.json references plugins/sneakyroutes-mobile as a path repository,
# so it must exist before composer install resolves the lock file.
COPY plugins/ plugins/
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts --no-progress

COPY . .
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["entrypoint.sh"]
