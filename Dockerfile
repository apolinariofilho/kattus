FROM node:20-alpine AS assets
WORKDIR /src
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY . .
RUN npm run build

FROM php:8.2-cli AS php-deps
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev unzip && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install -j"$(nproc)" bcmath gd intl pdo_mysql zip exif && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install calendar
WORKDIR /src
COPY . .
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
RUN composer dump-autoload --no-dev --optimize

FROM php:8.2-apache
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev unzip && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install -j"$(nproc)" bcmath gd intl pdo_mysql zip exif && printf 'upload_max_filesize=100M\npost_max_size=110M\nmemory_limit=256M\nmax_execution_time=120\n' > /usr/local/etc/php/conf.d/uploads.ini && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install calendar
COPY --from=php-deps /src/vendor /var/www/html/vendor
COPY . /var/www/html
COPY --from=assets /src/public/build /var/www/html/public/build
COPY infra/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY infra/entrypoint.sh /usr/local/bin/kattus-entrypoint
WORKDIR /var/www/html
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache && sed -i 's/\r$//' /usr/local/bin/kattus-entrypoint && chmod +x /usr/local/bin/kattus-entrypoint && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
WORKDIR /var/www/html
EXPOSE 80
ENTRYPOINT ["/usr/local/bin/kattus-entrypoint"]
