<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Article;
use Illuminate\Database\Seeder;

/**
 * Memisahkan konten:
 *  - BKK / lowongan kerja  -> Pengumuman
 *  - Kegiatan sekolah      -> Artikel
 *  - Layanan & berkas      -> Pengumuman
 */
class PisahkanKontenSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Pindahkan artikel kategori BKK ke Pengumuman
        Article::whereIn('category', ['BKK', 'SPMB'])
            ->get()
            ->each(function (Article $a) {
                Announcement::updateOrCreate(
                    ['slug' => Announcement::makeSlug($a->title)],
                    [
                        'title'        => $a->title,
                        'category'     => $a->category === 'BKK' ? 'BKK' : 'SPMB',
                        'excerpt'      => $a->excerpt,
                        'body'         => $a->body,
                        'image'        => $a->image,
                        'tone'         => $a->tone,
                        'published_at' => $a->published_at,
                        'is_published' => $a->is_published,
                        'is_pinned'    => false,
                    ]
                );

                // gambar tidak dihapus karena sudah dipakai pengumuman
                $a->image = null;
                $a->delete();
            });

        // 2) Artikel Akademik/Prestasi/Kegiatan tetap di artikel
        Article::whereIn('category', ['Akademik', 'Prestasi', 'Kegiatan'])
            ->update(['category' => 'Kegiatan']);

        // 3) Berkas & layanan -> Pengumuman
        Article::where('category', 'Berkas')
            ->get()
            ->each(function (Article $a) {
                Announcement::updateOrCreate(
                    ['slug' => Announcement::makeSlug($a->title)],
                    [
                        'title'        => $a->title,
                        'category'     => 'Umum',
                        'excerpt'      => $a->excerpt,
                        'body'         => $a->body,
                        'image'        => $a->image,
                        'tone'         => $a->tone,
                        'published_at' => $a->published_at,
                        'is_published' => $a->is_published,
                        'is_pinned'    => false,
                    ]
                );

                $a->image = null;
                $a->delete();
            });
    }
}
