#!/bin/sh
set -e

cd /var/www/html

# Buat file sqlite jika belum ada
touch database/database.sqlite

# Import struktur + data awal (skip jika DB sudah terisi)
php docker/import-sqlite.php || true

# Jalankan migrasi otomatis (hanya migration yang belum jalan)
php artisan migrate --force --graceful

# Seed data awal (aman dijalankan ulang, pakai firstOrCreate)
php artisan db:seed --force || true

# Link storage
php artisan storage:link || true

# Cache config/route (abaikan error saat dev)
php artisan config:cache || true
php artisan route:cache || true

exec "$@"
