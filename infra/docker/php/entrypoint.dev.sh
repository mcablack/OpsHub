#!/bin/sh
# Prepara a API na primeira subida, para que `docker compose up` baste.
set -e
cd /var/www/api

[ -f vendor/autoload.php ] || composer install --no-interaction --prefer-dist
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

# Só o container "api" migra; worker e scheduler apenas esperam.
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  until php artisan db:monitor --databases=pgsql >/dev/null 2>&1; do
    echo "aguardando o Postgres..."; sleep 2
  done
  php artisan migrate --force
  # Popula a demo só se o banco estiver vazio.
  if [ "$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tail -1)" = "0" ]; then
    php artisan db:seed --force
  fi
fi

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
exec "$@"
