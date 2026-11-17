@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')

@section('content')

<section class="section section--ink" style="padding-bottom:var(--s12);">
    <div class="container">
        <div class="section__label">Pendaftaran Online</div>
        <h1 class="section__title" style="color:#fff;">Formulir Pendaftaran</h1>
        <p class="section__desc" style="color:rgba(255,255,255,.6);">
            Tahun ajaran {{ \App\Support\Sekolah::tahunAjaran() }} — SMK Muhammadiyah 01 Kota Bekasi.
            Kolom bertanda <span class="text-green font-bold">*</span> wajib diisi.
        </p>
    </div>
</section>

<section class="section">
    <div class="container" style="max-width:960px;">

        @if (session('success'))
            <div class="alert alert--success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert--danger">
                Ada {{ $errors->count() }} isian yang perlu diperbaiki.
            </div>
        @endif

        <form method="POST" action="{{ route('daftar.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- DATA DIRI --}}
            <div class="card mb-4">
                <div class="section__label">Bagian 1</div>
                <h2 class="card__title" style="font-size:var(--fs-xl);">Data Diri</h2>

                <div class="grid-2 mt-6">
                    <div class="field">
                        <label class="field__label" for="nama">Nama Lengkap <span class="req">*</span></label>
                        <input class="input" type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Sesuai akta kelahiran">
                        @error('nama') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="nisn">NISN <span class="req">*</span></label>
                        <input class="input" type="text" id="nisn" name="nisn" value="{{ old('nisn') }}" required placeholder="10 digit" inputmode="numeric">
                        @error('nisn') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="email">Email Aktif <span class="req">*</span></label>
                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                        @error('email') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="telepon">Nomor WhatsApp <span class="req">*</span></label>
                        <input class="input" type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" required placeholder="0812 xxxx xxxx" inputmode="tel">
                        @error('telepon') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="jenis_kelamin">Jenis Kelamin <span class="req">*</span></label>
                        <select class="select" id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="sekolah_asal">Sekolah Asal <span class="req">*</span></label>
                        <input class="input" type="text" id="sekolah_asal" name="sekolah_asal" value="{{ old('sekolah_asal') }}" required placeholder="Nama SMP/MTs asal">
                        @error('sekolah_asal') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="field" style="margin-bottom:0;">
                    <label class="field__label" for="alamat">Alamat Domisili <span class="req">*</span></label>
                    <textarea class="textarea" id="alamat" name="alamat" required placeholder="Jalan, RT/RW, kelurahan, kecamatan, kota">{{ old('alamat') }}</textarea>
                    @error('alamat') <div class="field__error">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- PILIHAN --}}
            <div class="card mb-4">
                <div class="section__label">Bagian 2</div>
                <h2 class="card__title" style="font-size:var(--fs-xl);">Pilihan Jurusan &amp; Gelombang</h2>

                <div class="grid-2 mt-6">
                    <div class="field">
                        <label class="field__label" for="jurusan">Kompetensi Keahlian <span class="req">*</span></label>
                        <select class="select" id="jurusan" name="jurusan" required>
                            <option value="">Pilih jurusan</option>
                            <option value="tjkt" @selected(old('jurusan') === 'tjkt')>Teknik Jaringan Komputer &amp; Telekomunikasi</option>
                            <option value="manajemen" @selected(old('jurusan') === 'manajemen')>Manajemen Perkantoran &amp; Layanan Bisnis</option>
                        </select>
                        @error('jurusan') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="jalur">Gelombang Pendaftaran <span class="req">*</span></label>
                        @php
                            $semuaGelombang = \App\Models\Gelombang::periodeIni();
                            $adaYangDibuka  = \App\Models\Gelombang::yangDibuka()->isNotEmpty();
                        @endphp

                        @if ($adaYangDibuka)
                            <select class="select" id="jalur" name="jalur" required>
                                <option value="">Pilih gelombang</option>
                                @foreach ($semuaGelombang as $g)
                                    <option value="{{ $g->kode }}"
                                            @selected(old('jalur') === $g->kode)
                                            @disabled($g->status() !== 'dibuka')>
                                        {{ $g->nama }} ({{ $g->rentang }})@if ($g->benefit) — {{ $g->benefit }}@endif
                                        @if ($g->status() === 'belum') — belum dibuka
                                        @elseif ($g->status() === 'ditutup') — ditutup
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <small style="color:#777;">
                                Hanya gelombang yang sedang dibuka dapat dipilih.
                                Gelombang yang belum atau sudah lewat tampil nonaktif.
                            </small>
                        @else
                            {{-- Tidak ada gelombang yang dibuka: form dikunci. --}}
                            <div class="alert alert--danger" style="margin-bottom:8px;">
                                <strong>Pendaftaran sedang ditutup.</strong>
                                Belum ada gelombang yang dibuka, atau seluruh gelombang
                                untuk periode ini sudah berakhir.
                            </div>
                            <select class="select" id="jalur" name="jalur" disabled>
                                <option value="">Tidak ada gelombang aktif</option>
                            </select>
                            <small style="color:#777;">
                                Jadwal gelombang berikutnya dapat dilihat di halaman
                                <a href="{{ route('spmb') }}">SPMB</a>.
                            </small>
                        @endif
                        @error('jalur') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- BERKAS --}}
            <div class="card mb-6">
                <div class="section__label">Bagian 3</div>
                <h2 class="card__title" style="font-size:var(--fs-xl);">Unggah Berkas</h2>
                <p class="card__desc mt-2">Format PDF/JPG/PNG, maksimal 2 MB per berkas.</p>

                <div class="grid-2 mt-6">
                    @foreach ([
                        ['berkas_raport', 'Raport Semester 1–5', 'Gabungkan menjadi satu PDF'],
                        ['berkas_kk',     'Kartu Keluarga (KK)', null],
                        ['berkas_akta',   'Akta Kelahiran',      null],
                        ['berkas_foto',   'Pas Foto 3×4',        'Latar merah'],
                    ] as [$name, $label, $hint])
                        <div class="field">
                            <label class="field__label" for="{{ $name }}">{{ $label }}</label>
                            <input class="input berkas-input" type="file" id="{{ $name }}" name="{{ $name }}"
                                   accept=".pdf,.jpg,.jpeg,.png" data-berkas>
                            <div class="berkas-info" data-berkas-info hidden></div>
                            @if ($hint)
                                <div class="field__hint">{{ $hint }}</div>
                            @endif
                            @error($name) <div class="field__error">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ==================== BAGIAN 4: AKUN ==================== --}}
            <div class="card mt-4">
                <div class="section__label">Bagian 4</div>
                <h2 class="card__title" style="font-size:var(--fs-xl);">Akun Peserta</h2>
                <p class="card__desc mt-2">
                    Buat kata sandi untuk masuk ke dashboard peserta dan memantau
                    status pendaftaran serta hasil asesmen.
                </p>

                <div class="grid-2 mt-6">
                    <div class="field">
                        <label class="field__label" for="password">
                            Kata sandi <span class="req">*</span>
                        </label>
                        <input class="input" type="password" id="password" name="password"
                               required minlength="8" autocomplete="new-password"
                               placeholder="Minimal 8 karakter">
                        <div class="field__hint">Gunakan kombinasi huruf dan angka.</div>
                        @error('password') <div class="field__error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="password_confirmation">
                            Ulangi kata sandi <span class="req">*</span>
                        </label>
                        <input class="input" type="password" id="password_confirmation"
                               name="password_confirmation" required minlength="8"
                               autocomplete="new-password" placeholder="Ketik ulang kata sandi">
                        @error('password_confirmation') <div class="field__error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="row-wrap" style="justify-content:flex-end;">
                <a href="{{ route('home') }}" class="btn btn--outline">Batal</a>
                <button type="submit" class="btn btn--primary">Kirim Pendaftaran</button>
            </div>

        </form>
    </div>
