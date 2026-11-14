{{--
    Partial: upload gambar dengan preview
    Parameter: $name (input name), $current (path lama|null), $label, $hint
--}}
@php
    $name    = $name ?? 'image';
    $label   = $label ?? 'Gambar sampul';
    $hint    = $hint ?? 'JPG, PNG, atau WebP. Maksimal 4 MB. Otomatis diperkecil ke 1600px.';
    $current = $current ?? null;
    $url     = $current ? \Illuminate\Support\Facades\Storage::disk('public')->url($current) : null;
@endphp

<div class="field imgfield" data-imgfield>
    <label class="field__label" for="{{ $name }}">{{ $label }}</label>

    {{-- Dropzone --}}
    <div class="imgdrop" data-imgdrop>
        <input type="file" id="{{ $name }}" name="{{ $name }}"
               accept="image/jpeg,image/png,image/webp"
               class="imgdrop__input" data-imginput>

        <div class="imgdrop__empty" data-imgempty @if($url) hidden @endif>
            <span class="imgdrop__icon" aria-hidden="true">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="2.5"/>
                    <circle cx="8.6" cy="8.6" r="1.7"/>
                    <path d="M21 15.5l-4.6-4.6L7 20.4"/>
                </svg>
            </span>
            <span class="imgdrop__title">Klik atau seret gambar ke sini</span>
            <span class="imgdrop__sub">{{ $hint }}</span>
        </div>

        <div class="imgdrop__preview" data-imgpreview @if(! $url) hidden @endif>
            <img src="{{ $url }}" alt="Pratinjau gambar" data-imgpreview-img>
            <div class="imgdrop__meta">
                <span class="imgdrop__name" data-imgname>{{ $current ? basename($current) : '' }}</span>
                <span class="imgdrop__size" data-imgsize></span>
            </div>
        </div>
    </div>

    {{-- Aksi --}}
    <div class="imgdrop__actions">
        <button type="button" class="btn btn--ghost btn--sm" data-imgbrowse>
            {{ $url ? 'Ganti gambar' : 'Pilih gambar' }}
        </button>

        @if ($url)
            <label class="imgdrop__remove">
                <input type="checkbox" name="remove_image" value="1">
                <span>Hapus gambar</span>
            </label>
        @endif
    </div>

    @error($name) <div class="field__error">{{ $message }}</div> @enderror
</div>
