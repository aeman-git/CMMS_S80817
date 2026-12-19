#!/bin/bash
set -e

# Ensure database file exists
if [ ! -f /var/www/database/database.sqlite ]; then
    touch /var/www/database/database.sqlite
fi

# Run migrations force
php artisan migrate:force

# Seed only if users table has 0 rows
USERS_COUNT=$(php artisan tinker --execute='echo App\Models\User::count();' 2>/dev/null | tail -1)
if [ "$USERS_COUNT" = "0" ]; then
    php artisan db:seed --force
fi

# Cache configuration and routes
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Serve the app on 0.0.0.0:${PORT:-8080}
exec apache2-foreground