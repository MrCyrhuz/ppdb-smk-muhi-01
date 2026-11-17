@extends('layouts.sekolah')
@section('title', 'Asesmen belum siap')

@section('content')

<section class="section">
    <div class="container container--narrow">
        <div class="card" style="text-align:center;padding:var(--s10);">
            <h1 class="card__title">{{ $a->nama }} belum siap</h1>
            <p class="card__desc mt-2">
                Bank soal untuk asesmen ini belum tersedia. Hubungi panitia SPMB
                agar asesmen dapat dibuka.
            </p>
            <a href="{{ route('dashboard') }}" class="btn btn--teal mt-6">Kembali ke dashboard</a>
        </div>
    </div>
</section>

@endsection
