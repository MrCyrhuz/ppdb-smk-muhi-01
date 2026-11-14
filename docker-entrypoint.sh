#!/bin/sh
# =============================================================================
# Entrypoint kontainer PPDB
#
# Dijalankan setiap kontainer hidup. Mengurus hal-hal yang baru bisa
# diketahui saat runtime: port publik, kunci aplikasi, migrasi database.
#
# Berkas ini WAJIB berakhiran LF. Dengan CRLF, shebang terbaca
# "#!/bin/sh\r" sehingga kontainer gagal start dengan
# "no such file or directory: /usr/local/bin/docker-entrypoint.sh".
# =============================================================================
set -e

PORT="${PORT:-8080}"

# -----------------------------------------------------------------------------
# 1. Port Apache
#    $PORT hanya tersedia saat runtime (Railway/Render), jadi penyesuaian
#    harus dilakukan di sini, bukan di Dockerfile.
#
#    Hanya baris "Listen 80" yang diubah. ports.conf juga memuat "Listen 443"
#    di dalam <IfModule ssl_module>; pola yang terlalu longgar akan membuat
#    keduanya menjadi port yang sama dan Apache gagal bind.
# -----------------------------------------------------------------------------
echo "==> Mengatur Apache pada port $PORT"
sed -ri "s!^Listen 80\$!Listen ${PORT}!" /etc/apache2/ports.conf
sed -ri "s!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!" \
    /etc/apache2/sites-available/000-default.conf

# -----------------------------------------------------------------------------
# 2. Direktori penyimpanan
# -----------------------------------------------------------------------------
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
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Berkas SQLite tidak ikut image (.dockerignore), jadi perlu dibuat ulang.
# Tanpa ini migrasi gagal: "Database file at path does not exist".
touch database/database.sqlite 2>/dev/null || true

# -----------------------------------------------------------------------------
# 3. Pemeriksaan database
# -----------------------------------------------------------------------------
if [ -z "$DATABASE_URL" ] && [ -z "$DB_CONNECTION" ]; then
    echo "==> PERINGATAN: DATABASE_URL belum tersedia — memakai SQLite."
    echo "    Tambahkan database MySQL/PostgreSQL di panel hosting, karena"
    echo "    SQLite akan terhapus setiap kali service di-restart."
fi

# -----------------------------------------------------------------------------
# 4. Kunci aplikasi
# -----------------------------------------------------------------------------
if [ -z "$APP_KEY" ]; then
    echo "==> APP_KEY kosong — membuat sementara."
    echo "    PENTING: isi APP_KEY di environment, karena tanpa itu semua"
    echo "    pengguna logout setiap kali kontainer di-restart."
    php artisan key:generate --force || true
fi

# -----------------------------------------------------------------------------
# 5. URL aplikasi
# -----------------------------------------------------------------------------
if [ -z "$APP_URL" ]; then
    if [ -n "$RAILWAY_PUBLIC_DOMAIN" ]; then
        export APP_URL="https://$RAILWAY_PUBLIC_DOMAIN"
    elif [ -n "$RENDER_EXTERNAL_URL" ]; then
        export APP_URL="$RENDER_EXTERNAL_URL"
    fi
    echo "==> APP_URL: ${APP_URL:-(tidak terdeteksi)}"
fi

# -----------------------------------------------------------------------------
# 6. Tautan penyimpanan publik & penemuan paket
#
#    composer install memakai --no-scripts (tanpa .env saat build), sehingga
#    bootstrap/cache/packages.php belum ada. Dijalankan di sini agar pasti.
# -----------------------------------------------------------------------------
[ -L public/storage ] || php artisan storage:link 2>/dev/null || true
php artisan package:discover --ansi 2>/dev/null || true

# -----------------------------------------------------------------------------
# 7. Migrasi database
# -----------------------------------------------------------------------------
echo "==> Menjalankan migrasi"
percobaan=0
until php artisan migrate --force --no-interaction; do
    percobaan=$((percobaan + 1))
    if [ "$percobaan" -ge 10 ]; then
        echo "==> Migrasi gagal setelah $percobaan percobaan. Kontainer dihentikan."
        exit 1
    fi
    echo "    database belum siap, menunggu 5 detik ($percobaan/10)"
    sleep 5
done

# -----------------------------------------------------------------------------
# 8. Data awal (hanya bila database masih kosong)
# -----------------------------------------------------------------------------
jumlah_user=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -dc '0-9' || echo "0")
jumlah_user=${jumlah_user:-0}

if [ "$jumlah_user" = "0" ]; then
    echo "==> Database kosong — memuat data awal"

    if [ -n "$ADMIN_PASSWORD" ]; then
        php artisan db:seed --class=ProduksiSeeder --force || true
    else
        php artisan db:seed --class=AssessmentSeeder --force || true
        echo "    ADMIN_PASSWORD belum diisi — akun admin dilewati."
        echo "    Isi ADMIN_EMAIL & ADMIN_PASSWORD lalu restart service."
    fi
else
    echo "==> Database sudah berisi $jumlah_user pengguna — seeder dilewati"
fi

# -----------------------------------------------------------------------------
# 9. Cache
# -----------------------------------------------------------------------------
echo "==> Membangun cache"
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

echo "==> Siap. Apache mendengarkan pada port $PORT"
exec "$@"
