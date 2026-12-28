<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToVibeListRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Exceptions\HttpResponseException;



class UserController extends Controller
{
    // GET /api/users -> daftar user + jumlah media di vibe list masing-masing
    public function index()
    {
        $users = User::withCount('media')->orderBy('username')->paginate(10);

        return UserResource::collection($users);
    }

    
    public function show(User $user)
    {
        return new UserResource($user->load('media')->loadCount('media')); /// B_L3
    }

    // GET /api/users/{user}/vibe-list -> isi vibe list saja
    public function vibeList(User $user)
    {
        return MediaResource::collection($user->media()->orderByPivot('created_at')->get());
    }


    public function addToVibeList(AddToVibeListRequest $request, User $user) ///  E_L2 40-67
    {
        $this->ensureSelf($user); /// [MODUL 5 - PROTECTED] hanya boleh mengubah vibe list sendiri line 40

        if ($user->media()->where('media_id', $request->media_id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di Vibe List',
            ], 409);
        }

        try {
            $user->media()->attach($request->media_id); /// E_L2 
        } catch (UniqueConstraintViolationException $e) {

            return response()->json([
                'message' => 'Media sudah ada di Vibe List',
            ], 409);
        }


        $media = $user->media()->find($request->media_id);

        return response()->json([
            'message' => "'{$media->title}' berhasil ditambahkan ke Vibe List {$user->username}",
            'data'    => new MediaResource($media),
        ], 201);
    }



    public function removeFromVibeList(User $user, Media $media) /// E_L3 71-86
    {
        $this->ensureSelf($user); /// [MODUL 5 - PROTECTED] hanya boleh mengubah vibe list sendiri line 70

        $removed = $user->media()->detach($media->id); /// E_L3


        if ($removed === 0) {
            return response()->json([
                'message' => 'Media tidak ada di Vibe List user ini',
            ], 404);
        }

        return response()->json([
            'message' => "'{$media->title}' berhasil dihapus dari Vibe List {$user->username}",
        ]);
    }

    /// [MODUL 5 - PROTECTED] token milik baybay tidak boleh mengubah vibe list vibetester -> 403 line 87 - 94
    private function ensureSelf(User $user): void
    {
        if (auth('api')->id() !== $user->id) {
            throw new HttpResponseException(response()->json([
                'message' => 'Akses ditolak. Kamu hanya boleh mengubah Vibe List milikmu sendiri.',
            ], 403));
        }
    }
}
