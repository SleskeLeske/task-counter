<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageComponent extends Model
{
    protected $fillable = [
        'name',
        'page_id',
        'component_id',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function component()
    {
        return $this->belongsTo(Component::class);
    }
}
