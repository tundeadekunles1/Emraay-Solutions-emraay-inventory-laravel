FROM php:8.3-cli

# Set working directory
WORKDIR /var/www

# Install MySQL PDO extension (minimal install to avoid network issues)
RUN docker-php-ext-install pdo pdo_mysql

# Copy existing application directory contents
COPY . /var/www

# Expose port 8000 for PHP built-in server
EXPOSE 8000
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
