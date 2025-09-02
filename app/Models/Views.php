<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Views extends Model
{
    protected $fillable = [
        'user_id',
        'viewable_type',
        'viewable_id',
    ];
    protected $casts = [
        'user_id' => 'integer',
        'viewable_id' => 'integer',
    ];
}
