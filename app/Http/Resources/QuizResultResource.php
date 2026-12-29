<?php
/// UAP: Bentuk JSON SETELAH MENJAWAB: hasil benar/salah + judul yang benar (+ cover)
/// Kebutuhan 2 (user tahu jawabannya benar atau salah), Aturan 2 (judul benar baru dikirim setelah dijawab)

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/// [UAP - KUIS] respons SETELAH MENJAWAB: baru di sini judul yang benar dikirim (aturan bisnis 2)
class QuizResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'question_id'    => $this->id,
            'is_correct'     => $this->is_correct,
            'in_options'     => in_array($this->answer_media_id, $this->option_ids), // false = jawaban di luar 4 pilihan
            'your_answer'    => [
                'id'    => $this->answerMedia?->id,
                'title' => $this->answerMedia?->title,
            ],
            'correct_answer' => [  // ⭐ POIN 2-5 Aturan 2: judul benar baru dikirim setelah dijawab
                'id'        => $this->media->id,
                'title'     => $this->media->title,
                'type'      => $this->media->type,
                'cover_url' => $this->media->cover_url, // cover boleh tampil SETELAH dijawab
            ],
            'answered_at'    => $this->updated_at?->toDateTimeString(),
        ];
    }
}
