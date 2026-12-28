<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

// Model User = class User dari Modul 3 (pemilik My Vibe List).
/// [MODUL 5 - JWT] implements JWTSubject: User bisa dijadikan isi token JWT line 15
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /// [MODUL 5 - ROLE] konstanta nama role supaya tidak salah ketik line 21 - 22
    public const ROLE_USER    = 'user';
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

    /// [MODUL 5 - ROLE] cek apakah user punya role tertentu, dipakai RoleMiddleware line 59 - 62
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    // ---------- JWT (modul 2.1) ----------

    /// [MODUL 5 - JWT] identitas yang disimpan di token (claim "sub") = id user line 67 - 70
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
