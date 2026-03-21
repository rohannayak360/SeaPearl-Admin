<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantTableStatus extends Model
{
    use HasFactory;

    protected $table = 'restaurant_table_statuses';

    protected $fillable = [
        'status_name'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    // A status can be assigned to many restaurant tables
    public function tables()
    {
        return $this->hasMany(RestaurantTable::class, 'status_id');
    }
}
