FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    git curl zip unzip libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . /var/www

# Apache config
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Create necessary directories if they don't exist
RUN mkdir -p /var/www/storage/logs \
    && mkdir -p /var/www/bootstrap/cache

# Set proper permissions for storage and bootstrap cache
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Laravel setup (SAFE)
RUN cp .env.example .env || true \

# Generate app key if not present
RUN php artisan key:generate --no-interaction || true

# Cache configuration but don't migrate (migrations should run on startup)
RUN php artisan config:cache || true
RUN php artisan cache:clear || true

# Build frontend assets if needed
RUN npm install 2>/dev/null || true
RUN npm run build 2>/dev/null || true

EXPOSE 80