#!/bin/sh
# =============================================================================
# Entrypoint kontainer PPDB
#
# Prinsip: Apache HARUS selalu dinyalakan. Bila persiapan (migrasi, seeder)
# gagal, kontainer tetap melayani HTTP agar kesalahan bisa dilihat lewat
# halaman error dan log — bukan mati diam-diam sehingga healthcheck hanya
# melaporkan "service unavailable" tanpa petunjuk apa pun.
#
# Berkas ini WAJIB berakhiran LF. Dengan CRLF, shebang terbaca
# "#!/bin/sh\r" dan kontainer gagal start dengan
# "no such file or directory: /usr/local/bin/docker-entrypoint.sh".
#
# Tidak memakai "set -e" secara menyeluruh: satu kegagalan kecil tidak boleh
# mencegah web server hidup.
# =============================================================================

PORT="${PORT:-8080}"

# Semua keluaran ke stdout container agar terbaca di log platform
log() { echo "==> $*"; }
ingat() { echo "    $*"; }

# -----------------------------------------------------------------------------
# 1. .env
#
# .env sengaja tidak ikut image (.dockerignore). Laravel masih berjalan
# tanpa .env karena membaca environment variable, TETAPI perintah
# "php artisan key:generate" menulis ke .env — tanpa berkas itu perintah
# tersebut gagal dan APP_KEY tetap kosong. Akibatnya SELURUH perintah
# artisan berikutnya gagal boot dengan pesan:
#     No application encryption key has been specified.
# Karena itu .env dibuat lebih dulu bila belum ada.
# -----------------------------------------------------------------------------
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        cp .env.example .env
        log ".env dibuat dari .env.example"
    else
        : > .env
        log ".env kosong dibuat"
    fi
fi

# -----------------------------------------------------------------------------
# 2. APP_KEY
#
# Dibuat langsung dengan PHP bila belum disediakan platform, lalu DITULIS ke
# .env supaya key:generate dan perintah artisan lain berperilaku konsisten.
# -----------------------------------------------------------------------------
if [ -z "$APP_KEY" ]; then
    log "APP_KEY belum diisi — membuat baru"
    kunci="base64:$(php -r 'echo base64_encode(random_bytes(32));')"

    if grep -q '^APP_KEY=' .env 2>/dev/null; then
        sed -ri "s!^APP_KEY=.*!APP_KEY=${kunci}!" .env
    else
        printf 'APP_KEY=%s\n' "$kunci" >> .env
    fi

    export APP_KEY="$kunci"

    ingat "PENTING: isi APP_KEY di environment platform. Tanpa itu, key"
    ingat "berubah setiap kontainer di-restart dan semua pengguna logout."
fi

# -----------------------------------------------------------------------------
# 3. Port Apache
#
# $PORT hanya tersedia saat runtime (Railway/Render), jadi penyesuaian
# dilakukan di sini, bukan di Dockerfile.
#
# Hanya baris "Listen 80" yang diubah. ports.conf juga memuat "Listen 443"
# di dalam <IfModule ssl_module>; pola yang terlalu longgar membuat keduanya
# menjadi port yang sama dan Apache gagal bind.
# -----------------------------------------------------------------------------
log "Mengatur Apache pada port $PORT"
sed -ri "s!^Listen 80\$!Listen ${PORT}!" /etc/apache2/ports.conf 2>/dev/null || true
sed -ri "s!<VirtualHost \*:80>!<VirtualHost *:${PORT}>!" \
    /etc/apache2/sites-available/000-default.conf 2>/dev/null || true

# Tampilkan hasilnya agar terlihat di log bila ada yang tidak sesuai
grep -E '^Listen' /etc/apache2/ports.conf 2>/dev/null | sed 's/^/    /' || true

# -----------------------------------------------------------------------------
# 4. Direktori penyimpanan
# -----------------------------------------------------------------------------
log "Menyiapkan direktori penyimpanan"
mkdir -p \
    storage/app/public/uploads \
    storage/app/public/berkas \
    storage/app/public/bkk \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Berkas SQLite tidak ikut image (.dockerignore), jadi perlu dibuat ulang.
touch database/database.sqlite 2>/dev/null || true

