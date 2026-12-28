<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

// Model Media = class Media dari Modul 3, tapi sekarang terhubung ke table "media".
class Media extends Model
{
    // Laravel menebak nama table dari nama Model. Ditulis jelas supaya pasti "media".
    protected $table = 'media';

    // Kolom yang boleh diisi lewat Media::create([...]) / update([...]) (mass assignment)
    protected $fillable = [
        'title',
        'type',
        'genres',
        'release_year',
        'rating',
        'creator',
        'total_units',
        'owner_id',   /// [MODUL 5 - CREATOR STUDIO] diisi otomatis dari user yang login line 27
        'cover_path', /// [MODUL 5 - FILE UPLOAD] path file cover line 28
    ];

    // Casting: genres (JSON di database) otomatis jadi array PHP, rating jadi float
    protected function casts(): array
    {
        return [
            'genres'       => 'array',
            'release_year' => 'integer',
            'rating'       => 'float',
            'total_units'  => 'integer',
        ];
    }

    public function users(): BelongsToMany /// B_L2
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /// [MODUL 5 - CREATOR STUDIO] creator pemilik konten ini (kebalikan dari User::ownedMedia) line 48 - 51
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /// [MODUL 5 - CREATOR STUDIO] apakah media ini milik user tertentu line 54 - 57
    public function isOwnedBy(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    // ---------- ACCESSOR & MUTATOR (modul 2.4) ----------

    // Mutator: judul dirapikan SEBELUM disimpan ("  Haikyuu!!  " -> "Haikyuu!!")
    protected function title(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => trim(preg_replace('/\s+/', ' ', $value)),
        );
    }

    // Accessor: kategori dihitung SAAT dibaca (seperti getCategory() di Modul 3)
    protected function category(): Attribute
    {
        return Attribute::make(
            get: fn () => in_array($this->type, ['anime', 'drama']) ? 'Tontonan' : 'Bacaan',
        );
    }

    // Accessor: satuan total_units sesuai jenis media
    protected function unitLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->type) {
                'anime', 'drama' => 'episode',
                'manga'          => 'chapter',
                'light_novel'    => 'volume',
                default          => 'unit',
            },
        );
    }

    /// [MODUL 5 - FILE UPLOAD] URL publik cover: "covers/abc.jpg" -> "http://127.0.0.1:8000/storage/covers/abc.jpg" line 91 - 96
    protected function coverUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null,
        );
    }

    // ---------- QUERY SCOPE (modul 2.4) ----------

    // Media::search('man') -> cari judul yang mengandung "man" (Unified Search di Modul 3)
    public function scopeSearch(Builder $query, ?string $keyword): void
    {
        if (filled($keyword)) {
            $query->where('title', 'like', '%' . $keyword . '%');
        }
    }

    // Media::ofType('anime') -> filter berdasarkan jenis
    public function scopeOfType(Builder $query, ?string $type): void
    {
        if (filled($type)) {
            $query->where('type', $type);
        }
    }
}
