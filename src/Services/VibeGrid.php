<?php

// [SYARAT 6 - NAMESPACE] namespace berbeda (Services), folder berbeda.
// Karena Media ada di namespace lain, harus di-"use" dulu.
// ★ DEMO 7 NAMESPACE: VibeGrid ada di App\Services
namespace App\Services;

use App\Models\Media;

// VibeGrid = katalog pusat FlipPlay (versi backend dari "The Vibe Grid" Modul 2).
// Tugasnya: menyimpan, menampilkan, mencari, dan menyaring media.
// Analogi: rak katalog di toko; rak tidak tahu detail tiap judul,
// cukup "menyuruh" objek Media menampilkan dirinya sendiri.
class VibeGrid
{
    // [SYARAT 4] private: daftar hanya bisa diubah lewat addMedia()
    private array $items = [];

    // [SIMULASI 1 - TAMBAH MEDIA]
    // [SYARAT 7] type hinting "Media", return type void
    public function addMedia(Media $media): void
    {
        $this->items[] = $media;
        echo "+ Ditambahkan: {$media->getSummary()}" . PHP_EOL;
    }

    public function countMedia(): int
    {
        return count($this->items);
    }

    // [SIMULASI 2 - DAFTAR MEDIA]
    public function listMedia(): void
    {
        foreach ($this->items as $media) {
            echo "  " . $media->getSummary() . PHP_EOL;
        }
    }

    // [SIMULASI 3 - UNIFIED SEARCH: cari berdasarkan judul]
    // Sama logikanya dengan Modul 2: title.toLowerCase().includes(keyword)
    // strtolower = samakan huruf kecil, supaya "MAN" = "man"
    // str_contains (PHP 8) = apakah judul MENGANDUNG kata kunci
    public function searchByTitle(string $keyword): array
    {
        $results = [];

        foreach ($this->items as $media) {
            if (str_contains(strtolower($media->getTitle()), strtolower($keyword))) {
                $results[] = $media;
            }
        }

        return $results;
    }

    // [SIMULASI 4 - AURA DISCOVERY] aturan sama dengan Modul 2:
    //   energy     -> genre Action ATAU Sports
    //   melancholy -> genre Drama
    //   binge      -> isBingeable() (selesai tayang & 1-24 episode)
    // match (PHP 8) = seperti switch, tapi lebih ringkas (modul Figure 1.4)
    public function filterByAura(string $aura): array
    {
        $results = [];

        foreach ($this->items as $media) {
            $cocok = match ($aura) {
                'energy'     => $media->hasGenre('Action') || $media->hasGenre('Sports'),
                'melancholy' => $media->hasGenre('Drama'),
                // ★ DEMO 5 POLYMORPHISM dipakai: tidak perlu tahu jenis media
                'binge'      => $media->isBingeable(), // POLYMORPHISM di sini
                default      => true,                  // "all" / Semua
            };

            if ($cocok) {
                $results[] = $media;
            }
        }

        return $results;
    }

    // [SIMULASI 5 - AMBIL SATU MEDIA UNTUK DETAIL]
    // Return type "?Media" (nullable) = kembalikan objek Media,
    // ATAU null kalau ID tidak ditemukan.
    // ★ DEMO 8 RETURN TYPE ?Media: objek Media ATAU null
    public function findById(string $id): ?Media
    {
        foreach ($this->items as $media) {
            if ($media->getId() === $id) {
                return $media;
            }
        }

        return null;
    }
}
