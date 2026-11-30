#!/bin/sh
set -e

PORT_TO_USE="${PORT:-8080}"

# Configure Apache to listen on dynamic platform $PORT (idempotent across container restarts)
sed -ri "s/^Listen [0-9]+/Listen ${PORT_TO_USE}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_TO_USE}>/" /etc/apache2/sites-available/000-default.conf

# Ensure .env exists if running from clean git checkout
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Generate APP_KEY if missing
if [ -z "${APP_KEY}" ]; then
    if ! grep -qE "^APP_KEY=base64:.+" .env 2>/dev/null; then
        php artisan key:generate --force --no-interaction
    fi
fi

# Prepare SQLite database file when using SQLite
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
    chown -R www-data:www-data database
fi

chown -R www-data:www-data storage bootstrap/cache

# Run database migrations safely (brief retry if external DB is still starting up)
ATTEMPTS=0
until php artisan migrate --force --no-interaction; do
    ATTEMPTS=$((ATTEMPTS + 1))
    if [ "${ATTEMPTS}" -ge 5 ]; then
        echo "Database migration failed after 5 attempts."
        exit 1
    fi
    echo "Waiting for database... retry ${ATTEMPTS}/5"
    sleep 2
done

# Seed initial corridors, ports, carriers, and starter shipments if database is empty
if [ "${SEED_INITIAL_DATA:-true}" = "true" ]; then
    USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "0")
    if [ "${USER_COUNT}" = "0" ]; then
        php artisan db:seed --force --no-interaction
    fi
fi

php artisan config:clear >/dev/null 2>&1 || true

exec apache2-foreground
