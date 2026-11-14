#!/bin/sh
# =============================================================================
# Entrypoint kontainer PPDB
#
# URUTAN ADALAH KUNCI.
#
# Apache dinyalakan LEBIH DULU, baru migrasi dijalankan setelahnya. Alasannya:
# platform (Railway/Render) memberi jendela healthcheck sekitar 5 menit. Bila
# migrasi dijalankan lebih dulu dan database belum siap, percobaan ulang dapat
# memakan waktu lebih lama daripada jendela itu — akibatnya kontainer dianggap
# gagal walaupun sebenarnya sehat. Dengan Apache lebih dulu, selalu ada proses
# yang mendengarkan port dalam beberapa detik.
#
# Bila Apache gagal hidup, PHP built-in server dipakai sebagai cadangan supaya
# aplikasi tetap melayani HTTP dan pesan kesalahan bisa dibaca.
#
# Berkas ini WAJIB berakhiran LF. Dengan CRLF, shebang terbaca "#!/bin/sh\r"
# dan kontainer gagal start tanpa penjelasan.
# =============================================================================

PORT="${PORT:-8080}"
# Port harus di-export agar terlihat oleh proses anak (termasuk PHP).
export PORT

DIR_APLIKASI="/var/www/html"

log()   { echo "==> $*"; }
ingat() { echo "    $*"; }

cd "$DIR_APLIKASI" || { echo "FATAL: tidak bisa masuk $DIR_APLIKASI"; exit 1; }

log "Mulai. PORT=$PORT"
ingat "PHP: $(php -v 2>/dev/null | head -1)"
ingat "Apache: $(apache2 -v 2>/dev/null | head -1)"
ingat "Ekstensi wajib: $(php -m 2>/dev/null | grep -ciE '^(gd|pdo_mysql|pdo_pgsql|mbstring|zip|intl|bcmath)$') dari 7"

# -----------------------------------------------------------------------------
# 1. .env
#
# .env sengaja tidak ikut image (.dockerignore), sedangkan "php artisan
# key:generate" menulis KE .env. Tanpa berkas itu APP_KEY tetap kosong dan
# seluruh perintah artisan gagal boot:
#     No application encryption key has been specified.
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

# .env.example disimpan di Git dengan akhir baris CRLF (Windows). Bila ikut
# terbawa ke .env, nilai seperti "APP_ENV=production\r" dapat terbaca salah.
# Semua CR dibuang agar aman.
if grep -q "$(printf '\r')" .env 2>/dev/null; then
    sed -i 's/\r$//' .env 2>/dev/null || tr -d '\r' < .env > .env.tmp && mv .env.tmp .env
    log "Akhir baris .env dinormalkan (CRLF -> LF)"
fi

# Bila platform menyediakan DATABASE_URL, baris DB_* di .env HARUS dinonaktifkan.
#
# Sebabnya: config/database.php mengutamakan DATABASE_URL, tetapi nilai DB_* yang
# tidak kosong (mis. DB_CONNECTION=pgsql dengan DB_HOST=127.0.0.1 tanpa password)
# tetap dipakai sebagai isian sebagian dan membuat koneksi gagal. Lebih aman
# dikomentari agar seluruh kredensial berasal dari DATABASE_URL.
if [ -n "$DATABASE_URL" ]; then
    if grep -qE '^[[:space:]]*DB_[A-Z]+=' .env 2>/dev/null; then
        sed -ri 's/^([[:space:]]*)(DB_[A-Z]+=)/\1# \2/' .env
        log "DB_* di .env dikomentari — memakai DATABASE_URL dari platform"
    fi
fi

# -----------------------------------------------------------------------------
# 2. APP_KEY
#
# Dibuat dengan PHP lalu ditulis ke .env, sehingga konsisten antara berkas dan
# environment. Bila platform sudah menyediakan APP_KEY, tidak ada yang diubah.
# -----------------------------------------------------------------------------
if [ -z "$APP_KEY" ]; then
    kunci="base64:$(php -r 'echo base64_encode(random_bytes(32));' 2>/dev/null)"

    if [ -n "$kunci" ] && [ "$kunci" != "base64:" ]; then
        log "APP_KEY belum diisi — membuat baru"
        if grep -q '^APP_KEY=' .env 2>/dev/null; then
            sed -ri "s!^APP_KEY=.*!APP_KEY=${kunci}!" .env
        else
            printf 'APP_KEY=%s\n' "$kunci" >> .env
        fi
        export APP_KEY="$kunci"
        ingat "PENTING: set APP_KEY di environment platform. Tanpa itu key"
        ingat "berubah setiap restart dan semua pengguna logout."
    else
        log "PERINGATAN: gagal membuat APP_KEY"
    fi
