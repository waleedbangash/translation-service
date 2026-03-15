#!/bin/bash
set -e

echo "Waiting for MySQL to be ready..."

# Wait for MySQL service (db) without SSL
until mysql -h db -u root --ssl=0 -e ""; do
  sleep 2
done

echo "MySQL is up!"

# Install composer dependencies if missing
if [ ! -d "vendor" ]; then
  composer install
fi

# Generate Laravel app key if missing
php artisan key:generate || true

# Run migrations
php artisan migrate --force

# Run seeders
php artisan db:seed --force

echo "Database seeded successfully!"

# Start Apache in foreground
apache2-foreground