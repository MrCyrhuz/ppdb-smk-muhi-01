@extends('layouts.app')

@section('title', 'Kontak Panitia')

@section('content')

<section class="section section--ink" style="padding-bottom:var(--s12);">
    <div class="container">
        <div class="section__label">Hubungi Kami</div>
        <h1 class="section__title" style="color:#fff;">Butuh Bantuan?<br>Kontak Panitia</h1>
        <p class="section__desc" style="color:rgba(255,255,255,.6);">
            Tim panitia SPMB siap membantu pertanyaan seputar pendaftaran,
            berkas, maupun biaya pendidikan.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid-2" style="align-items:start;">

            {{-- Kontak --}}
            <div class="card">
                <div class="card__label">Kontak Resmi</div>

                <div class="mt-4" style="display:flex;flex-direction:column;gap:var(--s4);">
                    @foreach ([
                        ['Telepon', '(021) 88346410', 'M11 2a9 9 0 1 0 0 18h.5v-2H11a7 7 0 1 1 0-14h6.5v14a2 2 0 1 1-4 0V11a1 1 0 1 1 2 0v3'],
                        ['WhatsApp', '0812 3456 7890', 'M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2Z'],
                        ['Email', 'spmb@smkmuhammadiyah01bekasi.sch.id', 'M3 6h18v12H3z M3 6l9 7 9-7'],
                        ['Alamat', 'Jl. Bhakti I No.2, Teluk Pucung, Bekasi Utara, Kota Bekasi 17144', 'M12 22s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z M12 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z'],
                        ['Jam Layanan', 'Senin–Jumat, 07.30–15.30 WIB', 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z M12 7v5l3 2'],
                    ] as [$label, $value, $path])
                        <div class="row" style="align-items:flex-start;gap:var(--s3);">
                            <span style="width:38px;height:38px;border-radius:var(--r-sm);background:var(--green-soft);display:grid;place-items:center;flex-shrink:0;">
                                <svg width="17" height="17" fill="none" stroke="var(--green-dark)" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="{{ $path }}"/>
                                </svg>
                            </span>
                            <div style="min-width:0;">
                                <div class="text-xs font-bold uppercase text-muted" style="letter-spacing:.07em;">{{ $label }}</div>
                                <div class="text-sm font-bold mt-1" style="word-break:break-word;">{{ $value }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Form --}}
            <div class="card">
                <div class="card__label">Kirim Pesan</div>
                <form method="POST" action="#" class="mt-4">
                    @csrf
                    <div class="field">
                        <label class="field__label" for="k_nama">Nama</label>
                        <input class="input" type="text" id="k_nama" name="nama" placeholder="Nama lengkap">
                    </div>
                    <div class="field">
                        <label class="field__label" for="k_email">Email</label>
                        <input class="input" type="email" id="k_email" name="email" placeholder="nama@email.com">
                    </div>
                    <div class="field">
                        <label class="field__label" for="k_pesan">Pesan</label>
                        <textarea class="textarea" id="k_pesan" name="pesan" placeholder="Tulis pertanyaanmu…"></textarea>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Kirim Pesan</button>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection
