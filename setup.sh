#!/usr/bin/env bash
set -euo pipefail
[ -f .env ] || cp .env.example .env
composer install
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan storage:link || true
printf '\nHIS ready. Run: php artisan serve\nAdmin: admin@his.test / password\nStaff: staff@his.test / password\n'
