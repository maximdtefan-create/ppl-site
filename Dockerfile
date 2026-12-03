FROM php:8.2-apache

# Enable Apache rewrite module (common for PHP sites)
RUN a2enmod rewrite

# Copy the site files into the web root
COPY . /var/www/html/

# Apache listens on PORT injected by Railway
ENV PORT=8080
RUN sed -i "s/Listen 80/Listen \${PORT}/" /etc/apache2/ports.conf && \
    sed -i 's/<VirtualHost \*:80>/<VirtualHost *:'${PORT}'>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 8080

# Start Apache in foreground
CMD ["apache2-foreground"]
