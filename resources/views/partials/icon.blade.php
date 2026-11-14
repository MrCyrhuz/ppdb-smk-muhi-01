@php
    $paths = [
        'instagram' => '<rect x="2.5" y="2.5" width="19" height="19" rx="5.5"/><circle cx="12" cy="12" r="4.2"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/>',
        'facebook'  => '<path d="M14.5 8.5h2.8V5.2h-2.8c-2.4 0-4.2 1.8-4.2 4.2v2.1H7.6v3.3h2.7V21h3.3v-6.2h2.8l.5-3.3h-3.3V9.4c0-.5.4-.9.9-.9Z"/>',
        'youtube'   => '<rect x="2" y="5.5" width="20" height="13" rx="4"/><path d="M10.3 9.4v5.2l4.6-2.6-4.6-2.6Z" fill="currentColor" stroke="none"/>',
        'tiktok'    => '<path d="M15.2 3v9.9a3.4 3.4 0 1 1-3-3.4"/><path d="M15.2 4.6a5 5 0 0 0 4.3 3.9"/>',
        'whatsapp'  => '<path d="M21.5 16.9v2.9a2 2 0 0 1-2.2 2 19.6 19.6 0 0 1-8.5-3 19.3 19.3 0 0 1-6-6 19.6 19.6 0 0 1-3-8.6 2 2 0 0 1 2-2.2h2.9a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1l-1.2 1.2a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/>',
    ];
    $d = $paths[$name] ?? $paths['instagram'];
@endphp
<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">{!! $d !!}</svg>
