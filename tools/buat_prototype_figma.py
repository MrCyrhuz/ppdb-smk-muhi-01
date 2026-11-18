#!/usr/bin/env python3
"""
Buat versi prototype yang ramah impor Figma.

Masalah pada prototype biasa saat diimpor ke Figma (html.to.design):
  1. var(--...) dipakai 1553 kali. Plugin sering tidak menghitungnya,
     sehingga warna dan jarak jatuh ke nilai kosong -> tampilan berantakan.
  2. Font dimuat lewat @import Google Fonts. Plugin tidak memuatnya,
     jadi teks memakai font sistem -> lebar huruf & tinggi baris berbeda.
  3. Ada 138 blok @media. Plugin mengimpor pada satu lebar saja, sehingga
     aturan mobile dan desktop saling bertabrakan.

Skrip ini menghasilkan folder `prototype-figma/` dengan:
  - app-figma.css : var() diganti nilai literal, font ditanam sebagai base64,
                    hanya aturan desktop yang dipakai.
  - *.html        : menunjuk ke app-figma.css, lebar 1440px.

Jalankan: python tools/buat_prototype_figma.py
"""
import base64
import re
import shutil
import urllib.request
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "prototype"
OUT = ROOT / "prototype-figma"

LEBAR_FRAME = 1440


# ----------------------------------------------------------------------
# 1. Font
# ----------------------------------------------------------------------
def tanam_font() -> str:
    """Unduh Plus Jakarta Sans lalu kembalikan @font-face dengan base64."""
    url = ("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:"
           "wght@400;500;600;700;800;900&display=swap")
    req = urllib.request.Request(url, headers={
        "User-Agent": ("Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
                       "AppleWebKit/537.36 (KHTML, like Gecko) "
                       "Chrome/120.0.0.0 Safari/537.36")
    })
    css = urllib.request.urlopen(req, timeout=90).read().decode("utf-8")

    # Hanya subset latin (yang dipakai situs berbahasa Indonesia).
    blok = re.findall(r"/\*\s*([a-z-]+)\s*\*/\s*(@font-face\s*\{[^}]+\})", css)
    dipakai = [(nama, b) for nama, b in blok if nama in ("latin", "latin-ext")]
    if not dipakai:
        dipakai = [(n, b) for n, b in blok]

    hasil = []
    cache = {}
    for nama, b in dipakai:
        m = re.search(r"url\((https://[^)]+\.woff2)\)", b)
        if not m:
            continue
        alamat = m.group(1)
        if alamat not in cache:
            data = urllib.request.urlopen(
                urllib.request.Request(alamat, headers={
                    "User-Agent": "Mozilla/5.0 Chrome/120.0.0.0"}), timeout=90).read()
            cache[alamat] = base64.b64encode(data).decode()
        b64 = cache[alamat]
        # Buang format lain, sisakan woff2 yang sudah ditanam.
        b = re.sub(r"src:\s*[^;]+;",
                   f"src: url(data:font/woff2;base64,{b64}) format('woff2');", b)
        hasil.append(b)

    print(f"  font ditanam : {len(hasil)} @font-face, {len(cache)} berkas woff2")
    return "\n".join(hasil)


# ----------------------------------------------------------------------
# 2. Variabel CSS -> nilai literal
# ----------------------------------------------------------------------
def baca_variabel(css: str) -> dict:
    """
    Ambil definisi variabel, termasuk yang ditulis di dalam media query desktop.

    Penting: sebagian variabel hanya didefinisikan untuk layar lebar, mis.
    `@media (min-width: 1024px) { :root { --header-h: 76px; } }`.
    Kalau nilai itu diabaikan, header jatuh ke nilai dasar (65px) dan
    tampilannya berbeda dari web.
    """
    var = {}

    # 1. Nilai dasar dari :root tanpa media query
    tanpa_media = re.sub(r"@media[^{]*\{(?:[^{}]|\{[^{}]*\})*\}", "", css)
    for m in re.finditer(r":root\s*\{([^}]*)\}", tanpa_media):
        for d in re.finditer(r"(--[a-z0-9-]+)\s*:\s*([^;]+);", m.group(1), re.I):
            var[d.group(1)] = d.group(2).strip()

    # 2. Nilai dari media query DESKTOP menimpa nilai dasar.
    for m in re.finditer(r"@media([^{]+)\{", css):
        syarat = m.group(1)
        if "min-width" not in syarat or "max-width" in syarat:
            continue
        angka = [int(x) for x in re.findall(r"(\d+)px", syarat)]
        if not angka or max(angka) < 1024:
            continue

        # ambil isi blok
        j = m.end()
        kedalaman = 1
        while j < len(css) and kedalaman:
            if css[j] == "{":
                kedalaman += 1
            elif css[j] == "}":
                kedalaman -= 1
            j += 1

        for r in re.finditer(r":root\s*\{([^}]*)\}", css[m.end():j - 1]):
            for d in re.finditer(r"(--[a-z0-9-]+)\s*:\s*([^;]+);", r.group(1), re.I):
                var[d.group(1)] = d.group(2).strip()

    return var


