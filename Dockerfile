FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN a2enmod rewrite

WORKDIR /var/www/html/galezarzal

COPY composer.json composer.lock ./

RUN COMPOSER_ALLOW_SUPERUSER=1 composer install \
    --no-interaction \
    --prefer-dist \
    --no-progress

COPY . .

RUN mkdir -p logs && chown -R www-data:www-data logs

RUN printf '%s\n' \
    '<DirectoryMatch "^/var/www/html/galezarzal/(database|logs|docs|features|scripts|tests|vendor)(/|$)">' \
    '    Require all denied' \
    '</DirectoryMatch>' \
    '<FilesMatch "^(\.|Dockerfile$|docker-compose\.yml$|README\.md$|composer\.json$|composer\.lock$|phpunit\.xml(\.dist)?$)">' \
    '    Require all denied' \
    '</FilesMatch>' \
    > /etc/apache2/conf-available/galezarzal-security.conf \
    && a2enconf galezarzal-security

EXPOSE 80
