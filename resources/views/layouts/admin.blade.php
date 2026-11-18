<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — @if (request()->routeIs('spmb.*')) Admin SPMB @else Admin Utama @endif</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { background: #f1f5f9; }
        .admin-wrap { display: flex; min-height: 100vh; }

        .admin-sidebar {
            width: 250px;
            background: linear-gradient(170deg, var(--green-deep) 0%, var(--green-hero-b) 100%);
            color: #fff;
            padding: var(--s5);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            padding: var(--s6);
        }

        @media (min-width: 1280px) {
            .admin-main { padding: var(--s8); }
        }

        .admin-logo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #fff;
            display: grid;
            place-items: center;
            padding: 5px;
            flex-shrink: 0;
        }

        /* Tinggi eksplisit — persentase tidak dihitung pada grid item,
           sehingga gambar meluber dan logo tampak turun.
           40px kotak - 2x5px padding = 30px. */
        .admin-logo img {
            width: auto;
            height: 30px;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        .alink {
            display: flex;
            align-items: center;
            gap: var(--s3);
            padding: 10px var(--s3);
            margin-bottom: 2px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: rgba(255, 255, 255, .55);
            transition: background .18s, color .18s;
            width: 100%;
            border: 0;
            background: 0;
            text-align: left;
            cursor: pointer;
        }

        .alink:hover { background: rgba(255, 255, 255, .08); color: #fff; }
        .alink.is-active { background: rgba(255,255,255,.16); color: #fff; font-weight: 700; }
        .alink svg { flex-shrink: 0; }

        .admin-header {
            background: #fff;
            border-radius: var(--r-lg);
            padding: var(--s4) var(--s5);
            margin-bottom: var(--s5);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--s4);
            box-shadow: var(--sh-sm);
        }

        .admin-title {
            font-size: var(--fs-xl);
            font-weight: 900;
            letter-spacing: -.02em;
            line-height: 1.2;
        }

        @media (max-width: 900px) {
            .admin-wrap { flex-direction: column; }
            .admin-sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: var(--s3) var(--s4);
            }
            .admin-sidebar nav {
                display: flex;
                gap: var(--s2);
                overflow-x: auto;
                padding-bottom: 2px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .admin-sidebar nav::-webkit-scrollbar { display: none; }
            .admin-sidebar nav .alink {
                margin-bottom: 0;
                white-space: nowrap;
                width: auto;
                flex-shrink: 0;
            }
            .admin-sidebar__logout { display: none; }
            .admin-sidebar__brand { margin-bottom: var(--s3); }
            .admin-main { padding: var(--s4); }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-wrap">

    {{-- Sidebar --}}
@php
    // Panel ditentukan dari awalan rute: 'spmb.*' = panel SPMB, sisanya = panel utama.
    $panelSpmb = request()->routeIs('spmb.*');
    $namaPanel = $panelSpmb ? 'Admin SPMB' : 'Admin Utama';
    $subPanel  = $panelSpmb ? 'Penerimaan Murid Baru' : 'SMK Muhammadiyah 01';
@endphp
    <aside class="admin-sidebar">
        <div class="admin-sidebar__brand" style="margin-bottom:var(--s6);">
            <div class="row" style="gap:var(--s3);">
                <div class="admin-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SMK Muhammadiyah 01 Kota Bekasi" width="398" height="490">
                </div>
                <div style="min-width:0;">
                    <div style="font-size:13px;font-weight:800;color:#fff;line-height:1.25;">{{ $namaPanel }}</div>
                    <div style="font-size:10.5px;color:rgba(255,255,255,.45);line-height:1.3;">{{ $subPanel }}</div>
                </div>
            </div>
        </div>

        <nav aria-label="Menu {{ $namaPanel }}">
            @if ($panelSpmb)
                {{-- ================= Panel SPMB ================= --}}
                <a href="{{ route('spmb.dashboard') }}" class="alink {{ request()->routeIs('spmb.dashboard') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Dashboard SPMB
                </a>
                <a href="{{ route('spmb.pendaftar.index') }}" class="alink {{ request()->routeIs('spmb.pendaftar*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    Data Pendaftar
                </a>
                <a href="{{ route('spmb.verifikasi') }}" class="alink {{ request()->routeIs('spmb.verifikasi*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Verifikasi
                </a>
                <a href="{{ route('spmb.hasil.index') }}" class="alink {{ request()->routeIs('spmb.hasil*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                    Pengumuman Hasil
                </a>
                <a href="{{ route('spmb.gelombang') }}" class="alink {{ request()->routeIs('spmb.gelombang*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 11h18"/></svg>
                    Jadwal Gelombang
                </a>
                <a href="{{ route('spmb.bank-soal.index') }}" class="alink {{ request()->routeIs('spmb.bank-soal*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5V6a2 2 0 0 1 2-2h9l5 5v10.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 19.5Z"/><path d="M8 9h6M8 13h8M8 17h4"/></svg>
                    Bank Soal
                </a>
                <a href="{{ route('spmb.laporan') }}" class="alink {{ request()->routeIs('spmb.laporan*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Laporan
                </a>
            @else
                {{-- ================= Panel Utama ================= --}}
                <a href="{{ route('admin.dashboard') }}" class="alink {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.artikel.index') }}" class="alink {{ request()->routeIs('admin.artikel*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5V6a2 2 0 0 1 2-2h11.5L20 6.5V18a1.5 1.5 0 0 1-1.5 1.5H5.5A1.5 1.5 0 0 1 4 18Z"/><path d="M8 8h6M8 12h8M8 16h5"/></svg>
                    Artikel
                </a>
                <a href="{{ route('admin.pengumuman.index') }}" class="alink {{ request()->routeIs('admin.pengumuman*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    Pengumuman
                </a>
                <a href="{{ route('admin.bkk.index') }}" class="alink {{ request()->routeIs('admin.bkk*') ? 'is-active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
                    Lowongan BKK
                </a>
            @endif

            {{-- Pintasan menuju panel lain --}}
            <div style="margin:var(--s5) 0 var(--s3);padding-top:var(--s4);border-top:1px solid rgba(255,255,255,.12);">
                <div style="font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.35);padding:0 var(--s3);">
                    Panel lain
                </div>
            </div>
            @if ($panelSpmb)
                <a href="{{ route('admin.dashboard') }}" class="alink">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                    Admin Utama
                </a>
            @else
                <a href="{{ route('spmb.dashboard') }}" class="alink">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2 3 7l9 5 9-5-9-5Z"/><path d="M3 12l9 5 9-5M3 17l9 5 9-5"/></svg>
                    Admin SPMB
                </a>
            @endif
        </nav>

        <div class="admin-sidebar__logout" style="margin-top:auto;padding-top:var(--s8);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="alink">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten utama --}}
    <div class="admin-main">
        <div class="admin-header">
            <div style="min-width:0;">
                <h1 class="admin-title">@yield('page_title', 'Dashboard')</h1>
                <p class="text-xs text-muted mt-1">@yield('page_subtitle')</p>
            </div>
            <span class="text-sm text-muted" style="white-space:nowrap;">{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>

        @if (session('success'))
            <div class="alert alert--success">{{ session('success') }}</div>
        @endif
        @if (session('sukses'))
            <div class="alert alert--success">{{ session('sukses') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert--danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>
@stack('scripts')
</body>
</html>
