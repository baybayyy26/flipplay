<?php
/// UAP: Menambah kolom synopsis di tabel media (bahan soal kuis)
/// Teknis 2 (katalog minimal 4 media yang punya sinopsis, sinopsis TIDAK menyebut judul)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/// [UAP - KUIS] kolom sinopsis untuk soal kuis (sinopsis TIDAK boleh menyebut judul)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->text('synopsis')->nullable()->after('title'); // media tanpa sinopsis tidak dipakai sebagai jawaban benar  // ⭐ Teknis 2: kolom sinopsis
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn('synopsis');
        });
    }
};
