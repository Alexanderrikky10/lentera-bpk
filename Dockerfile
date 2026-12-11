# syntax=docker/dockerfile:1

# =============================================================================
# LENTERA — image produksi untuk Railway
#
# Tahap 1 (assets) : build aset Vite + Tailwind di Node 22.
# Tahap 2 (runtime): PHP 8.3 + Apache, document root diarahkan ke public/.
#
# Railway otomatis memakai berkas ini karena namanya "Dockerfile"
# (lihat juga railway.json di root proyek).
# =============================================================================

# -----------------------------------------------------------------------------
# Tahap 1 — build aset frontend
# -----------------------------------------------------------------------------
FROM node:22-alpine AS assets

WORKDIR /app

# Manifes disalin lebih dulu agar layer `npm ci` di-cache selama dependensi tetap.
COPY package.json package-lock.json .npmrc ./
RUN npm ci --ignore-scripts

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build


# -----------------------------------------------------------------------------
# Tahap 2 — runtime PHP 8.3 + Apache
# -----------------------------------------------------------------------------
FROM php:8.3-apache AS runtime

# Nilai bawaan; seluruhnya dapat ditimpa variabel lingkungan Railway.
ENV APP_ENV=production \
    APP_DEBUG=false \
    COMPOSER_ALLOW_SUPERUSER=1 \
    PORT=8080

# Ekstensi PHP yang dipakai LENTERA (lihat README bagian Prasyarat).
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev libzip-dev unzip \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring bcmath zip opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Apache: rewrite (.htaccess Laravel), headers (manifest/service worker),
# deflate (gzip respons), lalu buang vhost bawaan agar diganti konfigurasi kita.
RUN a2enmod rewrite headers deflate filter \
    && rm -f /etc/apache2/sites-enabled/000-default.conf

# Batas unggah video Lensa + OPcache produksi.
COPY docker/php.ini /usr/local/etc/php/conf.d/99-lentera.ini

# Virtual host: DocumentRoot -> /var/www/html/public, AllowOverride All.
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
RUN ln -s /etc/apache2/sites-available/000-default.conf /etc/apache2/sites-enabled/000-default.conf

# Composer untuk memasang dependensi produksi di dalam image.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Layer dependensi dipisah agar cache build tidak hilang saat kode berubah.
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --no-scripts \
        --no-autoloader

# Salin aplikasi (lihat .dockerignore: tanpa vendor/, node_modules/, .env).
COPY . .

# Aset hasil build Vite dari tahap 1.
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --no-dev --optimize --no-interaction \
    && mkdir -p \
        storage/app/private \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x docker/entrypoint.sh

EXPOSE 8080

# Entrypoint menyesuaikan port Railway, menunggu database, migrasi, cache, lalu
# menjalankan Apache di foreground.
ENTRYPOINT ["sh", "/var/www/html/docker/entrypoint.sh"]
