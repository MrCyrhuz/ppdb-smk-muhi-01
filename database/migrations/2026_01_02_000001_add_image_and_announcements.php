<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gambar sampul artikel
        Schema::table('articles', function (Blueprint $table) {
            $table->string('image')->nullable()->after('excerpt');
        });

        // Pengumuman
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 60)->default('Umum');
            $table->string('excerpt', 500)->nullable();
            $table->longText('body')->nullable();
            $table->string('image')->nullable();
            $table->string('tone', 20)->default('teal');
            $table->string('link_url')->nullable();          // tautan opsional (unduhan/pendaftaran)
            $table->date('published_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->boolean('is_pinned')->default(false);    // sematkan di atas
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
