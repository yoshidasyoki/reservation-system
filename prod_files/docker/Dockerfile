FROM php:8.5-apache

# Apacheの設定
COPY ./laravel/prod_files/apache/000-default.conf \
     /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

RUN apt-get update && \
    apt-get install -y curl zip unzip git libzip-dev

RUN docker-php-ext-install pdo pdo_mysql

# Node.js 24
RUN curl -fsSL https://deb.nodesource.com/setup_24.x | bash - && \
    apt-get install -y nodejs

COPY --from=composer:2.9.8 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/laravel

COPY ./laravel ./

RUN composer install

RUN npm install

# 本体コピー
COPY ./laravel .

# 環境変数のコピーとパーミッションの設定（初回実施時はコンテナ内でphp artisan key:generateを実施）
RUN cp .env.example .env
RUN chown -R www-data:www-data storage bootstrap/cache

CMD ["apache2-foreground"]
