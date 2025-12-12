# Dockerfile para Laravel en Render

# --- Stage 1: Composer ---
# Obtenemos Composer y las dependencias de la aplicación
FROM composer:2 as composer

# Copiamos los archivos de dependencias
COPY composer.json composer.lock /app/

# Instalamos las dependencias
# --no-dev: No instalar dependencias de desarrollo
# --no-interaction: No hacer preguntas interactivas
# --no-plugins: No ejecutar plugins de composer
# --no-scripts: No ejecutar scripts definidos en composer.json
# --prefer-dist: Descargar archivos .zip en lugar de clonar repos
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist


# --- Stage 2: App ---
# Esta es la imagen final que se desplegará
FROM php:8.2-fpm

# Argumentos que se pueden pasar durante el build
ARG UID=1000
ARG GID=1000

# Instalamos dependencias del sistema y extensiones de PHP
# - libpng-dev, libjpeg-dev, libfreetype-dev: para la extensión GD (imágenes)
# - libzip-dev: para la extensión zip
# - nginx: el servidor web
RUN apt-get update && apt-get install -y \
    nginx \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install pdo pdo_mysql sockets bcmath zip

# Limpiamos la caché de apt para reducir el tamaño de la imagen
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Copiamos la configuración de Nginx
COPY .docker/nginx/default.conf /etc/nginx/sites-available/default

# Creamos un usuario y grupo no-root para correr la aplicación
RUN groupadd -g $GID -o laravel
RUN useradd -m -u $UID -g laravel laravel

# Establecemos el directorio de trabajo
WORKDIR /var/www/html

# Copiamos los archivos de la aplicación
COPY . .

# Copiamos las dependencias de Composer desde el stage 'composer'
COPY --from=composer /app/vendor/ /var/www/html/vendor/

# Ajustamos permisos para que Nginx y PHP-FPM puedan escribir en los logs y cache
RUN chown -R laravel:laravel /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Copiamos y damos permisos al script de entrada
COPY .docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Exponemos el puerto 80 para el tráfico web
EXPOSE 80

# Establecemos el punto de entrada
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
