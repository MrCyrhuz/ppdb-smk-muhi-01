# Deploy — Panduan Cepat

Aplikasi Laravel 12 + PHP 8.2. Butuh database MySQL/PostgreSQL dan
penyimpanan file yang persisten.

> **Vercel tidak didukung** — tidak ada runtime PHP, dan filesystem-nya
> tidak tetap sehingga SQLite serta berkas unggahan hilang setiap request.

---

## Berkas yang sudah disiapkan

| Berkas | Fungsi |
|---|---|
| `Dockerfile` | Image PHP 8.2 + Apache + ekstensi `gd`, `pdo_mysql`, `pdo_pgsql` |
| `docker-entrypoint.sh` | Migrasi otomatis, `storage:link`, cache config/route/view |
| `railway.json` | Konfigurasi build & healthcheck Railway |
| `render.yaml` | Blueprint Render: web service + database PostgreSQL |
| `.env.example` | Contoh seluruh variabel environment |
| `.dockerignore` | Mencegah `.env`, database, dan berkas peserta masuk image |

`config/database.php` sudah menerima **`DATABASE_URL`** (variabel yang
disuntikkan Railway/Render) maupun `DB_URL`, jadi tidak perlu penyesuaian
manual.

---

## Pilihan 1 — Railway (disarankan)

Railway punya kredit gratis dan tidak membuat service tertidur.

1. Buka **https://railway.app** → login dengan GitHub
2. **New Project** → **Deploy from GitHub repo** → pilih `ppdb-smk-muhi-01`
3. Railway membaca `Dockerfile` otomatis
4. Klik **+ New** → **Database** → **MySQL** (atau PostgreSQL)
5. Buka tab **Variables** pada service web, isi:

   ```env
   APP_KEY=base64:...        # hasil dari perintah di bawah
   APP_URL=https://<domain-dari-railway>
   ADMIN_EMAIL=admin@smkmuhammadiyah01bekasi.sch.id
   ADMIN_PASSWORD=<password kuat, min. 12 karakter>
   APP_ENV=production
   APP_DEBUG=false
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id
   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=database
   ```

   `DATABASE_URL` terisi otomatis oleh Railway — jangan diisi manual.

6. **Settings** → **Networking** → **Generate Domain**
7. Buka domainnya, lalu jalankan seeder admin sekali:

   Railway → service web → **⋮** → **Run command**:

   ```bash
   php artisan db:seed --class=ProduksiSeeder --force
   ```

   Perintah ini membuat akun admin dan bank soal asesmen (122 soal).
   Tidak memuat artikel, lowongan, atau pendaftar contoh.

8. Login di `/login` dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD`

### Membuat APP_KEY

```bash
php artisan key:generate --show
```

Salin hasilnya (format `base64:...`) ke variabel `APP_KEY`. **Wajib** —
tanpa ini semua orang logout setiap kali kontainer restart.

---

## Pilihan 2 — Render

1. Push dulu perubahan ke GitHub (lihat bagian terakhir)
2. Buka **https://dashboard.render.com** → **New** → **Blueprint**
3. Hubungkan repositori `ppdb-smk-muhi-01`
4. Render membaca `render.yaml` dan membuat:
   - web service `ppdb-smk-muhi-01`
   - database PostgreSQL `ppdb-db`
5. Isi variabel bertanda `sync: false`:
   `APP_KEY`, `APP_URL`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`
6. Tunggu build selesai (10–15 menit pertama), lalu buka domainnya
7. Jalankan seeder lewat **Shell** di dashboard Render:

   ```bash
   php artisan db:seed --class=ProduksiSeeder --force
   ```

**Catatan paket:** `render.yaml` memakai `plan: starter` (berbayar, tidak
tidur). Untuk uji coba gratis, ubah jadi `plan: free` — konsekuensinya
service **tertidur setelah 15 menit** tidak dipakai dan butuh ~50 detik
untuk bangun saat dibuka. Untuk sidang, jangan pakai free tier.

---

## Pilihan 3 — VPS (paling murah jangka panjang)

Sewa VPS (Hostinger, Idcloudhost, DigitalOcean) sekitar Rp50–100 ribu/bulan,
pasang Docker, lalu:

```bash
git clone git@github.com:MrCyrhuz/ppdb-smk-muhi-01.git
cd ppdb-smk-muhi-01
cp .env.example .env
nano .env                      # isi DB_*, APP_KEY, ADMIN_*

docker build -t ppdb .
docker run -d --name ppdb -p 80:8080 --env-file .env \
  -v $(pwd)/storage/app/public:/var/www/html/storage/app/public \
  ppdb
```

Volume `-v` penting: tanpa itu gambar unggahan hilang saat kontainer
dibuat ulang.

---

## Setelah deploy — daftar periksa

- [ ] Beranda terbuka dan bergambar benar
- [ ] `/login` bisa masuk dengan akun admin
- [ ] `/admin` bisa dibuka; **peserta ditolak**
- [ ] Unggah gambar di `/admin/pengumuman/create` → preview muncul, tersimpan
- [ ] Gambar tampil di beranda setelah disimpan
- [ ] `/daftar` bisa diisi dari HP → nomor pendaftaran muncul
- [ ] `/bkk` menampilkan lowongan (tambah dulu lewat admin)
- [ ] `/asesmen/cbt` bisa dikerjakan → skor muncul di `/asesmen/hasil`
- [ ] `APP_DEBUG=false` — halaman error tidak membocorkan detail
- [ ] HTTPS aktif

---

## Masalah yang sering muncul

| Gejala | Sebab & solusi |
|---|---|
| Halaman putih / 500 | `APP_KEY` kosong → isi, lalu restart service |
| Semua orang logout sendiri | `APP_KEY` berubah tiap restart, atau `SESSION_DRIVER=file` di server tidak tetap → pakai `database` |
| Gambar hilang setelah deploy ulang | Disk tidak persisten → pakai volume (VPS) atau S3 |
| Gambar tidak muncul padahal terunggah | `storage:link` belum jalan → `php artisan storage:link` |
| `could not find driver` | Ekstensi `pdo_mysql`/`pdo_pgsql` tidak aktif (Dockerfile sudah menyertakan) |
| Unggah gambar gagal | Ekstensi `gd` mati, atau `upload_max_filesize` kecil (Dockerfile: 8M) |
| 419 saat submit form | `APP_URL` tidak sesuai domain sebenarnya |
| Migrasi gagal saat start | Database belum siap — entrypoint mencoba 12× ulang |
| Data hilang setelah deploy ulang | Masih memakai SQLite di filesystem sementara → pindah ke database terkelola |

---

## Yang belum aktif

**Email belum terpasang.** Aplikasi tidak mengirim email apa pun. Nomor
pendaftaran ditampilkan di halaman sukses, jadi peserta tetap menerimanya.
Isi `MAIL_*` bila ingin mengaktifkan pengiriman sungguhan.

**Penyimpanan lokal, bukan S3.** `FILESYSTEM_DISK=local` menyimpan gambar
di `storage/app/public`. Di Railway/Render ini **hilang saat redeploy**
kecuali memakai volume. Untuk produksi jangka panjang, gunakan S3
(Cloudflare R2, IDCloudhost Object Storage, atau AWS S3) dan isi `AWS_*`.

---

## Mengirim perubahan ke GitHub

Setiap kali ada perubahan kode:

```bash
git add .
git commit -m "feat: keterangan perubahan"
git push
```

Railway dan Render akan otomatis build ulang (auto-deploy aktif).
