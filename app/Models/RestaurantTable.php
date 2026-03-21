<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantTable extends Model
{
    use HasFactory;

    protected $table = 'restaurant_tables';

    protected $fillable = [
        'table_name',
        'capacity',
        'area_id',
        'status_id'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    // Table belongs to area
    public function area()
    {
        return $this->belongsTo(RestaurantArea::class, 'area_id');
    }

    // Table status (if you create table_statuses table)
    public function status()
    {
        return $this->belongsTo(RestaurantTableStatus::class, 'status_id');
    }
}