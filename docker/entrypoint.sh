#!/bin/sh
# =============================================================================
# Entrypoint container LENTERA di Railway.
#
# Urutan kerja:
#   1. Sesuaikan port Apache dengan variabel PORT milik Railway.
#   2. Pastikan direktori storage dapat ditulis (termasuk volume baru).
#   3. Tunggu database siap, lalu jalankan migrasi (idempoten).
#   4. Seeder akun awal hanya bila RUN_SEEDER=true.
#   5. Cache konfigurasi/rute/view produksi.
#   6. Jalankan Apache di foreground.
# =============================================================================
set -e

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "[entrypoint] APP_KEY kosong. Isi variabel APP_KEY di Railway (hasil 'php artisan key:generate --show')." >&2
    exit 1
fi

PORT="${PORT:-8080}"
echo "[entrypoint] LENTERA mulai pada port ${PORT} (APP_ENV=${APP_ENV:-production})."

# Railway memberi port dinamis; Apache harus mendengarkan port tersebut.
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Volume Railway baru dipasang sebagai root, sedangkan direktori bawaan image
# bisa belum lengkap. Buat ulang lalu beri hak tulis ke www-data.
mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Tautan storage publik (tidak dipakai Lensa, tetap aman dijalankan berulang).
php artisan storage:link --force >/dev/null 2>&1 || true

# Tunggu database (MySQL Railway bisa belum siap beberapa detik setelah boot).
attempt=1
until php artisan migrate --force --no-interaction; do
    if [ "${attempt}" -ge 12 ]; then
        echo "[entrypoint] Migrasi gagal setelah ${attempt} percobaan. Periksa DB_HOST/DB_PORT/DB_DATABASE/DB_USERNAME/DB_PASSWORD." >&2
        exit 1
    fi

    echo "[entrypoint] Database belum siap (percobaan ${attempt}/12); mencoba lagi dalam 5 detik..." >&2
    attempt=$((attempt + 1))
    sleep 5
done

# Akun awal & kategori. Seeder memakai firstOrCreate sehingga aman diulang,
# tetapi matikan (RUN_SEEDER=false) setelah deploy pertama.
if [ "${RUN_SEEDER:-false}" = "true" ]; then
    echo "[entrypoint] Menjalankan seeder akun awal & kategori..."
    php artisan db:seed --force --no-interaction
fi

# Cache produksi (config, event, route, view).
php artisan optimize --no-interaction

exec apache2-foreground
