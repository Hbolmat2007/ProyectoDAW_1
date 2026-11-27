FROM php:8.4-apache

COPY web/ /var/www/html/

EXPOSE 80