{{--
    Kartu lowongan BKK
    Parameter: $v (App\Models\JobVacancy)
--}}
@php
    $tutup = $v->is_tutup;
    $segera = ! $tutup && $v->sisa_hari !== null && $v->sisa_hari <= 7;
@endphp

<article class="job-card {{ $tutup ? 'is-closed' : '' }}">
    <div class="job-card__head">
        @if ($v->image_url)
            <a href="{{ route('bkk.detail', $v->slug) }}" class="job-card__logo job-card__logo--img">
                <img src="{{ $v->image_url }}" alt="Poster {{ $v->company }}" loading="lazy">
            </a>
        @else
            <span class="job-card__logo">
                {{ strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $v->company) ?: 'PT', 0, 2)) }}
            </span>
        @endif

        <div class="job-card__main">
            <div class="job-card__labels">
                @if ($v->is_pinned)
                    <span class="job-tag job-tag--pin">Diprioritaskan</span>
                @endif
                @if ($tutup)
                    <span class="job-tag job-tag--closed">Ditutup</span>
                @elseif ($segera)
                    <span class="job-tag job-tag--soon">Sisa {{ $v->sisa_hari }} hari</span>
                @endif
            </div>

            <h3 class="job-card__title">
                <a href="{{ route('bkk.detail', $v->slug) }}">{{ $v->title }}</a>
            </h3>

            <p class="job-card__company">{{ $v->company }}</p>

            <ul class="job-card__meta">
                @if ($v->location)
                    <li>
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z" stroke-linejoin="round"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        {{ $v->location }}
                    </li>
                @endif
                <li>
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="7" width="18" height="13" rx="2"/>
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" stroke-linecap="round"/>
                    </svg>
                    {{ $v->job_type }}
                </li>
                @if ($v->education)
                    <li>
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 4L2 9l10 5 10-5-10-5z" stroke-linejoin="round"/>
                            <path d="M6 11.5V16c0 1 2.7 2.5 6 2.5s6-1.5 6-2.5v-4.5" stroke-linecap="round"/>
                        </svg>
                        {{ $v->education }}
                    </li>
                @endif
                @if ($v->age_fmt)
                    <li>
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21c0-4 3.6-6.5 8-6.5S20 17 20 21" stroke-linecap="round"/>
                        </svg>
                        {{ $v->age_fmt }}
                    </li>
                @endif
            </ul>
        </div>
    </div>

    @if ($v->description)
        <p class="job-card__desc">{{ Str::limit($v->description, 150) }}</p>
    @endif

    <div class="job-card__foot">
        <div class="job-card__pay">
            @if ($v->salary_fmt)
                <strong>{{ $v->salary_fmt }}</strong>
                <small>Perkiraan gaji</small>
            @else
                <strong>Gaji tidak disebutkan</strong>
                <small>Tanyakan saat melamar</small>
            @endif
        </div>

        <div class="job-card__end">
            @if ($v->deadline)
                <span class="job-card__deadline">
                    Batas {{ $v->deadline->format('d/m/Y') }}
                </span>
            @endif
            <a href="{{ route('bkk.detail', $v->slug) }}" class="btn btn--teal btn--sm">
                Lihat detail
            </a>
        </div>
    </div>
</article>
