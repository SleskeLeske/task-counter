<?php

namespace App\Models\Course;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'slug',
        'code',
        'article',
        'price',
        'type', // 'free', 'paid', 'subscription'
        'status', // 'active', 'inactive', 'archived'
        'duration',
        'level', // 'beginner', 'intermediate', 'advanced'
        'language', // 'en', 'fr', 'es', etc.
        'image',
        'deleted_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function questions()
    {
        return $this->hasMany(CourseQuestion::class);
    }

    public function courseQuestions()
    {
        return $this->hasMany(CourseQuestion::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
