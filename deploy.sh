#!/bin/bash

set -e

echo "Aktualizuji zdrojové kódy..."
git pull origin main

echo "Instaluji NPM balíčky..."
npm install
echo "Generuji frontend..."
npm run build

echo "Instaluji PHP balíčky..."
composer install --no-dev --optimize-autoloader

echo "Migrace databáze..."
php artisan migrate --force

echo "Čištění cache..."
php artisan optimize:clear

echo "Generování cache..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Nastavuji oprávnění..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "Hotovo."
