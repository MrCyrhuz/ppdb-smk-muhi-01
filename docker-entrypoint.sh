#!/bin/sh
# =============================================================================
# Entrypoint kontainer SPMB — versi MINIMAL
#
# Sengaja dibuat sesingkat mungkin. Pelajaran dari percobaan sebelumnya:
# setiap langkah tambahan di entrypoint adalah titik gagal tambahan, dan bila
# skrip berhenti sebelum Apache dinyalakan, platform hanya melaporkan
# "service unavailable" tanpa sebab yang jelas.
#
# Aturan di sini:
#   * Tidak ada `set -e` — kegagalan satu langkah tidak mematikan kontainer.
#   * Semua langkah opsional memakai "|| true".
#   * Migrasi dibatasi `timeout` supaya tidak pernah menggantung.
#   * Baris terakhir WAJIB `exec apache2-foreground` — perilaku bawaan image,
#     sehingga sinyal dari platform diteruskan langsung ke Apache.
# =============================================================================

log() { printf '==> %s\n' "$*"; }

# Tulis/perbarui satu kunci di .env, lalu ekspor ke lingkungan proses ini.
# Sebelumnya fungsi ini DIPANGGIL tetapi tidak pernah DIDEFINISIKAN, sehingga
# setiap pemanggilan gagal senyap dan nilainya tidak pernah masuk ke .env.
set_env() {
    kunci="$1"
    nilai="$2"

    [ -f .env ] || : > .env

    if grep -q "^${kunci}=" .env 2>/dev/null; then
        sed -ri "s!^${kunci}=.*!${kunci}=${nilai}!" .env 2>/dev/null || true
    else
        printf '%s=%s\n' "$kunci" "$nilai" >> .env
    fi

    export "$kunci=$nilai"
}

PORT="${PORT:-8080}"
export PORT

cd /var/www/html || { log "GAGAL masuk /var/www/html"; exit 1; }

log "Mulai. PORT=$PORT"

# --- 1. .env -----------------------------------------------------------------
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
    log ".env dibuat dari .env.example"
fi

# Buang CR (CRLF -> LF). tr dijalankan tanpa deteksi: deteksi berbasis grep
# tidak dapat dipercaya untuk karakter carriage return.
[ -f .env ] && { tr -d '\r' < .env > .env.lf 2>/dev/null && mv .env.lf .env || true; }

# --- 2. APP_KEY --------------------------------------------------------------
if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    KUNCI="base64:$(php -r 'echo base64_encode(random_bytes(32));' 2>/dev/null)"
    if [ -n "$KUNCI" ] && [ "$KUNCI" != "base64:" ]; then
        sed -i '/^APP_KEY=/d' .env 2>/dev/null || true
        printf 'APP_KEY=%s\n' "$KUNCI" >> .env
        export APP_KEY="$KUNCI"
        log "APP_KEY dibuat"
    fi
else
    log "APP_KEY sudah ada"
fi

# --- 2b. APP_URL & HTTPS -----------------------------------------------------
# Railway/Render meneruskan HTTPS, tetapi proxy meneruskannya ke Apache lewat
# HTTP biasa. Akibatnya Laravel mengira situs berjalan di http:// dan semua
# URL yang dibuat (action form, aset, redirect) memakai http://.
#
# Di browser, halaman https:// yang mengirim form ke http:// akan DIBLOKIR,
# sehingga login gagal dengan 419 "Page Expired".
#
# Perbaikan:
#   1. Set APP_URL eksplisit dari domain platform
#   2. Paksa skema https
#   3. Percayai header X-Forwarded-* dari proxy
url_publik="${APP_URL:-}"
[ -z "$url_publik" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN:-}" ] && url_publik="https://${RAILWAY_PUBLIC_DOMAIN}"
[ -z "$url_publik" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ] && url_publik="${RENDER_EXTERNAL_URL}"
[ -z "$url_publik" ] && [ -n "${RAILWAY_STATIC_URL:-}" ] && url_publik="https://${RAILWAY_STATIC_URL}"

