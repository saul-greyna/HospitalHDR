#!/bin/sh
set -e

cd /var/www

if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
fi

if [ "${DB_CONNECTION:-mysql}" = "mysql" ]; then
  echo "Esperando MySQL en ${DB_HOST:-mysql}:${DB_PORT:-3306}..."
  until php -r "exit(@fsockopen(getenv('DB_HOST') ?: 'mysql', (int)(getenv('DB_PORT') ?: 3306)) ? 0 : 1);"; do
    sleep 2
  done
fi

if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

if [ ! -d node_modules ] || [ -z "$(ls -A node_modules 2>/dev/null)" ]; then
  if [ -f package-lock.json ]; then
    npm ci
  else
    npm install
  fi
fi

if [ -f .env ] && ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate --force
fi

php artisan migrate --force

php artisan serve --host=0.0.0.0 --port="${APP_PORT:-8000}" &
npm run dev -- --host 0.0.0.0 --port=5173 &
wait
