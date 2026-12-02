FROM php:8.4-apache

RUN apt-get update && \
    apt-get install -y \
        firebird-dev \
        libfbclient2 \
        && \
    docker-php-ext-install pdo_firebird && \
    rm -rf /var/lib/apt/lists/*

COPY web/ /var/www/html/

EXPOSE 80