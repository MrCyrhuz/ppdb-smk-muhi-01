@extends('layouts.sekolah')

@section('title', 'Pengumuman Hasil Seleksi')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Pengumuman</span>
        <h1 class="page-head__title">Hasil seleksi SPMB</h1>
        <p class="page-head__desc">
            {{ \App\Support\Sekolah::NAMA }} &middot; Tahun ajaran {{ \App\Support\Sekolah::TAHUN_AJARAN }}
        </p>
    </div>
</section>

<section class="section">
    <div class="container container--narrow">

        @if (! $pendaftar)
            <div class="card" style="text-align:center;padding:var(--s9);">
                <h2 class="card__title">Belum ada pendaftaran</h2>
                <p class="card__desc mt-2">
                    Akunmu belum terhubung ke formulir SPMB, jadi belum ada hasil seleksi.
                </p>
                <a href="{{ route('daftar') }}" class="btn btn--teal mt-5">Isi formulir pendaftaran</a>
            </div>

        @elseif (! $hasil || ! $hasil->sudah_diumumkan)
            <div class="card pengumuman-tunggu">
                <span class="pengumuman-tunggu__icon" aria-hidden="true">
                    <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2" stroke-linecap="round"/>
                    </svg>
                </span>

                <h2 class="pengumuman-tunggu__title">Hasil belum diumumkan</h2>
                <p class="pengumuman-tunggu__desc">
                    Panitia belum mempublikasikan hasil seleksi untuk nomor pendaftaran
                    <strong>{{ $pendaftar->nomor }}</strong>. Halaman ini akan berubah
                    otomatis begitu hasilnya diumumkan.
                </p>

                <div class="pengumuman-tunggu__info">
                    <div>
                        <span>Nama</span>
                        <strong>{{ $pendaftar->nama }}</strong>
                    </div>
                    <div>
                        <span>Nomor pendaftaran</span>
                        <strong>{{ $pendaftar->nomor }}</strong>
                    </div>
                    <div>
                        <span>Status berkas</span>
                        <strong>{{ $pendaftar->status_label }}</strong>
                    </div>
                </div>

                <div class="pengumuman-tunggu__actions">
                    <a href="{{ route('dashboard') }}" class="btn btn--outline-soft">Kembali ke dashboard</a>
                    <a href="{{ route('asesmen.hasil') }}" class="btn btn--teal">Lihat hasil asesmen</a>
                </div>
            </div>

        @else
            {{-- ============ HASIL DIUMUMKAN ============ --}}
            <div class="hasil-card hasil-card--{{ $hasil->status_tone }}">

                <div class="hasil-card__top">
                    <span class="hasil-card__badge">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Diumumkan {{ $hasil->tanggal_fmt }}
                    </span>

                    <span class="hasil-card__status">{{ $hasil->status_label }}</span>
                </div>

                <h2 class="hasil-card__title">
                    @if ($hasil->status === 'lulus')
                        Selamat, {{ explode(' ', trim($pendaftar->nama))[0] }}!
                    @elseif ($hasil->status === 'cadangan')
                        Kamu masuk daftar cadangan
                    @elseif ($hasil->status === 'tidak_lulus')
                        Terima kasih atas partisipasimu
                    @else
                        Hasil seleksi
                    @endif
                </h2>

                <p class="hasil-card__pesan">{{ $hasil->status_pesan }}</p>

                @if ($hasil->catatan)
                    <div class="hasil-card__catatan">
                        <strong>Catatan panitia</strong>
                        <p>{{ $hasil->catatan }}</p>
                    </div>
                @endif

                <dl class="hasil-facts">
                    <div>
                        <dt>Nama</dt>
                        <dd>{{ $pendaftar->nama }}</dd>
                    </div>
                    <div>
                        <dt>Nomor pendaftaran</dt>
                        <dd>{{ $pendaftar->nomor }}</dd>
                    </div>
                    <div>
                        <dt>NISN</dt>
                        <dd>{{ $pendaftar->nisn }}</dd>
                    </div>
                    <div>
                        <dt>Jurusan pilihan</dt>
                        <dd>{{ $pendaftar->jurusan_label }}</dd>
                    </div>
                    @if ($hasil->jurusan_diterima)
                        <div>
                            <dt>Diterima di</dt>
                            <dd><strong>{{ $hasil->jurusan_diterima }}</strong></dd>
                        </div>
                    @endif
                    @if ($hasil->skor_akhir !== null)
                        <div>
                            <dt>Nilai akhir</dt>
                            <dd><strong>{{ $hasil->skor_akhir }}</strong></dd>
                        </div>
                    @endif
                    @if ($hasil->peringkat)
                        <div>
                            <dt>Peringkat</dt>
                            <dd>{{ $hasil->peringkat }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt>Jalur</dt>
                        <dd>{{ $pendaftar->jalur_label }}</dd>
                    </div>
                </dl>

                {{-- Langkah lanjutan --}}
                @if ($hasil->status === 'lulus')
                    <div class="hasil-card__next">
                        <h3>Langkah selanjutnya</h3>
                        <ol class="hasil-steps">
                            <li>Cetak halaman pengumuman ini sebagai bukti diterima.</li>
                            <li>Lakukan <strong>daftar ulang</strong> ke kantor sekolah pada hari kerja, pukul 08.00–14.00 WIB.</li>
                            <li>Bawa fotokopi ijazah, KK, akta kelahiran, dan pas foto 3×4 sebanyak 2 lembar.</li>
                            <li>Hubungi panitia bila ada pertanyaan.</li>
                        </ol>

                        <div class="hasil-card__actions">
                            <button type="button" class="btn btn--teal" onclick="window.print()">
                                Cetak pengumuman
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn--outline-soft">Kembali ke dashboard</a>
                        </div>
                    </div>
                @else
                    <div class="hasil-card__actions">
                        <a href="{{ route('dashboard') }}" class="btn btn--teal">Kembali ke dashboard</a>
                        @if ($hasil->status === 'cadangan')
                            <a href="{{ route('asesmen.hasil') }}" class="btn btn--outline-soft">Lihat hasil asesmen</a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Hasil asesmen ringkas --}}
            <div class="card mt-4">
                <h2 class="card__title">Hasil asesmen</h2>
                <p class="card__desc mt-2">
                    Asesmen menjadi salah satu pertimbangan seleksi.
                </p>
                <a href="{{ route('asesmen.hasil') }}" class="btn btn--outline-soft btn--sm mt-3">
                    Lihat rincian asesmen
                </a>
            </div>
        @endif

    </div>
</section>

@endsection
