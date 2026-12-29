<?php
/// UAP: Tambahan synopsis ke daftar kolom yang boleh diisi (cari komentar [UAP])
/// Teknis 2 (media punya sinopsis untuk soal kuis)

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

/// [MODUL 4 - MODEL] Media = lanjutan class Media di Modul 3, sekarang terhubung ke tabel "media"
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
        'owner_id',   /// [MODUL 5 - CREATOR STUDIO] diisi otomatis dari user yang login
        'cover_path', /// [MODUL 5 - FILE UPLOAD] lokasi file cover di storage
        'synopsis',   /// [UAP - KUIS] sinopsis untuk soal kuis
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
    /// [MODUL 4 - RELASI] many-to-many: user yang menyimpan media ini di Vibe List
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /// [MODUL 5 - CREATOR STUDIO] creator pemilik konten ini (kebalikan dari User::ownedMedia)
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /// [MODUL 5 - CREATOR STUDIO] apakah media ini milik user tertentu (dipakai ensureOwner)
    public function isOwnedBy(User $user): bool
    {
        return $this->owner_id === $user->id;
    }

    /// [MODUL 4 - ACCESSOR & MUTATOR] ----------

    // Mutator: judul dirapikan SEBELUM disimpan ("  Haikyuu!!  " -> "Haikyuu!!")
    protected function title(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => trim(preg_replace('/\s+/', ' ', $value)),
        );
    }

    // Accessor: kategori dihitung SAAT dibaca (seperti getCategory() di class Media Modul 3)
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

    /// [MODUL 5 - FILE UPLOAD] URL publik cover: "covers/abc.jpg" -> "http://127.0.0.1:8000/storage/covers/abc.jpg"
    protected function coverUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->cover_path ? Storage::disk('public')->url($this->cover_path) : null,
        );
    }

    /// [MODUL 4 - QUERY SCOPE] ----------

    // Media::search('man') -> cari judul yang mengandung "man" (searchByTitle di VibeGrid Modul 3)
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
