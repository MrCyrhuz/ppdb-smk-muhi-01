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

# Berkas SQLite tidak ikut image (.dockerignore). Bila DATABASE_URL belum
# tersedia dan aplikasi jatuh ke SQLite, berkasnya harus ada agar migrasi
# tidak gagal dengan "database file does not exist".
if [ -z "$DATABASE_URL" ] && [ -z "$DB_CONNECTION" ]; then
    echo "==> PERINGATAN: DATABASE_URL belum ada — memakai SQLite sementara."
    echo "    Tambahkan database MySQL/PostgreSQL di Railway, karena SQLite"
    echo "    akan hilang setiap kali service di-restart."
fi
touch database/database.sqlite || true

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

# APP_URL: platform menyediakan RAILWAY_PUBLIC_DOMAIN / RENDER_EXTERNAL_URL
if [ -z "$APP_URL" ]; then
    if [ -n "$RAILWAY_PUBLIC_DOMAIN" ]; then
        export APP_URL="https://$RAILWAY_PUBLIC_DOMAIN"
    elif [ -n "$RENDER_EXTERNAL_URL" ]; then
        export APP_URL="$RENDER_EXTERNAL_URL"
    fi
    echo "==> APP_URL: ${APP_URL:-(tidak terdeteksi)}"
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

# Isi data awal sekali saja: akun admin + bank soal asesmen.
# Dijalankan hanya bila tabel users masih kosong, agar tidak menimpa data.
jumlah_user=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tail -1 | tr -d '[:space:]')

if [ "$jumlah_user" = "0" ]; then
    echo "==> Database kosong — memuat data awal (admin + bank soal)"
    if [ -n "$ADMIN_PASSWORD" ]; then
        php artisan db:seed --class=ProduksiSeeder --force || true
    else
        php artisan db:seed --class=AssessmentSeeder --force || true
        echo "    ADMIN_PASSWORD belum diisi — akun admin dilewati."
        echo "    Isi ADMIN_EMAIL & ADMIN_PASSWORD, lalu jalankan ulang service."
    fi
else
    echo "==> Database sudah terisi ($jumlah_user pengguna) — seeder dilewati"
fi

# Cache konfigurasi & rute agar cepat
echo "==> Membangun cache"
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

echo "==> Siap. Mendengarkan di port ${PORT:-8080}"
exec "$@"
