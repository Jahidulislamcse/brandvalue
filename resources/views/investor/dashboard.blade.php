@extends('layouts.member')

@section('title', 'Member Portal')
@section('heading', 'ইনভেস্টর ড্যাশবোর্ড')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
@endphp

<div id="overview" class="space-y-6 sm:space-y-8 scroll-mt-24">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-navy-950 via-navy-900 to-indigo-950 text-white rounded-3xl p-6 sm:p-8 shadow-xl border border-white/10">
        <div class="absolute -right-12 -top-12 w-56 h-56 rounded-full bg-gold-500/15 blur-3xl pointer-events-none"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold border border-emerald-400/30">
                        ✓ Phone Verified
                    </span>
                    @if($user->nid_number)
                        <span class="px-3 py-1 rounded-full bg-white/10 text-gold-400 text-xs font-bold">
                            NID: {{ $user->nid_number }}
                        </span>
                    @endif
                    @if($user->nid_image_path)
                        <a href="{{ route('media.show', $user->nid_image_path) }}" target="_blank"
                           class="px-3 py-1 rounded-full bg-sky-500/20 text-sky-300 text-xs font-bold border border-sky-400/30 hover:bg-sky-500/30 transition-colors">
                            NID Photo ↗
                        </a>
                    @endif
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold mt-2.5">স্বাগতম, {{ $user->name }}</h2>
                <p class="text-sm text-slate-300 mt-0.5">ভেরিফাইড মোবাইল: {{ $user->phone }}</p>
            </div>

            <div class="flex flex-wrap gap-2.5 shrink-0">
                <a href="#new-request" onclick="navigateMemberSection('new-request')"
                   class="px-5 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 text-xs sm:text-sm font-extrabold shadow transition-colors">
                    + নতুন প্যাকেজ রিকোয়েস্ট
                </a>
                <form action="{{ route('investor.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-extrabold shadow shadow-rose-600/30 transition-colors">
                        লগ আউট (Logout)
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Interactive Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <button type="button" onclick="navigateMemberSection('my-requests', 'all')"
                class="text-left bg-white hover:border-navy-900/40 rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            <p class="text-xs font-semibold text-slate-500">মোট রিকোয়েস্ট</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-1">{{ $stats['total_requests'] }}</p>
            <p class="text-[11px] text-slate-400 font-semibold mt-1">সবগুলো দেখুন &rarr;</p>
        </button>

        <button type="button" onclick="navigateMemberSection('my-requests', 'awaiting_payment')"
                class="text-left bg-amber-50/70 hover:border-amber-400 rounded-2xl border border-amber-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            <p class="text-xs font-semibold text-amber-800">পেমেন্ট অপেক্ষমান</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 mt-1">{{ $stats['awaiting_payment'] }}</p>
            <p class="text-[11px] text-amber-700 font-semibold mt-1">পেমেন্ট তথ্য দেখুন &rarr;</p>
        </button>

        <button type="button" onclick="navigateMemberSection('my-requests', 'approved')"
                class="text-left bg-emerald-50/70 hover:border-emerald-400 rounded-2xl border border-emerald-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
            <p class="text-xs font-semibold text-emerald-800">অনুমোদিত প্যাকেজ</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 mt-1">{{ $stats['approved_count'] }}</p>
            <p class="text-[11px] text-emerald-700 font-semibold mt-1">রসিদ দেখুন &rarr;</p>
        </button>

        <div class="bg-indigo-50/70 rounded-2xl border border-indigo-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-indigo-800">মোট অনুমোদিত বিনিয়োগ</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-indigo-900 mt-1">{{ $currency }}{{ number_format($stats['approved_amount']) }}</p>
            <p class="text-[11px] text-indigo-600 font-semibold mt-1">ভেরিফাইড মূলধন</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 sm:gap-8">
        <!-- Left: Request a Package with Live ROI Preview -->
        <div id="new-request" class="xl:col-span-5 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-7 h-fit scroll-mt-24">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">নতুন বিনিয়োগ</span>
            <h3 class="text-xl font-extrabold text-navy-900 mt-1">প্যাকেজ রিকোয়েস্ট পাঠান</h3>
            <p class="text-xs text-slate-500 mt-1">পছন্দের প্যাকেজ ও অ্যামাউন্ট লিখে রিকোয়েস্ট পাঠান। অ্যাডমিন আপনাকে ব্যাংক/মোবাইল ব্যাংকিং তথ্য দেবেন।</p>

            <form action="{{ route('investor.request-package') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="investment_package_id" class="block text-sm font-semibold text-slate-700 mb-1.5">প্যাকেজ নির্বাচন করুন *</label>
                    <select id="investment_package_id" name="investment_package_id" required onchange="updatePortalRoiPreview()"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:border-navy-900 outline-none bg-white">
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}"
                                    data-min-roi="{{ (float) $pkg->min_roi }}"
                                    data-max-roi="{{ (float) $pkg->max_roi }}"
                                    data-min-amt="{{ (float) $pkg->min_amount }}"
                                    {{ (string) $selectedPackageId === (string) $pkg->id ? 'selected' : '' }}>
                                {{ $pkg->name }} — {{ $pkg->range_label }} ({{ $pkg->roi_label }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-sm font-semibold text-slate-700 mb-1.5">বিনিয়োগের পরিমাণ ({{ $currency }}) *</label>
                    <input id="amount" name="amount" type="number" min="1000" step="500" required value="{{ old('amount', 50000) }}" oninput="updatePortalRoiPreview()"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-extrabold text-navy-900 focus:border-navy-900 outline-none">
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        @foreach([10000 => '৳১০K', 25000 => '৳২৫K', 50000 => '৳৫০K', 100000 => '৳১L', 200000 => '৳২L'] as $qVal => $qLabel)
                            <button type="button" onclick="setPortalAmount({{ $qVal }})"
                                    class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-navy-900 hover:text-white text-[11px] font-bold text-slate-700 transition-colors">
                                {{ $qLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Live ROI Preview -->
                <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-emerald-200 space-y-1">
                    <p class="text-xs font-bold text-emerald-800">সম্ভাব্য মাসিক লাভ (Estimated Monthly ROI):</p>
                    <p id="portal-roi-preview" class="text-lg font-extrabold text-emerald-950">—</p>
                    <p id="portal-yearly-preview" class="text-xs font-semibold text-emerald-700">—</p>
                </div>

                <div>
                    <label for="member_note" class="block text-sm font-semibold text-slate-700 mb-1.5">আপনার মন্তব্য / যোগাযোগের সময় (ঐচ্ছিক)</label>
                    <textarea id="member_note" name="member_note" rows="3"
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                              placeholder="যেমন: বিকাল ৫টার পর কল দিলে ভালো হয়...">{{ old('member_note') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-extrabold text-sm shadow transition-colors">
                    অ্যাডমিনের কাছে রিকোয়েস্ট পাঠান
                </button>
            </form>
        </div>

        <!-- Right: My Package Requests with Interactive Filter & Step Tracker -->
        <div id="my-requests" class="xl:col-span-7 space-y-4 scroll-mt-24">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h3 class="text-xl font-extrabold text-navy-900">আমার প্যাকেজ রিকোয়েস্টসমূহ</h3>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['all' => 'সবগুলো', 'pending' => 'অপেক্ষমান', 'awaiting_payment' => 'পেমেন্ট করুন', 'payment_submitted' => 'যাচাই চলছে', 'approved' => 'অনুমোদিত'] as $fKey => $fLabel)
                        <button type="button" data-filter="{{ $fKey }}" onclick="filterRequests('{{ $fKey }}')"
                                class="filter-tab px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $fKey === 'all' ? 'bg-navy-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                            {{ $fLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            @forelse($requests as $req)
                @php
                    $statusColors = [
                        'pending' => 'bg-slate-100 text-slate-700',
                        'contacted' => 'bg-sky-100 text-sky-800',
                        'awaiting_payment' => 'bg-amber-100 text-amber-800 ring-1 ring-amber-300',
                        'payment_submitted' => 'bg-indigo-100 text-indigo-800',
                        'approved' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-300',
                        'rejected' => 'bg-rose-100 text-rose-800',
                    ];
                    $statusLabels = [
                        'pending' => 'অপেক্ষমান (Pending)',
                        'contacted' => 'যোগাযোগ হয়েছে (Contacted)',
                        'awaiting_payment' => 'পেমেন্ট তথ্য দেওয়া হয়েছে',
                        'payment_submitted' => 'পেমেন্ট তথ্য জমা হয়েছে',
                        'approved' => 'অনুমোদিত (Approved)',
                        'rejected' => 'বাতিল (Rejected)',
                    ];
                    $stepIndex = match($req->status) {
                        'pending' => 1,
                        'contacted', 'awaiting_payment' => 2,
                        'payment_submitted' => 3,
                        'approved' => 4,
                        default => 0,
                    };
                @endphp
                <div data-req-status="{{ $req->status }}" class="req-card bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow p-5 sm:p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <h4 class="font-extrabold text-navy-900 text-lg">{{ $req->package->name ?? 'Package' }}</h4>
                            <p class="text-xs text-slate-500">{{ $req->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $statusColors[$req->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $statusLabels[$req->status] ?? $req->status }}
                        </span>
                    </div>

                    <!-- Step Progress Bar -->
                    @if($stepIndex > 0)
                        <div class="grid grid-cols-4 gap-1.5 text-[10px] sm:text-[11px] font-bold text-center">
                            @foreach([1 => 'রিকোয়েস্ট', 2 => 'পেমেন্ট তথ্য', 3 => 'প্রমাণ জমা', 4 => 'রসিদ ও অনুমোদন'] as $sNum => $sLabel)
                                <div class="space-y-1">
                                    <div class="h-1.5 rounded-full {{ $stepIndex >= $sNum ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                                    <span class="block {{ $stepIndex >= $sNum ? 'text-emerald-700' : 'text-slate-400' }}">{{ $sLabel }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="flex items-center justify-between bg-slate-50 rounded-2xl p-3.5 text-sm">
                        <span class="text-slate-600 font-medium">বিনিয়োগ অ্যামাউন্ট:</span>
                        <span class="font-extrabold text-navy-900 text-base">{{ $currency }}{{ number_format($req->amount, 2) }}</span>
                    </div>

                    @if($req->member_note)
                        <p class="text-xs text-slate-600"><span class="font-bold">আপনার নোট:</span> {{ $req->member_note }}</p>
                    @endif

                    @php
                        $sentOptions = collect($req->sent_payment_option_ids ?? [])
                            ->map(fn ($id) => ($paymentOptionsMap ?? collect())->get($id))
                            ->filter()
                            ->values();
                        $defaultMethod = $req->payment_method ?: ($sentOptions->first()->name ?? 'bKash');
                    @endphp

                    <!-- Admin Provided Bank / Mobile Banking Details (Selectable Cards if options were sent) -->
                    @if($sentOptions->isNotEmpty())
                        <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-extrabold text-amber-950 uppercase tracking-wide">
                                    🏦 ১. যে মাধ্যমে পেমেন্ট করবেন তা নির্বাচন করুন ও তথ্য কপি করুন
                                </p>
                                <span class="text-[11px] font-semibold text-amber-800">{{ $sentOptions->count() }} টি অপশন</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($sentOptions as $oIdx => $opt)
                                    @php
                                        $isSelected = $defaultMethod === $opt->name || ($oIdx === 0 && !$req->payment_method);
                                        $optBadge = [
                                            'bkash' => 'bg-pink-600 text-white',
                                            'nagad' => 'bg-orange-600 text-white',
                                            'rocket' => 'bg-purple-600 text-white',
                                            'bank' => 'bg-sky-700 text-white',
                                            'cash' => 'bg-emerald-700 text-white',
                                            'other' => 'bg-slate-700 text-white',
                                        ][$opt->type] ?? 'bg-slate-700 text-white';
                                    @endphp
                                    <div data-pay-opt-card="{{ $req->id }}"
                                         data-opt-name="{{ $opt->name }}"
                                         onclick="selectPaymentOption({{ $req->id }}, @js($opt->name), this)"
                                         class="pay-opt-card-{{ $req->id }} cursor-pointer rounded-2xl p-3.5 bg-white border-2 transition-all space-y-2 {{ $isSelected ? 'border-emerald-500 ring-2 ring-emerald-200 shadow-md' : 'border-slate-200 hover:border-amber-400' }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold uppercase {{ $optBadge }}">
                                                {{ $opt->type }}
                                            </span>
                                            <span class="pay-opt-check text-[11px] font-extrabold text-emerald-700 {{ $isSelected ? '' : 'hidden' }}">
                                                ✓ নির্বাচিত
                                            </span>
                                        </div>
                                        <p class="text-sm font-extrabold text-navy-900">{{ $opt->name }}</p>
                                        <div id="opt-details-{{ $req->id }}-{{ $opt->id }}" class="text-xs font-semibold text-slate-700 whitespace-pre-line leading-relaxed bg-slate-50 rounded-xl p-2.5 border border-slate-100">{{ $opt->details }}</div>
                                        <button type="button" onclick="event.stopPropagation(); copyPaymentInfo('opt-details-{{ $req->id }}-{{ $opt->id }}', this)"
                                                class="w-full py-1.5 rounded-lg bg-slate-100 hover:bg-navy-900 hover:text-white text-slate-800 text-[11px] font-bold transition-colors">
                                            তথ্য কপি করুন (Copy Details)
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif($req->payment_instructions)
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-extrabold text-amber-900 uppercase tracking-wide">
                                    🏦 পেমেন্টের জন্য ব্যাংক / মোবাইল ব্যাংকিং তথ্য
                                </p>
                                <button type="button" onclick="copyPaymentInfo('pi-{{ $req->id }}', this)"
                                        class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-amber-900 text-[11px] font-bold hover:bg-amber-100 transition-colors shrink-0">
                                    কপি করুন
                                </button>
                            </div>
                            <div id="pi-{{ $req->id }}" class="text-sm font-semibold text-slate-800 whitespace-pre-line leading-relaxed">{{ $req->payment_instructions }}</div>
                        </div>
                    @endif

                    <!-- Member Submitted Payment Summary -->
                    @if($req->payment_method)
                        <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 space-y-1 text-xs">
                            <p class="font-extrabold text-indigo-900">✓ আপনার জমাকৃত পেমেন্ট তথ্য:</p>
                            <p><span class="font-semibold">মাধ্যম:</span> {{ $req->payment_method }}</p>
                            @if($req->member_payment_number)
                                <p><span class="font-semibold">নম্বর / অ্যাকাউন্ট:</span> {{ $req->member_payment_number }}</p>
                            @endif
                            @if($req->member_transaction_id)
                                <p><span class="font-semibold">Transaction ID:</span> {{ $req->member_transaction_id }}</p>
                            @endif
                            @if($req->member_payment_proof_path)
                                <a href="{{ route('media.show', $req->member_payment_proof_path) }}" target="_blank" class="inline-block mt-1 font-bold text-indigo-700 underline">
                                    আপলোড করা স্ক্রিনশট/রসিদ দেখুন ↗
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Easy Receipt-Only Confirmation Form -->
                    @if(in_array($req->status, ['awaiting_payment', 'contacted', 'payment_submitted']))
                        <div class="border-t border-slate-100 pt-3">
                            <button type="button" onclick="document.getElementById('pay-form-{{ $req->id }}').classList.toggle('hidden')"
                                    class="w-full py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-xs sm:text-sm transition-colors">
                                {{ $req->status === 'payment_submitted' ? 'পেমেন্ট রসিদ আপডেট করুন (Update Receipt)' : '✓ ২. পেমেন্ট রসিদ / স্ক্রিনশট আপলোড করুন' }}
                            </button>

                            <form id="pay-form-{{ $req->id }}" action="{{ route('investor.confirm-payment', $req) }}" method="POST" enctype="multipart/form-data"
                                  class="{{ $req->status === 'awaiting_payment' ? '' : 'hidden' }} mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                @csrf

                                @if($sentOptions->isNotEmpty())
                                    <input type="hidden" id="selected-method-{{ $req->id }}" name="payment_method" value="{{ $defaultMethod }}">
                                    <div class="flex items-center justify-between text-xs bg-white px-3 py-2 rounded-xl border border-slate-200">
                                        <span class="text-slate-500 font-semibold">নির্বাচিত পেমেন্ট মাধ্যম:</span>
                                        <span id="selected-method-label-{{ $req->id }}" class="font-extrabold text-emerald-700">{{ $defaultMethod }}</span>
                                    </div>
                                @else
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 mb-1">পেমেন্ট মাধ্যম *</label>
                                        <select name="payment_method" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold bg-white">
                                            <option value="bKash" {{ $req->payment_method === 'bKash' ? 'selected' : '' }}>bKash (বিকাশ)</option>
                                            <option value="Nagad" {{ $req->payment_method === 'Nagad' ? 'selected' : '' }}>Nagad (নগদ)</option>
                                            <option value="Rocket" {{ $req->payment_method === 'Rocket' ? 'selected' : '' }}>Rocket (রকেট)</option>
                                            <option value="Bank Transfer" {{ $req->payment_method === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer (ব্যাংক)</option>
                                            <option value="Cash" {{ $req->payment_method === 'Cash' ? 'selected' : '' }}>Cash / Office</option>
                                        </select>
                                    </div>
                                @endif

                                <!-- Primary Receipt Upload -->
                                <div class="p-3.5 rounded-xl bg-white border-2 border-dashed border-emerald-300 space-y-1.5">
                                    <label class="block text-xs font-extrabold text-navy-900">
                                        পেমেন্ট রসিদ বা স্ক্রিনশট আপলোড করুন (Image / PDF) *
                                    </label>
                                    <input name="member_payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                           {{ $sentOptions->isNotEmpty() && !$req->member_payment_proof_path ? 'required' : '' }}
                                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-emerald-600 file:text-white cursor-pointer">
                                    <p class="text-[11px] text-slate-500">শুধু রসিদ/স্ক্রিনশট দিলেই হবে — আর কিছু লেখা বাধ্যতামূলক নয়।</p>
                                </div>

                                <!-- Optional TrxID / Number -->
                                <details class="text-xs">
                                    <summary class="cursor-pointer font-semibold text-slate-600 hover:text-navy-900 select-none">
                                        ঐচ্ছিক: TrxID বা অ্যাকাউন্ট নম্বর যোগ করতে চাইলে ক্লিক করুন
                                    </summary>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-2.5">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">মোবাইল ব্যাংকিং / অ্যাকাউন্ট নম্বর</label>
                                            <input name="member_payment_number" type="text" value="{{ $req->member_payment_number }}"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white" placeholder="ঐচ্ছিক">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Transaction ID / Reference</label>
                                            <input name="member_transaction_id" type="text" value="{{ $req->member_transaction_id }}"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs bg-white" placeholder="ঐচ্ছিক">
                                        </div>
                                    </div>
                                </details>

                                <button type="submit" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm shadow transition-colors">
                                    ✓ পেমেন্ট রসিদ জমা দিন
                                </button>
                            </form>
                        </div>
                    @endif

                    @if($req->admin_note)
                        <p class="text-xs text-indigo-800 bg-indigo-50 p-3 rounded-xl"><span class="font-bold">অ্যাডমিন নোট:</span> {{ $req->admin_note }}</p>
                    @endif

                    @if($req->status === 'approved')
                        <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-emerald-700">✓ পেমেন্ট অনুমোদিত ({{ $req->receipt_number }})</span>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('receipt.show', $req) }}" target="_blank"
                                   class="px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-bold shadow">
                                    📄 অফিসিয়াল রসিদ দেখুন / প্রিন্ট
                                </a>
                                @if($req->payment_receipt_path)
                                    <a href="{{ route('media.show', $req->payment_receipt_path) }}" target="_blank"
                                       class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                                        সংযুক্ত রসিদ ↗
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    আপনি এখনো কোনো প্যাকেজ রিকোয়েস্ট পাঠাননি।
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const portalCurrency = @json($currency);

    function setPortalAmount(val) {
        const input = document.getElementById('amount');
        if (input) {
            input.value = val;
            updatePortalRoiPreview();
        }
    }

    function updatePortalRoiPreview() {
        const select = document.getElementById('investment_package_id');
        const amount = parseFloat(document.getElementById('amount')?.value || 0);
        const out = document.getElementById('portal-roi-preview');
        const yearlyOut = document.getElementById('portal-yearly-preview');
        if (!select || !out || amount <= 0) return;

        const opt = select.options[select.selectedIndex];
        const minRoi = parseFloat(opt?.dataset.minRoi || 0);
        const maxRoi = parseFloat(opt?.dataset.maxRoi || 0);

        const minMonthly = Math.round((amount * minRoi) / 100);
        const maxMonthly = Math.round((amount * maxRoi) / 100);

        out.textContent = `${portalCurrency}${minMonthly.toLocaleString('en-IN')} – ${portalCurrency}${maxMonthly.toLocaleString('en-IN')} / মাস (${minRoi}% - ${maxRoi}%)`;
        if (yearlyOut) {
            yearlyOut.textContent = `বাৎসরিক সম্ভাব্য লাভ: ${portalCurrency}${(minMonthly * 12).toLocaleString('en-IN')} – ${portalCurrency}${(maxMonthly * 12).toLocaleString('en-IN')}`;
        }
    }

    function filterRequests(status) {
        document.querySelectorAll('.filter-tab').forEach(btn => {
            const active = btn.dataset.filter === status;
            btn.classList.toggle('bg-navy-900', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-slate-600', !active);
        });

        let visibleCount = 0;
        document.querySelectorAll('.req-card').forEach(card => {
            const match = status === 'all' || card.dataset.reqStatus === status;
            card.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
    }

    function selectPaymentOption(reqId, optName, clickedEl) {
        document.querySelectorAll(`.pay-opt-card-${reqId}`).forEach(card => {
            card.classList.remove('border-emerald-500', 'ring-2', 'ring-emerald-200', 'shadow-md');
            card.classList.add('border-slate-200');
            card.querySelector('.pay-opt-check')?.classList.add('hidden');
        });
        if (clickedEl) {
            clickedEl.classList.add('border-emerald-500', 'ring-2', 'ring-emerald-200', 'shadow-md');
            clickedEl.classList.remove('border-slate-200');
            clickedEl.querySelector('.pay-opt-check')?.classList.remove('hidden');
        }
        const hiddenInput = document.getElementById(`selected-method-${reqId}`);
        const labelEl = document.getElementById(`selected-method-label-${reqId}`);
        if (hiddenInput) hiddenInput.value = optName;
        if (labelEl) labelEl.textContent = optName;

        const formEl = document.getElementById(`pay-form-${reqId}`);
        if (formEl && formEl.classList.contains('hidden')) {
            formEl.classList.remove('hidden');
        }
    }

    function copyPaymentInfo(elementId, btn) {
        const text = document.getElementById(elementId)?.innerText || '';
        if (!text || !navigator.clipboard) return;
        navigator.clipboard.writeText(text).then(() => {
            const old = btn.textContent;
            btn.textContent = '✓ কপি হয়েছে';
            setTimeout(() => btn.textContent = old, 2000);
        });
    }

    updatePortalRoiPreview();
</script>
@endpush
