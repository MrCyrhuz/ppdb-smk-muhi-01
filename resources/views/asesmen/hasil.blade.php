@extends('layouts.sekolah')

@section('title', 'Hasil Asesmen')

@section('content')

@if (session('success'))
    <section class="section" style="padding-bottom:0;">
        <div class="container">
            <div class="selesai-banner">
                <span class="selesai-banner__icon" aria-hidden="true">
                    <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div class="selesai-banner__body">
                    <h2 class="selesai-banner__title">{{ session('success') }}</h2>
                    <p class="selesai-banner__desc">
                        Jawabanmu sudah tersimpan dan dinilai. Hasil lengkap ada di bawah ini.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endif

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Hasil asesmen</span>
        <h1 class="page-head__title">Ringkasan potensimu</h1>
        <p class="page-head__desc">
            Hasil dihitung dari jawaban yang kamu kirim pada tiga asesmen.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">

        @if ($selesai->isEmpty())
            <div class="card" style="text-align:center;padding:var(--s10);">
                <h2 class="card__title">Belum ada asesmen yang selesai</h2>
                <p class="card__desc mt-2">
                    Kerjakan asesmen terlebih dahulu untuk melihat hasil dan potensimu.
                </p>
                <a href="{{ route('asesmen.cbt') }}" class="btn btn--teal mt-6">Mulai Tes CBT</a>
            </div>
        @else

        {{-- Skor --}}
        <div class="skor-grid">
            @foreach ($daftar as $r)
                @php $a = $r['a']; $att = $r['att']; @endphp
                <div class="card skor-card">
                    <span class="skor-card__no">{{ str_pad($a->urutan, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="skor-card__title">{{ $a->nama }}</h2>

                    @if (! $att)
                        <div class="skor-card__empty">
                            <span class="badge badge--info">Belum dikerjakan</span>
                            <a href="{{ route('asesmen.' . $a->kode) }}" class="btn btn--teal btn--sm mt-3">
                                Kerjakan
                            </a>
                        </div>
                    @elseif ($a->is_skala)
                        <div class="skor-card__value">—</div>
                        <p class="skor-card__desc">
                            Profil terisi dari {{ $att->answers()->whereNotNull('jawaban')->count() }}
                            dari {{ $att->total_soal }} pernyataan.
                        </p>
                    @else
                        {{-- Skor TIDAK ditampilkan ke peserta. Hanya status penyelesaian. --}}
                        <div style="margin:var(--s3) 0;">
                            <span class="badge badge--success">Sudah dikerjakan</span>
                        </div>
                        <p class="skor-card__desc">
                            {{ $att->answers()->whereNotNull('jawaban')->count() }}
                            dari <strong>{{ $att->total_soal }}</strong> soal sudah kamu jawab.
                            @if ($att->status === 'habis')
                                <br><span class="text-muted">Waktu habis.</span>
                            @endif
                        </p>
                        <p class="skor-card__desc" style="font-size:.85em;color:#6b7280;">
                            Penilaian dilakukan panitia SPMB.
                        </p>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Profil minat --}}
        @if ($profil)
            <div class="card mt-5">
                <span class="section__label">Profil dominan</span>
                <h2 class="profil-title">{{ $profil['code'] }}</h2>
                <p class="profil-desc">{{ $profil['desc'] }}</p>

                @if ($potensi)
                    <div class="potensi">
                        @foreach ($potensi as $p)
                            <span class="potensi__item">{{ $p }}</span>
                        @endforeach
                    </div>
                @endif

                @php
                    $minat = $daftar->firstWhere(fn ($r) => $r['a']->kode === 'minat')['att'] ?? null;
                    $max = $minat && $minat->profil ? max($minat->profil) : 0;
                    $labelDimensi = [
                        'realistik' => 'Realistik', 'investigatif' => 'Investigatif',
                        'artistik' => 'Artistik', 'sosial' => 'Sosial',
                        'enterprise' => 'Enterprising', 'konvensional' => 'Konvensional',
                    ];
                @endphp

                @if ($minat && $minat->profil)
                    <div class="profil-bars">
                        @foreach ($minat->profil as $dim => $n)
                            <div class="bar-row">
                                <span class="bar-row__label">{{ $labelDimensi[$dim] ?? $dim }}</span>
                                <span class="bar-row__track">
                                    <span class="bar-row__fill bar-row__fill--teal"
                                          style="width:{{ $max ? round($n / $max * 100) : 0 }}%"></span>
                                </span>
                                <span class="bar-row__value">{{ $n }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        {{-- Rincian jawaban per soal SENGAJA tidak ditampilkan ke peserta.
             Hasil benar/salah dan kunci jawaban hanya dapat dilihat panitia
             SPMB melalui panel /panel-spmb. --}}

        @endif

        {{-- ============ LANGKAH SELANJUTNYA ============ --}}
        @php
            $user  = auth()->user();
            $sisaA = \App\Models\Assessment::aktif()->get()->reject(function ($a) use ($user) {
                $att = \App\Models\Attempt::where('user_id', $user->id)
                    ->where('assessment_id', $a->id)
                    ->whereIn('status', ['selesai', 'habis'])->first();
                return $att !== null;
            });
            $pd = \App\Models\Pendaftar::where('user_id', $user->id)
                ->orWhere('email', $user->email)->latest()->first();
        @endphp

        <div class="next-box">
            <h2 class="next-box__title">
                @if ($sisaA->count())
                    Masih ada {{ $sisaA->count() }} asesmen lagi
                @else
                    Semua asesmen sudah selesai
                @endif
            </h2>

            <p class="next-box__desc">
                @if ($sisaA->count())
                    Selesaikan asesmen berikutnya agar hasil seleksimu bisa diproses panitia.
                @else
                    Jawabanmu sudah tersimpan. Panitia akan mengumumkan hasil seleksi
                    setelah semua peserta selesai — pantau halaman pengumuman.
                @endif
            </p>

            <div class="next-box__actions">
                @if ($sisaA->count())
                    @foreach ($sisaA as $sa)
                        <a href="{{ route('asesmen.' . $sa->kode) }}" class="btn btn--teal btn--sm">
                            Kerjakan {{ $sa->nama }} &rarr;
                        </a>
                    @endforeach
                @else
                    <a href="{{ route('peserta.hasil') }}" class="btn btn--teal btn--sm">
                        Halaman pengumuman hasil &rarr;
                    </a>
                @endif

                <a href="{{ route('dashboard') }}" class="btn btn--outline-soft btn--sm">
                    Kembali ke dashboard
                </a>
            </div>
        </div>

    </div>
</section>

@endsection
