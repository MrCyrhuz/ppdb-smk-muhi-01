# SPMB SMK Muhammadiyah 01 Kota Bekasi

Sistem informasi penerimaan peserta didik baru berbasis web untuk
**SMK Muhammadiyah 01 Kota Bekasi**, tahun ajaran **2027/2028**.

Aplikasi ini menggabungkan situs profil sekolah dengan modul SPMB
terpadu: pendaftaran daring, verifikasi berkas, asesmen berbasis komputer,
sampai pengumuman hasil seleksi.

---

## Latar belakang

Proses SPMB di sekolah masih dilakukan secara manual: formulir kertas,
berkas fisik yang menumpuk, dan pengumuman hasil ditempel di papan sekolah.
Cara ini menyulitkan calon siswa yang berada di luar kota, menyulitkan
panitia merekap data, dan membuat hasil seleksi lambat diketahui.

Sistem ini menawarkan:

| Masalah manual | Solusi di sistem |
|---|---|
| Formulir kertas, harus datang ke sekolah | Pendaftaran daring dari mana saja |
| Berkas fisik mudah hilang | Unggahan berkas tersimpan terpusat |
| Rekap manual, rawan salah hitung | Data pendaftar otomatis terekap |
| Tes minat bakat manual | Asesmen daring dengan penilaian otomatis |
| Hasil ditempel di papan | Pengumuman daring per peserta |

---

## Fitur

### Situs sekolah (publik)

- **Beranda** — sambutan, statistik sekolah, program keahlian, guru
- **Sejarah** — profil dan perjalanan sekolah
- **Guru** — 15 kartu pendidik dengan jabatan dan mata pelajaran
- **Artikel** — berita kegiatan sekolah, mendukung gambar sampul
- **Pengumuman** — pemberitahuan resmi, mendukung gambar dan penyematan
- **BKK** — bursa kerja khusus: lowongan dengan filter lokasi, jenis
  pekerjaan, pendidikan, dan rentang gaji
- **Informasi** — pintasan ke pengumuman, BKK, dan bantuan

### Modul SPMB

- **Pendaftaran** — formulir 4 bagian dengan unggah berkas dan kata sandi
- **Dashboard peserta** — status pendaftaran, progres asesmen, tahapan,
  pengumuman hasil
- **Asesmen** — tiga jenis tes dengan soal dan pilihan jawaban diacak
- **Pengumuman hasil** — status diterima / cadangan / tidak diterima,
  dengan langkah daftar ulang dan halaman siap cetak

### Panel admin

- **Artikel & pengumuman** — CRUD dengan unggah gambar
- **Lowongan BKK** — CRUD lengkap dengan poster dan penyematan
- **Data pendaftar** — filter, detail, verifikasi, catatan, ekspor CSV
- **Pengumuman hasil** — putuskan status, nilai, peringkat, lalu umumkan
  (satuan atau massal)
- **Laporan** — rekap status, jurusan, jalur, gender, sekolah asal

### Asesmen

Tiga jenis dengan karakter berbeda:

| Asesmen | Jenis | Bank soal | Ditampilkan | Durasi |
|---|---|---|---|---|
| Tes CBT | pilihan ganda | 40 | 20 acak | 45 menit |
| Pengetahuan Umum | pilihan ganda | 40 | 20 acak | 30 menit |
| Minat & Bakat | skala 1–5 | 42 | 24 acak | 15 menit |

**Pengacakan dua lapis:** soal diundi dari bank soal, dan urutan pilihan
jawaban diacak lalu dilabeli ulang A–D. Undian disimpan per peserta agar
tidak berubah di tengah ujian. Jawaban disimpan memakai kunci asli,
sehingga penilaian tetap akurat meski tampilan diacak.

**Minat & Bakat** memetakan jawaban ke 6 dimensi (Realistik, Investigatif,
Artistik, Sosial, Enterprising, Konvensional) dan menampilkan profil
dominan beserta saran potensi.

---

## Teknologi

