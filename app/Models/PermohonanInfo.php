<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['nama', 'nik', 'telepon', 'email', 'alamat', 'rincian', 'kode_tiket', 'status'])]
class PermohonanInfo extends Model
{
    public const STATUS = ['terkirim', 'diproses', 'selesai', 'ditolak'];

    public static function generateKodeTiket(): string
    {
        do {
            $kode = 'PPID-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (static::where('kode_tiket', $kode)->exists());

        return $kode;
    }
}