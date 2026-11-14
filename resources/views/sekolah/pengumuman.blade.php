@extends('layouts.sekolah')
@section('title', 'Pengumuman')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Pengumuman</span>
        <h1 class="page-head__title">Pengumuman Resmi</h1>
        <p class="page-head__desc">Informasi dan pemberitahuan terbaru dari SMK Muhammadiyah 01 Kota Bekasi.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @if ($announcements->isEmpty())
            <div class="card" style="text-align:center;padding:var(--s10);">
                <h2 class="card__title">Belum ada pengumuman</h2>
                <p class="card__desc mt-2">Silakan cek kembali nanti.</p>
            </div>
        @else
            <div class="peng-grid">
                @foreach ($announcements as $a)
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
                                @if (! $a->image_url && $a->is_pinned)
                                    <span class="peng-card__pin peng-card__pin--inline">Disematkan</span>
                                @endif
                            </div>

                            <h2 class="peng-card__title">
                                <a href="{{ route('pengumuman.detail', $a->slug) }}">{{ $a->title }}</a>
                            </h2>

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
        @endif
    </div>
</section>

{{-- Tautan ke portal BKK bila ada lowongan --}}
@if (($bkkCount ?? 0) > 0)
<section class="section" style="padding-top:0;">
    <div class="container">
        <a href="{{ route('bkk') }}" class="bkk-teaser">
            <span class="bkk-teaser__icon" aria-hidden="true">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <rect x="2.5" y="7" width="19" height="13" rx="2"/>
                    <path d="M8.5 7V5.5A1.5 1.5 0 0 1 10 4h4a1.5 1.5 0 0 1 1.5 1.5V7"/>
                    <path d="M2.5 12h19"/>
                </svg>
            </span>
            <span class="bkk-teaser__body">
                <span class="bkk-teaser__label">Bursa Kerja Khusus</span>
                <span class="bkk-teaser__title">{{ $bkkCount }} lowongan kerja tersedia</span>
                <span class="bkk-teaser__desc">Lihat informasi lowongan dan penyaluran lulusan di Portal BKK.</span>
            </span>
            <span class="bkk-teaser__cta">Buka portal <span aria-hidden="true">&rarr;</span></span>
        </a>
    </div>
</section>
@endif

@endsection
