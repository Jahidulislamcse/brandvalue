<?php

namespace App\Services;

use App\Models\MarketingPayout;
use App\Models\PackageRequest;
use App\Models\ReferralCommission;

class ReferralCommissionService
{
    /**
     * Distribute multi-level Referral & Team commissions up the referral chain
     * when a package request is approved. Strictly idempotent per
     * (package_request_id, beneficiary_id, payout_type, level).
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

        // Load active dynamic payout tiers ordered by sort_order/id
        $referralTiers = MarketingPayout::where('type', 'referral')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $teamTiers = MarketingPayout::where('type', 'team')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $maxLevels = max($referralTiers->count(), $teamTiers->count());
        if ($maxLevels === 0) {
            return ['entries_created' => 0, 'beneficiaries_count' => 0, 'total_amount' => 0.0];
        }

        $entriesCreated = 0;
        $beneficiaries = [];
        $totalAmount = 0.0;
        $visitedIds = [$sourceUser->id => true];

        $current = $sourceUser->referrer;
        $level = 1;

        while ($current && $level <= $maxLevels) {
            // Prevent any circular referral chain infinite loop
            if (isset($visitedIds[$current->id])) {
                break;
            }
            $visitedIds[$current->id] = true;

            if ($current->is_active) {
                $tierIndex = $level - 1;

                foreach ([
                    'referral' => $referralTiers->get($tierIndex),
                    'team' => $teamTiers->get($tierIndex),
                ] as $payoutType => $tier) {
                    if (!$tier) {
                        continue;
                    }

                    $pct = (float) $tier->percentage;
                    $commission = round(($baseAmount * $pct) / 100, 2);

                    if ($commission <= 0) {
                        continue;
                    }

                    $record = ReferralCommission::firstOrCreate(
                        [
                            'package_request_id' => $packageRequest->id,
                            'beneficiary_id' => $current->id,
                            'payout_type' => $payoutType,
                            'level' => $level,
                        ],
                        [
                            'source_user_id' => $sourceUser->id,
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
