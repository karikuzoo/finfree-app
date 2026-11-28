# Image untuk menjalankan Arus di server sendiri lewat Docker Compose
# (docker-compose.yml) — lihat docs/DEPLOY-SERVER.md.
#
# Dua tahap: aset frontend dibangun dengan Node, lalu hanya hasilnya
# (public/build) yang dibawa ke image PHP. Node tidak ikut ke image akhir.

# ── Tahap 1: aset frontend ──────────────────────────────────────────────
FROM node:22-bookworm-slim AS aset

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build


# ── Tahap 2: aplikasi ───────────────────────────────────────────────────
FROM php:8.4-cli-bookworm

# pdo_pgsql: basis data. gd: foto profil ditulis ulang sebagai WebP
# (AvatarService). zip: ekspor Excel (OpenSpout). intl, bcmath: dipakai
# paket Laravel. opcache: supaya tidak mengurai ulang PHP setiap permintaan.
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_pgsql gd zip intl bcmath opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist

COPY . .
COPY --from=aset /app/public/build ./public/build

# public/hot hanya ada saat `npm run dev` di laptop; bila ikut terbawa,
# halaman mencari aset di localhost:5173 milik pengunjung.
RUN rm -f public/hot \
    && composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chmod -R ug+rwX storage bootstrap/cache

# `php artisan serve` dengan beberapa pekerja — cukup untuk demo kecil.
# Untuk produksi sungguhan, ganti dengan PHP-FPM/FrankenPHP.
ENV PHP_CLI_SERVER_WORKERS=4

EXPOSE 10000

CMD ["sh", "docker/start.sh"]
