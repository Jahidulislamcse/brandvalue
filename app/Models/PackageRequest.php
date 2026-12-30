<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PackageRequest extends Model
{
    protected $fillable = [
        'user_id',
        'investment_package_id',
        'amount',
        'duration_months',
        'member_note',
        'status',
        'admin_note',
        'payment_instructions',
        'sent_payment_option_ids',
        'payment_method',
        'member_payment_number',
        'member_transaction_id',
        'member_payment_proof_path',
        'payment_receipt_path',
        'payment_receipt_original_name',
        'receipt_number',
        'contacted_at',
        'payment_submitted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'duration_months' => 'integer',
            'sent_payment_option_ids' => 'array',
            'contacted_at' => 'datetime',
            'payment_submitted_at' => 'datetime',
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

    public function dailyProfits(): HasMany
    {
        return $this->hasMany(DailyProfit::class);
    }

    public function referralCommissions(): HasMany
    {
        return $this->hasMany(ReferralCommission::class);
    }
}
