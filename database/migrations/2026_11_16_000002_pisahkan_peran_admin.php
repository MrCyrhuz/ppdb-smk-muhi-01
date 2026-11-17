<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pisahkan peran administrator menjadi dua peran panel yang berdiri sendiri.
 *
 * Sebelumnya:
 *   admin   -> boleh masuk panel admin
 *   panitia -> boleh masuk panel admin
 *
 * Sekarang:
 *   admin_utama -> panel /admin       (isi situs sekolah)
 *   admin_spmb  -> panel /panel-spmb  (penerimaan murid baru)
 *
 * Pemetaan data lama: 'admin' -> admin_utama, 'panitia' -> admin_spmb.
 * Aman diulang: baris yang sudah bernilai baru tidak tersentuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'admin')->update(['role' => 'admin_utama']);
        DB::table('users')->where('role', 'panitia')->update(['role' => 'admin_spmb']);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'admin_utama')->update(['role' => 'admin']);
        DB::table('users')->where('role', 'admin_spmb')->update(['role' => 'panitia']);
    }
};
