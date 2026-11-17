<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Perlebar kolom kunci jawaban.
 *
 * Sebelumnya `questions.jawaban` hanya VARCHAR(8) dan `answers.jawaban`
 * VARCHAR(4) — cukup untuk kode satu huruf ("A"/"B"), tetapi panitia kini
 * mengisi teks pilihan jawaban secara utuh lewat panel Bank Soal, sehingga
 * muncul galat:
 *   SQLSTATE[22001]: Data too long for column 'jawaban'
 *
 * Kedua kolom disamakan menjadi VARCHAR(500) agar kunci dapat menampung
 * teks pilihan apa pun yang diisi panitia.
 */
return new class extends Migration
{
    public function up(): void
    {
        // MySQL/MariaDB
        if (DB::getDriverName() === 'mysql') {
            if (Schema::hasColumn('questions', 'jawaban')) {
                DB::statement('ALTER TABLE `questions` MODIFY `jawaban` VARCHAR(500) NULL');
            }
            if (Schema::hasColumn('answers', 'jawaban')) {
                DB::statement('ALTER TABLE `answers` MODIFY `jawaban` VARCHAR(500) NULL');
            }

            return;
        }

        // PostgreSQL
        if (DB::getDriverName() === 'pgsql') {
            if (Schema::hasColumn('questions', 'jawaban')) {
                DB::statement('ALTER TABLE questions ALTER COLUMN jawaban TYPE VARCHAR(500)');
            }
            if (Schema::hasColumn('answers', 'jawaban')) {
                DB::statement('ALTER TABLE answers ALTER COLUMN jawaban TYPE VARCHAR(500)');
            }

            return;
        }

        // SQLite: kolom teks tidak punya batas panjang, tidak perlu diubah.
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            if (Schema::hasColumn('questions', 'jawaban')) {
                DB::statement('ALTER TABLE `questions` MODIFY `jawaban` VARCHAR(8) NULL');
            }
            if (Schema::hasColumn('answers', 'jawaban')) {
                DB::statement('ALTER TABLE `answers` MODIFY `jawaban` VARCHAR(4) NULL');
            }
        }
    }
};
