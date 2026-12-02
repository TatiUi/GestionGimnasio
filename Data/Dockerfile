FROM php:8.5-apache

RUN groupadd -f -g 1000 render-secrets \
    && usermod -aG "$(getent group 1000 | cut -d: -f1)" www-data

WORKDIR /var/www/html
EXPOSE 80

RUN a2enmod rewrite 
RUN a2enmod actions 
RUN docker-php-ext-install pdo pdo_mysql mysqli

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

COPY ./Data/composer.json .

RUN apt update && apt install -y zip
RUN apt update && apt install -y git

RUN composer install

COPY ./Data/src ./src
COPY ./Data/public ./public

RUN composer dump-autoload

RUN sed -i 's/DocumentRoot.*$/DocumentRoot \/var\/www\/html\/public/' /etc/apache2/sites-enabled/000-default.conf