| Komponen | Versi |
|---|---|
| PHP | 8.2 |
| Laravel | 12 |
| Database | SQLite (lokal) / PostgreSQL atau MySQL (produksi) |
| CSS | Custom properties, tanpa build step |
| JavaScript | Vanilla JS, tanpa framework |

**Tanpa build step frontend** — CSS dan JS ditulis langsung, tidak ada
npm/webpack/vite yang harus dijalankan. Alasannya agar aplikasi mudah
dipindahkan ke hosting sekolah yang sederhana.

---

## Struktur kode

```
app/
├── Http/Controllers/
│   ├── Admin/            controller panel admin (7)
│   ├── AsesmenController.php    asesmen & penilaian
│   ├── DaftarController.php     pendaftaran peserta
│   ├── PesertaController.php    dashboard & pengumuman hasil
│   └── SekolahController.php    halaman publik
├── Models/               model Eloquent (10)
└── Support/
    ├── Sekolah.php       data sekolah terpusat
    └── UploadsImage.php  trait unggah + perkecil gambar

database/
├── migrations/           11 migrasi
└── seeders/              7 seeder

resources/views/
├── admin/                panel admin
├── asesmen/              halaman ujian & hasil
├── sekolah/              halaman publik
├── partials/             komponen bersama
└── layouts/              layout sekolah, admin, ujian

public/css/app.css        seluruh gaya (≈5.000 baris)
```

**Statistik kode:**

| Bagian | Jumlah |
|---|---|
| File Blade | 50 (≈6.700 baris) |
| Controller | 15 |
| Model | 10 |
| Migrasi | 11 |
| Seeder | 7 |
| Baris CSS | ≈4.980 |

---

## Menjalankan di lokal

**Kebutuhan:** PHP 8.2+ dengan ekstensi `gd`, `pdo_sqlite`, Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate

# SQLite (paling cepat)
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

**Login admin:** diisi lewat `ADMIN_EMAIL` / `ADMIN_PASSWORD` di `.env`.
Bila `ADMIN_PASSWORD` kosong, seeder membuat password acak dan
menampilkannya sekali di terminal.

**Catatan:** ekstensi `gd` wajib aktif. Tanpa itu gambar unggahan tidak
diperkecil dan bisa memakan ratusan KB per berkas.

---

## Hak akses

| Peran | Akses |
|---|---|
| `admin` | Seluruh panel `/admin` |
| `panitia` | Panel `/admin` kecuali pengaturan |
| `peserta` | Dashboard, asesmen, pengumuman hasil |

Route `/admin` dilindungi middleware `auth` + `admin`. Peserta yang mencoba
membukanya dialihkan ke dashboard dengan pesan penjelasan. Peran bawaan
saat akun dibuat adalah **`peserta`**, sehingga peserta baru tidak pernah
mendapat akses panel secara tidak sengaja.

---

## Deploy

Lihat **[DEPLOY.md](DEPLOY.md)** untuk panduan lengkap.

Berkas konfigurasi sudah disiapkan di repositori:

| Berkas | Untuk |
|---|---|
| `Dockerfile` + `docker-entrypoint.sh` | Railway, VPS, Docker mana pun |
| `railway.json` | Build & healthcheck Railway |
| `render.yaml` | Blueprint Render (web service + PostgreSQL) |
| `.env.example` | Seluruh variabel environment |
| `.dockerignore` | Mencegah rahasia masuk image |

**Catatan penting:** Vercel tidak dapat menjalankan aplikasi ini karena
tidak menyediakan runtime PHP dan filesystem-nya tidak persisten.
Gunakan Railway, Render, atau VPS.

Yang **belum aktif**: pengiriman email. Nomor pendaftaran ditampilkan di
halaman sukses, jadi peserta tetap menerimanya tanpa email.

---

## Lisensi

Dibuat untuk keperluan skripsi. Seluruh data guru, artikel, dan lowongan
contoh bersifat ilustratif kecuali data resmi sekolah.
