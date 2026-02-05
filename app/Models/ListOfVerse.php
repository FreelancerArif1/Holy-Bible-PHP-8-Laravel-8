<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListOfVerse extends Model
{
    use HasFactory;
    protected $table = 'listofverse';
    protected $fillable = [
        'serial',
        'name',
        'slug',
        'sub_title',
        'title',
        'user_id',
        'book',
        'chapter',
        'verse',
        'book_type',
        'text',
        'date',
        'status',
        'parent_serial',
        'created_at',
        'updated_at',
    ];
}
