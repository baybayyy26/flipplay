<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// [MODUL 5 - ROLE] Menambah kolom "role" ke table users.
// Hanya ada 2 nilai: "user" (penonton biasa) dan "creator" (boleh masuk Creator Studio).
// User baru otomatis "user" kalau role tidak diisi.

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            /// [MODUL 5 - ROLE] kolom role, default "user" line 17
            $table->enum('role', ['user', 'creator'])->default('user')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
