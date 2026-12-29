<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageRequest;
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

        return view('admin.requests', compact('requests', 'pendingCount'));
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
        $validated = $request->validate([
            'payment_instructions' => ['required', 'string', 'max:2000'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $packageRequest->update([
            'payment_instructions' => $validated['payment_instructions'],
            'admin_note' => $validated['admin_note'] ?? $packageRequest->admin_note,
            'contacted_at' => $packageRequest->contacted_at ?? now(),
            'status' => 'awaiting_payment',
        ]);

        return back()->with('success', 'Bank / Mobile Banking payment details sent to member portal.');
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
