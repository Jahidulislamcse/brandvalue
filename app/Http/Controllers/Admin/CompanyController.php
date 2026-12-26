<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.companies', compact('companies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCompany($request);
        Company::create($validated);

        return back()->with('success', 'Company added successfully.');
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $validated = $this->validateCompany($request);
        $company->update($validated);

        return back()->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company): RedirectResponse
    {
        $company->delete();
        return back()->with('success', 'Company deleted successfully.');
    }

    private function validateCompany(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sector' => ['nullable', 'string', 'max:120'],
            'share_value' => ['required', 'numeric', 'min:0'],
            'total_shares' => ['required', 'integer', 'min:0'],
            'shares_sold' => ['required', 'integer', 'min:0'],
            'growth_percent' => ['required', 'numeric', 'min:-100', 'max:10000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
