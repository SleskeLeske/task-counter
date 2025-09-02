<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait Sluggable
{
    /**
     * Boot the sluggable trait for a model.
     */
    public static function bootSluggable(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    /**
     * Get the slug for the model.
     */
    public function getSlug(): string
    {
        //set slug if not set
        if (empty($this->slug)) {
            $this->slug = Str::slug($this->name);
            $this->save();
        }
        return $this->slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
