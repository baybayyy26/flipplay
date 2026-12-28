<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

/// [MODUL 4 - CONTROLLER] Katalog publik FlipPlay (lanjutan VibeGrid di Modul 3)
/// Route: GET /api/media dan GET /api/media/{media}, tanpa login
class MediaController extends Controller
{


    /// [MODUL 4 - QUERY SCOPE] GET /api/media?search=...&type=...&sort=latest
    public function index(Request $request)
    {
        $media = Media::query()
            ->search($request->query('search'))   // scopeSearch di Model Media: cari judul
            ->ofType($request->query('type'))     // scopeOfType: filter anime/drama/manga/light_novel
            ->with('owner')                       /// [MODUL 5 - CREATOR STUDIO] eager loading data creator pemilik
            ->withCount('users')                  // jumlah user yang menyimpan media ini (collected_by_count)
            /// [MODUL 6 - FRONTEND] ?sort=latest -> konten terbaru di atas, supaya upload creator langsung terlihat di Beranda
            ->when($request->query('sort') === 'latest',
                fn ($q) => $q->latest('id'),
                fn ($q) => $q->orderBy('title'))
            ->paginate(10)                        // 10 data per halaman + info meta & links
            ->withQueryString();                  // parameter search/type ikut terbawa ke link halaman berikutnya

        return MediaResource::collection($media); /// [MODUL 4 - API RESOURCE] format JSON seragam
    }

    /// [MODUL 4 - RELASI] GET /api/media/{media}: detail + daftar user yang menyimpannya
    public function show(Media $media)
    {
        // eager loading: relasi users & owner dimuat sekaligus -> muncul di "collected_by" dan "owner"
        return new MediaResource($media->load(['users', 'owner'])->loadCount('users'));
    }

    /// [MODUL 5 - CREATOR STUDIO] store, update, destroy dipindah ke StudioMediaController.
    /// Di sini hanya tersisa index & show = PUBLIC ROUTE (siapa saja boleh melihat katalog).
}
