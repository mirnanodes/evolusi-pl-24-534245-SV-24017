FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Daftar dependensi disalin DULU, baru kode aplikasi.
# Layer composer install hanya dibangun ulang kalau composer.json / composer.lock berubah.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

COPY . .
RUN composer dump-autoload --optimize

EXPOSE 8000

CMD ["sh", "-c", "[ -f .env ] || { cp .env.example .env && php artisan key:generate --force; }; touch database/database.sqlite; php artisan migrate --force; exec php artisan serve --host=0.0.0.0 --port=8000"]
