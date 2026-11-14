@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan pendaftaran tahun ajaran ' . $tahun)

@section('content')

{{-- Kartu statistik --}}
<div class="stat-grid">
    <div class="stat">
        <span class="stat__label">Total Pendaftar</span>
        <span class="stat__value">{{ number_format($stat['total'], 0, ',', '.') }}</span>
        <span class="stat__sub">{{ $stat['hari_ini'] }} mendaftar hari ini</span>
    </div>
    <div class="stat">
        <span class="stat__label">Menunggu Verifikasi</span>
        <span class="stat__value" style="color:var(--warning);">{{ number_format($stat['menunggu'], 0, ',', '.') }}</span>
        <span class="stat__sub">perlu ditinjau</span>
    </div>
    <div class="stat">
        <span class="stat__label">Terverifikasi</span>
        <span class="stat__value" style="color:var(--success);">{{ number_format($stat['terverifikasi'], 0, ',', '.') }}</span>
        <span class="stat__sub">berkas lengkap</span>
    </div>
    <div class="stat">
        <span class="stat__label">Ditolak</span>
        <span class="stat__value" style="color:var(--danger);">{{ number_format($stat['ditolak'], 0, ',', '.') }}</span>
        <span class="stat__sub">berkas tidak sesuai</span>
    </div>
</div>

{{-- Sebaran jurusan --}}
@if ($stat['total'] > 0)
<div class="card" style="margin-bottom:var(--s6);">
    <h2 class="card__title">Sebaran jurusan</h2>
    @php
        $tot = max($stat['total'], 1);
        $bars = [
            ['TJKT', $stat['tjkt'], 'teal'],
            ['MPLB', $stat['manajemen'], 'green'],
        ];
    @endphp
    <div class="bar-chart">
        @foreach ($bars as [$label, $n, $tone])
            <div class="bar-row">
                <span class="bar-row__label">{{ $label }}</span>
                <span class="bar-row__track">
                    <span class="bar-row__fill bar-row__fill--{{ $tone }}"
                          style="width: {{ round($n / $tot * 100) }}%;"></span>
                </span>
                <span class="bar-row__value">{{ $n }} <span class="text-muted">({{ round($n / $tot * 100) }}%)</span></span>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Pendaftar terbaru --}}
<div class="row-between" style="margin-bottom:var(--s4);">
    <h2 class="card__title" style="margin:0;">Pendaftar terbaru</h2>
    <a href="{{ route('admin.pendaftar.index') }}" class="btn btn--ghost btn--sm">Lihat semua</a>
</div>

@if ($terbaru->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada pendaftar</h2>
        <p class="card__desc mt-2">
            Data akan muncul di sini setelah calon peserta mengisi formulir pendaftaran di
            <code>/daftar</code>.
        </p>
        <a href="{{ route('daftar') }}" target="_blank" rel="noopener" class="btn btn--primary mt-6">
            Buka formulir pendaftaran
        </a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Jurusan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($terbaru as $p)
                    <tr>
                        <td><code class="adm-nomor">{{ $p->nomor }}</code></td>
                        <td style="font-weight:600;">{{ $p->nama }}</td>
                        <td class="text-muted" style="font-family:ui-monospace,monospace;">{{ $p->nisn }}</td>
                        <td><span class="adm-cat adm-cat--teal">{{ $p->jurusan_label }}</span></td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $p->created_at?->format('d/m/Y') }}</td>
                        <td><span class="badge badge--{{ $p->status_tone }}">{{ $p->status_label }}</span></td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.pendaftar.show', $p) }}" class="adm-link">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- Pintasan --}}
<div class="stat-grid mt-6">
    <a href="{{ route('admin.artikel.index') }}" class="stat stat--link">
        <span class="stat__label">Artikel</span>
        <span class="stat__value">{{ $stat['artikel'] }}</span>
        <span class="stat__sub">kelola artikel →</span>
    </a>
    <a href="{{ route('admin.pengumuman.index') }}" class="stat stat--link">
        <span class="stat__label">Pengumuman</span>
        <span class="stat__value">{{ $stat['pengumuman'] }}</span>
        <span class="stat__sub">kelola pengumuman →</span>
    </a>
</div>

@endsection
