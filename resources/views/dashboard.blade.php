@extends('layouts.sekolah')

@section('title', 'Dashboard Peserta')

@section('content')

@php
    $nama    = $pendaftar?->nama ?? $user->name;
    $depan   = explode(' ', trim($nama))[0];
    $status  = $pendaftar?->status ?? 'menunggu';

    $semuaSelesai = $totalAsesmen > 0 && $selesaiCount >= $totalAsesmen;
    $sudahDiumumkan = $hasil && $hasil->sudah_diumumkan;

    // langkah berikutnya
    // Urutan prioritas: hasil diumumkan > berkas > asesmen > menunggu
    if ($sudahDiumumkan) {
        $langkah = ['judul' => 'Hasil seleksi sudah diumumkan', 'desc' => 'Buka halaman pengumuman untuk melihat hasilmu.', 'label' => 'Lihat pengumuman', 'url' => route('peserta.hasil'), 'tone' => $hasil->status_tone];
    } elseif (! $pendaftar) {
        $langkah = ['judul' => 'Lengkapi formulir pendaftaran', 'desc' => 'Kamu belum mengirim formulir SPMB.', 'label' => 'Daftar sekarang', 'url' => route('daftar'), 'tone' => 'teal'];
    } elseif ($status === 'ditolak') {
        $langkah = ['judul' => 'Berkas perlu diperbaiki', 'desc' => $pendaftar->catatan ?: 'Hubungi panitia untuk keterangan lebih lanjut.', 'label' => 'Lihat catatan', 'url' => '#status', 'tone' => 'danger'];
    } elseif (! $semuaSelesai) {
        $belum = collect($asesmen)->firstWhere('selesai', false);
        $langkah = ['judul' => 'Selesaikan ' . ($totalAsesmen - $selesaiCount) . ' asesmen lagi', 'desc' => 'Asesmen berikutnya: ' . ($belum['a']->nama ?? ''), 'label' => 'Lanjut kerjakan', 'url' => $belum ? route('asesmen.' . $belum['a']->kode) : route('asesmen.cbt'), 'tone' => 'teal'];
    } elseif ($status !== 'terverifikasi') {
        $langkah = ['judul' => 'Menunggu verifikasi berkas', 'desc' => 'Semua asesmen sudah selesai. Panitia sedang memeriksa berkasmu sekaligus menyusun hasil seleksi.', 'label' => 'Lihat hasil asesmen', 'url' => route('asesmen.hasil'), 'tone' => 'warning'];
    } else {
        $langkah = ['judul' => 'Semua asesmen selesai — menunggu pengumuman', 'desc' => 'Panitia sedang menyusun hasil seleksi. Pantau halaman ini.', 'label' => 'Lihat hasil asesmen', 'url' => route('asesmen.hasil'), 'tone' => 'success'];
    }
