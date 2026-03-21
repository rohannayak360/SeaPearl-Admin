<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // Specify the table name
    protected $table = 'ci_admin';

    // Primary key
    protected $primaryKey = 'admin_id';

    // Disable timestamps if your table doesn't have Laravel default timestamps
    public $timestamps = true; // keep true since you have created_at/updated_at

    // Allow mass assignment for login fields
    protected $fillable = [
        'admin_role_id',
        'username',
        'password',
        'is_active',
        'is_supper'
    ];
}