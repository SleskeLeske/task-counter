<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'content',
        'image',
        'user_id',
        'category_id',
        'status',
        'views',
        'likes',
        'dislikes',
        'comments_count',
        'reading_time',
        'priority',
        'is_featured',
        'is_pinned',
        'is_public',
        'created_at',
        'updated_at',
        'deleted_at',
        'published_at',
        'archived_at',
        'deleted_by',
        'created_by',
        'updated_by',
        'published_by',
        'archived_by',
    ];
}
