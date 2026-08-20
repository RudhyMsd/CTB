<?php

namespace App\Models;

use App\Models\Concerns\HasAuthor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'title', 'slug', 'description', 'icon', 'requirements', 'prosedur', 'estimasi_waktu', 'biaya', 'status'])]
class Layanan extends Model
{
    use HasAuthor;

    protected $table = 'layanan';

    protected static function booted(): void
    {
        static::creating(function (Layanan $layanan) {
            if (empty($layanan->slug)) {
                $layanan->slug = static::uniqueSlug($layanan->title);
            }
        });
    }

    protected static function uniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $base = $slug;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
