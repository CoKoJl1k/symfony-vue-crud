#!/bin/sh
set -e

until pg_isready -h database -U app -d app 2>/dev/null; do
    echo "Waiting for PostgreSQL..."
    sleep 2
done

php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

exec "$@"
