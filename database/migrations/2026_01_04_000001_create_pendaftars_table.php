<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftars', function (Blueprint $table) {
            $table->id();

            // Nomor pendaftaran, mis. PPDB-2027-0001
            $table->string('nomor', 30)->unique();
            $table->string('tahun_ajaran', 12)->default('2027/2028');

            // Data pribadi
            $table->string('nama', 120);
            $table->string('nisn', 10)->index();
            $table->string('email', 120)->index();
            $table->string('telepon', 20);
            // string, bukan enum — enum Postgres membuat perubahan nilai jadi sulit
            $table->string('jenis_kelamin', 1);
            $table->string('sekolah_asal', 150);
            $table->text('alamat');

            // Pilihan
            $table->string('jurusan', 20);          // tjkt | manajemen
            $table->string('jalur', 20);            // gelombang1..3

            // Berkas
            $table->string('berkas_raport')->nullable();
            $table->string('berkas_kk')->nullable();
            $table->string('berkas_akta')->nullable();
            $table->string('berkas_foto')->nullable();

            // Status verifikasi: menunggu | terverifikasi | ditolak
            $table->string('status', 20)->default('menunggu')->index();
            $table->text('catatan')->nullable();
            $table->timestamp('verified_at')->nullable();

            // Akun peserta (opsional)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamps();

            $table->index(['tahun_ajaran', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftars');
    }
};
