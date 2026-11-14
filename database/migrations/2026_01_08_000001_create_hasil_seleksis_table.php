<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_seleksis', function (Blueprint $t) {
            $t->id();

            $t->foreignId('pendaftar_id')->constrained('pendaftars')->cascadeOnDelete();

            // Status kelulusan
            $t->string('status')->default('pending');
            // pending | lulus | cadangan | tidak_lulus

            // Nilai akhir (boleh diisi panitia, atau dihitung dari asesmen)
            $t->unsignedTinyInteger('skor_akhir')->nullable();
            $t->string('peringkat')->nullable();          // mis. "12 dari 240"

            // Jurusan yang diterima (bisa berbeda dari pilihan)
            $t->string('jurusan_diterima')->nullable();

            // Pesan untuk peserta
            $t->text('catatan')->nullable();

            // Publikasi: null = belum diumumkan
            $t->timestamp('diumumkan_at')->nullable();

            // Petugas yang mengumumkan
            $t->foreignId('diumumkan_oleh')->nullable()->constrained('users')->nullOnDelete();

            $t->timestamps();

            $t->unique('pendaftar_id');
            $t->index(['status', 'diumumkan_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_seleksis');
    }
};
