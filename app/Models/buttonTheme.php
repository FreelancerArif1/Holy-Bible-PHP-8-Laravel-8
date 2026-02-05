<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class buttonTheme extends Model
{
    use HasFactory;

    protected $table = 'buttontheme';
    // protected $hidden = ['button_background', 'button_text','button_text_color', 'created_at', 'updated_at'];
}
