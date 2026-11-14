#!/bin/sh
# =============================================================================
# Entrypoint kontainer PPDB
#
# Dijalankan setiap kontainer hidup. Menyiapkan aplikasi tanpa mengulang
# langkah yang sudah tertanam di image (dependensi & aset sudah ada).
# =============================================================================
set -e

echo "==> Menyiapkan direktori penyimpanan"
mkdir -p \
    storage/app/public/uploads \
    storage/app/public/berkas \
    storage/app/public/bkk \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true
chmod -R 775 storage bootstrap/cache || true

# Tautan penyimpanan publik (gambar unggahan)
if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

# Kunci aplikasi: dipakai bila platform belum menyediakan APP_KEY
if [ -z "$APP_KEY" ]; then
    echo "==> APP_KEY kosong — membuat baru (sementara)"
    echo "    PENTING: set APP_KEY di environment agar sesi tidak putus saat restart."
    php artisan key:generate --force || true
fi

# Tunggu database siap, lalu migrasi
echo "==> Menjalankan migrasi"
i=0
until php artisan migrate --force --no-interaction; do
    i=$((i + 1))
    if [ "$i" -ge 12 ]; then
        echo "==> Migrasi gagal setelah $i percobaan. Kontainer dihentikan."
        exit 1
    fi
    echo "    database belum siap, coba lagi dalam 5 detik ($i/12)"
    sleep 5
done

# Cache konfigurasi & rute agar cepat
echo "==> Membangun cache"
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

echo "==> Siap. Mendengarkan di port ${PORT:-8080}"
exec "$@"
