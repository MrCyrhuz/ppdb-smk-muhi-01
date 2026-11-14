# Panduan Deploy — PPDB SMK Muhammadiyah 01 Kota Bekasi

Aplikasi Laravel 12 + PHP 8.2. Butuh database MySQL/PostgreSQL dan
penyimpanan file yang persisten.

> **Vercel tidak didukung.** Vercel tidak punya runtime PHP, dan
> filesystem-nya read-only sehingga SQLite serta unggahan berkas hilang
> setiap request. Panduan ini memakai platform yang memang menjalankan PHP.

---

## 1. Yang dibutuhkan

| Kebutuhan | Keterangan |
|---|---|
| PHP | **8.2** atau lebih baru |
| Ekstensi PHP | `pdo_pgsql`/`pdo_mysql`, `gd`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo` |
| Database | PostgreSQL 14+ atau MySQL 8+ |
| Penyimpanan | Disk persisten, atau S3/object storage |
| Git | Repositori berisi kode (bukan `.env`, bukan database) |

Ekstensi `gd` **wajib** — dipakai memperkecil gambar unggahan. Tanpa itu
poster dan berkas peserta disimpan apa adanya (bisa 2 MB lebih per file).

---

## 2. Struktur berkas penting

```
.env.example          → contoh konfigurasi, salin jadi .env di server
.gitignore            → memastikan .env & database tidak masuk git
database/seeders/ProduksiSeeder.php   → seeder produksi (tanpa data contoh)
```

---

## 3. Langkah deploy

### 3.1 Siapkan repositori

```bash
git init
git add .
git commit -m "PPDB SMK Muhammadiyah 01 - siap deploy"
git remote add origin <url-repo-anda>
git push -u origin main
```

Pastikan `.env` dan `database/*.sqlite` **tidak** ikut terkirim.

### 3.2 Buat aplikasi di hosting

**Laravel Cloud**
1. Buat project baru → hubungkan repositori GitHub
2. Tambahkan database (PostgreSQL)
3. Tambahkan storage bucket (S3-compatible)
4. Isi environment (lihat bagian 3.3)
5. Deploy

**Railway / Render**
1. Buat service dari repositori
2. Runtime: **PHP 8.2** (bukan Node)
3. Tambahkan database PostgreSQL + volume untuk `storage/`
4. Isi environment, lalu deploy

### 3.3 Environment wajib

```env
APP_NAME="SMK Muhammadiyah 01 Kota Bekasi"
APP_ENV=production
APP_KEY=            # diisi lewat: php artisan key:generate --show
APP_DEBUG=false
APP_URL=https://domain-anda.sch.id
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=pgsql
DB_HOST=...
DB_PORT=5432
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

# Serverless (Laravel Cloud/Vercel-like) → wajib redis
SESSION_DRIVER=redis
CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_HOST=...
REDIS_PASSWORD=...

# Server biasa boleh pakai database
# SESSION_DRIVER=database
# CACHE_STORE=database
# QUEUE_CONNECTION=database

# Penyimpanan: s3 untuk serverless, local untuk VPS dengan disk
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=...
AWS_SECRET_ACCESS_KEY=...
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=...
AWS_URL=...

# Akun admin awal — WAJIB diisi, seeder menolak bila kosong
ADMIN_NAME="Panitia PPDB"
ADMIN_EMAIL=admin@smkmuhammadiyah01bekasi.sch.id
ADMIN_PASSWORD=<password kuat, minimal 12 karakter>

MAIL_MAILER=smtp
MAIL_HOST=...
MAIL_PORT=587
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@domain-anda.sch.id
```

Buat `APP_KEY`:

```bash
php artisan key:generate --show
```

Salin hasilnya (format `base64:...`) ke environment `APP_KEY`.

### 3.4 Perintah saat deploy

```bash
composer install --no-dev --optimize-autoloader

php artisan migrate --force
php artisan db:seed --class=ProduksiSeeder --force

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

`ProduksiSeeder` hanya memuat **akun admin** dan **bank soal asesmen** —
tidak memuat artikel, lowongan, atau pendaftar contoh.

### 3.5 Setelah deploy

1. Buka `https://domain-anda.sch.id` — beranda harus tampil
2. Login di `/login` dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD`
3. **Segera ganti password** lewat panel atau seeder ulang
4. Tambah artikel & lowongan lewat `/admin`
5. Uji pendaftaran lewat `/daftar` dari HP

---

## 4. Daftar periksa keamanan

- [ ] `APP_DEBUG=false` dan `APP_ENV=production`
- [ ] `APP_KEY` sudah diisi
- [ ] `ADMIN_PASSWORD` kuat, bukan bawaan
- [ ] `.env` tidak ada di repositori
- [ ] Database tidak memakai SQLite di server
- [ ] `SESSION_SECURE_COOKIE=true` (karena HTTPS)
- [ ] HTTPS aktif dan memaksa redirect
- [ ] Halaman `/admin` menolak akun peserta
- [ ] Folder `storage/app/public/berkas` tidak bisa diakses publik langsung
- [ ] Backup database terjadwal

---

## 5. Masalah yang sering muncul

| Gejala | Sebab & solusi |
|---|---|
| Halaman putih / error 500 | `APP_KEY` kosong → jalankan `key:generate`; atau cek `storage/logs/laravel.log` |
| Gambar tidak muncul setelah upload | `php artisan storage:link` belum jalan, atau `FILESYSTEM_DISK` salah |
| Gambar hilang setelah restart | Disk tidak persisten. Pindah ke S3 atau pasang volume |
| Login langsung logout sendiri | `SESSION_DRIVER` tidak persisten (serverless) → pakai redis |
| Error "could not find driver" | Ekstensi `pdo_pgsql`/`pdo_mysql` belum aktif |
| Unggahan gambar gagal | Ekstensi `gd` tidak aktif, atau `upload_max_filesize` terlalu kecil |
| Halaman 419 saat submit form | `APP_URL` tidak sesuai domain sebenarnya |
| Data hilang setelah deploy ulang | SQLite di filesystem sementara — pakai database terkelola |

---

## 6. Catatan tentang aset gambar

Folder `public/images/` (foto guru, poster, logo) **ikut masuk repositori**
karena bagian dari desain. Ukurannya sekitar **800 KB** — aman.

Folder `storage/app/public/` **tidak** ikut repositori karena berisi data
peserta. Di server baru, folder ini kosong; gambar akan terisi saat admin
mengunggah.

---

## 7. Untuk pengembangan lokal

Konfigurasi asli Anda tersimpan di `.env` (SQLite, `APP_ENV=local`).
Tidak ada yang berubah untuk pengembangan lokal — panduan ini hanya
menyiapkan jalur produksi.
