@extends('layouts.admin')

@php $isEdit = $announcement->exists; @endphp

@section('title', $isEdit ? 'Edit Pengumuman' : 'Pengumuman Baru')
@section('page_title', $isEdit ? 'Edit Pengumuman' : 'Pengumuman Baru')
@section('page_subtitle', $isEdit ? $announcement->title : 'Tulis pengumuman resmi sekolah')

@section('content')

@if ($errors->any())
    <div class="alert alert--danger">
        <strong>Ada {{ $errors->count() }} isian yang perlu diperbaiki:</strong>
        <ul style="margin-top:6px;padding-left:16px;list-style:disc;">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('admin.pengumuman.update', $announcement) : route('admin.pengumuman.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="adm-form">

        <div class="adm-form__main">
            <div class="card">
                <div class="field">
                    <label class="field__label" for="title">Judul <span class="req">*</span></label>
                    <input class="input" type="text" id="title" name="title"
                           value="{{ old('title', $announcement->title) }}" required maxlength="180"
                           placeholder="Contoh: Jadwal Tes CBT Gelombang 1">
                    @error('title') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label class="field__label" for="excerpt">Ringkasan</label>
                    <textarea class="textarea" id="excerpt" name="excerpt" rows="3" maxlength="400"
                              placeholder="Ringkasan singkat yang tampil di kartu pengumuman…">{{ old('excerpt', $announcement->excerpt) }}</textarea>
                    @error('excerpt') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                @include('partials.image-upload', [
                    'name'    => 'image',
                    'current' => $announcement->image,
                    'label'   => 'Gambar / lampiran pengumuman',
                    'hint'    => 'Bisa berupa poster atau tangkapan layar. JPG, PNG, WebP maks 4 MB.',
                ])

                <div class="field" style="margin-bottom:0;">
                    <label class="field__label" for="body">Isi pengumuman</label>
                    <textarea class="textarea" id="body" name="body" rows="14"
                              placeholder="Tulis isi pengumuman…&#10;&#10;Pisahkan paragraf dengan satu baris kosong."
                              style="min-height:280px;font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;line-height:1.7;">{{ old('body', $announcement->body) }}</textarea>
                    <div class="field__hint">Pisahkan paragraf dengan <strong>satu baris kosong</strong>.</div>
                    @error('body') <div class="field__error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="adm-form__side">
            <div class="card">
                <h3 class="card__title" style="font-size:var(--fs-sm);">Publikasi</h3>

                <div class="field">
                    <label class="field__label" for="published_at">Tanggal terbit</label>
                    <input class="input" type="date" id="published_at" name="published_at"
                           value="{{ old('published_at', $announcement->published_at?->format('Y-m-d')) }}">
                    @error('published_at') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                <label class="adm-check">
                    <input type="checkbox" name="is_published" value="1"
                           @checked(old('is_published', $announcement->is_published))>
                    <span>
                        <strong>Terbitkan</strong>
                        <span class="text-xs text-muted">Tampil di halaman publik</span>
                    </span>
                </label>

                <label class="adm-check">
                    <input type="checkbox" name="is_pinned" value="1"
                           @checked(old('is_pinned', $announcement->is_pinned))>
                    <span>
                        <strong>Sematkan di atas</strong>
                        <span class="text-xs text-muted">Selalu tampil paling atas</span>
                    </span>
                </label>
            </div>

            <div class="card">
                <h3 class="card__title" style="font-size:var(--fs-sm);">Klasifikasi</h3>

                <div class="field">
                    <label class="field__label" for="category">Kategori <span class="req">*</span></label>
                    <select class="select" id="category" name="category" required>
                        @foreach ($categories as $c)
                            <option value="{{ $c }}" @selected(old('category', $announcement->category) === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="field__error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label class="field__label" for="tone">Warna kartu <span class="req">*</span></label>
                    <select class="select" id="tone" name="tone" required>
                        @foreach ($tones as $val => $label)
                            <option value="{{ $val }}" @selected(old('tone', $announcement->tone) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field" style="margin-bottom:0;">
                    <label class="field__label" for="link_url">Tautan tambahan</label>
                    <input class="input" type="url" id="link_url" name="link_url"
                           value="{{ old('link_url', $announcement->link_url) }}"
                           placeholder="https://…">
                    <div class="field__hint">Opsional. Misal tautan unduhan atau formulir.</div>
                    @error('link_url') <div class="field__error">{{ $message }}</div> @enderror
                </div>
            </div>

            @if ($isEdit)
                <div class="card">
                    <h3 class="card__title" style="font-size:var(--fs-sm);">Informasi</h3>
                    <dl class="adm-meta">
                        <dt>Slug</dt><dd><code>{{ $announcement->slug }}</code></dd>
                        <dt>Dilihat</dt><dd>{{ number_format($announcement->views, 0, ',', '.') }} kali</dd>
                        <dt>Dibuat</dt><dd>{{ $announcement->created_at?->translatedFormat('j F Y, H:i') }}</dd>
                        <dt>Diubah</dt><dd>{{ $announcement->updated_at?->translatedFormat('j F Y, H:i') }}</dd>
                    </dl>
                </div>
            @endif

            <div class="adm-form__actions">
                <button type="submit" class="btn btn--primary btn--block">
                    {{ $isEdit ? 'Simpan perubahan' : 'Terbitkan pengumuman' }}
                </button>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn--ghost btn--block mt-2">Batal</a>
            </div>
        </div>

    </div>
</form>


@push('scripts')
    @include('partials.image-upload-script')
@endpush
@endsection
