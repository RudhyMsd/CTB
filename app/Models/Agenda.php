<?php

namespace App\Models;

use App\Models\Concerns\HasAuthor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'title', 'event_date', 'location', 'description', 'status'])]
class Agenda extends Model
{
    use HasAuthor;

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }
}