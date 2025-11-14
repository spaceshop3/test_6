FROM php:8.2-apache

# Включаем mod_rewrite (если вдруг понадобится ЧПУ/роутинг)
RUN a2enmod rewrite

# Копируем весь сайт в директорию Apache
WORKDIR /var/www/html
COPY . /var/www/html

# На всякий случай выставим права
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
