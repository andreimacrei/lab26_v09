FROM php:8.4-fpm
RUN apt-get update && apt-get install -y libsqlite3-dev libonig-dev libxml2-dev unzip git apache2-utils && docker-php-ext-install pdo_sqlite mbstring opcache && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . /app
RUN composer install --no-dev --optimize-autoloader --no-interaction && mkdir -p var/log && chown -R www-data:www-data var
COPY config/opcache.ini /usr/local/etc/php/conf.d/90-opcache.ini
