@extends('layouts.sekolah')
@section('title', 'Bursa Kerja Khusus (BKK)')

@section('content')

<section class="page-head page-head--dark">
    <div class="container">
        <span class="page-head__label">Bursa Kerja Khusus</span>
        <h1 class="page-head__title">Lowongan kerja untuk lulusan</h1>
        <p class="page-head__desc">
            Informasi lowongan dari mitra industri SMK Muhammadiyah 01 Kota Bekasi.
            {{ $totalAktif }} lowongan sedang dibuka.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">

        {{-- ============ FILTER ============ --}}
        <form method="GET" class="bkk-filter">
            <div class="bkk-filter__row">
                <div class="bkk-filter__search">
                    <input type="search" name="q" value="{{ $q }}"
                           placeholder="Cari posisi, perusahaan, atau kata kunci…">
                </div>

                <select name="lokasi" class="bkk-filter__select">
                    <option value="semua">Semua lokasi</option>
                    @foreach ($lokasiList as $l)
                        <option value="{{ $l }}" @selected($lokasi === $l)>{{ $l }}</option>
                    @endforeach
                </select>

                <select name="jenis" class="bkk-filter__select">
                    <option value="semua">Semua jenis</option>
                    @foreach ($jenisList as $j)
                        <option value="{{ $j }}" @selected($jenis === $j)>{{ $j }}</option>
                    @endforeach
                </select>

                <select name="didik" class="bkk-filter__select">
                    <option value="semua">Semua pendidikan</option>
                    @foreach ($didikList as $d)
                        <option value="{{ $d }}" @selected($didik === $d)>{{ $d }}</option>
                    @endforeach
                </select>

                <select name="gaji" class="bkk-filter__select">
                    <option value="semua">Semua gaji</option>
                    <option value="2000000" @selected($gaji === '2000000')>≥ Rp2 juta</option>
                    <option value="3000000" @selected($gaji === '3000000')>≥ Rp3 juta</option>
                    <option value="4000000" @selected($gaji === '4000000')>≥ Rp4 juta</option>
                    <option value="5000000" @selected($gaji === '5000000')>≥ Rp5 juta</option>
                </select>

                <button type="submit" class="btn btn--teal">Cari</button>
                @if ($q !== '' || $lokasi !== 'semua' || $jenis !== 'semua' || $didik !== 'semua' || $gaji !== 'semua')
                    <a href="{{ route('bkk') }}" class="btn btn--outline-soft">Reset</a>
                @endif
            </div>
        </form>

        <p class="bkk-count">
            Menampilkan <strong>{{ $lowongan->count() }}</strong> dari
            <strong>{{ $lowongan->total() }}</strong> lowongan
        </p>

        {{-- ============ DAFTAR LOWONGAN ============ --}}
        @if ($lowongan->isEmpty())
            <div class="bkk-empty">
                <div class="bkk-empty__icon">
                    <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7" stroke-linecap="round"/>
                        <path d="M20 20l-3.5-3.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <h2 class="bkk-empty__title">Tidak ada lowongan yang cocok</h2>
                <p class="bkk-empty__desc">
                    Coba ubah kata kunci atau kosongkan filter untuk melihat semua lowongan.
                </p>
                <a href="{{ route('bkk') }}" class="btn btn--teal mt-5">Hapus semua filter</a>
            </div>
        @else
            <div class="bkk-list">
                @foreach ($lowongan as $v)
                    @include('partials.lowongan-card', ['v' => $v])
                @endforeach
            </div>

            <div class="bkk-pager">{{ $lowongan->links() }}</div>
        @endif

        {{-- ============ INFO BKK ============ --}}
        <div class="bkk-info">
            <div class="bkk-info__col">
                <h2 class="bkk-info__title">Tentang BKK sekolah</h2>
                <p class="bkk-info__text">
                    Bursa Kerja Khusus (BKK) SMK Muhammadiyah 01 Kota Bekasi menjembatani
                    lulusan dengan dunia industri. Kami bekerja sama dengan perusahaan mitra
                    untuk menyalurkan tenaga kerja terampil dari jurusan TJKT dan MPLB.
                </p>
                <ul class="bkk-info__list">
                    <li>Pendampingan penyusunan CV dan surat lamaran</li>
                    <li>Pelatihan wawancara kerja</li>
                    <li>Penyaluran ke perusahaan mitra</li>
                    <li>Pemantauan masa kerja awal</li>
                </ul>
            </div>

            <div class="bkk-info__col bkk-info__col--panel">
                <h2 class="bkk-info__title">Butuh bantuan?</h2>
                <p class="bkk-info__text">
                    Hubungi koordinator BKK untuk pertanyaan seputar lowongan
                    atau pendaftaran kerja.
                </p>

                <div class="bkk-contact">
                    @foreach (\App\Support\Sekolah::contacts() as $k)
                        @php
                            $telp = preg_replace('/[^0-9]/', '', $k['phone'] ?? '');
                            $wa   = $telp && str_starts_with($telp, '0') ? '62' . substr($telp, 1) : $telp;
                        @endphp
                        <a href="https://wa.me/{{ $wa }}?text={{ urlencode('Assalamualaikum, saya ingin bertanya tentang lowongan BKK.') }}"
                           target="_blank" rel="noopener" class="bkk-contact__item">
                            <span class="bkk-contact__icon">
                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2m5.8 14.16c-.25.7-1.44 1.34-2 1.42-.51.08-1.16.11-1.87-.12-.43-.14-.99-.32-1.7-.63-2.99-1.29-4.94-4.3-5.09-4.5-.15-.2-1.22-1.62-1.22-3.09s.77-2.19 1.05-2.49c.27-.3.59-.37.79-.37l.57.01c.18.01.43-.07.67.51.25.6.84 2.07.91 2.22.08.15.13.32.02.52-.1.2-.15.32-.3.5l-.45.52c-.15.15-.31.31-.13.61.18.3.79 1.3 1.69 2.11 1.16 1.03 2.13 1.35 2.44 1.5.3.15.48.13.66-.08.18-.2.76-.89.96-1.19.2-.3.4-.25.68-.15.27.1 1.74.82 2.04.97.3.15.5.22.57.35.08.12.08.72-.17 1.42"/>
                                </svg>
                            </span>
                            <span>
                                <strong>{{ $k['name'] }}</strong>
                                <small>{{ $k['phone'] ?? '' }}</small>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</section>

@endsection
