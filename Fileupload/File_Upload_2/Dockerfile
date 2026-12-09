FROM php:7.3-apache

WORKDIR /var/www/html/
COPY ./src .

RUN mkdir -p /var/www/html/upload \
    && chown -R www-data:www-data /var/www/html \
    && chmod 755 /var/www/html \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && chmod 775 /var/www/html/upload \
    && a2enmod rewrite

COPY upload.conf /etc/apache2/conf-available/upload.conf

RUN a2enconf upload