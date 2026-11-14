@extends('layouts.admin')

@section('title', 'Pengumuman Hasil')
@section('page_title', 'Pengumuman Hasil Seleksi')
@section('page_subtitle', 'PPDB ' . $tahun)

@section('content')

{{-- Ringkasan --}}
<div class="stat-grid">
    <div class="stat">
        <span class="stat__label">Total pendaftar</span>
        <span class="stat__value">{{ $ringkas['total'] }}</span>
    </div>
    <div class="stat">
        <span class="stat__label">Sudah diumumkan</span>
        <span class="stat__value">{{ $ringkas['diumumkan'] }}</span>
    </div>
    <div class="stat">
        <span class="stat__label">Diterima</span>
        <span class="stat__value stat__value--ok">{{ $ringkas['lulus'] }}</span>
    </div>
    <div class="stat">
        <span class="stat__label">Cadangan</span>
        <span class="stat__value">{{ $ringkas['cadangan'] }}</span>
    </div>
    <div class="stat">
        <span class="stat__label">Tidak diterima</span>
        <span class="stat__value">{{ $ringkas['tidak_lulus'] }}</span>
    </div>
</div>

{{-- Aksi massal --}}
<div class="adm-bar">
    <div class="adm-bar__left">
        <span class="adm-bar__count">
            {{ $ringkas['diumumkan'] }} dari {{ $ringkas['total'] }} sudah diumumkan
        </span>
    </div>
    <div class="adm-bar__right">
        <form method="POST" action="{{ route('admin.hasil.umumkan-semua') }}"
              onsubmit="return confirm('Umumkan semua hasil yang sudah diputuskan? Peserta akan langsung bisa melihatnya.')">
            @csrf
            <button type="submit" class="btn btn--teal btn--sm">Umumkan semua</button>
        </form>

        @if ($ringkas['diumumkan'] > 0)
            <form method="POST" action="{{ route('admin.hasil.tarik-semua') }}"
                  onsubmit="return confirm('Tarik kembali semua pengumuman? Peserta tidak akan melihat hasilnya lagi.')">
                @csrf
                <button type="submit" class="btn btn--danger-ghost btn--sm">Tarik semua</button>
            </form>
        @endif
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="adm-filter">
    <input type="search" name="q" value="{{ $q }}" class="adm-filter__search"
           placeholder="Cari nama, nomor pendaftaran, atau NISN…">

    <select name="status" class="adm-filter__select">
        <option value="semua" @selected($status === 'semua')>Semua</option>
        <option value="belum" @selected($status === 'belum')>Belum diumumkan</option>
        <option value="sudah" @selected($status === 'sudah')>Sudah diumumkan</option>
    </select>

    <button type="submit" class="btn btn--outline-soft btn--sm">Terapkan</button>
    @if ($q !== '' || $status !== 'semua')
        <a href="{{ route('admin.hasil.index') }}" class="btn btn--ghost btn--sm">Reset</a>
    @endif
</form>

@if ($pendaftars->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s9);">
        <h2 class="card__title">Belum ada pendaftar</h2>
        <p class="card__desc mt-2">Hasil seleksi dapat diputuskan setelah ada pendaftar.</p>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Pendaftar</th>
                    <th>Jurusan</th>
                    <th style="width:110px;">Nilai</th>
                    <th style="width:140px;">Keputusan</th>
                    <th style="width:150px;">Pengumuman</th>
                    <th style="width:110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pendaftars as $p)
                    @php $h = $p->hasilSeleksi; @endphp
                    <tr>
                        <td>
                            <div class="adm-cell-title">{{ $p->nama }}</div>
                            <div class="adm-cell-sub">{{ $p->nomor }}</div>
                        </td>
                        <td class="adm-cell-sub">
                            {{ $p->jurusan_label }}
                            <div>{{ $p->jalur_label }}</div>
                        </td>
                        <td>
                            @if ($h && $h->skor_akhir !== null)
                                <strong>{{ $h->skor_akhir }}</strong>
                            @else
                                <span class="adm-cell-sub">—</span>
                            @endif
                        </td>
                        <td>
                            @if ($h && $h->status !== 'pending')
                                <span class="badge badge--{{ $h->status_tone }}">{{ $h->status_label }}</span>
                            @else
                                <span class="badge badge--info">Belum diputuskan</span>
                            @endif
                        </td>
                        <td>
                            @if ($h?->sudah_diumumkan)
                                <span class="badge badge--success">Diumumkan</span>
                                <div class="adm-cell-sub">{{ $h->diumumkan_at->format('d/m/Y H:i') }}</div>
                            @else
                                <span class="adm-cell-sub">Belum</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.hasil.edit', $p) }}" class="btn btn--ghost btn--xs">
                                {{ $h && $h->status !== 'pending' ? 'Ubah' : 'Putuskan' }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="adm-pager">{{ $pendaftars->links() }}</div>
@endif

@endsection
