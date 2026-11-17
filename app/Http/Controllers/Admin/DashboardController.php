<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\JobVacancy;
use App\Models\Pendaftar;
use App\Support\Sekolah;

class DashboardController extends Controller
{
    /**
     * Panel 1 — Admin Utama.
     *
     * Hanya menampilkan ringkasan isi situs sekolah: artikel (kegiatan),
     * pengumuman, dan lowongan BKK. Tidak memuat data pendaftaran murid baru,
     * karena itu milik panel SPMB.
     */
    public function index()
    {
        return view('admin.dashboard', [
            'stat' => [
                'artikel'    => Article::count(),
                'pengumuman' => Announcement::count(),
                'bkk'        => class_exists(JobVacancy::class) ? JobVacancy::count() : 0,
                'artikel_baru' => Article::where('created_at', '>=', now()->subDays(30))->count(),
            ],
            'artikel_terbaru' => Article::orderByDesc('id')->limit(5)->get(),
            'pengumuman_terbaru' => Announcement::orderByDesc('id')->limit(5)->get(),
        ]);
    }

    /**
     * Panel 2 — Admin SPMB.
     *
     * Ringkasan penerimaan murid baru: jumlah pendaftar, status verifikasi,
     * sebaran jurusan, dan pendaftar terbaru.
     */
    public function spmb()
    {
        $tahun = Sekolah::tahunAjaran();
        $base  = Pendaftar::tahun($tahun);

        return view('admin.spmb-dashboard', [
            'stat' => [
                'total'         => (clone $base)->count(),
                'menunggu'      => (clone $base)->where('status', 'menunggu')->count(),
                'terverifikasi' => (clone $base)->where('status', 'terverifikasi')->count(),
                'ditolak'       => (clone $base)->where('status', 'ditolak')->count(),
                'tjkt'          => (clone $base)->where('jurusan', 'tjkt')->count(),
                'manajemen'     => (clone $base)->where('jurusan', 'manajemen')->count(),
                'hari_ini'      => (clone $base)->whereDate('created_at', today())->count(),
            ],
            'terbaru' => (clone $base)->orderByDesc('id')->limit(6)->get(),
            'tahun'   => $tahun,
        ]);
    }
}
