FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

RUN a2enmod rewrite

# Dev-PHP-instellingen: compat-shim, output buffering en geen warnings in output.
# Wordt verwijderd zodra T-020 (PDO-migratie) klaar is.
RUN printf 'auto_prepend_file = /var/www/html/tests/visual/mysql_compat.php\n\
output_buffering = On\n\
display_errors = Off\n\
error_reporting = E_ALL\n\
log_errors = On\n\
error_log = /var/log/php_errors.log\n' \
    > /usr/local/etc/php/conf.d/dev-compat.ini

# Sta .htaccess overrides toe zodat mod_rewrite werkt
RUN sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

WORKDIR /var/www/html
