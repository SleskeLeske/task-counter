<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected $fillable = [
        'title',
        'slug',
        'components',
        'is_active',
        'is_home',
        'is_protected',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'seo_image',
        'theme_id',
    ];

    protected function casts(): array
    {
        return [
            'components' => 'array',
        ];
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }
}
