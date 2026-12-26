<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketingPayout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayoutController extends Controller
{
    public function index(): View
    {
        $teamPayouts = MarketingPayout::where('type', 'team')->orderBy('sort_order')->orderBy('id')->get();
        $referralPayouts = MarketingPayout::where('type', 'referral')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.payouts', compact('teamPayouts', 'referralPayouts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayout($request);
        MarketingPayout::create($validated);

        return back()->with('success', 'Marketing payout tier added successfully.');
    }

    public function update(Request $request, MarketingPayout $payout): RedirectResponse
    {
        $validated = $this->validatePayout($request);
        $payout->update($validated);

        return back()->with('success', 'Marketing payout tier updated successfully.');
    }

    public function destroy(MarketingPayout $payout): RedirectResponse
    {
        $payout->delete();
        return back()->with('success', 'Marketing payout tier deleted successfully.');
    }

    private function validatePayout(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', 'in:team,referral'],
            'level_label' => ['required', 'string', 'max:120'],
            'percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'percentage_label' => ['required', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
