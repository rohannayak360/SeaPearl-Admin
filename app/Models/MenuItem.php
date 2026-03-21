<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $table = 'menu_items';

    protected $fillable = [
        'menu_id',
        'parent_id',
        'type',
        'reference_id',
        'url',
        'title',
        'sort_order'
    ];

    public $timestamps = false;

    // Menu relationship
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    // Parent item
    public function parent()
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    // Child items (submenu)
    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort_order');
    }
}