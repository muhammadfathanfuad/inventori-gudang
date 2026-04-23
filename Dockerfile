FROM php:8.2-apache

# Update dan install dependensi sistem jika diperlukan
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Install ekstensi PHP (pdo_mysql dibutuhkan untuk database)
RUN docker-php-ext-install pdo pdo_mysql mysqli zip

# Aktifkan modul rewrite apache
RUN a2enmod rewrite

# Update permissions
RUN chown -R www-data:www-data /var/www/html
