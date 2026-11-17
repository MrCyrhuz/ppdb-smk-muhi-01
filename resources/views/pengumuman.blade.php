@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')

<section class="section section--ink" style="padding-bottom:var(--s12);">
    <div class="container">
        <div class="section__label">Pengumuman Resmi</div>
        <h1 class="section__title" style="color:#fff;">Cek Status Pendaftaran</h1>
        <p class="section__desc" style="color:rgba(255,255,255,.6);">
            Masukkan nomor pendaftaran untuk melihat status verifikasi dan hasil seleksi.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="grid-2" style="align-items:start;">

            {{-- Cek nomor --}}
            <div class="card">
                <div class="card__label">Cek Nomor Pendaftaran</div>
                <form method="GET" action="{{ route('pengumuman') }}" class="mt-4">
                    <div class="field">
                        <label class="field__label" for="no">Nomor Pendaftaran</label>
                        <input class="input" type="text" id="no" name="no"
                               placeholder="cth: SPMB-2027-0001"
                               value="{{ request('no') }}">
                        <div class="field__hint">Nomor dikirim ke email setelah pendaftaran dikirim.</div>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Cek Sekarang</button>
                </form>

                @if (request('no'))
                    <div style="margin-top:var(--s5);padding:var(--s4);background:var(--surface-2);border-radius:var(--r-md);">
                        <div class="row-between mb-2">
                            <span class="text-xs font-bold uppercase">{{ request('no') }}</span>
                            <span class="badge badge--warning">Menunggu</span>
                        </div>
                        <p class="text-xs text-muted">
                            Status akan diperbarui setelah proses verifikasi panitia selesai.
                        </p>
                    </div>
                @endif
            </div>

            {{-- Daftar pengumuman --}}
            <div>
                <div class="card__label" style="margin-bottom:var(--s3);">Pengumuman Terbaru</div>

                @foreach ([
                    ['Pembukaan SPMB Gelombang 1', 'Pendaftaran gelombang 1 resmi dibuka mulai 31 Oktober 2026 untuk seluruh kompetensi keahlian.', '31 Okt 2026', 'success'],
                    ['Diskon Biaya Gelombang 1', 'Peserta gelombang 1 mendapatkan potongan biaya pendidikan sebesar 10%.', '31 Okt 2026', 'info'],
                    ['Jadwal Tes CBT Gelombang 1', 'Tes berbasis komputer dilaksanakan di lab SMK. Jadwal per peserta akan diumumkan.', '1 Nov 2026', 'warning'],
                ] as [$title, $body, $date, $tone])
                    <article class="card mb-4">
                        <div class="row-between mb-2">
                            <span class="badge badge--{{ $tone }}">{{ $date }}</span>
                        </div>
                        <h3 class="card__title">{{ $title }}</h3>
                        <p class="card__desc">{{ $body }}</p>
                    </article>
                @endforeach
            </div>

        </div>

    </div>
</section>

@endsection
