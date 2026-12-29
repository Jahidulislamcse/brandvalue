<?php

namespace App\Http\Controllers;

use App\Models\InvestmentPackage;
use App\Models\PackageRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InvestorPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $settings = SiteSetting::allMap();
        $user = Auth::user();
        $packages = InvestmentPackage::where('is_active', true)->orderBy('sort_order')->get();
        $requests = PackageRequest::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $selectedPackageId = $request->query('package');

        return view('investor.dashboard', compact('settings', 'user', 'packages', 'requests', 'selectedPackageId'));
    }

    public function requestPackage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'investment_package_id' => ['required', 'exists:investment_packages,id'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'member_note' => ['nullable', 'string', 'max:1000'],
        ]);

        PackageRequest::create([
            'user_id' => Auth::id(),
            'investment_package_id' => $validated['investment_package_id'],
            'amount' => $validated['amount'],
            'member_note' => $validated['member_note'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your package request has been submitted! Admin will contact you personally on your verified phone number.');
    }
}
