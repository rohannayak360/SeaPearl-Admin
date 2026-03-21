<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantReservation extends Model
{
    use HasFactory;

    protected $table = 'restaurant_reservations';

    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'email',
        'phone',
        'guests',
        'reservation_date',
        'reservation_time',
        'area_id',
        'comments'
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'reservation_time' => 'datetime:H:i',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    // Relationship with restaurant area
    public function area()
    {
        return $this->belongsTo(RestaurantArea::class, 'area_id');
    }
}