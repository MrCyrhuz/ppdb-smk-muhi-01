#!/usr/bin/env python3
"""
Ambil seluruh halaman aplikasi lalu simpan sebagai HTML statis.

Hasilnya folder `prototype/` berisi:
  index.html            — daftar semua halaman (peta prototype)
  <nama>.html           — tiap halaman
  assets/css/app.css    — CSS asli
  assets/images/*       — gambar
  assets/js/app.js      — JS asli (opsional)

URL di dalam HTML diarahkan ulang ke berkas .html setempat, supaya
prototype bisa dibuka tanpa server dan siap diimpor ke Figma lewat
plugin html.to.design.

Jalankan: python tools/buat_prototype.py
"""
import json
import os
import re
import shutil
import subprocess
import sys
import urllib.error
import urllib.parse
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "prototype"
BASE = os.environ.get("PROTO_BASE", "http://127.0.0.1:8765")

# Halaman yang diambil: (url, nama berkas, judul, kelompok)
HALAMAN = [
    # ---- Publik ----
    ("/",                                    "01-beranda",            "Beranda",                    "Publik"),
    ("/spmb",                                "02-spmb",               "SPMB",                       "Publik"),
    ("/spmb/program-keahlian",               "03-program-keahlian",   "Program Keahlian",           "Publik"),
    ("/spmb/alur-pendaftaran",               "04-alur-pendaftaran",   "Alur Pendaftaran",           "Publik"),
    ("/spmb/informasi-pendaftaran",          "05-informasi",          "Informasi Pendaftaran",      "Publik"),
    ("/spmb/bantuan",                        "06-bantuan",            "Bantuan",                    "Publik"),
    ("/artikel",                             "07-artikel",            "Artikel & Kegiatan",         "Publik"),
    ("/pengumuman",                          "08-pengumuman",         "Pengumuman & BKK",           "Publik"),
    ("/bkk",                                 "09-bkk",                "Bursa Kerja Khusus",         "Publik"),
    ("/guru",                                "10-guru",               "Guru & Tenaga Kependidikan", "Publik"),
    ("/sejarah",                             "11-sejarah",            "Sejarah Sekolah",            "Publik"),
    ("/informasi",                           "12-informasi",          "Informasi",                  "Publik"),
    ("/daftar",                              "13-daftar",             "Formulir Pendaftaran",       "Publik"),
    ("/login",                               "14-login",              "Masuk",                      "Publik"),

    # ---- Peserta ----
    ("/dashboard",                           "15-dashboard-peserta",  "Dashboard Peserta",          "Peserta"),
    ("/hasil-seleksi",                       "16-hasil-seleksi",      "Pengumuman Hasil",           "Peserta"),
    ("/asesmen/cbt",                         "17-asesmen-cbt",        "Asesmen CBT",                "Peserta"),
    ("/asesmen/minat-bakat",                 "18-asesmen-minat",      "Minat Bakat",                "Peserta"),
    ("/asesmen/pengetahuan-umum",            "19-asesmen-umum",       "Pengetahuan Umum",           "Peserta"),
    ("/asesmen/hasil",                       "20-asesmen-hasil",      "Hasil Asesmen",              "Peserta"),

    # ---- Panel Admin Utama ----
    ("/admin",                               "21-admin-dashboard",    "Dashboard Admin",            "Admin Utama"),
    ("/admin/artikel",                       "22-admin-artikel",      "Kelola Artikel",             "Admin Utama"),
    ("/admin/artikel/create",                "23-admin-artikel-baru", "Tambah Artikel",             "Admin Utama"),
    ("/admin/pengumuman",                    "24-admin-pengumuman",   "Kelola Pengumuman",          "Admin Utama"),
    ("/admin/bkk",                           "25-admin-bkk",          "Kelola Lowongan BKK",        "Admin Utama"),

    # ---- Panel SPMB ----
    ("/panel-spmb",                          "26-spmb-dashboard",     "Dashboard SPMB",             "Admin SPMB"),
    ("/panel-spmb/pendaftar",                "27-spmb-pendaftar",     "Data Pendaftar",             "Admin SPMB"),
    ("/panel-spmb/verifikasi",               "28-spmb-verifikasi",    "Verifikasi Berkas",          "Admin SPMB"),
    ("/panel-spmb/hasil",                    "29-spmb-hasil",         "Pengumuman Hasil",           "Admin SPMB"),
    ("/panel-spmb/laporan",                  "30-spmb-laporan",       "Laporan",                    "Admin SPMB"),
    ("/panel-spmb/bank-soal",                "31-spmb-bank-soal",     "Bank Soal",                  "Admin SPMB"),
    ("/panel-spmb/gelombang",                "32-spmb-gelombang",     "Jadwal Gelombang",           "Admin SPMB"),
]

AKUN = {
    "peserta": ("admin@ppdb.test", "password"),
    "admin":   ("admin@smkmuhammadiyah01bekasi.sch.id", "MuhammadiyahDigital801!"),
    "spmb":    ("spmb@smkmuhammadiyah01bekasi.sch.id", "SpmbBekasi2027!"),
}

