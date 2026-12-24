FROM dunglas/frankenphp:1.13.3-php8.4-alpine AS php

WORKDIR /app
RUN install-php-extensions pdo_pgsql mbstring intl zip opcache \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && apk add --no-cache --virtual .cap-tools libcap-utils \
    && if [ -n "$(getcap /usr/local/bin/frankenphp)" ]; then setcap -r /usr/local/bin/frankenphp; fi \
    && apk del .cap-tools

FROM php AS build
COPY --from=composer:2.8.11 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader
COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions \
        storage/framework/views storage/logs bootstrap/cache \
    && composer dump-autoload --no-dev --optimize \
    && chmod 755 docker-start.sh

FROM php AS runtime
ENV XDG_CONFIG_HOME=/tmp/config XDG_DATA_HOME=/tmp/data
COPY --from=build /app /app
# Only Laravel's runtime directories need write access.
COPY --from=build --chown=www-data:www-data /app/storage/ /app/storage/
COPY --from=build --chown=www-data:www-data /app/bootstrap/cache/ /app/bootstrap/cache/
RUN chown -R www-data:www-data storage bootstrap/cache
COPY Caddyfile /etc/frankenphp/Caddyfile
USER www-data
EXPOSE 8080
CMD ["/app/docker-start.sh"]
