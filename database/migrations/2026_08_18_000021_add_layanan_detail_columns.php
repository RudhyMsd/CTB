<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->text('prosedur')->nullable()->after('requirements');
            $table->string('estimasi_waktu')->nullable()->after('prosedur');
            $table->string('biaya')->nullable()->after('estimasi_waktu');
        });
    }

    public function down(): void
    {
        Schema::table('layanan', function (Blueprint $table) {
            $table->dropColumn(['prosedur', 'estimasi_waktu', 'biaya']);
        });
    }
};