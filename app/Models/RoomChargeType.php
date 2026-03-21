<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomChargeType extends Model
{
    use HasFactory;

    protected $table = 'room_charge_types';

    protected $fillable = [
        'charge_type'
    ];

    public $timestamps = false;
}