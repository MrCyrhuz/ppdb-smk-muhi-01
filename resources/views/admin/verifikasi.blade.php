@extends('layouts.admin')

@section('title', 'Verifikasi')
@section('page_title', 'Verifikasi Berkas')
@section('page_subtitle', 'Antrian pendaftar yang menunggu peninjauan')

@section('content')

<div class="stat-grid">
    <div class="stat">
        <span class="stat__label">Menunggu</span>
        <span class="stat__value" style="color:var(--warning);">{{ $stat['menunggu'] }}</span>
        <span class="stat__sub">perlu ditinjau</span>
    </div>
    <div class="stat">
        <span class="stat__label">Terverifikasi</span>
        <span class="stat__value" style="color:var(--success);">{{ $stat['terverifikasi'] }}</span>
        <span class="stat__sub">sudah diterima</span>
    </div>
    <div class="stat">
        <span class="stat__label">Ditolak</span>
        <span class="stat__value" style="color:var(--danger);">{{ $stat['ditolak'] }}</span>
        <span class="stat__sub">tidak lolos</span>
    </div>
</div>

<form method="GET" action="{{ route('admin.verifikasi') }}" class="adm-bar">
    <div class="adm-bar__filters">
        <input class="input" type="search" name="q" value="{{ $q }}"
               placeholder="Cari nama atau NISN…" style="min-width:220px;">
        <select class="select" name="jalur" style="min-width:140px;">
            <option value="">Semua jalur</option>
            @foreach ($opsiJalur as $val => $label)
                <option value="{{ $val }}" @selected($jalur === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn--primary btn--sm">Cari</button>
        @if ($q !== '' || $jalur)
            <a href="{{ route('admin.verifikasi') }}" class="btn btn--ghost btn--sm">Reset</a>
        @endif
    </div>
</form>

@if ($pendaftars->isEmpty())
    <div class="card" style="text-align:center;padding:var(--s10);">
        <h2 class="card__title">Tidak ada yang menunggu verifikasi</h2>
        <p class="card__desc mt-2">Semua pendaftar sudah ditinjau. Kerja bagus.</p>
        <a href="{{ route('admin.pendaftar.index') }}" class="btn btn--ghost mt-6">Lihat semua pendaftar</a>
    </div>
@else
    <p class="text-sm text-muted" style="margin-bottom:var(--s4);">
        {{ $pendaftars->total() }} pendaftar menunggu, diurutkan dari yang paling lama.
    </p>

    <div class="verif-list">
        @foreach ($pendaftars as $p)
            <article class="verif-item">
                <div class="verif-item__body">
                    <div class="verif-item__top">
                        <code class="adm-nomor">{{ $p->nomor }}</code>
                        <span class="badge badge--{{ $p->status_tone }}">{{ $p->status_label }}</span>
                    </div>

                    <h3 class="verif-item__name">{{ $p->nama }}</h3>

                    <dl class="verif-item__meta">
                        <div><dt>NISN</dt><dd>{{ $p->nisn }}</dd></div>
                        <div><dt>Jurusan</dt><dd>{{ $p->jurusan_label }}</dd></div>
                        <div><dt>Jalur</dt><dd>{{ $p->jalur_label }}</dd></div>
                        <div><dt>Daftar</dt><dd>{{ $p->created_at?->format('d/m/Y') }}</dd></div>
                        <div><dt>Berkas</dt><dd>{{ count($p->berkasTerunggah()) }} file</dd></div>
                    </dl>
                </div>

                <div class="verif-item__actions">
                    <a href="{{ route('admin.pendaftar.show', $p) }}" class="btn btn--ghost btn--sm">Periksa</a>

                    <form method="POST" action="{{ route('admin.verifikasi.update', $p) }}">
                        @csrf
                        <input type="hidden" name="status" value="terverifikasi">
                        <button type="submit" class="btn btn--primary btn--sm">Terima</button>
                    </form>

                    <form method="POST" action="{{ route('admin.verifikasi.update', $p) }}"
                          onsubmit="return confirm('Tolak berkas {{ $p->nama }}?')">
                        @csrf
                        <input type="hidden" name="status" value="ditolak">
                        <button type="submit" class="btn btn--danger-soft btn--sm">Tolak</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>

    <div class="adm-pager">
        <span class="text-sm text-muted">
            Menampilkan {{ $pendaftars->firstItem() }}–{{ $pendaftars->lastItem() }}
            dari {{ $pendaftars->total() }}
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
