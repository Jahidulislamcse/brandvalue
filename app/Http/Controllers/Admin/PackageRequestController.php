<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackageRequest;
use App\Models\PaymentOption;
use App\Models\SiteSetting;
use App\Services\AdibartaSmsService;
use App\Services\ReferralCommissionService;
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

    public function markContacted(Request $request, PackageRequest $packageRequest, AdibartaSmsService $sms): RedirectResponse
    {
        $packageRequest->update([
            'status' => 'contacted',
            'contacted_at' => now(),
            'admin_note' => $request->input('admin_note', $packageRequest->admin_note),
        ]);

        $smsNote = $this->notifyMember(
            $sms,
            $packageRequest,
            'contacted',
            $this->buildMemberSms($packageRequest, 'contacted')
        );

        return back()->with('success', 'Marked as contacted.' . $smsNote);
    }

    public function providePaymentInfo(Request $request, PackageRequest $packageRequest, AdibartaSmsService $sms): RedirectResponse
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

        $smsNote = $this->notifyMember(
            $sms,
            $packageRequest,
            'payment_info',
            $this->buildMemberSms($packageRequest, 'awaiting_payment')
        );

        return back()->with('success', 'Selected payment option(s) sent to member portal.' . $smsNote);
    }

    public function approve(Request $request, PackageRequest $packageRequest, AdibartaSmsService $sms, ReferralCommissionService $commissionService): RedirectResponse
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

        $commResult = $commissionService->distributeForApprovedRequest($packageRequest->fresh());
        $commNote = $commResult['entries_created'] > 0
            ? ' Distributed ৳' . number_format($commResult['total_amount'], 2) . " commission to {$commResult['beneficiaries_count']} upline account(s)."
            : '';

        $smsNote = $this->notifyMember(
            $sms,
            $packageRequest,
            'approved',
            $this->buildMemberSms($packageRequest, 'approved')
        );

        return back()->with('success', "Payment confirmed & formal receipt ({$receiptNumber}) issued!{$commNote}{$smsNote}");
    }

    public function reject(Request $request, PackageRequest $packageRequest, AdibartaSmsService $sms): RedirectResponse
    {
        $packageRequest->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note', $packageRequest->admin_note),
        ]);

        $smsNote = $this->notifyMember(
            $sms,
            $packageRequest,
            'rejected',
            $this->buildMemberSms($packageRequest, 'rejected')
        );

        return back()->with('success', 'Package request rejected.' . $smsNote);
    }

    private function buildMemberSms(PackageRequest $packageRequest, string $step): string
    {
        $packageRequest->loadMissing(['user', 'package']);

        $brand = SiteSetting::getValue('brand_name', 'Brand Value');
        $name = $packageRequest->user->name ?? 'Member';
        $pkgName = $packageRequest->package->name ?? 'Package';
        $amount = number_format((float) $packageRequest->amount);
        $note = trim((string) ($packageRequest->admin_note ?? ''));
        $notePart = $note !== '' ? " নোট: {$note}" : '';

        return match ($step) {
            'contacted' => "প্রিয় {$name}, আপনার {$pkgName} (৳{$amount}) রিকোয়েস্টটি আমাদের টিম পর্যালোচনা করেছে। শীঘ্রই আপনার সাথে যোগাযোগ করা হবে।{$notePart} - {$brand}",
            'awaiting_payment' => "প্রিয় {$name}, আপনার {$pkgName} (৳{$amount}) রিকোয়েস্টের জন্য পেমেন্ট মাধ্যম মেম্বার পোর্টালে পাঠানো হয়েছে। পেমেন্ট সম্পন্ন করে রসিদ আপলোড করুন: " . route('investor.dashboard') . " - {$brand}",
            'approved' => "অভিনন্দন {$name}! আপনার {$pkgName} (৳{$amount}) পেমেন্ট নিশ্চিত করা হয়েছে। রসিদ নং: {$packageRequest->receipt_number}। রসিদ দেখুন: " . route('receipt.show', $packageRequest) . " - {$brand}",
            'rejected' => "প্রিয় {$name}, দুঃখিত! আপনার {$pkgName} (৳{$amount}) রিকোয়েস্টটি অনুমোদন করা যায়নি।{$notePart} বিস্তারিত জানতে সাপোর্টে যোগাযোগ করুন। - {$brand}",
            default => "প্রিয় {$name}, আপনার {$pkgName} রিকোয়েস্টের স্ট্যাটাস আপডেট করা হয়েছে ({$step})। - {$brand}",
        };
    }

    private function notifyMember(AdibartaSmsService $sms, PackageRequest $packageRequest, string $step, string $message): string
    {
        $packageRequest->loadMissing('user');
        $phone = AdibartaSmsService::normalizeBangladeshiPhone((string) ($packageRequest->user->phone ?? ''));

        if (!$phone) {
            return ' (SMS skipped: no valid phone number on file.)';
        }

        $brand = SiteSetting::getValue('brand_name', 'Brand Value');
        $result = $sms->send($phone, $message, "{$brand} Request {$step}");

        return $result['success']
            ? ' SMS notification sent to member.'
            : ' (SMS failed: ' . ($result['message'] ?? 'unknown error') . ')';
    }
}
