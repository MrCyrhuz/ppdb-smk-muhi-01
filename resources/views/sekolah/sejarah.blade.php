@extends('layouts.sekolah')
@section('title', 'Sejarah')
@section('description', 'Sejarah singkat, visi, dan misi SMK Muhammadiyah 01 Kota Bekasi.')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Tentang sekolah</span>
        <h1 class="page-head__title">Sejarah, Visi &amp; Misi</h1>
        <p class="page-head__desc">Perjalanan dan arah pendidikan SMK Muhammadiyah 01 Kota Bekasi.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="sejarah sejarah--wide">
            <div class="sejarah__lead">
                <div class="section__label">Sejarah singkat</div>
                <h2 class="section__title">SMK Muhammadiyah 01 Bekasi</h2>
                @foreach ($sejarah['paragraf'] as $p)
                    <p class="sejarah__p">{{ $p }}</p>
                @endforeach
            </div>

            <ol class="sejarah__timeline">
                @foreach ($sejarah['tonggak'] as [$tahun, $judul, $ket])
                    <li class="sejarah__step">
                        <span class="sejarah__year">{{ $tahun }}</span>
                        <span class="sejarah__step-title">{{ $judul }}</span>
                        <span class="sejarah__step-desc">{{ $ket }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<section class="section section--white">
    <div class="container">
        <div class="visi">
            <div class="visi__box">
                <div class="section__label">Visi</div>
                <p class="visi__text">{{ $visi }}</p>
            </div>

            <div class="visi__box visi__box--list">
                <div class="section__label">Misi</div>
                <ol class="visi__list">
                    @foreach ($misi as $i => $m)
                        <li class="visi__item">
                            <span class="visi__no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $m }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>

        <div class="row-center row-wrap mt-8">
            <a href="{{ route('guru') }}" class="btn btn--outline-soft">Kenali guru kami</a>
            <a href="{{ route('spmb') }}" class="btn btn--teal">SPMB {{ \App\Support\Sekolah::tahunAjaran() }}</a>
        </div>
    </div>
</section>

@endsection
