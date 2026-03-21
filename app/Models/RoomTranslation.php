<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomTranslation extends Model
{
    use HasFactory;

    protected $table = 'room_translations';

    protected $fillable = [
        'room_id',
        'language',
        'room_title',
        'featured_title',
        'description',
        'seo_title',
        'seo_description'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}