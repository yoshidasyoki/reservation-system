FROM php:8.5-apache

# Apache初期設定
COPY docker/apache/000-default.conf \
     /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite

# 必要モジュールのインストール
RUN apt-get update && \
    apt-get install -y curl zip unzip git libzip-dev

RUN docker-php-ext-install pdo pdo_mysql

# Node.js（v24）のインストール
RUN curl -fsSL https://deb.nodesource.com/setup_24.x | bash - && \
    apt-get install -y nodejs

# npmのインストール
WORKDIR /var/www/laravel

COPY laravel/package.json laravel/package-lock.json ./

RUN npm install

# 本体データのコピー
COPY laravel/. ./

# composerと依存ライブラリのインストール
COPY --from=composer:2.9.8 /usr/bin/composer /usr/bin/composer

RUN composer install --no-dev

# Laravelの設定
#（php artisan key:generate, php artisan migrate, php artisan db:seedはコンテナ内で手動実行する必要あり）
RUN cp .env.example .env
RUN chown -R www-data:www-data storage && \
    php artisan key:generate

# フロント側のビルド実施（TailwindCSSを有効化）
RUN npm run build

CMD ["apache2-foreground"]