if [ -n "$url_publik" ]; then
    case "$url_publik" in
        http://*|https://*) ;;
        *) url_publik="https://${url_publik}" ;;
    esac

    log "APP_URL: $url_publik"
    set_env APP_URL "$url_publik"
    export APP_URL="$url_publik"

    # Bila platform menyajikan HTTPS, paksa Laravel membuat URL https.
    case "$url_publik" in
        https://*)
            set_env FORCE_HTTPS true
            set_env SESSION_SECURE_COOKIE true
            export FORCE_HTTPS=true SESSION_SECURE_COOKIE=true
            ;;
    esac
else
    log "APP_URL tidak ditentukan — memakai nilai dari .env"
fi

# Proxy: percayai X-Forwarded-Proto/Host dari Railway/Render.
set_env TRUSTED_PROXIES "*"
export TRUSTED_PROXIES="*"

# --- 3. Database -------------------------------------------------------------
# Sumber kebenaran, berurutan:
#   1. DATABASE_URL  (Railway/Render, format URL)
#   2. MYSQL*        (plugin MySQL Railway menyuntikkan MYSQLHOST, MYSQLUSER,
#                     MYSQLPASSWORD, MYSQLPORT, MYSQLDATABASE)
#   3. DB_* dari .env (lokal)
#
# DB_* dari .env.example selalu dinetralkan bila sumber 1 atau 2 tersedia,
# supaya koneksi tidak mengarah ke 127.0.0.1.
DB_SIAP=""

if [ -n "$DATABASE_URL" ]; then
    sed -i 's/^\([[:space:]]*\)\(DB_[A-Z_]*=\)/\1# \2/' .env 2>/dev/null || true
    skema=$(printf '%s' "$DATABASE_URL" | sed -E 's!^([a-z0-9+]+)://.*!\1!')
    case "$skema" in
        postgres*|pgsql*) DB_CONNECTION=pgsql ;;
        *)                DB_CONNECTION=mysql ;;
    esac
    export DB_CONNECTION
    export DB_URL="$DATABASE_URL"
    DB_SIAP="DATABASE_URL (skema: $skema)"
    log "DATABASE_URL terdeteksi (skema: $skema) -> DB_CONNECTION=$DB_CONNECTION"

elif [ -n "$MYSQLHOST" ] || [ -n "$MYSQL_URL" ]; then
    # Plugin MySQL Railway: rakit dari variabel terpisah.
    if [ -n "$MYSQL_URL" ]; then
        export DB_URL="$MYSQL_URL"
    fi
    [ -n "$MYSQLHOST" ]     && export DB_HOST="$MYSQLHOST"
    [ -n "$MYSQLPORT" ]     && export DB_PORT="$MYSQLPORT"
    [ -n "$MYSQLUSER" ]     && export DB_USERNAME="$MYSQLUSER"
    [ -n "$MYSQLPASSWORD" ] && export DB_PASSWORD="$MYSQLPASSWORD"
    if [ -n "$MYSQLDATABASE" ]; then
        export DB_DATABASE="$MYSQLDATABASE"
    elif [ -n "$MYSQL_DATABASE" ]; then
        export DB_DATABASE="$MYSQL_DATABASE"
    fi
    export DB_CONNECTION=mysql

    # Tulis ke .env agar terbaca walau config di-cache lebih awal.
    sed -i 's/^\([[:space:]]*\)\(DB_[A-Z_]*=\)/\1# \2/' .env 2>/dev/null || true
    {
        printf 'DB_CONNECTION=mysql\n'
        printf 'DB_HOST=%s\n' "${DB_HOST:-127.0.0.1}"
        printf 'DB_PORT=%s\n' "${DB_PORT:-3306}"
        printf 'DB_DATABASE=%s\n' "${DB_DATABASE:-railway}"
        printf 'DB_USERNAME=%s\n' "${DB_USERNAME:-root}"
        printf 'DB_PASSWORD=%s\n' "${DB_PASSWORD:-}"
    } >> .env

    DB_SIAP="MYSQL* (host: ${DB_HOST:-?}, db: ${DB_DATABASE:-?})"
    log "Variabel MYSQLHOST terdeteksi -> DB_HOST=${DB_HOST:-?} DB_PORT=${DB_PORT:-?} DB_DATABASE=${DB_DATABASE:-?}"

else
    log "PERINGATAN: tidak ada DATABASE_URL / MYSQLHOST — memakai .env (kemungkinan SQLite)"
fi

