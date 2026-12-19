FROM php:8.2-apache

# Расширения для работы с MySQL
RUN docker-php-ext-install pdo pdo_mysql

# mod_rewrite нужен для красивых URL
RUN a2enmod rewrite

# Корень сайта — папка public (так безопаснее: код вне веб-доступа)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
RUN printf '<Directory ${APACHE_DOCUMENT_ROOT}>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
    > /etc/apache2/conf-available/app.conf \
 && a2enconf app