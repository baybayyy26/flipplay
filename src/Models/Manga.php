<?php

namespace App\Models; // [SYARAT 6 - NAMESPACE]

// [SYARAT 5 - INHERITANCE] Manga = anak dari Media, kategori "Read"
class Manga extends Media
{
    private int $chapters;   // [SYARAT 3/4] manga dihitung per chapter
    private string $author;

    // [SYARAT 2 - CONSTRUCTOR]
    public function __construct(string $id, string $title, array $genres, int $year, int $chapters, string $author)
    {
        parent::__construct($id, $title, $genres, $year);
        $this->chapters = $chapters;
        $this->author   = $author;
    }

    public function getType(): string
    {
        return "Manga";
    }

    public function getCategory(): string
    {
        return "Read";
    }

    // Tidak meng-override isBingeable() -> otomatis pakai milik Media (false)

    // OVERRIDE: detail umum + chapter & penulis
    public function getDetail(): string
    {
        return parent::getDetail()
             . "Chapter  : {$this->chapters} chapter" . PHP_EOL
             . "Penulis  : {$this->author}" . PHP_EOL;
    }
}
