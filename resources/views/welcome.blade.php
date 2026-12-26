@extends('layouts.public')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
    $waMessage = urlencode($settings['whatsapp_message'] ?? 'Hello!');
    $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : route('contact.index');
@endphp

<!-- Clean, High-Readability Hero -->
<section class="bg-gradient-to-b from-navy-950 to-navy-900 text-white py-14 sm:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 text-center space-y-6">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/15 border border-gold-400/30 text-gold-400 text-xs sm:text-sm font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            {{ $settings['hero_badge'] ?? 'PSP & PSH Entrepreneur Project' }}
        </span>

        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-snug">
            {{ $settings['hero_headline'] ?? 'সহজ ও স্বচ্ছ বিনিয়োগে নিয়মিত মাসিক আয়' }}
        </h1>

        <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
            {{ $settings['hero_description'] ?? '' }}
        </p>

        <div class="flex flex-wrap justify-center gap-3 pt-2">
            <a href="#packages" class="px-7 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-extrabold text-sm sm:text-base shadow-lg transition-all">
                প্যাকেজগুলো দেখুন
            </a>
            <a href="#calculator" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm sm:text-base transition-all">
                লাভ হিসাব করুন
            </a>
            @if($waNumber)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm sm:text-base shadow-lg transition-all">
                    WhatsApp এ কথা বলুন
                </a>
            @endif
        </div>
    </div>
</section>

<!-- 3-Step Simple Guide ("Easy to Get") -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 -mt-8 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-5 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-navy-900 text-gold-400 font-extrabold flex items-center justify-center shrink-0">১</div>
            <div>
                <h2 class="font-bold text-navy-900 text-base">প্যাকেজ বাছাই করুন</h2>
                <p class="text-sm text-slate-600 mt-0.5">আপনার বাজেট অনুযায়ী ১,০০০ টাকা থেকে শুরু করে যেকোনো প্যাকেজ বেছে নিন।</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-5 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center shrink-0">২</div>
            <div>
                <h2 class="font-bold text-navy-900 text-base">মাসিক লাভ ও কমিশন</h2>
                <p class="text-sm text-slate-600 mt-0.5">প্রতি মাসে ৩% থেকে ১০% পর্যন্ত লাভ এবং টিম ও রেফার বোনাস পান।</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-md p-5 flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-amber-500 text-navy-950 font-extrabold flex items-center justify-center shrink-0">৩</div>
            <div>
                <h2 class="font-bold text-navy-900 text-base">র‍্যাংক বোনাস ও পুরস্কার</h2>
                <p class="text-sm text-slate-600 mt-0.5">লক্ষ্য পূরণ করে মাসিক ফিক্সড বোনাস ও গাড়ি-বাড়ি ফান্ড জিতুন।</p>
            </div>
        </div>
    </div>
</section>

