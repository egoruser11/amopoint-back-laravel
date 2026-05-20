FROM composer:2 AS composer

FROM php:8.4-fpm

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN set -eux; \
    savedAptMark="$(apt-mark showmanual)"; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        libzip-dev \
        unzip; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        pdo_mysql \
        zip; \
    apt-mark auto '.*' > /dev/null; \
    apt-mark manual $savedAptMark unzip libzip5; \
    apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
    apt-get clean; \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY ./docker/app/php.ini /usr/local/etc/php/conf.d/php.ini

WORKDIR /var/www
