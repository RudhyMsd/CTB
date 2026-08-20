<?php

namespace App\Models;

use App\Models\Concerns\HasAuthor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'nama', 'jabatan', 'nip', 'pangkat_golongan', 'image', 'sort_order', 'status'])]
class Pejabat extends Model
{
    use HasAuthor;

    protected $table = 'pejabats';
}