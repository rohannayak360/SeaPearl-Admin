<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'room_id',
        'check_in',
        'check_out',
        'number_of_rooms',
        'adults',
        'children',
        'payment_method',
        'payment_status',
        'booking_status',
        'coupon_code',
        'total_amount'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'created_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(CreateRoom::class, 'room_id');
    }
}