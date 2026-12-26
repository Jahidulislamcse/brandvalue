<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentPackage extends Model
{
    protected $fillable = [
        'name',
        'min_amount',
        'max_amount',
        'range_label',
        'min_roi',
        'max_roi',
        'roi_label',
        'description',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'min_roi' => 'decimal:2',
            'max_roi' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
