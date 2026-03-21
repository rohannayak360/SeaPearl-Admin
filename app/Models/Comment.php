<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comments';

    protected $fillable = [
        'name',
        'email',
        'comment',
        'commentable_id',
        'commentable_type',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    public function commentable()
    {
        return $this->morphTo();
    }
}
