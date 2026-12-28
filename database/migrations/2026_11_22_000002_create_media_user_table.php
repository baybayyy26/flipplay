<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
/// [MODUL 4 - RELASI] Tabel pivot media_user: penghubung many-to-many users <-> media (Vibe List)
// Satu baris = satu user menyimpan satu media

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_user', function (Blueprint $table) {
            $table->id();
            // foreign key ke users & media; jika user/media dihapus, barisnya ikut terhapus (cascade)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->timestamps();                            // created_at = kapan media ditambahkan ke Vibe List

            // satu media hanya boleh sekali di Vibe List user yang sama (dasar respons 409)
            $table->unique(['user_id', 'media_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_user');
    }
};