# -----------------------------------------------------------------------------
# 5. Pemeriksaan database
# -----------------------------------------------------------------------------
if [ -n "$DATABASE_URL" ]; then
    # Jangan tampilkan nilainya — hanya skemanya
    skema=$(printf '%s' "$DATABASE_URL" | sed -E 's!^([a-z]+)://.*!\1!')
    log "DATABASE_URL terdeteksi (skema: $skema)"
elif [ -n "$DB_CONNECTION" ]; then
    log "DB_CONNECTION=$DB_CONNECTION"
else
    log "PERINGATAN: DATABASE_URL belum tersedia — memakai SQLite"
    ingat "Tambahkan database MySQL/PostgreSQL di panel hosting."
    ingat "SQLite akan terhapus setiap kali service di-restart."
fi

# -----------------------------------------------------------------------------
# 6. URL aplikasi
# -----------------------------------------------------------------------------
if [ -z "$APP_URL" ]; then
    if [ -n "$RAILWAY_PUBLIC_DOMAIN" ]; then
        export APP_URL="https://$RAILWAY_PUBLIC_DOMAIN"
    elif [ -n "$RENDER_EXTERNAL_URL" ]; then
        export APP_URL="$RENDER_EXTERNAL_URL"
    fi
fi
log "APP_URL: ${APP_URL:-(tidak terdeteksi)}"

# -----------------------------------------------------------------------------
# 7. Tautan penyimpanan & penemuan paket
#
# composer install memakai --no-scripts, sehingga bootstrap/cache/packages.php
# belum ada. package:discover juga menulis services.php yang dibutuhkan
# framework. Semua ini non-fatal.
# -----------------------------------------------------------------------------
php artisan storage:link >/dev/null 2>&1 || true
php artisan package:discover >/dev/null 2>&1 || true
php artisan config:clear >/dev/null 2>&1 || true

# -----------------------------------------------------------------------------
# 8. Migrasi
#
# Non-fatal: bila gagal, Apache tetap dinyalakan supaya healthcheck lulus dan
# penyebabnya bisa dilihat. Kesalahan database TIDAK boleh membuat kontainer
# mati, karena platform lalu hanya melaporkan "service unavailable".
# -----------------------------------------------------------------------------
log "Menjalankan migrasi"
percobaan=0
berhasil=0
while [ "$percobaan" -lt 10 ]; do
    if php artisan migrate --force --no-interaction 2>&1; then
        berhasil=1
        break
    fi
    percobaan=$((percobaan + 1))
    ingat "gagal, mencoba lagi dalam 5 detik ($percobaan/10)"
    sleep 5
done

if [ "$berhasil" -eq 0 ]; then
    log "PERINGATAN: migrasi gagal setelah 10 percobaan"
    ingat "Aplikasi tetap dinyalakan. Periksa konfigurasi database di panel."
fi

# -----------------------------------------------------------------------------
# 9. Data awal (hanya bila database masih kosong)
# -----------------------------------------------------------------------------
if [ "$berhasil" -eq 1 ]; then
    jumlah_user=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | tr -dc '0-9')
    jumlah_user=${jumlah_user:-0}

    if [ "$jumlah_user" = "0" ]; then
        log "Database kosong — memuat data awal"

        if [ -n "$ADMIN_PASSWORD" ]; then
            php artisan db:seed --class=ProduksiSeeder --force 2>&1 || true
        else
            php artisan db:seed --class=AssessmentSeeder --force 2>&1 || true
            ingat "ADMIN_PASSWORD belum diisi — akun admin dilewati."
            ingat "Isi ADMIN_EMAIL & ADMIN_PASSWORD lalu restart service."
        fi
    else
        log "Database sudah berisi $jumlah_user pengguna — seeder dilewati"
    fi
fi

# -----------------------------------------------------------------------------
# 10. Cache
# -----------------------------------------------------------------------------
log "Membangun cache"
php artisan config:cache >/dev/null 2>&1 || true
php artisan route:cache  >/dev/null 2>&1 || true
php artisan view:cache   >/dev/null 2>&1 || true

# -----------------------------------------------------------------------------
# 11. Apache
# -----------------------------------------------------------------------------
log "Menyalakan Apache pada port $PORT"
exec "$@"
