<?php

namespace App\Models;

abstract class Media ///ABSTRACT1 ///
{

    protected string $id; /// "ACCESS MODIFER DAN ENCAPSULATION1" /// ///"INHERITANCE2" contoh yang diwariskan ($ dan get)///
    protected string $title;
    protected array $genres;  
    protected int $year;

    private float $rating = 0.0; /// "ACCESS MODIFER DAN ENCAPSULATION2" ///

    public function __construct(string $id, string $title, array $genres, int $year) 
    {
        $this->id     = $id;      /// 4. /// 
        $this->title  = $title; 
        $this->genres = $genres;
        $this->year   = $year;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGenres(): array
    {
        return $this->genres;
    }

    public function getRating(): float
    {
        return $this->rating;
    }


    public function hasGenre(string $genre): bool
    {
        return in_array($genre, $this->genres);
    }

    public function setRating(float $rating): bool /// "ACCESS MODIFER DAN ENCAPSULATION3" ///
    {
        if ($rating >= 0 && $rating <= 10) { /// "TYPE HINTING DAN RETURN TYPE2" ///
            $this->rating = $rating;
            return true;
        }
        return false;
    }

    abstract public function getType(): string;     /// "ABSTRACT2" ///
    abstract public function getCategory(): string;     


    public function isBingeable(): bool
    {
        return false;
    }


    public function getDetail(): string /// "POLYMORPHISM1" -> ini versi umumnya yang diambil dari media(parent) ///
    {
        return "ID       : {$this->id}" . PHP_EOL
             . "Judul    : {$this->title}" . PHP_EOL
             . "Tipe     : {$this->getType()} ({$this->getCategory()})" . PHP_EOL ///"ABSTARCT4"  ///
             . "Genre    : " . implode(", ", $this->genres) . PHP_EOL
             . "Tahun    : {$this->year}" . PHP_EOL
             . "Rating   : {$this->rating}/10" . PHP_EOL;
    }


    public function getSummary(): string 
    {
        return "[{$this->id}] {$this->title} ({$this->getType()}, {$this->year})";
    }
}
