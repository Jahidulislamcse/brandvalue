<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\InvestmentPackage;
use App\Models\LeadershipRank;
use App\Models\MarketingPayout;
use App\Models\PackageRequest;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allMap();
        $companies = Company::orderBy('sort_order')->get();
        $allRequests = PackageRequest::query()->get();
        $requestStatusCounts = [
            'pending' => $allRequests->where('status', 'pending')->count(),
            'contacted' => $allRequests->where('status', 'contacted')->count(),
            'awaiting_payment' => $allRequests->where('status', 'awaiting_payment')->count(),
            'payment_submitted' => $allRequests->where('status', 'payment_submitted')->count(),
            'approved' => $allRequests->where('status', 'approved')->count(),
            'rejected' => $allRequests->where('status', 'rejected')->count(),
        ];

        $stats = [
            'companies_count' => $companies->count(),
            'total_shares_sold' => $companies->sum('shares_sold'),
            'total_portfolio_value' => $companies->sum(fn ($c) => $c->share_value * $c->shares_sold),
            'avg_growth' => $companies->count() > 0 ? round($companies->avg('growth_percent'), 2) : 0,
            'packages_count' => InvestmentPackage::count(),
            'payouts_count' => MarketingPayout::count(),
            'ranks_count' => LeadershipRank::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'total_messages' => ContactMessage::count(),
            'members_count' => User::where('is_admin', false)->count(),
            'pending_requests_count' => $requestStatusCounts['pending'],
            'action_needed_requests_count' => $requestStatusCounts['pending'] + $requestStatusCounts['payment_submitted'],
            'approved_requests_count' => $requestStatusCounts['approved'],
            'approved_investment_total' => $allRequests->where('status', 'approved')->sum('amount'),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentRequests = PackageRequest::with(['user', 'package'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'settings',
            'stats',
            'companies',
            'recentMessages',
            'recentRequests',
            'requestStatusCounts'
        ));
    }
}
