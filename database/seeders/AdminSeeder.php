<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Akun admin bawaan.
 *
 * Di produksi WAJIB mengisi ADMIN_PASSWORD di environment — seeder akan
 * menolak berjalan bila kosong, agar tidak ada akun dengan password lemah.
 * Di lingkungan lokal, password acak dibuat dan ditampilkan sekali.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email    = env('ADMIN_EMAIL', 'admin@smkmuhammadiyah01bekasi.sch.id');
        $password = env('ADMIN_PASSWORD');

        $produksi = app()->environment('production');

        if (blank($password)) {
            if ($produksi) {
                $this->command?->error('ADMIN_PASSWORD belum diisi. Seeder admin dibatalkan.');
                $this->command?->warn('Set ADMIN_PASSWORD di environment, lalu jalankan ulang.');
                return;
            }

            // lokal: buat password acak, tampilkan sekali
            $password = Str::password(14);
            $this->command?->warn('ADMIN_PASSWORD kosong — memakai password acak:');
            $this->command?->line('   ' . $password);
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => env('ADMIN_NAME', 'Panitia SPMB'),
                'role'     => User::ROLE_ADMIN,
                'password' => Hash::make($password),
            ]
        );

        $this->command?->info('Admin: ' . $admin->email . ' (' . $admin->role . ')');
    }
}
