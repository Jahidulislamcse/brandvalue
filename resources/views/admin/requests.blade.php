@extends('layouts.admin')

@section('title', 'Package Requests')
@section('heading', 'Investor Package Requests, Bank/Mobile Info & Payment Receipts')

@section('content')
<div class="mb-4 text-sm text-slate-600">
    Pending / Action needed: <span class="font-bold text-amber-600">{{ $pendingCount }}</span>
</div>

<div class="space-y-6">
    @forelse($requests as $req)
        @php
            $digits = preg_replace('/\D+/', '', $req->user->phone ?? '');
            $statusBadge = [
                'pending' => 'bg-slate-100 text-slate-700',
                'contacted' => 'bg-sky-100 text-sky-800',
                'awaiting_payment' => 'bg-amber-100 text-amber-800',
                'payment_submitted' => 'bg-indigo-100 text-indigo-800',
                'approved' => 'bg-emerald-100 text-emerald-800',
                'rejected' => 'bg-rose-100 text-rose-800',
            ][$req->status] ?? 'bg-slate-100 text-slate-700';
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <!-- Header -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $statusBadge }}">{{ str_replace('_', ' ', $req->status) }}</span>
                        <h3 class="text-lg font-extrabold text-slate-900">{{ $req->user->name ?? 'Member' }}</h3>
                        @if($req->user->nid_number)
                            <span class="text-xs font-mono bg-slate-100 px-2 py-0.5 rounded">NID: {{ $req->user->nid_number }}</span>
                        @endif
                        @if($req->user->nid_image_path)
                            <a href="{{ route('media.show', $req->user->nid_image_path) }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline">NID Photo ↗</a>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Phone: <span class="font-bold text-slate-800">{{ $req->user->phone ?? 'N/A' }}</span>
                        &bull; Package: <span class="font-bold text-indigo-700">{{ $req->package->name ?? 'N/A' }}</span>
                        &bull; Amount: <span class="font-extrabold text-emerald-700">৳{{ number_format($req->amount, 2) }}</span>
                        &bull; {{ $req->created_at->format('d M Y h:i A') }}
                    </p>
                </div>

                <!-- Personal Contact Actions -->
                <div class="flex flex-wrap items-center gap-2">
                    @if($digits)
                        <a href="tel:+{{ $digits }}" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold">
                            📞 Call Member
                        </a>
                        <a href="https://wa.me/{{ $digits }}?text={{ urlencode('Hello ' . ($req->user->name ?? '') . ', regarding your ' . ($req->package->name ?? '') . ' request for ৳' . number_format($req->amount)) }}"
                           target="_blank" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                            WhatsApp Member
                        </a>
                    @endif
                    @if($req->status === 'approved' && $req->receipt_number)
                        <a href="{{ route('receipt.show', $req) }}" target="_blank"
                           class="px-3.5 py-2 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white text-xs font-bold">
                            📄 View Formal Receipt ({{ $req->receipt_number }})
                        </a>
                    @endif
                </div>
            </div>

            @if($req->member_note)
                <div class="p-3 rounded-xl bg-slate-50 text-xs text-slate-700">
                    <span class="font-bold">Member Note:</span> {{ $req->member_note }}
                </div>
            @endif

            <!-- Step 1: Admin Provide Bank / Mobile Banking Info -->
            <form action="{{ route('admin.requests.payment-info', $req) }}" method="POST"
                  class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 space-y-3">
                @csrf
                <div class="flex items-center justify-between">
                    <label class="text-xs font-extrabold text-amber-900 uppercase">
                        1. Send Bank / Mobile Banking Details to Member
                    </label>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-6">
                        <textarea name="payment_instructions" rows="2" required
                                  placeholder="e.g. bKash Personal: 017XXXXXXXX | Nagad: 018XXXXXXXX | Bank: Dutch-Bangla Bank, A/C: 123456789"
                                  class="w-full px-3 py-2 rounded-xl border border-amber-300 bg-white text-xs">{{ $req->payment_instructions }}</textarea>
                    </div>
                    <div class="lg:col-span-3">
                        <input name="admin_note" type="text" value="{{ $req->admin_note }}" placeholder="Optional note to member"
                               class="w-full px-3 py-2 rounded-xl border border-amber-300 bg-white text-xs">
                    </div>
                    <div class="lg:col-span-3">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs">
                            Send Payment Details
                        </button>
                    </div>
                </div>
            </form>

            <!-- Step 2: Member Submitted Payment Proof -->
            @if($req->payment_method)
                <div class="p-4 rounded-xl bg-indigo-50 border border-indigo-200 space-y-1.5 text-xs">
                    <p class="font-extrabold text-indigo-900 uppercase">2. Member Payment Confirmation Submitted</p>
                    <div class="flex flex-wrap gap-x-6 gap-y-1 text-slate-800">
                        <span><strong>Method:</strong> {{ $req->payment_method }}</span>
                        @if($req->member_payment_number)
                            <span><strong>Account / Mobile No:</strong> {{ $req->member_payment_number }}</span>
                        @endif
                        @if($req->member_transaction_id)
                            <span><strong>Trx ID:</strong> {{ $req->member_transaction_id }}</span>
                        @endif
                        @if($req->payment_submitted_at)
                            <span><strong>Submitted:</strong> {{ $req->payment_submitted_at->format('d M Y, h:i A') }}</span>
                        @endif
                    </div>
                    @if($req->member_payment_proof_path)
                        <div class="pt-1">
                            <a href="{{ route('media.show', $req->member_payment_proof_path) }}" target="_blank"
                               class="inline-block px-3 py-1.5 rounded-lg bg-indigo-600 text-white font-bold">
                                View Member Payment Screenshot / Proof ↗
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Step 3: Admin Confirm Payment Received & Issue Formal Receipt -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <form action="{{ route('admin.requests.approve', $req) }}" method="POST" enctype="multipart/form-data"
                      class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end bg-emerald-50/60 p-4 rounded-xl border border-emerald-200">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Optional Signed Receipt File (Image/PDF)</label>
                        <input name="payment_receipt" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="w-full text-xs text-slate-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Verification / Receipt Note</label>
                        <input name="admin_note" type="text" value="{{ $req->admin_note }}" placeholder="Payment received & verified"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
                    </div>
                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">
                        ✓ Confirm Payment &amp; Issue Formal Receipt
                    </button>
                </form>

                <form action="{{ route('admin.requests.reject', $req) }}" method="POST" class="lg:col-span-3 flex items-end">
                    @csrf
                    @method('PATCH')
                    <button type="submit" onclick="return confirm('Reject this request?')"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs">
                        Reject Request
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No package requests yet.
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $requests->links() }}
</div>
@endsection
