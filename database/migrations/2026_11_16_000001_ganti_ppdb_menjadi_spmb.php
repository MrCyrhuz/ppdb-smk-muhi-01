<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ubah data lama bertanda PPDB menjadi SPMB.
 *
 * Dijalankan sekali saat deploy. Aman diulang: bila tidak ada baris yang cocok,
 * tidak terjadi apa-apa.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Nomor pendaftaran: PPDB-2027-0001 -> SPMB-2027-0001
        foreach (DB::table('pendaftars')->where('nomor', 'like', 'PPDB-%')->pluck('id') as $id) {
            $nomor = DB::table('pendaftars')->where('id', $id)->value('nomor');

            DB::table('pendaftars')
                ->where('id', $id)
                ->update(['nomor' => preg_replace('/^PPDB-/', 'SPMB-', $nomor)]);
        }

        // Kategori pengumuman & artikel: 'PPDB' -> 'SPMB'
        foreach (['announcements', 'articles'] as $tabel) {
            if (DB::getSchemaBuilder()->hasTable($tabel)) {
                DB::table($tabel)->where('category', 'PPDB')->update(['category' => 'SPMB']);
            }
        }

        // Nama panitia lama
        DB::table('users')->where('name', 'Panitia PPDB')->update(['name' => 'Panitia SPMB']);
    }

    public function down(): void
    {
        foreach (DB::table('pendaftars')->where('nomor', 'like', 'SPMB-%')->pluck('id') as $id) {
            $nomor = DB::table('pendaftars')->where('id', $id)->value('nomor');

            DB::table('pendaftars')
                ->where('id', $id)
                ->update(['nomor' => preg_replace('/^SPMB-/', 'PPDB-', $nomor)]);
        }

        foreach (['announcements', 'articles'] as $tabel) {
            if (DB::getSchemaBuilder()->hasTable($tabel)) {
                DB::table($tabel)->where('category', 'SPMB')->update(['category' => 'PPDB']);
            }
        }

        DB::table('users')->where('name', 'Panitia SPMB')->update(['name' => 'Panitia PPDB']);
    }
};
