<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Highlight extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'verse_key',
        'lang',
        'verse_index',
        'pen_id',
        'slug',
        'created_at',
        'updated_at',
    ];
}
