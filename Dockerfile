# Build stage
FROM node:20-alpine AS builder

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build


# Production stage
FROM php:8.4-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    oniguruma-dev \
    icu-dev \
    linux-headers \
    $PHPIZE_DEPS

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl \
    opcache

# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Get latest Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for caching
COPY composer.json composer.lock ./

# Copy artisan and bootstrap/app.php (needed for post-autoload-dump scripts)
COPY artisan ./
COPY bootstrap/app.php ./bootstrap/app.php

# Copy routes (needed for package:discover)
COPY routes/web.php ./routes/web.php
COPY routes/console.php ./routes/console.php
COPY routes/auth.php ./routes/auth.php

# Copy controllers (needed for package:discover route actions)
COPY app/Http/Controllers ./app/Http/Controllers

# Create bootstrap/cache directory (needed for package:discover)
RUN mkdir -p bootstrap/cache

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress

# Copy application code
COPY . .

# Copy built assets from builder
COPY --from=builder /app/public/build ./public/build

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage /var/www/html/bootstrap/cache

# Copy nginx, supervisor and PHP-FPM configs
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/www.conf

# Create PHP-FPM socket directory
RUN mkdir -p /var/run/php

# Run migrations
RUN php artisan migrate --force || true

# Debug: enable debug mode as fallback (Render env vars override this)
ENV APP_DEBUG=true

# Expose port
EXPOSE 8080

# Start supervisor (manages nginx + php-fpm)
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]