<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ppid_kategoris');
    }

    public function down(): void
    {
        // Daerah: kategori kini bersifat statis pada halaman PPID.
        // Tabel tidak direkonstruksi agar konsisten dengan modul yang telah dihapus.
    }
};