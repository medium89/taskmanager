#!/bin/sh
set -e

# Ждет готовности MySQL, чтобы Laravel не стартовал раньше базы.
if [ "${DB_CONNECTION}" = "mysql" ]; then
    echo "Waiting for MySQL..."

    until mysqladmin ping \
        -h"${DB_HOST}" \
        -P"${DB_PORT}" \
        -u"${DB_USERNAME}" \
        -p"${DB_PASSWORD}" \
        --silent; do
        sleep 2
    done
fi

exec "$@"