</section>


@push('scripts')
<script>
(function () {
    // Umpan balik saat berkas dipilih: nama + ukuran, dan peringatan bila terlalu besar.
    var MAKS = 2048;   // KB (2 MB)

    document.querySelectorAll('[data-berkas]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var box = inp.parentElement.querySelector('[data-berkas-info]');
            if (!box) return;

            var f = inp.files && inp.files[0];
            if (!f) {
                box.hidden = true;
                inp.classList.remove('is-ok', 'is-bad');
                return;
            }

            var kb   = Math.round(f.size / 1024);
            var ukur = kb >= 1024 ? (kb / 1024).toFixed(1) + ' MB' : kb + ' KB';
            var besar = kb > MAKS;
            var tipe  = (f.name.split('.').pop() || '').toUpperCase();

            box.hidden = false;
            box.className = 'berkas-info ' + (besar ? 'is-bad' : 'is-ok');
            box.innerHTML = '<span class="berkas-info__name">' + f.name + '</span>'
                          + '<span class="berkas-info__meta">' + tipe + ' &middot; ' + ukur
                          + (besar ? ' — melebihi batas 2 MB' : ' — siap diunggah') + '</span>';

            inp.classList.toggle('is-ok', !besar);
            inp.classList.toggle('is-bad', besar);
        });
    });
})();
</script>
@endpush
@endsection
