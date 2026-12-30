<?php

namespace App\Services;

use App\Models\DailyProfit;
use App\Models\PackageRequest;
use Carbon\Carbon;

class DailyProfitService
{
    /**
     * Credit daily profit for all approved package requests for the given date.
     * Idempotent per (package_request_id, profit_date) so it never double-credits.
     *
     * @return array{date: string, credited_count: int, skipped_count: int, total_amount: float}
     */
    public function creditForDate(?Carbon $date = null): array
    {
        $targetDate = ($date ?? now())->toDateString();

        $approvedRequests = PackageRequest::with(['package', 'user'])
            ->where('status', 'approved')
            ->get();

        $creditedCount = 0;
        $skippedCount = 0;
        $totalAmount = 0.0;

        foreach ($approvedRequests as $req) {
            if (!$req->package || !$req->user || !$req->user->is_active) {
                $skippedCount++;
                continue;
            }

            $alreadyExists = DailyProfit::where('package_request_id', $req->id)
                ->whereDate('profit_date', $targetDate)
                ->exists();

            if ($alreadyExists) {
                $skippedCount++;
                continue;
            }

            $dailyAmount = $this->calculateDailyAmount($req);
            $monthlyRate = $this->averageMonthlyRate($req);
            $dailyRate = round($monthlyRate / 30, 4);

            if ($dailyAmount <= 0) {
                $skippedCount++;
                continue;
            }

            $dailyProfit = DailyProfit::create([
                'user_id' => $req->user_id,
                'package_request_id' => $req->id,
                'profit_date' => $targetDate,
                'daily_rate' => $dailyRate,
                'amount' => $dailyAmount,
            ]);

            // Distribute monthly-on-profit referral commissions (pro-rata daily share) up the referral chain
            app(ReferralCommissionService::class)->distributeForDailyProfit($dailyProfit);

            $creditedCount++;
            $totalAmount += $dailyAmount;
        }

        return [
            'date' => $targetDate,
            'credited_count' => $creditedCount,
            'skipped_count' => $skippedCount,
            'total_amount' => round($totalAmount, 2),
        ];
    }

    public function averageMonthlyRate(PackageRequest $req): float
    {
        $pkg = $req->package;
        if (!$pkg) {
            return 0.0;
        }
        $min = (float) $pkg->min_roi;
        $max = (float) $pkg->max_roi;
        return $max > 0 ? ($min + $max) / 2 : $min;
    }

    public function calculateDailyAmount(PackageRequest $req): float
    {
        $monthlyRate = $this->averageMonthlyRate($req);
        if ($monthlyRate <= 0 || (float) $req->amount <= 0) {
            return 0.0;
        }
        return round(((float) $req->amount * $monthlyRate) / 100 / 30, 2);
    }
}
