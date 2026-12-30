@extends('layouts.admin')

@section('title', 'Package Requests')
@section('heading', 'Investor Package Requests')

@section('content')
<!-- Interactive Filter & Search Toolbar -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <div class="flex flex-wrap gap-1.5">
        @foreach([
            'all' => 'All',
            'pending' => 'New Requests',
            'awaiting_payment' => 'Waiting Payment',
            'payment_submitted' => 'Check Proof',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ] as $fKey => $fLabel)
            <button type="button" data-admin-filter="{{ $fKey }}" onclick="filterAdminRequests('{{ $fKey }}')"
                    class="admin-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $fKey === 'all' ? 'bg-[#0b1d3a] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ $fLabel }}
            </button>
        @endforeach
    </div>

    <div class="flex flex-wrap items-center gap-2">
        @if($pendingCount > 0)
            <span class="text-xs font-extrabold text-amber-800 bg-amber-100 border border-amber-300 px-3 py-1.5 rounded-xl whitespace-nowrap">
                {{ $pendingCount }} Need Action
            </span>
        @endif
        <input id="admin-req-search" type="search" oninput="applyAdminReqFilters()"
               placeholder="Search name, phone, NID, TrxID..."
               class="w-full sm:w-56 px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:border-[#0b1d3a] outline-none">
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
                'awaiting_payment' => 'bg-amber-100 text-amber-900 ring-1 ring-amber-300',
                'payment_submitted' => 'bg-indigo-100 text-indigo-800 ring-1 ring-indigo-300',
                'approved' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-300',
                'rejected' => 'bg-rose-100 text-rose-800',
            ][$req->status] ?? 'bg-slate-100 text-slate-700';

            $statusLabel = [
                'pending' => 'New Request',
                'contacted' => 'Contacted',
                'awaiting_payment' => 'Waiting Payment',
                'payment_submitted' => 'Check Proof',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
            ][$req->status] ?? str_replace('_', ' ', $req->status);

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

            $typeBadgeMap = [
                'bkash' => 'bg-pink-600 text-white',
                'nagad' => 'bg-orange-600 text-white',
                'rocket' => 'bg-purple-600 text-white',
                'bank' => 'bg-sky-700 text-white',
                'cash' => 'bg-emerald-700 text-white',
                'other' => 'bg-slate-700 text-white',
            ];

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
             class="admin-req-card bg-white rounded-2xl border {{ $req->status === 'payment_submitted' ? 'border-indigo-300 ring-1 ring-indigo-100' : ($req->status === 'pending' ? 'border-amber-300' : 'border-slate-200') }} shadow-sm overflow-hidden transition-all">

            <!-- Compact List Row Header (Click to Expand) -->
            <div onclick="toggleAdminRequest({{ $req->id }})"
                 class="px-5 py-4 flex flex-wrap lg:flex-nowrap items-center justify-between gap-3 cursor-pointer hover:bg-slate-50 transition-colors">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase {{ $statusBadge }}">{{ $statusLabel }}</span>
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

                <div class="flex items-center gap-2 shrink-0">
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

            <!-- Clean, Status-Driven Expandable Body -->
            <div id="admin-req-body-{{ $req->id }}" class="admin-req-body hidden px-5 pb-5 pt-4 border-t border-slate-100 space-y-4 bg-white">
                <!-- Progress Bar -->
                @if($stepNum > 0)
                    <div class="grid grid-cols-4 gap-2 text-[11px] font-bold text-center">
                        @foreach([1 => '1. Requested', 2 => '2. Payment Sent', 3 => '3. Proof Submitted', 4 => '4. Approved'] as $n => $lbl)
                            <div class="space-y-1">
                                <div class="h-1.5 rounded-full {{ $stepNum >= $n ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                                <span class="block {{ $stepNum >= $n ? 'text-emerald-700' : 'text-slate-400' }}">{{ $lbl }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Member Info Strip -->
                <div class="flex flex-wrap items-center justify-between gap-2 bg-slate-50 rounded-xl px-4 py-2.5 text-xs border border-slate-100">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-slate-700">
                        <span><strong>Package:</strong> {{ $req->package->name ?? 'N/A' }}</span>
                        <span><strong>Amount:</strong> ৳{{ number_format($req->amount, 2) }}</span>
                        <span><strong>Term:</strong> {{ $req->duration_months ?: 6 }} Months (Min. 6)</span>
                        @if($req->member_note)
                            <span><strong>Note:</strong> {{ $req->member_note }}</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @if($req->user->nid_image_path)
                            <button type="button" onclick="openImageModal('{{ route('media.show', $req->user->nid_image_path) }}', 'NID — {{ addslashes($req->user->name ?? '') }}')"
                                    class="px-3 py-1 rounded-lg bg-white border border-indigo-200 text-indigo-700 font-bold hover:bg-indigo-50">
                                NID Photo
                            </button>
                        @endif
                        @if($req->member_payment_proof_path)
                            <button type="button" onclick="openImageModal('{{ route('media.show', $req->member_payment_proof_path) }}', 'Payment Proof — {{ addslashes($req->user->name ?? '') }}')"
                                    class="px-3 py-1 rounded-lg bg-white border border-emerald-200 text-emerald-700 font-bold hover:bg-emerald-50">
                                Payment Proof
                            </button>
                        @endif
                    </div>
                </div>

                {{-- ================= STATUS: APPROVED ================= --}}
                @if($req->status === 'approved')
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 text-xs">
                            <p class="text-sm font-extrabold text-emerald-900">✓ Completed — Payment Approved &amp; Official Receipt Issued</p>
                            <div class="flex flex-wrap gap-x-5 gap-y-1 text-emerald-900/80">
                                @if($req->receipt_number)
                                    <span><strong>Receipt:</strong> <span class="font-mono">{{ $req->receipt_number }}</span></span>
                                @endif
                                @if($req->payment_method)
                                    <span><strong>Method:</strong> {{ $req->payment_method }}</span>
                                @endif
                                @if($req->member_transaction_id)
                                    <span><strong>TrxID:</strong> {{ $req->member_transaction_id }}</span>
                                @endif
                                @if($req->approved_at)
                                    <span><strong>Approved:</strong> {{ $req->approved_at->format('d M Y, h:i A') }}</span>
                                @endif
                            </div>
                            @if($req->admin_note)
                                <p class="text-slate-600 pt-0.5"><strong>Admin Note:</strong> {{ $req->admin_note }}</p>
                            @endif
                        </div>

                        @if($req->receipt_number)
                            <a href="{{ route('receipt.show', $req) }}" target="_blank"
                               class="shrink-0 px-5 py-2.5 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white text-xs font-extrabold shadow text-center">
                                📄 View / Print Receipt
                            </a>
                        @endif
                    </div>

                    <details class="text-xs">
                        <summary class="cursor-pointer font-semibold text-slate-500 hover:text-slate-800 select-none">
                            Need to update signed receipt or note?
                        </summary>
                        <form action="{{ route('admin.requests.approve', $req) }}" method="POST" enctype="multipart/form-data"
                              class="mt-2.5 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Replace Signed Receipt (optional)</label>
                                <input name="payment_receipt" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs text-slate-600">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Admin Note</label>
                                <input name="admin_note" type="text" value="{{ $req->admin_note }}" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white">
                            </div>
                            <button type="submit" class="py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">
                                Save Update
                            </button>
                        </form>
                    </details>

                {{-- ================= STATUS: PAYMENT SUBMITTED (CHECK PROOF) ================= --}}
                @elseif($req->status === 'payment_submitted')
                    <div class="rounded-2xl bg-indigo-50 border-2 border-indigo-200 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-extrabold text-indigo-950 uppercase">Next Action: Verify Member Payment Proof</p>
                            @if($req->member_payment_proof_path)
                                <div class="flex gap-2">
                                    <button type="button" onclick="openImageModal('{{ route('media.show', $req->member_payment_proof_path) }}', 'Payment Proof — {{ addslashes($req->user->name ?? '') }}')"
                                            class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold">
                                        Preview Proof
                                    </button>
                                    <a href="{{ route('media.show', $req->member_payment_proof_path) }}" target="_blank"
                                       class="px-3 py-1.5 rounded-lg bg-white border border-indigo-300 text-indigo-700 text-xs font-bold">
                                        Open ↗
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-x-6 gap-y-1 text-xs text-slate-800 bg-white rounded-xl p-3 border border-indigo-100">
                            <span><strong>Method:</strong> {{ $req->payment_method ?? 'N/A' }}</span>
                            @if($req->member_payment_number)
                                <span><strong>Account/No:</strong> {{ $req->member_payment_number }}</span>
                            @endif
                            @if($req->member_transaction_id)
                                <span><strong>TrxID:</strong> {{ $req->member_transaction_id }}</span>
                            @endif
                            @if($req->payment_submitted_at)
                                <span><strong>Submitted:</strong> {{ $req->payment_submitted_at->format('d M Y, h:i A') }}</span>
                            @endif
                        </div>

                        <form action="{{ route('admin.requests.approve', $req) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <details class="text-xs">
                                <summary class="cursor-pointer font-semibold text-indigo-800 hover:underline select-none">
                                    Optional: Add verification note or attach signed receipt file
                                </summary>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2 bg-white p-3 rounded-xl border border-indigo-100">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Verification Note</label>
                                        <input name="admin_note" type="text" value="{{ $req->admin_note }}" placeholder="Payment verified"
                                               class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Signed Receipt File (optional)</label>
                                        <input name="payment_receipt" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" class="w-full text-xs text-slate-600">
                                    </div>
                                </div>
                            </details>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow">
                                    ✓ Confirm Payment &amp; Issue Receipt
                                </button>
                                <button type="submit" formaction="{{ route('admin.requests.reject', $req) }}" name="_method" value="PATCH"
                                        onclick="return confirm('Reject this request?')"
                                        class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs">
                                    Reject Request
                                </button>
                            </div>
                        </form>
                    </div>

                {{-- ================= STATUS: AWAITING PAYMENT ================= --}}
                @elseif($req->status === 'awaiting_payment')
                    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-extrabold text-amber-950 uppercase">Waiting for Member to Pay &amp; Upload Receipt</p>
                            <a href="{{ route('admin.payment-options.index') }}" class="text-[11px] font-bold text-indigo-700 hover:underline">Manage Payment Options</a>
                        </div>

                        @if($sentCards->isNotEmpty())
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                                @foreach($sentCards as $sc)
                                    <div class="rounded-xl border border-amber-200 bg-white p-3 space-y-0.5">
                                        <span class="inline-block px-2 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $typeBadgeMap[$sc->type] ?? 'bg-slate-700 text-white' }}">{{ $sc->type }}</span>
                                        <p class="text-xs font-extrabold text-slate-900">{{ $sc->name }}</p>
                                        <p class="text-[11px] text-slate-600 whitespace-pre-line">{{ $sc->details }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @elseif($req->payment_instructions)
                            <div class="rounded-xl border border-amber-200 bg-white p-3 text-xs text-slate-700 whitespace-pre-line">{{ $req->payment_instructions }}</div>
                        @endif

                        <details class="text-xs">
                            <summary class="cursor-pointer font-bold text-amber-900 hover:underline select-none">
                                Change or resend payment options
                            </summary>
                            <div class="mt-3 space-y-3">
                                @include('admin.partials.send-payment-methods', ['req' => $req, 'paymentOptions' => $paymentOptions, 'alreadySentIds' => $alreadySentIds, 'typeBadgeMap' => $typeBadgeMap])
                            </div>
                        </details>

                        <div class="flex justify-end pt-1">
                            <form action="{{ route('admin.requests.reject', $req) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Reject this request?')"
                                        class="px-3.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs">
                                    Reject Request
                                </button>
                            </form>
                        </div>
                    </div>

                {{-- ================= STATUS: REJECTED ================= --}}
                @elseif($req->status === 'rejected')
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 space-y-2 text-xs">
                        <p class="text-sm font-extrabold text-rose-900">✗ Request Rejected</p>
                        @if($req->admin_note)
                            <p class="text-rose-800"><strong>Note:</strong> {{ $req->admin_note }}</p>
                        @endif
                        <details>
                            <summary class="cursor-pointer font-bold text-slate-700 hover:underline select-none">Re-open by sending payment options</summary>
                            <div class="mt-3">
                                @include('admin.partials.send-payment-methods', ['req' => $req, 'paymentOptions' => $paymentOptions, 'alreadySentIds' => $alreadySentIds, 'typeBadgeMap' => $typeBadgeMap])
                            </div>
                        </details>
                    </div>

                {{-- ================= STATUS: PENDING / CONTACTED (NEXT: SEND PAYMENT OPTIONS) ================= --}}
                @else
                    <div class="rounded-2xl bg-amber-50/80 border-2 border-amber-200 p-4 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-xs font-extrabold text-amber-950 uppercase">Next Action: Choose Payment Method(s) to Send</p>
                            <a href="{{ route('admin.payment-options.index') }}" class="text-[11px] font-bold text-indigo-700 hover:underline">
                                + Manage Saved Options
                            </a>
                        </div>

                        @include('admin.partials.send-payment-methods', ['req' => $req, 'paymentOptions' => $paymentOptions, 'alreadySentIds' => $alreadySentIds, 'typeBadgeMap' => $typeBadgeMap])

                        <div class="flex justify-end pt-1">
                            <form action="{{ route('admin.requests.reject', $req) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Reject this request?')"
                                        class="px-3.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs">
                                    Reject Request
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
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
