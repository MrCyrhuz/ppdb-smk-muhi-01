<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pengaturan pengacakan pada jenis asesmen
        Schema::table('assessments', function (Blueprint $t) {
            $t->unsignedSmallInteger('jumlah_tampil')->default(20)->after('durasi_menit');
            $t->boolean('acak_soal')->default(true)->after('jumlah_tampil');
            $t->boolean('acak_opsi')->default(true)->after('acak_soal');
        });

        // Soal & urutan opsi yang diundi untuk tiap peserta
        Schema::table('attempts', function (Blueprint $t) {
            $t->json('soal_ids')->nullable()->after('total_soal');   // urutan id soal
            $t->json('opsi_seed')->nullable()->after('soal_ids');     // pengacakan opsi
        });
    }

    public function down(): void
    {
        Schema::table('attempts', function (Blueprint $t) {
            $t->dropColumn(['soal_ids', 'opsi_seed']);
        });

        Schema::table('assessments', function (Blueprint $t) {
            $t->dropColumn(['jumlah_tampil', 'acak_soal', 'acak_opsi']);
        });
    }
};
