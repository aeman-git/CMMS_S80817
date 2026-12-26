#!/bin/bash
set -e

# Change to app directory
cd /var/www

# Create SQLite database if it doesn't exist
if [ ! -f database/database.sqlite ]; then
    echo "Creating database/database.sqlite..."
    touch database/database.sqlite
fi

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Run seeders only if no users exist
if [ "$(php artisan tinker --expression='App\Models\User::count()' 2>/dev/null || echo 0)" -eq 0 ]; then
    echo "Running database seeders..."
    php artisan db:seed --force
fi

# Cache configuration and routes
echo "Caching config..."
php artisan config:cache

echo "Caching routes..."
php artisan route:cache

# Start PHP-FPM on 0.0.0.0:${PORT:-8080}
echo "Starting PHP-FPM on 0.0.0.0:${PORT:-8080}..."
exec php-fpm -R www-data -F --listen 0.0.0.0:${PORT:-8080}