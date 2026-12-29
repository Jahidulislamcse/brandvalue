@extends('layouts.admin')

@section('title', 'Package Requests')
@section('heading', 'Investor Package Requests & Payment Approval')

@section('content')
<div class="mb-4 text-sm text-slate-600">
    Pending requests: <span class="font-bold text-amber-600">{{ $pendingCount }}</span>
</div>

<div class="space-y-5">
    @forelse($requests as $req)
        @php
            $digits = preg_replace('/\D+/', '', $req->user->phone ?? '');
            $statusBadge = [
                'pending' => 'bg-amber-100 text-amber-800',
                'contacted' => 'bg-sky-100 text-sky-800',
                'approved' => 'bg-emerald-100 text-emerald-800',
                'rejected' => 'bg-rose-100 text-rose-800',
            ][$req->status] ?? 'bg-slate-100 text-slate-700';
        @endphp

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $statusBadge }}">{{ $req->status }}</span>
                        <h3 class="text-lg font-extrabold text-slate-900">{{ $req->user->name ?? 'Member' }}</h3>
                        <span class="text-xs font-mono bg-slate-100 px-2 py-0.5 rounded">NID: {{ $req->user->nid_number ?? 'N/A' }}</span>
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
                    @if($req->status === 'pending')
                        <form action="{{ route('admin.requests.contacted', $req) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold">
                                Mark Contacted
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if($req->member_note)
                <div class="p-3 rounded-xl bg-slate-50 text-xs text-slate-700">
                    <span class="font-bold">Member Note:</span> {{ $req->member_note }}
                </div>
            @endif

            @if($req->payment_receipt_path)
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                    <span class="text-xs font-bold text-emerald-800">Payment Receipt Uploaded: {{ $req->payment_receipt_original_name }}</span>
                    <a href="{{ route('media.show', $req->payment_receipt_path) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">
                        View / Download Receipt
                    </a>
                </div>
            @endif

            <!-- Approve with Payment Receipt Form -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 pt-2">
                <form action="{{ route('admin.requests.approve', $req) }}" method="POST" enctype="multipart/form-data"
                      class="lg:col-span-9 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end bg-emerald-50/50 p-4 rounded-xl border border-emerald-200">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Payment Receipt (Image/PDF) *</label>
                        <input name="payment_receipt" type="file" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                               class="w-full text-xs text-slate-600">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Admin Note (Optional)</label>
                        <input name="admin_note" type="text" value="{{ $req->admin_note }}" placeholder="Payment verified via bKash/Bank"
                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                    </div>
                    <button type="submit" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">
                        ✓ Approve & Upload Receipt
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
