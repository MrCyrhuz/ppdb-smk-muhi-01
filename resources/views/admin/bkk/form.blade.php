@extends('layouts.admin')

@section('title', $v->exists ? 'Ubah Lowongan' : 'Tambah Lowongan')
@section('page_title', $v->exists ? 'Ubah Lowongan' : 'Tambah Lowongan BKK')
@section('page_subtitle', $v->exists ? $v->title : 'Informasi bursa kerja khusus')

@section('content')

<form method="POST" enctype="multipart/form-data"
      action="{{ $v->exists ? route('admin.bkk.update', $v) : route('admin.bkk.store') }}">
    @csrf
    @if ($v->exists) @method('PUT') @endif

    <div class="adm-form-grid">

        {{-- ============ KIRI ============ --}}
        <div>

            {{-- Posisi --}}
            <div class="card">
                <h2 class="card__title">Posisi &amp; perusahaan</h2>

                <div class="field mt-4">
                    <label class="field__label" for="title">Posisi / judul lowongan <span class="req">*</span></label>
                    <input type="text" id="title" name="title" class="field__input"
                           value="{{ old('title', $v->title) }}"
                           placeholder="Contoh: Operator Produksi" required>
                    @error('title') <p class="field__error">{{ $message }}</p> @enderror
                </div>

                <div class="field mt-4">
                    <label class="field__label" for="company">Nama perusahaan <span class="req">*</span></label>
                    <input type="text" id="company" name="company" class="field__input"
                           value="{{ old('company', $v->company) }}"
                           placeholder="Contoh: PT Astra Otoparts" required>
                    @error('company') <p class="field__error">{{ $message }}</p> @enderror
                </div>

                <div class="row row--2 mt-4">
                    <div class="field">
                        <label class="field__label" for="location">Lokasi</label>
                        <input type="text" id="location" name="location" class="field__input"
                               value="{{ old('location', $v->location) }}"
                               placeholder="Contoh: Cikarang">
                    </div>

                    <div class="field">
                        <label class="field__label" for="placement">Penempatan</label>
                        <select id="placement" name="placement" class="field__input">
                            <option value="">— pilih —</option>
                            @foreach ($placements as $p)
                                <option value="{{ $p }}" @selected(old('placement', $v->placement) === $p)>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row row--3 mt-4">
                    <div class="field">
                        <label class="field__label" for="job_type">Jenis pekerjaan <span class="req">*</span></label>
                        <select id="job_type" name="job_type" class="field__input" required>
                            @foreach ($jobTypes as $jt)
                                <option value="{{ $jt }}" @selected(old('job_type', $v->job_type) === $jt)>{{ $jt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="education">Min. pendidikan</label>
                        <select id="education" name="education" class="field__input">
                            <option value="">— pilih —</option>
                            @foreach ($educations as $ed)
                                <option value="{{ $ed }}" @selected(old('education', $v->education) === $ed)>{{ $ed }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label class="field__label" for="gender">Jenis kelamin</label>
                        <select id="gender" name="gender" class="field__input">
                            <option value="">— pilih —</option>
                            @foreach ($genders as $g)
                                <option value="{{ $g }}" @selected(old('gender', $v->gender) === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row row--3 mt-4">
                    <div class="field">
                        <label class="field__label" for="age_min">Usia min.</label>
                        <input type="number" id="age_min" name="age_min" class="field__input"
                               value="{{ old('age_min', $v->age_min) }}" min="15" max="70" placeholder="18">
                        @error('age_min') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="age_max">Usia maks.</label>
                        <input type="number" id="age_max" name="age_max" class="field__input"
                               value="{{ old('age_max', $v->age_max) }}" min="15" max="70" placeholder="25">
                        @error('age_max') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="slots">Jumlah formasi</label>
                        <input type="number" id="slots" name="slots" class="field__input"
                               value="{{ old('slots', $v->slots) }}" min="1" placeholder="10">
                    </div>
                </div>
            </div>

            {{-- Gaji --}}
            <div class="card mt-4">
                <h2 class="card__title">Gaji</h2>
                <p class="card__desc">Isi angka agar bisa difilter peserta. Boleh dikosongkan.</p>

                <div class="row row--3 mt-4">
                    <div class="field">
                        <label class="field__label" for="salary_min">Gaji minimal (Rp)</label>
                        <input type="number" id="salary_min" name="salary_min" class="field__input"
                               value="{{ old('salary_min', $v->salary_min) }}" min="0" step="50000"
                               placeholder="4500000">
                        @error('salary_min') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="salary_max">Gaji maksimal (Rp)</label>
                        <input type="number" id="salary_max" name="salary_max" class="field__input"
                               value="{{ old('salary_max', $v->salary_max) }}" min="0" step="50000"
                               placeholder="5500000">
                        @error('salary_max') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="salary_note">Catatan gaji</label>
                        <input type="text" id="salary_note" name="salary_note" class="field__input"
                               value="{{ old('salary_note', $v->salary_note) }}"
                               placeholder="Nego / UMK + tunjangan">
                        <p class="field__hint">Bila diisi, catatan ini menggantikan rentang angka.</p>
                    </div>
                </div>
            </div>

            {{-- Isi --}}
            <div class="card mt-4">
                <h2 class="card__title">Isi lowongan</h2>

                <div class="field mt-4">
                    <label class="field__label" for="description">Deskripsi pekerjaan</label>
                    <textarea id="description" name="description" class="field__input" rows="4"
                              placeholder="Uraikan tugas dan tanggung jawab…">{{ old('description', $v->description) }}</textarea>
                </div>

                <div class="row row--2 mt-4">
                    <div class="field">
                        <label class="field__label" for="requirements">Persyaratan</label>
                        <textarea id="requirements" name="requirements" class="field__input" rows="6"
                                  placeholder="Satu syarat per baris, contoh:&#10;Usia maksimal 25 tahun&#10;Sehat jasmani &amp; rohani&#10;Nilai Matematika min. 70">{{ old('requirements', $v->requirements) }}</textarea>
                        <p class="field__hint">Satu syarat per baris. Tanda “-” di awal akan dibersihkan otomatis.</p>
                    </div>

                    <div class="field">
                        <label class="field__label" for="benefits">Fasilitas</label>
                        <textarea id="benefits" name="benefits" class="field__input" rows="6"
                                  placeholder="Satu fasilitas per baris, contoh:&#10;BPJS Kesehatan &amp; Ketenagakerjaan&#10;Uang makan&#10;Antar-jemput">{{ old('benefits', $v->benefits) }}</textarea>
                        <p class="field__hint">Satu fasilitas per baris.</p>
                    </div>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="card mt-4">
                <h2 class="card__title">Cara melamar</h2>
                <p class="card__desc">Kosongkan bila pelamar cukup menghubungi BKK sekolah.</p>

                <div class="row row--2 mt-4">
                    <div class="field">
                        <label class="field__label" for="contact_name">Nama kontak</label>
                        <input type="text" id="contact_name" name="contact_name" class="field__input"
                               value="{{ old('contact_name', $v->contact_name) }}"
                               placeholder="Contoh: Siti Kholisoh">
                    </div>

                    <div class="field">
                        <label class="field__label" for="contact_phone">No. WhatsApp / telepon</label>
                        <input type="text" id="contact_phone" name="contact_phone" class="field__input"
                               value="{{ old('contact_phone', $v->contact_phone) }}"
                               placeholder="081810847844">
                    </div>
                </div>

                <div class="row row--2 mt-4">
                    <div class="field">
                        <label class="field__label" for="contact_email">Email</label>
                        <input type="email" id="contact_email" name="contact_email" class="field__input"
                               value="{{ old('contact_email', $v->contact_email) }}"
                               placeholder="bkk@sekolah.sch.id">
                        @error('contact_email') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="apply_url">Tautan pendaftaran</label>
                        <input type="url" id="apply_url" name="apply_url" class="field__input"
                               value="{{ old('apply_url', $v->apply_url) }}"
                               placeholder="https://…">
                        @error('apply_url') <p class="field__error">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="field mt-4">
                    <label class="field__label" for="deadline">Batas lamaran</label>
                    <input type="date" id="deadline" name="deadline" class="field__input"
                           value="{{ old('deadline', $v->deadline?->format('Y-m-d')) }}">
                    <p class="field__hint">Setelah tanggal ini, lowongan ditandai “Tutup” otomatis.</p>
                </div>
            </div>

        </div>

        {{-- ============ KANAN ============ --}}
        <div>

            {{-- Publikasi --}}
            <div class="card">
                <h2 class="card__title">Publikasi</h2>

                <div class="field mt-4">
                    <label class="field__label" for="published_at">Tanggal terbit</label>
                    <input type="date" id="published_at" name="published_at" class="field__input"
                           value="{{ old('published_at', $v->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                </div>

                <label class="switch-row mt-4">
                    <input type="checkbox" name="is_published" value="1"
                           @checked(old('is_published', $v->is_published))>
                    <span>
                        <strong>Tampilkan di halaman BKK</strong>
                        <small>Bila dimatikan, lowongan jadi draf dan tidak terlihat peserta.</small>
                    </span>
                </label>

                <label class="switch-row mt-3">
                    <input type="checkbox" name="is_pinned" value="1"
                           @checked(old('is_pinned', $v->is_pinned))>
                    <span>
                        <strong>Sematkan di paling atas</strong>
                        <small>Untuk lowongan yang sedang diprioritaskan.</small>
                    </span>
                </label>
            </div>

            {{-- Poster --}}
            <div class="card mt-4">
                <h2 class="card__title">Poster lowongan</h2>
                <p class="card__desc">Opsional. JPG, PNG, atau WebP — maks 4 MB.</p>

                @include('partials.image-upload', [
                    'name'    => 'image',
                    'label'   => 'Poster lowongan',
                    'current' => $v->image,
                    'hint'    => 'Ditampilkan di kartu dan halaman detail lowongan. Otomatis diperkecil ke 1200px.',
                ])
            </div>

            {{-- Aksi --}}
            <div class="card mt-4">
                <div class="form-actions">
                    <a href="{{ route('admin.bkk.index') }}" class="btn btn--outline-soft">Batal</a>
                    <button type="submit" class="btn btn--teal">
                        {{ $v->exists ? 'Simpan perubahan' : 'Simpan lowongan' }}
                    </button>
                </div>

                @if ($v->exists)
                    <p class="field__hint mt-3">
                        Dibuat {{ $v->created_at->translatedFormat('j F Y, H:i') }}
                        @if ($v->updated_at->gt($v->created_at))
                            &middot; diperbarui {{ $v->updated_at->diffForHumans() }}
                        @endif
                    </p>
                @endif
            </div>

            {{-- Pratinjau slug --}}
            @if ($v->exists)
                <div class="card mt-4">
                    <h2 class="card__title">Tautan publik</h2>
                    <p class="field__hint mt-2" style="word-break:break-all;">
                        {{ route('bkk.detail', $v->slug) }}
                    </p>
                </div>
            @endif

        </div>
    </div>
</form>


@push('scripts')
    @include('partials.image-upload-script')
@endpush
@endsection
