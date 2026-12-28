<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// [MODUL 5 - CREATOR STUDIO & FILE UPLOAD]
// owner_id   = id creator yang mengunggah media ini (pemilik konten di Creator Studio)
// cover_path = lokasi file gambar cover di storage, contoh "covers/abc123.jpg"

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            /// [MODUL 5 - CREATOR STUDIO] pemilik konten (relasi ke users), null jika creator dihapus
            $table->foreignId('owner_id')
                ->nullable()
                ->after('id')
                ->constrained('users')->nullOnDelete();

            /// [MODUL 5 - FILE UPLOAD] path file cover, boleh kosong
            $table->string('cover_path')->nullable()->after('total_units');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropConstrainedForeignId('owner_id');
            $table->dropColumn('cover_path');
        });
    }
};
