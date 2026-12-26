@extends('layouts.public')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
    $waMessage = urlencode($settings['whatsapp_message'] ?? 'Hello!');
    $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : route('contact.index');
@endphp

<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 text-white py-14 sm:py-20">
    <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 15% 25%, #fbbf24 0%, transparent 40%), radial-gradient(circle at 85% 75%, #10b981 0%, transparent 45%);"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/15 border border-gold-400/30 text-gold-400 text-xs sm:text-sm font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>{{ $settings['hero_badge'] ?? 'PSP & PSH Entrepreneur Project' }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $settings['hero_headline'] ?? 'Build Sustainable Wealth With Structured ROI & Share Growth' }}
                </h1>

                <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                    {{ $settings['hero_description'] ?? '' }}
                </p>

                <!-- Quick Trust Highlights (BD Friendly) -->
                <div class="grid grid-cols-3 gap-3 pt-1 max-w-lg">
                    <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                        <p class="text-lg sm:text-xl font-extrabold text-gold-400">৩% - ১০%</p>
                        <p class="text-[11px] text-slate-300">মাসিক ROI</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                        <p class="text-lg sm:text-xl font-extrabold text-emerald-400">৫ লেয়ার</p>
                        <p class="text-[11px] text-slate-300">টিম ও রেফার আয়</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                        <p class="text-lg sm:text-xl font-extrabold text-white">৭ র‍্যাংক</p>
                        <p class="text-[11px] text-slate-300">বোনাস ও পুরস্কার</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="#packages" class="px-6 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-sm sm:text-base shadow-lg shadow-gold-500/20 transition-all">
                        প্যাকেজ ও লাভ দেখুন
                    </a>
                    <a href="#calculator" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm sm:text-base transition-all">
                        লাভ ক্যালকুলেটর
                    </a>
                    @if($waNumber)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-6 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm sm:text-base shadow-lg transition-all">
                            WhatsApp এ কথা বলুন
                        </a>
                    @endif
                </div>
            </div>

            <!-- Live Portfolio Summary Card -->
            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 shadow-2xl space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-gold-400 font-semibold">লাইভ প্রজেক্ট ড্যাশবোর্ড</p>
                            <h2 class="text-lg font-bold text-white mt-0.5">{{ $settings['project_title'] ?? 'PSP & PSH Entrepreneur Project' }}</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 text-xs font-semibold">Live</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3.5">
                        <div class="bg-navy-950/70 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">মোট কোম্পানি</p>
                            <p class="text-2xl font-extrabold text-white mt-1">{{ $companies->count() }}</p>
                        </div>
                        <div class="bg-navy-950/70 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">মোট শেয়ার বিক্রি</p>
                            <p class="text-2xl font-extrabold text-gold-400 mt-1">{{ number_format($companies->sum('shares_sold')) }}</p>
                        </div>
                        <div class="bg-navy-950/70 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">ইনভেস্টমেন্ট প্যাকেজ</p>
                            <p class="text-2xl font-extrabold text-white mt-1">{{ $packages->count() }} টি</p>
                        </div>
                        <div class="bg-navy-950/70 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">লিডারশিপ র‍্যাংক</p>
                            <p class="text-2xl font-extrabold text-emerald-400 mt-1">{{ $ranks->count() }} ধাপ</p>
                        </div>
                    </div>

                    <a href="{{ route('contact.index') }}" class="block w-full text-center py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-sm font-semibold text-white transition-colors">
                        সরাসরি মেসেজ বা ডকুমেন্ট পাঠান &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 1: Modern Interactive Investment Package Cards -->
