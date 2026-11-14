@extends('layouts.admin')

@section('title', 'Data Pendaftar')
@section('page_title', 'Data Pendaftar')
@section('page_subtitle', 'Peserta PPDB ' . \App\Support\Sekolah::TAHUN_AJARAN)

@section('content')

{{-- Statistik --}}
<div class="stat-grid">
    <div class="stat">
        <span class="stat__label">Total</span>
        <span class="stat__value">{{ number_format($stat['total'], 0, ',', '.') }}</span>
        <span class="stat__sub">pendaftar</span>
    </div>
    <div class="stat">
        <span class="stat__label">Menunggu</span>
        <span class="stat__value">{{ number_format($stat['menunggu'], 0, ',', '.') }}</span>
        <span class="stat__sub">belum diverifikasi</span>
    </div>
    <div class="stat">
        <span class="stat__label">Terverifikasi</span>
        <span class="stat__value">{{ number_format($stat['terverifikasi'], 0, ',', '.') }}</span>
        <span class="stat__sub">diterima</span>
    </div>
    <div class="stat">
        <span class="stat__label">Ditolak</span>
        <span class="stat__value">{{ number_format($stat['ditolak'], 0, ',', '.') }}</span>
        <span class="stat__sub">tidak lolos</span>
    </div>
</div>

{{-- Filter --}}
<form method="GET" action="{{ route('admin.pendaftar.index') }}" class="adm-bar">
    <div class="adm-bar__filters">
        <input class="input" type="search" name="q" value="{{ $q }}"
               placeholder="Cari nama, NISN, nomor…" style="min-width:210px;">

        <select class="select" name="status" style="min-width:130px;">
            <option value="">Semua status</option>
            @foreach ($opsiStatus as $val => $label)
                <option value="{{ $val }}" @selected($status === $val)>{{ $label }}</option>
            @endforeach
        </select>

        <select class="select" name="jurusan" style="min-width:120px;">
            <option value="">Semua jurusan</option>
            @foreach ($opsiJurusan as $val => $label)
                <option value="{{ $val }}" @selected($jurusan === $val)>{{ $label }}</option>
            @endforeach
        </select>

        <select class="select" name="jalur" style="min-width:130px;">
            <option value="">Semua jalur</option>
            @foreach ($opsiJalur as $val => $label)
                <option value="{{ $val }}" @selected($jalur === $val)>{{ $label }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn--primary btn--sm">Filter</button>
        @if ($q !== '' || $status || $jurusan || $jalur)
            <a href="{{ route('admin.pendaftar.index') }}" class="btn btn--ghost btn--sm">Reset</a>
        @endif
    </div>
</form>

@if ($pendaftars->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">
            @if ($q !== '' || $status || $jurusan || $jalur)
                Tidak ada pendaftar yang cocok
            @else
                Belum ada pendaftar
            @endif
        </h2>
        <p class="card__desc mt-2">
            @if ($q !== '' || $status || $jurusan || $jalur)
                Coba ubah kata kunci atau hapus filter.
            @else
                Data akan muncul di sini setelah calon peserta mengisi formulir pendaftaran.
            @endif
        </p>
        @if ($q !== '' || $status || $jurusan || $jalur)
            <a href="{{ route('admin.pendaftar.index') }}" class="btn btn--primary mt-6">Hapus filter</a>
        @endif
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
                    <th>Jalur</th>
                    <th>Status</th>
                    <th>Daftar</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendaftars as $p)
                    <tr>
                        <td><code class="adm-nomor">{{ $p->nomor }}</code></td>
                        <td>
                            <div class="adm-title">{{ $p->nama }}</div>
                            <div class="adm-slug">{{ $p->email }}</div>
                        </td>
                        <td class="text-muted" style="font-family:ui-monospace,monospace;">{{ $p->nisn }}</td>
                        <td><span class="adm-cat adm-cat--teal">{{ $p->jurusan_label }}</span></td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $p->jalur_label }}</td>
                        <td>
                            <span class="badge badge--{{ $p->status_tone }}">{{ $p->status_label }}</span>
                        </td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $p->created_at?->format('d/m/Y') }}</td>
                        <td style="text-align:right;">
                            <div class="adm-actions">
                                <a href="{{ route('admin.pendaftar.show', $p) }}" class="adm-link">Detail</a>
                                <form method="POST" action="{{ route('admin.pendaftar.destroy', $p) }}"
                                      onsubmit="return confirm('Hapus data pendaftar {{ $p->nama }}? Berkasnya juga ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-link adm-link--danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="adm-pager">
        <span class="text-sm text-muted">
            Menampilkan {{ $pendaftars->firstItem() }}–{{ $pendaftars->lastItem() }}
            dari {{ $pendaftars->total() }} pendaftar
        </span>
        <div class="adm-pager__links">
            @if ($pendaftars->onFirstPage())
                <span class="btn btn--ghost btn--sm">Sebelumnya</span>
            @else
                <a href="{{ $pendaftars->previousPageUrl() }}" class="btn btn--ghost btn--sm">Sebelumnya</a>
            @endif
            @if ($pendaftars->hasMorePages())
                <a href="{{ $pendaftars->nextPageUrl() }}" class="btn btn--primary btn--sm">Berikutnya</a>
            @else
                <span class="btn btn--ghost btn--sm">Berikutnya</span>
            @endif
        </div>
    </div>
@endif

@endsection
