FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git curl zip unzip libsqlite3-dev libpng-dev libonig-dev libxml2-dev nodejs npm \
    && docker-php-ext-install pdo pdo_sqlite mbstring bcmath gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

RUN cp .env.example .env \
    && mkdir -p database \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache database

EXPOSE 10000

CMD sh -c 'APP_KEY=base64:dGVzdGtleWZvcnJlbW90ZWxhcmF2ZWxhcHAxMjM0NTY= php artisan migrate --force && APP_KEY=base64:dGVzdGtleWZvcnJlbW90ZWxhcmF2ZWxhcHAxMjM0NTY= php artisan db:seed --force && APP_KEY=base64:dGVzdGtleWZvcnJlbW90ZWxhcmF2ZWxhcHAxMjM0NTY= php artisan serve --host=0.0.0.0 --port=10000'