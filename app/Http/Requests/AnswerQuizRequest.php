<?php
/// UAP: Validasi jawaban: dikirim sebagai media_id, ID yang tidak ada di katalog -> 422
/// Teknis 4 (jawaban berupa media ID, ID tidak ada di katalog ditolak, ID di luar 4 pilihan TIDAK ditolak tapi dihitung salah)

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/// [UAP - KUIS] jawaban dikirim sebagai media_id. ID yang tidak ada di katalog -> 422.
/// ID yang ada di katalog tapi bukan salah satu dari 4 pilihan TIDAK ditolak, tapi dihitung salah (di controller).
class AnswerQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'media_id' => ['required', 'integer', 'exists:media,id'],  // ⭐ POIN 2-3 Teknis 4: ID tidak ada di katalog -> 422
        ];
    }

    public function messages(): array
    {
        return [
            'media_id.required' => 'Pilih salah satu judul sebagai jawaban',
            'media_id.integer'  => 'media_id harus berupa angka',
            'media_id.exists'   => 'Media dengan id tersebut tidak ada di katalog',
        ];
    }
}
