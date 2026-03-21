<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantRole extends Model
{
    use HasFactory;

    protected $table = 'restaurant_roles';

    protected $fillable = [
        'role_name'
    ];

    public $timestamps = false;

    // Example relationship if you later create restaurant_staff table
    public function staff()
    {
        return $this->hasMany(RestaurantStaff::class, 'role_id');
    }
}