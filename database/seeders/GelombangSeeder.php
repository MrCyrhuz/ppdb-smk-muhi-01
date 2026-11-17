<?php

namespace Database\Seeders;

use App\Models\Gelombang;
use App\Support\PeriodeSpmb;
use Illuminate\Database\Seeder;

/**
 * Isi gelombang awal untuk periode berjalan.
 *
 * Setelah ini, panitia mengelola sendiri lewat panel SPMB → Jadwal Gelombang.
 * Seeder ini hanya menyiapkan data awal agar situs tidak kosong pada deploy
 * pertama. Aman diulang: memakai firstOrCreate, jadi tanggal yang sudah
 * diubah panitia tidak akan ditimpa.
 */
class GelombangSeeder extends Seeder
{
    public function run(): void
    {
        $periode = PeriodeSpmb::tahunAjaran();
        $tahunMasuk = (int) explode('/', $periode)[0];

        $daftar = [
            [
                'kode'    => 'gelombang1',
                'nama'    => 'Gelombang 1',
                'sub'     => 'Desember',
                'benefit' => 'Diskon biaya pendidikan 10%',
                'mulai'   => ($tahunMasuk - 1) . '-12-01',
                'selesai' => ($tahunMasuk - 1) . '-12-31',
                'urutan'  => 1,
            ],
            [
                'kode'    => 'gelombang2',
                'nama'    => 'Gelombang 2',
                'sub'     => 'Januari – Februari',
                'benefit' => 'Diskon biaya pendidikan 5%',
                'mulai'   => $tahunMasuk . '-01-01',
                'selesai' => $tahunMasuk . '-02-28',
                'urutan'  => 2,
            ],
            [
                'kode'    => 'gelombang3',
                'nama'    => 'Gelombang 3',
                'sub'     => 'Maret – April',
                'benefit' => 'Biaya normal',
                'mulai'   => $tahunMasuk . '-03-01',
                'selesai' => $tahunMasuk . '-04-30',
                'urutan'  => 3,
            ],
        ];

        foreach ($daftar as $g) {
            Gelombang::firstOrCreate(
                ['tahun_ajaran' => $periode, 'kode' => $g['kode']],
                $g + ['tahun_ajaran' => $periode, 'dibuka' => true]
            );
        }
    }
}
