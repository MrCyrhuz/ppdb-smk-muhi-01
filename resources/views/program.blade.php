@extends('layouts.app')

@section('title', 'Program Keahlian')

@section('content')

<section class="landing-info" style="padding-bottom:var(--s8);">
    <div class="container">
        <span class="landing-info__label">Program keahlian</span>
        <h1 class="landing-info__title">Pilih jalur keahlianmu.</h1>
        <p class="landing-info__meta">Dua kompetensi keahlian SMK MUHAMMADIYAH 01 KOTA BEKASI.</p>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="jurusan-grid">

            <article class="jurusan-card">
                <span class="jurusan-card__code">01 / TJKT</span>
                <h2 class="jurusan-card__name">Teknik Jaringan Komputer dan Telekomunikasi</h2>
                <p class="jurusan-card__desc">
                    Pelajari jaringan komputer dan teknologi telekomunikasi —
                    konfigurasi perangkat, infrastruktur jaringan, dan dasar pemrograman.
                </p>
                <ol class="berkas-list">
                    @foreach ([
                        'Instalasi dan konfigurasi jaringan',
                        'Administrasi server dan layanan jaringan',
                        'Teknologi telekomunikasi & fiber optik',
                        'Dasar pemrograman dan keamanan jaringan',
                    ] as $i => $item)
                        <li class="berkas-list__item">
                            <span class="berkas-list__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
                <a href="{{ route('daftar') }}" class="btn btn--teal mt-5">Pilih TJKT <span aria-hidden="true">&rarr;</span></a>
            </article>

            <article class="jurusan-card">
                <span class="jurusan-card__code">02 / MPLB</span>
                <h2 class="jurusan-card__name">Manajemen Perkantoran dan Layanan Bisnis</h2>
                <p class="jurusan-card__desc">
                    Kembangkan keahlian administrasi dan layanan bisnis — kearsipan,
                    korespondensi, dan kewirausahaan.
                </p>
                <ol class="berkas-list">
                    @foreach ([
                        'Administrasi dan kearsipan digital',
                        'Korespondensi bisnis dan pelayanan prima',
                        'Aplikasi perkantoran dan manajemen data',
                        'Kewirausahaan dan layanan bisnis',
                    ] as $i => $item)
                        <li class="berkas-list__item">
                            <span class="berkas-list__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
                <a href="{{ route('daftar') }}" class="btn btn--teal mt-5">Pilih MPLB <span aria-hidden="true">&rarr;</span></a>
            </article>

        </div>
    </div>
</section>

<section class="section section--white" id="guru">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Mengenal para pendidik</div>
            <h2 class="section__title">Guru yang mendampingi langkahmu.</h2>
        </div>
        @include('partials.guru-grid', ['teachers' => $teachers])
    </div>
</section>

@endsection
