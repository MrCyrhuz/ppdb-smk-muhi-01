{{--
    Partial: kartu artikel (mendukung gambar sampul)
    Parameter: $article (App\Models\Article), $tag ('h2'|'h3')
--}}
@php $tag = $tag ?? 'h3'; @endphp

<article class="artikel-card">
    <a href="{{ route('artikel.detail', $article->slug) }}"
       class="artikel-card__media artikel-card__media--{{ $article->tone }}">
        @if ($article->image_url)
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}"
                 class="artikel-card__img" loading="lazy" decoding="async">
        @endif
        <span class="artikel-card__cat">{{ $article->category }}</span>
    </a>

    <div class="artikel-card__body">
        <time class="artikel-card__date" datetime="{{ $article->date_iso }}">{{ $article->date_fmt }}</time>
        <{{ $tag }} class="artikel-card__title">
            <a href="{{ route('artikel.detail', $article->slug) }}">{{ $article->title }}</a>
        </{{ $tag }}>
        @if ($article->excerpt)
            <p class="artikel-card__excerpt">{{ $article->excerpt }}</p>
        @endif
        <a href="{{ route('artikel.detail', $article->slug) }}" class="artikel-card__link">
            Baca selengkapnya <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>
