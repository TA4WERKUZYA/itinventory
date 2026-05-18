FROM php:8.3-fpm-alpine

RUN sed -i 's|https://|http://|g' /etc/apk/repositories && \
    apk update && \
    apk add --no-cache ca-certificates && \
    update-ca-certificates

RUN apk add --no-cache \
    nginx supervisor libpng-dev libzip-dev zip unzip curl git \
    sqlite-dev mysql-client postgresql-dev autoconf g++ make linux-headers

RUN docker-php-ext-install pdo pdo_mysql pdo_pgsql pdo_sqlite zip gd bcmath opcache

RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/default.conf /etc/nginx/conf.d/default.conf
COPY docker/php.ini /usr/local/etc/php/php.ini
COPY docker/www.conf /usr/local/etc/php-fpm.d/www.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

WORKDIR /var/www
COPY . .

RUN composer update --optimize-autoloader --no-interaction --ignore-platform-reqs

RUN npm install -g n && n 20
RUN npm install && npm run build

RUN chown -R www-data:www-data /var/www && \
    chmod -R 755 /var/www/storage && \
    chmod -R 755 /var/www/bootstrap/cache

RUN mkdir -p /var/www/database && touch /var/www/database/database.sqlite
RUN php artisan key:generate && php artisan migrate --force
RUN php artisan config:cache && php artisan route:cache && php artisan view:cache

HEALTHCHECK --interval=30s --timeout=10s --start-period=30s --retries=3 \
    CMD curl -f http://localhost:8080/up || exit 1

EXPOSE 8080

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
