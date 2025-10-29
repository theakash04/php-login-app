# Lightweight PHP + Apache
FROM php:8.2-apache

# Enable PDO MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache modules (optional but handy)
RUN a2enmod rewrite headers

# Set Apache docroot
WORKDIR /var/www/html
