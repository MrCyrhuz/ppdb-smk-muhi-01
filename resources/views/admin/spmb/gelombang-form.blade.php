@extends('layouts.admin')

@php $isEdit = $mode === 'edit'; @endphp

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Gelombang')
@section('page_title', ($isEdit ? 'Edit Gelombang' : 'Tambah Gelombang'))
@section('page_subtitle', 'Periode ' . $periode)

@section('content')

@if ($errors->any())
    <div class="alert alert--danger">
        <ul style="margin:0;padding-left:16px;list-style:disc;">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ $isEdit ? route('spmb.gelombang.update', $g) : route('spmb.gelombang.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="field">
                <label class="field__label" for="tahun_ajaran">Periode <span class="req">*</span></label>
                <input class="input" type="text" id="tahun_ajaran" name="tahun_ajaran"
                       required pattern="\d{4}/\d{4}" maxlength="9"
                       placeholder="2027/2028"
                       value="{{ old('tahun_ajaran', $g->tahun_ajaran) }}">
                <small style="color:#777;">Format: <code>2027/2028</code> — tahun murid masuk.</small>
                @error('tahun_ajaran') <div class="field__error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="kode">Kode <span class="req">*</span></label>
                <input class="input" type="text" id="kode" name="kode"
                       required maxlength="20" pattern="[a-z0-9]+"
                       placeholder="gelombang1"
                       value="{{ old('kode', $g->kode) }}">
                <small style="color:#777;">
                    Huruf kecil tanpa spasi. Dipakai pada data pendaftar,
                    jadi sebaiknya tidak diubah bila sudah ada pendaftarnya.
                </small>
                @error('kode') <div class="field__error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="field">
                <label class="field__label" for="nama">Nama Tampil <span class="req">*</span></label>
                <input class="input" type="text" id="nama" name="nama" required maxlength="60"
                       placeholder="Gelombang 1"
                       value="{{ old('nama', $g->nama) }}">
                @error('nama') <div class="field__error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="sub">Keterangan Singkat</label>
                <input class="input" type="text" id="sub" name="sub" maxlength="60"
                       placeholder="Desember"
                       value="{{ old('sub', $g->sub) }}">
            </div>
        </div>

        <div class="field">
            <label class="field__label" for="benefit">Keuntungan / Diskon</label>
            <input class="input" type="text" id="benefit" name="benefit" maxlength="120"
                   placeholder="Diskon biaya pendidikan 10%"
                   value="{{ old('benefit', $g->benefit) }}">
            @error('benefit') <div class="field__error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="card">
        <h3 class="card__title" style="margin-bottom:10px;">Tanggal Pendaftaran</h3>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="field">
                <label class="field__label" for="mulai">Mulai <span class="req">*</span></label>
                <input class="input" type="date" id="mulai" name="mulai" required
                       value="{{ old('mulai', $g->mulai?->toDateString()) }}">
                @error('mulai') <div class="field__error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="selesai">Selesai <span class="req">*</span></label>
                <input class="input" type="date" id="selesai" name="selesai" required
                       value="{{ old('selesai', $g->selesai?->toDateString()) }}">
                @error('selesai') <div class="field__error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="field">
                <label class="field__label" for="urutan">Urutan Tampil <span class="req">*</span></label>
                <input class="input" type="number" id="urutan" name="urutan" required min="1" max="20"
                       value="{{ old('urutan', $g->urutan) }}">
                <small style="color:#777;">Menentukan urutan pada halaman SPMB.</small>
                @error('urutan') <div class="field__error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label class="field__label">Status</label>
                <label style="display:flex;align-items:center;gap:8px;padding-top:8px;">
                    <input type="checkbox" name="dibuka" value="1"
                           @if (old('dibuka', $g->dibuka)) checked @endif>
                    <span>Aktifkan gelombang ini</span>
                </label>
                <small style="color:#777;">
                    Bila dicentang, gelombang tetap mengikuti tanggal di atas.
                    Bila tidak dicentang, pendaftaran ditutup meski tanggalnya sudah tiba.
                </small>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button class="btn btn--primary" type="submit">
            {{ $isEdit ? 'Simpan Perubahan' : 'Tambah Gelombang' }}
        </button>
        <a class="btn btn--ghost"
           href="{{ route('spmb.gelombang', ['periode' => $g->tahun_ajaran]) }}">Batal</a>
    </div>
</form>

@endsection
