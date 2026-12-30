<?php

namespace App\Http\Controllers;

use App\Models\DailyProfit;
use App\Models\InvestmentPackage;
use App\Models\PackageRequest;
use App\Models\PaymentOption;
use App\Models\ReferralCommission;
use App\Models\SiteSetting;
use App\Services\AdibartaSmsService;
use App\Services\DailyProfitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvestorPortalController extends Controller
{
    public function dashboard(Request $request, DailyProfitService $profitService): View
    {
        $settings = SiteSetting::allMap();
        $user = Auth::user()->loadMissing('referrer');
        $packages = InvestmentPackage::where('is_active', true)->orderBy('sort_order')->get();
        $paymentOptionsMap = PaymentOption::query()->get()->keyBy('id');
        $requests = PackageRequest::with(['package', 'dailyProfits'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $approvedRequests = $requests->where('status', 'approved')->values();
        $approvedAmount = (float) $approvedRequests->sum('amount');
        $profitBalance = (float) DailyProfit::where('user_id', $user->id)->sum('amount');
        $todayProfit = (float) DailyProfit::where('user_id', $user->id)
            ->whereDate('profit_date', today())
            ->sum('amount');
        $estDailyProfit = round($approvedRequests->sum(fn ($r) => $profitService->calculateDailyAmount($r)), 2);

        $activePackageProfits = $approvedRequests->map(function ($req) use ($profitService) {
            $earned = (float) $req->dailyProfits->sum('amount');
            $today = (float) $req->dailyProfits
                ->filter(fn ($dp) => $dp->profit_date && $dp->profit_date->isToday())
                ->sum('amount');
            $days = $req->dailyProfits->count();
            $estDaily = $profitService->calculateDailyAmount($req);
            $cycleDays = max(1, $days % 30 === 0 && $days > 0 ? 30 : ($days % 30));

            return [
                'request' => $req,
                'earned' => round($earned, 2),
                'today' => round($today, 2),
                'days' => $days,
                'est_daily' => $estDaily,
                'est_monthly' => round($estDaily * 30, 2),
                'total_value' => round((float) $req->amount + $earned, 2),
                'cycle_percent' => $days > 0 ? min(100, round(($cycleDays / 30) * 100, 1)) : 0,
            ];
        });

        $dailyProfits = DailyProfit::with('packageRequest.package')
            ->where('user_id', $user->id)
            ->orderByDesc('profit_date')
            ->orderByDesc('id')
            ->take(15)
            ->get();

        // Build chronological chart series for Earned Growth graph
        $allProfitsAsc = DailyProfit::where('user_id', $user->id)
            ->selectRaw('profit_date, SUM(amount) as day_total')
            ->groupBy('profit_date')
            ->orderBy('profit_date')
            ->get();

        $profitChartLabels = [];
        $profitChartDaily = [];
        $profitChartCumulative = [];
        $running = 0.0;
        foreach ($allProfitsAsc as $row) {
            $running += (float) $row->day_total;
            $profitChartLabels[] = \Carbon\Carbon::parse($row->profit_date)->format('d M');
            $profitChartDaily[] = round((float) $row->day_total, 2);
            $profitChartCumulative[] = round($running, 2);
        }

        // 12-Month Projected Growth curve (principal + monthly profit)
        $baseCapital = $approvedAmount > 0 ? $approvedAmount : 50000;
        $estMonthlyTotal = $estDailyProfit > 0 ? $estDailyProfit * 30 : ($baseCapital * 0.05);
        $forecastLabels = [];
        $forecastValues = [];
        $forecastProfits = [];
        for ($m = 1; $m <= 12; $m++) {
            $forecastLabels[] = "মাস {$m}";
            $cumProfit = round($estMonthlyTotal * $m);
            $forecastProfits[] = $cumProfit;
            $forecastValues[] = round($baseCapital + $cumProfit);
        }

        // Suggest the highest-ROI or next-tier package to inspire more investment
        $highestApprovedMaxRoi = (float) $approvedRequests->max(fn ($r) => (float) ($r->package->max_roi ?? 0));
        $suggestedUpgradePackage = $packages->first(fn ($p) => (float) $p->max_roi > $highestApprovedMaxRoi)
            ?? $packages->sortByDesc('max_roi')->first();

        $selectedPackageId = $request->query('package');

        // Referral & Team Commission Metrics
        $commissionBalance = (float) ReferralCommission::where('beneficiary_id', $user->id)->sum('amount');
        $referralCommTotal = (float) ReferralCommission::where('beneficiary_id', $user->id)->where('payout_type', 'referral')->sum('amount');
        $teamCommTotal = (float) ReferralCommission::where('beneficiary_id', $user->id)->where('payout_type', 'team')->sum('amount');

        $directReferrals = $user->referrals()
            ->withSum(['packageRequests as approved_invested' => fn ($q) => $q->where('status', 'approved')], 'amount')
            ->latest()
            ->get();

        $recentCommissions = ReferralCommission::with(['sourceUser', 'packageRequest.package'])
            ->where('beneficiary_id', $user->id)
            ->latest()
            ->take(20)
            ->get();

        $stats = [
            'total_requests' => $requests->count(),
            'approved_count' => $approvedRequests->count(),
            'awaiting_payment' => $requests->where('status', 'awaiting_payment')->count(),
            'approved_amount' => $approvedAmount,
            'profit_balance' => round($profitBalance, 2),
            'commission_balance' => round($commissionBalance, 2),
            'referral_comm_total' => round($referralCommTotal, 2),
            'team_comm_total' => round($teamCommTotal, 2),
            'total_earned' => round($profitBalance + $commissionBalance, 2),
            'today_profit' => round($todayProfit, 2),
            'est_daily_profit' => $estDailyProfit,
            'total_balance' => round($approvedAmount + $profitBalance + $commissionBalance, 2),
            'direct_referrals_count' => $directReferrals->count(),
        ];

        return view('investor.dashboard', compact(
            'settings',
            'user',
            'packages',
            'requests',
            'selectedPackageId',
            'stats',
            'paymentOptionsMap',
            'dailyProfits',
            'suggestedUpgradePackage',
            'activePackageProfits',
            'profitChartLabels',
            'profitChartDaily',
            'profitChartCumulative',
            'forecastLabels',
            'forecastValues',
            'forecastProfits',
            'baseCapital',
            'directReferrals',
            'recentCommissions'
        ));
    }

    public function requestPackage(Request $request, AdibartaSmsService $sms): RedirectResponse
    {
        $validated = $request->validate([
            'investment_package_id' => ['required', 'exists:investment_packages,id'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'duration_months' => ['required', 'integer', 'min:6', 'max:120'],
            'accept_min_term' => ['accepted'],
            'member_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'duration_months.min' => 'বিনিয়োগের ন্যূনতম মেয়াদ ৬ মাস হতে হবে (Minimum investment duration is 6 months).',
            'accept_min_term.accepted' => 'রিকোয়েস্ট পাঠানোর আগে সর্বনিম্ন ৬ মাসের বিনিয়োগ শর্তে সম্মতি দিন।',
        ]);

        $packageRequest = PackageRequest::create([
            'user_id' => Auth::id(),
            'investment_package_id' => $validated['investment_package_id'],
            'amount' => $validated['amount'],
            'duration_months' => (int) $validated['duration_months'],
            'member_note' => $validated['member_note'] ?? null,
            'status' => 'pending',
        ]);

        // Notify Admin phone via SMS when configured in Site Settings
        $packageRequest->loadMissing(['user', 'package']);
        $brand = SiteSetting::getValue('brand_name', 'Brand Value');
        $memberName = $packageRequest->user->name ?? 'Member';
        $memberPhone = $packageRequest->user->phone ?? '';
        $pkgName = $packageRequest->package->name ?? 'Package';
        $amountFmt = number_format((float) $packageRequest->amount);
        $durationMonths = (int) $packageRequest->duration_months;
        $note = trim((string) ($packageRequest->member_note ?? ''));
        $notePart = $note !== '' ? " নোট: {$note}।" : '';

        $alertMsg = "নতুন প্যাকেজ রিকোয়েস্ট! মেম্বার: {$memberName} ({$memberPhone}), প্যাকেজ: {$pkgName}, পরিমাণ: ৳{$amountFmt}, মেয়াদ: {$durationMonths} মাস।{$notePart} দেখুন: " . route('admin.requests.index') . " - {$brand}";
        $sms->notifyAdmin($alertMsg, "{$brand} New Request");

        return back()->with('success', "আপনার {$durationMonths} মাসের প্যাকেজ রিকোয়েস্ট পাঠানো হয়েছে! অ্যাডমিন আপনার সাথে যোগাযোগ করে ব্যাংক/মোবাইল ব্যাংকিং তথ্য দেবেন।");
    }

    public function confirmPayment(Request $request, PackageRequest $packageRequest, AdibartaSmsService $sms): RedirectResponse
    {
        abort_unless($packageRequest->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:60'],
            'member_payment_number' => ['nullable', 'string', 'max:60'],
            'member_transaction_id' => ['nullable', 'string', 'max:120'],
            'member_payment_proof' => ['nullable', 'file', 'max:10240', 'extensions:jpg,jpeg,png,webp,pdf'],
        ]);

        if (
            empty($validated['member_payment_number']) &&
            empty($validated['member_transaction_id']) &&
            !$request->hasFile('member_payment_proof')
        ) {
            return back()->withErrors([
                'payment' => 'Please provide at least a mobile banking/account number, transaction ID, or payment screenshot/receipt.',
            ]);
        }

        $proofPath = $packageRequest->member_payment_proof_path;
        if ($request->hasFile('member_payment_proof')) {
            if ($proofPath && Storage::disk('public')->exists($proofPath)) {
                Storage::disk('public')->delete($proofPath);
            }
            $proofPath = $request->file('member_payment_proof')->store('payment-proofs', 'public');
        }

        $packageRequest->update([
            'payment_method' => $validated['payment_method'],
            'member_payment_number' => $validated['member_payment_number'] ?? null,
            'member_transaction_id' => $validated['member_transaction_id'] ?? null,
            'member_payment_proof_path' => $proofPath,
            'status' => 'payment_submitted',
            'payment_submitted_at' => now(),
        ]);

        // Notify Admin phone that member uploaded payment proof / receipt
        $packageRequest->loadMissing(['user', 'package']);
        $brand = SiteSetting::getValue('brand_name', 'Brand Value');
        $memberName = $packageRequest->user->name ?? 'Member';
        $pkgName = $packageRequest->package->name ?? 'Package';
        $amountFmt = number_format((float) $packageRequest->amount);
        $trxPart = !empty($validated['member_transaction_id']) ? " TrxID: {$validated['member_transaction_id']}।" : '';

        $payAlert = "পেমেন্ট প্রমাণ জমা হয়েছে! মেম্বার: {$memberName}, প্যাকেজ: {$pkgName} (৳{$amountFmt}), মাধ্যম: {$validated['payment_method']}।{$trxPart} যাচাই করুন: " . route('admin.requests.index') . " - {$brand}";
        $sms->notifyAdmin($payAlert, "{$brand} Payment Proof");

        return back()->with('success', 'আপনার পেমেন্ট তথ্য জমা দেওয়া হয়েছে! অ্যাডমিন যাচাই করে অফিসিয়াল রসিদ প্রদান করবেন।');
    }

    public function updateProfilePhoto(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $oldPath = $user->profile_photo_path;
        $newPath = null;

        if ($request->filled('profile_photo_data')) {
            $dataUrl = (string) $request->input('profile_photo_data');
            if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/', $dataUrl, $matches)) {
                return back()->withErrors(['profile_photo' => 'Invalid camera image format.']);
            }

            $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
            $binary = base64_decode($matches[2], true);

            if ($binary === false || strlen($binary) === 0 || strlen($binary) > 5 * 1024 * 1024) {
                return back()->withErrors(['profile_photo' => 'Captured image is invalid or exceeds 5MB.']);
            }

            $newPath = 'profiles/' . $user->id . '_' . Str::random(16) . '.' . $ext;
            Storage::disk('public')->put($newPath, $binary);
        } elseif ($request->hasFile('profile_photo')) {
            $request->validate([
                'profile_photo' => ['required', 'image', 'max:5120'],
            ]);
            $newPath = $request->file('profile_photo')->store('profiles', 'public');
        } else {
            return back()->withErrors(['profile_photo' => 'Please capture a photo using the camera or select an image.']);
        }

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        $user->update(['profile_photo_path' => $newPath]);

        return back()->with('success', 'আপনার প্রোফাইল ছবি সফলভাবে আপডেট হয়েছে!');
    }

    public function showReceipt(PackageRequest $packageRequest): View
    {
        $user = Auth::user();
        abort_unless($user->is_admin || $packageRequest->user_id === $user->id, 403);
        abort_unless($packageRequest->status === 'approved', 404);

        $packageRequest->load(['user', 'package']);
        $settings = SiteSetting::allMap();

        return view('receipts.formal', compact('packageRequest', 'settings'));
    }
}
