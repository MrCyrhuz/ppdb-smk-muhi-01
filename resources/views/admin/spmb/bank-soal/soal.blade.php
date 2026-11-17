@extends('layouts.admin')

@section('title', 'Soal ' . $asesmen->nama)
@section('page_title', 'Soal — ' . $asesmen->nama)
@section('page_subtitle', $asesmen->labelJenis() . ' · ' . $asesmen->jumlah_soal_aktif . ' soal aktif · durasi ' . $asesmen->durasi_menit . ' menit')

@section('content')

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
    <a class="btn btn--primary" href="{{ route('spmb.bank-soal.create', $asesmen) }}">+ Tambah Soal</a>
    <a class="btn btn--ghost" href="{{ route('spmb.bank-soal.edit', $asesmen) }}">Atur Asesmen</a>
    <a class="btn btn--ghost" href="{{ route('spmb.bank-soal.index') }}">Kembali</a>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:56px;text-align:center;">No</th>
                    <th>Soal</th>
                    <th style="width:150px;">Kunci / Dimensi</th>
                    <th style="width:96px;text-align:center;">Status</th>
                    <th style="width:230px;text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($soal as $s)
                    <tr id="soal-{{ $s->id }}" @if (! $s->aktif) style="opacity:.55;" @endif>
                        <td style="text-align:center;font-weight:600;">{{ $s->no }}</td>
                        <td>
                            <div style="max-width:560px;">{{ \Illuminate\Support\Str::limit($s->teks, 150) }}</div>
                            <small style="color:#777;">{{ count($s->opsi ?? []) }} pilihan</small>
                        </td>
                        <td>
                            @if ($asesmen->jenis === 'skala')
                                <span class="badge badge--muted">{{ $s->dimensi ?: '—' }}</span>
                            @else
                                <span style="color:#046a38;font-weight:600;">
                                    {{ $s->jawaban ? \Illuminate\Support\Str::limit($s->jawaban, 40) : '—' }}
                                </span>
                            @endif
                        </td>
                        <td style="text-align:center;">
                            @if ($s->aktif)
                                <span class="badge badge--success">Aktif</span>
                            @else
                                <span class="badge badge--muted">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a class="btn btn--sm btn--ghost"
                               href="{{ route('spmb.bank-soal.edit-soal', [$asesmen, $s]) }}">Edit</a>

                            <form method="POST" style="display:inline;"
                                  action="{{ route('spmb.bank-soal.toggle', [$asesmen, $s]) }}">
                                @csrf
                                <button class="btn btn--sm btn--ghost" type="submit">
                                    {{ $s->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <button class="btn btn--sm btn--danger" type="button"
                                    onclick="konfirmasiHapus({{ $s->id }}, {{ $s->no }})">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#777;padding:28px;">
                            Belum ada soal di asesmen ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($soal->hasPages())
        <div style="padding:14px 16px;">{{ $soal->links() }}</div>
    @endif
</div>

{{-- Modal konfirmasi hapus (bukan confirm() bawaan browser) --}}
<div class="modal" id="modal-hapus" aria-hidden="true"
     style="display:none;position:fixed;inset:0;z-index:80;background:rgba(2,40,24,.55);align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:14px;max-width:440px;width:100%;padding:22px;">
        <h3 style="margin:0 0 8px;font-size:1.05rem;color:#023d21;">Hapus soal ini?</h3>
        <p id="teks-hapus" style="margin:0 0 18px;color:#555;line-height:1.55;"></p>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button class="btn btn--ghost" type="button" onclick="tutupModal()">Batal</button>
            <form method="POST" id="form-hapus" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn--danger" type="submit">Ya, hapus</button>
            </form>
        </div>
    </div>
</div>

<script>
const RUTE_HAPUS = @json(route('spmb.bank-soal.destroy', [$asesmen, '__ID__']));
const RUTE_DIPAKAI = @json(route('spmb.bank-soal.dipakai', [$asesmen, '__ID__']));

function konfirmasiHapus(id, no) {
    const form = document.getElementById('form-hapus');
    form.action = RUTE_HAPUS.replace('__ID__', id);

    const teks = document.getElementById('teks-hapus');
    teks.textContent = 'Soal nomor ' + no + ' akan dihapus permanen.';

    fetch(RUTE_DIPAKAI.replace('__ID__', id), { headers: { 'Accept': 'application/json' } })
        .then(r => r.ok ? r.json() : { dipakai: 0 })
        .then(d => {
            if (d.dipakai > 0) {
                teks.textContent = 'Soal nomor ' + no + ' sudah dipakai oleh ' + d.dipakai
                    + ' peserta. Menghapusnya membuat riwayat jawaban mereka tidak lagi '
                    + 'merujuk soal ini. Sebaiknya gunakan Nonaktifkan, bukan Hapus.';
            }
        })
        .catch(() => {});

    document.getElementById('modal-hapus').style.display = 'flex';
}

function tutupModal() {
    document.getElementById('modal-hapus').style.display = 'none';
}
</script>

@endsection
