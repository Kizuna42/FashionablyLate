FROM php:8.4-cli-bookworm

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && docker-php-ext-install -j2 pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
