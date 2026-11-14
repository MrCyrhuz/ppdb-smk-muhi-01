@extends('layouts.sekolah')
@section('title', $article->title)
@section('description', $article->excerpt)

@section('content')

<article class="post">

    <header class="post__head">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('artikel.index') }}">Artikel</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $article->category }}</span>
            </nav>

            <span class="post__cat">{{ $article->category }}</span>
            <h1 class="post__title">{{ $article->title }}</h1>

            <div class="post__meta">
                <time datetime="{{ $article->date_iso }}">{{ $article->date_fmt }}</time>
                <span>&bull;</span>
                <span>{{ count($article->paragraphs()) }} paragraf</span>
            </div>
        </div>
    </header>

    <div class="container">
        @if ($article->image_url)
            <figure class="post__figure">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" decoding="async">
            </figure>
        @else
            <div class="post__cover post__cover--{{ $article->tone }}"></div>
        @endif

        <div class="post__body">
            @foreach ($article->paragraphs() as $p)
                <p>{{ $p }}</p>
            @endforeach
        </div>

        <div class="post__foot">
            <a href="{{ route('artikel.index') }}" class="btn btn--outline-soft">&larr; Semua artikel</a>
            <a href="https://wa.me/6281222863006" target="_blank" rel="noopener" class="btn btn--teal">
                Tanya panitia <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>

</article>

@if (count($related) > 0)
<section class="section section--white">
    <div class="container">
        <div class="section__head">
            <div class="section__label">Artikel lainnya</div>
            <h2 class="section__title">Baca juga</h2>
        </div>

        <div class="artikel-grid">
            @foreach ($related as $a)
                <article class="artikel-card">
                    <a href="{{ route('artikel.detail', $a->slug) }}" class="artikel-card__media artikel-card__media--{{ $a->tone }}">
                        <span class="artikel-card__cat">{{ $a->category }}</span>
                    </a>
                    <div class="artikel-card__body">
                        <time class="artikel-card__date" datetime="{{ $a->date_iso }}">{{ $a->date_fmt }}</time>
                        <h3 class="artikel-card__title">
                            <a href="{{ route('artikel.detail', $a->slug) }}">{{ $a->title }}</a>
                        </h3>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
