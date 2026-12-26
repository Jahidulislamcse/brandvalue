<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvestmentPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = InvestmentPackage::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.packages', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request);
        InvestmentPackage::create($validated);

        return back()->with('success', 'Investment package created successfully.');
    }

    public function update(Request $request, InvestmentPackage $package): RedirectResponse
    {
        $validated = $this->validatePackage($request);
        $package->update($validated);

        return back()->with('success', 'Investment package updated successfully.');
    }

    public function destroy(InvestmentPackage $package): RedirectResponse
    {
        $package->delete();
        return back()->with('success', 'Investment package deleted successfully.');
    }

    private function validatePackage(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'min_amount' => ['required', 'numeric', 'min:0'],
            'max_amount' => ['nullable', 'numeric', 'min:0'],
            'range_label' => ['required', 'string', 'max:120'],
            'min_roi' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_roi' => ['required', 'numeric', 'min:0', 'max:100'],
            'roi_label' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
