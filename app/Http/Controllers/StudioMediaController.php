<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudioMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Storage;

// [MODUL 5 - CREATOR STUDIO]
// CRUD konten khusus creator. Semua route-nya dijaga 2 middleware: auth:api + role:creator.
// Aturan tambahan: creator hanya boleh melihat/mengubah/menghapus konten MILIKNYA sendiri (403).

class StudioMediaController extends Controller
{
    /// [MODUL 5 - CREATOR STUDIO] READ: daftar konten milik creator yang sedang login line 18 - 27
    public function index() /// F2
    {
        $media = auth('api')->user()
            ->ownedMedia()
            ->withCount('users')
            ->latest()
            ->paginate(10);

        return MediaResource::collection($media);
    }


    public function store(StudioMediaRequest $request) /// F1
    {
        $data = $request->safe()->except('cover');

      
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

       
        $data['owner_id'] = auth('api')->id();

        $media = Media::create($data);

        return (new MediaResource($media->refresh()->load('owner')))
            ->response()
            ->setStatusCode(201);
    }

    
    public function show(Media $media)
    {
        $this->ensureOwner($media);

        return new MediaResource($media->load('owner')->loadCount('users'));
    }

    
    public function update(StudioMediaRequest $request, Media $media)
    {
        $this->ensureOwner($media);

        $data = $request->safe()->except('cover');

        if ($request->hasFile('cover')) {
            // hapus file lama supaya storage tidak penuh file yatim
            if ($media->cover_path) {
                Storage::disk('public')->delete($media->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $media->update($data);

        return new MediaResource($media->load('owner'));
    }

    
    public function destroy(Media $media)
    {
        $this->ensureOwner($media);

        if ($media->cover_path) {
            Storage::disk('public')->delete($media->cover_path);
        }

        $media->delete();

        return response()->json([
            'message' => "Konten '{$media->title}' berhasil dihapus dari Creator Studio",
        ]);
    }

   
    private function ensureOwner(Media $media): void
    {
        if (! $media->isOwnedBy(auth('api')->user())) {
            throw new HttpResponseException(response()->json([
                'message' => 'Akses ditolak. Konten ini milik creator lain.',
            ], 403));
        }
    }
}
