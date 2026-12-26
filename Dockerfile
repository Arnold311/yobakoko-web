FROM php:8.4-cli

WORKDIR /app

# Extensions PHP requises
RUN apt-get update && apt-get install -y \
    unzip curl git libsqlite3-dev libzip-dev libpng-dev \
    nodejs npm \
    && docker-php-ext-install pdo_sqlite zip bcmath gd \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Dependances PHP
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Dependances JS
COPY package.json package-lock.json ./
RUN npm ci

# Code source
COPY . .

# Autoloader + build frontend
RUN composer dump-autoload --optimize \
    && npm run build

# Permissions storage
RUN mkdir -p storage/framework/{cache/data,sessions,views} \
    storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Base SQLite vide
RUN touch database/database.sqlite

EXPOSE 8000

# Demarrage : migrations + seed + serveur
CMD php artisan migrate --force \
    && php artisan db:seed --force \
    && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
