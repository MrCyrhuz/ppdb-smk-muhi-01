# Prototype — SPMB SMK Muhammadiyah 01 Kota Bekasi

Prototype HTML statis berisi 32 halaman, dibuat otomatis dari aplikasi
Laravel yang sedang berjalan. Semua data adalah data nyata dari database.

## Cara membuka

Klik dua kali `index.html` — langsung terbuka di browser, tanpa server.

## Cara memasukkan ke Figma

### Cara 1 — plugin html.to.design (paling mudah, gratis)

1. Buka Figma → menu **Plugins** → **Browse plugins in Community**
2. Cari **html.to.design** → **Run**
3. Pilih tab **Import from URL** atau **Import from file**
4. Untuk per halaman: buka berkas `.html` di browser, salin alamatnya
   (`file:///...`), tempel ke plugin
5. Ulangi untuk tiap halaman yang diinginkan

Catatan: impor per halaman memberi hasil paling rapi. Mengimpor `index.html`
sekaligus akan menghasilkan satu frame besar berisi daftar tautan.

### Cara 2 — screenshot (paling aman, tanpa plugin)

1. Buka tiap halaman di browser
2. Tangkap layar penuh (ekstensi *GoFullPage* / *Fireshot*)
3. Seret gambar ke Figma

## Isi folder

| No | Halaman | Berkas | Kelompok | HTTP |
|---|---|---|---|---|
| 01 | Beranda | `01-beranda.html` | Publik | 200 |
| 02 | SPMB | `02-spmb.html` | Publik | 200 |
| 03 | Program Keahlian | `03-program-keahlian.html` | Publik | 200 |
| 04 | Alur Pendaftaran | `04-alur-pendaftaran.html` | Publik | 200 |
| 05 | Informasi Pendaftaran | `05-informasi.html` | Publik | 200 |
| 06 | Bantuan | `06-bantuan.html` | Publik | 200 |
| 07 | Artikel & Kegiatan | `07-artikel.html` | Publik | 200 |
| 08 | Pengumuman & BKK | `08-pengumuman.html` | Publik | 200 |
| 09 | Bursa Kerja Khusus | `09-bkk.html` | Publik | 200 |
| 10 | Guru & Tenaga Kependidikan | `10-guru.html` | Publik | 200 |
| 11 | Sejarah Sekolah | `11-sejarah.html` | Publik | 200 |
| 12 | Informasi | `12-informasi.html` | Publik | 200 |
| 13 | Formulir Pendaftaran | `13-daftar.html` | Publik | 200 |
| 14 | Masuk | `14-login.html` | Publik | 200 |
| 15 | Dashboard Peserta | `15-dashboard-peserta.html` | Peserta | 200 |
| 16 | Pengumuman Hasil | `16-hasil-seleksi.html` | Peserta | 200 |
| 17 | Asesmen CBT | `17-asesmen-cbt.html` | Peserta | 200 |
| 18 | Minat Bakat | `18-asesmen-minat.html` | Peserta | 200 |
| 19 | Pengetahuan Umum | `19-asesmen-umum.html` | Peserta | 200 |
| 20 | Hasil Asesmen | `20-asesmen-hasil.html` | Peserta | 200 |
| 21 | Dashboard Admin | `21-admin-dashboard.html` | Admin Utama | 200 |
| 22 | Kelola Artikel | `22-admin-artikel.html` | Admin Utama | 200 |
| 23 | Tambah Artikel | `23-admin-artikel-baru.html` | Admin Utama | 200 |
| 24 | Kelola Pengumuman | `24-admin-pengumuman.html` | Admin Utama | 200 |
| 25 | Kelola Lowongan BKK | `25-admin-bkk.html` | Admin Utama | 200 |
| 26 | Dashboard SPMB | `26-spmb-dashboard.html` | Admin SPMB | 200 |
| 27 | Data Pendaftar | `27-spmb-pendaftar.html` | Admin SPMB | 200 |
| 28 | Verifikasi Berkas | `28-spmb-verifikasi.html` | Admin SPMB | 200 |
| 29 | Pengumuman Hasil | `29-spmb-hasil.html` | Admin SPMB | 200 |
| 30 | Laporan | `30-spmb-laporan.html` | Admin SPMB | 200 |
| 31 | Bank Soal | `31-spmb-bank-soal.html` | Admin SPMB | 200 |
| 32 | Jadwal Gelombang | `32-spmb-gelombang.html` | Admin SPMB | 200 |

## Struktur

```
prototype/
├── index.html          peta semua halaman
├── <nama>.html         tiap halaman
├── README.md           berkas ini
└── assets/
    ├── css/app.css     CSS asli aplikasi
    ├── js/             JavaScript asli
    └── images/         logo & gambar
```

## Catatan penting

- **Formulir tidak berfungsi.** Tombol dan form sudah dijinakkan
  (`action="#"`) karena ini prototype statis, bukan aplikasi.
- **Data bersifat snapshot** pada saat prototype dibuat. Perubahan di
  aplikasi tidak otomatis masuk ke sini — jalankan ulang
  `tools/buat_prototype.py` untuk memperbarui.
- **Halaman panel memakai sesi login** saat pengambilan, jadi tampilannya
  sudah berisi data seperti yang dilihat admin.
- CSS dan gambar memakai berkas asli, sehingga warna, jarak, dan tipografi
  identik dengan aplikasi.
