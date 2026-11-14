# =============================================================================
# Image produksi PPDB SMK Muhammadiyah 01 Kota Bekasi
#
# PHP 8.2 + Apache. Dipakai Railway, Render, dan Docker/VPS mana pun.
#
# Catatan penting:
#  - Apache selalu mendengarkan port 80 di dalam image. Port publik diatur
#    saat kontainer hidup oleh docker-entrypoint.sh, karena $PORT baru
#    tersedia saat runtime (bukan saat build).
#  - Tidak ada perintah artisan di tahap build: cache konfigurasi dan
#    migrasi dijalankan entrypoint agar tidak bergantung pada database.
# =============================================================================

FROM php:8.2-apache

# -----------------------------------------------------------------------------
# Dependensi sistem & ekstensi PHP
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
        opcache \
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
# Apache: document root ke public/, rewrite aktif, izinkan .htaccess
#
# Kutip GANDA dipakai agar ${APACHE_DOCUMENT_ROOT} benar-benar diperluas.
# Dengan kutip tunggal, nilai literal "${APACHE_DOCUMENT_ROOT}" ikut tertulis
# ke berkas konfigurasi dan DocumentRoot menjadi path yang tidak ada.
# -----------------------------------------------------------------------------
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" \
        /etc/apache2/sites-available/*.conf \
        /etc/apache2/conf-available/*.conf \
    && sed -ri -e "s!AllowOverride None!AllowOverride All!g" /etc/apache2/apache2.conf \
    && a2enmod rewrite headers \
    && printf '%s\n' \
        "<Directory ${APACHE_DOCUMENT_ROOT}>" \
        '    Options FollowSymLinks' \
        '    AllowOverride All' \
        '    Require all granted' \
        '</Directory>' \
        > /etc/apache2/conf-available/zz-laravel.conf \
    && a2enconf zz-laravel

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

RUN mkdir -p \
        storage/app/public/uploads \
        storage/app/public/berkas \
        storage/app/public/bkk \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# -----------------------------------------------------------------------------
# Jalankan
# -----------------------------------------------------------------------------
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 8080

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
