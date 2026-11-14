@extends('layouts.admin')

@section('title', 'Lowongan BKK')
@section('page_title', 'Lowongan BKK')
@section('page_subtitle', 'Kelola informasi bursa kerja khusus')

@section('content')

<div class="adm-bar">
    <div class="adm-bar__left">
        <span class="adm-bar__count">{{ $vacancies->total() }} lowongan</span>
    </div>
    <div class="adm-bar__right">
        <a href="{{ route('admin.bkk.create') }}" class="btn btn--teal btn--sm">
            + Tambah lowongan
        </a>
    </div>
</div>

{{-- Filter --}}
<form method="GET" class="adm-filter">
    <input type="search" name="q" value="{{ $q }}" class="adm-filter__search"
           placeholder="Cari posisi, perusahaan, atau lokasi…">

    <select name="status" class="adm-filter__select">
        <option value="semua" @selected($status === 'semua')>Semua status</option>
        <option value="aktif" @selected($status === 'aktif')>Aktif</option>
        <option value="draf"  @selected($status === 'draf')>Draf</option>
        <option value="tutup" @selected($status === 'tutup')>Ditutup</option>
    </select>

    <select name="jenis" class="adm-filter__select">
        <option value="semua" @selected($jenis === 'semua')>Semua jenis</option>
        @foreach ($jobTypes as $jt)
            <option value="{{ $jt }}" @selected($jenis === $jt)>{{ $jt }}</option>
        @endforeach
    </select>

    <button type="submit" class="btn btn--outline-soft btn--sm">Terapkan</button>
    @if ($q !== '' || $status !== 'semua' || $jenis !== 'semua')
        <a href="{{ route('admin.bkk.index') }}" class="btn btn--ghost btn--sm">Reset</a>
    @endif
</form>

@if ($vacancies->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada lowongan</h2>
        <p class="card__desc mt-2">
            Tambahkan lowongan pertama agar tampil di halaman BKK sekolah.
        </p>
        <a href="{{ route('admin.bkk.create') }}" class="btn btn--teal mt-5">+ Tambah lowongan</a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:64px;">Poster</th>
                    <th>Posisi &amp; perusahaan</th>
                    <th>Penempatan</th>
                    <th>Gaji</th>
                    <th>Batas</th>
                    <th style="width:96px;">Status</th>
                    <th style="width:190px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vacancies as $v)
                    <tr>
                        <td>
                            @if ($v->image_url)
                                <img src="{{ $v->image_url }}" alt=""
                                     style="width:52px;height:52px;object-fit:cover;border-radius:8px;">
                            @else
                                <span class="adm-thumb-empty">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="adm-cell-title">
                                @if ($v->is_pinned)
                                    <span class="adm-pin" title="Disematkan">★</span>
                                @endif
                                {{ $v->title }}
                            </div>
                            <div class="adm-cell-sub">{{ $v->company }}</div>
                        </td>
                        <td>
                            <div class="adm-cell-sub">{{ $v->location ?: '—' }}</div>
                            <div class="adm-cell-sub">{{ $v->job_type }}</div>
                        </td>
                        <td class="adm-cell-sub">{{ $v->salary_fmt ?: '—' }}</td>
                        <td>
                            @if ($v->deadline)
                                <div class="adm-cell-sub">{{ $v->deadline->format('d/m/Y') }}</div>
                                @if ($v->is_tutup)
                                    <span class="badge badge--danger">Tutup</span>
                                @elseif ($v->sisa_hari !== null && $v->sisa_hari <= 7)
                                    <span class="badge badge--warning">{{ $v->sisa_hari }} hari</span>
                                @endif
                            @else
                                <span class="adm-cell-sub">Tanpa batas</span>
                            @endif
                        </td>
                        <td>
                            @if (! $v->is_published)
                                <span class="badge badge--info">Draf</span>
                            @elseif ($v->is_tutup)
                                <span class="badge badge--danger">Tutup</span>
                            @else
                                <span class="badge badge--success">Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="adm-actions">
                                <a href="{{ route('admin.bkk.edit', $v) }}"
                                   class="btn btn--ghost btn--xs">Ubah</a>

                                <form method="POST" action="{{ route('admin.bkk.pin', $v) }}">
                                    @csrf
                                    <button type="submit" class="btn btn--ghost btn--xs"
                                            title="{{ $v->is_pinned ? 'Lepas semat' : 'Sematkan' }}">
                                        {{ $v->is_pinned ? '★' : '☆' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.bkk.destroy', $v) }}"
                                      onsubmit="return confirm('Hapus lowongan “{{ $v->title }}”? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--danger-ghost btn--xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="adm-pager">{{ $vacancies->links() }}</div>
@endif

@endsection
