<?php

namespace App\Models; // [SYARAT 6 - NAMESPACE]

// [SYARAT 5 - INHERITANCE] Drama = anak dari Media (pola sama dengan Anime)
class Drama extends Media
{
    private int $episodes;   // [SYARAT 3/4] property khusus drama, private
    private string $country;
    private bool $finished;

    // [SYARAT 2 - CONSTRUCTOR] + parent::__construct untuk data umum
    public function __construct(
        string $id,
        string $title,
        array $genres,
        int $year,
        int $episodes,
        string $country,
        bool $finished
    ) {
        parent::__construct($id, $title, $genres, $year);
        $this->episodes = $episodes;
        $this->country  = $country;
        $this->finished = $finished;
    }

    public function getType(): string
    {
        return "Drama";
    }

    public function getCategory(): string
    {
        return "Watch";
    }

    // OVERRIDE: drama juga bisa ditonton maraton (Binge Mode)
    public function isBingeable(): bool
    {
        return $this->finished && $this->episodes >= 1 && $this->episodes <= 24;
    }

    // OVERRIDE: detail umum + episode & negara asal
    public function getDetail(): string
    {
        return parent::getDetail()
             . "Episode  : {$this->episodes} episode" . PHP_EOL
             . "Negara   : {$this->country}" . PHP_EOL;
    }
}
