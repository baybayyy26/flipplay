<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudioMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Storage;

/// [MODUL 5 - CREATOR STUDIO]
/// CRUD konten khusus creator. Semua route-nya dijaga 2 middleware: auth:api + role:creator.
/// Aturan tambahan: creator hanya boleh melihat/mengubah/menghapus konten MILIKNYA sendiri (403).

class StudioMediaController extends Controller
{
    /// [MODUL 5 - CREATOR STUDIO] GET /api/studio/media -> daftar konten milik creator yang sedang login
    public function index()
    {
        $media = auth('api')->user()
            ->ownedMedia()
            ->withCount('users')
            ->latest()
            ->paginate(10);

        return MediaResource::collection($media);
    }

    /// [MODUL 5 - FILE UPLOAD] POST /api/studio/media (form-data) -> 201, validasi di StudioMediaRequest
    public function store(StudioMediaRequest $request)
    {
        $data = $request->safe()->except('cover');

        // simpan file ke storage/app/public/covers dengan nama acak, path-nya dicatat di kolom cover_path
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        // pemilik konten diambil dari token, bukan dari input form (tidak bisa dipalsukan)
        $data['owner_id'] = auth('api')->id();

        $media = Media::create($data);

        return (new MediaResource($media->refresh()->load('owner')))
            ->response()
            ->setStatusCode(201);
    }

    /// [MODUL 5 - CREATOR STUDIO] GET /api/studio/media/{media} -> detail konten milik sendiri
    public function show(Media $media)
    {
        $this->ensureOwner($media);

        return new MediaResource($media->load('owner')->loadCount('users'));
    }

    /// [MODUL 5 - FILE UPLOAD] PATCH /api/studio/media/{media}; ganti cover via POST + _method=PATCH (form-data)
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

    /// [MODUL 5 - CREATOR STUDIO] DELETE /api/studio/media/{media} -> konten & file cover ikut dihapus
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

    /// [MODUL 5 - CREATOR STUDIO] konten milik creator lain -> 403
    private function ensureOwner(Media $media): void
    {
        if (! $media->isOwnedBy(auth('api')->user())) {
            throw new HttpResponseException(response()->json([
                'message' => 'Akses ditolak. Konten ini milik creator lain.',
            ], 403));
        }
    }
}
