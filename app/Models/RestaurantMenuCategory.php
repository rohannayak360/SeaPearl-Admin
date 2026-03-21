<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantMenuCategory extends Model
{
    use HasFactory;

    protected $table = 'restaurant_menu_categories';

    protected $fillable = [
        'category_name',
        'description',
        'image',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;

    // Relationship with menu items
    public function menuItems()
    {
        return $this->hasMany(RestaurantMenuItem::class, 'category_id');
    }
}