FROM php:8.2-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libzip-dev \
    unzip \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_pgsql pgsql zip gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

RUN composer install --optimize-autoloader --no-interaction --no-progress

EXPOSE 8000

CMD ["sh", "-c", "if [ -z \"$APP_KEY\" ] || [ \"$APP_KEY\" = \"base64:dummykeyreplacethisinproduction\" ]; then php artisan key:generate --force; fi && php artisan serve --host=0.0.0.0 --port=8000"]
