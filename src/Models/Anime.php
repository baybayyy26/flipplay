<?php

namespace App\Models;

class Anime extends Media ///   1.    /// /// "INHERITANCE1"///
{
    private int $episodes; /// "INHERITANCE3"  ////
    private string $studio;
    private bool $finished;   

    public function __construct( /// 3. ///
        string $id, /// 
        string $title,
        array $genres,
        int $year,
        int $episodes,
        string $studio,
        bool $finished
    ) {
   
        parent::__construct($id, $title, $genres, $year); ///  4. /// 
        $this->episodes = $episodes; ///   5.  ///
        $this->studio   = $studio;
        $this->finished = $finished;
    }

    public function getType(): string /// "ABSTRACT3" /// 
    {
        return "Anime";
    }

    public function getCategory(): string
    {
        return "Watch";
    }

    public function isBingeable(): bool
    {
        return $this->finished && $this->episodes >= 1 && $this->episodes <= 24;
    }


    public function getDetail(): string /// POLYMORPHISM2  ///
    {
        $status = $this->finished ? "Finished Airing" : "Currently Airing";

        return parent::getDetail()
             . "Episode  : {$this->episodes} episode" . PHP_EOL
             . "Studio   : {$this->studio}" . PHP_EOL
             . "Status   : {$status}" . PHP_EOL;
    }
}