@endphp

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Area Peserta</span>
        <h1 class="page-head__title">Halo, {{ $depan }}.</h1>
        <p class="page-head__desc">
            Pantau tahapan pendaftaran SPMB {{ \App\Support\Sekolah::tahunAjaran() }} di sini.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">

        {{-- ============ LANGKAH BERIKUTNYA ============ --}}
        <div class="next-step next-step--{{ $langkah['tone'] }}">
            <div class="next-step__body">
                <span class="next-step__label">Langkah berikutnya</span>
                <h2 class="next-step__title">{{ $langkah['judul'] }}</h2>
                <p class="next-step__desc">{{ $langkah['desc'] }}</p>
            </div>
            <a href="{{ $langkah['url'] }}" class="btn btn--teal next-step__btn">
                {{ $langkah['label'] }} &rarr;
            </a>
        </div>

        <div class="dash-grid mt-5">

            {{-- ============ KIRI ============ --}}
            <div class="dash-main">

                {{-- Kartu identitas --}}
                @if ($pendaftar)
                    <div class="card" id="status">
                        <div class="card-head">
                            <h2 class="card__title">Data pendaftaran</h2>
                            <span class="badge badge--{{ $pendaftar->status_tone }}">{{ $pendaftar->status_label }}</span>
                        </div>

                        <div class="ident-grid mt-4">
                            <div>
                                <span class="ident__k">Nomor pendaftaran</span>
                                <span class="ident__v ident__v--mono">{{ $pendaftar->nomor }}</span>
                            </div>
                            <div>
                                <span class="ident__k">NISN</span>
                                <span class="ident__v">{{ $pendaftar->nisn }}</span>
                            </div>
                            <div>
                                <span class="ident__k">Jurusan pilihan</span>
                                <span class="ident__v">{{ $pendaftar->jurusan_label }}</span>
                            </div>
                            <div>
                                <span class="ident__k">Jalur</span>
                                <span class="ident__v">{{ $pendaftar->jalur_label }}</span>
                            </div>
                            <div>
                                <span class="ident__k">Sekolah asal</span>
                                <span class="ident__v">{{ $pendaftar->sekolah_asal ?: '—' }}</span>
                            </div>
                            <div>
                                <span class="ident__k">Tanggal daftar</span>
                                <span class="ident__v">{{ $pendaftar->tanggal_daftar }}</span>
                            </div>
                        </div>

                        @if ($pendaftar->catatan)
                            <div class="alert alert--{{ $pendaftar->status_tone === 'danger' ? 'danger' : 'info' }} mt-4">
                                <strong>Catatan panitia:</strong> {{ $pendaftar->catatan }}
                            </div>
                        @endif
                    </div>
                @else
                    <div class="card">
                        <h2 class="card__title">Belum ada pendaftaran</h2>
                        <p class="card__desc mt-2">
                            Akunmu belum terhubung ke formulir SPMB. Kirim formulir dulu
                            agar bisa mengikuti asesmen dan seleksi.
                        </p>
                        <a href="{{ route('daftar') }}" class="btn btn--teal mt-4">Isi formulir pendaftaran</a>
                    </div>
                @endif

                {{-- ============ ASESMEN ============ --}}
                <div class="card mt-4">
                    <div class="card-head">
                        <h2 class="card__title">Asesmen</h2>
                        <span class="asesmen-progress">
                            {{ $selesaiCount }} / {{ $totalAsesmen }} selesai
                        </span>
                    </div>

                    <div class="asesmen-bar mt-3">
                        <span style="width:{{ $totalAsesmen ? round($selesaiCount / $totalAsesmen * 100) : 0 }}%"></span>
                    </div>

                    <div class="asesmen-list mt-4">
                        @foreach ($asesmen as $i => $r)
                            @php
                                $a = $r['a'];
                                $url = route('asesmen.' . $a->kode);
                                $state = $r['selesai'] ? 'selesai' : ($r['jalan'] ? 'jalan' : 'belum');
                            @endphp
                            <a href="{{ $url }}" class="asesmen-item asesmen-item--{{ $state }}">
                                <span class="asesmen-item__no">
                                    @if ($r['selesai'])
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                            <path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    @else
                                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                                    @endif
                                </span>

                                <span class="asesmen-item__body">
                                    <span class="asesmen-item__title">{{ $a->nama }}</span>
                                    <span class="asesmen-item__desc">
                                        @if ($r['selesai'])
                                            Selesai
                                            @if (! $a->is_skala)
                                                &middot; skor <strong>{{ $r['skor'] }}</strong>
                                                &middot; {{ $r['benar'] }} dari {{ $r['total'] }} benar
                                            @endif
                                            @if ($r['attempt']?->status === 'habis')
                                                &middot; waktu habis
                                            @endif
                                        @elseif ($r['jalan'])
                                            Sedang dikerjakan &middot; {{ $r['terjawab'] }} / {{ $r['total'] }} terjawab
                                        @else
                                            Belum dikerjakan &middot; {{ $a->jumlah_soal }} soal &middot; {{ $a->durasi_menit }} menit
                                        @endif
                                    </span>
                                </span>

                                <span class="asesmen-item__go">
                                    @if ($r['selesai'])
                                        <span class="asesmen-item__done">Selesai</span>
                                    @elseif ($r['jalan'])
                                        Lanjutkan &rarr;
                                    @else
                                        Mulai &rarr;
                                    @endif
                                </span>
                            </a>
                        @endforeach
                    </div>

                    {{-- Pintasan setelah semua selesai --}}
                    @if ($semuaSelesai)
                        <div class="asesmen-done-box mt-4">
                            <div>
                                <strong>Semua asesmen sudah selesai.</strong>
                                <p>
                                    @if ($rataSkor !== null)
                                        Rata-rata skormu <strong>{{ $rataSkor }}</strong>.
                                    @endif
                                    Lihat rincian jawaban dan profil minatmu.
                                </p>
                            </div>
                            <div class="asesmen-done-box__actions">
                                <a href="{{ route('asesmen.hasil') }}" class="btn btn--teal btn--sm">Lihat hasil</a>
                                @if ($sudahDiumumkan)
                                    <a href="{{ route('peserta.hasil') }}" class="btn btn--outline-soft btn--sm">Pengumuman</a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ============ PENGUMUMAN HASIL ============ --}}
                <div class="card mt-4" id="pengumuman">
                    <h2 class="card__title">Pengumuman hasil seleksi</h2>

                    @if ($sudahDiumumkan)
                        <div class="hasil-ringkas hasil-ringkas--{{ $hasil->status_tone }}">
                            <div class="hasil-ringkas__head">
                                <span class="badge badge--{{ $hasil->status_tone }}">{{ $hasil->status_label }}</span>
                                <span class="hasil-ringkas__tgl">{{ $hasil->tanggal_fmt }}</span>
                            </div>
                            <p class="hasil-ringkas__msg">{{ $hasil->status_pesan }}</p>
                            <a href="{{ route('peserta.hasil') }}" class="btn btn--teal btn--sm mt-3">
                                Buka pengumuman lengkap &rarr;
                            </a>
                        </div>
                    @elseif (! $pendaftar)
                        <p class="card__desc mt-2">Kirim formulir pendaftaran dulu.</p>
                    @elseif (! $semuaSelesai)
                        <p class="card__desc mt-2">
                            Hasil seleksi baru diumumkan setelah kamu menyelesaikan
                            seluruh asesmen. Sisa {{ $totalAsesmen - $selesaiCount }} asesmen lagi.
                        </p>
                    @else
                        <div class="menunggu-box mt-3">
                            <span class="menunggu-box__icon" aria-hidden="true">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <div>
                                <strong>Menunggu pengumuman</strong>
                                <p>
                                    Asesmenmu sudah lengkap. Panitia sedang menyusun hasil seleksi —
                                    hasil akan muncul di sini dan di halaman pengumuman.
                                </p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ============ BERKAS ============ --}}
                @if ($pendaftar)
                    <div class="card mt-4">
                        <h2 class="card__title">Berkas terunggah</h2>
                        @php $berkas = $pendaftar->berkasTerunggah(); @endphp

                        @if (empty($berkas))
                            <p class="card__desc mt-2">Belum ada berkas yang diunggah.</p>
                        @else
                            <ul class="berkas-mini">
                                @foreach ($berkas as $b)
                                    <li>
                                        <span class="berkas-mini__dot" aria-hidden="true"></span>
                                        <span>{{ $b['label'] }}</span>
                                        <a href="{{ $b['url'] }}" target="_blank" rel="noopener">Lihat</a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif

            </div>

            {{-- ============ SIDEBAR ============ --}}
            <aside class="dash-side">

                {{-- Tahapan --}}
                <div class="card">
                    <h2 class="card__title" style="font-size:var(--fs-sm);">Tahapan</h2>
                    <ol class="timeline">
                        @foreach ($tahap as [$t, $done])
                            <li class="timeline__item {{ $done ? 'is-done' : '' }}">
                                <span class="timeline__dot" aria-hidden="true"></span>
                                <span class="timeline__text">{{ $t }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Akun --}}
                <div class="card mt-4">
                    <h2 class="card__title" style="font-size:var(--fs-sm);">Akun</h2>
                    <div class="dash-akun mt-3">
                        <span class="dash-akun__k">Nama</span>
                        <span class="dash-akun__v">{{ $user->name }}</span>
                        <span class="dash-akun__k">Email</span>
                        <span class="dash-akun__v" style="word-break:break-all;">{{ $user->email }}</span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn--outline-soft btn--block btn--sm">Keluar</button>
                    </form>
                </div>

                {{-- Bantuan --}}
                <div class="card mt-4">
                    <h2 class="card__title" style="font-size:var(--fs-sm);">Butuh bantuan?</h2>
                    <p class="card__desc mt-2" style="font-size:12px;">
                        Hubungi panitia SPMB bila ada kendala.
                    </p>
                    <a href="{{ route('bantuan') }}" class="btn btn--outline-soft btn--block btn--sm mt-3">
                        Halaman bantuan
                    </a>
                </div>

            </aside>
        </div>
    </div>
</section>

@endsection
