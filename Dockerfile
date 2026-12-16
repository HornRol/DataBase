FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

RUN echo "display_errors=On" \
 > /usr/local/etc/php/conf.d/dev.ini

COPY public/ /var/www/html/
COPY src/ /var/www/src/