<?php

require_once 'src/Models/Media.php';   /// "NAMESPACE1" -> (require_once)INI SYARAT SUPAYA FILE BISA DIBACA PHP///
require_once 'src/Models/Anime.php';
require_once 'src/Models/Drama.php';
require_once 'src/Models/Manga.php';
require_once 'src/Models/LightNovel.php';
require_once 'src/Models/User.php';
require_once 'src/Services/VibeGrid.php';


use App\Models\Anime; /// "NAMESPACE2" -> PAKAI (use) karena dari alamat lain///
use App\Models\Drama;
use App\Models\Manga;
use App\Models\LightNovel;
use App\Models\User;
use App\Services\VibeGrid;

$chainsaw = new Anime("A01", "Chainsaw Man", ["Action", "Dark Fantasy"], 2022, 12, "MAPPA", true);///   2.  ///
$haikyuu  = new Anime("A02", "Haikyuu!!", ["Sports", "Comedy"], 2014, 25, "Production I.G", true);///4. nah setelah jadi kartu diberikan ke "object" $chainsaw untuk disimpan ///
$yourLie  = new Anime("A03", "Your Lie in April", ["Drama", "Music", "Romance"], 2014, 22, "A-1 Pictures", true);
$frieren  = new Anime("A04", "Frieren: Beyond Journey's End", ["Adventure", "Fantasy", "Drama"], 2023, 28, "Madhouse", true);
$reply    = new Drama("D01", "Reply 1988", ["Drama", "Comedy", "Family"], 2015, 20, "Korea Selatan", true);
$fma      = new Manga("M01", "Fullmetal Alchemist", ["Action", "Adventure", "Fantasy"], 2001, 108, "Hiromu Arakawa");
$toradora = new LightNovel("L01", "Toradora!", ["Romance", "Comedy"], 2006, 10, "Yuyuko Takemiya");

$username      = "baybay";
$searchKeyword = "man";              
$notFoundWord  = "naruto";            
$detailIds     = ["A01", "D01", "M01"];
// =====================================================================

echo "==============================================" . PHP_EOL;
echo "  FlipPlay - Backend Engine Prototype" . PHP_EOL;
echo "  Watch. Read. Find your vibe." . PHP_EOL;
echo "==============================================" . PHP_EOL . PHP_EOL;

$grid = new VibeGrid();

echo "[1] Menambahkan media ke The Vibe Grid" . PHP_EOL;

$grid->addMedia($chainsaw); /// 7. ///
$grid->addMedia($haikyuu);
$grid->addMedia($yourLie);
$grid->addMedia($frieren);
$grid->addMedia($reply);
$grid->addMedia($fma);
$grid->addMedia($toradora);

$chainsaw->setRating(8.5); ///  6. ///
$haikyuu->setRating(8.7);
$yourLie->setRating(8.6);
$frieren->setRating(9.3);
$reply->setRating(9.2);
$fma->setRating(9.1);
$toradora->setRating(8.0);

$valid = $toradora->setRating(15); /// "TYPE HINTING DAN RETURN TYPE1" - > TESTER 15 BUAT UJI
echo "  Coba set rating 15 untuk '{$toradora->getTitle()}': "
   . ($valid ? "diterima" : "ditolak (harus 0-10), rating tetap {$toradora->getRating()}") . PHP_EOL;
echo PHP_EOL;

echo "[2] Daftar media tersedia ({$grid->countMedia()} judul)" . PHP_EOL;
$grid->listMedia(); /// 8. ///
echo PHP_EOL;

foreach ([$searchKeyword, $notFoundWord] as $keyword) {
    echo "[3] Unified Search: \"{$keyword}\"" . PHP_EOL;
    $results = $grid->searchByTitle($keyword);

    if (empty($results)) {
        echo "  Tidak ada judul yang cocok." . PHP_EOL; 
    } else {
        foreach ($results as $media) {
            echo "  Ditemukan: {$media->getSummary()}" . PHP_EOL;
        }
    }
}
echo PHP_EOL;

$auras = [
    'energy'     => 'High Energy (Action / Sports)',
    'melancholy' => 'Melancholy (Drama)',
    'binge'      => 'Binge Mode (selesai tayang, 1-24 episode)',
];

echo "[4] Aura Discovery" . PHP_EOL;
foreach ($auras as $aura => $label) {
    $results = $grid->filterByAura($aura);
    echo "  {$label}: " . count($results) . " judul" . PHP_EOL;
    foreach ($results as $media) {
        echo "    - {$media->getTitle()}" . PHP_EOL;
    }
}
echo PHP_EOL;

echo "[5] Detail media" . PHP_EOL;
foreach ($detailIds as $id) { /// "POLYMORPHISM3" ///
    $media = $grid->findById($id);
    if ($media !== null) {
        echo "----------------------------------------------" . PHP_EOL;
        echo $media->getDetail();
    }
}
echo "----------------------------------------------" . PHP_EOL . PHP_EOL;

echo "[6] My Vibe List" . PHP_EOL;
$user = new User($username);

$user->addToVibeList($frieren);
$user->addToVibeList($reply);
$user->addToVibeList($fma);
$user->addToVibeList($toradora);

$added = $user->addToVibeList($frieren);
echo "  Tambah '{$frieren->getTitle()}' lagi: " . ($added ? "berhasil" : "ditolak (sudah ada)") . PHP_EOL;

$user->showVibeList();
echo PHP_EOL . "Simulasi selesai." . PHP_EOL;
