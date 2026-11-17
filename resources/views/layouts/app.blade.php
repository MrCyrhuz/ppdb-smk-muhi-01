<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#000000">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', 'SPMB SMK Muhammadiyah 01 Kota Bekasi — Tahun Ajaran ' . \App\Support\Sekolah::tahunAjaran() . '.')">
    <title>@yield('title', 'Beranda') — SPMB SMK Muhammadiyah 01 Kota Bekasi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

    {{-- ================= HEADER ================= --}}
    <header class="site-header">
        <div class="container site-header__inner">

            <a href="{{ route('home') }}" class="brand" aria-label="Beranda SPMB">
                <span class="brand__mark">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo SMK Muhammadiyah 01 Kota Bekasi"
                         width="398" height="490">
                </span>
                <span class="brand__text">
                    <span class="brand__name">SMK MUHAMMADIYAH 01</span>
                    <span class="brand__sub">Kota Bekasi</span>
                </span>
            </a>

            <nav class="nav-desktop" aria-label="Navigasi utama">
                <a href="{{ route('home') }}"    class="nav-desktop__link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ route('program') }}" class="nav-desktop__link {{ request()->routeIs('program') ? 'is-active' : '' }}">Program keahlian</a>
                <a href="{{ route('alur') }}"    class="nav-desktop__link {{ request()->routeIs('alur') ? 'is-active' : '' }}">Alur pendaftaran</a>
                <a href="{{ route('bantuan') }}" class="nav-desktop__link {{ request()->routeIs('bantuan') ? 'is-active' : '' }}">Bantuan</a>
            </nav>

            <div class="header-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn--primary btn--sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--outline-white btn--sm">Masuk peserta</a>
                @endauth
            </div>

        </div>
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



    <main class="main-content">@yield('content')</main>

    {{-- ================= BOTTOM NAV (mobile) ================= --}}
    <nav class="bottom-nav" aria-label="Navigasi bawah">
        <a href="{{ route('home') }}" class="bnav__item {{ request()->routeIs('home') ? 'is-active' : '' }}">
            <svg class="bnav__icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 9.6 12 3l9 6.6V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.6Z"/><path d="M9 21v-8h6v8"/>
            </svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('program') }}" class="bnav__item {{ request()->routeIs('program') ? 'is-active' : '' }}">
            <svg class="bnav__icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2 7l10-4 10 4-10 4L2 7Z"/><path d="M6 9.5V15c0 1.7 2.7 3 6 3s6-1.3 6-3V9.5"/>
            </svg>
            <span>Jurusan</span>
        </a>
        <a href="{{ route('alur') }}" class="bnav__item {{ request()->routeIs('alur') ? 'is-active' : '' }}">
            <svg class="bnav__icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 6h6M4 12h10M4 18h14"/><circle cx="18" cy="6" r="2"/><circle cx="20" cy="12" r="2"/>
            </svg>
            <span>Alur</span>
        </a>
        <a href="{{ route('bantuan') }}" class="bnav__item {{ request()->routeIs('bantuan') ? 'is-active' : '' }}">
            <svg class="bnav__icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9.2"/><path d="M9.6 9.2a2.5 2.5 0 0 1 4.8 1c0 1.7-2.4 2.1-2.4 3.6"/><path d="M12 17.6v.5"/>
            </svg>
            <span>Bantuan</span>
        </a>
        <a href="{{ route('login') }}" class="bnav__item {{ request()->routeIs('login') ? 'is-active' : '' }}">
            <svg class="bnav__icon" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="8" r="4"/><path d="M4 21v-1a7 7 0 0 1 7-7h2a7 7 0 0 1 7 7v1"/>
            </svg>
            <span>Masuk</span>
        </a>
    </nav>

    {{-- ================= FOOTER ================= --}}
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__top">
                <div class="site-footer__brand">
                    <span class="site-footer__logo">
                        <img src="{{ asset('images/logo.png') }}" alt="" width="398" height="490">
                    </span>
                    <div>
                        <div class="site-footer__name">SMK MUHAMMADIYAH 01 KOTA BEKASI</div>
                        <div class="site-footer__tagline">Terampil, berkarakter, siap bekerja.</div>
                    </div>
                </div>
                <nav class="site-footer__nav" aria-label="Navigasi footer">
                    <a href="#">Privasi data</a>
                    <a href="{{ route('alur') }}">Panduan peserta</a>
                    <a href="{{ route('bantuan') }}">Bantuan</a>
                </nav>
            </div>
            <div class="site-footer__bottom">
                <span>&copy; SMK MUHAMMADIYAH 01 KOTA BEKASI.</span>
                <a href="{{ route('login') }}" class="site-footer__demo">Demo panel panitia &rarr;</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
