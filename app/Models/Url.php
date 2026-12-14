<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Url extends Model
{
    protected $table = 'urls';

    public static function generateShortCode() {
        return Str::random(7); 
    }
}
