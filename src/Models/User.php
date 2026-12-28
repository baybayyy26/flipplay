<?php

namespace App\Models; // [SYARAT 6 - NAMESPACE]

// User = pengguna FlipPlay dengan "My Vibe List" (koleksi tontonan + bacaan).
// Bukan turunan Media; hubungannya: User MEMILIKI banyak Media (relasi objek),
// mirip Member yang meminjam Book di codelab.
class User
{
    // [SYARAT 3/4] private: data user hanya diubah lewat method-nya
    private string $username;
    private array $vibeList = []; // berisi objek-objek Media

    // [SYARAT 2 - CONSTRUCTOR]
    public function __construct(string $username)
    {
        $this->username = $username;
    }

    // [SYARAT 7 - RETURN TYPE] : string
    public function getUsername(): string
    {
        return $this->username;
    }

    // [SYARAT 7 - TYPE HINTING] "Media $media":
    // boleh menerima Anime, Drama, Manga, atau LightNovel,
    // karena semuanya turunan Media. Kalau dikirim string -> error.
    // ★ DEMO 8 TYPE HINTING: parameter wajib objek Media, return bool
    public function addToVibeList(Media $media): bool
    {
        // Cegah judul yang sama masuk dua kali.
        // "===" pada objek = apakah ini objek yang SAMA PERSIS.
        foreach ($this->vibeList as $item) {
            if ($item === $media) {
                return false; // sudah ada -> ditolak
            }
        }

        $this->vibeList[] = $media; // [] = tambah di akhir array
        return true;
    }

    public function getVibeList(): array
    {
        return $this->vibeList;
    }

    // [SIMULASI 6 - KOLEKSI USER] void = tidak mengembalikan nilai, hanya mencetak
    public function showVibeList(): void
    {
        echo "My Vibe List milik {$this->username} (" . count($this->vibeList) . " judul)" . PHP_EOL;

        if (empty($this->vibeList)) {
            echo "  (masih kosong)" . PHP_EOL;
            return;
        }

        foreach ($this->vibeList as $index => $media) {
            $number = $index + 1; // index mulai 0, nomor tampil mulai 1
            echo "  {$number}. {$media->getTitle()} - {$media->getType()} ({$media->getCategory()})" . PHP_EOL;
        }
    }
}
