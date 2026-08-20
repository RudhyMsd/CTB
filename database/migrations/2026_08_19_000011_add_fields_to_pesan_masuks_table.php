<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('name');
            $table->string('category')->nullable()->after('email');
            $table->string('photo')->nullable()->after('message');
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            $table->dropColumn(['phone', 'category', 'photo']);
            $table->string('email')->nullable(false)->change();
        });
    }
};