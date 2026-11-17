@extends('layouts.admin')

@section('title', 'Rincian Jawaban')
@section('page_title', 'Rincian Jawaban')
@section('page_subtitle', $p->nama . ' · ' . $p->nomor_pendaftaran)

@section('content')

<div class="alert alert--info" style="margin-bottom:16px;">
    <strong>Halaman ini hanya untuk panitia SPMB.</strong>
    Peserta tidak dapat melihat benar/salah per soal maupun kunci jawaban.
    Yang dilihat peserta hanya keputusan <em>lulus / tidak lulus</em>.
</div>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;">
    <a class="btn btn--ghost" href="{{ route('spmb.pendaftar.show', $p) }}">Kembali ke Detail</a>
    <a class="btn btn--ghost" href="{{ route('spmb.pendaftar.index') }}">Daftar Pendaftar</a>
</div>

@forelse ($rincian as $r)
    @php $att = $r['attempt']; @endphp

    <div class="card" style="margin-bottom:16px;">
        <div class="card__head" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h2 class="card__title" style="margin:0;">
                    {{ $r['asesmen']?->nama ?? 'Asesmen' }}
                </h2>
                <small style="color:#666;">
                    {{ $r['asesmen']?->labelJenis() }}
                    &middot; status: {{ $r['status'] }}
                    @if ($att->selesai_at)
                        &middot; selesai {{ $att->selesai_at->format('d/m/Y H:i') }}
                    @endif
                </small>
            </div>
            <div style="text-align:right;">
                @if ($r['asesmen'] && $r['asesmen']->is_skala)
                    <span class="badge badge--muted">Minat Bakat — tanpa benar/salah</span>
                @else
                    <div style="font-size:1.4rem;font-weight:700;color:#046a38;">
                        {{ $r['skor'] ?? 0 }}<span style="font-size:.7em;color:#888;">/100</span>
                    </div>
                    <small style="color:#666;">
                        {{ $r['benar'] ?? 0 }} benar dari {{ $r['total'] }} soal
                    </small>
                @endif
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:52px;text-align:center;">#</th>
                        <th>Soal</th>
                        <th style="width:230px;">Jawaban Peserta</th>
                        <th style="width:230px;">Kunci</th>
                        <th style="width:90px;text-align:center;">Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($r['butir'] as $b)
                        <tr>
                            <td style="text-align:center;color:#888;">{{ $b['urut'] }}</td>
                            <td>
                                <div style="max-width:520px;">
                                    {{ \Illuminate\Support\Str::limit($b['teks'], 130) }}
                                </div>
                                <small style="color:#999;">nomor {{ $b['no'] }} · {{ count($b['opsi']) }} pilihan</small>
                            </td>
                            <td>
                                @if ($b['dijawab'])
                                    {{ \Illuminate\Support\Str::limit($b['dijawab'], 60) }}
                                @else
                                    <span style="color:#b91c1c;">tidak dijawab</span>
                                @endif
                            </td>
                            <td style="color:#046a38;">
                                {{ $b['kunci'] ? \Illuminate\Support\Str::limit($b['kunci'], 60) : '—' }}
                            </td>
                            <td style="text-align:center;">
                                @if ($b['benar'] === true)
                                    <span class="badge badge--success">Benar</span>
                                @elseif ($b['benar'] === false)
                                    <span class="badge" style="background:#fee2e2;color:#b91c1c;">Salah</span>
                                @else
                                    <span class="badge badge--muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="card">
        <p style="color:#777;margin:0;">
            Peserta ini belum mengerjakan asesmen apa pun.
        </p>
    </div>
@endforelse

@endsection
