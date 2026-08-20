<?php

namespace App\Models;

use App\Models\Concerns\HasAuthor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'name', 'description', 'address', 'phone', 'email', 'image'])]
class Kelurahan extends Model
{
    use HasAuthor;
}