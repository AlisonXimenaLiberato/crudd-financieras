# Imagen oficial de PHP con Apache
FROM php:8.2-apache

# Instalar extensiones necesarias para MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Configuración básica de Apache (mod_headers ya viene habilitado)
# DocumentRoot por defecto: /var/www/html

# Copiar código del backend al DocumentRoot
COPY ./ /var/www/html/

# Opcional: endurecer exposición de versión
RUN echo "ServerTokens Prod" >> /etc/apache2/conf-available/security.conf \
 && echo "ServerSignature Off" >> /etc/apache2/conf-available/security.conf \
 && a2enconf security || true

# Render asigna el puerto vía variable $PORT automáticamente
# No es necesario EXPOSE ni cambiar CMD, Apache usará el puerto indicado
