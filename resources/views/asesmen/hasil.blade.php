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
                        <div class="skor-card__value">{{ $att->skor }}<span>/100</span></div>
                        <div class="skor-card__bar">
                            <span style="width:{{ $att->skor }}%"></span>
                        </div>
                        <p class="skor-card__desc">
                            <strong>{{ $att->benar }}</strong> benar dari
                            <strong>{{ $att->total_soal }}</strong> soal
                            @if ($att->status === 'habis')
                                &middot; <span class="text-muted">waktu habis</span>
                            @endif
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

        {{-- Rincian benar/salah --}}
        @if (! empty($detail))
            <div class="card mt-5">
                <h2 class="card__title">Rincian jawaban — {{ $rincian['a']->nama }}</h2>
                <p class="card__desc" style="margin-top:4px;">
                    Menampilkan {{ count($detail) }} soal yang kamu kerjakan.
                </p>
                <div class="table-wrap" style="box-shadow:none;border:0;margin-top:var(--s3);">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width:52px;">No</th>
                                <th>Soal</th>
                                <th>Jawabanmu</th>
                                <th>Kunci</th>
                                <th>Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail as $d)
                                @php
                                    $jawabTeks = '—';
                                    foreach ($d['soal']->opsiList() as $o) {
                                        if (($o[0] ?? '') === $d['jawab']) {
                                            $jawabTeks = $o[1] ?? $d['jawab'];
                                        }
                                    }
                                    $kunciTeks = '—';
                                    foreach ($d['soal']->opsiList() as $o) {
                                        if (($o[0] ?? '') === $d['soal']->jawaban) {
                                            $kunciTeks = $o[1] ?? $d['soal']->jawaban;
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td class="text-muted">{{ $d['pos'] }}</td>
                                    <td style="max-width:280px;">{{ $d['soal']->teks }}</td>
                                    <td>{{ $jawabTeks }}</td>
                                    <td class="text-muted">{{ $kunciTeks }}</td>
                                    <td>
                                        @if ($d['benar'])
                                            <span class="badge badge--success">Benar</span>
                                        @elseif ($d['jawab'])
                                            <span class="badge badge--danger">Salah</span>
                                        @else
                                            <span class="badge badge--info">Kosong</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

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
