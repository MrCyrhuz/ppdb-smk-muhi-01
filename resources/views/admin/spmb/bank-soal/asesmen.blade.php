@extends('layouts.admin')

@section('title', 'Atur ' . $asesmen->nama)
@section('page_title', 'Atur Asesmen')
@section('page_subtitle', $asesmen->nama . ' · ' . $asesmen->labelJenis())

@section('content')

@if ($errors->any())
    <div class="alert alert--danger">
        <ul style="margin:0;padding-left:16px;list-style:disc;">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

@php
    $total   = $asesmen->questions()->count();
    $aktif   = $asesmen->soalAktif()->count();
@endphp

<div class="card" style="margin-bottom:16px;">
    <strong>{{ $aktif }}</strong> soal aktif
    @if ($total > $aktif)
        <span style="color:#8a6d3b;">({{ $total - $aktif }} nonaktif, tidak ikut diundi)</span>
    @endif
</div>

<form method="POST" action="{{ route('spmb.bank-soal.update', $asesmen) }}">
    @csrf @method('PUT')

    <div class="card">
        <div class="field">
            <label class="field__label" for="nama">Nama Asesmen <span class="req">*</span></label>
            <input class="input" type="text" id="nama" name="nama" required maxlength="120"
                   value="{{ old('nama', $asesmen->nama) }}">
            @error('nama') <div class="field__error">{{ $message }}</div> @enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="field">
                <label class="field__label" for="jumlah_tampil">Jumlah Soal Ditampilkan</label>
                <input class="input" type="number" id="jumlah_tampil" name="jumlah_tampil"
                       min="0" max="500" required
                       value="{{ old('jumlah_tampil', $asesmen->jumlah_tampil) }}">
                <small style="color:#777;">
                    Isi <strong>0</strong> untuk menampilkan semua soal aktif.
                    Saat ini tersedia {{ $aktif }} soal aktif.
                </small>
                @error('jumlah_tampil') <div class="field__error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label class="field__label" for="durasi_menit">Durasi (menit) <span class="req">*</span></label>
                <input class="input" type="number" id="durasi_menit" name="durasi_menit"
                       min="1" max="600" required
                       value="{{ old('durasi_menit', $asesmen->durasi_menit) }}">
                @error('durasi_menit') <div class="field__error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="field">
            <label class="field__label">Pengacakan</label>
            <label style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                <input type="checkbox" name="acak_soal" value="1"
                       @if (old('acak_soal', $asesmen->acak_soal)) checked @endif>
                <span>Acak urutan soal per peserta</span>
            </label>
            <label style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="acak_opsi" value="1"
                       @if (old('acak_opsi', $asesmen->acak_opsi)) checked @endif>
                <span>Acak urutan pilihan jawaban</span>
            </label>
        </div>

        <div class="field">
            <label class="field__label">Status</label>
            <label style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="aktif" value="1"
                       @if (old('aktif', $asesmen->aktif)) checked @endif>
                <span>Asesmen aktif</span>
            </label>
        </div>
    </div>

    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button class="btn btn--primary" type="submit">Simpan Pengaturan</button>
        <a class="btn btn--ghost" href="{{ route('spmb.bank-soal.index') }}">Batal</a>
    </div>
</form>

@endsection
