@extends('layouts.admin')

@section('title', 'Package Requests')
@section('heading', 'Investor Package Requests, Bank/Mobile Info & Payment Receipts')

@section('content')
<!-- Interactive Filter & Search Toolbar -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex flex-wrap gap-1.5">
        @foreach([
            'all' => 'All',
            'pending' => 'Pending',
            'awaiting_payment' => 'Awaiting Payment',
            'payment_submitted' => 'Proof Submitted',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ] as $fKey => $fLabel)
            <button type="button" data-admin-filter="{{ $fKey }}" onclick="filterAdminRequests('{{ $fKey }}')"
                    class="admin-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $fKey === 'all' ? 'bg-[#0b1d3a] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ $fLabel }}
            </button>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        <span class="text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1.5 rounded-xl whitespace-nowrap">
            {{ $pendingCount }} Need Action
        </span>
        <input id="admin-req-search" type="search" oninput="applyAdminReqFilters()"
               placeholder="Search name, phone, NID, TrxID..."
               class="w-full sm:w-60 px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:border-[#0b1d3a] outline-none">
        @if($requests->count() > 1)
            <button type="button" onclick="toggleAllAdminRequests(true)" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold">Expand All</button>
            <button type="button" onclick="toggleAllAdminRequests(false)" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold">Collapse All</button>
        @endif
    </div>
</div>

