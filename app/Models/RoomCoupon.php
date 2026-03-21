<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomCoupon extends Model
{
    use HasFactory;

    protected $table = 'room_coupons';

    protected $fillable = [
        'coupon_name',
        'coupon_code',
        'discount_type',
        'discount_value',
        'start_date',
        'end_date',
        'room_id'
    ];

    public $timestamps = true;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    // Coupon belongs to a room
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}