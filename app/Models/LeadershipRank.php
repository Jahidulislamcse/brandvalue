<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadershipRank extends Model
{
    protected $fillable = [
        'rank_code',
        'rank_name',
        'target_label',
        'monthly_bonus',
        'bonus_label',
        'incentive',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'monthly_bonus' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
