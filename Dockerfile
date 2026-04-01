FROM php:8.2-apache

# Install required system packages and PHP extensions.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" mysqli gd zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Use default Apache document root (/var/www/html).
COPY . /var/www/html

# Ensure runtime writable directories are writable by www-data.
RUN mkdir -p /var/www/html/img_qrcode /var/www/html/img_kartu \
    && chown -R www-data:www-data /var/www/html/img_qrcode /var/www/html/img_kartu
