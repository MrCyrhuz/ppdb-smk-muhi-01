# =============================================================================
# Image produksi PPDB SMK Muhammadiyah 01 Kota Bekasi
#
# PHP 8.2 + Apache dengan SATU MPM (mpm_prefork).
# Dipakai Railway, Render, dan VPS/Docker mana pun.
#
# Catatan penting:
#
#  1. Hanya SATU MPM boleh aktif. Bila mpm_prefork dan mpm_event aktif
#     bersamaan, Apache berhenti saat start dengan pesan:
#         AH00534: apache2: Configuration error: More than one MPM loaded.
#     Akibatnya tidak ada proses yang mendengarkan port, sehingga
#     healthcheck platform tidak pernah lulus dan deployment dianggap gagal.
#     Blok "MPM" di bawah mematikan seluruh MPM lebih dulu, lalu hanya
#     mengaktifkan mpm_prefork, dan MEMVERIFIKASI jumlahnya saat build
#     agar kesalahan yang sama tidak terulang.
#
#  2. Port publik diatur di docker-entrypoint.sh, karena $PORT baru
#     tersedia saat runtime (disediakan Railway/Render), bukan saat build.
#
#  3. Tidak ada perintah artisan di tahap build: database belum tentu
#     tersedia, dan cache yang dibangun di sini bisa basi. Semua dijalankan
#     entrypoint.
#
#  4. Berkas ini wajib berakhiran LF (bukan CRLF). Lihat .gitattributes.
# =============================================================================

FROM php:8.2-apache

# -----------------------------------------------------------------------------
# Dependensi sistem & ekstensi PHP
#
# Tidak dipasang ulang (sudah ada di image resmi PHP):
#   mbstring, tokenizer, xml, ctype, fileinfo, json, openssl, session,
#   filter, pdo_sqlite, sodium, dan opcache.
#
# opcache khususnya TIDAK boleh dikompilasi ulang: base image sudah
# menjalankan "docker-php-ext-enable opcache", sehingga mengompilasinya lagi
# menghasilkan modul ganda. Pengaturannya tetap berlaku lewat zz-ppdb.ini.
# -----------------------------------------------------------------------------
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libzip-dev \
        libonig-dev \
        libpq-dev \
        libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        gd \
        pdo_mysql \
        pdo_pgsql \
        zip \
        bcmath \
        intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# -----------------------------------------------------------------------------
# Konfigurasi PHP produksi
# -----------------------------------------------------------------------------
RUN printf '%s\n' \
        'upload_max_filesize = 8M' \
        'post_max_size = 10M' \
        'memory_limit = 256M' \
        'max_execution_time = 120' \
        'expose_php = Off' \
        'opcache.enable = 1' \
        'opcache.memory_consumption = 128' \
        'opcache.validate_timestamps = 0' \
        > /usr/local/etc/php/conf.d/zz-ppdb.ini

# -----------------------------------------------------------------------------
# Apache — paksa hanya satu MPM (mpm_prefork)
#
# Gejala bila lebih dari satu MPM aktif:
#   AH00534: apache2: Configuration error: More than one MPM loaded.
# Apache langsung berhenti, tidak ada proses yang mendengarkan port, dan
# healthcheck platform tidak pernah lulus sehingga deployment dianggap gagal.
#
# Base image php:8.2-apache resmi memang sudah menjalankan
#   a2dismod mpm_event && a2enmod mpm_prefork
# namun bookkeeping a2enmod/a2dismod bisa menyisakan symlink MPM lain
# (misal mpm_worker dari paket apache2 Debian, atau sisa layer sebelumnya).
# Karena itu di sini keadaan mods-enabled DIBERSIHKAN langsung, lalu hanya
# mpm_prefork yang ditautkan. Hasilnya pasti tepat satu MPM, bukan bergantung
# pada urutan a2enmod.
#
# Verifikasi di akhir membuat build GAGAL bila jumlahnya bukan 1, sehingga
# kesalahan ini ketahuan saat build — bukan setelah kontainer hidup.
# -----------------------------------------------------------------------------
RUN set -eux; \
    mpm_dir=/etc/apache2/mods-enabled; \
    avail_dir=/etc/apache2/mods-available; \
    rm -f "$mpm_dir"/mpm_*.load "$mpm_dir"/mpm_*.conf; \
    ln -sf "$avail_dir/mpm_prefork.load" "$mpm_dir/mpm_prefork.load"; \
    if [ -f "$avail_dir/mpm_prefork.conf" ]; then \
        ln -sf "$avail_dir/mpm_prefork.conf" "$mpm_dir/mpm_prefork.conf"; \
    fi; \
    a2enmod rewrite headers >/dev/null; \
    for f in "$avail_dir"/mpm_*.load; do \
        case "$f" in */mpm_prefork.load) continue ;; esac; \
        : > "$f"; \
    done; \
    jumlah="$(find "$mpm_dir" -maxdepth 1 -name 'mpm_*.load' | wc -l)"; \
    echo "Jumlah MPM aktif: ${jumlah}"; \
    find "$mpm_dir" -maxdepth 1 -name 'mpm_*' -print; \
    grep -rn 'LoadModule.*mpm' /etc/apache2/ || true; \
    test "${jumlah}" -eq 1; \
    test -f "$mpm_dir/mpm_prefork.load"

