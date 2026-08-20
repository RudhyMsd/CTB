<?php

namespace App\Models;

use App\Models\Concerns\HasAuthor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'role', 'action', 'module', 'description', 'ip_address'])]
class ActivityLog extends Model
{
    use HasAuthor;

    public function actor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}