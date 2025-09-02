<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniversalItem extends Model
{
    protected $table = 'universal_items';
    //get fillable values from the migration file
    protected $fillable = [
        'name',
        'description',
        'type',
        'link',
        'target',
        'position',
        'parent_id',
        'slug',
        'image',
        'image_url',
        'image_title',
        'image_description',
        'image_alt',
        'image_caption',
        'image_position',
        'image_size',
        'image_author',
        'icon',
        'color',
        'status',
        'user_id',
        'edited_id',
        'universal_id',
        'content',
        'sort_order',
        'is_visible',
        'is_active',
        'is_editable',
        'is_deletable'
    ];

    protected $casts = [
        'content' => 'array',
        'is_visible' => 'boolean',
        'is_active' => 'boolean',
        'is_editable' => 'boolean',
        'is_deletable' => 'boolean',
    ];

    public function universal()
    {
        return $this->belongsTo(Universal::class, 'universal_id');
    }
    public function parent()
    {
        return $this->belongsTo(UniversalItem::class, 'parent_id');
    }
    public function children()
    {
        return $this->hasMany(UniversalItem::class, 'parent_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function editedBy()
    {
        return $this->belongsTo(User::class, 'edited_id');
    }
    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : null;
    }
}
