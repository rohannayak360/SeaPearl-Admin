<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    use HasFactory;

    protected $table = 'pricing_rules';

    protected $fillable = [
        'rule_name',
        'description',
        'rule_type',
        'priority',
        'start_date',
        'end_date',
        'effect',
        'adjustment_type',
        'value',
        'is_active'
    ];

    protected $casts = [
        'priority' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'value' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;
}
