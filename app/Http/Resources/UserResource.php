<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;



class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [ /// D_L2
            'id'       => $this->id,
            'name'     => $this->name,
            'username' => $this->username,
            'role'     => $this->role, /// [MODUL 5 - ROLE] user / creator line 18

            
            'added_at' => $this->whenPivotLoaded('media_user', function () {
                return $this->pivot->created_at?->toDateTimeString();
            }),

            'vibe_list_count' => $this->whenCounted('media'),

            
            'vibe_list' => MediaResource::collection($this->whenLoaded('media')), /// D_L3
        ];
    }
}
