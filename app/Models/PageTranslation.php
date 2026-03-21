<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageTranslation extends Model
{
    use HasFactory;

    protected $table = 'page_translations';

    protected $fillable = [
        'page_id',
        'language',
        'title',
        'description',
        'meta_title',
        'meta_tags',
        'meta_description'
    ];

    public $timestamps = false;

    // Relationship with page
    public function page()
    {
        return $this->belongsTo(Page::class);
    }
}