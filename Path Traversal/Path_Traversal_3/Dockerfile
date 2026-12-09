FROM php:7.3-apache

RUN mkdir /var/www/html/upload/

RUN chown -R root:www-data /var/www/html/upload

RUN a2enmod headers

COPY ./config/apache2.conf /etc/apache2/apache2.conf
COPY ./config/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY ./src/ /var/www/html/

RUN apt update

RUN chown -R root:www-data /var/www/html
RUN chmod 755 /var/www/html
RUN chmod 755 /var/www/html/upload
RUN find . -type f -exec chmod 644 {} \;
RUN find . -type d -exec chmod 755 {} \;
# add write permission for upload file
RUN chmod g+w /var/www/html/upload/

RUN chmod +t -R /var/www/html/
RUN chmod +t -R /var/www/html/upload/
RUN echo "FLAG{PATH_TRAVERSAL_3}" > /flag.txt