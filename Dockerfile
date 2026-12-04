FROM php:8.2-cli

# Install system dependencies & PHP extensions
RUN apt-get update && apt-get install -y \
    git curl zip unzip libsqlite3-dev libpng-dev libonig-dev libxml2-dev nodejs npm \
    && docker-php-ext-install pdo pdo_sqlite mbstring bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Install PHP & Node dependencies and build frontend assets
RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

# Prepare environment & SQLite database
RUN cp .env.example .env \
    && sed -i 's|^APP_ENV=.*|APP_ENV=production|g' .env \
    && sed -i 's|^APP_URL=.*|APP_URL=https://plmun-roomsync.onrender.com|g' .env \
    && sed -i 's|^APP_KEY=.*|APP_KEY=base64:dGVzdGtleWZvcnJlbW90ZWxhcmF2ZWxhcHAxMjM0NTY=|g' .env \
    && mkdir -p database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

CMD php artisan migrate --force \
    && php artisan db:seed --force \
    && php artisan serve --host=0.0.0.0 --port=10000