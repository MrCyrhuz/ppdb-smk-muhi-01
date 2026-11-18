<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#046a38">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul }} — SPMB SMK Muhammadiyah 01 Kota Bekasi</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="auth-shell">

        {{-- Sisi kiri (desktop) / atas (mobile) --}}
        <div class="auth-top">
            <div class="auth-top__logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMK Muhammadiyah 01 Kota Bekasi" width="398" height="490">
            </div>
            <h1 class="auth-top__title">
                SPMB {{ \App\Support\Sekolah::tahunAjaran() }}
            </h1>
            <p class="auth-top__sub">
                SMK Muhammadiyah 01<br>Kota Bekasi
            </p>
        </div>

        {{-- Sisi kanan / bawah --}}
        <div class="auth-body">

            <h2 style="font-size:var(--fs-2xl);font-weight:900;letter-spacing:-.025em;line-height:1.15;margin-bottom:var(--s2);">
                Masuk ke Akun
            </h2>
            <p class="text-sm text-muted mb-6">
                Gunakan email dan password yang terdaftar.
                Panitia SPMB dan peserta memakai halaman ini.
            </p>

            @if ($errors->any())
                <div class="alert alert--danger">{{ $errors->first() }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert--danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ $aksi }}">
                @csrf

                <div class="field">
                    <label class="field__label" for="email">Email</label>
                    <input class="input" type="email" id="email" name="email"
                           value="{{ old('email') }}" required autofocus
                           autocomplete="email" placeholder="nama@email.com">
                </div>

                <div class="field">
                    <label class="field__label" for="password">Password</label>
                    <input class="input" type="password" id="password" name="password"
                           required autocomplete="current-password" placeholder="••••••••">
                </div>

                <div class="row-between mb-6">
                    <label class="row text-sm text-muted" style="gap:var(--s2);cursor:pointer;">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="#" class="text-sm text-green font-bold">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn--primary btn--block btn--lg">
                    Masuk
                </button>
            </form>

            @if ($daftar ?? false)
                <p class="text-sm text-muted text-center mt-6">
                    Belum punya akun?
                    <a href="{{ route('daftar') }}" class="text-green font-bold">Daftar di sini</a>
                </p>

                <div class="login-hint mt-4">
                    <strong>Untuk peserta SPMB:</strong> gunakan email dan kata sandi
                    yang kamu buat saat mengisi formulir pendaftaran.
                </div>
            @endif

            <p class="text-center mt-6">
                <a href="{{ route('home') }}" class="text-xs text-muted">&larr; Kembali ke beranda</a>
            </p>
        </div>

    </div>
</div>
</body>
</html>
