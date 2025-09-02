<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminInfo extends Model
{
    protected $fillable = [
        'name',
        'hero_image',
        'hero_title',
        'hero_subtitle',
        'instagram',
        'facebook',
        'twitter',
        'linkedin',
        'github',
        'email',
        'phone',
        'address',
        'about_title',
        'about_description',
        'about_image',
    ];
}
