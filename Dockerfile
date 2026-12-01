FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --ignore-platform-reqs

FROM php:8.3-fpm-alpine
RUN apk add --no-cache postgresql-dev && docker-php-ext-install pdo_mysql pdo_pgsql
WORKDIR /var/www/html
COPY --from=vendor /app/vendor vendor
COPY . .
RUN chown -R www-data:www-data storage bootstrap/cache
USER www-data
