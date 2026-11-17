@extends('layouts.admin')

@section('title', 'Detail Pendaftar')
@section('page_title', $p->nama)
@section('page_subtitle', 'Nomor ' . $p->nomor)

@section('content')

<div class="detail-grid">

    {{-- Kolom kiri: data --}}
    <div class="detail-main">
        <div class="card">
            <h2 class="card__title">Data pribadi</h2>
            <dl class="detail-list">
                <dt>Nomor pendaftaran</dt><dd><code>{{ $p->nomor }}</code></dd>
                <dt>Nama lengkap</dt><dd>{{ $p->nama }}</dd>
                <dt>NISN</dt><dd>{{ $p->nisn }}</dd>
                <dt>Jenis kelamin</dt><dd>{{ $p->jenis_kelamin_label }}</dd>
                <dt>Email</dt><dd><a href="mailto:{{ $p->email }}">{{ $p->email }}</a></dd>
                <dt>Telepon</dt>
                    <dd>
                        {{ $p->telepon }}
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $p->telepon)) }}"
                           target="_blank" rel="noopener" class="adm-link" style="margin-left:6px;">WhatsApp</a>
                    </dd>
                <dt>Alamat</dt><dd>{{ $p->alamat }}</dd>
            </dl>
        </div>

        <div class="card">
            <h2 class="card__title">Pilihan &amp; sekolah asal</h2>
            <dl class="detail-list">
                <dt>Jurusan</dt><dd>{{ $p->jurusan_panjang }} ({{ $p->jurusan_label }})</dd>
                <dt>Jalur</dt><dd>{{ $p->jalur_label }}</dd>
                <dt>Sekolah asal</dt><dd>{{ $p->sekolah_asal }}</dd>
                <dt>Tahun ajaran</dt><dd>{{ $p->tahun_ajaran }}</dd>
                <dt>Tanggal daftar</dt><dd>{{ $p->tanggal_daftar }}</dd>
            </dl>
        </div>

        <div class="card">
            <h2 class="card__title">Berkas unggahan</h2>
            <p class="card__desc" style="margin-bottom:var(--s3);">
                Klik berkas untuk memperbesar dan memeriksa dokumen.
            </p>
            @include('partials.berkas-viewer', ['berkas' => $berkas])
        </div>
    </div>

    {{-- Kolom kanan: verifikasi --}}
    <div class="detail-side">
        <div class="card">
            <h2 class="card__title">Status verifikasi</h2>

            <div class="detail-status detail-status--{{ $p->status_tone }}">
                {{ $p->status_label }}
            </div>

            @if ($p->verified_at)
                <p class="text-sm text-muted mt-2">
                    Diverifikasi {{ $p->verified_at->locale('id')->translatedFormat('j F Y, H:i') }}
                </p>
            @endif

            <form method="POST" action="{{ route('spmb.pendaftar.verifikasi', $p) }}" class="mt-4">
                @csrf
                <div class="field">
                    <label class="field__label" for="status">Ubah status</label>
                    <select class="select" id="status" name="status">
                        @foreach ($status as $val => $label)
                            <option value="{{ $val }}" @selected($p->status === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label class="field__label" for="catatan">Catatan</label>
                    <textarea class="textarea" id="catatan" name="catatan" rows="3"
                              placeholder="Catatan untuk pendaftar (opsional)…">{{ $p->catatan }}</textarea>
                </div>

                <button type="submit" class="btn btn--primary btn--block">Simpan status</button>
            </form>
        </div>

        <a href="{{ route('spmb.pendaftar.rincian', $p) }}" class="btn btn--primary btn--block" style="margin-bottom:8px;">
            Lihat Rincian Jawaban (Benar/Salah)
        </a>
        <a href="{{ route('spmb.pendaftar.index') }}" class="btn btn--ghost btn--block">&larr; Kembali ke daftar</a>

        <form method="POST" action="{{ route('spmb.pendaftar.destroy', $p) }}"
              onsubmit="return confirm('Hapus data {{ $p->nama }}? Berkasnya juga ikut terhapus.')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn--danger-soft btn--block">Hapus pendaftar</button>
        </form>
    </div>

</div>

@endsection

@push('scripts')
    @include('partials.berkas-viewer-script')
@endpush
