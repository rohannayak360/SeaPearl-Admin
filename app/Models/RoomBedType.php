<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomBedType extends Model
{
    use HasFactory;

    protected $table = 'room_bed_types';

    protected $fillable = [
        'bed_type'
    ];

    public $timestamps = true;
}