<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Rapikan asesmen: cukup CBT dan Minat Bakat.
 *
 * Permintaan: hapus semua soal CBT dan Pengetahuan Umum yang lama, lalu isi
 * CBT dengan soal dari dokumen "SOAL TES SISWA BARU 2025".
 *
 * Yang dikerjakan migrasi ini:
 *  1. Hapus asesmen "umum" beserta soal & percobaannya (cascade).
 *  2. Kosongkan soal CBT lama (40 butir) dan percobaannya.
 *
 * Soal CBT yang baru diisi oleh SoalTes2025Seeder, supaya isinya mudah
 * ditinjau dan diubah tanpa menyentuh migrasi.
 *
 * Percobaan (attempts) ikut dihapus karena soal_ids pada attempt menunjuk
 * ke id soal lama yang sudah tidak ada. Membiarkannya akan menghasilkan
 * rincian jawaban yang menunjuk soal kosong.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- 1. Asesmen Pengetahuan Umum ----
        $umum = DB::table('assessments')->where('kode', 'umum')->first();

        if ($umum) {
            // attempts & questions punya foreign key cascadeOnDelete,
            // tetapi dihapus eksplisit agar tidak bergantung pada driver.
            $attemptIds = DB::table('attempts')->where('assessment_id', $umum->id)->pluck('id');

            if ($attemptIds->isNotEmpty()) {
                DB::table('answers')->whereIn('attempt_id', $attemptIds)->delete();
                DB::table('attempts')->whereIn('id', $attemptIds)->delete();
            }

            DB::table('questions')->where('assessment_id', $umum->id)->delete();
            DB::table('assessments')->where('id', $umum->id)->delete();
        }

        // ---- 2. Soal CBT lama ----
        $cbt = DB::table('assessments')->where('kode', 'cbt')->first();

        if ($cbt) {
            $attemptIds = DB::table('attempts')->where('assessment_id', $cbt->id)->pluck('id');

            if ($attemptIds->isNotEmpty()) {
                DB::table('answers')->whereIn('attempt_id', $attemptIds)->delete();
                DB::table('attempts')->whereIn('id', $attemptIds)->delete();
            }

            DB::table('questions')->where('assessment_id', $cbt->id)->delete();

            // Seluruh soal CBT baru berjumlah 30 butir. Nilai ini juga
            // ditetapkan ulang oleh SoalTes2025Seeder; di sini hanya jaring
            // pengaman bila seeder tidak sempat berjalan.
            DB::table('assessments')->where('id', $cbt->id)->update([
                'nama'          => 'Tes CBT',
                'jumlah_tampil' => 30,
                'durasi_menit'  => 30,
                'aktif'         => true,
                'updated_at'    => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Tidak dibalik: data soal lama sudah tidak relevan.
    }
};
