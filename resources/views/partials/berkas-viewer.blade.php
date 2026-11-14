{{--
    Partial: penampil berkas pendaftar
    Parameter: $berkas (array dari Pendaftar::berkasTerunggah())
--}}
@php
    $items = [];
    foreach ($berkas as $key => $b) {
        $items[] = [
            'key'   => $key,
            'label' => $b['label'],
            'path'  => $b['path'],
            'url'   => $b['url'],
            'name'  => basename($b['path']),
            'isImg' => (bool) preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $b['path']),
            'isPdf' => (bool) preg_match('/\.pdf$/i', $b['path']),
            'size'  => @filesize(storage_path('app/public/' . $b['path'])) ?: 0,
        ];
    }
@endphp

@if (empty($items))
    <p class="card__desc">Pendaftar tidak mengunggah berkas.</p>
@else

<div class="berkas-grid" data-berkas-grid>
    @foreach ($items as $i => $b)
        <figure class="berkas-card" data-berkas-index="{{ $i }}">
            <button type="button"
                    class="berkas-card__preview js-berkas-open"
                    data-index="{{ $i }}"
                    data-url="{{ $b['url'] }}"
                    data-label="{{ $b['label'] }}"
                    data-name="{{ $b['name'] }}"
                    data-img="{{ $b['isImg'] ? '1' : '0' }}"
                    aria-label="Perbesar {{ $b['label'] }}">
                @if ($b['isImg'])
                    <img src="{{ $b['url'] }}" alt="{{ $b['label'] }}" loading="lazy" decoding="async">
                    <span class="berkas-card__zoom" aria-hidden="true">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="M20 20l-3.6-3.6M11 8v6M8 11h6"/>
                        </svg>
                    </span>
                @elseif ($b['isPdf'])
                    <span class="berkas-card__file berkas-card__file--pdf">
                        <span class="berkas-card__file-ext">PDF</span>
                        <span class="berkas-card__file-hint">Klik untuk membuka</span>
                    </span>
                @else
                    <span class="berkas-card__file">
                        <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/>
                        </svg>
                    </span>
                @endif
            </button>

            <figcaption class="berkas-card__cap">
                <span class="berkas-card__label">{{ $b['label'] }}</span>
                <span class="berkas-card__meta">
                    {{ strtoupper(pathinfo($b['path'], PATHINFO_EXTENSION)) }}
                    @if ($b['size'])
                        &middot; {{ $b['size'] > 1048576 ? round($b['size']/1048576, 1) . ' MB' : round($b['size']/1024) . ' KB' }}
                    @endif
                </span>
                <a href="{{ $b['url'] }}" target="_blank" rel="noopener" class="berkas-card__ext">
                    Buka tab baru &nearr;
                </a>
            </figcaption>
        </figure>
    @endforeach
</div>

{{-- Lightbox --}}
<div class="lightbox" id="berkasLightbox" hidden>
    <div class="lightbox__backdrop" data-lb-close></div>

    <div class="lightbox__frame" role="dialog" aria-modal="true" aria-labelledby="lbTitle">
        <header class="lightbox__head">
            <div class="lightbox__title">
                <span class="lightbox__label" id="lbTitle">Berkas</span>
                <span class="lightbox__name" id="lbName"></span>
            </div>
            <div class="lightbox__tools">
                <a href="#" target="_blank" rel="noopener" class="lightbox__btn" id="lbOpen" title="Buka di tab baru">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path d="M14 4h6v6M20 4l-9 9M18 13v6a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h6"/>
                    </svg>
                </a>
                <button type="button" class="lightbox__btn" data-lb-close title="Tutup (Esc)">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M18 6L6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </header>

        <div class="lightbox__stage">
            <button type="button" class="lightbox__nav lightbox__nav--prev" data-lb-prev aria-label="Berkas sebelumnya">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
            </button>

            <img src="" alt="" class="lightbox__img" id="lbImg">
            <iframe src="" class="lightbox__pdf" id="lbPdf" title="Dokumen PDF" hidden></iframe>

            <button type="button" class="lightbox__nav lightbox__nav--next" data-lb-next aria-label="Berkas berikutnya">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg>
            </button>
        </div>

        <footer class="lightbox__foot">
            <span id="lbCounter">1 / 4</span>
            <span class="lightbox__hint">Panah kiri/kanan untuk berpindah &middot; Esc untuk menutup</span>
        </footer>
    </div>
</div>

@endif
