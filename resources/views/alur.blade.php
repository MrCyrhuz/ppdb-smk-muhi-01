@extends('layouts.app')

@section('title', 'Alur Pendaftaran')

@section('content')

<section class="landing-info" style="padding-bottom:var(--s8);">
    <div class="container">
        <span class="landing-info__label">Alur pendaftaran</span>
        <h1 class="landing-info__title">Dari daftar hingga siap berkarya.</h1>
        <p class="landing-info__meta">Empat langkah, semuanya bisa dilakukan online.</p>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="langkah-grid">
            @foreach ([
                ['01', 'Buat akun', 'Isi identitas dan data sekolah asal.', 'Email aktif, NISN, dan nomor WhatsApp.'],
                ['02', 'Lengkapi berkas', 'Unggah dokumen persyaratanmu.', 'Kartu keluarga, akta, ijazah/SKL, rapor, pasfoto.'],
                ['03', 'Ikuti tiga asesmen', 'Kerjakan CBT, wawasan, dan minat bakat.', 'Tes CBT, pengetahuan umum, minat & bakat.'],
                ['04', 'Pantau hasil', 'Lihat rangkuman dan informasi lanjutan.', 'Hasil otomatis dikirim ke panitia SPMB.'],
            ] as [$no, $title, $desc, $detail])
                <article class="langkah-card">
                    <span class="langkah-card__no">{{ $no }}</span>
                    <h2 class="langkah-card__name">{{ $title }}</h2>
                    <p class="langkah-card__desc">{{ $desc }}</p>
                    <p class="langkah-card__desc" style="margin-top:var(--s2);color:var(--ink-deep);font-weight:600;">{{ $detail }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--white" style="padding-top:var(--s8);">
    <div class="container">
        <div class="persiapan__grid">

            <div class="berkas-card">
                <h2 class="berkas-card__title">Berkas pendaftaran</h2>
                <ol class="berkas-list">
                    @foreach ([
                        'Kartu keluarga dan akta kelahiran',
                        'Ijazah atau surat keterangan lulus SMP/MTs',
                        'Rapor semester terakhir',
                        'Pasfoto terbaru',
                    ] as $i => $item)
                        <li class="berkas-list__item">
                            <span class="berkas-list__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
                <p class="berkas-card__hint">Unggah dokumen yang jelas dalam format PDF/JPG.</p>
            </div>

            <div class="tanya-card">
                <h2 class="tanya-card__title">Ada pertanyaan?</h2>
                <p class="tanya-card__desc">Panitia siap membantu proses pendaftaranmu.</p>
                <p class="tanya-card__hours">Senin – Jumat, 08.00–15.00 WIB.</p>
                <a href="{{ route('bantuan') }}" class="btn btn--teal mt-4">Hubungi panitia <span aria-hidden="true">&rarr;</span></a>
                <a href="{{ route('bantuan') }}" class="tanya-card__faq">Informasi sekolah &amp; FAQ</a>
            </div>

        </div>

        <div class="row-center row-wrap mt-8">
            <a href="{{ route('daftar') }}" class="btn btn--teal btn--lg">Daftar sekarang <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
</section>

@endsection
