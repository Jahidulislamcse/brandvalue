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

        $pendingCount = PackageRequest::where('status', 'pending')->count();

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

    public function approve(Request $request, PackageRequest $packageRequest): RedirectResponse
    {
        $validated = $request->validate([
            'payment_receipt' => ['required', 'file', 'max:10240', 'extensions:jpg,jpeg,png,webp,pdf'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($packageRequest->payment_receipt_path && Storage::disk('public')->exists($packageRequest->payment_receipt_path)) {
            Storage::disk('public')->delete($packageRequest->payment_receipt_path);
        }

        $file = $request->file('payment_receipt');
        $path = $file->store('receipts', 'public');

        $packageRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'contacted_at' => $packageRequest->contacted_at ?? now(),
            'payment_receipt_path' => $path,
            'payment_receipt_original_name' => $file->getClientOriginalName(),
            'admin_note' => $validated['admin_note'] ?? $packageRequest->admin_note,
        ]);

        return back()->with('success', 'Package request approved with payment receipt!');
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
