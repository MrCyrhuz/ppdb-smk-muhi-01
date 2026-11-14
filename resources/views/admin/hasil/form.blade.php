@extends('layouts.admin')

@section('title', 'Putuskan Hasil')
@section('page_title', 'Keputusan Hasil Seleksi')
@section('page_subtitle', $p->nama . ' · ' . $p->nomor)

@section('content')

<form method="POST" action="{{ route('admin.hasil.update', $p) }}">
    @csrf
    @method('PUT')

    <div class="adm-form-grid">

        {{-- KIRI --}}
        <div>
            <div class="card">
                <h2 class="card__title">Keputusan</h2>

                <div class="field mt-4">
                    <label class="field__label">Status kelulusan <span class="req">*</span></label>
                    <div class="pilih-status">
                        @foreach ($statusList as $nilai => $label)
                            <label class="pilih-status__item pilih-status__item--{{ \App\Models\HasilSeleksi::STATUS_TONE[$nilai] ?? 'info' }}">
                                <input type="radio" name="status" value="{{ $nilai }}"
                                       @checked(old('status', $hasil->status) === $nilai) required>
                                <span class="pilih-status__label">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status') <p class="field__error">{{ $message }}</p> @enderror
                </div>

                <div class="row row--2 mt-4">
                    <div class="field">
                        <label class="field__label" for="skor_akhir">Nilai akhir (0–100)</label>
                        <input type="number" id="skor_akhir" name="skor_akhir" class="field__input"
                               value="{{ old('skor_akhir', $hasil->skor_akhir ?? $saran) }}"
                               min="0" max="100">
                        @if ($saran !== null)
                            <p class="field__hint">Saran dari rata-rata asesmen: <strong>{{ $saran }}</strong></p>
                        @endif
                        @error('skor_akhir') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="peringkat">Peringkat</label>
                        <input type="text" id="peringkat" name="peringkat" class="field__input"
                               value="{{ old('peringkat', $hasil->peringkat) }}"
                               placeholder="Contoh: 12 dari 240">
                    </div>
                </div>

                <div class="field mt-4">
                    <label class="field__label" for="jurusan_diterima">Jurusan diterima</label>
                    <input type="text" id="jurusan_diterima" name="jurusan_diterima" class="field__input"
                           value="{{ old('jurusan_diterima', $hasil->jurusan_diterima ?: $p->jurusan_label) }}">
                    <p class="field__hint">Kosongkan bila sama dengan jurusan pilihan.</p>
                </div>

                <div class="field mt-4">
                    <label class="field__label" for="catatan">Catatan untuk peserta</label>
                    <textarea id="catatan" name="catatan" class="field__input" rows="4"
                              placeholder="Contoh: Harap lakukan daftar ulang paling lambat 30 Juni 2027.">{{ old('catatan', $hasil->catatan) }}</textarea>
                </div>
            </div>

            {{-- Hasil asesmen --}}
            <div class="card mt-4">
                <h2 class="card__title">Hasil asesmen peserta</h2>
                @php
                    $user = $p->user;
                    $ats = $user ? DB::table('attempts')
                        ->join('assessments', 'assessments.id', '=', 'attempts.assessment_id')
                        ->where('attempts.user_id', $user->id)
                        ->whereIn('attempts.status', ['selesai', 'habis'])
                        ->select('assessments.nama', 'assessments.jenis', 'attempts.skor',
                                 'attempts.benar', 'attempts.total_soal', 'attempts.profil')
                        ->get() : collect();
                @endphp

                @if ($ats->isEmpty())
                    <p class="card__desc mt-2">Peserta belum menyelesaikan asesmen.</p>
                @else
                    <div class="table-wrap" style="box-shadow:none;border:0;margin-top:var(--s3);">
                        <table class="table">
                            <thead>
                                <tr><th>Asesmen</th><th>Skor</th><th>Benar</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($ats as $at)
                                    <tr>
                                        <td class="adm-cell-title">{{ $at->nama }}</td>
                                        <td><strong>{{ $at->skor }}</strong></td>
                                        <td class="adm-cell-sub">
                                            {{ $at->jenis === 'skala'
                                                ? 'Profil: ' . (collect(json_decode($at->profil ?: '{}', true))->keys()->first() ?? '—')
                                                : $at->benar . ' / ' . $at->total_soal }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- KANAN --}}
        <div>
            <div class="card">
                <h2 class="card__title">Data pendaftar</h2>
                <dl class="job-facts job-facts--tight mt-3">
                    <div><dt>Nama</dt><dd>{{ $p->nama }}</dd></div>
                    <div><dt>Nomor</dt><dd>{{ $p->nomor }}</dd></div>
                    <div><dt>NISN</dt><dd>{{ $p->nisn }}</dd></div>
                    <div><dt>Jurusan</dt><dd>{{ $p->jurusan_label }}</dd></div>
                    <div><dt>Jalur</dt><dd>{{ $p->jalur_label }}</dd></div>
                    <div><dt>Asal sekolah</dt><dd>{{ $p->sekolah_asal ?: '—' }}</dd></div>
                    <div><dt>Berkas</dt><dd>{{ ucfirst($p->status) }}</dd></div>
                </dl>

                <a href="{{ route('admin.pendaftar.show', $p) }}"
                   class="btn btn--outline-soft btn--block btn--sm mt-4">Lihat data lengkap</a>
            </div>

            <div class="card mt-4">
                <h2 class="card__title">Publikasi</h2>

                <label class="switch-row mt-3">
                    <input type="checkbox" name="umumkan" value="1"
                           @checked(old('umumkan', $hasil->sudah_diumumkan))>
                    <span>
                        <strong>Umumkan ke peserta</strong>
                        <small>Peserta akan melihat hasil di dashboard &amp; halaman pengumuman.</small>
                    </span>
                </label>

                @if ($hasil->sudah_diumumkan)
                    <p class="field__hint mt-3">
                        Diumumkan {{ $hasil->diumumkan_at->format('d/m/Y H:i') }}
                    </p>
                    <label class="switch-row mt-3">
                        <input type="checkbox" name="tarik" value="1">
                        <span><strong>Tarik pengumuman</strong>
                            <small>Peserta tidak lagi melihat hasil ini.</small></span>
                    </label>
                @endif
            </div>

            <div class="card mt-4">
                <div class="form-actions">
                    <a href="{{ route('admin.hasil.index') }}" class="btn btn--outline-soft">Batal</a>
                    <button type="submit" class="btn btn--teal">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
