<?php

namespace App\Http\Controllers;

use App\Models\InvestmentPackage;
use App\Models\PackageRequest;
use App\Models\PaymentOption;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvestorPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $settings = SiteSetting::allMap();
        $user = Auth::user();
        $packages = InvestmentPackage::where('is_active', true)->orderBy('sort_order')->get();
        $paymentOptionsMap = PaymentOption::query()->get()->keyBy('id');
        $requests = PackageRequest::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $selectedPackageId = $request->query('package');

        $stats = [
            'total_requests' => $requests->count(),
            'approved_count' => $requests->where('status', 'approved')->count(),
            'awaiting_payment' => $requests->where('status', 'awaiting_payment')->count(),
            'approved_amount' => $requests->where('status', 'approved')->sum('amount'),
        ];

        return view('investor.dashboard', compact('settings', 'user', 'packages', 'requests', 'selectedPackageId', 'stats', 'paymentOptionsMap'));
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

        return back()->with('success', 'আপনার প্যাকেজ রিকোয়েস্ট পাঠানো হয়েছে! অ্যাডমিন আপনার সাথে যোগাযোগ করে ব্যাংক/মোবাইল ব্যাংকিং তথ্য দেবেন।');
    }

    public function confirmPayment(Request $request, PackageRequest $packageRequest): RedirectResponse
    {
        abort_unless($packageRequest->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:60'],
            'member_payment_number' => ['nullable', 'string', 'max:60'],
            'member_transaction_id' => ['nullable', 'string', 'max:120'],
            'member_payment_proof' => ['nullable', 'file', 'max:10240', 'extensions:jpg,jpeg,png,webp,pdf'],
        ]);

        if (
            empty($validated['member_payment_number']) &&
            empty($validated['member_transaction_id']) &&
            !$request->hasFile('member_payment_proof')
        ) {
            return back()->withErrors([
                'payment' => 'Please provide at least a mobile banking/account number, transaction ID, or payment screenshot/receipt.',
            ]);
        }

        $proofPath = $packageRequest->member_payment_proof_path;
        if ($request->hasFile('member_payment_proof')) {
            if ($proofPath && Storage::disk('public')->exists($proofPath)) {
                Storage::disk('public')->delete($proofPath);
            }
            $proofPath = $request->file('member_payment_proof')->store('payment-proofs', 'public');
        }

        $packageRequest->update([
            'payment_method' => $validated['payment_method'],
            'member_payment_number' => $validated['member_payment_number'] ?? null,
            'member_transaction_id' => $validated['member_transaction_id'] ?? null,
            'member_payment_proof_path' => $proofPath,
            'status' => 'payment_submitted',
            'payment_submitted_at' => now(),
        ]);

        return back()->with('success', 'আপনার পেমেন্ট তথ্য জমা দেওয়া হয়েছে! অ্যাডমিন যাচাই করে অফিসিয়াল রসিদ প্রদান করবেন।');
    }

    public function showReceipt(PackageRequest $packageRequest): View
    {
        $user = Auth::user();
        abort_unless($user->is_admin || $packageRequest->user_id === $user->id, 403);
        abort_unless($packageRequest->status === 'approved', 404);

        $packageRequest->load(['user', 'package']);
        $settings = SiteSetting::allMap();

        return view('receipts.formal', compact('packageRequest', 'settings'));
    }
}
