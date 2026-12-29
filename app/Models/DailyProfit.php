<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyProfit extends Model
{
    protected $fillable = [
        'user_id',
        'package_request_id',
        'profit_date',
        'daily_rate',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'profit_date' => 'date',
            'daily_rate' => 'decimal:4',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function packageRequest(): BelongsTo
    {
        return $this->belongsTo(PackageRequest::class);
    }
}
