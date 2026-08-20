<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tugas_fungsi');
    }

    public function down(): void
    {
        // Tugas & fungsi kini bersifat statis pada halaman Tentang.
        // Tabel tidak direkonstruksi agar konsisten dengan modul yang telah dihapus.
    }
};