FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev unzip \
    && docker-php-ext-install -j"$(nproc)" mbstring mysqli pdo_mysql \
    && a2enmod rewrite \
    && printf '%s\n' 'DirectoryIndex disabled' 'DirectoryIndex sdoc.php index.php index.html' > /etc/apache2/conf-available/sdoc.conf \
    && a2enconf sdoc \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY --chown=root:www-data composer.json composer.lock ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --no-interaction --prefer-dist --no-progress
COPY --chown=root:www-data . .
RUN chown -R www-data:www-data img \
    && chmod -R u+rwX img
