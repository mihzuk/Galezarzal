FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

# GD reduce las fotos que suben los vendedores y EXIF las endereza (#68)
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libjpeg62-turbo-dev libpng-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install gd exif \
    && rm -rf /var/lib/apt/lists/*

# Fotos de celular de hasta 8 MB (#68)
RUN printf '%s\n' \
    'upload_max_filesize = 8M' \
    'post_max_size = 10M' \
    > /usr/local/etc/php/conf.d/galezarzal-subidas.ini

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

RUN a2enmod rewrite

WORKDIR /var/www/html/galezarzal

COPY composer.json composer.lock ./

RUN COMPOSER_ALLOW_SUPERUSER=1 composer install \
    --no-interaction \
    --prefer-dist \
    --no-progress

COPY . .

RUN mkdir -p logs uploads/productos && chown -R www-data:www-data logs uploads

RUN printf '%s\n' \
    '<DirectoryMatch "^/var/www/html/galezarzal/(database|logs|docs|features|scripts|tests|vendor)(/|$)">' \
    '    Require all denied' \
    '</DirectoryMatch>' \
    '<FilesMatch "^(\.|Dockerfile$|docker-compose\.yml$|README\.md$|composer\.json$|composer\.lock$|phpunit\.xml(\.dist)?$)">' \
    '    Require all denied' \
    '</FilesMatch>' \
    '<Directory "/var/www/html/galezarzal/uploads">' \
    '    php_admin_flag engine off' \
    '    Options -Indexes' \
    '    <FilesMatch "\.(?i:php|phtml|phar|php\d)$">' \
    '        Require all denied' \
    '    </FilesMatch>' \
    '</Directory>' \
    > /etc/apache2/conf-available/galezarzal-security.conf \
    && a2enconf galezarzal-security

EXPOSE 80
