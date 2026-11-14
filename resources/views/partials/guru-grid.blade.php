{{--
    Partial: grid kartu guru
    Parameter: $teachers (array), optional $limit
--}}
@php
    $list = isset($limit) ? array_slice($teachers, 0, $limit) : $teachers;
@endphp

<div class="guru-grid">
    @foreach ($list as $t)
        <article class="guru-card">
            <figure class="guru-card__figure">
                <img src="{{ asset('images/' . $t['photo']) }}"
                     alt="Foto {{ $t['name'] }}"
                     class="guru-card__img"
                     loading="lazy" decoding="async"
                     width="640" height="776">
                @if (!empty($t['badge']))
                    <figcaption class="guru-card__badge">{{ $t['badge'] }}</figcaption>
                @endif
            </figure>
            <div class="guru-card__body">
                <h3 class="guru-card__name">{{ $t['name'] }}</h3>
                <p class="guru-card__role">{{ $t['role'] }}</p>
                @if (!empty($t['subject']))
                    <p class="guru-card__subject">{{ $t['subject'] }}</p>
                @endif
            </div>
        </article>
    @endforeach
</div>
