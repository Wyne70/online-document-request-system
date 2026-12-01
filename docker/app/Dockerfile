# ==========================================
# Stage 1: Build frontend assets
# ==========================================
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./

RUN npm ci

COPY . .

RUN npm run build


# ==========================================
# Stage 2: Build Laravel application
# ==========================================
FROM php:8.3-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libicu-dev \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        gd \
        zip \
        bcmath \
        intl \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP dependencies
COPY composer.json composer.lock ./

RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts

# Copy Laravel application
COPY . .

# Copy compiled frontend assets
COPY --from=frontend /app/public/build ./public/build

# Remove development caches and discover production packages
RUN rm -f bootstrap/cache/*.php \
    && composer dump-autoload --no-dev --optimize --no-scripts \
    && php artisan package:discover --ansi

# Prepare writable Laravel directories
RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Run as non-root user
USER www-data

EXPOSE 10000

# Run migrations and idempotent seeders, then start:
#   1. the Laravel HTTP server (the Render web service), and
#   2. a database queue worker in the background so queued jobs
#      (FCM pushes, SMS notifications) actually execute on Render.
# Run migrations and idempotent seeders, then start:
#   1. the Laravel HTTP server — php artisan serve is SINGLE-THREADED, so it
#      serializes concurrent requests (a desktop login blocks a mobile user's
#      request → mobile logins appear broken). PHP_CLI_SERVER_WORKERS makes
#      the built-in server spawn multiple worker processes to serve requests
#      in parallel, which is what mobile + desktop simultaneous use needs.
#   2. a database queue worker in the background so queued jobs
#      (FCM pushes, SMS notifications) actually execute on Render.
CMD ["sh", "-c", "php artisan migrate --force && php artisan db:seed --force && (php artisan queue:work --tries=3 --max-time=3600 > storage/logs/queue-worker.log 2>&1 &) && exec php -d variables_order=EGPCS artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]

# The built-in server reads PHP_CLI_SERVER_WORKERS from the environment.
ENV PHP_CLI_SERVER_WORKERS=8
