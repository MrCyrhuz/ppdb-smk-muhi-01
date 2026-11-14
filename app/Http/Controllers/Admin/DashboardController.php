<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Pendaftar;
use App\Support\Sekolah;

class DashboardController extends Controller
{
    public function index()
    {
        $tahun = Sekolah::TAHUN_AJARAN;
        $base  = Pendaftar::tahun($tahun);

        return view('admin.dashboard', [
            'stat' => [
                'total'         => (clone $base)->count(),
                'menunggu'      => (clone $base)->where('status', 'menunggu')->count(),
                'terverifikasi' => (clone $base)->where('status', 'terverifikasi')->count(),
                'ditolak'       => (clone $base)->where('status', 'ditolak')->count(),
                'tjkt'          => (clone $base)->where('jurusan', 'tjkt')->count(),
                'manajemen'     => (clone $base)->where('jurusan', 'manajemen')->count(),
                'hari_ini'      => (clone $base)->whereDate('created_at', today())->count(),
                'artikel'       => Article::count(),
                'pengumuman'    => Announcement::count(),
            ],
            'terbaru'  => (clone $base)->orderByDesc('id')->limit(6)->get(),
            'tahun'    => $tahun,
        ]);
    }
}
