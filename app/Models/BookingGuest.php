<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingGuest extends Model
{
    use HasFactory;

    protected $table = 'booking_guests';

    protected $fillable = [
        'booking_id',
        'full_name',
        'email',
        'phone',
        'country',
        'address'
    ];

    public $timestamps = false;

    // Relationship with booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}