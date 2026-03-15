FROM php:8.5-cli

# tools + PostgreSQL extension
RUN apt-get update && apt-get install -y --no-install-recommends \
        unzip curl git libzip-dev zlib1g-dev libicu-dev libonig-dev libxml2-dev \
        build-essential pkg-config ca-certificates sudo gnupg2 libpq-dev postgresql-client \
    && docker-php-ext-install pdo pdo_pgsql zip intl mbstring xml \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash \
    && mv /root/.symfony*/bin/symfony /usr/local/bin/symfony

WORKDIR /var/www/html
COPY . .

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist

# symfony server which waits for database
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]