[ -n "$DB_SIAP" ] && log "Sumber database: $DB_SIAP"

# --- 4. Direktori & bootstrap (tidak butuh database) -------------------------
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

# Berkas SQLite cadangan: hanya dibuat bila belum ada, lalu dijadikan milik
# www-data.
#
# Bila `touch` dijalankan tanpa chown, berkasnya milik root mode 644 sementara
# PHP berjalan sebagai www-data -> "attempt to write a readonly database".
# Persis galat yang muncul di log saat aplikasi jatuh ke SQLite.
mkdir -p database 2>/dev/null || true
[ -f database/database.sqlite ] || touch database/database.sqlite 2>/dev/null || true
chown -R www-data:www-data database 2>/dev/null || true
chmod 775 database 2>/dev/null || true
chmod 664 database/database.sqlite 2>/dev/null || true

[ -L public/storage ] || php artisan storage:link >/dev/null 2>&1 || true
php artisan package:discover >/dev/null 2>&1 || true

# --- 5. Paksa TEPAT SATU MPM (mpm_prefork) -----------------------------------
# Diulang DI RUNTIME, bukan hanya saat build.
#
# Sebabnya: `apache2ctl -t` LULUS saat build ("Konfigurasi Apache valid.")
# tetapi GAGAL saat runtime dengan AH00534. Artinya MPM kedua muncul setelah
# image selesai dibuat. Daripada menebak dari mana asalnya, invariannya
# ditegakkan tepat sebelum Apache dijalankan — apa pun keadaan image-nya.
#
# Diagnostik ikut dicetak: daftar berkas mpm_* dan setiap baris LoadModule mpm
# di seluruh pohon konfigurasi, supaya sumbernya terlihat bila masih gagal.
paksa_satu_mpm() {
    mpm_dir=/etc/apache2/mods-enabled
    avail_dir=/etc/apache2/mods-available

    [ -d "$mpm_dir" ] || { log "PERINGATAN: $mpm_dir tidak ada"; return 0; }

    rm -f "$mpm_dir"/mpm_*.load "$mpm_dir"/mpm_*.conf 2>/dev/null || true

    if [ -f "$avail_dir/mpm_prefork.load" ]; then
        ln -sf "$avail_dir/mpm_prefork.load" "$mpm_dir/mpm_prefork.load" 2>/dev/null || true
    else
        log "PERINGATAN: $avail_dir/mpm_prefork.load tidak ada"
    fi
    if [ -f "$avail_dir/mpm_prefork.conf" ]; then
        ln -sf "$avail_dir/mpm_prefork.conf" "$mpm_dir/mpm_prefork.conf" 2>/dev/null || true
    fi

    log "Berkas MPM di mods-enabled:"
    ls -1 "$mpm_dir" 2>/dev/null | grep '^mpm_' | sed 's/^/    /' || true

    # Netralkan berkas MPM selain prefork. Bila ada konfigurasi lain yang
    # memuatnya lewat jalur absolut (bukan symlink mods-enabled), isinya kini
    # kosong sehingga tidak ada LoadModule yang dihasilkan.
    for f in "$avail_dir"/mpm_*.load; do
        [ -f "$f" ] || continue
        case "$f" in
            */mpm_prefork.load) continue ;;
        esac
        : > "$f" 2>/dev/null || true
        log "Dinonaktifkan: $f"
    done

    # Penjaga terakhir: berkas konfigurasi LAIN bisa memuat MPM lewat jalur
    # absolut atau langsung menulis LoadModule. Apa pun yang bukan prefork
    # dikomentari di seluruh pohon konfigurasi Apache.
    for f in $(grep -rl 'LoadModule.*mpm' /etc/apache2/ 2>/dev/null); do
        case "$f" in
            */mpm_prefork.load) continue ;;
        esac
        sed -i '/LoadModule.*mpm_\(event\|worker\|itk\|winnt\|netware\|os2\)/s/^/# /' "$f" 2>/dev/null || true
    done

    log "LoadModule mpm di seluruh konfigurasi:"
    grep -rn 'LoadModule.*mpm' /etc/apache2/ 2>/dev/null | sed 's/^/    /' || true

    # Hitung yang BENAR-BENAR aktif (tanpa komentar, tanpa duplikat jalur).
    aktif=$(grep -rh '^[[:space:]]*LoadModule.*mpm_' /etc/apache2/ 2>/dev/null \
        | grep -v 'mpm_prefork' | wc -l)
    log "LoadModule mpm selain prefork yang aktif: ${aktif}"
    if [ "${aktif:-0}" -ne 0 ]; then
        log "PERINGATAN: masih ada MPM lain aktif — Apache mungkin menolak start"
    fi
}

