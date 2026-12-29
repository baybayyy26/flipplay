<?php
/// UAP: Tambahan relasi quizQuestions() -> satu user punya banyak soal (cari komentar [UAP])
/// Teknis 3 (soal dibuat atas nama user login), Aturan 5 (skor hanya dihitung dari soal milik sendiri)

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

/// [MODUL 4 - MODEL] User = lanjutan class User Modul 3. [MODUL 5 - JWT] JWTSubject: model ini bisa dibuatkan token
class User extends Authenticatable implements JWTSubject
{
    // HasFactory untuk factory/seeder, Notifiable bawaan Laravel
    use HasFactory, Notifiable;

    /// [MODUL 5 - ROLE] dua role yang dipakai di seluruh aplikasi
    public const ROLE_USER    = 'user';
    public const ROLE_CREATOR = 'creator';
    // kolom yang boleh diisi lewat User::create([...]) (mass assignment)
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role', /// [MODUL 5 - ROLE] role boleh diisi lewat create()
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
    /// [UAP - KUIS] satu user punya banyak soal kuis (relasi one-to-many ke quiz_questions)
    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);  // ⭐ relasi untuk Teknis 3 & Aturan 5
    }

    /// [MODUL 4 - RELASI] many-to-many: Vibe List user, lewat tabel pivot media_user

    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class)->withTimestamps();
    }

    /// [MODUL 5 - CREATOR STUDIO] konten yang DIBUAT creator ini (one-to-many lewat owner_id)
    public function ownedMedia(): HasMany
    {
        return $this->hasMany(Media::class, 'owner_id');
    }

    /// [MODUL 5 - ROLE] dipakai RoleMiddleware: $user->hasRole("creator")
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /// [MODUL 5 - JWT] dua method wajib dari JWTSubject

    // id user disimpan sebagai "sub" (subject) di payload token
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /// [MODUL 5 - JWT] data tambahan di dalam payload token: role & username
    public function getJWTCustomClaims()
    {
        return [
            'role'     => $this->role,
            'username' => $this->username,
        ];
    }
}
