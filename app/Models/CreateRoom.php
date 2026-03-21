<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateRoom extends Model
{
    use HasFactory;

    protected $table = 'create_rooms';

    protected $fillable = [
        'category_id',
        'bed_type_id',
        'rent_per_night',
        'number_of_rooms',
        'room_length',
        'number_of_baths',
        'max_guests',
        'adult_guests',
        'child_guests',
        'tax',
        'tax_type',
        'vat',
        'vat_type',
        'is_event_space',
        'is_featured',
        'is_active',
        'dynamic_pricing'
    ];

    protected $casts = [
        'rent_per_night' => 'decimal:2',
        'tax' => 'decimal:2',
        'vat' => 'decimal:2',
        'is_event_space' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'dynamic_pricing' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationship with booking
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_id');
    }
}