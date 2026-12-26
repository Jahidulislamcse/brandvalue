<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarketingPayout extends Model
{
    protected $fillable = [
        'type',
        'level_label',
        'percentage',
        'percentage_label',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
