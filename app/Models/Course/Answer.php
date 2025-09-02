<?php

namespace App\Models\Course;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;
    protected $fillable = [
        'course_question_id',
        'answer',
        'is_correct',
        'created_at',
        'updated_at'
    ];

    public function courseQuestion()
    {
        return $this->belongsTo(CourseQuestion::class);
    }
}
