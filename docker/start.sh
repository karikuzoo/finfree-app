#!/bin/sh
# Dijalankan setiap kali kontainer menyala (lihat Dockerfile).
set -e

# Konfigurasi di-cache SEKARANG, saat variabel lingkungan dari hosting sudah
# tersedia. Selain lebih cepat, ini wajib: `php artisan serve` hanya
# meneruskan sebagian kecil variabel lingkungan ke proses servernya, jadi
# DB_URL dan kawan-kawan harus sudah tertulis di cache konfigurasi.
php artisan config:cache
php artisan view:cache

php artisan migrate --force

# Akun demo hanya dibuat bila basis datanya masih kosong. DemoSeeder sendiri
# menghapus dan membuat ulang data demo — menjalankannya setiap restart akan
# menghapus apa pun yang dicoba pengunjung.
php artisan app:seed-demo-if-empty

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
