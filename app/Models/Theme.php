<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

class Theme extends Model
{
    public const DEFAULT_THEME_ID = 1;

    protected $fillable = [
        'name',
        'description',
        'is_active',
        'is_protected',
        'primary_color',
        'secondary_color',
        'accent_color',
        'background_color',
        'text_color',
        'link_color',
        'link_hover_color',
        'logo',
        'file_name',
        'styling_file',
    ];

    public function components()
    {
        return $this->hasMany(Component::class);
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }

    public function getFolderNameSnakeAttribute()
    {
        $this->ensureExistingFolders();
        return Str::lower(Str::snake($this->name));
    }

    public function getFolderNameCamelAttribute()
    {
        $this->ensureExistingFolders();
        return ucfirst(Str::camel($this->name));
    }

    public function ensureExistingFolders()
    {

        /*ensure create folders*/
        if (!file_exists('../resources/views/components/' . Str::lower(Str::snake($this->name)))) {
            mkdir('../resources/views/components/' . Str::lower(Str::snake($this->name)), 0777, true);
        }
        if (!file_exists('../app/View/Components/' . ucfirst(Str::camel($this->name)))) {
            mkdir('../app/View/Components/' . ucfirst(Str::camel($this->name)), 0777, true);
        }
    }
}
