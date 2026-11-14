@extends('layouts.sekolah')
@section('title', $item->title)
@section('description', $item->excerpt)

@section('content')

<article class="post">
    <header class="post__head">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('sekolah.pengumuman') }}">Pengumuman</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $item->category }}</span>
            </nav>

            <span class="post__cat">{{ $item->category }}</span>
            <h1 class="post__title">{{ $item->title }}</h1>

            <div class="post__meta">
                <time datetime="{{ $item->date_iso }}">{{ $item->date_fmt }}</time>
                <span>&bull;</span>
                <span>{{ number_format($item->views, 0, ',', '.') }} dilihat</span>
            </div>
        </div>
    </header>

    <div class="container">
        @if ($item->image_url)
            <figure class="post__figure">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" decoding="async">
            </figure>
        @else
            <div class="post__cover post__cover--{{ $item->tone }}"></div>
        @endif

        <div class="post__body">
            @foreach ($item->paragraphs() as $p)
                <p>{{ $p }}</p>
            @endforeach
        </div>

        @if ($item->link_url)
            <p class="mt-6">
                <a href="{{ $item->link_url }}" target="_blank" rel="noopener" class="btn btn--teal">
                    Buka tautan terkait <span aria-hidden="true">&#8599;</span>
                </a>
            </p>
        @endif

        <div class="post__foot">
            <a href="{{ route('sekolah.pengumuman') }}" class="btn btn--outline-soft">&larr; Semua pengumuman</a>
            <a href="https://wa.me/6281222863006" target="_blank" rel="noopener" class="btn btn--teal">
                Tanya panitia <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>

@if ($lain->isNotEmpty())
<section class="section section--white">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Pengumuman lain</div>
            <h2 class="section__title">Baca juga</h2>
        </div>

        <div class="peng-grid">
            @foreach ($lain as $a)
                <article class="peng-card">
                    @if ($a->image_url)
                        <a href="{{ route('pengumuman.detail', $a->slug) }}" class="peng-card__media">
                            <img src="{{ $a->image_url }}" alt="{{ $a->title }}" loading="lazy">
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
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
