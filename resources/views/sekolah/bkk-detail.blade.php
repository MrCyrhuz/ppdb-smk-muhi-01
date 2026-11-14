@extends('layouts.sekolah')
@section('title', $v->title . ' — ' . $v->company)

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <a href="{{ route('bkk') }}" class="page-head__back">&larr; Semua lowongan</a>
        <span class="page-head__label">Lowongan BKK</span>
        <h1 class="page-head__title">{{ $v->title }}</h1>
        <p class="page-head__desc">{{ $v->company }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="job-detail">

            {{-- ============ KIRI ============ --}}
            <div class="job-detail__main">

                {{-- Ringkasan --}}
                <div class="card">
                    <div class="job-detail__tags">
                        <span class="job-tag">{{ $v->job_type }}</span>
                        @if ($v->location)<span class="job-tag">{{ $v->location }}</span>@endif
                        @if ($v->placement)<span class="job-tag">{{ $v->placement }}</span>@endif
                        @if ($v->is_pinned)<span class="job-tag job-tag--pin">Diprioritaskan</span>@endif
                        @if ($v->is_tutup)
                            <span class="job-tag job-tag--closed">Ditutup</span>
                        @elseif ($v->sisa_hari !== null && $v->sisa_hari <= 7)
                            <span class="job-tag job-tag--soon">Sisa {{ $v->sisa_hari }} hari</span>
                        @endif
                    </div>

                    <dl class="job-facts">
                        <div>
                            <dt>Perusahaan</dt>
                            <dd>{{ $v->company }}</dd>
                        </div>
                        @if ($v->location)
                            <div>
                                <dt>Lokasi</dt>
                                <dd>{{ $v->location }}</dd>
                            </div>
                        @endif
                        @if ($v->placement)
                            <div>
                                <dt>Penempatan</dt>
                                <dd>{{ $v->placement }}</dd>
                            </div>
                        @endif
                        @if ($v->education)
                            <div>
                                <dt>Pendidikan</dt>
                                <dd>{{ $v->education }}</dd>
                            </div>
                        @endif
                        @if ($v->gender)
                            <div>
                                <dt>Jenis kelamin</dt>
                                <dd>{{ $v->gender }}</dd>
                            </div>
                        @endif
                        @if ($v->age_fmt)
                            <div>
                                <dt>Usia</dt>
                                <dd>{{ $v->age_fmt }}</dd>
                            </div>
                        @endif
                        @if ($v->slots)
                            <div>
                                <dt>Formasi</dt>
                                <dd>{{ $v->slots }} orang</dd>
                            </div>
                        @endif
                        @if ($v->salary_fmt)
                            <div>
                                <dt>Gaji</dt>
                                <dd>{{ $v->salary_fmt }}</dd>
                            </div>
                        @endif
                        @if ($v->deadline)
                            <div>
                                <dt>Batas lamaran</dt>
                                <dd>{{ $v->deadline_fmt }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                @if ($v->description)
                    <div class="card mt-4">
                        <h2 class="card__title">Deskripsi pekerjaan</h2>
                        <p class="job-text">{!! nl2br(e($v->description)) !!}</p>
                    </div>
                @endif

                @if ($v->requirements_list)
                    <div class="card mt-4">
                        <h2 class="card__title">Persyaratan</h2>
                        <ul class="job-list">
                            @foreach ($v->requirements_list as $r)
                                <li>{{ $r }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($v->benefits_list)
                    <div class="card mt-4">
                        <h2 class="card__title">Fasilitas</h2>
                        <ul class="job-list job-list--check">
                            @foreach ($v->benefits_list as $b)
                                <li>{{ $b }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($v->image_url)
                    <div class="card mt-4">
                        <h2 class="card__title">Poster lowongan</h2>
                        <img src="{{ $v->image_url }}" alt="Poster {{ $v->title }}"
                             class="job-poster">
                    </div>
                @endif
            </div>

            {{-- ============ KANAN ============ --}}
            <aside class="job-detail__side">

                <div class="card job-apply">
                    <h2 class="card__title">Cara melamar</h2>

                    @if ($v->is_tutup)
                        <div class="job-apply__closed">
                            Lowongan ini sudah <strong>ditutup</strong>
                            pada {{ $v->deadline_fmt }}.
                        </div>
                    @endif

                    @if ($v->contact_name || $v->contact_phone)
                        <div class="job-apply__contact">
                            @if ($v->contact_name)
                                <p class="job-apply__name">{{ $v->contact_name }}</p>
                            @endif
                            @if ($v->contact_phone)
                                @php
                                    $t = preg_replace('/[^0-9]/', '', $v->contact_phone);
                                    $wa = str_starts_with($t, '0') ? '62' . substr($t, 1) : $t;
                                @endphp
                                <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Assalamualaikum, saya ingin melamar posisi ' . $v->title . ' di ' . $v->company . '.') }}"
                                   target="_blank" rel="noopener" class="btn btn--teal btn--block">
                                    Hubungi via WhatsApp
                                </a>
                                <p class="job-apply__phone">{{ $v->contact_phone }}</p>
                            @endif
                        </div>
                    @endif

                    @if ($v->apply_url)
                        <a href="{{ $v->apply_url }}" target="_blank" rel="noopener"
                           class="btn btn--outline-soft btn--block mt-3">
                            Lamar lewat tautan
                        </a>
                    @endif

                    @if ($v->contact_email)
                        <a href="mailto:{{ $v->contact_email }}"
                           class="btn btn--outline-soft btn--block mt-3">
                            Kirim email
                        </a>
                    @endif

                    @if (! $v->contact_phone && ! $v->apply_url && ! $v->contact_email)
                        <p class="job-text" style="font-size:13px;">
                            Sampaikan lamaran langsung ke kantor BKK sekolah, atau hubungi
                            koordinator BKK untuk informasi lebih lanjut.
                        </p>
                    @endif

                    <p class="job-apply__note">
                        Sertakan CV, fotokopi ijazah, dan SKCK saat melamar.
                    </p>
                </div>

                @if ($v->requirements_list)
                    <div class="card mt-4 job-side-sum">
                        <h2 class="card__title">Ringkasan</h2>
                        <dl class="job-facts job-facts--tight">
                            <div><dt>Posisi</dt><dd>{{ $v->title }}</dd></div>
                            <div><dt>Perusahaan</dt><dd>{{ $v->company }}</dd></div>
                            @if ($v->location)<div><dt>Lokasi</dt><dd>{{ $v->location }}</dd></div>@endif
                            <div><dt>Jenis</dt><dd>{{ $v->job_type }}</dd></div>
                            @if ($v->salary_fmt)<div><dt>Gaji</dt><dd>{{ $v->salary_fmt }}</dd></div>@endif
                            @if ($v->deadline)<div><dt>Batas</dt><dd>{{ $v->deadline->format('d/m/Y') }}</dd></div>@endif
                        </dl>
                    </div>
                @endif

                <div class="card mt-4">
                    <h2 class="card__title">Lowongan lain</h2>
                    @forelse ($lain as $l)
                        <a href="{{ route('bkk.detail', $l->slug) }}" class="job-mini">
                            <span class="job-mini__title">{{ $l->title }}</span>
                            <span class="job-mini__sub">{{ $l->company }}</span>
                            @if ($l->location)
                                <span class="job-mini__meta">{{ $l->location }} &middot; {{ $l->job_type }}</span>
                            @endif
                        </a>
                    @empty
                        <p class="job-text" style="font-size:13px;color:var(--slate);">
                            Belum ada lowongan lain.
                        </p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
</section>

@endsection
