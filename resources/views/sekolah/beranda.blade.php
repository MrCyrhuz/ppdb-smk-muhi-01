@extends('layouts.sekolah')

@section('title', 'Beranda')
@section('description', \App\Support\Sekolah::TAGLINE)

@section('content')

{{-- ==================== HERO ==================== --}}
<section class="hero-sekolah">
    <div class="container">
        <div class="hero-sekolah__grid">

            <div class="hero-sekolah__lead">
                <span class="hero-sekolah__eyebrow">Majelis Dikdasmen Muhammadiyah Kota Bekasi</span>

                <h1 class="hero-sekolah__title">
                    SMK Muhammadiyah 01<br>Kota Bekasi
                </h1>

                <p class="hero-sekolah__tagline">{{ \App\Support\Sekolah::TAGLINE }}</p>

                <div class="hero-sekolah__actions">
                    <a href="{{ route('spmb') }}" class="btn btn--teal">
                        SPMB {{ \App\Support\Sekolah::tahunAjaran() }} <span aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="{{ \App\Support\Sekolah::cbt() }}" target="_blank" rel="noopener" class="btn btn--outline-white">
                        CBT Online <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>

                <div class="hero-sekolah__stats">
                    <div>
                        <span class="hero-sekolah__stat-v">1999</span>
                        <span class="hero-sekolah__stat-k">Berdiri sejak</span>
                    </div>
                    <div>
                        <span class="hero-sekolah__stat-v">2</span>
                        <span class="hero-sekolah__stat-k">Kompetensi keahlian</span>
                    </div>
                    <div>
                        <span class="hero-sekolah__stat-v">{{ count($teachers) }}</span>
                        <span class="hero-sekolah__stat-k">Pendidik &amp; staf</span>
                    </div>
                </div>
            </div>

            <aside class="hero-sekolah__cards">
                <div class="hero-sekolah__logo-card">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SMK Muhammadiyah 01 Kota Bekasi" width="398" height="490">
                </div>
                <div class="hero-sekolah__mini">
                    <span class="hero-sekolah__mini-label">Terampil &bull; Berkarakter</span>
                    <span class="hero-sekolah__mini-value">Siap bekerja</span>
                </div>
            </aside>

        </div>
    </div>
</section>

{{-- ==================== INFORMASI / ARTIKEL ==================== --}}
<section class="section">
    <div class="container">
        <div class="section__head section__head--split">
            <div>
                <div class="section__label">Informasi</div>
                <h2 class="section__title">Kegiatan di SMK Muhammadiyah 01 Bekasi</h2>
            </div>
            <a href="{{ route('artikel.index') }}" class="section__more">
                Semua artikel <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="artikel-grid">
            @foreach ($articles as $article)
                @include('partials.artikel-card', ['article' => $article])
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== PENGUMUMAN ==================== --}}
@if ($announcements->isNotEmpty())
<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="section__head section__head--split">
            <div>
                <div class="section__label">Pengumuman</div>
                <h2 class="section__title">Pemberitahuan resmi</h2>
            </div>
            <a href="{{ route('sekolah.pengumuman') }}" class="section__more">
                Semua pengumuman <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="peng-grid">
            @foreach ($announcements as $a)
                <article class="peng-card">
                    @if ($a->image_url)
                        <a href="{{ route('pengumuman.detail', $a->slug) }}" class="peng-card__media">
                            <img src="{{ $a->image_url }}" alt="{{ $a->title }}" loading="lazy" decoding="async">
                            @if ($a->is_pinned)
                                <span class="peng-card__pin">Disematkan</span>
                            @endif
                        </a>
                    @endif
                    <div class="peng-card__body">
                        <div class="peng-card__meta">
                            <span class="adm-cat adm-cat--{{ $a->tone }}">{{ $a->category }}</span>
                            <time datetime="{{ $a->date_iso }}">{{ $a->date_fmt }}</time>
                        </div>
                        <h3 class="peng-card__title">
                            <a href="{{ route('pengumuman.detail', $a->slug) }}">{{ $a->title }}</a>
                        </h3>
                        @if ($a->excerpt)
                            <p class="peng-card__excerpt">{{ $a->excerpt }}</p>
                        @endif
                        <a href="{{ route('pengumuman.detail', $a->slug) }}" class="artikel-card__link">
                            Baca selengkapnya <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ==================== TESTIMONI ==================== --}}
