@extends('layouts.admin')

@section('title', 'Jadwal Gelombang')
@section('page_title', 'Jadwal Gelombang')
@section('page_subtitle', 'Periode ' . $periode . ' · diatur manual oleh panitia')

@section('content')

@if ($daftar->isEmpty())
    <div class="alert alert--danger" style="margin-bottom:16px;">
        <strong>Belum ada gelombang untuk periode {{ $periode }}.</strong>
        Tanpa gelombang, halaman pendaftaran akan menampilkan
        "Pendaftaran sedang ditutup" dan peserta tidak bisa mendaftar.
        Tambahkan gelombang di bawah ini.
    </div>
@elseif (\App\Models\Gelombang::yangDibuka($periode)->isEmpty())
    <div class="alert alert--danger" style="margin-bottom:16px;">
        <strong>Tidak ada gelombang yang sedang dibuka.</strong>
        Peserta saat ini tidak dapat mendaftar. Buka salah satu gelombang
        atau periksa tanggalnya. Tanggal hari ini: {{ now()->translatedFormat('d F Y') }}.
    </div>
@endif

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:center;">
    <a class="btn btn--primary" href="{{ route('spmb.gelombang.create', ['periode' => $periode]) }}">
        + Tambah Gelombang
    </a>

    <form method="GET" style="display:flex;gap:6px;align-items:center;">
        <label for="periode" style="font-size:.9rem;color:#555;">Periode</label>
        <select class="select" id="periode" name="periode" onchange="this.form.submit()" style="width:auto;">
            @foreach ($periodeTersedia as $p)
                <option value="{{ $p }}" @selected($p === $periode)>{{ $p }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:44px;">#</th>
                    <th>Gelombang</th>
                    <th>Rentang Tanggal</th>
                    <th>Keuntungan</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Pendaftar</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $g)
                    @php
                        $st = $g->status();
                        $warna = match ($st) {
                            'dibuka' => ['#e8f7ef', '#046a38'],
                            'belum'  => ['#f4f6f5', '#6b7280'],
                            default  => ['#fdf2f2', '#b91c1c'],
                        };
                    @endphp
                    <tr>
                        <td style="color:#888;">{{ $g->urutan }}</td>
                        <td>
                            <strong>{{ $g->nama }}</strong>
                            <br><small style="color:#777;">
                                kode: <code>{{ $g->kode }}</code>
                                @if ($g->sub) · {{ $g->sub }} @endif
                            </small>
                        </td>
                        <td>{{ $g->rentang }}</td>
                        <td>{{ $g->benefit ?: '—' }}</td>
                        <td style="text-align:center;">
                            <span class="badge" style="background:{{ $warna[0] }};color:{{ $warna[1] }};">
                                {{ $g->labelStatus() }}
                            </span>
                            @if (! $g->dibuka)
                                <br><small style="color:#b91c1c;">dinonaktifkan panitia</small>
                            @endif
                        </td>
                        <td style="text-align:center;font-weight:600;">
                            {{ $jumlahPendaftar[$g->kode] ?? 0 }}
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a class="btn btn--sm btn--ghost"
                               href="{{ route('spmb.gelombang.edit', $g) }}">Edit</a>

                            <form method="POST" style="display:inline;"
                                  action="{{ route('spmb.gelombang.toggle', $g) }}">
                                @csrf
                                <button class="btn btn--sm btn--ghost" type="submit">
                                    {{ $g->dibuka ? 'Tutup' : 'Buka' }}
                                </button>
                            </form>

                            <form method="POST" style="display:inline;"
                                  action="{{ route('spmb.gelombang.destroy', $g) }}"
                                  onsubmit="return confirm('Hapus {{ $g->nama }}?');">
                                @csrf @method('DELETE')
                                <button class="btn btn--sm btn--danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:#777;padding:28px;">
                            Belum ada gelombang untuk periode {{ $periode }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <h3 class="card__title" style="margin-bottom:6px;">Siapkan periode berikutnya</h3>
    <p style="color:#555;line-height:1.6;margin:0 0 12px;">
        Salin gelombang dari periode ini ke periode berikutnya. Tanggalnya digeser
        satu tahun otomatis, dan semuanya disalin dalam keadaan <strong>tertutup</strong>
        supaya tidak membuka pendaftaran sebelum Anda siap.
    </p>

    @php $periodeBerikut = $periodeTersedia[0] ?? null; @endphp
    @if ($periodeBerikut && $periodeBerikut !== $periode)
        <form method="POST" action="{{ route('spmb.gelombang.salin') }}"
              style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
            @csrf
            <input type="hidden" name="dari" value="{{ $periode }}">
            <input type="hidden" name="ke" value="{{ $periodeBerikut }}">
            <button class="btn btn--ghost" type="submit">
                Salin {{ $daftar->count() }} gelombang dari {{ $periode }} ke {{ $periodeBerikut }}
            </button>
        </form>
    @endif
</div>

@endsection