KELOMPOK_AKUN = {"Peserta": "peserta", "Admin Utama": "admin", "Admin SPMB": "spmb"}


def ambil_csrf(html: str):
    m = re.search(r'name="_token"\s+value="([^"]+)"', html)
    if m:
        return m.group(1)
    m = re.search(r'name="csrf-token"\s+content="([^"]+)"', html)
    return m.group(1) if m else None


def login(pintu: str, email: str, sandi: str):
    """Login dan kembalikan cookie jar."""
    import http.cookiejar

    cj = http.cookiejar.CookieJar()
    op = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cj))
    op.addheaders = [("User-Agent", "Mozilla/5.0 (prototype-builder)")]

    html = op.open(BASE + pintu, timeout=60).read().decode("utf-8", "ignore")
    token = ambil_csrf(html)
    data = urllib.parse.urlencode({"_token": token, "email": email, "password": sandi}).encode()
    op.open(urllib.request.Request(BASE + pintu, data=data, method="POST"), timeout=60)
    return op


def ambil(op, url: str):
    try:
        r = op.open(BASE + url, timeout=90)
        return r.status, r.geturl(), r.read().decode("utf-8", "ignore")
    except urllib.error.HTTPError as e:
        return e.code, BASE + url, e.read().decode("utf-8", "ignore")
    except Exception as e:
        return 0, BASE + url, f"<!-- GAGAL: {e} -->"


def rapikan_html(html: str, nama: str) -> str:
    """Arahkan aset & tautan ke berkas setempat."""
    # Token CSRF tidak boleh ikut tersimpan: itu token sesi, bukan bagian desain.
    html = re.sub(r'name="csrf-token"\s+content="[^"]*"', 'name="csrf-token" content="PROTOTYPE"', html)
    html = re.sub(r'name="_token"\s+value="[^"]*"', 'name="_token" value="PROTOTYPE"', html)
    html = re.sub(r'value="[A-Za-z0-9]{40}"', 'value="PROTOTYPE"', html)

    # Aset
    html = html.replace(BASE + "/css/", "assets/css/")
    html = html.replace(BASE + "/js/", "assets/js/")
    html = html.replace(BASE + "/images/", "assets/images/")
    html = re.sub(r'https?://[^"\']*?/css/', 'assets/css/', html)
    html = re.sub(r'https?://[^"\']*?/js/', 'assets/js/', html)
    html = re.sub(r'https?://[^"\']*?/images/', 'assets/images/', html)

    # Tautan antar halaman -> berkas .html
    for url, na, _, _ in HALAMAN:
        if url == "/":
            continue
        html = html.replace(f'href="{BASE}{url}"', f'href="{na}.html"')
        html = html.replace(f'href="{url}"', f'href="{na}.html"')

    html = html.replace(f'href="{BASE}/"', 'href="01-beranda.html"')

    # Sisa tautan absolut -> jadikan relatif supaya tidak butuh server
    html = html.replace(f'action="{BASE}', 'action="#')
    html = html.replace(f'href="{BASE}', 'href="#')

    return html


def main():
    print("=== MEMBANGUN PROTOTYPE ===")
    print(f"Sumber : {BASE}")
    print(f"Tujuan : {OUT}")

    if OUT.exists():
        shutil.rmtree(OUT)
    (OUT / "assets" / "css").mkdir(parents=True)
    (OUT / "assets" / "js").mkdir(parents=True)
    (OUT / "assets" / "images").mkdir(parents=True)

    # 1. Aset
    for sub in ["css", "js", "images"]:
        src = ROOT / "public" / sub
        if not src.exists():
            continue
        for f in src.rglob("*"):
            if f.is_file():
                rel = f.relative_to(src)
                dst = OUT / "assets" / sub / rel
                dst.parent.mkdir(parents=True, exist_ok=True)
                shutil.copy2(f, dst)
        jumlah = sum(1 for f in (OUT / "assets" / sub).rglob("*") if f.is_file())
        print(f"  aset {sub:7s}: {jumlah} berkas")

    # 2. Sesi login
    print("\n=== LOGIN ===")
    sesi = {}
    for nama, (email, sandi) in AKUN.items():
        pintu = "/login"
        op = login(pintu, email, sandi)
        # pastikan berhasil
        status, url_akhir, isi = ambil(op, "/admin" if nama == "admin" else ("/panel-spmb" if nama == "spmb" else "/dashboard"))
        sukses = url_akhir.replace(BASE, "").startswith(("/admin", "/panel-spmb", "/dashboard"))
        print(f"  {nama:8s}: {'OK' if sukses else 'GAGAL'} -> {url_akhir.replace(BASE,'')}")
        sesi[nama] = op

    tamu = urllib.request.build_opener()
    tamu.addheaders = [("User-Agent", "Mozilla/5.0 (prototype-builder)")]

    # 3. Ambil halaman
    print("\n=== HALAMAN ===")
    hasil = []
    for url, nama, judul, kelompok in HALAMAN:
        akun = KELOMPOK_AKUN.get(kelompok)
        op = sesi.get(akun, tamu) if akun else tamu

        status, akhir, html = ambil(op, url)
        html = rapikan_html(html, nama)
        (OUT / f"{nama}.html").write_text(html, encoding="utf-8")

        ok = status == 200
        hasil.append((nama, judul, kelompok, status, ok, url, akhir))
        print(f"  {nama:26s} {status}  {'OK ' if ok else 'CEK'} {judul}")

    # 4. index.html
    buat_index(hasil)

    # 5. README
    buat_readme(hasil)

    total_ok = sum(1 for h in hasil if h[4])
    print(f"\n=== SELESAI: {total_ok}/{len(hasil)} halaman ===")
    print(f"Buka: {OUT / 'index.html'}")
    return 0 if total_ok == len(hasil) else 1


