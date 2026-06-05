FROM php:8.4-fpm

RUN apt-get update \
    && apt-get install -y git curl unzip libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libonig-dev default-mysql-client \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install pdo_mysql mbstring zip bcmath gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

CMD ["php-fpm"]
