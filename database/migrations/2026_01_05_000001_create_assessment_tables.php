<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jenis asesmen
        Schema::create('assessments', function (Blueprint $t) {
            $t->id();
            $t->string('kode', 30)->unique();          // cbt | umum | minat
            $t->string('nama', 80);
            $t->string('deskripsi', 200)->nullable();
            $t->string('jenis', 16)->default('pilihan'); // pilihan | skala
            $t->unsignedSmallInteger('durasi_menit')->default(45);
            $t->unsignedTinyInteger('urutan')->default(1);
            $t->boolean('aktif')->default(true);
            $t->timestamps();
        });

        // Bank soal
        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $t->unsignedSmallInteger('no');
            $t->text('teks');
            $t->json('opsi')->nullable();              // null untuk soal skala
            $t->string('jawaban', 4)->nullable();      // kunci (null utk skala)
            $t->string('dimensi', 40)->nullable();     // utk minat: realistik/investigatif/...
            $t->timestamps();
            $t->unique(['assessment_id', 'no']);
        });

        // Percobaan peserta
        Schema::create('attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $t->timestamp('mulai_at');
            $t->timestamp('selesai_at')->nullable();
            $t->string('status', 16)->default('jalan');  // jalan | selesai | habis
            $t->unsignedTinyInteger('skor')->nullable();
            $t->unsignedSmallInteger('benar')->default(0);
            $t->unsignedSmallInteger('total_soal')->default(0);
            $t->json('profil')->nullable();              // hasil minat: skor per dimensi
            $t->timestamps();
            $t->index(['user_id', 'assessment_id', 'status']);
        });

        // Jawaban
        Schema::create('answers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attempt_id')->constrained()->cascadeOnDelete();
            $t->foreignId('question_id')->constrained()->cascadeOnDelete();
            $t->string('jawaban', 8)->nullable();
            $t->boolean('benar')->nullable();
            $t->timestamps();
            $t->unique(['attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('assessments');
    }
};
