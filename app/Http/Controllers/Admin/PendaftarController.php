<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Support\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->get('q'));
        $status = $request->get('status');
        $jalur  = $request->get('jalur');
        $jurusan = $request->get('jurusan');

        $pendaftars = Pendaftar::query()
            ->tahun(Sekolah::TAHUN_AJARAN)
            ->cari($q)
            ->status($status)
            ->when($jalur, fn ($b) => $b->where('jalur', $jalur))
            ->when($jurusan, fn ($b) => $b->where('jurusan', $jurusan))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Statistik untuk kartu ringkas
        $base = Pendaftar::tahun(Sekolah::TAHUN_AJARAN);

        return view('admin.spmb.pendaftar.index', [
            'pendaftars' => $pendaftars,
            'q'          => $q,
            'status'     => $status,
            'jalur'      => $jalur,
            'jurusan'    => $jurusan,
            'stat'       => [
                'total'   => (clone $base)->count(),
                'menunggu' => (clone $base)->where('status', 'menunggu')->count(),
                'terverifikasi' => (clone $base)->where('status', 'terverifikasi')->count(),
                'ditolak' => (clone $base)->where('status', 'ditolak')->count(),
            ],
            'opsiStatus'  => Pendaftar::STATUS,
            'opsiJalur'   => Pendaftar::JALUR,
            'opsiJurusan' => Pendaftar::JURUSAN,
        ]);
    }

    public function show(Pendaftar $pendaftar)
    {
        return view('admin.spmb.pendaftar.show', [
            'p'      => $pendaftar,
            'berkas' => $pendaftar->berkasTerunggah(),
            'status' => Pendaftar::STATUS,
        ]);
    }

    /** Ubah status verifikasi */
    public function verifikasi(Request $request, Pendaftar $pendaftar)
    {
        $data = $request->validate([
            'status'  => ['required', 'in:menunggu,terverifikasi,ditolak'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $pendaftar->update([
            'status'      => $data['status'],
            'catatan'     => $data['catatan'] ?? null,
            'verified_at' => $data['status'] === 'menunggu' ? null : now(),
        ]);

        return back()->with('success', "Status {$pendaftar->nama} diubah menjadi {$pendaftar->status_label}.");
    }

    public function destroy(Pendaftar $pendaftar)
    {
        $nama = $pendaftar->nama;
        $pendaftar->delete();   // berkas ikut terhapus (lihat model)

        return redirect()->route('admin.pendaftar.index')
            ->with('success', "Data pendaftar {$nama} dihapus.");
    }
}
