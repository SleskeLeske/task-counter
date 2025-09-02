<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'name',
        'type',
        'is_required',
        'is_active',
        'sort_order',
        'component_id',
        'label',
        'default_value',
        'placeholder',
        'options',
        'multiple_files',
        'helper_text',
        'show_on_variants',
        'entry_types',
        'column_span',
    ];

    protected $casts = [
        'options' => 'array',
        'show_on_variants' => 'array',
        'entry_types' => 'array',
    ];

    public static function types(): array
    {
        return [
            'checkbox' => 'Checkbox',
            'color' => 'Color Picker',
            'date' => 'Date',
            'datetime' => 'Date and Time',
            'entry' => 'Entry',
            'entries' => 'Entries (multiple)',
            'email' => 'Email',
            'file' => 'File Upload',
            'image' => 'Image Upload',
            'keyValue' => 'Key Value',
            'radio' => 'Radio',
            'richEditor' => 'Rich Text',
            'select' => 'Select',
            'tags' => 'Tags',
            'tel' => 'Tel',
            'text' => 'Text',
            'textarea' => 'Textarea',
            'time' => 'Time',
            'number' => 'Number',
            'url' => 'URL',
        ];
    }


    public function component()
    {
        return $this->belongsTo(Component::class);
    }

    public function variants()
    {
        return $this->belongsToMany(ComponentVariant::class, 'component_variant_fields');
    }
}
