<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'sector',
        'share_value',
        'total_shares',
        'shares_sold',
        'growth_percent',
        'description',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'share_value' => 'decimal:2',
            'growth_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Percentage of shares sold out of total shares.
     */
    public function getSoldPercentAttribute(): float
    {
        if ($this->total_shares <= 0) {
            return 0;
        }
        return min(100, round(($this->shares_sold / $this->total_shares) * 100, 1));
    }

    /**
     * Total market value of sold shares.
     */
    public function getSoldValueAttribute(): float
    {
        return (float) $this->share_value * (int) $this->shares_sold;
    }
}
