@extends('layouts.app')

@section('title', 'Bantuan')

@section('content')

<section class="landing-info" style="padding-bottom:var(--s8);">
    <div class="container">
        <span class="landing-info__label">Bantuan</span>
        <h1 class="landing-info__title">Ada pertanyaan?</h1>
        <p class="landing-info__meta">Panitia siap membantu proses pendaftaranmu. Senin – Jumat, 08.00–15.00 WIB.</p>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="persiapan__grid">

            <div class="berkas-card">
                <h2 class="berkas-card__title">Pertanyaan yang sering diajukan</h2>

                @foreach ([
                    ['Bagaimana cara mendaftar?', 'Buat akun dengan email aktif, lengkapi berkas, lalu ikuti tiga asesmen. Seluruh proses dilakukan online.'],
                    ['Apa saja berkas yang dibutuhkan?', 'Kartu keluarga, akta kelahiran, ijazah atau surat keterangan lulus, rapor semester terakhir, dan pasfoto terbaru.'],
                    ['Apakah asesmen wajib diikuti?', 'Ya. Tiga asesmen (Tes CBT, pengetahuan umum, minat & bakat) menjadi bagian dari proses seleksi.'],
                    ['Berapa kali bisa mengerjakan asesmen?', 'Setiap asesmen hanya dapat dikerjakan satu kali. Pastikan koneksi stabil sebelum memulai.'],
                    ['Bagaimana memantau hasil?', 'Pantau hasil dari dashboard peserta. Hasil asesmen juga diteruskan otomatis ke panitia SPMB.'],
                ] as [$q, $a])
                    <details class="faq">
                        <summary class="faq__q">{{ $q }}</summary>
                        <p class="faq__a">{{ $a }}</p>
                    </details>
                @endforeach
            </div>

            <div class="tanya-card">
                <h2 class="tanya-card__title">Hubungi panitia</h2>

                <div style="display:flex;flex-direction:column;gap:var(--s4);margin-top:var(--s5);">
                    @foreach ([
                        ['Telepon', '(021) 88346410'],
                        ['WhatsApp', '0812 3456 7890'],
                        ['Email', 'spmb@smkmuhammadiyah01bekasi.sch.id'],
                        ['Alamat', 'Jl. Bhakti I No.2, Teluk Pucung, Bekasi Utara, Kota Bekasi 17144'],
                    ] as [$label, $value])
                        <div>
                            <div style="font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--teal-soft);">{{ $label }}</div>
                            <div style="font-size:13.5px;font-weight:700;color:#fff;margin-top:3px;word-break:break-word;line-height:1.5;">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>

                <p class="tanya-card__hours" style="margin-top:var(--s5);">Senin – Jumat, 08.00–15.00 WIB.</p>
                <a href="{{ route('daftar') }}" class="btn btn--teal mt-4">Daftar sekarang <span aria-hidden="true">&rarr;</span></a>
            </div>

        </div>

        <div class="row-center row-wrap mt-8">
            <a href="{{ route('alur') }}" class="btn btn--outline-soft">Lihat alur pendaftaran</a>
            <a href="{{ route('program') }}" class="btn btn--outline-soft">Program keahlian</a>
        </div>
    </div>
</section>

@endsection
