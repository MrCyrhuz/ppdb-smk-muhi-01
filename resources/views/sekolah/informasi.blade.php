@extends('layouts.sekolah')
@section('title', 'Informasi')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Informasi</span>
        <h1 class="page-head__title">Informasi &amp; Pengumuman</h1>
        <p class="page-head__desc">
            Pengumuman resmi dan informasi layanan sekolah.
        </p>
    </div>
</section>

{{-- Pintasan --}}
<section class="section" style="padding-bottom:0;">
    <div class="container">
        <div class="info-pintasan">
            <a href="{{ route('sekolah.pengumuman') }}" class="info-pintasan__item">
                <span class="info-pintasan__icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 11l16-6v14L3 13z" stroke-linejoin="round"/>
                        <path d="M7 12v5a2 2 0 0 0 4 0" stroke-linecap="round"/>
                    </svg>
                </span>
                <span>
                    <strong>Semua pengumuman</strong>
                    <small>Pemberitahuan resmi sekolah</small>
                </span>
                <span class="info-pintasan__go" aria-hidden="true">&rarr;</span>
            </a>

            <a href="{{ route('bkk') }}" class="info-pintasan__item">
                <span class="info-pintasan__icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="7" width="18" height="13" rx="2"/>
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                </span>
                <span>
                    <strong>Lowongan kerja</strong>
                    <small>Portal BKK sekolah</small>
                </span>
                <span class="info-pintasan__go" aria-hidden="true">&rarr;</span>
            </a>

            <a href="{{ route('bantuan') }}" class="info-pintasan__item">
                <span class="info-pintasan__icon">
                    <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M9.5 9.5a2.5 2.5 0 1 1 3.4 2.3c-.6.3-.9.8-.9 1.4v.3" stroke-linecap="round"/>
                        <circle cx="12" cy="17" r=".7" fill="currentColor"/>
                    </svg>
                </span>
                <span>
                    <strong>Bantuan PPDB</strong>
                    <small>Pertanyaan seputar pendaftaran</small>
                </span>
                <span class="info-pintasan__go" aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</section>

{{-- Pengumuman --}}
<section class="section">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Pengumuman</div>
            <h2 class="section__title">Informasi terbaru</h2>
            <p class="section__desc">
                Pemberitahuan resmi, layanan, dan informasi dari sekolah.
            </p>
        </div>

        @if ($items->isEmpty())
            <div class="card" style="text-align:center;padding:var(--s10);">
                <h3 class="card__title">Belum ada informasi</h3>
                <p class="card__desc mt-2">Silakan cek kembali nanti.</p>
            </div>
        @else
            <div class="peng-grid">
                @foreach ($items as $a)
                    <article class="peng-card">
                        @if ($a->image_url)
                            <a href="{{ route('pengumuman.detail', $a->slug) }}" class="peng-card__media">
                                <img src="{{ $a->image_url }}" alt="{{ $a->title }}" loading="lazy" decoding="async">
                                @if ($a->is_pinned)
                                    <span class="peng-card__pin">Disematkan</span>
                                @endif
                            </a>
                        @endif

                        <div class="peng-card__body">
                            <div class="peng-card__meta">
                                <span class="adm-cat adm-cat--{{ $a->tone }}">{{ $a->category }}</span>
                                <time datetime="{{ $a->date_iso }}">{{ $a->date_fmt }}</time>
                            </div>

                            <h3 class="peng-card__title">
                                <a href="{{ route('pengumuman.detail', $a->slug) }}">{{ $a->title }}</a>
                            </h3>

                            @if ($a->excerpt)
                                <p class="peng-card__excerpt">{{ $a->excerpt }}</p>
                            @endif

                            <a href="{{ route('pengumuman.detail', $a->slug) }}" class="artikel-card__link">
                                Baca selengkapnya <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="row-wrap mt-6" style="justify-content:center;">
                <a href="{{ route('sekolah.pengumuman') }}" class="btn btn--teal">
                    Lihat semua pengumuman &rarr;
                </a>
            </div>
        @endif
    </div>
</section>

@endsection
