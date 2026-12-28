<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // php artisan migrate --seed  /  php artisan migrate:fresh --seed
    public function run(): void
    {
        $this->call([
            UserSeeder::class,   // 3 user: baybay (id 1, creator), vibetester (id 2, user), studiolain (id 3, creator)
            MediaSeeder::class,  // 7 media dari simulasi Modul 3 (id 1-7), pemilik: baybay
        ]);
        // Vibe list sengaja dibiarkan kosong supaya bisa didemokan lewat Postman
    }
}
