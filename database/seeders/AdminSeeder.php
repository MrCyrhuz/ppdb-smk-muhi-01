<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat DUA akun admin yang terpisah:
 *
 *   admin_utama -> panel /admin       (isi situs: artikel, pengumuman, BKK)
 *   admin_spmb  -> panel /panel-spmb  (pendaftar, verifikasi, hasil)
 *
 * Kredensial diambil dari variabel lingkungan, jadi tidak ada password
 * tertulis di dalam kode:
 *
 *   ADMIN_EMAIL / ADMIN_PASSWORD          -> admin_utama
 *   SPMB_EMAIL  / SPMB_PASSWORD           -> admin_spmb
 *
 * Aman dijalankan berulang: memakai updateOrCreate, sehingga mengubah
 * variabel lalu redeploy akan menimpa password lama.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->buat(
            emailEnv: 'ADMIN_EMAIL',
            passEnv: 'ADMIN_PASSWORD',
            emailDefault: 'admin@smkmuhammadiyah01bekasi.sch.id',
            nama: 'Admin Utama Sekolah',
            peran: User::ROLE_ADMIN_UTAMA,
        );

        $this->buat(
            emailEnv: 'SPMB_EMAIL',
            passEnv: 'SPMB_PASSWORD',
            emailDefault: 'spmb@smkmuhammadiyah01bekasi.sch.id',
            nama: 'Panitia SPMB',
            peran: User::ROLE_ADMIN_SPMB,
        );
    }

    private function buat(
        string $emailEnv,
        string $passEnv,
        string $emailDefault,
        string $nama,
        string $peran,
    ): void {
        $email = strtolower(trim((string) env($emailEnv, $emailDefault)));
        $password = trim((string) env($passEnv, ''));

        // Di produksi, jangan pernah membuat akun dengan password kosong.
        if ($password === '') {
            if (app()->environment('production')) {
                $this->command?->warn(
                    "  {$peran}: {$passEnv} kosong — akun dilewati."
                );

                return;
            }

            // Di lokal/testing, pakai password bawaan agar seeder tetap jalan.
            $password = 'password';
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $nama,
                'password' => Hash::make($password),
                'role' => $peran,
                'email_verified_at' => now(),
            ],
        );

        // Kolom is_active masih ada di skema; pastikan akun bisa dipakai.
        if (array_key_exists('is_active', $user->getAttributes()) || 
            \Illuminate\Support\Facades\Schema::hasColumn('users', 'is_active')) {
            $user->forceFill(['is_active' => true])->save();
        }

        $this->command?->info("  {$peran}: {$email}");
    }
}
