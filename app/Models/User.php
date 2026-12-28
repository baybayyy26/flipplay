<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;


class User extends Authenticatable implements JWTSubject
{
    
    use HasFactory, Notifiable;

   
    public const ROLE_USER    = 'user'; /// C1
    public const ROLE_CREATOR = 'creator';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role', /// [MODUL 5 - ROLE] role boleh diisi lewat create() line 29
    ];

    // Kolom rahasia tidak pernah ikut tampil di JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function media(): BelongsToMany ///B_L2
    {
        return $this->belongsToMany(Media::class)->withTimestamps();
    }

    /// [MODUL 5 - CREATOR STUDIO] konten yang DIBUAT creator ini (one-to-many lewat owner_id) line 53 - 56
    public function ownedMedia(): HasMany
    {
        return $this->hasMany(Media::class, 'owner_id');
    }

    
    public function hasRole(string ...$roles): bool /// C2 
    {
        return in_array($this->role, $roles, true);
    }

  

    
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /// [MODUL 5 - JWT] data tambahan di dalam token: role & username line 73 - 79
    public function getJWTCustomClaims()
    {
        return [
            'role'     => $this->role,
            'username' => $this->username,
        ];
    }
}
