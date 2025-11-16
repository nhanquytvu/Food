FROM php:8.1-apache

# Cài đặt extensions cần thiết
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy source code
COPY . /var/www/html/

# Cấp quyền
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80