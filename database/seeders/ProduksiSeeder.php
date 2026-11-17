<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeder produksi.
 *
 * Sengaja TIDAK memuat data contoh (artikel, lowongan, pendaftar uji) —
 * hanya data yang wajib ada agar aplikasi bisa dipakai:
 *   1. akun admin        (AdminSeeder, password dari .env ADMIN_PASSWORD)
 *   2. bank soal asesmen (AssessmentSeeder)
 *   3. akun admin default bila ADMIN_PASSWORD belum diisi
 *
 * Jalankan: php artisan db:seed --class=ProduksiSeeder
 */
class ProduksiSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            GelombangSeeder::class,
            AssessmentSeeder::class,
        ]);

        $this->command?->info('');
        $this->command?->info('Seeder produksi selesai. Data contoh tidak dimuat.');
        $this->command?->info('Login admin memakai ADMIN_EMAIL / ADMIN_PASSWORD dari .env');
    }
}