paksa_satu_mpm

# --- 6. Port Apache ----------------------------------------------------------
# Apache dibuat mendengarkan DUA port: $PORT dari platform DAN 80.
#
# Alasannya: "service unavailable" berarti ada ketidakcocokan antara port yang
# diperiksa healthcheck dan port yang didengarkan aplikasi. Dengan membuka
# keduanya, ketidakcocokan itu tidak mungkin terjadi.
#
# ports.conf ditulis ULANG (bukan disunting) supaya hasilnya pasti: tidak ada
# "Listen 443" yang tertinggal, dan tidak ada port ganda. Port ganda akan
# membuat Apache gagal bind ("Address already in use").
DIR_WEB="/var/www/html/public"

# Daftar port unik: $PORT dulu, lalu 80 bila berbeda.
DAFTAR_PORT="$PORT"
[ "$PORT" != "80" ] && DAFTAR_PORT="$PORT 80"

: > /etc/apache2/ports.conf
for p in $DAFTAR_PORT; do
    printf 'Listen %s\n' "$p" >> /etc/apache2/ports.conf
done

# Satu vhost per port.
: > /etc/apache2/sites-available/000-default.conf
for p in $DAFTAR_PORT; do
    cat >> /etc/apache2/sites-available/000-default.conf <<EOF
<VirtualHost *:$p>
    ServerName localhost
    DocumentRoot $DIR_WEB
    <Directory $DIR_WEB>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog /dev/stderr
    CustomLog /dev/stdout combined
</VirtualHost>
EOF
done

log "ports.conf:"; sed 's/^/    /' /etc/apache2/ports.conf
log "Uji konfigurasi Apache:"; apache2ctl -t 2>&1 | sed 's/^/    /' || true

