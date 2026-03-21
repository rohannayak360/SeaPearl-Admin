<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogTag extends Model
{
    use HasFactory;

    protected $table = 'blog_tags';

    protected $fillable = [
        'tag_name'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public $timestamps = false;
}
