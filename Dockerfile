FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
        postgresql-dev \
        postgresql-client \
    && docker-php-ext-install pdo_pgsql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-interaction --no-autoloader --no-scripts --prefer-dist

COPY . .

RUN composer install --no-interaction --no-scripts --prefer-dist

COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]
