<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilSeleksi;
use App\Models\Pendaftar;
use App\Support\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Pengumuman hasil seleksi SPMB.
 * Panitia memutuskan status tiap pendaftar, lalu mengumumkannya.
 */
class HasilController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->get('q'));
        $status = (string) $request->get('status', 'semua');

        $pendaftars = Pendaftar::tahun()
            ->when($q !== '', fn ($b) => $b->cari($q))
            ->when($status === 'sudah', fn ($b) => $b->whereHas('hasilSeleksi',
                fn ($w) => $w->whereNotNull('diumumkan_at')))
            ->when($status === 'belum', fn ($b) => $b->whereDoesntHave('hasilSeleksi',
                fn ($w) => $w->whereNotNull('diumumkan_at')))
            ->with('hasilSeleksi')
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        // ringkasan
        $semua = Pendaftar::tahun()->with('hasilSeleksi')->get();

        $ringkas = [
            'total'       => $semua->count(),
            'diumumkan'   => $semua->filter(fn ($p) => $p->hasilSeleksi?->sudah_diumumkan)->count(),
            'lulus'       => $semua->filter(fn ($p) => $p->hasilSeleksi?->sudah_diumumkan && $p->hasilSeleksi->status === 'lulus')->count(),
            'cadangan'    => $semua->filter(fn ($p) => $p->hasilSeleksi?->sudah_diumumkan && $p->hasilSeleksi->status === 'cadangan')->count(),
            'tidak_lulus' => $semua->filter(fn ($p) => $p->hasilSeleksi?->sudah_diumumkan && $p->hasilSeleksi->status === 'tidak_lulus')->count(),
        ];

        return view('admin.spmb.hasil.index', [
            'pendaftars' => $pendaftars,
            'ringkas'    => $ringkas,
            'q'          => $q,
            'status'     => $status,
            'tahun'      => Sekolah::tahunAjaran(),
        ]);
    }

    /** Form putuskan / ubah hasil satu pendaftar */
    public function edit(Pendaftar $pendaftar)
    {
        $hasil = $pendaftar->hasilSeleksi ?? new HasilSeleksi([
            'pendaftar_id' => $pendaftar->id,
            'status'       => 'pending',
        ]);

        // saran skor dari asesmen
        $user = $pendaftar->user;
        $saran = null;

        if ($user) {
            $skor = DB::table('attempts')
                ->join('assessments', 'assessments.id', '=', 'attempts.assessment_id')
                ->where('attempts.user_id', $user->id)
                ->whereIn('attempts.status', ['selesai', 'habis'])
                ->where('assessments.jenis', 'pilihan')
                ->pluck('attempts.skor');

            if ($skor->count()) {
                $saran = (int) round($skor->avg());
            }
        }

        return view('admin.spmb.hasil.form', [
            'p'      => $pendaftar,
            'hasil'  => $hasil,
            'saran'  => $saran,
            'statusList' => HasilSeleksi::STATUS,
        ]);
    }

    /** Simpan keputusan */
    public function update(Request $request, Pendaftar $pendaftar)
    {
        $data = $request->validate([
            'status'      => ['required', 'in:' . implode(',', array_keys(HasilSeleksi::STATUS))],
            'skor_akhir'  => ['nullable', 'integer', 'min:0', 'max:100'],
            'peringkat'   => ['nullable', 'string', 'max:40'],
            'jurusan_diterima' => ['nullable', 'string', 'max:60'],
            'catatan'     => ['nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Status kelulusan wajib dipilih.',
            'status.in'       => 'Status kelulusan tidak valid.',
            'skor_akhir.max'  => 'Nilai akhir maksimal 100.',
        ]);

        $hasil = HasilSeleksi::firstOrNew(['pendaftar_id' => $pendaftar->id]);
        $hasil->fill($data);

        // Tandai sudah diumumkan bila status bukan pending
        if ($request->boolean('umumkan') && $data['status'] !== 'pending') {
            $hasil->diumumkan_at  = $hasil->diumumkan_at ?? now();
            $hasil->diumumkan_oleh = $hasil->diumumkan_oleh ?? auth()->id();
        }

        // Tarik pengumuman bila diminta
        if ($request->boolean('tarik')) {
            $hasil->diumumkan_at   = null;
            $hasil->diumumkan_oleh = null;
        }

        $hasil->pendaftar_id = $pendaftar->id;
        $hasil->save();

        return redirect()->route('admin.spmb.hasil.index')
            ->with('success', 'Hasil seleksi ' . $pendaftar->nama . ' berhasil disimpan.');
    }

    /** Umumkan sekaligus untuk semua yang sudah diputuskan */
    public function umumkanSemua(Request $request)
    {
        $jumlah = HasilSeleksi::whereNull('diumumkan_at')
            ->where('status', '!=', 'pending')
            ->update([
                'diumumkan_at'   => now(),
                'diumumkan_oleh' => auth()->id(),
                'updated_at'     => now(),
            ]);

        return back()->with('success', $jumlah
            ? "{$jumlah} hasil seleksi berhasil diumumkan."
            : 'Tidak ada hasil yang siap diumumkan. Putuskan status terlebih dahulu.');
    }

    /** Tarik semua pengumuman */
    public function tarikSemua()
    {
        $jumlah = HasilSeleksi::whereNotNull('diumumkan_at')
            ->update(['diumumkan_at' => null, 'diumumkan_oleh' => null, 'updated_at' => now()]);

        return back()->with('success', "{$jumlah} pengumuman ditarik kembali.");
    }
}
