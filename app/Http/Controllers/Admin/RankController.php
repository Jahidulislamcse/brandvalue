<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeadershipRank;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RankController extends Controller
{
    public function index(): View
    {
        $ranks = LeadershipRank::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.ranks', compact('ranks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRank($request);
        LeadershipRank::create($validated);

        return back()->with('success', 'Leadership rank added successfully.');
    }

    public function update(Request $request, LeadershipRank $rank): RedirectResponse
    {
        $validated = $this->validateRank($request);
        $rank->update($validated);

        return back()->with('success', 'Leadership rank updated successfully.');
    }

    public function destroy(LeadershipRank $rank): RedirectResponse
    {
        $rank->delete();
        return back()->with('success', 'Leadership rank deleted successfully.');
    }

    private function validateRank(Request $request): array
    {
        $validated = $request->validate([
            'rank_code' => ['required', 'string', 'max:60'],
            'rank_name' => ['required', 'string', 'max:120'],
            'target_label' => ['required', 'string', 'max:200'],
            'monthly_bonus' => ['required', 'numeric', 'min:0'],
            'bonus_label' => ['required', 'string', 'max:100'],
            'incentive' => ['required', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
