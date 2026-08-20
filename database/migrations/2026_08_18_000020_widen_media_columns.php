<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'berita' => ['thumbnail'],
            'slide_banners' => ['image', 'link'],
            'kelurahans' => ['image'],
            'galeris' => ['image'],
            'dokumen_ppids' => ['file'],
        ];

        foreach ($columns as $table => $fields) {
            Schema::table($table, function (Blueprint $blueprint) use ($fields) {
                foreach ($fields as $field) {
                    $blueprint->text($field)->nullable()->change();
                }
            });
        }

        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->text('value')->nullable()->change();
        });
    }

    public function down(): void
    {
        $columns = [
            'berita' => ['thumbnail'],
            'slide_banners' => ['image', 'link'],
            'kelurahans' => ['image'],
            'galeris' => ['image'],
            'dokumen_ppids' => ['file'],
        ];

        foreach ($columns as $table => $fields) {
            Schema::table($table, function (Blueprint $blueprint) use ($fields) {
                foreach ($fields as $field) {
                    $blueprint->string($field)->nullable()->change();
                }
            });
        }

        Schema::table('settings', function (Blueprint $blueprint) {
            $blueprint->string('value')->nullable()->change();
        });
    }
};