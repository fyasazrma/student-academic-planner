# Stage 1: Build aset frontend (Tailwind CSS v4, Vite 8, dan font lokal Plus Jakarta Sans)
FROM node:22-bookworm-slim AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build


# Stage 2: Runtime PHP 8.5 Apache untuk Render Free + TLS TiDB Cloud Starter
FROM php:8.5-apache-bookworm AS runtime

ENV PORT=10000 \
    APACHE_DOCUMENT_ROOT=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_NO_INTERACTION=1

# Paket sistem: ca-certificates (TLS TiDB) + pustaka build ekstensi PHP yang dibutuhkan composer.json
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    git \
    unzip \
    libfreetype-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libicu-dev \
    libzip-dev \
    && update-ca-certificates \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        gd \
        intl \
        bcmath \
        zip \
    && rm -rf /var/lib/apt/lists/*
# Catatan PHP 8.5: OPcache sudah terkompilasi secara bawaan di core PHP 8.5
# dan tidak diinstal lewat docker-php-ext-install.

# Gunakan php.ini produksi + konfigurasi khusus aplikasi (upload 10 MB, OPcache, timezone)
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/app.ini /usr/local/etc/php/conf.d/99-app.ini

# Konfigurasi Apache: mod_rewrite, mod_headers, port dinamis Render (${PORT}), dan DocumentRoot /public
RUN a2enmod rewrite headers \
    && printf 'ServerName localhost\n' > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && printf 'Listen ${PORT}\n' > /etc/apache2/ports.conf
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Salin Composer v2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Instal dependency PHP produksi terlebih dahulu untuk memanfaatkan cache layer Docker
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-progress \
    --no-scripts

# Salin seluruh kode aplikasi dan hasil build Vite dari Stage 1
COPY . .
COPY --from=assets /app/public/build ./public/build

# Salin CA Certificate TiDB Cloud untuk koneksi SSL
COPY docker/certs/ca.pem /etc/ssl/certs/tidb-ca.pem

# Optimasi autoloader & package discovery setelah seluruh source tersedia
RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && php artisan package:discover --ansi --no-interaction

# Siapkan struktur direktori writable Laravel dan hak akses www-data
RUN mkdir -p \
        storage/app/private \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Pasang entrypoint (normalisasi LF agar aman bila di-build dari Windows)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
