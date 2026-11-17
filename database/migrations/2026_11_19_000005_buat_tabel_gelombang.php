<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Gelombang SPMB dikelola panitia lewat panel, bukan dipaku di kode.
 *
 * Setiap tahun panitia mengisi tanggal tiap gelombang. Kolom `tahun_ajaran`
 * memisahkan gelombang per periode, sehingga riwayat periode lama tetap utuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gelombangs', function (Blueprint $table) {
            $table->id();

            // Periode, mis. "2027/2028"
            $table->string('tahun_ajaran', 9);

            // Kode yang disimpan di pendaftars.jalur: gelombang1 / gelombang2 / ...
            $table->string('kode', 20);

            $table->string('nama', 60);
            $table->string('sub', 60)->nullable();       // "Desember"
            $table->string('benefit', 120)->nullable();  // "Diskon biaya 10%"

            $table->date('mulai');
            $table->date('selesai');

            // Panitia bisa menutup lebih awal / membuka paksa.
            $table->boolean('dibuka')->default(true);

            $table->unsignedSmallInteger('urutan')->default(1);
            $table->timestamps();

            // Satu kode gelombang hanya boleh ada sekali per periode.
            $table->unique(['tahun_ajaran', 'kode']);
            $table->index(['tahun_ajaran', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gelombangs');
    }
};