def buat_index(hasil):
    kelompok_urut = ["Publik", "Peserta", "Admin Utama", "Admin SPMB"]
    bagian = []

    for kel in kelompok_urut:
        item = [h for h in hasil if h[2] == kel]
        if not item:
            continue
        kartu = "\n".join(
            f'''      <a class="kartu" href="{nama}.html">
        <div class="kartu__no">{i+1:02d}</div>
        <div class="kartu__judul">{judul}</div>
        <div class="kartu__berkas">{nama}.html</div>
      </a>'''
            for i, (nama, judul, _, status, ok, _, _) in enumerate(item)
        )
        bagian.append(f'''  <section class="bagian">
    <h2>{kel} <span class="hitung">{len(item)} halaman</span></h2>
    <div class="grid">
{kartu}
    </div>
  </section>''')

    html = f'''<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Prototype — SPMB SMK Muhammadiyah 01 Kota Bekasi</title>
<style>
  :root {{ --hijau:#046a38; --gelap:#023d21; --bg:#f6f8f7; }}
  * {{ box-sizing:border-box; }}
  body {{ margin:0; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
         background:var(--bg); color:#1f2937; line-height:1.6; }}
  header {{ background:linear-gradient(135deg,var(--gelap),var(--hijau)); color:#fff;
            padding:48px 24px; }}
  header h1 {{ margin:0 0 8px; font-size:1.9rem; font-weight:800; letter-spacing:-.02em; }}
  header p {{ margin:0; opacity:.9; }}
  header .meta {{ margin-top:16px; font-size:.85rem; opacity:.75; }}
  main {{ max-width:1100px; margin:0 auto; padding:32px 24px 64px; }}
  .bagian {{ margin-bottom:40px; }}
  .bagian h2 {{ font-size:1.1rem; text-transform:uppercase; letter-spacing:.08em;
                color:var(--gelap); border-bottom:2px solid #d8e3dd; padding-bottom:8px; }}
  .hitung {{ font-size:.75rem; font-weight:500; color:#6b7280;
             text-transform:none; letter-spacing:0; }}
  .grid {{ display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:14px; }}
  .kartu {{ display:block; background:#fff; border:1px solid #e2e8e5; border-radius:10px;
            padding:16px; text-decoration:none; color:inherit; transition:.15s; }}
  .kartu:hover {{ border-color:var(--hijau); box-shadow:0 4px 16px rgba(4,106,56,.12);
                  transform:translateY(-2px); }}
  .kartu__no {{ font-size:.75rem; font-weight:700; color:var(--hijau); }}
  .kartu__judul {{ font-weight:600; margin:4px 0 6px; }}
  .kartu__berkas {{ font-size:.72rem; color:#9ca3af; font-family:ui-monospace,monospace; }}
  footer {{ text-align:center; padding:24px; color:#9ca3af; font-size:.8rem; }}
</style>
</head>
<body>
<header>
  <h1>Prototype Antarmuka</h1>
  <p>SPMB — Sistem Penerimaan Murid Baru · SMK Muhammadiyah 01 Kota Bekasi</p>
  <div class="meta">{len(hasil)} halaman · dibuat otomatis dari aplikasi Laravel</div>
</header>
<main>
{chr(10).join(bagian)}
</main>
<footer>Klik halaman mana pun untuk melihat prototype.</footer>
</body>
</html>
'''
    (OUT / "index.html").write_text(html, encoding="utf-8")


def buat_readme(hasil):
    baris = "\n".join(
        f"| {i+1:02d} | {judul} | `{nama}.html` | {kelompok} | {status} |"
        for i, (nama, judul, kelompok, status, ok, _, _) in enumerate(hasil)
    )

    teks = f"""# Prototype — SPMB SMK Muhammadiyah 01 Kota Bekasi

Prototype HTML statis berisi {len(hasil)} halaman, dibuat otomatis dari aplikasi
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
{baris}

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
"""
    (OUT / "README.md").write_text(teks, encoding="utf-8")


if __name__ == "__main__":
    sys.exit(main())
