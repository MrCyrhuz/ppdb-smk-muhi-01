@extends('layouts.admin')

@section('title', 'Jadwal Gelombang')
@section('page_title', 'Jadwal Gelombang')
@section('page_subtitle', 'Periode ' . \App\Support\Sekolah::labelSpmb() . ' · tahun ajaran ' . \App\Support\Sekolah::tahunAjaran())

@section('content')

<div class="alert alert--info" style="margin-bottom:16px;">
    Tahun ajaran dan jadwal gelombang <strong>dihitung otomatis dari kalender</strong>.
    Setiap Desember, tahun ajaran berganti sendiri — tidak perlu mengubah kode.
    Periode saat ini: <strong>{{ \App\Support\Sekolah::labelSpmb() }}</strong>
    ({{ \App\Support\Sekolah::tahunAjaran() }}).
</div>

@php $daftar = \App\Support\Gelombang::ringkasan(); @endphp

<div class="card">
    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Gelombang</th>
                    <th>Periode</th>
                    <th>Keuntungan</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Pendaftar</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftar as $g)
                    @php
                        $jumlah = \App\Models\Pendaftar::where('jalur', $g['kode'])
                            ->where('tahun_ajaran', \App\Support\Sekolah::tahunAjaran())
                            ->count();
                    @endphp
                    <tr>
                        <td><strong>{{ $g['nama'] }}</strong><br><small style="color:#777;">{{ $g['sub'] }}</small></td>
                        <td>{{ $g['rentang'] }}</td>
                        <td>{{ $g['benefit'] }}</td>
                        <td style="text-align:center;">
                            @if ($g['status'] === 'dibuka')
                                <span class="badge badge--success">Dibuka</span>
                            @elseif ($g['status'] === 'belum')
                                <span class="badge badge--muted">Belum dibuka</span>
                            @else
                                <span class="badge" style="background:#fee2e2;color:#b91c1c;">Ditutup</span>
                            @endif
                        </td>
                        <td style="text-align:center;font-weight:600;">{{ $jumlah }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <h3 class="card__title" style="margin-bottom:6px;">Cara mengubah jadwal</h3>
    <p style="color:#555;line-height:1.6;margin:0;">
        Tanggal gelombang dihitung dari tahun ajaran berjalan dengan pola tetap:
        <strong>Gelombang 1</strong> Desember,
        <strong>Gelombang 2</strong> Januari–Februari,
        <strong>Gelombang 3</strong> Maret–April.
        Pola ini berulang otomatis untuk periode berikutnya.
    </p>
    <p style="color:#555;line-height:1.6;margin:10px 0 0;">
        Bila sekolah ingin <em>mengunci</em> tahun ajaran tertentu, isi variabel
        <code>TAHUN_AJARAN</code> di Railway (format <code>2027/2028</code>).
        Kosongkan kembali agar sistem menghitung sendiri dari kalender.
    </p>
</div>

@endsection
