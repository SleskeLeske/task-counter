<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ComponentVariant extends Model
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
        'component_id',
        'name',
        'description',
        'slug',
        'image',
        'file_name',
        'sort_order',
        'is_active',
        'is_default',
        'is_hidden',
    ];



    public function component()
    {
        return $this->belongsTo(Component::class);
    }

    public function fields(): BelongsToMany
    {
        return $this->belongsToMany(
            Field::class,
            'component_variant_fields',
            'component_variant_id',
            'field_id'
        );
    }
}
