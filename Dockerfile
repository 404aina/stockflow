# 1. Use PHP 8.4 with Apache
FROM php:8.4-apache

# 2. Install required system packages
RUN apt-get update && apt-get install -y \
    --no-install-recommends \
    libpq-dev \
    libzip-dev \
    libonig-dev \
    unzip \
    && docker-php-ext-install \
        pdo_pgsql \
        mbstring \
        zip \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# 3. Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 4. Enable Apache URL rewriting
RUN a2enmod rewrite

# 5. Set the application directory
WORKDIR /var/www/html

# 6. Copy StockFlow into the container
COPY . .

# 7. Install Laravel dependencies
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist

# 8. Prepare Laravel writable directories
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# 9. Configure Apache to serve Laravel's public directory
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|g' \
    /etc/apache2/sites-available/000-default.conf

# 10. Allow Laravel routing
RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    > /etc/apache2/conf-available/stockflow.conf \
    && a2enconf stockflow

# 11. Configure Apache for Render's default port
RUN sed -i 's/Listen 80$/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf

# 12. Expose the application port
EXPOSE 10000

# 13. Start Apache
CMD ["apache2-foreground"]