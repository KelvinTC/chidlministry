FROM php:8.2-cli

# Install system dependencies (split into two steps)
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        git unzip curl supervisor \
        libpng-dev libjpeg-dev libonig-dev libxml2-dev \
        zip libzip-dev && \
    rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql zip pcntl gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy app source
COPY . .

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html/storage /var/www/html/bootstrap/cache

# Install PHP dependencies
RUN composer install --optimize-autoloader --no-dev

# Copy supervisord config
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Expose port for Laravel dev server
EXPOSE 8000

# Start supervisor to run both Laravel and Horizon
CMD ["/usr/bin/supervisord"]