<section id="packages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
    <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">বিনিয়োগ ও মাসিক লাভ</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-2">
            {{ $settings['packages_section_title'] ?? '১. ইনভেস্টমেন্ট প্যাকেজ এবং মাসিক আর.ও.আই (Monthly ROI)' }}
        </h2>
        <p class="text-sm sm:text-base text-slate-600 mt-2">আপনার বাজেট অনুযায়ী প্যাকেজ বেছে নিন এবং মাসিক ও বাৎসরিক সম্ভাব্য লাভ দেখুন। যেকোনো প্যাকেজে ক্লিক করে সরাসরি হিসাব করুন।</p>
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
                    $pkgWaText = urlencode("আসসালামু আলাইকুম, আমি {$pkg->name} ({$pkg->range_label}, ROI: {$pkg->roi_label}) সম্পর্কে বিস্তারিত জানতে চাই।");
                    $pkgWaUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$pkgWaText}" : route('contact.index');
                @endphp

                <div data-package-card="{{ $pkg->id }}"
                     class="package-card relative rounded-3xl p-6 sm:p-7 transition-all duration-300 flex flex-col justify-between cursor-pointer {{ $pkg->is_featured ? 'bg-gradient-to-b from-navy-900 to-navy-950 text-white shadow-2xl ring-2 ring-gold-400 scale-[1.01]' : 'bg-white text-slate-800 border border-slate-200 shadow-sm hover:shadow-xl hover:border-navy-900/40' }}"
                     onclick="selectPackage({{ $pkg->id }}, {{ (float) $pkg->min_amount }})">

                    @if($pkg->is_featured)
                        <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-gradient-to-r from-gold-400 to-amber-500 text-navy-950 text-xs font-extrabold shadow-md whitespace-nowrap">
                            ★ সবচেয়ে জনপ্রিয় (Most Popular)
                        </div>
                    @endif

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-lg sm:text-xl font-extrabold {{ $pkg->is_featured ? 'text-white' : 'text-navy-900' }}">
                                {{ $pkg->name }}
                            </h3>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $pkg->is_featured ? 'bg-emerald-500/20 text-emerald-300' : 'bg-emerald-100 text-emerald-700' }}">
                                মাসিক ROI
                            </span>
                        </div>

                        <!-- Big ROI Display -->
                        <div class="mt-5 pb-5 border-b {{ $pkg->is_featured ? 'border-white/10' : 'border-slate-100' }}">
                            <div class="text-3xl sm:text-4xl font-extrabold {{ $pkg->is_featured ? 'text-gold-400' : 'text-navy-900' }}">
                                {{ $pkg->roi_label }}
                            </div>
                            <p class="text-xs mt-1 {{ $pkg->is_featured ? 'text-slate-300' : 'text-slate-500' }}">
                                প্রতি মাসে সম্ভাব্য মুনাফা (Monthly Return)
                            </p>
                        </div>

                        <!-- Investment Range -->
                        <div class="mt-5 space-y-3">
                            <div class="rounded-2xl p-3.5 {{ $pkg->is_featured ? 'bg-white/10' : 'bg-slate-50' }}">
                                <p class="text-xs {{ $pkg->is_featured ? 'text-slate-300' : 'text-slate-500' }}">বিনিয়োগ সীমা (Investment Range)</p>
                                <p class="text-base sm:text-lg font-extrabold mt-0.5 {{ $pkg->is_featured ? 'text-white' : 'text-navy-900' }}">
                                    {{ $pkg->range_label }}
                                </p>
                            </div>

                            <!-- Easy-to-understand Profit Example -->
                            <div class="rounded-2xl p-3.5 {{ $pkg->is_featured ? 'bg-emerald-500/15 border border-emerald-400/20' : 'bg-emerald-50 border border-emerald-100' }}">
                                <p class="text-xs {{ $pkg->is_featured ? 'text-emerald-300' : 'text-emerald-700' }} font-semibold">
                                    উদাহরণ: {{ $currency }}{{ number_format($sampleAmount) }} বিনিয়োগে
                                </p>
                                <p class="text-sm sm:text-base font-extrabold mt-0.5 {{ $pkg->is_featured ? 'text-white' : 'text-emerald-900' }}">
                                    মাসিক আয়: {{ $currency }}{{ number_format($sampleMinProfit) }} - {{ $currency }}{{ number_format($sampleMaxProfit) }}
                                </p>
                            </div>

                            @if($pkg->description)
                                <p class="text-xs sm:text-sm leading-relaxed {{ $pkg->is_featured ? 'text-slate-300' : 'text-slate-600' }}">
                                    {{ $pkg->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 pt-4 space-y-2.5">
                        <a href="#calculator"
                           onclick="event.stopPropagation(); selectPackage({{ $pkg->id }}, {{ (float) $pkg->min_amount }})"
                           class="block w-full text-center py-3 rounded-xl font-bold text-sm transition-all {{ $pkg->is_featured ? 'bg-gold-500 hover:bg-gold-400 text-navy-950 shadow-lg' : 'bg-navy-900 hover:bg-navy-800 text-white' }}">
                            লাভ হিসাব করুন (Calculate Profit)
                        </a>
                        @if($waNumber)
                            <a href="{{ $pkgWaUrl }}" target="_blank" rel="noopener" onclick="event.stopPropagation()"
                               class="block w-full text-center py-2.5 rounded-xl font-semibold text-xs transition-colors {{ $pkg->is_featured ? 'bg-white/10 hover:bg-white/20 text-white' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' }}">
                                WhatsApp এ এই প্যাকেজ সম্পর্কে জানুন
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Interactive Profit Simulator (Bangladeshi User Friendly) -->
<section id="calculator" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
    <div class="bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 rounded-3xl p-6 sm:p-10 text-white shadow-2xl border border-white/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left Controls -->
            <div class="lg:col-span-6 space-y-5">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-gold-500/20 text-gold-400 text-xs font-bold uppercase tracking-wider">ইন্টারেক্টিভ লাভ ক্যালকুলেটর</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-2">আপনার বিনিয়োগ ও লাভ হিসাব করুন</h3>
                    <p class="text-sm text-slate-300 mt-1">স্লাইডার সরিয়ে বা বাটনে ক্লিক করে দেখুন প্রতি মাসে এবং মেয়াদ শেষে কত টাকা লাভ পাবেন।</p>
                </div>

                <!-- Quick Amount Presets -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">দ্রুত অ্যামাউন্ট বাছাই করুন (Quick Select):</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach([10000 => '৳১০,০০০', 25000 => '৳২৫,০০০', 50000 => '৳৫০,০০০', 100000 => '৳১ লক্ষ', 200000 => '৳২ লক্ষ', 500000 => '৳৫ লক্ষ'] as $presetVal => $presetLabel)
                            <button type="button" onclick="setCalculatorAmount({{ $presetVal }})"
                                    class="preset-btn px-3 py-1.5 rounded-lg bg-white/10 hover:bg-gold-500 hover:text-navy-950 text-xs font-bold transition-colors">
                                {{ $presetLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Amount Slider + Input -->
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label for="calc-amount" class="text-xs font-semibold text-slate-300">বিনিয়োগের পরিমাণ ({{ $currency }})</label>
                        <span id="calc-amount-display" class="text-lg font-extrabold text-gold-400">{{ $currency }}50,000</span>
                    </div>
                    <input id="calc-slider" type="range" min="1000" max="500000" step="1000" value="50000"
                           class="w-full accent-amber-400 cursor-pointer">
                    <input id="calc-amount" type="number" min="1000" step="500" value="50000"
                           class="w-full px-4 py-3 rounded-xl bg-navy-950 border border-white/20 text-white font-bold focus:outline-none focus:border-gold-400">
                </div>

                <!-- Duration Pills -->
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-2">সময়কাল নির্বাচন করুন (Duration):</label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach([1 => '১ মাস', 3 => '৩ মাস', 6 => '৬ মাস', 12 => '১২ মাস'] as $mVal => $mLabel)
                            <button type="button" data-months="{{ $mVal }}" onclick="setCalculatorMonths({{ $mVal }})"
                                    class="month-pill py-2.5 rounded-xl text-xs sm:text-sm font-bold border transition-all {{ $mVal === 6 ? 'bg-gold-500 text-navy-950 border-gold-400' : 'bg-white/10 text-white border-white/15 hover:bg-white/20' }}">
                                {{ $mLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Right Live Breakdown -->
            <div class="lg:col-span-6">
                <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 border border-white/15 space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="text-xs text-slate-300">নির্বাচিত প্যাকেজ</span>
                        <span id="calc-pkg-name" class="px-3 py-1 rounded-full bg-gold-500 text-navy-950 text-xs font-extrabold">—</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-navy-950/70 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">মাসিক লাভ (Monthly Profit)</p>
                            <p id="calc-monthly-roi" class="text-xl font-extrabold text-emerald-400 mt-1">—</p>
                        </div>
                        <div class="bg-navy-950/70 rounded-2xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">মোট লাভ (<span id="calc-months-label">৬</span> মাসে)</p>
                            <p id="calc-total-roi" class="text-xl font-extrabold text-gold-400 mt-1">—</p>
                        </div>
                    </div>

                    <div class="bg-emerald-500/15 border border-emerald-400/30 rounded-2xl p-4 flex items-center justify-between">
                        <div>
                            <p class="text-xs text-emerald-300 font-semibold">মেয়াদ শেষে মোট প্রাপ্তি (মূলধন + লাভ)</p>
                            <p id="calc-grand-total" class="text-2xl font-extrabold text-white mt-0.5">—</p>
                        </div>
                    </div>

                    <!-- Visual Principal vs Profit Bar -->
                    <div>
                        <div class="flex justify-between text-[11px] text-slate-300 mb-1.5">
                            <span>মূলধন (Principal)</span>
                            <span>সম্ভাব্য গড় লাভ (Avg Profit)</span>
                        </div>
                        <div class="w-full h-3 bg-navy-950 rounded-full overflow-hidden flex">
                            <div id="bar-principal" class="bg-sky-400 h-full transition-all duration-300" style="width: 75%"></div>
                            <div id="bar-profit" class="bg-emerald-400 h-full transition-all duration-300" style="width: 25%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Companies & Share Performance -->
<section id="companies" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">কোম্পানি ও শেয়ার পোর্টফোলিও</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-2">
                {{ $settings['companies_section_title'] ?? 'পোর্টফোলিও কোম্পানি ও শেয়ার পারফরম্যান্স' }}
            </h2>
        </div>
    </div>

    @if($companies->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No companies added yet. Admin can add companies from the Admin Panel.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($companies as $company)
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl transition-all p-6 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                @if($company->sector)
                                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">{{ $company->sector }}</span>
                                @endif
                                <h3 class="text-xl font-bold text-navy-900 mt-1 group-hover:text-amber-600 transition-colors">{{ $company->name }}</h3>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $company->growth_percent >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $company->growth_percent >= 0 ? '▲ +' : '▼ ' }}{{ number_format($company->growth_percent, 2) }}%
                            </span>
                        </div>

                        @if($company->description)
                            <p class="text-sm text-slate-600 mt-3">{{ $company->description }}</p>
                        @endif
                    </div>

                    <div class="mt-6 pt-5 border-t border-slate-100 space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-slate-50 rounded-2xl p-3.5">
                                <p class="text-xs text-slate-500">প্রতি শেয়ার মূল্য</p>
                                <p class="text-lg font-extrabold text-navy-900">{{ $currency }}{{ number_format($company->share_value, 2) }}</p>
                            </div>
                            <div class="bg-slate-50 rounded-2xl p-3.5">
                                <p class="text-xs text-slate-500">বিক্রিত শেয়ার</p>
                                <p class="text-lg font-extrabold text-navy-900">{{ number_format($company->shares_sold) }}</p>
                            </div>
                        </div>

                        @if($company->total_shares > 0)
                            <div>
                                <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1.5">
                                    <span>শেয়ার বিক্রির হার</span>
                                    <span>{{ $company->sold_percent }}% ({{ number_format($company->shares_sold) }} / {{ number_format($company->total_shares) }})</span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-navy-900 to-gold-500 rounded-full transition-all duration-500" style="width: {{ $company->sold_percent }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Section 2: Interactive Marketing Payouts (Team & Referral Commission) -->
<section id="payouts" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">মার্কেটিং কমিশন</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-2">
                {{ $settings['payouts_section_title'] ?? '২. মার্কেটিং পে-আউট (Marketing Payout)' }}
            </h2>
        </div>

        <!-- Live Commission Simulator Input -->
        <div class="bg-white border border-slate-200 rounded-2xl px-4 py-2.5 flex items-center gap-3 shadow-sm">
            <label for="comm-amount" class="text-xs font-bold text-slate-600 whitespace-nowrap">টিম সেলস ({{ $currency }}):</label>
            <input id="comm-amount" type="number" min="1000" step="5000" value="100000"
                   class="w-28 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-300 text-sm font-extrabold text-navy-900 outline-none focus:border-navy-900">
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Team Commission Card -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-navy-900 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="font-bold text-base sm:text-lg">টিম কমিশন (Team Commission)</h3>
                <span class="text-xs bg-gold-500 text-navy-950 font-bold px-2.5 py-1 rounded-full">মোট {{ $teamPayouts->sum('percentage') }}%</span>
            </div>
            <div class="p-6 space-y-4">
                @forelse($teamPayouts as $payout)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-sm sm:text-base">
                            <span class="font-semibold text-slate-800">{{ $payout->level_label }}</span>
                            <div class="flex items-center gap-3">
                                <span class="comm-preview text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md" data-pct="{{ (float) $payout->percentage }}">
                                    {{ $currency }}{{ number_format(100000 * (float) $payout->percentage / 100) }}
                                </span>
                                <span class="font-extrabold text-navy-900 w-12 text-right">{{ $payout->percentage_label }}</span>
                            </div>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-navy-900 to-amber-500 rounded-full" style="width: {{ min(100, (float) $payout->percentage * 10) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 py-4">No team commission tiers configured.</p>
                @endforelse
            </div>
        </div>

        <!-- Referral Commission Card -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-navy-900 text-white px-6 py-4 flex items-center justify-between">
                <h3 class="font-bold text-base sm:text-lg">রেফার কমিশন (Referral Commission)</h3>
                <span class="text-xs bg-emerald-400 text-navy-950 font-bold px-2.5 py-1 rounded-full">মোট {{ $referralPayouts->sum('percentage') }}%</span>
            </div>
            <div class="p-6 space-y-4">
                @forelse($referralPayouts as $payout)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-sm sm:text-base">
                            <span class="font-semibold text-slate-800">{{ $payout->level_label }}</span>
                            <div class="flex items-center gap-3">
                                <span class="comm-preview text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md" data-pct="{{ (float) $payout->percentage }}">
                                    {{ $currency }}{{ number_format(100000 * (float) $payout->percentage / 100) }}
                                </span>
                                <span class="font-extrabold text-navy-900 w-12 text-right">{{ $payout->percentage_label }}</span>
                            </div>
                        </div>
                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-emerald-600 to-emerald-400 rounded-full" style="width: {{ min(100, (float) $payout->percentage * 10) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 py-4">No referral commission tiers configured.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Section 3: Leadership Ranks, Monthly Bonus & Incentives (Modern Cards) -->
<section id="ranks" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="text-center max-w-3xl mx-auto mb-10">
        <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">লিডারশিপ ও পুরস্কার</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-2">
            {{ $settings['ranks_section_title'] ?? '৩. নেতৃত্ব পদমর্যাদা, বোনাস এবং ইনসেন্টিভ (Leadership Ranks)' }}
        </h2>
        <p class="text-sm text-slate-600 mt-2">টীম লক্ষ্য অর্জন করে প্রতি মাসে ফিক্সড বেতন/বোনাস এবং আকর্ষণীয় ইনসেন্টিভ অর্জন করুন।</p>
    </div>

    @if($ranks->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No leadership ranks configured.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($ranks as $rank)
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-amber-400 transition-all p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-3 py-1 rounded-xl bg-navy-900 text-gold-400 text-xs font-extrabold">
                                {{ $rank->rank_code }}
                            </span>
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-lg">
                                {{ $rank->bonus_label }} / মাস
                            </span>
                        </div>
                        <h3 class="text-lg font-extrabold text-navy-900">{{ $rank->rank_name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">লক্ষ্য (Target):</p>
                        <p class="text-sm font-semibold text-slate-700 mt-0.5">{{ $rank->target_label }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <p class="text-[11px] text-slate-400 uppercase font-semibold">ইনসেন্টিভ ও পুরস্কার</p>
                        <p class="text-sm font-extrabold text-amber-700 mt-0.5">🎁 {{ $rank->incentive }}</p>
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
            btn.classList.toggle('bg-gold-500', isSelected);
            btn.classList.toggle('text-navy-950', isSelected);
            btn.classList.toggle('border-gold-400', isSelected);
            btn.classList.toggle('bg-white/10', !isSelected);
            btn.classList.toggle('text-white', !isSelected);
            btn.classList.toggle('border-white/15', !isSelected);
        });
        calculateRoi();
    }

    function calculateRoi() {
        const amount = parseFloat(document.getElementById('calc-amount')?.value || 0);
        const amountDisplay = document.getElementById('calc-amount-display');
        const pkgNameEl = document.getElementById('calc-pkg-name');
        const monthlyEl = document.getElementById('calc-monthly-roi');
        const totalEl = document.getElementById('calc-total-roi');
        const monthsLabel = document.getElementById('calc-months-label');
        const grandTotalEl = document.getElementById('calc-grand-total');
        const barPrincipal = document.getElementById('bar-principal');
        const barProfit = document.getElementById('bar-profit');

        if (amountDisplay) amountDisplay.textContent = `${currencySymbol}${formatBD(amount)}`;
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

        const avgProfit = (totalMin + totalMax) / 2;
        const grandMin = amount + totalMin;
        const grandMax = amount + totalMax;

        pkgNameEl.textContent = `${matched.name} (${matched.roi_label})`;
        monthlyEl.textContent = `${currencySymbol}${formatBD(monthlyMin)} - ${currencySymbol}${formatBD(monthlyMax)}`;
        totalEl.textContent = `${currencySymbol}${formatBD(totalMin)} - ${currencySymbol}${formatBD(totalMax)}`;
        grandTotalEl.textContent = `${currencySymbol}${formatBD(grandMin)} - ${currencySymbol}${formatBD(grandMax)}`;

        const totalPool = amount + avgProfit;
        const principalPct = totalPool > 0 ? Math.round((amount / totalPool) * 100) : 100;
        if (barPrincipal) barPrincipal.style.width = `${principalPct}%`;
        if (barProfit) barProfit.style.width = `${100 - principalPct}%`;
    }

    // Sync slider and number input
    document.getElementById('calc-slider')?.addEventListener('input', function (e) {
        document.getElementById('calc-amount').value = e.target.value;
        calculateRoi();
    });

    document.getElementById('calc-amount')?.addEventListener('input', function (e) {
        const slider = document.getElementById('calc-slider');
        if (slider) slider.value = Math.min(500000, parseFloat(e.target.value || 0));
        calculateRoi();
    });

    // Live Commission Calculator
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
