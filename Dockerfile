# Base image
FROM php:8.2-apache

WORKDIR /var/www/html

# Install dependencies, PHP extensions, and MySQL client
RUN apt-get update && apt-get install -y \
    libpng-dev libonig-dev libxml2-dev zip unzip git curl default-mysql-client \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd \
    && a2enmod rewrite

# Copy Laravel project
COPY . .

# Copy composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set Apache document root to Laravel public folder
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# Fix permissions for storage and bootstrap cache (Windows-friendly)
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Use custom entrypoint script
ENTRYPOINT ["bash", "/var/www/html/docker-entrypoint.sh"]

# Expose port
EXPOSE 80
