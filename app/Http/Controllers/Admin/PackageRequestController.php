<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageRequest;
use App\Models\PaymentOption;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PackageRequestController extends Controller
{
    public function index(): View
    {
        $requests = PackageRequest::with(['user', 'package'])
            ->latest()
            ->paginate(20);

        $pendingCount = PackageRequest::whereIn('status', ['pending', 'payment_submitted'])->count();
        $paymentOptions = PaymentOption::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.requests', compact('requests', 'pendingCount', 'paymentOptions'));
    }

    public function markContacted(Request $request, PackageRequest $packageRequest): RedirectResponse
    {
        $packageRequest->update([
            'status' => 'contacted',
            'contacted_at' => now(),
            'admin_note' => $request->input('admin_note', $packageRequest->admin_note),
        ]);

        return back()->with('success', 'Marked as contacted.');
    }

    public function providePaymentInfo(Request $request, PackageRequest $packageRequest): RedirectResponse
    {
        $instructions = null;
        $sentIds = null;

        if ($request->boolean('send_all_options')) {
            $options = PaymentOption::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
            if ($options->isEmpty()) {
                return back()->withErrors(['payment_instructions' => 'No active payment options found. Please create one first.']);
            }
            $instructions = $options->map(fn ($o) => $o->formattedText())->implode("\n\n");
            $sentIds = $options->pluck('id')->values()->all();
        } elseif ($request->filled('payment_option_ids') && is_array($request->input('payment_option_ids'))) {
            $ids = array_values(array_filter(array_map('intval', $request->input('payment_option_ids'))));
            $options = PaymentOption::whereIn('id', $ids)->orderBy('sort_order')->orderBy('id')->get();
            if ($options->isEmpty()) {
                return back()->withErrors(['payment_instructions' => 'Please select at least one payment option.']);
            }
            $instructions = $options->map(fn ($o) => $o->formattedText())->implode("\n\n");
            $sentIds = $options->pluck('id')->values()->all();
        } elseif ($request->filled('payment_option_id')) {
            $option = PaymentOption::findOrFail($request->input('payment_option_id'));
            $instructions = $option->formattedText();
            $sentIds = [$option->id];
        } else {
            $validated = $request->validate([
                'payment_instructions' => ['required', 'string', 'max:2000'],
            ]);
            $instructions = $validated['payment_instructions'];
        }

        $packageRequest->update([
            'payment_instructions' => $instructions,
            'sent_payment_option_ids' => $sentIds,
            'admin_note' => $request->input('admin_note') ?? $packageRequest->admin_note,
            'contacted_at' => $packageRequest->contacted_at ?? now(),
            'status' => 'awaiting_payment',
        ]);

        return back()->with('success', 'Selected payment option(s) sent to member portal.');
    }

    public function approve(Request $request, PackageRequest $packageRequest): RedirectResponse
    {
        $validated = $request->validate([
            'payment_receipt' => ['nullable', 'file', 'max:10240', 'extensions:jpg,jpeg,png,webp,pdf'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $path = $packageRequest->payment_receipt_path;
        $originalName = $packageRequest->payment_receipt_original_name;

        if ($request->hasFile('payment_receipt')) {
            if ($path && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
            $file = $request->file('payment_receipt');
            $path = $file->store('receipts', 'public');
            $originalName = $file->getClientOriginalName();
        }

        $receiptNumber = $packageRequest->receipt_number
            ?: 'BV-' . date('Y') . '-' . str_pad((string) $packageRequest->id, 5, '0', STR_PAD_LEFT);

        $packageRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'contacted_at' => $packageRequest->contacted_at ?? now(),
            'payment_receipt_path' => $path,
            'payment_receipt_original_name' => $originalName,
            'receipt_number' => $receiptNumber,
            'admin_note' => $validated['admin_note'] ?? $packageRequest->admin_note,
        ]);

        return back()->with('success', "Payment confirmed & formal receipt ({$receiptNumber}) issued!");
    }

    public function reject(Request $request, PackageRequest $packageRequest): RedirectResponse
    {
        $packageRequest->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note', $packageRequest->admin_note),
        ]);

        return back()->with('success', 'Package request rejected.');
    }
}
