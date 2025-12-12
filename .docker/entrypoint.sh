#!/bin/sh

# Salir inmediatamente si un comando falla
set -e

# Generar la clave de la aplicación si no existe
if [ ! -f ".env" ]; then
    cp .env.example .env
fi
php artisan key:generate

# Optimizar la configuración de Laravel para producción
echo "Optimizando la configuración de Laravel..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Ejecutar las migraciones de la base de datos
# El flag --force es necesario para correr en un entorno no interactivo (producción)
echo "Ejecutando migraciones de la base de datos..."
php artisan migrate --force

# Iniciar Nginx en segundo plano
echo "Iniciando Nginx..."
nginx

# Iniciar PHP-FPM en primer plano
# Esto es lo que mantiene el contenedor corriendo
echo "Iniciando PHP-FPM..."
php-fpm
