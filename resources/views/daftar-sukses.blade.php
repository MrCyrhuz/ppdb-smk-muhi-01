@extends('layouts.sekolah')
@section('title', 'Pendaftaran Terkirim')

@section('content')

<section class="section">
    <div class="container container--narrow">

        <div class="sukses">
            <span class="sukses__icon" aria-hidden="true">
                <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>

            <h1 class="sukses__title">Pendaftaran berhasil dikirim</h1>
            <p class="sukses__desc">
                Terima kasih, <strong>{{ $pendaftar->nama }}</strong>. Data kamu sudah kami terima
                dan akan diverifikasi oleh panitia PPDB {{ $pendaftar->tahun_ajaran }}.
            </p>

            <div class="sukses__nomor">
                <span class="sukses__nomor-label">Nomor pendaftaran</span>
                <span class="sukses__nomor-value">{{ $pendaftar->nomor }}</span>
                <span class="sukses__nomor-hint">
                    Simpan nomor ini untuk mengecek status pendaftaran.
                </span>
            </div>

            <dl class="sukses__meta">
                <div><dt>Jurusan</dt><dd>{{ $pendaftar->jurusan_panjang }}</dd></div>
                <div><dt>Jalur</dt><dd>{{ $pendaftar->jalur_label }}</dd></div>
                <div><dt>Status</dt><dd><span class="badge badge--{{ $pendaftar->status_tone }}">{{ $pendaftar->status_label }}</span></dd></div>
                <div><dt>Tanggal daftar</dt><dd>{{ $pendaftar->tanggal_daftar }}</dd></div>
            </dl>

            <div class="sukses__actions">
                <a href="{{ route('login') }}" class="btn btn--teal">Masuk ke dashboard peserta</a>
                <a href="{{ route('home') }}" class="btn btn--outline-soft">Kembali ke beranda</a>
            </div>

            <p class="sukses__note">
                Cek email <strong>{{ $pendaftar->email }}</strong> secara berkala untuk informasi selanjutnya.
                Bila ada pertanyaan, hubungi panitia melalui
                <a href="https://wa.me/6281222863006" target="_blank" rel="noopener">WhatsApp BKK/Panitia</a>.
            </p>
        </div>

    </div>
</section>

@endsection
