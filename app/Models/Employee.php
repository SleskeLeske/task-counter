<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{

    public static string $label = 'Ansatt';
    public $pluralLabel = 'Ansatte';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'position',
        'department',
        'description',
        'image',
        'status',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
