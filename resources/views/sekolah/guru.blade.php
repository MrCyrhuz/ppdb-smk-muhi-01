@extends('layouts.sekolah')
@section('title', 'Guru & Tenaga Kependidikan')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Keluarga besar</span>
        <h1 class="page-head__title">Guru &amp; Tenaga Kependidikan</h1>
        <p class="page-head__desc">
            {{ count($teachers) }} pendidik dan tenaga kependidikan SMK Muhammadiyah 01 Kota Bekasi.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        @include('partials.guru-grid', ['teachers' => $teachers])
    </div>
</section>

<section class="section section--white">
    <div class="container text-center">
        <h2 class="section__title">Ingin belajar bersama mereka?</h2>
        <p class="section__desc section__head--center">Bergabunglah melalui SPMB {{ \App\Support\Sekolah::tahunAjaran() }}.</p>
        <div class="row-center row-wrap mt-6">
            <a href="{{ route('spmb') }}" class="btn btn--teal">Lihat SPMB</a>
            <a href="{{ route('daftar') }}" class="btn btn--outline-soft">Daftar sekarang</a>
        </div>
    </div>
</section>

@endsection
