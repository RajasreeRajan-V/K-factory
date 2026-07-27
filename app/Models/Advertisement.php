<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $table = "ads";
    protected $fillable = [
        'tagline',
        'tagline1',
        'title',
        'desc',
        'background_image',
    ];
}
