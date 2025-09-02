<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universal extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'universals';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'value',
        'description',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(UniversalItem::class);
    }
}
