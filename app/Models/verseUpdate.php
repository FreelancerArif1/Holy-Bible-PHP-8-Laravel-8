<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class verseUpdate extends Model
{
    use HasFactory;
    protected $table = 'verseupdate';
    protected $hidden = ['old', 'new'];
}
