@extends('layouts.admin')

@php $isEdit = $mode === 'edit'; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Soal')
@section('page_title', ($isEdit ? 'Edit Soal' : 'Tambah Soal'))
@section('page_subtitle', $asesmen->nama . ' · ' . $asesmen->labelJenis())

@section('content')

@if ($errors->any())
    <div class="alert alert--danger">
        <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki:</strong>
        <ul style="margin-top:6px;padding-left:16px;list-style:disc;">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ $isEdit
            ? route('spmb.bank-soal.update-soal', [$asesmen, $soal])
            : route('spmb.bank-soal.store', $asesmen) }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card">
        <div style="display:grid;grid-template-columns:120px 1fr;gap:16px;">

            <div class="field">
                <label class="field__label" for="no">Nomor <span class="req">*</span></label>
                <input class="input" type="number" id="no" name="no" min="1" required
                       value="{{ old('no', $soal->no) }}">
                @error('no') <div class="field__error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="teks">Teks Soal <span class="req">*</span></label>
                <textarea class="input" id="teks" name="teks" rows="5" required
                          maxlength="2000"
                          placeholder="Tulis pertanyaan lengkap di sini…">{{ old('teks', $soal->teks) }}</textarea>
                @error('teks') <div class="field__error">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>

    {{-- Pilihan jawaban --}}
    <div class="card" x-data>
        <h3 class="card__title" style="margin-bottom:4px;">Pilihan Jawaban</h3>
        <p style="color:#666;font-size:.87rem;margin:0 0 14px;">
            @if ($asesmen->jenis === 'skala')
                Untuk Minat Bakat, pilihan biasanya berupa skala (mis. Sangat Setuju … Sangat Tidak Setuju).
                Tidak ada jawaban benar.
            @else
                Isi minimal 2 pilihan. Tandai satu sebagai kunci jawaban.
            @endif
        </p>

        @php
            // Nilai opsi bisa datang dari DB (array) atau dari old() saat validasi
            // gagal. Pastikan selalu array datar berisi string, karena kalau tidak
            // Blade akan gagal saat meng-escape nilai non-string.
            $opsiLama = $soal->opsi ?? [];
            $opsiLama = is_array($opsiLama) ? $opsiLama : [];

            $dariOld = old('opsi');
            if (is_array($dariOld)) {
                $opsiLama = $dariOld;
            }

            $opsiLama = array_values(array_map(
                fn ($o) => is_scalar($o) ? (string) $o : '',
                $opsiLama
            ));

            // selalu tampilkan minimal 4 baris agar enak diisi
            while (count($opsiLama) < 4) {
                $opsiLama[] = '';
            }

            $kunci = old('jawaban', $soal->jawaban);
            $kunci = is_scalar($kunci) ? (string) $kunci : '';
        @endphp

        @foreach ($opsiLama as $i => $o)
            @php $nilaiOpsi = is_scalar($o) ? (string) $o : ''; @endphp
            <div style="display:grid;grid-template-columns:34px 1fr;gap:10px;align-items:center;margin-bottom:8px;">
                <label style="display:flex;align-items:center;justify-content:center;height:100%;">
                    <input type="radio" name="jawaban" value="{{ $nilaiOpsi }}"
                           @if ($nilaiOpsi !== '' && $kunci === $nilaiOpsi) checked @endif
                           title="Tandai sebagai kunci jawaban"
                           @if ($asesmen->jenis === 'skala') disabled @endif>
                </label>
                <input class="input" type="text" name="opsi[]"
                       value="{{ $nilaiOpsi }}" maxlength="500"
                       placeholder="Pilihan {{ chr(65 + $i) }}">
            </div>
        @endforeach

        <small style="color:#777;">
            Klik tombol bulat di kiri untuk menandai kunci jawaban.
            Baris kosong akan diabaikan.
        </small>
        @error('opsi') <div class="field__error">{{ $message }}</div> @enderror
        @error('jawaban') <div class="field__error">{{ $message }}</div> @enderror
    </div>

    <div class="card">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="field">
                <label class="field__label" for="dimensi">
                    Dimensi {{ $asesmen->jenis === 'skala' ? '(wajib)' : '(opsional)' }}
                </label>
                <input class="input" type="text" id="dimensi" name="dimensi" maxlength="10"
                       value="{{ old('dimensi', $soal->dimensi) }}"
                       placeholder="mis. R, I, A, S, E, C">
                <small style="color:#777;">Untuk Minat Bakat: kode dimensi jawaban ini.</small>
            </div>

            <div class="field">
                <label class="field__label">Status</label>
                <label style="display:flex;align-items:center;gap:8px;padding-top:8px;">
                    <input type="checkbox" name="aktif" value="1"
                           @if (old('aktif', $soal->aktif ?? true)) checked @endif>
                    <span>Soal aktif (ikut diundi ke peserta)</span>
                </label>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button class="btn btn--primary" type="submit">
            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Soal' }}
        </button>
        <a class="btn btn--ghost" href="{{ route('spmb.bank-soal.soal', $asesmen) }}">Batal</a>
    </div>
</form>

@endsection
