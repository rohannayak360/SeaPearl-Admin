<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantArea extends Model
{
    use HasFactory;

    protected $table = 'restaurant_areas';

    protected $fillable = [
        'area_name'
    ];

    protected $casts = [
        'created_at' => 'datetime'
    ];

    public $timestamps = false;
}