@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_title', 'Laporan PPDB')
@section('page_subtitle', 'Rekap data pendaftaran ' . $tahun)

@section('content')

<div class="adm-bar">
    <p class="text-sm text-muted">
        Total <strong>{{ number_format($total, 0, ',', '.') }}</strong> pendaftar
        pada tahun ajaran {{ $tahun }}.
    </p>
    <a href="{{ route('admin.laporan.ekspor', ['tahun' => $tahun]) }}" class="btn btn--primary">
        Ekspor CSV
    </a>
</div>

@if ($total === 0)
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada data</h2>
        <p class="card__desc mt-2">Laporan akan terisi setelah ada pendaftar.</p>
    </div>
@else

<div class="rekap-grid">

    {{-- Status --}}
    <div class="card">
        <h2 class="card__title">Status verifikasi</h2>
        <div class="bar-chart">
            @foreach ($status as $s)
                <div class="bar-row">
                    <span class="bar-row__label">{{ $s['label'] }}</span>
                    <span class="bar-row__track">
                        <span class="bar-row__fill bar-row__fill--{{ $s['tone'] }}"
                              style="width: {{ $total ? round($s['n'] / $total * 100) : 0 }}%;"></span>
                    </span>
                    <span class="bar-row__value">{{ $s['n'] }} <span class="text-muted">({{ $total ? round($s['n'] / $total * 100) : 0 }}%)</span></span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Jurusan --}}
    <div class="card">
        <h2 class="card__title">Pilihan jurusan</h2>
        <div class="bar-chart">
            @foreach ($jurusan as $j)
                <div class="bar-row">
                    <span class="bar-row__label">{{ $j['label'] }}</span>
                    <span class="bar-row__track">
                        <span class="bar-row__fill bar-row__fill--teal"
                              style="width: {{ $total ? round($j['n'] / $total * 100) : 0 }}%;"></span>
                    </span>
                    <span class="bar-row__value">{{ $j['n'] }} <span class="text-muted">({{ $total ? round($j['n'] / $total * 100) : 0 }}%)</span></span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Jalur --}}
    <div class="card">
        <h2 class="card__title">Jalur pendaftaran</h2>
        <div class="bar-chart">
            @foreach ($jalur as $j)
                <div class="bar-row">
                    <span class="bar-row__label">{{ $j['label'] }}</span>
                    <span class="bar-row__track">
                        <span class="bar-row__fill bar-row__fill--green"
                              style="width: {{ $total ? round($j['n'] / $total * 100) : 0 }}%;"></span>
                    </span>
                    <span class="bar-row__value">{{ $j['n'] }} <span class="text-muted">({{ $total ? round($j['n'] / $total * 100) : 0 }}%)</span></span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Jenis kelamin --}}
    <div class="card">
        <h2 class="card__title">Jenis kelamin</h2>
        <div class="bar-chart">
            @foreach ($gender as $g)
                <div class="bar-row">
                    <span class="bar-row__label">{{ $g['label'] }}</span>
                    <span class="bar-row__track">
                        <span class="bar-row__fill bar-row__fill--teal"
                              style="width: {{ $total ? round($g['n'] / $total * 100) : 0 }}%;"></span>
                    </span>
                    <span class="bar-row__value">{{ $g['n'] }} <span class="text-muted">({{ $total ? round($g['n'] / $total * 100) : 0 }}%)</span></span>
                </div>
            @endforeach
        </div>
    </div>

</div>

{{-- Sekolah asal --}}
<div class="card" style="margin-bottom:var(--s5);">
    <h2 class="card__title">Sekolah asal terbanyak</h2>
    <div class="table-wrap" style="box-shadow:none;border:0;">
        <table class="table">
            <thead><tr><th>Sekolah</th><th style="text-align:right;">Jumlah</th></tr></thead>
            <tbody>
                @foreach ($sekolah as $s)
                    <tr>
                        <td>{{ $s->sekolah_asal }}</td>
                        <td style="text-align:right;font-weight:700;">{{ $s->n }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- 10 terbaru --}}
<div class="card">
    <h2 class="card__title">10 pendaftar terbaru</h2>
    <div class="table-wrap" style="box-shadow:none;border:0;">
        <table class="table">
            <thead>
                <tr><th>Nomor</th><th>Nama</th><th>Jurusan</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach ($terbaru as $p)
                    <tr>
                        <td><code class="adm-nomor">{{ $p->nomor }}</code></td>
                        <td>
                            <a href="{{ route('admin.pendaftar.show', $p) }}" class="adm-link">{{ $p->nama }}</a>
                        </td>
                        <td><span class="adm-cat adm-cat--teal">{{ $p->jurusan_label }}</span></td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $p->created_at?->format('d/m/Y') }}</td>
                        <td><span class="badge badge--{{ $p->status_tone }}">{{ $p->status_label }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endif

@endsection
