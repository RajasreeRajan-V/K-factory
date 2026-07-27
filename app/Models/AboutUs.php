<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = 'about_us';

    protected $fillable = [
        'tagline1',
        'tagline2',
        'title1',
        'title2',
        'desc',
        'background_image',
    ];
}
