<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReferralCommission;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\View\View;

class ReferralController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allMap();
        $currency = $settings['currency_symbol'] ?? '৳';

        $adminAccounts = User::where('is_admin', true)
            ->withCount('referrals')
            ->withSum('referralCommissions as total_commission', 'amount')
            ->orderBy('id')
            ->get();

        $stats = [
            'total_referral_comm' => (float) ReferralCommission::where('payout_type', 'referral')->sum('amount'),
            'total_team_comm' => (float) ReferralCommission::where('payout_type', 'team')->sum('amount'),
            'total_commissions' => (float) ReferralCommission::sum('amount'),
            'total_entries' => ReferralCommission::count(),
            'active_sponsors' => User::has('referrals')->count(),
            'total_referred_members' => User::whereNotNull('referred_by_id')->count(),
        ];

        $topSponsors = User::has('referrals')
            ->withCount('referrals')
            ->withSum('referralCommissions as total_commission', 'amount')
            ->orderByDesc('referrals_count')
            ->take(10)
            ->get();

        $commissions = ReferralCommission::with(['beneficiary', 'sourceUser', 'packageRequest.package'])
            ->latest()
            ->paginate(25);

        return view('admin.referrals', compact(
            'settings',
            'currency',
            'adminAccounts',
            'stats',
            'topSponsors',
            'commissions'
        ));
    }
}
