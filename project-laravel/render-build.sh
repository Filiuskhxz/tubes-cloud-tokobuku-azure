#!/usr/bin/env bash
# exit on error
set -o errexit

# Install PHP dependencies
composer install --prefer-dist --no-dev --optimize-autoloader --no-interaction

# Install Node modules and build Vite assets
npm install
npm run build

# Clear caches
php artisan optimize:clear
php artisan migrate --force
