FROM serversideup/php:8.3-fpm-nginx

USER root

# Instalar dependencias de Composer sin paquetes de desarrollo
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Copiar el resto del código del proyecto
COPY --chown=www-data:www-data . .

# Ejecutar scripts post-autoload y asegurar permisos de escritura
RUN composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

USER www-data
