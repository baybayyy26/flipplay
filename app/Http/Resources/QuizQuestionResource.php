<?php
/// UAP: Bentuk JSON AMBIL SOAL: hanya sinopsis + 4 pilihan judul
/// Aturan 2 (tidak memuat/menandai jawaban benar), Teknis 5 (tanpa cover sebelum dijawab)

namespace App\Http\Resources;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/// [UAP - KUIS] respons AMBIL SOAL: hanya sinopsis + 4 pilihan judul.
/// TIDAK ada media_id jawaban, penanda benar, maupun cover (aturan bisnis 2, teknis 5).
class QuizQuestionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $titles = Media::whereIn('id', $this->option_ids)->pluck('title', 'id'); // [id => judul]

        return [
            'id'       => $this->id,
            'synopsis' => $this->media->synopsis,
            'options'  => collect($this->option_ids)->map(fn ($id) => [  // urutan mengikuti hasil acak yang disimpan  // ⭐ POIN 2-5 Aturan 2: hanya id + judul, tanpa penanda benar
                'id'    => $id,
                'title' => $titles[$id],
            ])->values(),
            'answered' => $this->isAnswered(),
        ];
    }
}
