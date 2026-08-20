<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('struktur_organisasis');
    }

    public function down(): void
    {
        // Daerah: tabel dipindah ke upload gambar pada pengaturan website.
        // Tidak direkonstruksi agar konsisten dengan modul yang telah dihapus.
    }
};