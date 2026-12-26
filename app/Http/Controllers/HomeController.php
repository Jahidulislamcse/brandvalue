<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\HeroSlide;
use App\Models\InvestmentPackage;
use App\Models\LeadershipRank;
use App\Models\MarketingPayout;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the interactive welcome / investment plan page.
     */
    public function index(): View
    {
        $settings = SiteSetting::allMap();

        $packages = InvestmentPackage::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $teamPayouts = MarketingPayout::where('is_active', true)
            ->where('type', 'team')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $referralPayouts = MarketingPayout::where('is_active', true)
            ->where('type', 'referral')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $ranks = LeadershipRank::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $companies = Company::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $slides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('welcome', compact(
            'settings',
            'packages',
            'teamPayouts',
            'referralPayouts',
            'ranks',
            'companies',
            'slides'
        ));
    }
}