<!-- Section 1: Clean, Easy-to-Read Investment Packages -->
<section id="packages" class="max-w-6xl mx-auto px-4 sm:px-6 pt-16">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900">
            {{ $settings['packages_section_title'] ?? '১. ইনভেস্টমেন্ট প্যাকেজ এবং মাসিক আর.ও.আই (Monthly ROI)' }}
        </h2>
        <p class="text-sm sm:text-base text-slate-600 mt-2">প্রতিটি প্যাকেজে কত টাকা বিনিয়োগে মাসে কত লাভ পাবেন তা সহজভাবে দেওয়া হলো:</p>
    </div>

    @if($packages->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No packages configured yet.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($packages as $pkg)
                @php
                    $sampleAmount = max(1000, (float) $pkg->min_amount);
                    $sampleMinProfit = ($sampleAmount * (float) $pkg->min_roi) / 100;
                    $sampleMaxProfit = ($sampleAmount * (float) $pkg->max_roi) / 100;
                    $pkgWaText = urlencode("আসসালামু আলাইকুম, আমি {$pkg->name} ({$pkg->range_label}, ROI: {$pkg->roi_label}) সম্পর্কে জানতে চাই।");
                    $pkgWaUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$pkgWaText}" : route('contact.index');
                @endphp

                <div data-package-card="{{ $pkg->id }}"
                     onclick="selectPackage({{ $pkg->id }}, {{ (float) $pkg->min_amount }})"
                     class="package-card relative bg-white rounded-3xl p-6 sm:p-7 border-2 transition-all cursor-pointer flex flex-col justify-between {{ $pkg->is_featured ? 'border-amber-400 shadow-xl' : 'border-slate-200 shadow-sm hover:border-navy-900/40 hover:shadow-lg' }}">

                    @if($pkg->is_featured)
                        <span class="absolute -top-3.5 left-6 px-3.5 py-1 rounded-full bg-amber-400 text-navy-950 text-xs font-extrabold shadow">
                            ★ সবচেয়ে জনপ্রিয়
                        </span>
                    @endif

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-xl font-extrabold text-navy-900">{{ $pkg->name }}</h3>
                        </div>

                        <!-- Main Profit Highlight -->
                        <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <p class="text-xs font-semibold text-slate-500">মাসিক লাভ (Monthly ROI)</p>
                            <p class="text-3xl font-extrabold text-emerald-600 mt-0.5">{{ $pkg->roi_label }}</p>
                        </div>

                        <!-- Simple Key Facts -->
                        <div class="mt-4 space-y-3 text-sm sm:text-base">
                            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                                <span class="text-slate-500">বিনিয়োগ সীমা:</span>
                                <span class="font-bold text-navy-900">{{ $pkg->range_label }}</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-100">
                                <p class="text-xs text-emerald-800 font-semibold">সহজ উদাহরণ:</p>
                                <p class="text-sm font-bold text-emerald-950 mt-0.5">
                                    {{ $currency }}{{ number_format($sampleAmount) }} দিলে মাসে {{ $currency }}{{ number_format($sampleMinProfit) }} – {{ $currency }}{{ number_format($sampleMaxProfit) }}
                                </p>
                            </div>
                            @if($pkg->description)
                                <p class="text-sm text-slate-600 leading-relaxed">{{ $pkg->description }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 space-y-2.5">
                        <a href="#calculator"
                           onclick="event.stopPropagation(); selectPackage({{ $pkg->id }}, {{ (float) $pkg->min_amount }})"
                           class="block w-full text-center py-3 rounded-xl font-bold text-sm transition-colors {{ $pkg->is_featured ? 'bg-navy-900 hover:bg-navy-800 text-white' : 'bg-slate-900 hover:bg-navy-900 text-white' }}">
                            এই প্যাকেজের লাভ হিসাব করুন
                        </a>
                        @if($waNumber)
                            <a href="{{ $pkgWaUrl }}" target="_blank" rel="noopener" onclick="event.stopPropagation()"
                               class="block w-full text-center py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold text-xs transition-colors">
                                WhatsApp এ বিস্তারিত জানুন
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Clean, Easy-to-Use Profit Calculator -->
<section id="calculator" class="max-w-6xl mx-auto px-4 sm:px-6 pt-14">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-lg p-6 sm:p-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left: Inputs -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">সহজ লাভ ক্যালকুলেটর</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-1">কত টাকায় কত লাভ পাবেন?</h2>
                    <p class="text-sm text-slate-600 mt-1">নিচের বাটন বা স্লাইডার ব্যবহার করে সাথে সাথে হিসাব দেখুন।</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">১. অ্যামাউন্ট বাছাই করুন:</label>
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach([10000 => '৳১০,০০০', 25000 => '৳২৫,০০০', 50000 => '৳৫০,০০০', 100000 => '৳১ লক্ষ', 200000 => '৳২ লক্ষ', 500000 => '৳৫ লক্ষ'] as $presetVal => $presetLabel)
                            <button type="button" onclick="setCalculatorAmount({{ $presetVal }})"
                                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-navy-900 hover:text-white text-slate-800 text-xs sm:text-sm font-bold transition-colors">
                                {{ $presetLabel }}
                            </button>
                        @endforeach
                    </div>

                    <input id="calc-slider" type="range" min="1000" max="500000" step="1000" value="50000"
                           class="w-full accent-navy-900 cursor-pointer mb-2">

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-extrabold text-slate-500">{{ $currency }}</span>
                        <input id="calc-amount" type="number" min="1000" step="500" value="50000"
                               class="w-full pl-9 pr-4 py-3 rounded-xl bg-slate-50 border border-slate-300 text-navy-900 font-extrabold text-lg focus:outline-none focus:border-navy-900">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">২. সময়কাল (কত মাস):</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach([1 => '১ মাস', 3 => '৩ মাস', 6 => '৬ মাস', 12 => '১২ মাস'] as $mVal => $mLabel)
                            <button type="button" data-months="{{ $mVal }}" onclick="setCalculatorMonths({{ $mVal }})"
                                    class="month-pill py-2.5 rounded-xl text-xs sm:text-sm font-bold border transition-all {{ $mVal === 6 ? 'bg-navy-900 text-white border-navy-900' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                                {{ $mLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right: Big Clear Results -->
            <div class="lg:col-span-6 bg-slate-50 rounded-3xl p-6 sm:p-8 border border-slate-200 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-sm font-semibold text-slate-600">আপনার প্যাকেজ:</span>
                    <span id="calc-pkg-name" class="px-3.5 py-1 rounded-full bg-amber-400 text-navy-950 text-xs font-extrabold">—</span>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-2xl p-4 border border-slate-200">
                        <p class="text-xs font-semibold text-slate-500">প্রতি মাসে লাভ পাবেন</p>
                        <p id="calc-monthly-roi" class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">—</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-white rounded-2xl p-4 border border-slate-200">
                            <p class="text-xs font-semibold text-slate-500"><span id="calc-months-label">৬</span> মাসে মোট লাভ</p>
                            <p id="calc-total-roi" class="text-lg sm:text-xl font-extrabold text-navy-900 mt-1">—</p>
                        </div>
                        <div class="bg-emerald-600 text-white rounded-2xl p-4">
                            <p class="text-xs text-emerald-100 font-semibold">মোট ফেরত (মূলধন + লাভ)</p>
                            <p id="calc-grand-total" class="text-lg sm:text-xl font-extrabold mt-1">—</p>
                        </div>
                    </div>
                </div>

                @if($waNumber)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                       class="block w-full text-center py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm shadow transition-colors">
                        WhatsApp এ এই প্ল্যান নিয়ে কথা বলুন
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Companies & Share Growth -->
<section id="companies" class="max-w-6xl mx-auto px-4 sm:px-6 pt-16">
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900">
            {{ $settings['companies_section_title'] ?? 'পোর্টফোলিও কোম্পানি ও শেয়ার পারফরম্যান্স' }}
        </h2>
        <p class="text-sm sm:text-base text-slate-600 mt-1">আমাদের সক্রিয় কোম্পানিগুলোর বর্তমান শেয়ার মূল্য, বিক্রি এবং গ্রোথ:</p>
    </div>

    @if($companies->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No companies added yet.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($companies as $company)
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-lg transition-all p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                @if($company->sector)
                                    <span class="text-xs font-bold text-amber-600 uppercase">{{ $company->sector }}</span>
                                @endif
                                <h3 class="text-lg font-extrabold text-navy-900 mt-0.5">{{ $company->name }}</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $company->growth_percent >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $company->growth_percent >= 0 ? '+' : '' }}{{ number_format($company->growth_percent, 2) }}% গ্রোথ
                            </span>
                        </div>
                        @if($company->description)
                            <p class="text-sm text-slate-600 mt-3">{{ $company->description }}</p>
                        @endif
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">শেয়ার মূল্য:</span>
                            <span class="font-extrabold text-navy-900">{{ $currency }}{{ number_format($company->share_value, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">বিক্রিত শেয়ার:</span>
                            <span class="font-extrabold text-navy-900">{{ number_format($company->shares_sold) }} টি</span>
                        </div>
                        @if($company->total_shares > 0)
                            <div>
                                <div class="flex justify-between text-xs text-slate-500 mb-1">
                                    <span>বিক্রি সম্পন্ন</span>
                                    <span class="font-bold text-navy-900">{{ $company->sold_percent }}%</span>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-navy-900 rounded-full" style="width: {{ $company->sold_percent }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Section 2: Clean Marketing Payouts with Live Simulator -->
<section id="payouts" class="max-w-6xl mx-auto px-4 sm:px-6 pt-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900">
                {{ $settings['payouts_section_title'] ?? '২. মার্কেটিং পে-আউট (Marketing Payout)' }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-1">টিম ও রেফারেল থেকে ৫ লেয়ার পর্যন্ত কমিশন আয় করুন।</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl px-4 py-2.5 flex items-center gap-3 shadow-sm">
            <label for="comm-amount" class="text-xs sm:text-sm font-bold text-slate-700">উদাহরণ সেলস ({{ $currency }}):</label>
            <input id="comm-amount" type="number" min="1000" step="5000" value="100000"
                   class="w-28 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-sm font-extrabold text-navy-900 outline-none focus:border-navy-900">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Team Commission -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-navy-900 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="font-bold text-base sm:text-lg">টিম কমিশন (Team Commission)</h3>
                <span class="text-xs bg-amber-400 text-navy-950 font-extrabold px-2.5 py-1 rounded-full">মোট {{ $teamPayouts->sum('percentage') }}%</span>
            </div>
            <div class="p-6 divide-y divide-slate-100">
                @forelse($teamPayouts as $payout)
                    <div class="py-3 flex items-center justify-between text-sm sm:text-base">
                        <span class="font-semibold text-slate-800">{{ $payout->level_label }}</span>
                        <div class="flex items-center gap-3">
                            <span class="comm-preview text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg" data-pct="{{ (float) $payout->percentage }}">
                                {{ $currency }}{{ number_format(100000 * (float) $payout->percentage / 100) }}
                            </span>
                            <span class="font-extrabold text-navy-900 w-14 text-right">{{ $payout->percentage_label }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 py-4">No team commission tiers configured.</p>
                @endforelse
            </div>
        </div>

        <!-- Referral Commission -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-navy-900 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="font-bold text-base sm:text-lg">রেফার কমিশন (Referral Commission)</h3>
                <span class="text-xs bg-emerald-400 text-navy-950 font-extrabold px-2.5 py-1 rounded-full">মোট {{ $referralPayouts->sum('percentage') }}%</span>
            </div>
            <div class="p-6 divide-y divide-slate-100">
                @forelse($referralPayouts as $payout)
                    <div class="py-3 flex items-center justify-between text-sm sm:text-base">
                        <span class="font-semibold text-slate-800">{{ $payout->level_label }}</span>
                        <div class="flex items-center gap-3">
                            <span class="comm-preview text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg" data-pct="{{ (float) $payout->percentage }}">
                                {{ $currency }}{{ number_format(100000 * (float) $payout->percentage / 100) }}
                            </span>
                            <span class="font-extrabold text-navy-900 w-14 text-right">{{ $payout->percentage_label }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 py-4">No referral commission tiers configured.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Easy-to-Scan Leadership Ranks -->
<section id="ranks" class="max-w-6xl mx-auto px-4 sm:px-6 pt-16">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900">
            {{ $settings['ranks_section_title'] ?? '৩. নেতৃত্ব পদমর্যাদা, বোনাস এবং ইনসেন্টিভ (Leadership Ranks)' }}
        </h2>
        <p class="text-sm sm:text-base text-slate-600 mt-2">লক্ষ্য পূরণ করলে প্রতি মাসে নির্দিষ্ট বোনাস ও বিশেষ পুরস্কার পাবেন:</p>
    </div>

    @if($ranks->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No leadership ranks configured.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($ranks as $rank)
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-md transition-all p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-3 py-1 rounded-xl bg-navy-900 text-gold-400 text-xs font-extrabold">{{ $rank->rank_code }}</span>
                        <span class="px-3 py-1 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-extrabold">মাসে {{ $rank->bonus_label }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-navy-900">{{ $rank->rank_name }}</h3>
                        <p class="text-sm text-slate-600 mt-1"><span class="font-semibold text-slate-800">লক্ষ্য:</span> {{ $rank->target_label }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-100 text-sm font-bold text-amber-900">
                        পুরস্কার: {{ $rank->incentive }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    const packagesData = @json($packages->values());
    const currencySymbol = @json($currency);
    let selectedMonths = 6;

    function formatBD(num) {
        return Math.round(num).toLocaleString('en-IN');
    }

    function selectPackage(pkgId, minAmount) {
        document.querySelectorAll('.package-card').forEach(card => {
            card.classList.remove('ring-4', 'ring-amber-400');
        });
        const activeCard = document.querySelector(`[data-package-card="${pkgId}"]`);
        if (activeCard) {
            activeCard.classList.add('ring-4', 'ring-amber-400');
        }
        setCalculatorAmount(minAmount > 0 ? minAmount : 1000);
    }

    function setCalculatorAmount(amount) {
        const input = document.getElementById('calc-amount');
        const slider = document.getElementById('calc-slider');
        if (input) input.value = amount;
        if (slider) slider.value = Math.min(500000, amount);
        calculateRoi();
    }

    function setCalculatorMonths(months) {
        selectedMonths = months;
        document.querySelectorAll('.month-pill').forEach(btn => {
            const isSelected = parseInt(btn.dataset.months, 10) === months;
            btn.classList.toggle('bg-navy-900', isSelected);
            btn.classList.toggle('text-white', isSelected);
            btn.classList.toggle('border-navy-900', isSelected);
            btn.classList.toggle('bg-slate-50', !isSelected);
            btn.classList.toggle('text-slate-700', !isSelected);
            btn.classList.toggle('border-slate-200', !isSelected);
        });
        calculateRoi();
    }

    function calculateRoi() {
        const amount = parseFloat(document.getElementById('calc-amount')?.value || 0);
        const pkgNameEl = document.getElementById('calc-pkg-name');
        const monthlyEl = document.getElementById('calc-monthly-roi');
        const totalEl = document.getElementById('calc-total-roi');
        const monthsLabel = document.getElementById('calc-months-label');
        const grandTotalEl = document.getElementById('calc-grand-total');

        if (monthsLabel) monthsLabel.textContent = selectedMonths;

        if (!packagesData.length || amount <= 0) {
            pkgNameEl.textContent = 'প্যাকেজ নির্বাচন করুন';
            monthlyEl.textContent = '—';
            totalEl.textContent = '—';
            grandTotalEl.textContent = '—';
            return;
        }

        let matched = packagesData.find(p => {
            const min = parseFloat(p.min_amount || 0);
            const max = p.max_amount !== null ? parseFloat(p.max_amount) : Infinity;
            return amount >= min && amount <= max;
        });

        if (!matched) {
            matched = packagesData[packagesData.length - 1];
        }

        const minRoi = parseFloat(matched.min_roi || 0);
        const maxRoi = parseFloat(matched.max_roi || 0);

        const monthlyMin = (amount * minRoi) / 100;
        const monthlyMax = (amount * maxRoi) / 100;
        const totalMin = monthlyMin * selectedMonths;
        const totalMax = monthlyMax * selectedMonths;
        const grandMin = amount + totalMin;
        const grandMax = amount + totalMax;

        pkgNameEl.textContent = `${matched.name} (${matched.roi_label})`;
        monthlyEl.textContent = `${currencySymbol}${formatBD(monthlyMin)} – ${currencySymbol}${formatBD(monthlyMax)}`;
        totalEl.textContent = `${currencySymbol}${formatBD(totalMin)} – ${currencySymbol}${formatBD(totalMax)}`;
        grandTotalEl.textContent = `${currencySymbol}${formatBD(grandMin)} – ${currencySymbol}${formatBD(grandMax)}`;
    }

    document.getElementById('calc-slider')?.addEventListener('input', function (e) {
        document.getElementById('calc-amount').value = e.target.value;
        calculateRoi();
    });

    document.getElementById('calc-amount')?.addEventListener('input', function (e) {
        const slider = document.getElementById('calc-slider');
        if (slider) slider.value = Math.min(500000, parseFloat(e.target.value || 0));
        calculateRoi();
    });

    document.getElementById('comm-amount')?.addEventListener('input', function (e) {
        const base = parseFloat(e.target.value || 0);
        document.querySelectorAll('.comm-preview').forEach(el => {
            const pct = parseFloat(el.dataset.pct || 0);
            el.textContent = `${currencySymbol}${formatBD((base * pct) / 100)}`;
        });
    });

    calculateRoi();
</script>
@endpush
