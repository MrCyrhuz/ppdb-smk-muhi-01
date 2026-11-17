@extends('layouts.app')

@section('title', 'Informasi Pendaftaran')

@section('content')

{{-- Header halaman --}}
<section class="section section--ink" style="padding-bottom:var(--s12);">
    <div class="container">
        <div class="section__label">Informasi Resmi</div>
        <h1 class="section__title" style="color:#fff;">Informasi Pendaftaran</h1>
        <p class="section__desc" style="color:rgba(255,255,255,.6);">
            Ketentuan, jadwal, dan syarat lengkap SPMB SMK Muhammadiyah 01 Kota Bekasi
            tahun ajaran {{ \App\Support\Sekolah::tahunAjaran() }}.
        </p>
    </div>
</section>

{{-- Jadwal --}}
<section class="section">
    <div class="container">
        <div class="grid-2" style="align-items:start;">

            <div class="card">
                <div class="section__label">Jadwal</div>
                <div class="jadwal-list mt-4">
                    @foreach ([
                        ['G1', 'Gelombang 1 — Diskon 10%', '31 Okt 2026 – 31 Des 2026', 'success', 'Buka'],
                        ['G2', 'Gelombang 2 — Diskon 5%',  '1 Jan 2027 – 28 Feb 2027',  'warning', 'Segera'],
                        ['G3', 'Gelombang 3',               '1 Mar 2027 – 30 Apr 2027', 'info',    'Mendatang'],
                        ['✓',  'Pengumuman Hasil',          'Mei 2027',                  'dark',    '—'],
                    ] as [$g, $title, $date, $tone, $label])
                        <div class="jadwal-item">
                            <div class="jadwal-item__g" @if($g === '✓') style="background:var(--green);" @endif>{{ $g }}</div>
                            <div class="jadwal-item__body">
                                <div class="jadwal-item__title">{{ $title }}</div>
                                <div class="jadwal-item__date">{{ $date }}</div>
                            </div>
                            @if($label !== '—')
                                <span class="badge badge--{{ $tone }}">{{ $label }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="section__label">Syarat Umum</div>
                <ul class="mt-4" style="display:flex;flex-direction:column;gap:var(--s3);">
                    @foreach ([
                        'Lulusan SMP/MTs sederajat',
                        'Berusia maksimal 21 tahun pada 1 Juli 2027',
                        'Memiliki NISN aktif',
                        'Berdomisili di wilayah penerimaan',
                        'Menyerahkan berkas persyaratan lengkap',
                    ] as $item)
                        <li class="row" style="gap:var(--s3);align-items:flex-start;">
                            <span style="width:20px;height:20px;border-radius:50%;background:var(--green-soft);display:grid;place-items:center;flex-shrink:0;margin-top:1px;">
                                <svg width="11" height="11" fill="none" stroke="var(--green-dark)" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span class="text-sm">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="card">
                <div class="section__label">Dokumen Wajib</div>
                <ul class="mt-4" style="display:flex;flex-direction:column;gap:var(--s3);">
                    @foreach ([
                        'Akta Kelahiran',
                        'Kartu Keluarga (KK)',
                        'Raport semester 1–5',
                        'Pas foto 3×4 latar merah',
                        'Ijazah / Surat Keterangan Lulus',
                    ] as $i => $item)
                        <li class="row" style="gap:var(--s3);align-items:flex-start;">
                            <span style="width:20px;height:20px;border-radius:6px;background:var(--surface-2);display:grid;place-items:center;flex-shrink:0;font-size:10px;font-weight:900;color:var(--muted);margin-top:1px;">{{ $i + 1 }}</span>
                            <span class="text-sm">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="card">
                <div class="section__label">Kompetensi Keahlian</div>
                @foreach ([
                    ['Teknik TJKT', 'chip', 'Teknik Jaringan Komputer & Telekomunikasi', 'Jaringan, server, fiber optik, dan pemrograman dasar.'],
                    ['MPLB', 'chip chip--light', 'Manajemen Perkantoran & Layanan Bisnis', 'Administrasi, kearsipan digital, dan kewirausahaan.'],
                ] as [$tag, $cls, $title, $desc])
                    <div class="mt-4" style="padding:var(--s4);background:var(--surface-2);border-radius:var(--r-md);">
                        <span class="{{ $cls }}">{{ $tag }}</span>
                        <div class="text-sm font-bold mt-3">{{ $title }}</div>
                        <div class="text-xs text-muted mt-1">{{ $desc }}</div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>

{{-- Guru lengkap --}}
<section class="section section--white" id="guru">
    <div class="container">
        <div class="section__head section__head--center">
            <div class="section__label">Tenaga Pendidik</div>
            <h2 class="section__title">Guru yang Mendampingi Langkahmu</h2>
            <p class="section__desc">
                {{ count($teachers) }} pendidik dan tenaga kependidikan SMK Muhammadiyah 01 Kota Bekasi.
            </p>
        </div>

        @include('partials.guru-grid', ['teachers' => $teachers])
    </div>
</section>

{{-- CTA --}}
<section class="section">
    <div class="container text-center">
        <h2 class="section__title">Sudah Siap Mendaftar?</h2>
        <div class="row-center row-wrap mt-6">
            <a href="{{ route('daftar') }}" class="btn btn--primary btn--lg">Daftar Sekarang</a>
            <a href="{{ route('kontak') }}" class="btn btn--outline btn--lg">Tanya Panitia</a>
        </div>
    </div>
</section>

@endsection
