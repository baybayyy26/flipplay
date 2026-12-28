<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToVibeListRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Exceptions\HttpResponseException;
/// [MODUL 4 - RELASI] Data user dan Vibe List (relasi many-to-many users <-> media)
/// Lanjutan class User + $vibeList di Modul 3, sekarang tersimpan di tabel pivot media_user

class UserController extends Controller
{
    // GET /api/users -> daftar user + jumlah media di vibe list masing-masing
    public function index()
    {
        $users = User::withCount('media')->orderBy('username')->paginate(10);

        return UserResource::collection($users);
    }

    // GET /api/users/{user} -> profil user beserta isi Vibe List-nya
    public function show(User $user)
    {
        return new UserResource($user->load('media')->loadCount('media')); // eager loading relasi media
    }

    // GET /api/users/{user}/vibe-list -> isi vibe list saja
    public function vibeList(User $user)
    {
        return MediaResource::collection($user->media()->orderByPivot('created_at')->get());
    }
    /// [MODUL 4 - RELASI] POST /api/users/{user}/vibe-list -> 201 / 409 (sudah ada) / 422 (validasi)

    public function addToVibeList(AddToVibeListRequest $request, User $user)
    {
        $this->ensureSelf($user); /// [MODUL 5 - PROTECTED] hanya boleh mengubah Vibe List sendiri

        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di Vibe List',
            ], 409);
        }

        try {
            $user->media()->attach($request->media_id); // attach = tambah baris baru di tabel pivot media_user
        } catch (UniqueConstraintViolationException $e) {
            // pengaman jika dua request datang bersamaan: unique(user_id, media_id) di database -> 409
            return response()->json([
                'message' => 'Media sudah ada di Vibe List',
            ], 409);
        }
        // ambil ulang media lewat relasi supaya data pivot (added_to_vibe_list_at) ikut terbawa

        $media = $user->media()->find($request->media_id);

        return response()->json([
            'message' => "'{$media->title}' berhasil ditambahkan ke Vibe List {$user->username}",
            'data'    => new MediaResource($media),
        ], 201);
    }

    /// [MODUL 4 - RELASI] DELETE /api/users/{user}/vibe-list/{media} -> 200 / 404 (tidak ada di Vibe List)

    public function removeFromVibeList(User $user, Media $media)
    {
        $this->ensureSelf($user); /// [MODUL 5 - PROTECTED] hanya boleh mengubah Vibe List sendiri

        $removed = $user->media()->detach($media->id); // detach = hapus baris di tabel pivot, hasilnya jumlah baris terhapus


        if ($removed === 0) {
            return response()->json([
                'message' => 'Media tidak ada di Vibe List user ini',
            ], 404);
        }

        return response()->json([
            'message' => "'{$media->title}' berhasil dihapus dari Vibe List {$user->username}",
        ]);
    }

    /// [MODUL 5 - PROTECTED] token milik baybay tidak boleh mengubah Vibe List vibetester -> 403
    private function ensureSelf(User $user): void
    {
        if (auth('api')->id() !== $user->id) {
            throw new HttpResponseException(response()->json([
                'message' => 'Akses ditolak. Kamu hanya boleh mengubah Vibe List milikmu sendiri.',
            ], 403));
        }
    }
}
