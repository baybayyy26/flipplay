<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// User contoh. "baybay" = username yang sama dengan simulasi Modul 3
// Semua password: password
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Baybay',
            'username' => 'baybay',
            'email'    => 'baybay@flipplay.test',
            'password' => 'password',   // otomatis di-hash (cast 'hashed' di Model User)
            'role'     => User::ROLE_CREATOR, /// [MODUL 5 - ROLE] baybay = creator (boleh masuk Creator Studio) line 19
        ]);

        User::create([
            'name'     => 'Vibe Tester',
            'username' => 'vibetester',
            'email'    => 'tester@flipplay.test',
            'password' => 'password',
            'role'     => User::ROLE_USER,    /// [MODUL 5 - ROLE] vibetester = user biasa line 27
        ]);

        User::create([
            'name'     => 'Studio Lain',
            'username' => 'studiolain',
            'email'    => 'studio@flipplay.test',
            'password' => 'password',
            'role'     => User::ROLE_CREATOR, /// [MODUL 5 - ROLE] creator ke-2, untuk tes "konten milik creator lain" (403) line 35
        ]);
    }
}