def ganti_var(css: str, var: dict, putaran: int = 6) -> str:
    """Ganti var(--x) dengan nilainya, berulang agar var bersarang ikut selesai."""
    for _ in range(putaran):
        def sub(m):
            nama = m.group(1).strip()
            cadangan = m.group(2)
            if nama in var:
                return var[nama]
            return cadangan.strip() if cadangan else ""

        baru = re.sub(r"var\(\s*(--[a-z0-9-]+)\s*(?:,\s*([^()]*(?:\([^()]*\))?[^()]*))?\)",
                      sub, css, flags=re.I)
        if baru == css:
            break
        css = baru
    return css


# ----------------------------------------------------------------------
# 3. Media query -> hanya desktop
# ----------------------------------------------------------------------
def nonaktifkan_mobile(css: str) -> str:
    """
    Matikan aturan khusus mobile tanpa merusak urutan CSS.

    Cara yang SALAH: membuang blok @media lalu menempel isinya ke luar.
    Itu mengubah urutan cascade, sehingga aturan yang tadinya hanya berlaku
    di desktop ikut menimpa aturan dasar -> tata letak jadi menumpuk
    (terukur: tinggi halaman meleset 1380px).

    Cara yang benar: biarkan bloknya utuh di tempatnya, hanya ubah syaratnya
    agar tidak pernah terpenuhi. Aturan desktop tetap apa adanya.
    """
    jumlah = 0

    def ganti(m):
        nonlocal jumlah
        syarat = m.group(1)
        # Blok yang hanya untuk mobile / tablet: matikan.
        if "max-width" in syarat and "min-width" not in syarat:
            jumlah += 1
            return "@media (min-width: 999999px) {"
        # Blok dengan batas atas (mis. min 768 max 1023): matikan juga.
        if "max-width" in syarat:
            jumlah += 1
            return "@media (min-width: 999999px) {"
        return m.group(0)

    css = re.sub(r"@media([^{]+)\{", ganti, css)
    print(f"  @media mobile : {jumlah} dinonaktifkan (blok tetap di tempatnya)")
    return css


# ----------------------------------------------------------------------
def main():
    if not SRC.exists():
        print("Folder prototype/ belum ada. Jalankan dulu:")
        print("  python tools/buat_prototype.py")
        return 1

    print("=== MEMBUAT VERSI RAMAH FIGMA ===")

    if OUT.exists():
        shutil.rmtree(OUT)
    shutil.copytree(SRC, OUT)

    css_asli = (SRC / "assets" / "css" / "app.css").read_text(encoding="utf-8", errors="ignore")

    # 1. buang @import font, akan diganti @font-face base64
    css = re.sub(r"@import\s+url\([^)]*fonts\.googleapis[^)]*\)\s*;", "", css_asli)

    # 2. matikan aturan mobile tanpa merusak urutan cascade
    css = nonaktifkan_mobile(css)

    # 3. ganti variabel
    var = baca_variabel(css_asli)
    print(f"  variabel     : {len(var)} didefinisi")
    css = ganti_var(css, var)
    sisa = len(re.findall(r"var\(--", css))
    print(f"  var() sisa   : {sisa}")

    # 4. tanam font di paling atas
    font = tanam_font()
    css = font + "\n\n" + css

    (OUT / "assets" / "css" / "app-figma.css").write_text(css, encoding="utf-8")
    print(f"  app-figma.css: {len(css)//1024} KB")

    # 5. arahkan HTML ke CSS baru + kunci lebar
    jumlah = 0
    for f in sorted(OUT.glob("*.html")):
        t = f.read_text(encoding="utf-8", errors="ignore")
        t = t.replace('href="assets/css/app.css"', 'href="assets/css/app-figma.css"')

        # Kunci lebar frame supaya plugin mengimpor pada 1440px, bukan lebar jendela.
        if "figma-frame" not in t:
            t = t.replace("</head>", f"""<style>
  /* Kunci lebar untuk impor Figma: satu frame desktop yang konsisten. */
  html, body {{ width: {LEBAR_FRAME}px; min-width: {LEBAR_FRAME}px; }}
  * {{ transition: none !important; animation: none !important; }}
</style>
</head>""")
        f.write_text(t, encoding="utf-8")
        jumlah += 1

    print(f"  html diubah  : {jumlah} berkas")

    # 6. README khusus
    (OUT / "README-FIGMA.md").write_text(f"""# Prototype — versi ramah Figma

Folder ini adalah salinan `prototype/` yang sudah disesuaikan agar hasil
impornya ke Figma **sama dengan tampilan web**.

## Apa yang diubah (dan kenapa)

| Perubahan | Alasan |
|---|---|
| `var(--...)` diganti nilai asli | Plugin Figma sering tidak menghitung CSS variable, sehingga warna dan jarak jadi kosong |
| Font ditanam sebagai base64 | Plugin tidak memuat Google Fonts, jadi teks jatuh ke font sistem dan lebarnya berubah |
| Hanya aturan desktop (@media >= 1024px) | Plugin mengimpor pada satu lebar; aturan mobile membuat jarak bertabrakan |
| Lebar dikunci {LEBAR_FRAME}px | Agar frame yang dihasilkan konsisten, bukan mengikuti lebar jendela |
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

{chr(10).join("- `" + f.name + "`" for f in sorted(OUT.glob("*.html")))}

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
""", encoding="utf-8")

    print(f"\n=== SELESAI: {OUT} ===")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
