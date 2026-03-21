<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantMenuItem extends Model
{
    use HasFactory;

    protected $table = 'restaurant_menu_items';

    protected $fillable = [
        'category_id',
        'item_name',
        'description',
        'price',
        'image',
        'is_available'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(RestaurantMenuCategory::class, 'category_id');
    }
}