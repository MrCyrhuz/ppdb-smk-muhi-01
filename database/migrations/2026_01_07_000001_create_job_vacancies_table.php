<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_vacancies', function (Blueprint $t) {
            $t->id();

            // Identitas lowongan
            $t->string('title');                        // Posisi, mis. "Operator Produksi"
            $t->string('company');                      // Nama perusahaan
            $t->string('slug')->unique();

            // Penempatan
            $t->string('location')->nullable();         // Kota / area
            $t->string('placement')->nullable();        // Penempatan: Kantor / Pabrik / Outlet

            // Ketentuan
            $t->string('job_type')->default('Penuh waktu');   // Penuh waktu / Magang / Paruh waktu
            $t->string('education')->nullable();        // Minimal pendidikan
            $t->string('gender')->nullable();           // Laki-laki / Perempuan / Semua
            $t->unsignedSmallInteger('age_min')->nullable();
            $t->unsignedSmallInteger('age_max')->nullable();
            $t->unsignedSmallInteger('slots')->nullable();    // Jumlah formasi

            // Gaji (disimpan sebagai rentang angka agar bisa difilter)
            $t->unsignedInteger('salary_min')->nullable();
            $t->unsignedInteger('salary_max')->nullable();
            $t->string('salary_note')->nullable();      // mis. "Nego", "UMK + tunjangan"

            // Isi
            $t->text('description')->nullable();        // Deskripsi pekerjaan
            $t->text('requirements')->nullable();       // Persyaratan (satu per baris)
            $t->text('benefits')->nullable();           // Fasilitas (satu per baris)

            // Kontak & berkas
            $t->string('contact_name')->nullable();
            $t->string('contact_phone')->nullable();
            $t->string('contact_email')->nullable();
            $t->string('apply_url')->nullable();

            // Publikasi
            $t->string('image')->nullable();            // poster lowongan
            $t->date('deadline')->nullable();           // batas lamaran
            $t->date('published_at')->nullable();
            $t->boolean('is_published')->default(true);
            $t->boolean('is_pinned')->default(false);   // tampil paling atas

            $t->timestamps();

            $t->index(['is_published', 'published_at']);
            $t->index('job_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
    }
};
