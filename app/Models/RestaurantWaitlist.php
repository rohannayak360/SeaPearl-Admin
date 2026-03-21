<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantWaitlist extends Model
{
    use HasFactory;

    protected $table = 'restaurant_waitlists';

    protected $fillable = [
        'customer_name',
        'phone',
        'email',
        'party_size',
        'preferred_table_id',
        'estimated_wait_time',
        'notes',
        'status'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    // Preferred table
    public function table()
    {
        return $this->belongsTo(RestaurantTable::class, 'preferred_table_id');
    }
}