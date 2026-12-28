<?php

namespace App\Http\Requests;

// [MODUL 5 - CREATOR STUDIO & FILE UPLOAD]
// Dipakai Creator Studio untuk tambah (POST) dan ubah (PATCH) konten.
// Aturan judul, type, genres, dll. DIWARISI dari MediaRequest (Modul 4),
// lalu ditambah aturan untuk file "cover".

class StudioMediaRequest extends MediaRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            /// [MODUL 5 - FILE UPLOAD] validasi jenis & ukuran file: harus gambar jpg/jpeg/png/webp, maks 2 MB line 16
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'cover.file'  => 'Cover harus berupa file',
            'cover.image' => 'Cover harus berupa gambar',
            'cover.mimes' => 'Cover harus berformat jpg, jpeg, png, atau webp',
            'cover.max'      => 'Ukuran cover maksimal 2 MB',
            // file terlalu besar bisa ditolak PHP (upload_max_filesize) sebelum aturan max dicek
            'cover.uploaded' => 'Cover gagal diunggah. Pastikan ukurannya maksimal 2 MB',
        ]);
    }
}
