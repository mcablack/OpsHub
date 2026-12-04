# syntax=docker/dockerfile:1
# Imagem única da API com dois alvos:
#   dev  -> código montado por volume, composer disponível (docker compose)
#   prod -> código e vendor copiados, sem dev-deps, opcache ligado (deploy)

FROM php:8.4-fpm-alpine AS base
RUN apk add --no-cache icu-libs libpq libzip \
 && apk add --no-cache --virtual .build $PHPIZE_DEPS icu-dev postgresql-dev libzip-dev linux-headers \
 && docker-php-ext-install -j"$(nproc)" pdo_pgsql intl zip opcache pcntl bcmath \
 && pecl install redis \
 && docker-php-ext-enable redis \
 && apk del .build \
 && rm -rf /tmp/pear
WORKDIR /var/www/api

FROM base AS dev
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY infra/docker/php/entrypoint.dev.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

FROM composer:2 AS vendor
WORKDIR /app
COPY apps/api/composer.json apps/api/composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY apps/api ./
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

FROM base AS prod
COPY infra/docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY --from=vendor --chown=www-data:www-data /app /var/www/api
USER www-data
HEALTHCHECK --interval=30s --timeout=5s CMD php-fpm -t || exit 1
CMD ["php-fpm"]
