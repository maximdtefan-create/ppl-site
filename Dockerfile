FROM php:8.2-apache

# Enable Apache modules
RUN a2enmod rewrite

# Enable AllowOverride so .htaccess files work
RUN sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Copy the site files into the web root
COPY . /var/www/html/

# Create writable directories for victim data and lock files
RUN mkdir -p /var/www/html/Steps/panel/graveyard/{status,data,inst,confirmation,cp,device} && \
    mkdir -p /var/www/html/Steps/ult && \
    chmod -R 0777 /var/www/html/Steps/panel/graveyard && \
    chmod -R 0777 /var/www/html/Steps/ult && \
    chmod -R 0777 /var/www/html/Steps/auth && \
    chmod -R 0777 /var/www/html/Steps/panel

# Apache listens on PORT injected by Railway
ENV PORT=8080
RUN sed -i "s/Listen 80/Listen \${PORT}/" /etc/apache2/ports.conf && \
    sed -i 's/<VirtualHost \*:80>/<VirtualHost *:'${PORT}'>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 8080

# Start Apache in foreground
CMD ["apache2-foreground"]
