FROM php:8.2-cli

# Set environment variables to make apt non-interactive
ENV DEBIAN_FRONTEND=noninteractive

# Install system dependencies with improved caching and error handling
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        ca-certificates \
        git unzip curl supervisor \
        libpng-dev libjpeg-dev libonig-dev libxml2-dev \
        zip libzip-dev && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-jpeg && \
    docker-php-ext-install -j$(nproc) pdo pdo_mysql zip pcntl gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy composer files first for better caching
COPY composer.json composer.lock ./

# Install PHP dependencies (cache this layer)
RUN composer install --no-scripts --no-autoloader --no-dev --prefer-dist

# Copy app source
COPY . .

# Complete composer installation and optimize
RUN composer dump-autoload --optimize --no-dev

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html/storage /var/www/html/bootstrap/cache

# Copy supervisord config
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Expose port
EXPOSE 8000

# Start supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
