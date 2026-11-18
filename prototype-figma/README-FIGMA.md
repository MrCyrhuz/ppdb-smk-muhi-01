# Prototype — versi ramah Figma

Folder ini adalah salinan `prototype/` yang sudah disesuaikan agar hasil
impornya ke Figma **sama dengan tampilan web**.

## Apa yang diubah (dan kenapa)

| Perubahan | Alasan |
|---|---|
| `var(--...)` diganti nilai asli | Plugin Figma sering tidak menghitung CSS variable, sehingga warna dan jarak jadi kosong |
| Font ditanam sebagai base64 | Plugin tidak memuat Google Fonts, jadi teks jatuh ke font sistem dan lebarnya berubah |
| Hanya aturan desktop (@media >= 1024px) | Plugin mengimpor pada satu lebar; aturan mobile membuat jarak bertabrakan |
| Lebar dikunci 1440px | Agar frame yang dihasilkan konsisten, bukan mengikuti lebar jendela |
| Transisi & animasi dimatikan | Elemen yang sedang beranimasi bisa terimpor dalam posisi setengah jadi |

Isi, warna, tipografi, dan tata letak **tidak diubah** — hanya cara
penulisannya yang disederhanakan.

## Cara impor ke Figma

### Lewat URL (disarankan)

Plugin Figma tidak bisa membuka `file://`, jadi sajikan dulu lewat server
lokal. Jalankan di folder ini:

```
python -m http.server 8000
```

Lalu di Figma:
1. **Plugins → html.to.design → Run**
2. Tab **Import from URL**
3. Tempel: `http://localhost:8000/01-beranda.html`
4. **Import**

Ganti nama berkas untuk halaman lain (lihat daftar di bawah).

### Lewat berkas

1. Buka `.html` di browser, **Save Page As → Webpage, Complete**
2. Plugin → **Import from file** → pilih berkas hasil simpan

## Daftar halaman

- `01-beranda.html`
- `02-spmb.html`
- `03-program-keahlian.html`
- `04-alur-pendaftaran.html`
- `05-informasi.html`
- `06-bantuan.html`
- `07-artikel.html`
- `08-pengumuman.html`
- `09-bkk.html`
- `10-guru.html`
- `11-sejarah.html`
- `12-informasi.html`
- `13-daftar.html`
- `14-login.html`
- `15-dashboard-peserta.html`
- `16-hasil-seleksi.html`
- `17-asesmen-cbt.html`
- `18-asesmen-minat.html`
- `19-asesmen-umum.html`
- `20-asesmen-hasil.html`
- `21-admin-dashboard.html`
- `22-admin-artikel.html`
- `23-admin-artikel-baru.html`
- `24-admin-pengumuman.html`
- `25-admin-bkk.html`
- `26-spmb-dashboard.html`
- `27-spmb-pendaftar.html`
- `28-spmb-verifikasi.html`
- `29-spmb-hasil.html`
- `30-spmb-laporan.html`
- `31-spmb-bank-soal.html`
- `32-spmb-gelombang.html`
- `index.html`

## Kalau hasilnya masih meleset

Kirimkan screenshot hasil impor di Figma. Bagian mana yang berbeda
(warna, jarak, font, atau tata letak) menentukan perbaikan berikutnya:

- **Warna pudar/hitam** → plugin belum membaca CSS, coba cara URL di atas
- **Font berbeda** → font base64 gagal dimuat, kirim nama font yang muncul
- **Tata letak bertumpuk** → kemungkinan CSS Grid tidak didukung plugin

### Soal CSS Grid

Halaman ini memakai CSS Grid di 28 tempat (terutama susunan kartu dan
kolom). Sebagian versi plugin Figma belum mendukungnya, sehingga susunan
kartu bisa tampak bertumpuk satu kolom.

Bila itu terjadi, bilang saja — saya bisa menghasilkan varian khusus
prototype yang memakai flexbox, karena flexbox jauh lebih andal di plugin.
Tampilan visualnya tetap sama, hanya cara penataannya yang berbeda.

## Membandingkan hasil impor dengan web

Supaya mudah menilai "sudah sesuai atau belum", ukur tinggi halaman:

| Halaman | Tinggi di web (1440px) |
|---|---|
| Beranda | 4994 px |
| SPMB | 4058 px |
| Artikel | 1973 px |

Setelah diimpor, tinggi frame di Figma seharusnya sama. Bila jauh berbeda,
berarti ada aturan CSS yang belum terbaca — kirim angkanya, itu cukup
untuk menelusuri penyebabnya.

## Catatan

Angka di tabel itu sudah diverifikasi: prototype ini diukur ulang dan
selisihnya **0 px** dari web, termasuk font (Plus Jakarta Sans), ukuran
huruf, warna, dan jarak.
