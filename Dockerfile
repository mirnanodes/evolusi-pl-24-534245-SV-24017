# =============================================================================
# Tahap 1 — build: Composer dan seluruh alat bantu hanya ada di tahap ini
# =============================================================================
FROM php:8.3-cli-alpine AS build

RUN apk add --no-cache git unzip

COPY --from=composer:2.10 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Daftar dependensi dulu, supaya layer ini tetap ter-cache selama
# composer.json / composer.lock tidak berubah.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader --no-progress

COPY . .
RUN composer dump-autoload --optimize --no-dev

# =============================================================================
# Tahap 2 — runtime: hanya PHP, kode aplikasi, dan vendor/
# =============================================================================
FROM php:8.3-cli-alpine AS runtime

RUN addgroup -S app && adduser -S -G app app

WORKDIR /var/www/html

COPY --from=build --chown=app:app /app ./

USER app

EXPOSE 8000

HEALTHCHECK --interval=15s --timeout=5s --start-period=20s --retries=3 \
    CMD wget -qO- http://127.0.0.1:8000/up > /dev/null || exit 1

CMD ["sh", "-c", "[ -f .env ] || { cp .env.example .env && php artisan key:generate --force; }; touch database/database.sqlite; php artisan migrate --force; exec php artisan serve --host=0.0.0.0 --port=8000"]
