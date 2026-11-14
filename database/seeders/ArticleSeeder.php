<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title'    => 'Lowongan Kerja PT Otomotif (Lokasi: Cikarang)',
                'category' => 'BKK',
                'tone'     => 'teal',
                'date'     => '2026-06-15',
                'featured' => true,
                'excerpt'  => 'Bursa Kerja Khusus SMK Muhammadiyah 01 Bekasi membuka informasi lowongan kerja dari PT Otomotif untuk lulusan SMK.',
                'body'     => "Bursa Kerja Khusus (BKK) SMK Muhammadiyah 01 Kota Bekasi menyampaikan informasi lowongan kerja bagi alumni dan lulusan SMK.\n\nPerusahaan: PT Otomotif. Lokasi penempatan: Cikarang, Jawa Barat. Posisi yang dibutuhkan mencakup operator produksi dan teknisi.\n\nPersyaratan umum: lulusan SMK semua jurusan, usia maksimal 22 tahun, sehat jasmani dan rohani, serta bersedia mengikuti seleksi.\n\nInformasi lebih lanjut dapat disampaikan langsung ke ruang BKK sekolah pada jam kerja Senin–Jumat, 08.00–15.00 WIB.",
            ],
            [
                'title'    => 'Selamat Idul Fitri',
                'category' => 'Informasi',
                'tone'     => 'green',
                'date'     => '2026-04-17',
                'featured' => true,
                'excerpt'  => 'Keluarga besar SMK Muhammadiyah 01 Kota Bekasi mengucapkan selamat Hari Raya Idul Fitri.',
                'body'     => "Keluarga besar SMK Muhammadiyah 01 Kota Bekasi mengucapkan selamat Hari Raya Idul Fitri 1447 H.\n\nSemoga ibadah kita diterima dan senantiasa mempererat silaturahmi antarwarga sekolah, alumni, dan masyarakat.\n\nSelama masa cuti bersama, layanan administrasi sekolah menyesuaikan kalender akademik yang berlaku.",
            ],
            [
                'title'    => 'Penetapan Awal Puasa, Idulfitri, dan Iduladha 1447 H',
                'category' => 'Informasi',
                'tone'     => 'green',
                'date'     => '2026-04-17',
                'featured' => true,
                'excerpt'  => 'Pengumuman penetapan awal ramadhan, idulfitri, dan iduladha 1447 H berdasarkan ketetapan Muhammadiyah.',
                'body'     => "Berdasarkan ketetapan Majelis Tarjih dan Tajdid Pimpinan Pusat Muhammadiyah, disampaikan penetapan awal bulan Hijriah 1447 H.\n\nWarga sekolah diimbau mengikuti kalender yang berlaku dan menyesuaikan kegiatan belajar mengajar.\n\nJadwal lengkap kegiatan keagamaan akan dikomunikasikan melalui wali kelas masing-masing.",
            ],
            [
                'title'    => 'Tes Kemampuan Akademik Tahun Ajaran 2025–2026',
                'category' => 'Akademik',
                'tone'     => 'blue',
                'date'     => '2025-11-21',
                'excerpt'  => 'Pelaksanaan Tes Kemampuan Akademik (TKA) bagi seluruh peserta didik SMK Muhammadiyah 01 Kota Bekasi.',
                'body'     => "Tes Kemampuan Akademik (TKA) dilaksanakan secara terjadwal bagi seluruh peserta didik.\n\nTes mencakup kemampuan dasar akademik serta materi kejuruan sesuai kompetensi keahlian masing-masing.\n\nHasil TKA menjadi bagian dari evaluasi pembelajaran dan pemetaan potensi peserta didik.",
            ],
            [
                'title'    => 'Pendaftaran Prakerin Mandiri 2025',
                'category' => 'Akademik',
                'tone'     => 'blue',
                'date'     => '2026-02-04',
                'excerpt'  => 'Pendaftaran Praktik Kerja Industri (Prakerin) mandiri dibuka untuk peserta didik kelas XI.',
                'body'     => "Pendaftaran Prakerin mandiri dibuka bagi peserta didik kelas XI yang akan melaksanakan praktik kerja industri.\n\nPeserta dapat mengajukan instansi tujuan dengan persetujuan pembimbing dan koordinator prakerin.\n\nBerkas pendaftaran diserahkan ke bagian kurikulum paling lambat sesuai jadwal yang ditetapkan.",
            ],
            [
                'title'    => 'Panduan Penggunaan Seragam',
                'category' => 'Berkas',
                'tone'     => 'teal',
                'date'     => '2026-04-17',
                'excerpt'  => 'Ketentuan penggunaan seragam sekolah bagi peserta didik SMK Muhammadiyah 01 Kota Bekasi.',
                'body'     => "Seragam sekolah dikenakan pada hari belajar yang ditetapkan, lengkap dengan atribut sekolah.\n\nPeserta didik wajib menjaga kerapian seragam dan kelengkapan atribut sesuai ketentuan.\n\nKetentuan berpakaian saat praktik kejuruan mengikuti arahan masing-masing program keahlian.",
            ],
            [
                'title'    => 'Struktur Organisasi',
                'category' => 'Berkas',
                'tone'     => 'teal',
                'date'     => '2026-04-17',
                'excerpt'  => 'Susunan pengelola dan struktur organisasi SMK Muhammadiyah 01 Kota Bekasi.',
                'body'     => "Struktur organisasi SMK Muhammadiyah 01 Kota Bekasi disusun untuk memastikan penyelenggaraan pendidikan berjalan tertib dan terarah.\n\nKepala Sekolah memimpin penyelenggaraan sekolah, dibantu Wakil Kepala Sekolah Bidang Kurikulum, kependidikan, dan kesiswaan.\n\nBagian Tata Usaha menangani administrasi dan layanan, sedangkan masing-masing program keahlian dipimpin oleh Ketua Program Keahlian (Kaprog).\n\nWali kelas dan guru pembimbing mendampingi peserta didik dalam kegiatan belajar, praktik kejuruan, dan pembinaan karakter.",
            ],
        ];

        foreach ($items as $i) {
            Article::updateOrCreate(
                ['slug' => Article::makeSlug($i['title'])],
                [
                    'title'        => $i['title'],
                    'category'     => $i['category'],
                    'tone'         => $i['tone'],
                    'excerpt'      => $i['excerpt'],
                    'body'         => $i['body'],
                    'published_at' => $i['date'],
                    'is_published' => true,
                    'is_featured'  => $i['featured'] ?? false,
                ]
            );
        }
    }
}