else
    log "APP_KEY disediakan platform (${#APP_KEY} karakter)"
fi

# -----------------------------------------------------------------------------
# 3. Port Apache
#
# $PORT hanya ada saat runtime, jadi penyesuaian dilakukan di sini.
# Hanya baris "Listen 80" yang diubah: ports.conf juga memuat "Listen 443" di
# dalam <IfModule ssl_module>, dan pola yang longgar membuat keduanya memakai
# port yang sama sehingga Apache gagal bind.
# -----------------------------------------------------------------------------
log "Mengatur Apache pada port $PORT"

# ports.conf
sed -ri "s!^Listen 80\$!Listen ${PORT}!" /etc/apache2/ports.conf 2>/dev/null || true
if [ "$PORT" != "8080" ]; then
    grep -qE '^[[:space:]]*Listen[[:space:]]+8080' /etc/apache2/ports.conf 2>/dev/null \
        || printf 'Listen 8080\n' >> /etc/apache2/ports.conf
fi
grep -E '^[[:space:]]*Listen' /etc/apache2/ports.conf 2>/dev/null | sed 's/^/    /' || true

# Vhost ditulis ulang sepenuhnya.
#
# Alasan: hanya mengganti angka pada 000-default.conf menyisakan satu vhost
# untuk satu port. Bila healthcheck platform memeriksa port lain (misalnya 8080
# dari EXPOSE) sedangkan aplikasi mendengarkan $PORT, permintaan itu tidak
# dilayani dan hasilnya "service unavailable". Di sini kedua port dilayani
# dengan DocumentRoot yang sama.
#
# ErrorLog diarahkan ke stderr agar galat Apache terbaca di log platform —
# tanpa ini, penyebabnya tidak terlihat sama sekali.
direktori_web="/var/www/html/public"

tulis_vhost() {
    cat <<EOF
<VirtualHost *:$1>
    ServerName localhost
    DocumentRoot ${direktori_web}

    <Directory ${direktori_web}>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog /dev/stderr
    CustomLog /dev/stdout combined
</VirtualHost>
EOF
}

{
    tulis_vhost "$PORT"
    if [ "$PORT" != "8080" ]; then
        tulis_vhost "8080"
    fi
} > /etc/apache2/sites-available/000-default.conf

