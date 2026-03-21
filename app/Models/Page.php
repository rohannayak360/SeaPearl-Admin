<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $table = 'pages';

    protected $fillable = [
        'show_breadcrumb',
        'is_dark'
    ];

    protected $casts = [
        'show_breadcrumb' => 'boolean',
        'is_dark' => 'boolean',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;
}