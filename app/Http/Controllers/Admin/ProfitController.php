<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyProfit;
use App\Models\PackageRequest;
use App\Models\SiteSetting;
use App\Services\DailyProfitService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfitController extends Controller
{
    public function index(DailyProfitService $profitService): View
    {
        $settings = SiteSetting::allMap();
        $approvedRequests = PackageRequest::with(['user', 'package'])
            ->where('status', 'approved')
            ->get();

        $estimatedDailyTotal = $approvedRequests->sum(fn ($r) => $profitService->calculateDailyAmount($r));

        $stats = [
            'total_profit_credited' => DailyProfit::sum('amount'),
            'today_profit_credited' => DailyProfit::whereDate('profit_date', today())->sum('amount'),
            'approved_capital' => $approvedRequests->sum('amount'),
            'active_packages_count' => $approvedRequests->count(),
            'estimated_daily_total' => round($estimatedDailyTotal, 2),
        ];

        $profits = DailyProfit::with(['user', 'packageRequest.package'])
            ->orderByDesc('profit_date')
            ->orderByDesc('id')
            ->paginate(25);

        return view('admin.profits', compact('settings', 'stats', 'profits'));
    }

    public function runDaily(Request $request, DailyProfitService $profitService): RedirectResponse
    {
        $validated = $request->validate([
            'profit_date' => ['nullable', 'date'],
        ]);

        $date = !empty($validated['profit_date']) ? Carbon::parse($validated['profit_date']) : now();
        $result = $profitService->creditForDate($date);

        $msg = "Daily profit run for {$result['date']}: credited {$result['credited_count']} package(s) totaling ৳"
            . number_format($result['total_amount'], 2);

        if ($result['skipped_count'] > 0) {
            $msg .= " (skipped {$result['skipped_count']} already credited or inactive).";
        }

        return back()->with('success', $msg);
    }
}