<section class="section section--white">
    <div class="container">
        <div class="section__head section__head--center">
            <div class="section__label">Alumni</div>
            <h2 class="section__title">Testimonials</h2>
            <p class="section__desc">Kesan dan pesan alumni terhadap pembelajaran di SMK Muhammadiyah 01 Kota Bekasi.</p>
        </div>

        <div class="testi-grid">
            @foreach ($testimonials as $t)
                <figure class="testi-card">
                    <div class="testi-card__stars" aria-label="Lima dari lima bintang">
                        @for ($i = 0; $i < 5; $i++)
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 2.6l2.9 5.9 6.5.95-4.7 4.6 1.1 6.45L12 17.45 6.2 20.5l1.1-6.45-4.7-4.6 6.5-.95L12 2.6Z"/>
                            </svg>
                        @endfor
                    </div>
                    <blockquote class="testi-card__quote">&ldquo;{{ $t['quote'] }}&rdquo;</blockquote>
                    <figcaption class="testi-card__foot">
                        <span class="testi-card__avatar" aria-hidden="true">{{ mb_substr($t['name'], 0, 1) }}</span>
                        <span>
                            <span class="testi-card__name">{{ $t['name'] }}</span>
                            <span class="testi-card__role">{{ $t['role'] }}</span>
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== KELUARGA BESAR ==================== --}}
<section class="section" id="guru">
    <div class="container">
        <div class="section__head section__head--split">
            <div>
                <div class="section__label">Keluarga Besar</div>
                <h2 class="section__title">SMK MUHI 01 BEKASI</h2>
            </div>
            <a href="{{ route('guru') }}" class="section__more">Selengkapnya <span aria-hidden="true">&rarr;</span></a>
        </div>

        @include('partials.guru-grid', ['teachers' => $teachers, 'limit' => 4])
    </div>
</section>

{{-- ==================== SEJARAH ==================== --}}
<section class="section section--white">
    <div class="container">
        <div class="sejarah">
            <div class="sejarah__lead">
                <div class="section__label">Sejarah singkat</div>
                <h2 class="section__title">SMK Muhammadiyah 01 Bekasi</h2>
                @foreach (array_slice($sejarah['paragraf'], 0, 2) as $p)
                    <p class="sejarah__p">{{ $p }}</p>
                @endforeach
                <a href="{{ route('sejarah') }}" class="btn btn--outline-soft mt-4">Selengkapnya <span aria-hidden="true">&rarr;</span></a>
            </div>

            <ol class="sejarah__timeline">
                @foreach ($sejarah['tonggak'] as [$tahun, $judul, $ket])
                    <li class="sejarah__step">
                        <span class="sejarah__year">{{ $tahun }}</span>
                        <span class="sejarah__step-title">{{ $judul }}</span>
                        <span class="sejarah__step-desc">{{ $ket }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ==================== SPMB ==================== --}}
<section class="section">
    <div class="container">
        <div class="spmb-strip">
            <div class="spmb-strip__lead">
                <span class="spmb-strip__label">Penerimaan peserta didik baru</span>
                <h2 class="spmb-strip__title">SPMB {{ \App\Support\Sekolah::tahunAjaran() }}</h2>
                <p class="spmb-strip__desc">
                    Daftar online, ikuti tiga asesmen, dan pantau hasilnya di satu tempat.
                </p>
                <div class="spmb-strip__actions">
                    <a href="{{ route('spmb') }}" class="btn btn--teal">Lihat SPMB <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('daftar') }}" class="btn btn--outline-soft">Daftar sekarang</a>
                </div>
            </div>

            <ul class="spmb-strip__list">
                @foreach (['Pendaftaran online', 'Tes dari mana saja', 'Hasil terpusat', 'Verifikasi transparan'] as $f)
                    <li class="spmb-strip__item">
                        <span class="spmb-strip__tick" aria-hidden="true">
                            <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span>{{ $f }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

@endsection
