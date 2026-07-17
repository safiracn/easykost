#!/bin/bash
# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations (Force in production)
php artisan migrate --force

# Storage link
php artisan storage:link

exec "$@"
