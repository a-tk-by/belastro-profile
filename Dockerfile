FROM php:8.5-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zlib1g-dev \
    libxml2-dev \
    default-mysql-client \
    curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql mbstring exif pcntl bcmath gd zip xml \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer (copy from official composer image)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first to install deps (cache layer)
COPY composer.json composer.lock* /var/www/html/
RUN if [ -f composer.json ]; then composer install --no-dev --prefer-dist --no-scripts --no-interaction || true; fi

# Copy application
## Do NOT copy application files into the image.
## Application source will be mounted from the host at runtime
## Example docker-compose volume: ./app:/var/www/html
VOLUME ["/var/www/html"]

## If you need dependencies built into the image, run `composer install`
## at runtime or build them into a separate build image.

EXPOSE 9000
CMD ["php-fpm"]
