# Node stage - build frontend
FROM node:18 AS node-build
WORKDIR /app
COPY package*.json vite.config.js ./
RUN npm ci
COPY resources resources
COPY public public
RUN npm run build

# Composer stage - install PHP dependencies
FROM composer:2 AS composer-build
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Final stage - PHP + Nginx
FROM php:8.1-fpm
# install system deps
RUN apt-get update && apt-get install -y nginx libpng-dev libzip-dev zip unzip git \
    && docker-php-ext-install pdo pdo_mysql zip

# create app dir
WORKDIR /srv/app

# copy vendor
COPY --from=composer-build /app/vendor ./vendor

# copy app files
COPY . .

# copy built assets from node stage
COPY --from=node-build /app/public ./public

# nginx config
COPY ./nginx.conf /etc/nginx/sites-enabled/default

# permissions
RUN chown -R www-data:www-data /srv/app/storage /srv/app/bootstrap/cache

# expose port used by nginx
EXPOSE 80

# start script
CMD ["./start.sh"]
