FROM php:8.2-apache

# Устанавливаем расширение pdo_mysql — это решает "could not find driver"
RUN docker-php-ext-install pdo_mysql mysqli

# Включаем mod_rewrite (на всякий случай, полезно для ЧПУ)
RUN a2enmod rewrite

# Права на папку (чтобы не было проблем с записью)
RUN chown -R www-data:www-data /var/www/html

# Порт и команда запуска (по умолчанию от образа)
EXPOSE 80
CMD ["apache2-foreground"]