# Hanya site ini yang aktif, agar tidak ada vhost lain yang menyerobot.
rm -f /etc/apache2/sites-enabled/*.conf 2>/dev/null || true
ln -sf /etc/apache2/sites-available/000-default.conf \
       /etc/apache2/sites-enabled/000-default.conf 2>/dev/null || true

ingat "vhost: $(grep -c '<VirtualHost' /etc/apache2/sites-available/000-default.conf) blok, DocumentRoot ${direktori_web}"

# .htaccess bawaan Laravel wajib ada agar URL rapi (tanpa index.php) bekerja.
if [ ! -f "${direktori_web}/.htaccess" ]; then
    ingat "PERINGATAN: ${direktori_web}/.htaccess tidak ada — URL rapi bisa gagal"
fi

apache2ctl -t 2>&1 | sed 's/^/    /' || true

# -----------------------------------------------------------------------------
# 4. Direktori penyimpanan
# -----------------------------------------------------------------------------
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
touch database/database.sqlite 2>/dev/null || true

# -----------------------------------------------------------------------------
# 5. Penyiapan cepat Laravel
#
# composer install memakai --no-scripts, jadi packages.php belum ada.
# Semua di sini tidak butuh database.
# -----------------------------------------------------------------------------
log "Menyiapkan aplikasi"
php artisan storage:link >/dev/null 2>&1 || true
php artisan package:discover >/dev/null 2>&1 || true
php artisan config:cache >/dev/null 2>&1 || true
php artisan route:cache  >/dev/null 2>&1 || true
php artisan view:cache   >/dev/null 2>&1 || true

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

# =============================================================================
# 7. NYALAKAN WEB SERVER LEBIH DULU
#
# Ini perubahan terpenting: port sudah didengarkan sebelum tahap yang bisa
# memakan waktu lama (migrasi). Healthcheck jadi lulus lebih cepat.
# =============================================================================
PID_APACHE=""

tunggu_listen() {
    # Tunggu sampai benar-benar ada yang mendengarkan $PORT.
    # Port dikirim sebagai argumen, BUKAN lewat getenv: getenv hanya melihat
    # variabel yang di-export, dan kegagalannya senyap sehingga Apache yang
    # sehat pun akan dianggap mati.
    n=0
    while [ "$n" -lt "$1" ]; do
        if php -r '$f = @fsockopen("127.0.0.1", (int) $argv[1], $e, $s, 1);
                   if ($f) { fclose($f); exit(0); } exit(1);' -- "$PORT" 2>/dev/null; then
            return 0
        fi
        n=$((n + 1))
        sleep 1
    done
    return 1
}

if command -v apache2-foreground >/dev/null 2>&1; then
    log "Menyalakan Apache pada port $PORT"
    apache2-foreground 2>&1 &
    PID_APACHE=$!

    if tunggu_listen 45; then
        log "Apache siap — port $PORT sudah didengarkan"
    else
        # JANGAN dibunuh. Sebelumnya Apache yang sehat ikut dimatikan hanya
        # karena deteksi port gagal, dan itu membuat kontainer tanpa web server.
        log "PERINGATAN: Apache belum terdeteksi pada port $PORT setelah 45 detik"
        ingat "Proses tetap dibiarkan hidup agar tidak kehilangan web server."
        ingat "Periksa keluaran Apache di atas bila ada galat."
    fi
else
    log "PERINGATAN: apache2-foreground tidak ditemukan"
    PID_APACHE=""
fi

# Cadangan: PHP built-in server. Hanya dipakai bila Apache benar-benar tidak
# ada, bukan ketika deteksi portnya ragu.
if [ -z "$PID_APACHE" ]; then
    log "CADANGAN: menjalankan PHP built-in server pada port $PORT"
    ingat "Aplikasi tetap dapat dibuka. Perbaiki Apache agar performa normal."
    php -S "0.0.0.0:${PORT}" -t public public/index.php 2>&1 &
    PID_APACHE=$!
    tunggu_listen 30 && log "PHP built-in server siap" \
        || log "PERINGATAN: cadangan juga tidak mendengarkan port"
fi

# Teruskan sinyal berhenti ke web server supaya berhenti dengan rapi.
trap 'kill -TERM "$PID_APACHE" 2>/dev/null; wait "$PID_APACHE" 2>/dev/null; exit 0' TERM INT

# =============================================================================
# 8. DATABASE — dijalankan setelah web server hidup
# =============================================================================
if [ -n "$DATABASE_URL" ]; then
    skema=$(printf '%s' "$DATABASE_URL" | sed -E 's!^([a-z0-9+]+)://.*!\1!')
    log "DATABASE_URL terdeteksi (skema: $skema)"
elif [ -n "$DB_CONNECTION" ]; then
    log "DB_CONNECTION=$DB_CONNECTION"
else
    log "PERINGATAN: DATABASE_URL kosong — memakai SQLite"
    ingat "SQLite terhapus setiap restart. Tambahkan MySQL/PostgreSQL."
fi

log "Menjalankan migrasi"
percobaan=0
berhasil=0
while [ "$percobaan" -lt 5 ]; do
    if php artisan migrate --force --no-interaction 2>&1; then
        berhasil=1
        break
    fi
    percobaan=$((percobaan + 1))
    ingat "migrasi gagal, ulangi dalam 5 detik ($percobaan/5)"
    sleep 5
done

if [ "$berhasil" -eq 0 ]; then
    log "PERINGATAN: migrasi gagal — aplikasi tetap melayani HTTP"
    ingat "Penyebabnya terlihat pada keluaran di atas (SQLSTATE/Driver)."
fi

# -----------------------------------------------------------------------------
# 9. Data awal, hanya bila database masih kosong
# -----------------------------------------------------------------------------
if [ "$berhasil" -eq 1 ]; then
    jumlah_user=$(php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tr -dc '0-9')
    jumlah_user=${jumlah_user:-0}

    if [ "$jumlah_user" = "0" ]; then
        log "Database kosong — memuat data awal"
        if [ -n "$ADMIN_PASSWORD" ]; then
            php artisan db:seed --class=ProduksiSeeder --force 2>&1 || true
        else
            php artisan db:seed --class=AssessmentSeeder --force 2>&1 || true
            ingat "ADMIN_PASSWORD kosong — akun admin dilewati."
            ingat "Isi ADMIN_EMAIL & ADMIN_PASSWORD lalu restart service."
        fi
    else
        log "Database sudah berisi $jumlah_user pengguna — seeder dilewati"
    fi
fi

# =============================================================================
# 10. Tahan kontainer selama web server hidup
# =============================================================================
log "Siap. Menunggu web server (PID $PID_APACHE)."
wait "$PID_APACHE"
