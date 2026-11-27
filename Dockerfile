FROM php:8.4-cli-alpine
# pcntl: o reverb:start trata SIGINT/SIGTERM
RUN apk add --no-cache libpq-dev && docker-php-ext-install pdo_pgsql pcntl
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app

COPY ./ ./
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && rm -f .env

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
