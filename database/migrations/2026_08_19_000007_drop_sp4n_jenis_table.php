<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('sp4n_jenis');
    }

    public function down(): void
    {
        // Jenis laporan SP4N kini bersifat statis pada halaman publik.
        // Tabel tidak direkonstruksi agar konsisten dengan modul yang telah dihapus.
    }
};