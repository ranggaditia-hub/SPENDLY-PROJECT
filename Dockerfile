
FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh

RUN chmod +x /usr/local/bin/docker-entrypoint.sh

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000

ENTRYPOINT ["docker-entrypoint.sh"]

CMD ["apache2-foreground"]
