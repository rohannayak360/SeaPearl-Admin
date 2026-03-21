<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomExtraService extends Model
{
    use HasFactory;

    protected $table = 'room_extra_services';

    protected $fillable = [
        'service_name',
        'service_amount',
        'charge_type',
        'status'
    ];

    public $timestamps = true;
}