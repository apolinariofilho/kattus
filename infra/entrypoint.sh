#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY precisa ser configurada no ambiente." >&2
    exit 1
fi
if [ -z "${ADMIN_PASSWORD:-}" ]; then
    echo "ADMIN_PASSWORD precisa ser configurada no ambiente." >&2
    exit 1
fi

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

attempt=0
until php artisan migrate --force --no-interaction; do
    attempt=$((attempt + 1))
    if [ "$attempt" -ge 30 ]; then
        echo "Banco não ficou disponível após 30 tentativas." >&2
        exit 1
    fi
    sleep 2
done

if ! php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit(Illuminate\Support\Facades\DB::table("users")->exists() ? 0 : 1);' >/dev/null 2>&1; then
    php artisan db:seed --force --no-interaction
fi

php infra/sync-admin.php

touch storage/installed
php artisan storage:link --force
php artisan optimize
exec apache2-foreground
