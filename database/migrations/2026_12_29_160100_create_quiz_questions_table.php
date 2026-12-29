<?php
/// UAP: Membuat tabel baru quiz_questions (satu baris = satu soal milik satu user)
/// Teknis 1 (id soal, user_id, media_id jawaban benar, jawaban user, hasil, timestamps), Teknis 2 (relasi ke users & media)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/// [UAP - KUIS] tabel baru quiz_questions: satu baris = satu soal milik satu user
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();                                                                      // ID soal
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();                    // pemilik soal (user yang login)  // ⭐ POIN 2-4 relasi ke users (Teknis 2)
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();            // media JAWABAN BENAR (rahasia)  // ⭐ POIN 2-4 kunci jawaban, relasi ke media (Teknis 1-2)
            $table->json('option_ids');                                                        // 4 id media pilihan, urutan sudah diacak
            $table->foreignId('answer_media_id')->nullable()->constrained('media')->nullOnDelete(); // jawaban user (null = belum dijawab)  // ⭐ POIN 2-4 jawaban user (Teknis 1)
            $table->boolean('is_correct')->nullable();                                         // hasil jawaban (null = belum dijawab)
            $table->timestamps();                                                              // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
