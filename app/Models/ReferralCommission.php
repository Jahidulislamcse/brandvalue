<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferralCommission extends Model
{
    protected $fillable = [
        'beneficiary_id',
        'source_user_id',
        'package_request_id',
        'daily_profit_id',
        'payout_type',
        'level',
        'period_key',
        'percentage',
        'base_amount',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'percentage' => 'decimal:2',
            'base_amount' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(User::class, 'beneficiary_id');
    }

    public function sourceUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'source_user_id');
    }

    public function packageRequest(): BelongsTo
    {
        return $this->belongsTo(PackageRequest::class);
    }

    public function dailyProfit(): BelongsTo
    {
        return $this->belongsTo(DailyProfit::class);
    }
}
