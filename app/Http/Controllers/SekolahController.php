<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\JobVacancy;
use App\Support\Sekolah;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Halaman publik situs sekolah (bukan SPMB).
 * Artikel dibaca dari database.
 */
class SekolahController extends Controller
{
    public function beranda()
    {
        return view('sekolah.beranda', [
            'articles'     => Article::published()->featured()
                                ->orderByDesc('published_at')->limit(3)->get(),
            'announcements' => Announcement::published()->pinnedFirst()->limit(3)->get(),
            'testimonials' => Sekolah::testimonials(),
            'teachers'     => HomeController::teachers(),
            'sejarah'      => Sekolah::sejarah(),
            'contacts'     => Sekolah::contacts(),
        ]);
    }

    public function sejarah()
    {
        return view('sekolah.sejarah', [
            'sejarah' => Sekolah::sejarah(),
            'visi'    => Sekolah::visi(),
            'misi'    => Sekolah::misi(),
        ]);
    }

    public function guru()
    {
        return view('sekolah.guru', [
            'teachers' => HomeController::teachers(),
        ]);
    }

    public function artikel()
    {
        return view('sekolah.artikel', [
            'articles'   => Article::published()->orderByDesc('published_at')->get(),
            'categories' => Article::published()->distinct()->pluck('category')->sort()->values(),
        ]);
    }

    public function artikelDetail(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->first();

        if (! $article) {
            throw new NotFoundHttpException('Artikel tidak ditemukan.');
        }

        $article->increment('views');

        return view('sekolah.artikel-detail', [
            'article' => $article,
            'related' => Article::published()
                            ->where('id', '!=', $article->id)
                            ->orderByDesc('published_at')
                            ->limit(3)->get(),
        ]);
    }

    /**
     * Portal BKK — daftar lowongan kerja dari modul JobVacancy.
     * Filter: pencarian, lokasi, jenis pekerjaan, pendidikan, dan gaji minimum.
     */
    public function bkk(Request $request)
    {
        $q       = trim((string) $request->get('q'));
        $lokasi  = (string) $request->get('lokasi', 'semua');
        $jenis   = (string) $request->get('jenis', 'semua');
        $didik   = (string) $request->get('didik', 'semua');
        $gaji    = (string) $request->get('gaji', 'semua');

        $dasar = JobVacancy::aktif();

        $lowongan = (clone $dasar)
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('title', 'like', "%{$q}%")
                ->orWhere('company', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")))
            ->when($lokasi !== 'semua', fn ($b) => $b->where('location', $lokasi))
            ->when($jenis !== 'semua', fn ($b) => $b->where('job_type', $jenis))
            ->when($didik !== 'semua', fn ($b) => $b->where('education', $didik))
            ->when($gaji !== 'semua', fn ($b) => $b->where('salary_min', '>=', (int) $gaji))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        // pilihan filter diambil dari data yang benar-benar ada
        $semua = (clone $dasar)->get();

        return view('sekolah.bkk', [
            'lowongan'   => $lowongan,
            'totalAktif' => $semua->count(),
            'lokasiList' => $semua->pluck('location')->filter()->unique()->sort()->values(),
            'jenisList'  => $semua->pluck('job_type')->filter()->unique()->sort()->values(),
            'didikList'  => $semua->pluck('education')->filter()->unique()->sort()->values(),
            'terbaru'    => (clone $dasar)->orderByDesc('published_at')->orderByDesc('id')->take(4)->get(),
            'q'          => $q,
            'lokasi'     => $lokasi,
            'jenis'      => $jenis,
            'didik'      => $didik,
            'gaji'       => $gaji,
        ]);
    }

    /** Detail satu lowongan */
    public function bkkDetail(string $slug)
    {
        $v = JobVacancy::where('slug', $slug)->first();

        if (! $v || (! $v->is_published && ! (auth()->user()?->canAccessPanel()))) {
            throw new NotFoundHttpException('Lowongan tidak ditemukan.');
        }

        $lain = JobVacancy::aktif()
            ->where('id', '!=', $v->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('sekolah.bkk-detail', ['v' => $v, 'lain' => $lain]);
    }

    /** Tebak lokasi dari judul/isi lowongan (mis. "Lokasi: Cikarang") */
    private function deteksiLokasi(Announcement $a): ?string
    {
        $text = $a->title . ' ' . $a->body;

        if (preg_match('/lokasi\s*[:\-]?\s*([A-Za-z ]{3,30})/i', $text, $m)) {
            return trim(preg_replace('/\s+/', ' ', $m[1]));
        }

        foreach (['Cikarang', 'Bekasi', 'Jakarta', 'Karawang', 'Bandung', 'Bogor', 'Tangerang'] as $kota) {
            if (stripos($text, $kota) !== false) {
                return $kota;
            }
        }

        return null;
    }

    /** Informasi — diambil dari Pengumuman */
    public function informasi()
    {
        return view('sekolah.informasi', [
            'items'  => Announcement::published()
                            ->whereIn('category', ['Umum', 'Layanan', 'BKK', 'Akademik'])
                            ->pinnedFirst()->get(),
        ]);
    }

    /** Daftar pengumuman sekolah (lowongan BKK tidak ditampilkan di sini) */
    public function pengumuman()
    {
        return view('sekolah.pengumuman', [
            'announcements' => Announcement::published()
                                ->where('category', '!=', 'BKK')
                                ->pinnedFirst()->get(),
            'bkkCount'      => Announcement::published()->where('category', 'BKK')->count(),
        ]);
    }

    /** Detail pengumuman */
    public function pengumumanDetail(string $slug)
    {
        $item = Announcement::published()->where('slug', $slug)->first();

        if (! $item) {
            throw new NotFoundHttpException('Pengumuman tidak ditemukan.');
        }

        $item->increment('views');

        return view('sekolah.pengumuman-detail', [
            'item'  => $item,
            'lain'  => Announcement::published()->where('id', '!=', $item->id)
                            ->pinnedFirst()->limit(3)->get(),
        ]);
    }

    public function spmb()
    {
        return view('sekolah.spmb', [
            'posters' => HomeController::posters(),
        ]);
    }
}
