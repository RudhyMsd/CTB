<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            $table->string('source')->default('web')->after('photo');
        });
    }

    public function down(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }
};
