@extends('layouts.admin')

@php
    $isEdit = $article->exists;
@endphp

@section('title', $isEdit ? 'Edit Artikel' : 'Artikel Baru')
@section('page_title', $isEdit ? 'Edit Artikel' : 'Artikel Baru')
@section('page_subtitle', $isEdit ? $article->title : 'Tulis berita atau informasi baru')

@section('content')

@if ($errors->any())
    <div class="alert alert--danger">
        <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki:</strong>
        <ul style="margin-top:6px;padding-left:16px;list-style:disc;">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('admin.artikel.update', $article) : route('admin.artikel.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="adm-form">

        {{-- Kolom utama --}}
        <div class="adm-form__main">

            <div class="card">
                <div class="field">
                    <label class="field__label" for="title">Judul <span class="req">*</span></label>
                    <input class="input" type="text" id="title" name="title"
                           value="{{ old('title', $article->title) }}" required maxlength="180"
                           placeholder="Contoh: Lowongan Kerja PT Otomotif">
                    @error('title') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label class="field__label" for="excerpt">Ringkasan</label>
                    <textarea class="textarea" id="excerpt" name="excerpt" rows="3" maxlength="400"
                              placeholder="Ringkasan singkat yang tampil di kartu artikel…">{{ old('excerpt', $article->excerpt) }}</textarea>
                    <div class="field__hint">Maksimal 400 karakter. Tampil di daftar artikel dan beranda.</div>
                    @error('excerpt') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                @include('partials.image-upload', [
                    'name'    => 'image',
                    'current' => $article->image,
                    'label'   => 'Gambar sampul',
                ])

                <div class="field" style="margin-bottom:0;">
                    <label class="field__label" for="body">Isi artikel</label>
                    <textarea class="textarea" id="body" name="body" rows="16"
                              placeholder="Tulis isi artikel di sini…&#10;&#10;Pisahkan paragraf dengan satu baris kosong."
                              style="min-height:320px;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;line-height:1.7;">{{ old('body', $article->body) }}</textarea>
                    <div class="field__hint">
                        Pisahkan paragraf dengan <strong>satu baris kosong</strong>. Paragraf akan otomatis diberi jarak.
                    </div>
                    @error('body') <div class="field__error">{{ $message }}</div> @enderror
                </div>
            </div>

        </div>

        {{-- Sidebar pengaturan --}}
        <div class="adm-form__side">

            <div class="card">
                <h3 class="card__title" style="font-size:var(--fs-sm);">Publikasi</h3>

                <div class="field">
                    <label class="field__label" for="published_at">Tanggal terbit</label>
                    <input class="input" type="date" id="published_at" name="published_at"
                           value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}">
                    @error('published_at') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                <label class="adm-check">
                    <input type="checkbox" name="is_published" value="1"
                           @checked(old('is_published', $article->is_published))>
                    <span>
                        <strong>Terbitkan</strong>
                        <span class="text-xs text-muted">Tampil di halaman publik</span>
                    </span>
                </label>

                <label class="adm-check">
                    <input type="checkbox" name="is_featured" value="1"
                           @checked(old('is_featured', $article->is_featured))>
                    <span>
                        <strong>Tampilkan di beranda</strong>
                        <span class="text-xs text-muted">Maksimal 3 artikel unggulan</span>
                    </span>
                </label>
            </div>

            <div class="card">
                <h3 class="card__title" style="font-size:var(--fs-sm);">Klasifikasi</h3>

                <div class="field">
                    <label class="field__label" for="category">Kategori <span class="req">*</span></label>
                    <select class="select" id="category" name="category" required>
                        @foreach ($categories as $c)
                            <option value="{{ $c }}" @selected(old('category', $article->category) === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                <div class="field" style="margin-bottom:0;">
                    <label class="field__label" for="tone">Warna kartu <span class="req">*</span></label>
                    <select class="select" id="tone" name="tone" required>
                        @foreach ($tones as $val => $label)
                            <option value="{{ $val }}" @selected(old('tone', $article->tone) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="field__hint">Warna latar pada kartu artikel di halaman publik.</div>
                    @error('tone') <div class="field__error">{{ $message }}</div> @enderror
                </div>
            </div>

            @if ($isEdit)
                <div class="card">
                    <h3 class="card__title" style="font-size:var(--fs-sm);">Informasi</h3>
                    <dl class="adm-meta">
                        <dt>Slug</dt>
                        <dd><code>{{ $article->slug }}</code></dd>
                        <dt>Dilihat</dt>
                        <dd>{{ number_format($article->views, 0, ',', '.') }} kali</dd>
                        <dt>Dibuat</dt>
                        <dd>{{ $article->created_at?->translatedFormat('j F Y, H:i') }}</dd>
                        <dt>Diubah</dt>
                        <dd>{{ $article->updated_at?->translatedFormat('j F Y, H:i') }}</dd>
                    </dl>
                </div>
            @endif

            <div class="adm-form__actions">
                <button type="submit" class="btn btn--primary btn--block">
                    {{ $isEdit ? 'Simpan perubahan' : 'Terbitkan artikel' }}
                </button>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn--ghost btn--block mt-2">Batal</a>
            </div>

        </div>
    </div>
</form>


@push('scripts')
    @include('partials.image-upload-script')
@endpush
@endsection
