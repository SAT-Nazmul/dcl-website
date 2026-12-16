#!/bin/sh
set -e

if [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

if [ ! -f .env ]; then
  cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
  php artisan key:generate --force
fi

if [ ! -L public/storage ] && [ ! -d public/storage ]; then
  php artisan storage:link
fi

php artisan migrate --force
exec php artisan serve --host=0.0.0.0 --port=8000
