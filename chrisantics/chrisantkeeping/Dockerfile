FROM php:8.2-cli AS composer-deps
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev unzip git \
    && docker-php-ext-install -j"$(nproc)" intl \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /build
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

FROM php:8.2-apache
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libpng-dev libjpeg62-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd intl \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
RUN printf 'upload_max_filesize=8M\npost_max_size=10M\nmax_file_uploads=5\nmemory_limit=256M\nexpose_php=Off\n' > /usr/local/etc/php/conf.d/chrisantics.ini
WORKDIR /var/www/html
COPY --from=composer-deps /build/vendor ./vendor
COPY . .
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && printf '\n<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' >> /etc/apache2/apache2.conf \
    && mkdir -p writable/cache writable/logs writable/session writable/debugbar writable/uploads \
    && chown -R www-data:www-data writable
COPY docker/apache-entrypoint.sh /usr/local/bin/chrisantics-entrypoint
RUN chmod 0755 /usr/local/bin/chrisantics-entrypoint
EXPOSE 10000
ENTRYPOINT ["chrisantics-entrypoint"]
CMD ["apache2-foreground"]
