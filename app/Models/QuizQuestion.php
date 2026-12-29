<?php
/// UAP: Model soal kuis + relasi ke user & media + penentu sudah dijawab atau belum (isAnswered)
/// Teknis 1-2 (data soal & relasinya), Aturan 4 (soal yang sudah dijawab tidak boleh dijawab lagi)

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/// [UAP - KUIS] satu soal kuis: jawaban benar (media_id), 4 pilihan, dan hasil jawaban user
class QuizQuestion extends Model
{
    protected $fillable = ['user_id', 'media_id', 'option_ids', 'answer_media_id', 'is_correct'];

    protected function casts(): array
    {
        return [
            'option_ids' => 'array',   // JSON di database <-> array PHP
            'is_correct' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /// media yang menjadi JAWABAN BENAR (sinopsisnya ditampilkan sebagai soal)
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    /// media yang DIPILIH user saat menjawab
    public function answerMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'answer_media_id');
    }

    /// aturan bisnis 4: soal dianggap sudah dijawab kalau answer_media_id sudah terisi
    public function isAnswered(): bool
    {
        return $this->answer_media_id !== null;  // ⭐ Aturan 4: penanda soal sudah dijawab
    }
}
