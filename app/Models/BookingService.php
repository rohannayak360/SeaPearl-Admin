<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingService extends Model
{
    use HasFactory;

    protected $table = 'booking_services';

    protected $fillable = [
        'booking_id',
        'extra_service_id'
    ];

    public $timestamps = false;

    // Relationship with booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Relationship with extra services
    public function extraService()
    {
        return $this->belongsTo(ExtraService::class, 'extra_service_id');
    }
}