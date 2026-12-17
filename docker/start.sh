#!/bin/sh
set -e

php artisan storage:link --force || true
php artisan config:clear
php artisan migrate --force
php artisan db:seed --class=TemplateSeeder --force

if php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); if (\App\Models\Event::count() === 0) { exit(10); }"; then
  echo "Sample event already present."
else
  php artisan db:seed --class=SampleWeddingSeeder --force
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
