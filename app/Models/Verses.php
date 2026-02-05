<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Verses extends Model
{
    use HasFactory;
    protected $table = 'verse';


    // public function chapters(){
    //     return $this->hasMany(Chapter::class);
    // }
    
}