# -----------------------------------------------------------------------------
# Apache — document root ke public/, rewrite, izinkan .htaccess
#
# PENTING: pola ganti memakai path LITERAL "/var/www/html/public", bukan
# ${APACHE_DOCUMENT_ROOT}. Bila memakai variabel itu (yang nilainya SUDAH
# /var/www/html/public), penggantian menjadi berulang: baris
# "DocumentRoot /var/www/html" -> "/var/www/html/public", dan baris yang sudah
# benar ikut menjadi "/var/www/html/public/public". Apache lalu menunjuk
# direktori yang tidak ada dan seluruh situs gagal.
#
# Baris terakhir menjadi penjaga: build GAGAL bila "public/public" muncul.
# -----------------------------------------------------------------------------
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN set -eux; \
    sed -ri "s!/var/www/html!/var/www/html/public!g" \
        /etc/apache2/sites-available/*.conf \
        /etc/apache2/conf-available/*.conf; \
    sed -ri "s!AllowOverride None!AllowOverride All!g" /etc/apache2/apache2.conf; \
    printf '%s\n' \
        "<Directory ${APACHE_DOCUMENT_ROOT}>" \
        '    Options FollowSymLinks' \
        '    AllowOverride All' \
        '    Require all granted' \
        '</Directory>' \
        > /etc/apache2/conf-available/zz-laravel.conf; \
    a2enconf zz-laravel >/dev/null; \
    printf '%s\n' 'ServerName localhost' > /etc/apache2/conf-available/zz-servername.conf; \
    a2enconf zz-servername >/dev/null; \
    echo "DocumentRoot pada vhost:"; \
    grep -h "DocumentRoot" /etc/apache2/sites-available/*.conf | sed 's/^/  /'; \
    ! grep -q "public/public" /etc/apache2/sites-available/*.conf

# -----------------------------------------------------------------------------
# Composer
# -----------------------------------------------------------------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# -----------------------------------------------------------------------------
# Dependensi (layer terpisah agar cache build awet)
# -----------------------------------------------------------------------------
COPY composer.json composer.lock ./

RUN composer install \
        --no-dev \
        --no-interaction \
        --no-scripts \
        --prefer-dist \
        --no-progress \
        --optimize-autoloader

# -----------------------------------------------------------------------------
# Kode aplikasi
# -----------------------------------------------------------------------------
COPY . .

RUN set -eux; \
    mkdir -p \
        storage/app/public/uploads \
        storage/app/public/berkas \
        storage/app/public/bkk \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        database; \
    touch database/database.sqlite; \
    chown -R www-data:www-data storage bootstrap/cache database; \
    chmod -R 775 storage bootstrap/cache database; \
    chmod 664 database/database.sqlite

# -----------------------------------------------------------------------------
# Port 80 tetap didengarkan sebagai cadangan, tetapi JANGAN diekspos.
#
# Healthcheck Railway hanya memeriksa satu port: $PORT yang disuntikkan saat
# runtime. Mengekspos port kedua membuat platform bisa menebak port yang salah.
# -----------------------------------------------------------------------------

# -----------------------------------------------------------------------------
# Verifikasi konfigurasi Apache saat build
#
# Menangkap kesalahan konfigurasi (MPM ganda, Directive salah, modul hilang)
# di tahap build — jauh lebih cepat diketahui daripada menunggu kontainer
# hidup lalu gagal healthcheck.
# -----------------------------------------------------------------------------
RUN set -eux; \
    apache2ctl -t; \
    echo "Konfigurasi Apache valid."

# -----------------------------------------------------------------------------
# Jalankan
# -----------------------------------------------------------------------------
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8080

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
