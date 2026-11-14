@extends('layouts.sekolah')
@section('title', 'Artikel & Informasi')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Informasi</span>
        <h1 class="page-head__title">Artikel &amp; Kegiatan</h1>
        <p class="page-head__desc">Kabar terbaru dari SMK Muhammadiyah 01 Kota Bekasi.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="artikel-grid artikel-grid--all">
            @foreach ($articles as $article)
                @include('partials.artikel-card', ['article' => $article, 'tag' => 'h2'])
            @endforeach
        </div>
    </div>
</section>

@endsection
