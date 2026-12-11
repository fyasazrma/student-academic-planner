#!/bin/sh
set -eu

export PORT="${PORT:-10000}"

# Validasi minimum: APP_KEY wajib tersedia sebelum melayani traffic produksi
if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: Environment variable APP_KEY belum diatur." >&2
    exit 1
fi

# Pastikan direktori writable Laravel tersedia (Render Free bersifat ephemeral)
mkdir -p \
    /var/www/html/storage/app/private \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

# Buat symlink public/storage bila belum ada (gagal keras bila terjadi error)
if [ ! -e /var/www/html/public/storage ] && [ ! -L /var/www/html/public/storage ]; then
    php /var/www/html/artisan storage:link --no-interaction
fi

# Bangun cache konfigurasi, route, dan Blade saat runtime agar membaca env Render aktual
php /var/www/html/artisan config:cache --no-interaction
php /var/www/html/artisan route:cache --no-interaction
php /var/www/html/artisan view:cache --no-interaction

# Pastikan seluruh file cache & direktori storage dimiliki www-data
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# CATATAN KEAMANAN DEPLOYMENT:
# Migration TIDAK dijalankan otomatis saat container start.
# Jalankan `php artisan migrate --force` secara manual setelah koneksi TiDB Cloud diverifikasi.

# Opsional: aktifkan Laravel Scheduler bila RUN_SCHEDULER=true
if [ "${RUN_SCHEDULER:-false}" = "true" ]; then
    su -s /bin/sh www-data -c "php /var/www/html/artisan schedule:work --no-interaction" &
fi

# Jalankan Apache sebagai proses utama (PID 1)
exec apache2-foreground
