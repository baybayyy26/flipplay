<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/// [MODUL 4 - API RESOURCE] "Cetakan" JSON untuk User.
/// Password tidak pernah ikut tampil karena tidak dicantumkan di sini (dan ada di $hidden Model User).
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'username' => $this->username,
            'role'     => $this->role, /// [MODUL 5 - ROLE] user / creator, dipakai frontend untuk menu Creator Studio

            // hanya muncul jika user diambil LEWAT relasi media (data pivot media_user)
            'added_at' => $this->whenPivotLoaded('media_user', function () {
                return $this->pivot->created_at?->toDateTimeString();
            }),

            'vibe_list_count' => $this->whenCounted('media'), // muncul jika controller memanggil withCount/loadCount

            // whenLoaded: isi Vibe List hanya muncul jika relasi media sudah dimuat (eager loading)
            'vibe_list' => MediaResource::collection($this->whenLoaded('media')),
        ];
    }
}
