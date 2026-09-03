# Official PHP Apache runtime
FROM php:8.2-apache

# Install and enable mysqli and pdo_mysql extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Copy project files to Apache root
COPY hospital/ /var/www/html/

# Set proper file permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose standard web port
EXPOSE 80

# Start Apache in foreground
CMD ["apache2-foreground"]
