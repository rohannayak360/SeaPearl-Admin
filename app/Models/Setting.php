<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'logo',
        'phone',
        'address',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}
