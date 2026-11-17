<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Support\Sekolah;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /** Antrian verifikasi — hanya yang berstatus menunggu */
    public function index(Request $request)
    {
        $q     = trim((string) $request->get('q'));
        $jalur = $request->get('jalur');

        $pendaftars = Pendaftar::query()
            ->tahun(Sekolah::tahunAjaran())
            ->where('status', 'menunggu')
            ->cari($q)
            ->when($jalur, fn ($b) => $b->where('jalur', $jalur))
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        $base = Pendaftar::tahun(Sekolah::tahunAjaran());

        return view('admin.spmb.verifikasi', [
            'pendaftars' => $pendaftars,
            'q'          => $q,
            'jalur'      => $jalur,
            'opsiJalur'  => Pendaftar::JALUR,
            'stat'       => [
                'menunggu'      => (clone $base)->where('status', 'menunggu')->count(),
                'terverifikasi' => (clone $base)->where('status', 'terverifikasi')->count(),
                'ditolak'       => (clone $base)->where('status', 'ditolak')->count(),
            ],
        ]);
    }

    /** Verifikasi cepat dari antrian */
    public function update(Request $request, Pendaftar $pendaftar)
    {
        $data = $request->validate([
            'status' => ['required', 'in:terverifikasi,ditolak,menunggu'],
        ]);

        $pendaftar->update([
            'status'      => $data['status'],
            'verified_at' => $data['status'] === 'menunggu' ? null : now(),
        ]);

        return back()->with('success', "{$pendaftar->nama} → {$pendaftar->status_label}.");
    }
}
