<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentOptionController extends Controller
{
    public function index(): View
    {
        $options = PaymentOption::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.payment-options', compact('options'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOption($request);
        PaymentOption::create($validated);

        return back()->with('success', 'Payment option added successfully.');
    }

    public function update(Request $request, PaymentOption $paymentOption): RedirectResponse
    {
        $validated = $this->validateOption($request);
        $paymentOption->update($validated);

        return back()->with('success', 'Payment option updated successfully.');
    }

    public function destroy(PaymentOption $paymentOption): RedirectResponse
    {
        $paymentOption->delete();

        return back()->with('success', 'Payment option deleted successfully.');
    }

    private function validateOption(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:bkash,nagad,rocket,bank,cash,other'],
            'details' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
