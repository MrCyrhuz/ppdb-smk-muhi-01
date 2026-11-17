@extends('layouts.sekolah')
@section('title', 'SPMB ' . \App\Support\Sekolah::tahunAjaran())
@section('description', 'Penerimaan Peserta Didik Baru SMK Muhammadiyah 01 Kota Bekasi tahun ajaran ' . \App\Support\Sekolah::tahunAjaran() . '.')

@section('content')

{{-- ==================== HERO SPMB ==================== --}}
<section class="hero-spmb">
    <div class="container">
        <span class="hero-spmb__eyebrow">Penerimaan peserta didik baru</span>

        <div class="hero-spmb__badge">
            <span class="hero-spmb__dot" aria-hidden="true"></span>
            SPMB {{ \App\Support\Sekolah::tahunAjaran() }} &bull; DIBUKA
        </div>

        <h1 class="hero-spmb__title">Masa depanmu,<br>dimulai di sini.</h1>

        <p class="hero-spmb__desc">
            Temukan potensi, pilih keahlian, dan ambil langkah pertama menuju karier
            impian bersama SMK Muhammadiyah 01 Kota Bekasi.
        </p>

        <div class="hero-spmb__actions">
            <a href="{{ route('daftar') }}" class="btn btn--teal">Daftar sekarang <span aria-hidden="true">&rarr;</span></a>
            <a href="{{ route('alur') }}" class="btn btn--outline-soft">Lihat alur pendaftaran</a>
        </div>

        <p class="hero-spmb__features">
            Pendaftaran online <span>&bull;</span> Tes dari mana saja <span>&bull;</span> Hasil terpusat
        </p>
    </div>
</section>

{{-- ==================== ASESMEN ==================== --}}
<section class="section section--white">
    <div class="container">
        <div class="asesmen-intro__grid">
            <div class="asesmen-intro__lead">
                <span class="asesmen-intro__label">Satu langkah lebih dekat</span>
                <h2 class="asesmen-intro__title">Kenali potensimu.</h2>
                <p class="asesmen-intro__desc">
                    Tiga asesmen. Satu kesempatan baru.
                    <strong>Potensi hari ini, keahlian masa depan.</strong>
                </p>
            </div>

            <div class="asesmen-intro__cards">
                @foreach ([
                    ['01', 'Tes CBT', 'Ukur kemampuan akademikmu.'],
                    ['02', 'Pengetahuan umum', 'Perluas wawasan dan cara berpikir.'],
                    ['03', 'Minat & bakat', 'Temukan bidang yang paling sesuai.'],
                ] as [$no, $name, $desc])
                    <article class="asesmen-card">
                        <span class="asesmen-card__no">{{ $no }}</span>
                        <div class="asesmen-card__body">
                            <h3 class="asesmen-card__name">{{ $name }}</h3>
                            <p class="asesmen-card__desc">{{ $desc }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== JADWAL 3 GELOMBANG ===== --}}
@php
    $daftarGelombang = \App\Models\Gelombang::periodeIni();
    $gelombangAktif  = \App\Models\Gelombang::yangDibuka()->isNotEmpty();
@endphp

<section class="section" id="gelombang">
    <div class="container">
        <div class="section__head">
            <span class="section__eyebrow">Jadwal Pendaftaran</span>
            <h2 class="section__title">Tiga gelombang, satu tujuan.</h2>
            <p class="section__desc">
                Periode {{ \App\Support\Sekolah::labelSpmb() }}
                (tahun ajaran {{ \App\Support\Sekolah::tahunAjaran() }}).
                Daftar lebih awal, dapat keringanan biaya lebih besar.
            </p>
        </div>

        <div class="grid-3" style="gap:16px;margin-top:24px;">
            @foreach ($daftarGelombang as $g)
                @php
                    $warna = match ($g->status()) {
                        'dibuka'  => ['bg' => '#e8f7ef', 'border' => '#046a38', 'teks' => '#046a38', 'label' => 'Sedang dibuka'],
                        'belum'   => ['bg' => '#f4f6f5', 'border' => '#d5dcd9', 'teks' => '#6b7280', 'label' => 'Belum dibuka'],
                        default   => ['bg' => '#fdf2f2', 'border' => '#f0d0d0', 'teks' => '#b91c1c', 'label' => 'Ditutup'],
                    };
                @endphp

                <article class="card" style="border:2px solid {{ $warna['border'] }};background:{{ $warna['bg'] }};">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
                        <span class="badge" style="background:{{ $warna['teks'] }};color:#fff;">
                            {{ $g->nama }}
                        </span>
                        <span style="font-size:.78rem;font-weight:600;color:{{ $warna['teks'] }};">
                            {{ $warna['label'] }}
                        </span>
                    </div>

                    <p style="margin:0 0 4px;font-weight:600;color:#023d21;">{{ $g->sub }}</p>
                    <p style="margin:0 0 10px;font-size:.9rem;color:#4b5563;">{{ $g->rentang }}</p>

                    <div style="padding-top:10px;border-top:1px dashed {{ $warna['border'] }};">
                        <small style="color:#6b7280;">Keuntungan</small>
                        <p style="margin:2px 0 0;font-weight:600;color:{{ $warna['teks'] }};">
                            {{ $g->benefit }}
                        </p>
                    </div>

                    @if ($g->status() === 'dibuka')
                        <a href="{{ route('daftar') }}" class="btn btn--primary btn--block" style="margin-top:14px;">
                            Daftar Sekarang
                        </a>
                    @endif
                </article>
            @endforeach
        </div>

        @if (! $gelombangAktif)
            <div class="alert alert--danger" style="margin-top:20px;">
                <strong>Pendaftaran sedang ditutup.</strong>
                Belum ada gelombang yang dibuka, atau seluruh gelombang periode ini sudah berakhir.
                Pantau halaman ini untuk jadwal berikutnya.
            </div>
        @endif
    </div>
