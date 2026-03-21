<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantStaff extends Model
{
    use HasFactory;

    protected $table = 'restaurant_staff';

    protected $fillable = [
        'email',
        'full_name',
        'role_id',
        'phone',
        'is_active'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationship
    |--------------------------------
    */

    // Staff belongs to a role
    public function role()
    {
        return $this->belongsTo(RestaurantRole::class, 'role_id');
    }
}