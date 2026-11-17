@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan isi situs sekolah')

@section('content')

{{-- Kartu statistik --}}
<div class="stat-grid">
    <div class="stat">
        <span class="stat__label">Artikel (Kegiatan)</span>
        <span class="stat__value">{{ number_format($stat['artikel'], 0, ',', '.') }}</span>
        <span class="stat__sub">{{ $stat['artikel_baru'] }} baru dalam 30 hari</span>
    </div>
    <div class="stat">
        <span class="stat__label">Pengumuman</span>
        <span class="stat__value">{{ number_format($stat['pengumuman'], 0, ',', '.') }}</span>
        <span class="stat__sub">tampil di halaman publik</span>
    </div>
    <div class="stat">
        <span class="stat__label">Lowongan BKK</span>
        <span class="stat__value">{{ number_format($stat['bkk'], 0, ',', '.') }}</span>
        <span class="stat__sub">bursa kerja khusus</span>
    </div>
</div>

<div class="card" style="margin-bottom:var(--s6);">
    <h2 class="card__title">Tentang panel ini</h2>
    <p class="card__desc mt-2">
        Panel ini mengurus <strong>isi situs sekolah</strong>: artikel kegiatan, pengumuman, dan
        lowongan BKK. Data pendaftaran murid baru ada di panel terpisah, yaitu
        <strong>Admin SPMB</strong>.
    </p>
    <a href="{{ route('spmb.dashboard') }}" class="btn btn--ghost btn--sm mt-4">
        Buka Admin SPMB &rarr;
    </a>
</div>

{{-- Artikel terbaru --}}
<div class="row-between" style="margin-bottom:var(--s4);">
    <h2 class="card__title" style="margin:0;">Artikel terbaru</h2>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn--ghost btn--sm">Kelola artikel</a>
</div>

@if ($artikel_terbaru->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada artikel</h2>
        <p class="card__desc mt-2">Kegiatan sekolah yang Anda tulis akan muncul di sini.</p>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn--primary mt-6">Tulis artikel</a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($artikel_terbaru as $a)
                    <tr>
                        <td style="font-weight:600;">{{ $a->judul ?? $a->title ?? '(tanpa judul)' }}</td>
                        <td class="text-muted" style="white-space:nowrap;">
                            {{ $a->created_at?->format('d/m/Y') }}
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.artikel.edit', $a) }}" class="adm-link">Ubah</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- Pengumuman terbaru --}}
<div class="row-between" style="margin-bottom:var(--s4);margin-top:var(--s6);">
    <h2 class="card__title" style="margin:0;">Pengumuman terbaru</h2>
    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn--ghost btn--sm">Kelola pengumuman</a>
</div>

@if ($pengumuman_terbaru->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada pengumuman</h2>
        <p class="card__desc mt-2">Pengumuman untuk calon murid akan muncul di sini.</p>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn btn--primary mt-6">Buat pengumuman</a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengumuman_terbaru as $p)
                    <tr>
                        <td style="font-weight:600;">{{ $p->judul ?? $p->title ?? '(tanpa judul)' }}</td>
                        <td class="text-muted" style="white-space:nowrap;">
                            {{ $p->created_at?->format('d/m/Y') }}
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.pengumuman.edit', $p) }}" class="adm-link">Ubah</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
