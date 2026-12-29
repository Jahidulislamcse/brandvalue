<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageRequest extends Model
{
    protected $fillable = [
        'user_id',
        'investment_package_id',
        'amount',
        'member_note',
        'status',
        'admin_note',
        'payment_receipt_path',
        'payment_receipt_original_name',
        'contacted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'contacted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(InvestmentPackage::class, 'investment_package_id');
    }
}
