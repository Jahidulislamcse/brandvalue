<?php

namespace App\Services;

use App\Models\DailyProfit;
use App\Models\MarketingPayout;
use App\Models\PackageRequest;
use App\Models\ReferralCommission;

class ReferralCommissionService
{
    /**
     * Left card (type = 'team'): ONE-TIME Referral Commission on Investment Amount.
     * Credited once up the active referral chain when a package request is approved.
     *
     * @return array{entries_created: int, beneficiaries_count: int, total_amount: float}
     */
    public function distributeForApprovedRequest(PackageRequest $packageRequest): array
    {
        $packageRequest->loadMissing('user');
        $sourceUser = $packageRequest->user;
        $baseAmount = (float) $packageRequest->amount;

        if (!$sourceUser || $baseAmount <= 0 || $packageRequest->status !== 'approved') {
            return ['entries_created' => 0, 'beneficiaries_count' => 0, 'total_amount' => 0.0];
        }

        $tiers = MarketingPayout::where('type', 'team')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        if ($tiers->isEmpty()) {
            return ['entries_created' => 0, 'beneficiaries_count' => 0, 'total_amount' => 0.0];
        }

        return $this->distributeUpChain(
            $sourceUser,
            $packageRequest->id,
            null,
            'team',
            'onetime',
            $baseAmount,
            $tiers
        );
    }

    /**
     * Right card (type = 'referral'): MONTHLY Referral Commission on Investment Profit.
     * Distributed pro-rata whenever a downline member's daily profit is credited
     * (30 days equals the exact monthly percentage of the member's monthly profit).
     *
     * @return array{entries_created: int, beneficiaries_count: int, total_amount: float}
     */
    public function distributeForDailyProfit(DailyProfit $dailyProfit): array
    {
        $dailyProfit->loadMissing(['user', 'packageRequest']);
        $sourceUser = $dailyProfit->user;
        $baseAmount = (float) $dailyProfit->amount;

        if (!$sourceUser || $baseAmount <= 0 || !$dailyProfit->package_request_id) {
            return ['entries_created' => 0, 'beneficiaries_count' => 0, 'total_amount' => 0.0];
        }

        $tiers = MarketingPayout::where('type', 'referral')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        if ($tiers->isEmpty()) {
            return ['entries_created' => 0, 'beneficiaries_count' => 0, 'total_amount' => 0.0];
        }

        $periodKey = $dailyProfit->profit_date
            ? $dailyProfit->profit_date->toDateString()
            : now()->toDateString();

        return $this->distributeUpChain(
            $sourceUser,
            $dailyProfit->package_request_id,
            $dailyProfit->id,
            'referral',
            $periodKey,
            $baseAmount,
            $tiers
        );
    }

    /**
     * Walk up the active referral chain safely (cycle-protected & strictly idempotent).
     *
     * @return array{entries_created: int, beneficiaries_count: int, total_amount: float}
     */
    private function distributeUpChain(
        $sourceUser,
        int $packageRequestId,
        ?int $dailyProfitId,
        string $payoutType,
        string $periodKey,
        float $baseAmount,
        $tiers
    ): array {
        $entriesCreated = 0;
        $beneficiaries = [];
        $totalAmount = 0.0;
        $visitedIds = [$sourceUser->id => true];

        $current = $sourceUser->referrer;
        $level = 1;
        $maxLevels = $tiers->count();

        while ($current && $level <= $maxLevels) {
            if (isset($visitedIds[$current->id])) {
                break;
            }
            $visitedIds[$current->id] = true;

            if ($current->is_active) {
                $tier = $tiers->get($level - 1);
                if ($tier) {
                    $pct = (float) $tier->percentage;
                    $commission = round(($baseAmount * $pct) / 100, 2);

                    if ($commission > 0) {
                        $record = ReferralCommission::firstOrCreate(
                            [
                                'package_request_id' => $packageRequestId,
                                'beneficiary_id' => $current->id,
                                'payout_type' => $payoutType,
                                'level' => $level,
                                'period_key' => $periodKey,
                            ],
                            [
                                'source_user_id' => $sourceUser->id,
                                'daily_profit_id' => $dailyProfitId,
                                'percentage' => $pct,
                                'base_amount' => $baseAmount,
                                'amount' => $commission,
                            ]
                        );

                        if ($record->wasRecentlyCreated) {
                            $entriesCreated++;
                            $beneficiaries[$current->id] = true;
                            $totalAmount += $commission;
                        }
                    }
                }
            }

            $current = $current->referrer;
            $level++;
        }

        return [
            'entries_created' => $entriesCreated,
            'beneficiaries_count' => count($beneficiaries),
            'total_amount' => round($totalAmount, 2),
        ];
    }
}
