<?php

namespace App\Models; // [SYARAT 6 - NAMESPACE]

// [SYARAT 5 - INHERITANCE] LightNovel = anak dari Media, kategori "Read"
class LightNovel extends Media
{
    private int $volumes;    // [SYARAT 3/4] light novel dihitung per volume
    private string $author;

    // [SYARAT 2 - CONSTRUCTOR]
    public function __construct(string $id, string $title, array $genres, int $year, int $volumes, string $author)
    {
        parent::__construct($id, $title, $genres, $year);
        $this->volumes = $volumes;
        $this->author  = $author;
    }

    public function getType(): string
    {
        return "Light Novel";
    }

    public function getCategory(): string
    {
        return "Read";
    }

    // OVERRIDE: detail umum + volume & penulis
    public function getDetail(): string
    {
        return parent::getDetail()
             . "Volume   : {$this->volumes} volume" . PHP_EOL
             . "Penulis  : {$this->author}" . PHP_EOL;
    }
}
