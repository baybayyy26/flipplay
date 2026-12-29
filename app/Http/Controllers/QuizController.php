<?php
/// UAP: Otak fitur kuis: ambil soal (store), jawab soal (answer), lihat skor (score)
/// Aturan 1 (acak 1 jawaban + 3 judul lain, urutan diacak), 3 (benar/salah ditentukan backend), 4 (jawab 2x -> 409), 5 (soal orang lain -> 403), Teknis 3-4

namespace App\Http\Controllers;

use App\Http\Requests\AnswerQuizRequest;
use App\Http\Resources\QuizQuestionResource;
use App\Http\Resources\QuizResultResource;
use App\Models\Media;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;

/// [UAP - KUIS] ambil soal (store), jawab soal (answer), lihat skor (score). Semua wajib login.
class QuizController extends Controller
{
    // POST /api/quiz/questions -> 201: satu soal baru (boleh walau soal sebelumnya belum dijawab)
    public function store(Request $request)
    {
        // aturan 1: backend memilih acak SATU media sebagai jawaban benar (hanya media yang punya sinopsis)
        $correct = Media::whereNotNull('synopsis')->inRandomOrder()->first();  // ⭐ POIN 2-3 Aturan 1: jawaban benar dipilih acak

        // aturan 1: ditambah TIGA judul lain yang berbeda, juga dipilih acak dari katalog
        $others = $correct
            ? Media::where('id', '!=', $correct->id)->where('title', '!=', $correct->title)->inRandomOrder()->limit(3)->pluck('id')  // ⭐ Aturan 1: 3 judul lain yang berbeda, acak
            : collect();

        if (! $correct || $others->count() < 3) {
            return response()->json([
                'message' => 'Katalog belum cukup: butuh minimal 4 media dan minimal 1 media yang punya sinopsis',
            ], 422);
        }

        // aturan 1: urutan 4 pilihan diacak, jadi posisi jawaban benar tidak bisa ditebak
        $options = $others->push($correct->id)->shuffle()->values()->all();  // ⭐ Aturan 1: urutan 4 pilihan diacak

        // teknis 3: user_id diambil dari user yang sedang login, bukan dari kiriman frontend
        $question = $request->user()->quizQuestions()->create([  // ⭐ Teknis 3: user_id dari user login
            'media_id'   => $correct->id,
            'option_ids' => $options,
        ]);

        return (new QuizQuestionResource($question->load('media')))
            ->additional(['message' => 'Soal baru siap. Tebak judul dari sinopsis berikut.'])
            ->response()
            ->setStatusCode(201);
    }

    // POST /api/quiz/questions/{quizQuestion}/answer { media_id } -> 200 / 403 / 409 / 422
    public function answer(AnswerQuizRequest $request, QuizQuestion $quizQuestion)
    {
        // aturan 5: hanya pemilik soal yang boleh menjawab
        if ($quizQuestion->user_id !== $request->user()->id) {  // ⭐ Aturan 5: soal milik orang lain -> 403
            return response()->json(['message' => 'Kamu hanya boleh menjawab soal milikmu sendiri'], 403);
        }

        // aturan 4: satu soal hanya boleh dijawab sekali
        if ($quizQuestion->isAnswered()) {  // ⭐ Aturan 4: dijawab kedua kali -> 409
            return response()->json(['message' => 'Soal ini sudah dijawab, jawaban kedua ditolak'], 409);
        }

        // aturan 3: benar/salah ditentukan BACKEND dengan membandingkan ke media_id yang disimpan.
        // media_id di luar 4 pilihan otomatis tidak sama dengan jawaban benar -> dihitung salah (teknis 4)
        $isCorrect = (int) $request->media_id === $quizQuestion->media_id;  // ⭐ POIN 2-3 Aturan 3: backend yang menilai (di luar 4 pilihan = salah)

        $quizQuestion->update([
            'answer_media_id' => $request->media_id,
            'is_correct'      => $isCorrect,
        ]);

        return (new QuizResultResource($quizQuestion->load('media', 'answerMedia')))
            ->additional([
                'message' => $isCorrect ? 'Benar! Tebakanmu tepat.' : 'Belum tepat.',
                'score'   => $request->user()->quizQuestions()->where('is_correct', true)->count(),
            ]);
    }

    // GET /api/quiz/score -> skor milik user yang login saja (aturan 5)
    public function score(Request $request)
    {
        $questions = $request->user()->quizQuestions();

        return response()->json([
            'data' => [
                'username' => $request->user()->username,
                'score'    => (clone $questions)->where('is_correct', true)->count(),  // skor = jumlah soal dijawab benar  // ⭐ Kebutuhan 3: skor = jumlah benar milik sendiri
                'answered' => (clone $questions)->whereNotNull('answer_media_id')->count(),
                'total'    => (clone $questions)->count(),                           // termasuk soal yang belum dijawab
            ],
        ]);
    }
}
