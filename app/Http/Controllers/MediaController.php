<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;



class MediaController extends Controller ///A_L2
{



    public function index(Request $request) ///
    {
        $media = Media::query() ///
            ->search($request->query('search'))   
            ->ofType($request->query('type'))     
            ->with('owner')                       /// [MODUL 5 - CREATOR STUDIO] ikut muat data creator pemilik line 21
            ->withCount('users')                  // 
            /// [MODUL 6 - FRONTEND] ?sort=latest -> konten terbaru di atas, supaya upload creator langsung terlihat di halaman utama line 24 - 26
            ->when($request->query('sort') === 'latest',
                fn ($q) => $q->latest('id'),
                fn ($q) => $q->orderBy('title'))
            ->paginate(10) ///
            ->withQueryString();                  

        return MediaResource::collection($media); //
    }


    public function show(Media $media)
    {
        // eager loading: relasi users dimuat sekaligus -> muncul di "collected_by"
        return new MediaResource($media->load(['users', 'owner'])->loadCount('users'));
    } ///ambil daftar user yang menyimpan media ini, dan hitung jumlahnya (users_count)

    /// [MODUL 5 - ROUTE] store, update, destroy PINDAH ke StudioMediaController (Creator Studio).
    /// Di sini hanya tersisa index & show = PUBLIC ROUTE (siapa saja boleh lihat katalog).
}
