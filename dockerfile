FROM php:8.1-apache

RUN apt-get update && apt-get install -y nginx && apt-get clean

RUN docker-php-ext-install mysqli pdo pdo_mysql

COPY index.php /var/www/html/index.php

COPY nginx.conf /etc/nginx/nginx.conf

EXPOSE 80 4500

CMD nginx && apache2-foreground