# --- 6. Migrasi di LATAR BELAKANG -------------------------------------------
# Apache harus menyala secepat mungkin; platform menilai healthcheck sejak
# detik pertama. Karena itu migrasi TIDAK boleh berada di jalur kritis.
siapkan_database() {
    # Uji koneksi lebih dulu. Pesan galat di sini adalah yang paling berguna:
    # menyebut host, port, dan alasan penolakan dari server MySQL.
    log "Menguji koneksi database"
    # Catatan: keluaran ditangkap dulu, BUKAN langsung di-pipe. Bila di-pipe,
    # status $? mengikuti `sed` (selalu 0) sehingga kegagalan tidak terdeteksi.
    keluaran_db=$(timeout 30 php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        try {
            $pdo = Illuminate\Support\Facades\DB::connection()->getPdo();
            echo "TERHUBUNG: " . Illuminate\Support\Facades\DB::connection()->getDatabaseName() . PHP_EOL;
        } catch (Throwable $e) {
            echo "GAGAL: " . $e->getMessage() . PHP_EOL;
            exit(1);
        }
    ' 2>&1)
    status_db=$?

    printf '%s\n' "$keluaran_db" | sed 's/^/    /'
    if [ "$status_db" -eq 0 ]; then
        log "Koneksi database berhasil"
    else
        log "Koneksi database GAGAL — periksa host/port/user di atas"
    fi

    log "Migrasi (maks 120 detik)"
    timeout 120 php artisan migrate --force --no-interaction 2>&1 | sed 's/^/    /' || true

    jumlah=$(timeout 30 php artisan tinker --execute='echo \App\Models\User::count();' 2>/dev/null | tr -dc '0-9')
    jumlah=${jumlah:-0}

    # Bank soal: jalankan sekali bila belum ada (idempoten lewat updateOrCreate).
    jumlah_soal=$(timeout 30 php artisan tinker --execute='echo \App\Models\Question::count();' 2>/dev/null | tr -dc '0-9')
    jumlah_soal=${jumlah_soal:-0}

    if [ "$jumlah_soal" = "0" ]; then
        log "Bank soal kosong — memuat asesmen"
        timeout 120 php artisan db:seed --class=AssessmentSeeder --force 2>&1 | sed 's/^/    /' || true
    fi

    # Soal dari dokumen "SOAL TES SISWA BARU 2025" (numerasi + pengetahuan umum).
    # Dijalankan bila belum ada, memakai updateOrCreate pada (assessment_id, no)
    # sehingga aman diulang dan tidak menimpa soal yang sudah diubah panitia.
    #
    # PENTING: hitung hanya pada asesmen cbt & umum. Menghitung seluruh tabel
    # membuat pengecekan selalu terpenuhi, karena asesmen Minat Bakat punya
    # 42 soal dengan nomor sampai 42.
    ada_2025=$(timeout 30 php artisan tinker --execute='
        $ids = \App\Models\Assessment::whereIn("kode", ["cbt","umum"])->pluck("id");
        echo \App\Models\Question::whereIn("assessment_id", $ids)->where("no", ">=", 41)->count();
    ' 2>/dev/null | tr -dc '0-9')
    ada_2025=${ada_2025:-0}

    if [ "$ada_2025" = "0" ]; then
        log "Soal Tes 2025 belum ada — memuat"
        timeout 120 php artisan db:seed --class=SoalTes2025Seeder --force 2>&1 | sed 's/^/    /' || true
    else
        log "Soal Tes 2025 sudah ada ($ada_2025 butir) — tidak diubah"
    fi

    # Gelombang: isi awal bila periode berjalan belum punya gelombang.
    # Idempoten (firstOrCreate) sehingga tanggal yang sudah diubah panitia
    # lewat panel TIDAK akan tertimpa saat deploy berikutnya.
    jumlah_gel=$(timeout 30 php artisan tinker --execute='echo \App\Models\Gelombang::count();' 2>/dev/null | tr -dc '0-9')
    jumlah_gel=${jumlah_gel:-0}

    if [ "$jumlah_gel" = "0" ]; then
        log "Gelombang belum ada — memuat jadwal awal"
        timeout 120 php artisan db:seed --class=GelombangSeeder --force 2>&1 | sed 's/^/    /' || true
    else
        log "Gelombang sudah ada ($jumlah_gel) — tidak diubah"
    fi

    # Akun admin: dibuat BILA BELUM ADA, bukan hanya saat database kosong.
    # Sejak peran dipisah, ada DUA akun yang diperiksa sendiri-sendiri:
    #   admin_utama -> panel /admin
    #   admin_spmb  -> panel /panel-spmb
    # Jadi bila hanya satu yang kosong, hanya yang itu yang dibuat.
    n_utama=$(timeout 30 php artisan tinker --execute='echo \App\Models\User::whereIn("role", ["admin_utama","admin"])->count();' 2>/dev/null | tr -dc '0-9')
    n_utama=${n_utama:-0}

    n_spmb=$(timeout 30 php artisan tinker --execute='echo \App\Models\User::whereIn("role", ["admin_spmb","panitia"])->count();' 2>/dev/null | tr -dc '0-9')
    n_spmb=${n_spmb:-0}

    if [ "$n_utama" = "0" ] || [ "$n_spmb" = "0" ]; then
        if [ -n "$ADMIN_PASSWORD" ] || [ -n "$SPMB_PASSWORD" ]; then
            log "Akun admin belum lengkap (utama=$n_utama, spmb=$n_spmb) — membuat"
            timeout 120 php artisan db:seed --class=AdminSeeder --force 2>&1 | sed 's/^/    /' || true
        else
            log "PERINGATAN: ADMIN_PASSWORD dan SPMB_PASSWORD keduanya kosong"
            log "            Isi minimal ADMIN_PASSWORD, lalu redeploy."
        fi
    else
        log "Kedua akun admin tersedia (utama=$n_utama, spmb=$n_spmb) — dilewati"
    fi
}

siapkan_database &

# --- 7. Apache: perilaku bawaan image ---------------------------------------
# exec wajib dan HARUS baris terakhir: menggantikan proses shell sehingga
# TERM/INT dari platform langsung diterima Apache, dan log Apache tidak
# tertelan oleh proses induk. Inilah perilaku bawaan image php:apache.
log "Menyalakan Apache pada port $PORT"
exec apache2-foreground
