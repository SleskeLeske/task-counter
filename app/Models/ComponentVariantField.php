<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComponentVariantField extends Model
{
    protected $fillable = [
        'component_variant_id',
        'field_id',
    ];

    public function componentVariant()
    {
        return $this->belongsTo(ComponentVariant::class);
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
