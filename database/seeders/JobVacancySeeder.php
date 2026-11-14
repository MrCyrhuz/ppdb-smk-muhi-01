<?php

namespace Database\Seeders;

use App\Models\JobVacancy;
use Illuminate\Database\Seeder;

/**
 * Contoh lowongan BKK — data awal agar halaman tidak kosong.
 * Hapus atau ubah lewat panel admin: /admin/bkk
 */
class JobVacancySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'title'         => 'Operator Produksi',
                'company'       => 'PT Astra Otoparts',
                'location'      => 'Cikarang',
                'placement'     => 'Pabrik',
                'job_type'      => 'Penuh waktu',
                'education'     => 'SMK TJKT',
                'gender'        => 'Laki-laki',
                'age_min'       => 18,
                'age_max'       => 24,
                'slots'         => 15,
                'salary_min'    => 4500000,
                'salary_max'    => 5300000,
                'description'   => 'Mengoperasikan mesin produksi komponen otomotif, memeriksa kualitas hasil produksi, dan menjaga kebersihan area kerja sesuai prosedur keselamatan.',
                'requirements'  => "Usia 18–24 tahun\nSehat jasmani dan rohani\nTinggi minimal 160 cm\nTidak bertato dan tidak merokok\nBersedia kerja shift",
                'benefits'      => "BPJS Kesehatan dan Ketenagakerjaan\nUang makan harian\nTunjangan transport\nAntar-jemput\nMess untuk karyawan luar kota",
                'contact_name'  => 'Siti Kholisoh',
                'contact_phone' => '081810847844',
                'deadline'      => now()->addDays(30),
                'is_pinned'     => true,
            ],
            [
                'title'         => 'Teknisi Jaringan',
                'company'       => 'PT Telkom Akses',
                'location'      => 'Bekasi',
                'placement'     => 'Proyek',
                'job_type'      => 'Kontrak',
                'education'     => 'SMK TJKT',
                'gender'        => 'Semua',
                'age_min'       => 18,
                'age_max'       => 27,
                'slots'         => 8,
                'salary_min'    => 4000000,
                'salary_max'    => 5000000,
                'description'   => 'Pemasangan dan pemeliharaan jaringan fiber optic serta penanganan gangguan jaringan pelanggan.',
                'requirements'  => "Lulusan SMK jurusan TJKT\nMemahami dasar jaringan dan fiber optic\nBersedia kerja di lapangan\nPunya SIM C lebih diutamakan",
                'benefits'      => "BPJS Kesehatan dan Ketenagakerjaan\nUang makan dan transport\nPelatihan sertifikasi\nBonus proyek",
                'contact_name'  => 'Rohili',
                'contact_phone' => '081222863006',
                'deadline'      => now()->addDays(21),
                'is_pinned'     => false,
            ],
            [
                'title'         => 'Staf Administrasi',
                'company'       => 'Koperasi Muhammadiyah Bekasi',
                'location'      => 'Bekasi',
                'placement'     => 'Kantor',
                'job_type'      => 'Penuh waktu',
                'education'     => 'SMK MPLB',
                'gender'        => 'Semua',
                'age_min'       => 18,
                'age_max'       => 25,
                'slots'         => 3,
                'salary_min'    => 3500000,
                'salary_max'    => 4200000,
                'description'   => 'Mengelola arsip, menyusun laporan administrasi, melayani anggota, dan mengoperasikan aplikasi perkantoran.',
                'requirements'  => "Lulusan SMK jurusan MPLB\nMenguasai Microsoft Office\nTeliti dan rapi\nMampu bekerja dalam tim",
                'benefits'      => "BPJS Kesehatan\nTunjangan hari raya\nLingkungan kerja nyaman",
                'contact_name'  => 'Siti Kholisoh',
                'contact_phone' => '081810847844',
                'deadline'      => now()->addDays(14),
                'is_pinned'     => false,
            ],
            [
                'title'         => 'Customer Service',
                'company'       => 'PT Bank Syariah Mitra',
                'location'      => 'Jakarta',
                'placement'     => 'Kantor',
                'job_type'      => 'Penuh waktu',
                'education'     => 'SMA/SMK',
                'gender'        => 'Semua',
                'age_min'       => 18,
                'age_max'       => 26,
                'slots'         => 5,
                'salary_min'    => 4200000,
                'salary_max'    => 5000000,
                'description'   => 'Melayani nasabah di kantor cabang, membuka rekening, menangani keluhan, dan menawarkan produk perbankan.',
                'requirements'  => "Berpenampilan rapi dan komunikatif\nTinggi minimal 155 cm\nMenguasai Microsoft Office\nBersedia ditempatkan di Jakarta",
                'benefits'      => "Gaji pokok dan insentif\nBPJS lengkap\nJenjang karier jelas\nPelatihan perbankan",
                'contact_name'  => 'Panitia BKK',
                'contact_phone' => '081810847844',
                'deadline'      => now()->addDays(10),
                'is_pinned'     => false,
            ],
            [
                'title'         => 'Magang Teknisi Komputer',
                'company'       => 'CV Solusi Digital',
                'location'      => 'Bekasi',
                'placement'     => 'Kantor',
                'job_type'      => 'Magang',
                'education'     => 'SMK TJKT',
                'gender'        => 'Semua',
                'age_min'       => 17,
                'age_max'       => 20,
                'slots'         => 4,
                'salary_note'   => 'Uang saku bulanan',
                'description'   => 'Program magang enam bulan untuk siswa kelas XII: perakitan komputer, instalasi sistem operasi, dan troubleshooting perangkat.',
                'requirements'  => "Siswa kelas XII atau lulusan baru\nMinat pada perangkat keras komputer\nBersedia magang 6 bulan",
                'benefits'      => "Uang saku bulanan\nSertifikat magang\nPengalaman kerja nyata\nPeluang diangkat sebagai karyawan",
                'contact_name'  => 'Rohili',
                'contact_phone' => '081222863006',
                'deadline'      => now()->addDays(45),
                'is_pinned'     => false,
            ],
        ];

        foreach ($data as $d) {
            $d['slug']         = JobVacancy::makeSlug($d['title']);
            $d['published_at'] = $d['published_at'] ?? now();
            $d['is_published'] = true;

            JobVacancy::updateOrCreate(['slug' => $d['slug']], $d);
        }
    }
}
