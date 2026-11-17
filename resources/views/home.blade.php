@extends('layouts.app')

@section('title', 'Beranda')
@section('description', 'SPMB ' . \App\Support\Sekolah::tahunAjaran() . ' SMK Muhammadiyah 01 Kota Bekasi — masa depanmu, dimulai di sini.')

@section('content')

{{-- ==================== HERO ==================== --}}
<section class="landing-hero">
    <div class="container">

        <div class="landing-hero__brand">
            <span class="landing-hero__logo">
                <img src="{{ asset('images/logo.png') }}" alt="" width="398" height="490">
            </span>
            <span class="landing-hero__school">
                <span class="landing-hero__school-name">SMK MUHAMMADIYAH 01</span>
                <span class="landing-hero__school-city">KOTA BEKASI</span>
            </span>
        </div>

        <p class="landing-hero__eyebrow">Penerimaan peserta didik baru</p>

        <span class="landing-hero__badge">
            <span class="landing-hero__badge-dot" aria-hidden="true"></span>
            SPMB {{ \App\Support\Sekolah::tahunAjaran() }} &bull; DIBUKA
        </span>

        <h1 class="landing-hero__title">Masa depanmu,<br>dimulai di sini.</h1>

        <p class="landing-hero__desc">
            Temukan potensi, pilih keahlian, dan ambil langkah pertama menuju
            karier impian bersama SMK MUHAMMADIYAH 01 KOTA BEKASI.
        </p>

        <div class="landing-hero__actions">
            <a href="{{ route('daftar') }}" class="btn btn--teal">Daftar sekarang <span aria-hidden="true">&rarr;</span></a>
            <a href="{{ route('alur') }}" class="btn btn--outline-soft">Lihat alur pendaftaran</a>
        </div>

        <p class="landing-hero__features">
            Pendaftaran online <span>&bull;</span> Tes dari mana saja <span>&bull;</span> Hasil terpusat
        </p>

        <a href="#poster" class="landing-hero__scroll">Lihat poster &amp; guru <span aria-hidden="true">&darr;</span></a>

    </div>
</section>

{{-- ==================== ASESMEN ==================== --}}
<section class="asesmen-intro">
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
                @foreach ($assessments as $a)
                    <article class="asesmen-card">
                        <span class="asesmen-card__no">{{ $a['no'] }}</span>
                        <div class="asesmen-card__body">
                            <h3 class="asesmen-card__name">{{ $a['name'] }}</h3>
                            <p class="asesmen-card__desc">{{ $a['desc'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

        </div>
    </div>
</section>

{{-- ==================== INFORMASI RESMI + POSTER ==================== --}}
<section class="landing-info" id="poster">
    <div class="container">

        <div class="landing-info__head">
            <span class="landing-info__label">Informasi resmi sekolah</span>
            <h2 class="landing-info__title">Satu langkah menuju masa depanmu.</h2>
            <p class="landing-info__meta">Tahun ajaran 2027–2028 &bull; Klik poster untuk melihat informasi lebih jelas.</p>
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
                         class="poster-card__img"
                         loading="lazy" decoding="async"
                         width="660" height="934">
                    <figcaption class="poster-card__caption">
                        <span class="poster-card__tag">POSTER {{ $p['no'] }}</span>
                        <span class="poster-card__title">{{ $p['title'] }}</span>
                    </figcaption>
                    <span class="poster-card__zoom" aria-hidden="true">
                        Perbesar <span>&#8599;</span>
                    </span>
                </figure>
            @endforeach
        </div>

        <p class="landing-info__note">
            Informasi mengikuti poster resmi sekolah. Syarat dan ketentuan promo berlaku.
        </p>

        <a href="#guru" class="landing-info__scroll">Kenali guru kami <span aria-hidden="true">&darr;</span></a>

    </div>
</section>

{{-- ==================== GURU ==================== --}}
<section class="section section--white" id="guru">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Mengenal para pendidik</div>
            <h2 class="section__title">Guru yang mendampingi langkahmu.</h2>
            <p class="section__desc">Kenali para pendidik SMK MUHAMMADIYAH 01 KOTA BEKASI.</p>
        </div>

        @include('partials.guru-grid', ['teachers' => $teachers])
    </div>
</section>

{{-- ==================== PROGRAM KEAHLIAN ==================== --}}
<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Belajar sesuai passion</div>
            <h2 class="section__title">Pilih jalur keahlianmu.</h2>
        </div>

        <div class="jurusan-grid">
            @foreach ([
                ['01', 'TJKT', 'Teknik Jaringan Komputer dan Telekomunikasi', 'Pelajari jaringan komputer dan teknologi telekomunikasi.'],
                ['02', 'MPLB', 'Manajemen Perkantoran dan Layanan Bisnis', 'Kembangkan keahlian administrasi dan layanan bisnis.'],
            ] as [$no, $code, $name, $desc])
                <article class="jurusan-card">
                    <span class="jurusan-card__code">{{ $no }} / {{ $code }}</span>
                    <h3 class="jurusan-card__name">{{ $name }}</h3>
                    <p class="jurusan-card__desc">{{ $desc }}</p>
                    <a href="{{ route('program') }}" class="jurusan-card__link">Selengkapnya <span aria-hidden="true">&rarr;</span></a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== ALUR ==================== --}}
<section class="section section--white">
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
    </div>
</section>

{{-- ==================== BERKAS + BANTUAN ==================== --}}
<section class="section">
    <div class="container">
        <div class="persiapan">
            <span class="persiapan__label">Persiapkan dirimu</span>
            <h2 class="persiapan__title">Semua yang perlu kamu tahu.</h2>

            <div class="persiapan__grid">

                <div class="berkas-card">
                    <h3 class="berkas-card__title">Berkas pendaftaran</h3>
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
                    <h3 class="tanya-card__title">Ada pertanyaan?</h3>
                    <p class="tanya-card__desc">Panitia siap membantu proses pendaftaranmu.</p>
                    <p class="tanya-card__hours">Senin – Jumat, 08.00–15.00 WIB.</p>
                    <a href="{{ route('bantuan') }}" class="btn btn--teal mt-4">Hubungi panitia <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ route('bantuan') }}" class="tanya-card__faq">Informasi sekolah &amp; FAQ</a>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ==================== CTA ==================== --}}
<section class="section section--ink">
    <div class="container text-center">
        <h2 class="section__title" style="color:#fff;">Siap memulai langkahmu?</h2>
        <p class="section__desc section__head--center" style="color:rgba(255,255,255,.62);">
            Daftarkan dirimu sekarang dan mulai perjalanan menuju karier impian.
        </p>
        <div class="row-center row-wrap mt-6">
            <a href="{{ route('daftar') }}" class="btn btn--teal btn--lg">Daftar sekarang <span aria-hidden="true">&rarr;</span></a>
            <a href="{{ route('bantuan') }}" class="btn btn--outline-white btn--lg">Hubungi panitia</a>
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
        modal.hidden = true;
        img.src = '';
        document.body.style.overflow = '';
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
