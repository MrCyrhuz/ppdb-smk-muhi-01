<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bank soal dikelola panitia lewat panel SPMB, bukan lagi hanya lewat seeder.
 *
 * Kolom `aktif` memungkinkan soal "diparkir" tanpa dihapus, sehingga
 * riwayat jawaban lama tetap utuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $t) {
            if (! Schema::hasColumn('questions', 'aktif')) {
                $t->boolean('aktif')->default(true)->after('dimensi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $t) {
            if (Schema::hasColumn('questions', 'aktif')) {
                $t->dropColumn('aktif');
            }
        });
    }
};
