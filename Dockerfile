# Stage 1: Build Frontend Assets (Tailwind v4 + Vanilla JS + Chart.js + React 3D Island)
FROM node:22-alpine AS frontend-builder
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources ./resources
COPY public ./public
COPY vite.config.js ./
RUN npm run build

# Stage 2: Install PHP Production Dependencies
FROM composer:2 AS vendor-builder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Stage 3: Lean Production PHP-FPM Runtime (Symfony 8 requires PHP >= 8.4.1)
FROM php:8.4-fpm-alpine AS app
WORKDIR /var/www

RUN apk add --no-cache libpng-dev libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql mbstring gd zip opcache

COPY . /var/www
COPY --from=vendor-builder /app/vendor /var/www/vendor
COPY --from=frontend-builder /app/public/build /var/www/public/build

RUN mkdir -p /var/www/storage/app/public /var/www/storage/framework/cache \
    /var/www/storage/framework/sessions /var/www/storage/framework/views \
    /var/www/storage/logs /var/www/bootstrap/cache \
    && chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

USER www-data
EXPOSE 9000
CMD ["php-fpm"]

# Stage 4: Nginx Static Web Server Serving /public and Built Assets
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/public /var/www/public
EXPOSE 80