</section>

{{-- ==================== POSTER ==================== --}}
<section class="section" id="poster">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Informasi resmi sekolah</div>
            <h2 class="section__title">Satu langkah menuju masa depanmu.</h2>
            <p class="section__desc">Tahun ajaran {{ str_replace('/', '–', \App\Support\Sekolah::tahunAjaran()) }} &bull; Klik poster untuk melihat lebih jelas.</p>
        </div>

        <div class="poster-grid">
            @foreach ($posters as $p)
                <figure class="poster-card"
                        data-poster="{{ $p['no'] }}"
                        data-image="{{ asset('images/' . $p['image']) }}"
                        data-title="{{ $p['title'] }}"
                        tabindex="0" role="button"
                        aria-label="Perbesar poster {{ $p['no'] }}: {{ $p['title'] }}">
                    <img src="{{ asset('images/' . $p['image']) }}"
                         alt="Poster {{ $p['no'] }} — {{ $p['title'] }}"
                         class="poster-card__img" loading="lazy" decoding="async"
                         width="660" height="934">
                    <figcaption class="poster-card__caption">
                        <span class="poster-card__tag">POSTER {{ $p['no'] }}</span>
                        <span class="poster-card__title">{{ $p['title'] }}</span>
                    </figcaption>
                    <span class="poster-card__zoom" aria-hidden="true">Perbesar <span>&#8599;</span></span>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== JURUSAN ==================== --}}
<section class="section section--white">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Belajar sesuai passion</div>
            <h2 class="section__title">Pilih jalur keahlianmu.</h2>
        </div>

        <div class="jurusan-grid">
            @foreach ([
                ['01', 'TJKT', 'Teknik Jaringan Komputer dan Telekomunikasi', 'Pelajari jaringan komputer dan teknologi telekomunikasi.', 'program'],
                ['02', 'MPLB', 'Manajemen Perkantoran dan Layanan Bisnis', 'Kembangkan keahlian administrasi dan layanan bisnis.', 'program'],
            ] as [$no, $code, $name, $desc, $r])
                <article class="jurusan-card">
                    <span class="jurusan-card__code">{{ $no }} / {{ $code }}</span>
                    <h3 class="jurusan-card__name">{{ $name }}</h3>
                    <p class="jurusan-card__desc">{{ $desc }}</p>
                    <a href="{{ route($r) }}" class="jurusan-card__link">Selengkapnya <span aria-hidden="true">&rarr;</span></a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== LANGKAH ==================== --}}
<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Langkah pendaftaran</div>
            <h2 class="section__title">Dari daftar hingga siap berkarya.</h2>
        </div>

        <div class="langkah-grid">
            @foreach ([
                ['01', 'Buat akun', 'Isi identitas dan data sekolah asal.'],
                ['02', 'Lengkapi berkas', 'Unggah dokumen persyaratanmu.'],
                ['03', 'Ikuti tiga asesmen', 'Kerjakan CBT, wawasan, dan minat bakat.'],
                ['04', 'Pantau hasil', 'Lihat rangkuman dan informasi lanjutan.'],
            ] as [$no, $title, $desc])
                <article class="langkah-card">
                    <span class="langkah-card__no">{{ $no }}</span>
                    <h3 class="langkah-card__name">{{ $title }}</h3>
                    <p class="langkah-card__desc">{{ $desc }}</p>
                </article>
            @endforeach
        </div>

        <div class="row-center row-wrap mt-8">
            <a href="{{ route('daftar') }}" class="btn btn--teal btn--lg">Daftar sekarang <span aria-hidden="true">&rarr;</span></a>
            <a href="{{ route('bantuan') }}" class="btn btn--outline-soft btn--lg">Bantuan</a>
        </div>
    </div>
</section>

{{-- ==================== MODAL POSTER ==================== --}}
<div class="poster-modal" id="posterModal" hidden>
    <div class="poster-modal__backdrop" data-close></div>
    <div class="poster-modal__box" role="dialog" aria-modal="true" aria-labelledby="posterModalTitle">
        <div class="poster-modal__head">
            <span class="poster-modal__count" id="posterModalCount">POSTER 01 / 03</span>
            <button type="button" class="poster-modal__close" data-close>Tutup</button>
        </div>
        <div class="poster-modal__scroll">
            <img src="" alt="" id="posterModalImg" class="poster-modal__img">
        </div>
        <h3 class="poster-modal__title" id="posterModalTitle">Poster</h3>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    var modal = document.getElementById('posterModal');
    var img   = document.getElementById('posterModalImg');
    var count = document.getElementById('posterModalCount');
    var title = document.getElementById('posterModalTitle');
    if (!modal) return;

    function open(card) {
        var no = card.getAttribute('data-poster');
        img.src = card.getAttribute('data-image');
        img.alt = 'Poster ' + no + ' — ' + card.getAttribute('data-title');
        count.textContent = 'POSTER ' + no + ' / 03';
        title.textContent = card.getAttribute('data-title');
        modal.hidden = false;
        document.body.style.overflow = 'hidden';
    }
    function close() {
        modal.hidden = true; img.src = ''; document.body.style.overflow = '';
    }

    document.querySelectorAll('.poster-card').forEach(function (card) {
        card.addEventListener('click', function () { open(card); });
        card.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(card); }
        });
    });
    modal.querySelectorAll('[data-close]').forEach(function (el) {
        el.addEventListener('click', close);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) close();
    });
})();
</script>
@endpush
