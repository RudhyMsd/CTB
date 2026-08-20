<?php

namespace App\Models;

use App\Models\Concerns\HasAuthor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'title', 'slug', 'excerpt', 'content', 'category', 'thumbnail', 'status'])]
class Berita extends Model
{
    use HasAuthor;

    protected $table = 'berita';

    protected static function booted(): void
    {
        static::creating(function (Berita $berita) {
            if (empty($berita->slug)) {
                $berita->slug = static::uniqueSlug($berita->title);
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

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
