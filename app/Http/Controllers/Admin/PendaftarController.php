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
            ->tahun(Sekolah::tahunAjaran())
            ->cari($q)
            ->status($status)
            ->when($jalur, fn ($b) => $b->where('jalur', $jalur))
            ->when($jurusan, fn ($b) => $b->where('jurusan', $jurusan))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Statistik untuk kartu ringkas
        $base = Pendaftar::tahun(Sekolah::tahunAjaran());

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

    /**
     * Rincian jawaban per soal — HANYA untuk panitia SPMB.
     *
     * Peserta tidak lagi dapat melihat benar/salah maupun kunci jawaban;
     * halaman ini yang menjadi satu-satunya jalan melihat rincian tersebut.
     */
    public function rincian(Pendaftar $pendaftar)
    {
        $user = $pendaftar->user;

        $percobaan = $user
            ? \App\Models\Attempt::query()
                ->where('user_id', $user->id)
                ->with('assessment')
                ->orderBy('assessment_id')
                ->get()
            : collect();

        $rincian = [];

        foreach ($percobaan as $att) {
            $ids = $att->soal_ids ?: [];
            if (! $ids) {
                continue;
            }

            // Pertahankan urutan soal sesuai yang diundi untuk peserta ini.
            $soal = \App\Models\Question::query()
                ->whereIn('id', $ids)
                ->get()
                ->keyBy('id');

            $jawab = \Illuminate\Support\Facades\DB::table('answers')
                ->where('attempt_id', $att->id)
                ->pluck('jawaban', 'question_id');

            $butir = [];
            foreach ($ids as $i => $qid) {
                $q = $soal->get($qid);
                if (! $q) {
                    continue;
                }

                $dijawab = $jawab[$qid] ?? null;

                $butir[] = [
                    'urut'    => $i + 1,
                    'no'      => $q->no,
                    'teks'    => $q->teks,
                    'opsi'    => $q->opsi ?? [],
                    'dijawab' => $dijawab,
                    'kunci'   => $q->jawaban,
                    'benar'   => $dijawab !== null && $q->jawaban !== null
                        ? $dijawab === $q->jawaban
                        : null,
                ];
            }

            $rincian[] = [
                'attempt'  => $att,
                'asesmen'  => $att->assessment,
                'butir'    => $butir,
                'benar'    => $att->benar,
                'skor'     => $att->skor,
                'total'    => $att->total_soal,
                'status'   => $att->status,
            ];
        }

        return view('admin.spmb.pendaftar.rincian', [
            'p'       => $pendaftar,
            'rincian' => $rincian,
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
