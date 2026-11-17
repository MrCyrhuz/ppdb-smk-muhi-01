<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftar;
use App\Support\Sekolah;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', Sekolah::tahunAjaran());
        $base  = Pendaftar::tahun($tahun);

        $total = (clone $base)->count();

        // Sebaran per jurusan
        $jurusan = collect(Pendaftar::JURUSAN)->map(fn ($label, $key) => [
            'kode'  => $key,
            'label' => $label,
            'n'     => (clone $base)->where('jurusan', $key)->count(),
        ])->values();

        // Sebaran per jalur
        $jalur = collect(Pendaftar::JALUR)->map(fn ($label, $key) => [
            'kode'  => $key,
            'label' => $label,
            'n'     => (clone $base)->where('jalur', $key)->count(),
        ])->values();

        // Sebaran per status
        $status = collect(Pendaftar::STATUS)->map(fn ($label, $key) => [
            'kode'  => $key,
            'label' => $label,
            'n'     => (clone $base)->where('status', $key)->count(),
            'tone'  => Pendaftar::STATUS_TONE[$key] ?? 'info',
        ])->values();

        // Sebaran jenis kelamin
        $gender = [
            ['label' => 'Laki-laki', 'n' => (clone $base)->where('jenis_kelamin', 'L')->count()],
            ['label' => 'Perempuan', 'n' => (clone $base)->where('jenis_kelamin', 'P')->count()],
        ];

        // Pendaftaran per hari (14 hari terakhir)
        // DATE() tidak ada di PostgreSQL — pakai driver untuk memilih ekspresi.
        $ekspresiTanggal = match (\DB::connection()->getDriverName()) {
            'pgsql' => "TO_CHAR(created_at, 'YYYY-MM-DD')",
            'sqlsrv' => 'CONVERT(date, created_at)',
            default => 'DATE(created_at)',
        };

        $harian = (clone $base)
            ->selectRaw("{$ekspresiTanggal} as tgl, COUNT(*) as n")
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('tgl')->orderBy('tgl')->pluck('n', 'tgl');

        // Daftar sekolah asal terbanyak
        $sekolah = (clone $base)
            ->selectRaw('sekolah_asal, COUNT(*) as n')
            ->groupBy('sekolah_asal')->orderByDesc('n')->limit(8)->get();

        return view('admin.spmb.laporan', [
            'tahun'    => $tahun,
            'total'    => $total,
            'jurusan'  => $jurusan,
            'jalur'    => $jalur,
            'status'   => $status,
            'gender'   => $gender,
            'harian'   => $harian,
            'sekolah'  => $sekolah,
            'terbaru'  => (clone $base)->orderByDesc('id')->limit(10)->get(),
        ]);
    }

    /** Ekspor CSV — bisa dibuka di Excel */
    public function ekspor(Request $request)
    {
        $tahun = $request->get('tahun', Sekolah::tahunAjaran());

        $rows = Pendaftar::tahun($tahun)->orderBy('id')->get();

        $nama = 'pendaftar-spmb-' . str_replace('/', '-', $tahun) . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$nama}\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');

            // BOM agar Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Nomor', 'Nama', 'NISN', 'Jenis Kelamin', 'Email', 'Telepon',
                'Sekolah Asal', 'Alamat', 'Jurusan', 'Jalur', 'Status',
                'Tanggal Daftar', 'Jumlah Berkas',
            ]);

            foreach ($rows as $p) {
                fputcsv($out, [
                    $p->nomor,
                    $p->nama,
                    $p->nisn,
                    $p->jenis_kelamin_label,
                    $p->email,
                    $p->telepon,
                    $p->sekolah_asal,
                    $p->alamat,
                    $p->jurusan_panjang,
                    $p->jalur_label,
                    $p->status_label,
                    $p->created_at?->format('Y-m-d H:i'),
                    count($p->berkasTerunggah()),
                ]);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