<!-- Expandable Request List -->
<div class="space-y-3">
    @forelse($requests as $req)
        @php
            $digits = preg_replace('/\D+/', '', $req->user->phone ?? '');
            $statusBadge = [
                'pending' => 'bg-slate-100 text-slate-700',
                'contacted' => 'bg-sky-100 text-sky-800',
                'awaiting_payment' => 'bg-amber-100 text-amber-800 ring-1 ring-amber-300',
                'payment_submitted' => 'bg-indigo-100 text-indigo-800 ring-1 ring-indigo-300',
                'approved' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-300',
                'rejected' => 'bg-rose-100 text-rose-800',
            ][$req->status] ?? 'bg-slate-100 text-slate-700';

            $stepNum = match($req->status) {
                'pending' => 1,
                'contacted', 'awaiting_payment' => 2,
                'payment_submitted' => 3,
                'approved' => 4,
                default => 0,
            };

            $alreadySentIds = collect($req->sent_payment_option_ids ?? [])->map(fn ($id) => (int) $id)->all();
            $sentCards = collect($alreadySentIds)
                ->map(fn ($id) => ($paymentOptions ?? collect())->firstWhere('id', $id))
                ->filter()
                ->values();

            $searchBlob = strtolower(implode(' ', array_filter([
                $req->user->name ?? '',
                $req->user->phone ?? '',
                $req->user->nid_number ?? '',
                $req->package->name ?? '',
                $req->member_transaction_id ?? '',
                $req->member_payment_number ?? '',
                $req->receipt_number ?? '',
            ])));
        @endphp

        <div data-status="{{ $req->status }}" data-search="{{ $searchBlob }}"
             class="admin-req-card bg-white rounded-2xl border border-slate-200 hover:border-slate-300 shadow-sm transition-all overflow-hidden">
            <!-- Compact List Row Header (Click to Expand) -->
            <div onclick="toggleAdminRequest({{ $req->id }})"
                 class="px-5 py-4 flex flex-wrap lg:flex-nowrap items-center justify-between gap-3 cursor-pointer hover:bg-slate-50 transition-colors">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase {{ $statusBadge }}">{{ str_replace('_', ' ', $req->status) }}</span>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">{{ $req->user->name ?? 'Member' }}</h3>
                        <span class="text-xs text-slate-500 font-semibold">&bull; {{ $req->package->name ?? 'N/A' }}</span>
                        @if($req->receipt_number)
                            <span class="font-mono text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded border border-emerald-200">{{ $req->receipt_number }}</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Phone: <span class="font-bold text-slate-700">{{ $req->user->phone ?? 'N/A' }}</span>
                        @if($req->user->nid_number) &bull; NID: {{ $req->user->nid_number }} @endif
                        &bull; {{ $req->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <div class="text-right mr-1">
                        <p class="text-sm sm:text-base font-extrabold text-emerald-700">৳{{ number_format($req->amount, 2) }}</p>
                        @if($stepNum > 0)
                            <p class="text-[10px] font-bold text-slate-500">Step {{ $stepNum }}/4</p>
                        @endif
                    </div>
                    @if($digits)
                        <a href="tel:+{{ $digits }}" onclick="event.stopPropagation()" title="Call Member"
                           class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold">📞</a>
                        <a href="https://wa.me/{{ $digits }}?text={{ urlencode('Hello ' . ($req->user->name ?? '') . ', regarding your ' . ($req->package->name ?? '') . ' request for ৳' . number_format($req->amount)) }}"
                           target="_blank" onclick="event.stopPropagation()" title="WhatsApp Member"
                           class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">WA</a>
                    @endif
                    <span id="admin-chevron-{{ $req->id }}" class="admin-chevron w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center transition-transform duration-200">
                        &#9662;
                    </span>
                </div>
            </div>

            <!-- Expandable Full Details & Controls -->
            <div id="admin-req-body-{{ $req->id }}" class="admin-req-body hidden px-5 pb-6 pt-4 border-t border-slate-100 space-y-5 bg-white">
                <!-- Quick Action Links -->
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($req->user->nid_image_path)
                            <button type="button" onclick="openImageModal('{{ route('media.show', $req->user->nid_image_path) }}', 'NID — {{ addslashes($req->user->name ?? '') }}')"
                                    class="px-3 py-1.5 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200 text-xs font-bold hover:bg-indigo-100">
                                View NID Photo
                            </button>
                        @endif
                        @if($req->status === 'approved' && $req->receipt_number)
                            <a href="{{ route('receipt.show', $req) }}" target="_blank"
                               class="px-3.5 py-1.5 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white text-xs font-bold">
                                📄 Formal Receipt ({{ $req->receipt_number }})
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Step Progress Bar -->
                @if($stepNum > 0)
                    <div class="grid grid-cols-4 gap-2 text-[11px] font-bold text-center">
                        @foreach([1 => '1. Requested', 2 => '2. Payment Info Sent', 3 => '3. Proof Submitted', 4 => '4. Approved'] as $n => $lbl)
                            <div class="space-y-1">
                                <div class="h-1.5 rounded-full {{ $stepNum >= $n ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                                <span class="block {{ $stepNum >= $n ? 'text-emerald-700' : 'text-slate-400' }}">{{ $lbl }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($req->member_note)
                    <div class="p-3 rounded-xl bg-slate-50 text-xs text-slate-700">
                        <span class="font-bold">Member Note:</span> {{ $req->member_note }}
                    </div>
                @endif

                <!-- Currently Sent Payment Methods as Separate Cards -->
                @if($sentCards->isNotEmpty())
                    <div class="space-y-2">
                        <p class="text-[11px] font-bold uppercase text-slate-500">Currently Sent Payment Method Cards:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($sentCards as $sc)
                                @php
                                    $scBadge = [
                                        'bkash' => 'bg-pink-600 text-white',
                                        'nagad' => 'bg-orange-600 text-white',
                                        'rocket' => 'bg-purple-600 text-white',
                                        'bank' => 'bg-sky-700 text-white',
                                        'cash' => 'bg-emerald-700 text-white',
                                        'other' => 'bg-slate-700 text-white',
                                    ][$sc->type] ?? 'bg-slate-700 text-white';
                                @endphp
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 space-y-1">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $scBadge }}">{{ $sc->type }}</span>
                                    <p class="text-xs font-extrabold text-slate-900">{{ $sc->name }}</p>
                                    <p class="text-[11px] text-slate-600 whitespace-pre-line">{{ $sc->details }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Step 1: Multi-Select Saved Payment Methods & Manual Fallback -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="text-xs font-extrabold text-amber-900 uppercase">
                            1. Send Bank / Mobile Banking Methods as Separate Cards
                        </label>
                        <a href="{{ route('admin.payment-options.index') }}" class="text-[11px] font-bold text-indigo-700 hover:underline">
                            + Manage Saved Payment Options
                        </a>
                    </div>

                    @if(isset($paymentOptions) && $paymentOptions->isNotEmpty())
                        <form action="{{ route('admin.requests.payment-info', $req) }}" method="POST" class="space-y-2.5 pb-3 border-b border-amber-200/80">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                                @foreach($paymentOptions as $opt)
                                    @php
                                        $isChecked = in_array((int) $opt->id, $alreadySentIds, true);
                                        $optTypeBadge = [
                                            'bkash' => 'bg-pink-100 text-pink-800',
                                            'nagad' => 'bg-orange-100 text-orange-800',
                                            'rocket' => 'bg-purple-100 text-purple-800',
                                            'bank' => 'bg-sky-100 text-sky-800',
                                            'cash' => 'bg-emerald-100 text-emerald-800',
                                            'other' => 'bg-slate-200 text-slate-700',
                                        ][$opt->type] ?? 'bg-slate-200 text-slate-700';
                                    @endphp
                                    <label title="{{ $opt->details }}"
                                           class="flex items-start gap-2.5 p-2.5 rounded-xl bg-white border border-amber-300 hover:border-[#0b1d3a] cursor-pointer select-none shadow-sm transition-colors">
                                        <input type="checkbox" name="payment_option_ids[]" value="{{ $opt->id }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="mt-0.5 rounded border-slate-300 text-[#0b1d3a] focus:ring-[#0b1d3a]">
                                        <div class="min-w-0">
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $optTypeBadge }}">{{ $opt->type }}</span>
                                            <p class="text-xs font-extrabold text-slate-900 mt-0.5 truncate">{{ $opt->name }}</p>
                                            <p class="text-[10px] text-slate-500 truncate">{{ $opt->details }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="submit"
                                        class="px-4 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition-colors">
                                    ✓ Send Selected Option(s)
                                </button>
                                @if($paymentOptions->count() > 1)
                                    <button type="submit" name="send_all_options" value="1"
                                            class="px-4 py-1.5 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-amber-400 text-xs font-extrabold shadow-sm transition-colors">
                                        Send All Options ({{ $paymentOptions->count() }})
                                    </button>
                                @endif
                            </div>
                        </form>
                    @else
                        <p class="text-[11px] text-amber-800">
                            Tip: <a href="{{ route('admin.payment-options.index') }}" class="font-bold underline">Create saved Payment Options</a> to send one or multiple payment methods as separate cards.
                        </p>
                    @endif

                    <form action="{{ route('admin.requests.payment-info', $req) }}" method="POST" class="space-y-2">
                        @csrf
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[11px] font-semibold text-slate-600">Or send custom details manually:</span>
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" onclick="insertTemplate('pi-input-{{ $req->id }}', 'bKash Personal/Merchant: \nReference: {{ $req->user->phone }}')"
                                        class="px-2 py-0.5 rounded bg-white border border-amber-300 text-[11px] font-bold text-amber-900 hover:bg-amber-100">+ bKash Template</button>
                                <button type="button" onclick="insertTemplate('pi-input-{{ $req->id }}', 'Nagad Personal/Merchant: \nReference: {{ $req->user->phone }}')"
                                        class="px-2 py-0.5 rounded bg-white border border-amber-300 text-[11px] font-bold text-amber-900 hover:bg-amber-100">+ Nagad Template</button>
                                <button type="button" onclick="insertTemplate('pi-input-{{ $req->id }}', 'Bank Name: \nBranch: \nAccount Name: \nAccount Number: ')"
                                        class="px-2 py-0.5 rounded bg-white border border-amber-300 text-[11px] font-bold text-amber-900 hover:bg-amber-100">+ Bank Template</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
                            <div class="lg:col-span-6">
                                <textarea id="pi-input-{{ $req->id }}" name="payment_instructions" rows="2" required
                                          placeholder="Enter your Bank / bKash / Nagad / Rocket account details..."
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
                </div>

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
                            <div class="pt-1 flex flex-wrap gap-2">
                                <button type="button" onclick="openImageModal('{{ route('media.show', $req->member_payment_proof_path) }}', 'Payment Proof — {{ addslashes($req->user->name ?? '') }}')"
                                        class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold">
                                    Preview Proof
                                </button>
                                <a href="{{ route('media.show', $req->member_payment_proof_path) }}" target="_blank"
                                   class="px-3 py-1.5 rounded-lg bg-white border border-indigo-300 text-indigo-700 font-bold">
                                    Open File ↗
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

<!-- Lightbox Image Modal -->
<div id="img-lightbox" onclick="closeImageModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-4 shadow-2xl space-y-3" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <h3 id="img-lightbox-title" class="font-bold text-sm text-slate-900">Preview</h3>
            <button type="button" onclick="closeImageModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">✕</button>
        </div>
        <img id="img-lightbox-src" src="" alt="Preview" class="max-h-[70vh] mx-auto rounded-xl object-contain">
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentAdminStatus = 'all';

    function toggleAdminRequest(reqId) {
        const body = document.getElementById(`admin-req-body-${reqId}`);
        const chevron = document.getElementById(`admin-chevron-${reqId}`);
        if (!body) return;
        const isHidden = body.classList.toggle('hidden');
        if (chevron) chevron.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(180deg)';
    }

    function toggleAllAdminRequests(expand) {
        document.querySelectorAll('.admin-req-body').forEach(body => {
            body.classList.toggle('hidden', !expand);
        });
        document.querySelectorAll('.admin-chevron').forEach(chev => {
            chev.style.transform = expand ? 'rotate(180deg)' : 'rotate(0deg)';
        });
    }

    function filterAdminRequests(status) {
        currentAdminStatus = status;
        document.querySelectorAll('.admin-filter-btn').forEach(btn => {
            const active = btn.dataset.adminFilter === status;
            btn.classList.toggle('bg-[#0b1d3a]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-slate-100', !active);
            btn.classList.toggle('text-slate-600', !active);
        });
        applyAdminReqFilters();
    }

    function applyAdminReqFilters() {
        const q = (document.getElementById('admin-req-search')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.admin-req-card').forEach(card => {
            const statusMatch = currentAdminStatus === 'all' || card.dataset.status === currentAdminStatus;
            const searchMatch = !q || (card.dataset.search || '').includes(q);
            card.classList.toggle('hidden', !(statusMatch && searchMatch));
        });
    }

    function insertTemplate(textareaId, text) {
        const el = document.getElementById(textareaId);
        if (!el) return;
        el.value = el.value.trim() ? `${el.value.trim()}\n${text}` : text;
        el.focus();
    }

    function openImageModal(src, title) {
        document.getElementById('img-lightbox-src').src = src;
        document.getElementById('img-lightbox-title').textContent = title || 'Preview';
        const modal = document.getElementById('img-lightbox');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeImageModal() {
        const modal = document.getElementById('img-lightbox');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
