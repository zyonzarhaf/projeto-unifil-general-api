FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

FROM php:8.4-cli-alpine
RUN apk add --no-cache libpq-dev && docker-php-ext-install pdo_pgsql
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY --from=vendor /app/vendor ./vendor
COPY ./ ./
RUN composer dump-autoload --optimize \
    && APP_KEY=base64:dummykeyforbuildonlyxxxxxxxxxx= php artisan package:discover --ansi
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
