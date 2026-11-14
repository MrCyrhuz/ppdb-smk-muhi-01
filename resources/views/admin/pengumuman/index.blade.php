@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')
@section('page_subtitle', 'Kelola pengumuman resmi sekolah')

@section('content')

<div class="adm-bar">
    <form method="GET" action="{{ route('admin.pengumuman.index') }}" class="adm-bar__filters">
        <input class="input" type="search" name="q" value="{{ $q }}"
               placeholder="Cari pengumuman…" style="min-width:240px;">
        <button type="submit" class="btn btn--primary btn--sm">Cari</button>
        @if ($q !== '')
            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn--ghost btn--sm">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn--primary">+ Pengumuman baru</a>
</div>

@if ($announcements->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada pengumuman</h2>
        <p class="card__desc mt-2">Tambahkan pengumuman pertama untuk ditampilkan di halaman publik.</p>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn btn--primary mt-6">+ Pengumuman baru</a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:74px;">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($announcements as $a)
                    <tr>
                        <td>
                            <div class="adm-thumb">
                                @if ($a->image_url)
                                    <img src="{{ $a->image_url }}" alt="" loading="lazy">
                                @else
                                    <span class="adm-thumb__empty" aria-label="Tanpa gambar">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2.5"/>
                                            <circle cx="8.6" cy="8.6" r="1.7"/>
                                            <path d="M21 15.5l-4.6-4.6L7 20.4"/>
                                        </svg>
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="adm-title">
                                @if ($a->is_pinned)
                                    <span class="adm-pin" title="Disematkan">&#9733;</span>
                                @endif
                                {{ $a->title }}
                            </div>
                            <div class="adm-slug">{{ $a->slug }}</div>
                        </td>
                        <td><span class="adm-cat adm-cat--{{ $a->tone }}">{{ $a->category }}</span></td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $a->date_fmt }}</td>
                        <td>
                            @if ($a->is_published)
                                <span class="badge badge--success">Terbit</span>
                            @else
                                <span class="badge badge--info">Draf</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div class="adm-actions">
                                <a href="{{ route('pengumuman.detail', $a->slug) }}" target="_blank" rel="noopener" class="adm-link">Lihat</a>
                                <a href="{{ route('admin.pengumuman.edit', $a) }}" class="adm-link">Edit</a>
                                <form method="POST" action="{{ route('admin.pengumuman.destroy', $a) }}"
                                      onsubmit="return confirm('Hapus pengumuman ini? Tindakan tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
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
            Menampilkan {{ $announcements->firstItem() }}–{{ $announcements->lastItem() }}
            dari {{ $announcements->total() }} pengumuman
        </span>
        <div class="adm-pager__links">
            @if ($announcements->onFirstPage())
                <span class="btn btn--ghost btn--sm">Sebelumnya</span>
            @else
                <a href="{{ $announcements->previousPageUrl() }}" class="btn btn--ghost btn--sm">Sebelumnya</a>
            @endif
            @if ($announcements->hasMorePages())
                <a href="{{ $announcements->nextPageUrl() }}" class="btn btn--primary btn--sm">Berikutnya</a>
            @else
                <span class="btn btn--ghost btn--sm">Berikutnya</span>
            @endif
        </div>
    </div>
@endif

@endsection
