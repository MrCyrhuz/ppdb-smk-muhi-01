<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMK MUHI 01 Bekasi') — {{ \App\Support\Sekolah::NAMA_PENDEK }}</title>
    <meta name="description" content="@yield('description', \App\Support\Sekolah::TAGLINE)">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ \App\Support\Sekolah::NAMA }}">
    <meta property="og:title" content="@yield('title', 'SMK MUHI 01 Bekasi')">
    <meta property="og:description" content="@yield('description', \App\Support\Sekolah::TAGLINE)">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

{{-- ================= HEADER ================= --}}
<header class="site-header">
    <div class="container site-header__inner">

        <a href="{{ route('home') }}" class="brand" aria-label="Beranda {{ \App\Support\Sekolah::NAMA }}">
            <span class="brand__mark">
                <img src="{{ asset('images/logo.png') }}" alt="" width="398" height="490">
            </span>
            <span class="brand__text">
                <span class="brand__name">SMK MUHAMMADIYAH 01</span>
                <span class="brand__sub">Kota Bekasi</span>
            </span>
        </a>

        <nav class="nav-desktop" aria-label="Navigasi utama">
            @foreach (\App\Support\Sekolah::nav() as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-desktop__link {{ request()->routeIs($item['route']) || request()->routeIs(explode('.', $item['route'])[0] . '.*') ? 'is-active' : '' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ \App\Support\Sekolah::cbt() }}" target="_blank" rel="noopener" class="nav-desktop__link nav-desktop__link--cbt">
                CBT <span aria-hidden="true">&#8599;</span>
            </a>
        </nav>

        <div class="header-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn--primary btn--sm">Dashboard</a>
            @else
                <a href="{{ route('spmb') }}" class="btn btn--teal btn--sm">SPMB {{ \App\Support\Sekolah::tahunAjaran() }}</a>
            @endauth
        </div>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navMobile">
            <span></span><span></span><span></span>
        </button>

    </div>

    {{-- Menu mobile --}}
    <nav class="nav-mobile" id="navMobile" hidden aria-label="Navigasi mobile">
        <div class="container">
            @foreach (\App\Support\Sekolah::nav() as $item)
                <a href="{{ route($item['route']) }}" class="nav-mobile__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ \App\Support\Sekolah::cbt() }}" target="_blank" rel="noopener" class="nav-mobile__link nav-mobile__link--cbt">
                CBT Online <span aria-hidden="true">&#8599;</span>
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn--primary btn--block mt-4">Dashboard</a>
            @else
                <a href="{{ route('spmb') }}" class="btn btn--teal btn--block mt-4">SPMB {{ \App\Support\Sekolah::tahunAjaran() }}</a>
            @endauth
        </div>
    </nav>
</header>

    @if (session('success') || session('error') || $errors->any())
        <div class="container" style="padding-top:var(--s4);">
            @if (session('success'))
                <div class="alert alert--success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert--danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--danger">
                    <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki.</strong>
                    <ul style="margin-top:6px;padding-left:16px;list-style:disc;">
                        @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif



<main id="konten-utama">@yield('content')</main>

{{-- ================= CALL CENTER ================= --}}
<section class="callcenter">
    <div class="container">
        <div class="callcenter__grid">
            <div>
                <span class="callcenter__label">Call Center</span>
                <h2 class="callcenter__title">Butuh informasi?</h2>
                <p class="callcenter__desc">
                    Hubungi narahubung resmi {{ \App\Support\Sekolah::NAMA_PENDEK }} pada jam kerja
                    Senin–Jumat, 08.00–15.00 WIB.
                </p>
            </div>

            <div class="callcenter__cards">
                @foreach (\App\Support\Sekolah::contacts() as $c)
                    <a href="https://wa.me/62{{ ltrim(preg_replace('/^0/', '', $c['phone']), '0') }}"
                       target="_blank" rel="noopener" class="callcenter__card">
                        <span class="callcenter__card-icon" aria-hidden="true">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path d="M21.5 16.9v2.9a2 2 0 0 1-2.2 2 19.6 19.6 0 0 1-8.5-3 19.3 19.3 0 0 1-6-6 19.6 19.6 0 0 1-3-8.6 2 2 0 0 1 2-2.2h2.9a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1l-1.2 1.2a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>
                            </svg>
                        </span>
                        <span class="callcenter__card-body">
                            <span class="callcenter__card-name">{{ $c['name'] }}</span>
                            <span class="callcenter__card-role">{{ $c['role'] }}</span>
                            <span class="callcenter__card-phone">{{ $c['label'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ================= FOOTER ================= --}}
<footer class="site-footer">
    <div class="container">

        <div class="site-footer__grid">

            <div class="site-footer__col">
                <div class="site-footer__brand">
                    <span class="site-footer__logo">
                        <img src="{{ asset('images/logo.png') }}" alt="" width="398" height="490">
                    </span>
                    <span>
                        <span class="site-footer__name">SMK MUHAMMADIYAH 01 KOTA BEKASI</span>
                        <span class="site-footer__tagline">Terampil, berkarakter, siap bekerja.</span>
                    </span>
                </div>
                <p class="site-footer__about">{{ \App\Support\Sekolah::TENTANG }}</p>

                <div class="socials">
                    @foreach (\App\Support\Sekolah::socials() as $s)
                        <a href="{{ $s['url'] }}" target="_blank" rel="noopener"
                           class="socials__item" aria-label="{{ $s['name'] }}" title="{{ $s['name'] }}">
                            @include('partials.icon', ['name' => $s['icon']])
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="site-footer__col">
                <h3 class="site-footer__heading">Tautan cepat</h3>
                <ul class="site-footer__links">
                    @foreach (\App\Support\Sekolah::nav() as $item)
                        <li><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
                    @endforeach
                    <li><a href="{{ \App\Support\Sekolah::cbt() }}" target="_blank" rel="noopener">CBT Online &#8599;</a></li>
                </ul>
            </div>

            <div class="site-footer__col">
                <h3 class="site-footer__heading">Kontak</h3>
                <ul class="site-footer__contact">
                    <li>Jl. Bhakti I No.2, Teluk Pucung,<br>Bekasi Utara, Kota Bekasi 17144</li>
                    @foreach (\App\Support\Sekolah::contacts() as $c)
                        <li>
                            <a href="https://wa.me/62{{ ltrim(preg_replace('/^0/', '', $c['phone']), '0') }}" target="_blank" rel="noopener">
                                {{ $c['name'] }} — {{ $c['label'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>Senin–Jumat, 08.00–15.00 WIB</li>
                </ul>
            </div>

        </div>

        <div class="site-footer__bottom">
            <span>&copy; {{ date('Y') }} SMK Muhammadiyah 01 Kota Bekasi.</span>
            <span class="site-footer__legal">
                <a href="{{ route('informasi') }}">Informasi</a>
                <a href="{{ route('bantuan') }}">Bantuan</a>
                <a href="{{ route('login') }}">Masuk peserta</a>
            </span>
        </div>

    </div>
</footer>

@stack('scripts')
<script>
(function () {
    /* ---- Menu mobile ---- */
    var t = document.getElementById('navToggle');
    var m = document.getElementById('navMobile');
    if (t && m) {
        t.addEventListener('click', function () {
            var open = m.hidden;
            m.hidden = !open;
            t.setAttribute('aria-expanded', open ? 'true' : 'false');
            t.classList.toggle('is-open', open);
            t.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
        });
    }

})();
</script>
</body>
</html>
