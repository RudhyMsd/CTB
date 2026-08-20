<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'phone', 'email', 'category', 'subject', 'message', 'photo', 'kode_tiket', 'status', 'balasan', 'balasan_foto', 'is_read'])]
class PesanMasuk extends Model
{
    public const STATUS = ['terkirim', 'diproses', 'selesai', 'ditolak'];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public static function generateKodeTiket(): string
    {
        do {
            $kode = 'ADU-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (static::where('kode_tiket', $kode)->exists());

        return $kode;
    }
}