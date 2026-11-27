# =========================================================================
# Dockerfile: PHP 7.2 + Apache
# Builds a custom container image with MySQL PDO and MySQLi extensions
# =========================================================================

FROM php:7.2-apache

# Metadata
LABEL maintainer="Docker Learner"
LABEL description="PHP 7.2 Apache environment with MySQL PDO extensions"

# Install PHP extensions required to connect to MySQL database
# docker-php-ext-install is a helper built into official PHP Docker images
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Enable Apache mod_rewrite for clean routing if needed
RUN a2enmod rewrite

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy all files from local ./src folder to Apache document root inside container
COPY src/ /var/www/html/

# Set appropriate permissions for the Apache web server user
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Expose HTTP port 80
EXPOSE 80

# Apache runs by default in the foreground in this image
CMD ["apache2-foreground"]
