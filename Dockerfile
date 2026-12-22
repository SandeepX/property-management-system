# Build Tailwind CSS and Vite assets without requiring Node.js on the host.
FROM node:22-alpine AS assets

WORKDIR /var/www/html

COPY package.json package-lock.json vite.config.js ./
COPY resources ./resources

RUN mkdir -p public \
    && npm ci --no-audit --no-fund \
    && npm run build

FROM php:8.3-fpm-alpine AS base

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_MEMORY_LIMIT=-1

RUN apk add --no-cache \
        bash \
        curl \
        freetype \
        libjpeg-turbo \
        libpng \
        libpq \
        libwebp \
        sqlite-libs \
        su-exec \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libpq-dev \
        libwebp-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" exif gd pcntl pdo_pgsql pgsql \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/conf.d/app.ini /usr/local/etc/php/conf.d/99-app.ini
COPY docker/php/php-fpm.conf /usr/local/etc/php-fpm.d/zz-app.conf
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

# Production dependencies only, cached independently from application source.
FROM base AS vendor-prod

COPY composer.json composer.lock ./

RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --prefer-dist \
        --no-interaction \
        --no-progress

# Local development / CI image with Pest, Pint and all dev dependencies.
FROM base AS development

COPY composer.json composer.lock ./

RUN composer install \
        --no-scripts \
        --no-autoloader \
        --prefer-dist \
        --no-interaction \
        --no-progress

COPY . .
COPY --from=assets /var/www/html/public/build ./public/build

RUN mkdir -p /usr/local/share/incognito-brand \
    && cp public/common/images/incognito-logo.png public/common/images/incognito-favicon.png /usr/local/share/incognito-brand/

RUN mkdir -p \
        bootstrap/cache \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
        public/common/images/small \
        public/common/images/medium \
    && chown -R www-data:www-data storage bootstrap/cache public/common/images \
    && touch .env.testing \
    && composer dump-autoload --optimize --no-scripts --no-interaction \
    && php artisan package:discover --ansi

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# Default production target: optimized autoloader, no dev dependencies.
FROM base AS production

ENV APP_ENV=production \
    APP_DEBUG=false

COPY --from=vendor-prod /var/www/html/vendor ./vendor

COPY . .
COPY --from=assets /var/www/html/public/build ./public/build

RUN mkdir -p /usr/local/share/incognito-brand \
    && cp public/common/images/incognito-logo.png public/common/images/incognito-favicon.png /usr/local/share/incognito-brand/

RUN mkdir -p \
        bootstrap/cache \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/testing \
        storage/framework/views \
        storage/logs \
        public/common/images/small \
        public/common/images/medium \
    && chown -R www-data:www-data storage bootstrap/cache public/common/images \
    && composer dump-autoload --optimize --no-dev --classmap-authoritative --no-scripts --no-interaction \
    && php artisan package:discover --ansi

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
