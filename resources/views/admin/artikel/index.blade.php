@extends('layouts.admin')

@section('title', 'Artikel')
@section('page_title', 'Artikel & Informasi')
@section('page_subtitle', 'Kelola berita, pengumuman, dan informasi sekolah')

@section('content')

<div class="adm-bar">
    <form method="GET" action="{{ route('admin.artikel.index') }}" class="adm-bar__filters">
        <input class="input" type="search" name="q" value="{{ $q }}"
               placeholder="Cari judul atau ringkasan…" style="min-width:220px;">

        <select class="select" name="kategori" style="min-width:150px;">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c }}" @selected($kategori === $c)>{{ $c }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn--primary btn--sm">Filter</button>
        @if ($q !== '' || $kategori)
            <a href="{{ route('admin.artikel.index') }}" class="btn btn--ghost btn--sm">Reset</a>
        @endif
    </form>

    <a href="{{ route('admin.artikel.create') }}" class="btn btn--primary">+ Artikel baru</a>
</div>

@if ($articles->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Belum ada artikel</h2>
        <p class="card__desc mt-2">Mulai dengan menambahkan artikel pertama.</p>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn--primary mt-6">+ Artikel baru</a>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Dilihat</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $a)
                    <tr>
                        <td>
                            <div class="adm-title">{{ $a->title }}</div>
                            <div class="adm-slug">/artikel/{{ $a->slug }}</div>
                        </td>
                        <td>
                            <span class="adm-cat adm-cat--{{ $a->tone }}">{{ $a->category }}</span>
                        </td>
                        <td class="text-muted" style="white-space:nowrap;">{{ $a->date_fmt }}</td>
                        <td>
                            @if ($a->is_published)
                                <span class="badge badge--success">Terbit</span>
                            @else
                                <span class="badge badge--info">Draf</span>
                            @endif
                            @if ($a->is_featured)
                                <span class="badge badge--warning">Unggulan</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ number_format($a->views, 0, ',', '.') }}</td>
                        <td style="text-align:right;">
                            <div class="adm-actions">
                                <a href="{{ route('artikel.detail', $a->slug) }}" target="_blank" rel="noopener"
                                   class="adm-link">Lihat</a>
                                <a href="{{ route('admin.artikel.edit', $a) }}" class="adm-link">Edit</a>
                                <form method="POST" action="{{ route('admin.artikel.destroy', $a) }}"
                                      onsubmit="return confirm('Hapus artikel ini? Tindakan tidak dapat dibatalkan.')">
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
            Menampilkan {{ $articles->firstItem() }}–{{ $articles->lastItem() }}
            dari {{ $articles->total() }} artikel
        </span>
        <div class="adm-pager__links">
            @if ($articles->onFirstPage())
                <span class="btn btn--ghost btn--sm" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $articles->previousPageUrl() }}" class="btn btn--ghost btn--sm">Sebelumnya</a>
            @endif

            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}" class="btn btn--primary btn--sm">Berikutnya</a>
            @else
                <span class="btn btn--ghost btn--sm" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </div>
@endif

@endsection
