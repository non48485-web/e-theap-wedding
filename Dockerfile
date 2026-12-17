FROM node:22-alpine AS assets
WORKDIR /build
COPY package.json package-lock.json vite.config.js tailwind.config.js postcss.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm ci && npm run build

FROM php:8.2-cli-alpine
RUN apk add --no-cache libzip-dev zip unzip icu-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql bcmath zip exif

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .
COPY --from=assets /build/public/build /app/public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && sed -i 's/\r$//' /app/docker/start.sh \
    && chmod +x /app/docker/start.sh \
    && mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080
CMD ["/app/docker/start.sh"]
