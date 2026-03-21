<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingOverride extends Model
{
    use HasFactory;

    protected $table = 'pricing_overrides';

    protected $fillable = [
        'room_id',
        'date',
        'override_price',
        'status'
    ];

    protected $casts = [
        'date' => 'date',
        'override_price' => 'decimal:2',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    public function room()
    {
        return $this->belongsTo(CreateRoom::class, 'room_id');
    }
}
