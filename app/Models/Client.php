<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{

    public static string $label = 'Kunde';
    public $pluralLabel = 'Kunder';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'description',
        'logo',
        'website',
        'review',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
