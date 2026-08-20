<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            $table->string('kode_tiket')->nullable()->unique()->after('id');
            $table->string('status')->default('terkirim')->after('photo');
            $table->text('balasan')->nullable()->after('status');
            $table->string('balasan_foto')->nullable()->after('balasan');
        });
    }

    public function down(): void
    {
        Schema::table('pesan_masuks', function (Blueprint $table) {
            $table->dropColumn(['kode_tiket', 'status', 'balasan', 'balasan_foto']);
        });
    }
};