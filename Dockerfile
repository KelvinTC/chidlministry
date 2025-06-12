FROM php:8.2-cli

ENV DEBIAN_FRONTEND=noninteractive

# Install dependencies in smaller chunks
RUN apt-get update
RUN apt-get install -y --no-install-recommends git unzip curl supervisor
RUN apt-get install -y --no-install-recommends libpng-dev libjpeg-dev libonig-dev
RUN apt-get install -y --no-install-recommends libxml2-dev libzip-dev
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install PHP extensions one by one
RUN docker-php-ext-configure gd --with-jpeg
RUN docker-php-ext-install pdo pdo_mysql
RUN docker-php-ext-install zip pcntl gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-dev --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-dev

RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html/storage /var/www/html/bootstrap/cache

COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

EXPOSE 8000
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
