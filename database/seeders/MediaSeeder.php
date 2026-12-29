<?php
/// UAP: Tambahan sinopsis untuk 7 media awal (cari komentar [UAP])
/// Teknis 2 (minimal 4 media bersinopsis yang tidak menyebut judulnya)

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

// Data awal = judul-judul yang sama dengan simulasi FlipPlay Modul 3
/// [UAP - KUIS] setiap media diberi sinopsis yang TIDAK menyebut judulnya (bahan soal kuis)
class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Chainsaw Man', 'synopsis' => 'Pemuda miskin yang terlilit utang ayahnya menyatu dengan iblis peliharaannya, lalu direkrut pemerintah untuk memburu iblis lain.', 'type' => 'anime', 'genres' => ['Action', 'Dark Fantasy'], 'release_year' => 2022, 'rating' => 8.5, 'creator' => 'MAPPA', 'total_units' => 12],
            ['title' => 'Haikyuu!!', 'synopsis' => 'Siswa SMA bertubuh pendek bertekad menjadi pemain voli hebat dan terpaksa bekerja sama dengan setter jenius yang dulu menjadi rivalnya.', 'type' => 'anime', 'genres' => ['Sports', 'Comedy'], 'release_year' => 2014, 'rating' => 8.7, 'creator' => 'Production I.G', 'total_units' => 25],
            ['title' => 'Your Lie in April', 'synopsis' => 'Mantan pianis cilik yang tidak bisa lagi mendengar permainannya sendiri bertemu violinis yang bebas dan ceria, yang mengubah cara pandangnya terhadap musik.', 'type' => 'anime', 'genres' => ['Drama', 'Music', 'Romance'], 'release_year' => 2014, 'rating' => 8.6, 'creator' => 'A-1 Pictures', 'total_units' => 22],
            ['title' => "Frieren: Beyond Journey's End", 'synopsis' => 'Penyihir elf berumur panjang memulai perjalanan baru setelah rekan-rekan pahlawannya menua, demi memahami arti waktu dan kenangan bersama manusia.', 'type' => 'anime', 'genres' => ['Adventure', 'Fantasy', 'Drama'], 'release_year' => 2023, 'rating' => 9.3, 'creator' => 'Madhouse', 'total_units' => 28],
            ['title' => 'Reply 1988', 'synopsis' => 'Kisah lima sahabat dan keluarga mereka yang bertetangga di sebuah gang sempit di Seoul, menjelang kota itu menjadi tuan rumah Olimpiade.', 'type' => 'drama', 'genres' => ['Drama', 'Comedy', 'Family'], 'release_year' => 2015, 'rating' => 9.2, 'creator' => 'Korea Selatan', 'total_units' => 20],
            ['title' => 'Fullmetal Alchemist', 'synopsis' => 'Dua kakak beradik mencari batu legendaris untuk memulihkan tubuh mereka setelah upaya menghidupkan kembali ibu mereka berakhir tragis.', 'type' => 'manga', 'genres' => ['Action', 'Adventure', 'Fantasy'], 'release_year' => 2001, 'rating' => 9.1, 'creator' => 'Hiromu Arakawa', 'total_units' => 108],
            ['title' => 'Toradora!', 'synopsis' => 'Siswa berwajah garang namun baik hati dan gadis mungil bertemperamen keras sepakat saling membantu mendekati orang yang mereka sukai.', 'type' => 'light_novel', 'genres' => ['Romance', 'Comedy'], 'release_year' => 2006, 'rating' => 8.0, 'creator' => 'Yuyuko Takemiya', 'total_units' => 10],
        ];

        /// [MODUL 5 - CREATOR STUDIO] 7 media awal milik creator "baybay" (id 1)
        $owner = User::where('username', 'baybay')->value('id');

        foreach ($items as $item) {
            Media::create($item + ['owner_id' => $owner]);
        }
    }
}
