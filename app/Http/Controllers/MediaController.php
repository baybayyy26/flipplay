<?php

namespace App\Http\Controllers;

use App\Http\Requests\MediaRequest;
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
            ->withCount('users')                  // 
            ->orderBy('title')
            ->paginate(10) ///
            ->withQueryString();                  

        return MediaResource::collection($media); //
    }


    public function show(Media $media)
    {
        // eager loading: relasi users dimuat sekaligus -> muncul di "collected_by"
        return new MediaResource($media->load('users')->loadCount('users'));
    } ///ambil daftar user yang menyimpan media ini, dan hitung jumlahnya (users_count)

    // POST /api/media -> tambah media baru. Validasi gagal -> otomatis 422
    public function store(MediaRequest $request) /// C_L1
    { ///nambah media baru
        $media = Media::create($request->validated());

        // refresh(): ambil ulang dari database supaya nilai default (rating 0) ikut tampil
        return (new MediaResource($media->refresh()))
            ->response()
            ->setStatusCode(201);                 // 201 Created
    }

    
    public function update(MediaRequest $request, Media $media) /// C_L1
    {
        $media->update($request->validated());

        return new MediaResource($media);         // 200 OK
    }


    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json([
            'message' => "Media '{$media->title}' berhasil dihapus",
        ]);
    }
}
