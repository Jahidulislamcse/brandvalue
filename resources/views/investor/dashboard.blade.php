@extends('layouts.public')

@section('title', 'Member Portal — ' . ($settings['brand_name'] ?? 'Brand Value'))

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
@endphp
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <!-- Member Profile Header -->
    <div class="bg-gradient-to-r from-navy-950 to-navy-900 text-white rounded-3xl p-6 sm:p-8 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold border border-emerald-400/30">
                    ✓ Phone Verified
                </span>
                <span class="px-3 py-1 rounded-full bg-white/10 text-gold-400 text-xs font-bold">
                    NID: {{ $user->nid_number ?? 'N/A' }}
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">স্বাগতম, {{ $user->name }}</h1>
            <p class="text-sm text-slate-300 mt-0.5">মোবাইল: {{ $user->phone }}</p>
        </div>

        <form action="{{ route('investor.logout') }}" method="POST">
            @csrf
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-rose-500/30 border border-white/20 text-sm font-bold transition-colors">
                লগ আউট (Sign Out)
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Request a Package Form -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-7 h-fit">
            <h2 class="text-xl font-extrabold text-navy-900">প্যাকেজ রিকোয়েস্ট পাঠান</h2>
            <p class="text-xs text-slate-500 mt-1">পছন্দের প্যাকেজ ও অ্যামাউন্ট লিখে রিকোয়েস্ট পাঠান। অ্যাডমিন আপনার সাথে সরাসরি যোগাযোগ করে পেমেন্ট রসিদসহ অনুমোদন দেবেন।</p>

            <form action="{{ route('investor.request-package') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="investment_package_id" class="block text-sm font-semibold text-slate-700 mb-1.5">প্যাকেজ নির্বাচন করুন *</label>
                    <select id="investment_package_id" name="investment_package_id" required
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-semibold focus:border-navy-900 outline-none">
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}" {{ (string) $selectedPackageId === (string) $pkg->id ? 'selected' : '' }}>
                                {{ $pkg->name }} — {{ $pkg->range_label }} ({{ $pkg->roi_label }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-sm font-semibold text-slate-700 mb-1.5">বিনিয়োগের পরিমাণ ({{ $currency }}) *</label>
                    <input id="amount" name="amount" type="number" min="1000" step="500" required value="{{ old('amount', 50000) }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-bold focus:border-navy-900 outline-none">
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

        <!-- My Package Requests -->
        <div class="lg:col-span-7 space-y-4">
            <h2 class="text-xl font-extrabold text-navy-900">আমার প্যাকেজ রিকোয়েস্টসমূহ</h2>

            @forelse($requests as $req)
                @php
                    $statusColors = [
                        'pending' => 'bg-amber-100 text-amber-800',
                        'contacted' => 'bg-sky-100 text-sky-800',
                        'approved' => 'bg-emerald-100 text-emerald-800',
                        'rejected' => 'bg-rose-100 text-rose-800',
                    ];
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-extrabold text-navy-900 text-base">{{ $req->package->name ?? 'Package' }}</h3>
                            <p class="text-xs text-slate-500">{{ $req->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $statusColors[$req->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $req->status }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between bg-slate-50 rounded-xl p-3 text-sm">
                        <span class="text-slate-600">বিনিয়োগ অ্যামাউন্ট:</span>
                        <span class="font-extrabold text-navy-900">{{ $currency }}{{ number_format($req->amount, 2) }}</span>
                    </div>

                    @if($req->member_note)
                        <p class="text-xs text-slate-600"><span class="font-semibold">আপনার নোট:</span> {{ $req->member_note }}</p>
                    @endif

                    @if($req->admin_note)
                        <p class="text-xs text-indigo-700 bg-indigo-50 p-2.5 rounded-lg"><span class="font-bold">অ্যাডমিন নোট:</span> {{ $req->admin_note }}</p>
                    @endif

                    @if($req->payment_receipt_path)
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-700">✓ পেমেন্ট রসিদ সংযুক্ত করা হয়েছে</span>
                            <a href="{{ route('media.show', $req->payment_receipt_path) }}" target="_blank"
                               class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">
                                রসিদ দেখুন / ডাউনলোড
                            </a>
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
</section>
@endsection
