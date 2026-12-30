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
            <div class="flex items-center gap-4">
                <button type="button" onclick="openCameraModal()" title="ক্যামেরা দিয়ে প্রোফাইল ছবি তুলুন"
                        class="relative w-16 h-16 sm:w-20 sm:h-20 rounded-2xl overflow-hidden bg-white/10 border-2 border-gold-400/70 shadow-lg flex items-center justify-center shrink-0 group">
                    @if($user->profile_photo_path)
                        <img src="{{ route('media.show', $user->profile_photo_path) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-2xl font-extrabold text-gold-400">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    @endif
                    <span class="absolute inset-x-0 bottom-0 bg-black/70 text-[10px] text-white font-bold py-0.5 text-center">📷 ছবি</span>
                </button>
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
                    <h2 class="text-2xl sm:text-3xl font-extrabold mt-2">স্বাগতম, {{ $user->name }}</h2>
                    <div class="flex flex-wrap items-center gap-3 mt-0.5">
                        <p class="text-sm text-slate-300">ভেরিফাইড মোবাইল: {{ $user->phone }}</p>
                        <button type="button" onclick="openCameraModal()" class="text-xs font-bold text-gold-400 hover:underline">
                            📷 ক্যামেরা দিয়ে প্রোফাইল ছবি দিন
                        </button>
                    </div>
                </div>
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

    <!-- Appreciation & Motivation Banner -->
    @if($stats['approved_amount'] > 0)
        <div class="rounded-3xl bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white p-5 sm:p-6 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="inline-block px-3 py-0.5 rounded-full bg-white/20 text-[11px] font-extrabold tracking-wide">
                    🙏 আন্তরিক ধন্যবাদ ও অভিনন্দন!
                </span>
                <h3 class="text-lg sm:text-xl font-extrabold">
                    {{ $user->name }}, আপনার আস্থা ও {{ $currency }}{{ number_format($stats['approved_amount']) }} বিনিয়োগের জন্য ধন্যবাদ!
                </h3>
                <p class="text-xs sm:text-sm text-emerald-50">
                    আপনার {{ $stats['approved_count'] }} টি সক্রিয় প্যাকেজ থেকে প্রতিদিন লাভ যুক্ত হচ্ছে। এখন পর্যন্ত আপনার মোট অর্জিত লাভ <strong>{{ $currency }}{{ number_format($stats['profit_balance'], 2) }}</strong>
                    @if($stats['today_profit'] > 0)
                        (আজ যুক্ত হয়েছে <strong>+{{ $currency }}{{ number_format($stats['today_profit'], 2) }}</strong>)!
                    @endif
                </p>
            </div>
            <a href="#new-request" onclick="navigateMemberSection('new-request')"
               class="shrink-0 px-5 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-xs sm:text-sm shadow transition-colors text-center">
                + আরও বিনিয়োগ করে আয় বাড়ান
            </a>
        </div>
    @else
        <div class="rounded-3xl bg-gradient-to-r from-amber-400 via-gold-400 to-amber-500 text-navy-950 p-5 sm:p-6 shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="inline-block px-3 py-0.5 rounded-full bg-navy-900/10 text-[11px] font-extrabold">
                    ✨ আপনার আর্থিক যাত্রা শুরু করুন
                </span>
                <h3 class="text-lg sm:text-xl font-extrabold">
                    স্বাগতম {{ $user->name }}! প্রথম বিনিয়োগেই প্রতিদিন লাভ পেতে শুরু করুন
                </h3>
                <p class="text-xs sm:text-sm text-navy-900/80">
                    আমাদের যেকোনো প্যাকেজে বিনিয়োগ অনুমোদন হওয়ার পর থেকেই প্রতিদিন স্বয়ংক্রিয়ভাবে আপনার ব্যালেন্সে লাভ যুক্ত হবে।
                </p>
            </div>
            <a href="#new-request" onclick="navigateMemberSection('new-request')"
               class="shrink-0 px-5 py-3 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-extrabold text-xs sm:text-sm shadow transition-colors text-center">
                এখনই প্যাকেজ নিন &rarr;
            </a>
        </div>
    @endif

    <!-- Live Balance & Profit Cards (with 3D tilt & animated count-up) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 profit-3d-scene">
        <div class="profit-3d-card profit-shimmer animate-3d-enter bg-gradient-to-br from-navy-900 via-indigo-950 to-navy-950 text-white rounded-2xl p-5 shadow-xl overflow-hidden border border-gold-400/30">
            <div class="profit-3d-glare"></div>
            <div class="relative profit-3d-depth">
                <p class="text-xs font-semibold text-gold-400">মোট ব্যালেন্স (মূলধন + লাভ)</p>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1">
                    {{ $currency }}<span class="count-up" data-target="{{ $stats['total_balance'] }}" data-decimals="2">{{ number_format($stats['total_balance'], 2) }}</span>
                </p>
                <p class="text-[11px] text-slate-300 font-semibold mt-1">সর্বমোট অ্যাকাউন্ট মূল্য</p>
            </div>
        </div>

        <a href="#profit-history" onclick="navigateMemberSection('profit-history')"
           style="animation-delay: 80ms"
           class="profit-3d-card profit-shimmer animate-3d-enter bg-gradient-to-br from-emerald-500 to-teal-700 text-white rounded-2xl p-5 shadow-xl overflow-hidden">
            <div class="profit-3d-glare"></div>
            <div class="relative profit-3d-depth">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-emerald-100">অর্জিত লাভ ব্যালেন্স</p>
                    <span class="growing-eq flex items-end gap-0.5" title="Growing Daily"><span></span><span></span><span></span><span></span></span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1">
                    {{ $currency }}<span class="count-up" data-target="{{ $stats['profit_balance'] }}" data-decimals="2">{{ number_format($stats['profit_balance'], 2) }}</span>
                </p>
                    <p class="text-[11px] text-emerald-100 font-bold mt-1">
                        আজকের লাভ: +{{ $currency }}{{ number_format($stats['today_profit'], 2) }}
                    </p>
                    <p class="text-[11px] text-amber-200 font-bold">
                        কমিশন: +{{ $currency }}{{ number_format($stats['commission_balance'] ?? 0, 2) }}
                    </p>
            </div>
        </a>

        <button type="button" onclick="navigateMemberSection('my-requests', 'approved')"
                style="animation-delay: 160ms"
                class="profit-3d-card animate-3d-enter text-left bg-gradient-to-br from-indigo-50 to-white hover:border-indigo-400 rounded-2xl border border-indigo-200 p-5 shadow-md overflow-hidden">
            <div class="profit-3d-glare"></div>
            <div class="relative profit-3d-depth">
                <p class="text-xs font-semibold text-indigo-800">অনুমোদিত মূলধন</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-indigo-900 mt-1">
                    {{ $currency }}<span class="count-up" data-target="{{ $stats['approved_amount'] }}" data-decimals="0">{{ number_format($stats['approved_amount']) }}</span>
                </p>
                <p class="text-[11px] text-indigo-700 font-semibold mt-1">{{ $stats['approved_count'] }} টি সক্রিয় প্যাকেজ &rarr;</p>
            </div>
        </button>

        <button type="button" onclick="navigateMemberSection('my-requests', 'awaiting_payment')"
                style="animation-delay: 240ms"
                class="profit-3d-card animate-3d-enter text-left bg-gradient-to-br from-amber-50 to-white hover:border-amber-400 rounded-2xl border border-amber-200 p-5 shadow-md overflow-hidden">
            <div class="profit-3d-glare"></div>
            <div class="relative profit-3d-depth">
                <p class="text-xs font-semibold text-amber-800">দৈনিক সম্ভাব্য লাভ</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 mt-1">
                    +{{ $currency }}<span class="count-up" data-target="{{ $stats['est_daily_profit'] }}" data-decimals="2">{{ number_format($stats['est_daily_profit'], 2) }}</span>
                </p>
                <p class="text-[11px] text-amber-800 font-semibold mt-1">
                    @if($stats['awaiting_payment'] > 0)
                        {{ $stats['awaiting_payment'] }} টি পেমেন্ট বাকি &rarr;
                    @else
                        প্রতিদিন যুক্ত হবে
                    @endif
                </p>
            </div>
        </button>
    </div>

    <!-- Interactive Growing Profit Graph (3D Styled Chart Card) -->
    <div id="profit-graph" class="profit-3d-scene scroll-mt-24">
        <div class="bg-gradient-to-br from-navy-950 via-navy-900 to-indigo-950 rounded-3xl border border-gold-400/25 shadow-2xl p-6 sm:p-7 text-white relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-gold-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[11px] font-extrabold">
                        <span class="growing-eq flex items-end gap-0.5"><span></span><span></span><span></span><span></span></span>
                        <span>লাইভ গ্রোয়িং প্রফিট গ্রাফ</span>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold mt-2">আপনার বিনিয়োগ ও লাভের বৃদ্ধি (Growth Chart)</h3>
                    <p class="text-xs text-slate-300 mt-0.5" id="chart-subtitle">প্রতিদিনের অর্জিত লাভ ও ১২ মাসের সম্ভাব্য গ্রোথ প্রজেকশন দেখুন</p>
                </div>

                <div class="inline-flex rounded-xl bg-white/10 border border-white/15 p-1 shrink-0">
                    <button type="button" id="tab-earned-chart" onclick="switchProfitChart('earned')"
                            class="px-3.5 py-2 rounded-lg text-xs font-extrabold transition-colors bg-emerald-500 text-white shadow">
                        অর্জিত গ্রোথ
                    </button>
                    <button type="button" id="tab-forecast-chart" onclick="switchProfitChart('forecast')"
                            class="px-3.5 py-2 rounded-lg text-xs font-extrabold transition-colors text-slate-200 hover:bg-white/10">
                        ১২ মাসের প্রজেকশন
                    </button>
                </div>
            </div>

            <div class="relative h-64 sm:h-72 bg-white/5 border border-white/10 rounded-2xl p-3 sm:p-4">
                <canvas id="memberProfitChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 3D Interactive Per-Package Profit Cards -->
    @if($activePackageProfits->isNotEmpty())
        @php
            $cardThemes = [
                'from-emerald-600 via-teal-600 to-cyan-700 shadow-emerald-600/30',
                'from-indigo-600 via-violet-600 to-purple-700 shadow-indigo-600/30',
                'from-amber-500 via-orange-600 to-rose-600 shadow-orange-600/30',
                'from-navy-900 via-slate-800 to-indigo-950 shadow-navy-900/40',
            ];
        @endphp
        <div id="active-packages" class="space-y-4 scroll-mt-24">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-xl font-extrabold text-navy-900">প্যাকেজ অনুযায়ী আপনার আলাদা লাভ (3D Profit Cards)</h3>
                    <p class="text-xs text-slate-500">মাউস ঘুরিয়ে প্রতিটি সক্রিয় প্যাকেজের আলাদা মূলধন, অর্জিত লাভ ও দৈনিক আয় দেখুন</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-extrabold">
                    {{ $activePackageProfits->count() }} টি সক্রিয় প্যাকেজ
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 profit-3d-scene">
                @foreach($activePackageProfits as $pIdx => $item)
                    @php
                        $pReq = $item['request'];
                        $theme = $cardThemes[$pIdx % count($cardThemes)];
                    @endphp
                    <div style="animation-delay: {{ $pIdx * 100 }}ms"
                         class="profit-3d-card profit-shimmer animate-3d-enter rounded-3xl bg-gradient-to-br {{ $theme }} text-white p-6 shadow-2xl border border-white/20 overflow-hidden cursor-pointer flex flex-col justify-between min-h-[260px]">
                        <div class="profit-3d-glare"></div>
                        <!-- Decorative depth orbs -->
                        <div class="absolute -right-10 -top-10 w-36 h-36 rounded-full bg-white/15 blur-2xl pointer-events-none"></div>
                        <div class="absolute -left-10 -bottom-10 w-32 h-32 rounded-full bg-black/15 blur-2xl pointer-events-none"></div>

                        <div class="relative space-y-4">
                            <div class="flex items-start justify-between gap-2 profit-3d-depth">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-sm text-[10px] font-extrabold uppercase tracking-wider">
                                        <span class="growing-eq flex items-end gap-0.5"><span></span><span></span><span></span><span></span></span>
                                        Active Earning
                                    </span>
                                    <h4 class="text-lg font-extrabold mt-1.5 leading-tight">{{ $pReq->package->name ?? 'Package' }}</h4>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-lg bg-white/20 text-[10px] font-bold">
                                        মেয়াদ: {{ $pReq->duration_months ?: 6 }} মাস
                                    </span>
                                </div>
                                <span class="px-2.5 py-1 rounded-xl bg-black/25 text-xs font-extrabold shrink-0">
                                    {{ $pReq->package->roi_label ?? '—' }}
                                </span>
                            </div>

                            <!-- Floating 3D Earned Profit -->
                            <div class="profit-3d-depth-lg rounded-2xl bg-white/15 backdrop-blur-md border border-white/20 p-4">
                                <div class="flex items-center justify-between text-[11px] text-white/85 font-semibold">
                                    <span>এই প্যাকেজের মোট অর্জিত লাভ</span>
                                    @if($item['today'] > 0)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-400 text-navy-950 font-extrabold text-[10px]">
                                            আজ +{{ $currency }}{{ number_format($item['today'], 2) }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-3xl font-extrabold tracking-tight mt-1">
                                    +{{ $currency }}<span class="count-up" data-target="{{ $item['earned'] }}" data-decimals="2">{{ number_format($item['earned'], 2) }}</span>
                                </p>
                            </div>

                            <!-- Key Stats Grid -->
                            <div class="grid grid-cols-3 gap-2 text-center profit-3d-depth">
                                <div class="rounded-xl bg-black/20 p-2">
                                    <p class="text-[10px] text-white/75">মূলধন</p>
                                    <p class="text-xs font-extrabold mt-0.5">{{ $currency }}{{ number_format($pReq->amount) }}</p>
                                </div>
                                <div class="rounded-xl bg-black/20 p-2">
                                    <p class="text-[10px] text-white/75">দৈনিক আয়</p>
                                    <p class="text-xs font-extrabold mt-0.5">+{{ $currency }}{{ number_format($item['est_daily'], 2) }}</p>
                                </div>
                                <div class="rounded-xl bg-black/20 p-2">
                                    <p class="text-[10px] text-white/75">মোট মূল্য</p>
                                    <p class="text-xs font-extrabold mt-0.5">{{ $currency }}{{ number_format($item['total_value']) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Progress + Actions -->
                        <div class="relative mt-4 pt-3 border-t border-white/20 space-y-2.5 profit-3d-depth">
                            <div>
                                <div class="flex justify-between text-[10px] font-bold text-white/90 mb-1">
                                    <span>লাভ প্রদত্ত দিন: {{ $item['days'] }} দিন</span>
                                    <span>মাসিক লক্ষ্য: {{ $currency }}{{ number_format($item['est_monthly']) }}</span>
                                </div>
                                <div class="w-full h-1.5 bg-black/25 rounded-full overflow-hidden">
                                    <div class="grow-progress h-full bg-white rounded-full transition-all duration-1000 ease-out" data-width="{{ max(4, $item['cycle_percent']) }}%" style="width: 0%"></div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-[11px]">
                                <span class="font-mono opacity-80">{{ $pReq->receipt_number }}</span>
                                <a href="{{ route('receipt.show', $pReq) }}" target="_blank"
                                   class="px-3 py-1 rounded-lg bg-white/20 hover:bg-white/30 font-extrabold transition-colors">
                                    রসিদ ↗
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Inspire Investor to Invest More Card -->
    @if(!empty($suggestedUpgradePackage))
        @php
            $upgradeSample = max(50000, (float) $suggestedUpgradePackage->min_amount);
            $upgradeDaily = round(($upgradeSample * (((float) $suggestedUpgradePackage->min_roi + (float) $suggestedUpgradePackage->max_roi) / 2)) / 100 / 30, 2);
            $upgradeMonthly = round($upgradeDaily * 30);
        @endphp
        <div class="rounded-3xl bg-white border-2 border-indigo-200 shadow-sm p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="inline-block px-3 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[11px] font-extrabold">
                    🚀 আয় আরও বাড়ানোর সুযোগ
                </span>
                <h3 class="text-lg font-extrabold text-navy-900">
                    {{ $suggestedUpgradePackage->name }} ({{ $suggestedUpgradePackage->roi_label }}) নিয়ে আপনার দৈনিক আয় বাড়ান!
                </h3>
                <p class="text-xs sm:text-sm text-slate-600">
                    যেমন {{ $currency }}{{ number_format($upgradeSample) }} অতিরিক্ত বিনিয়োগে গড়ে প্রতিদিন প্রায় <strong class="text-emerald-700">+{{ $currency }}{{ number_format($upgradeDaily, 2) }}</strong> (মাসে প্রায় <strong class="text-emerald-700">{{ $currency }}{{ number_format($upgradeMonthly) }}</strong>) বাড়তি লাভ পাবেন।
                </p>
            </div>
            <button type="button" onclick="selectUpgradePackage({{ $suggestedUpgradePackage->id }}, {{ $upgradeSample }})"
                    class="shrink-0 px-5 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm shadow transition-colors">
                এই প্যাকেজটি বেছে নিন &rarr;
            </button>
        </div>
    @endif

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

            <div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 text-xs font-bold">
                ⚠️ বিনিয়োগের ন্যূনতম মেয়াদ <strong>৬ মাস</strong> (Minimum 6 months lock-in period)।
            </div>

            <form action="{{ route('investor.request-package') }}" method="POST" class="mt-4 space-y-4">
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

                <div>
                    <label for="duration_months" class="block text-sm font-semibold text-slate-700 mb-1.5">বিনিয়োগের মেয়াদ (সর্বনিম্ন ৬ মাস) *</label>
                    <select id="duration_months" name="duration_months" required onchange="updatePortalRoiPreview()"
                            class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm font-bold text-navy-900 focus:border-navy-900 outline-none bg-white">
                        @foreach([6 => '৬ মাস (সর্বনিম্ন / Minimum)', 9 => '৯ মাস', 12 => '১২ মাস (১ বছর)', 18 => '১৮ মাস', 24 => '২৪ মাস (২ বছর)'] as $dVal => $dLabel)
                            <option value="{{ $dVal }}" {{ (int) old('duration_months', 6) === $dVal ? 'selected' : '' }}>{{ $dLabel }}</option>
                        @endforeach
                    </select>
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

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 cursor-pointer">
                    <input type="checkbox" name="accept_min_term" value="1" required {{ old('accept_min_term') ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-navy-900 focus:ring-navy-900">
                    <span>আমি সম্মত যে আমার এই বিনিয়োগ <strong>সর্বনিম্ন ৬ মাসের</strong> জন্য থাকবে (I agree to the minimum 6-month investment term)।</span>
                </label>

                <button type="submit" class="w-full py-3.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-extrabold text-sm shadow transition-colors">
                    অ্যাডমিনের কাছে রিকোয়েস্ট পাঠান
                </button>
            </form>
        </div>

        <!-- Right: My Package Requests as Expandable List -->
        <div id="my-requests" class="xl:col-span-7 space-y-4 scroll-mt-24">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h3 class="text-xl font-extrabold text-navy-900">আমার প্যাকেজ রিকোয়েস্টসমূহ</h3>
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach(['all' => 'সবগুলো', 'pending' => 'অপেক্ষমান', 'awaiting_payment' => 'পেমেন্ট করুন', 'payment_submitted' => 'যাচাই চলছে', 'approved' => 'অনুমোদিত'] as $fKey => $fLabel)
                        <button type="button" data-filter="{{ $fKey }}" onclick="filterRequests('{{ $fKey }}')"
                                class="filter-tab px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $fKey === 'all' ? 'bg-navy-900 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100' }}">
                            {{ $fLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            @if($requests->count() > 1)
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="toggleAllMemberRequests(true)" class="text-[11px] font-bold text-navy-900 hover:underline">সব খুলুন (Expand All)</button>
                    <span class="text-slate-300">|</span>
                    <button type="button" onclick="toggleAllMemberRequests(false)" class="text-[11px] font-bold text-slate-500 hover:underline">সব বন্ধ করুন (Collapse All)</button>
                </div>
            @endif

            <div class="space-y-3">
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
                        'contacted' => 'যোগাযোগ হয়েছে',
                        'awaiting_payment' => 'পেমেন্ট করুন',
                        'payment_submitted' => 'যাচাই চলছে',
                        'approved' => 'অনুমোদিত',
                        'rejected' => 'বাতিল',
                    ];
                    $stepIndex = match($req->status) {
                        'pending' => 1,
                        'contacted', 'awaiting_payment' => 2,
                        'payment_submitted' => 3,
                        'approved' => 4,
                        default => 0,
                    };
                    $sentOptions = collect($req->sent_payment_option_ids ?? [])
                        ->map(fn ($id) => ($paymentOptionsMap ?? collect())->get($id))
                        ->filter()
                        ->values();

                    // Also split manual/legacy multi-block payment instructions into separate cards
                    $manualCards = collect();
                    if ($sentOptions->isEmpty() && !empty($req->payment_instructions)) {
                        $blocks = array_values(array_filter(array_map('trim', preg_split('/\r?\n\s*\r?\n/', $req->payment_instructions))));
                        $manualCards = collect($blocks)->map(function ($block) {
                            $lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $block))));
                            return [
                                'name' => $lines[0] ?? 'Payment Method',
                                'details' => count($lines) > 1 ? implode("\n", array_slice($lines, 1)) : $block,
                            ];
                        });
                    }

                    $displayMethodCards = $sentOptions->isNotEmpty()
                        ? $sentOptions->map(fn ($o) => ['id' => $o->id, 'name' => $o->name, 'type' => $o->type, 'details' => $o->details])
                        : $manualCards->values()->map(fn ($m, $i) => ['id' => 'm' . $i, 'name' => $m['name'], 'type' => 'bank', 'details' => $m['details']]);

                    $hasMultipleOptions = $displayMethodCards->count() > 1;
                    $defaultMethod = $req->payment_method
                        ?: ($displayMethodCards->first()['name'] ?? 'Payment');
                    $reqEarnedProfit = (float) $req->dailyProfits->sum('amount');
                @endphp
                <div data-req-status="{{ $req->status }}" class="req-card bg-white rounded-2xl border border-slate-200 hover:border-slate-300 shadow-sm transition-all overflow-hidden">
                    <!-- Compact List Row Header (Click to Expand) -->
                    <button type="button" onclick="toggleMemberRequest({{ $req->id }})"
                            class="w-full px-5 py-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 text-left hover:bg-slate-50 transition-colors">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-extrabold text-navy-900 text-sm sm:text-base truncate">{{ $req->package->name ?? 'Package' }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $statusColors[$req->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $statusLabels[$req->status] ?? $req->status }}
                                </span>
                                @if($req->status === 'approved')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                        লাভ: +{{ $currency }}{{ number_format($reqEarnedProfit, 2) }}
                                    </span>
                                @endif
                                @if($req->receipt_number)
                                    <span class="hidden sm:inline-block font-mono text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded border border-emerald-200">{{ $req->receipt_number }}</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                মেয়াদ: <span class="font-bold text-slate-700">{{ $req->duration_months ?: 6 }} মাস</span>
                                &bull; {{ $req->created_at->format('d M Y, h:i A') }}
                                @if($displayMethodCards->isNotEmpty())
                                    &bull; {{ $displayMethodCards->count() }} টি পেমেন্ট মাধ্যম
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <div class="text-right">
                                <p class="text-sm sm:text-base font-extrabold text-navy-900">{{ $currency }}{{ number_format($req->amount, 2) }}</p>
                                @if($stepIndex > 0)
                                    <p class="text-[10px] font-bold text-emerald-700">ধাপ {{ $stepIndex }}/4</p>
                                @endif
                            </div>
                            <span id="member-chevron-{{ $req->id }}" class="member-chevron w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center transition-transform duration-200">
                                &#9662;
                            </span>
                        </div>
                    </button>

                    <!-- Expandable Body -->
                    <div id="member-req-body-{{ $req->id }}" class="member-req-body hidden px-5 pb-5 pt-3 border-t border-slate-100 space-y-4 bg-white">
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

                        @if($req->member_note)
                            <p class="text-xs text-slate-600 bg-slate-50 p-3 rounded-xl"><span class="font-bold">আপনার নোট:</span> {{ $req->member_note }}</p>
                        @endif

                        <!-- Separate Payment Method Cards -->
                        @if($displayMethodCards->isNotEmpty())
                            <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-xs font-extrabold text-amber-950 uppercase tracking-wide">
                                        {{ $hasMultipleOptions ? '🏦 ১. যে মাধ্যমে পেমেন্ট করবেন তার কার্ড নির্বাচন করুন ও তথ্য কপি করুন' : '🏦 ১. এই পেমেন্ট তথ্যে টাকা পাঠান ও কপি করুন' }}
                                    </p>
                                    @if($hasMultipleOptions)
                                        <span class="text-[11px] font-semibold text-amber-800">{{ $displayMethodCards->count() }} টি অপশন</span>
                                    @endif
                                </div>

                                <div class="grid grid-cols-1 {{ $hasMultipleOptions ? 'sm:grid-cols-2' : '' }} gap-3">
                                    @foreach($displayMethodCards as $oIdx => $card)
                                        @php
                                            $isSelected = !$hasMultipleOptions || $defaultMethod === $card['name'] || ($oIdx === 0 && !$req->payment_method);
                                            $optBadge = [
                                                'bkash' => 'bg-pink-600 text-white',
                                                'nagad' => 'bg-orange-600 text-white',
                                                'rocket' => 'bg-purple-600 text-white',
                                                'bank' => 'bg-sky-700 text-white',
                                                'cash' => 'bg-emerald-700 text-white',
                                                'other' => 'bg-slate-700 text-white',
                                            ][$card['type']] ?? 'bg-slate-700 text-white';
                                        @endphp
                                        <div data-pay-opt-card="{{ $req->id }}"
                                             data-opt-name="{{ $card['name'] }}"
                                             @if($hasMultipleOptions) onclick="selectPaymentOption({{ $req->id }}, @js($card['name']), this)" @endif
                                             class="pay-opt-card-{{ $req->id }} {{ $hasMultipleOptions ? 'cursor-pointer' : '' }} rounded-2xl p-3.5 bg-white border-2 transition-all space-y-2 {{ $isSelected ? 'border-emerald-500 ring-2 ring-emerald-200 shadow-md' : 'border-slate-200 hover:border-amber-400' }}">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold uppercase {{ $optBadge }}">
                                                    {{ $card['type'] }}
                                                </span>
                                                <span class="pay-opt-check text-[11px] font-extrabold text-emerald-700 {{ $isSelected ? '' : 'hidden' }}">
                                                    ✓ {{ $hasMultipleOptions ? 'নির্বাচিত' : 'নির্ধারিত মাধ্যম' }}
                                                </span>
                                            </div>
                                            <p class="text-sm font-extrabold text-navy-900">{{ $card['name'] }}</p>
                                            <div id="opt-details-{{ $req->id }}-{{ $card['id'] }}" class="text-xs font-semibold text-slate-700 whitespace-pre-line leading-relaxed bg-slate-50 rounded-xl p-2.5 border border-slate-100">{{ $card['details'] }}</div>
                                            <button type="button" onclick="event.stopPropagation(); copyPaymentInfo('opt-details-{{ $req->id }}-{{ $card['id'] }}', this)"
                                                    class="w-full py-1.5 rounded-lg bg-slate-100 hover:bg-navy-900 hover:text-white text-slate-800 text-[11px] font-bold transition-colors">
                                                তথ্য কপি করুন (Copy Details)
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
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
                            <form id="pay-form-{{ $req->id }}" action="{{ route('investor.confirm-payment', $req) }}" method="POST" enctype="multipart/form-data"
                                  class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                                @csrf

                                <input type="hidden" id="selected-method-{{ $req->id }}" name="payment_method" value="{{ $defaultMethod }}">
                                <div class="flex items-center justify-between text-xs bg-white px-3 py-2 rounded-xl border border-slate-200">
                                    <span class="text-slate-500 font-semibold">{{ $hasMultipleOptions ? 'নির্বাচিত পেমেন্ট মাধ্যম:' : 'নির্ধারিত পেমেন্ট মাধ্যম:' }}</span>
                                    <span id="selected-method-label-{{ $req->id }}" class="font-extrabold text-emerald-700">{{ $defaultMethod }}</span>
                                </div>

                                <div class="p-3.5 rounded-xl bg-white border-2 border-dashed border-emerald-300 space-y-1.5">
                                    <label class="block text-xs font-extrabold text-navy-900">
                                        পেমেন্ট রসিদ বা স্ক্রিনশট আপলোড করুন (Image / PDF) *
                                    </label>
                                    <input name="member_payment_proof" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                           {{ !$req->member_payment_proof_path ? 'required' : '' }}
                                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-emerald-600 file:text-white cursor-pointer">
                                    <p class="text-[11px] text-slate-500">শুধু রসিদ/স্ক্রিনশট দিলেই হবে — আর কিছু লেখা বাধ্যতামূলক নয়।</p>
                                </div>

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
                                    ✓ {{ $req->status === 'payment_submitted' ? 'পেমেন্ট রসিদ আপডেট করুন' : 'পেমেন্ট রসিদ জমা দিন' }}
                                </button>
                            </form>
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
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    আপনি এখনো কোনো প্যাকেজ রিকোয়েস্ট পাঠাননি।
                </div>
            @endforelse
            </div>
        </div>
    </div>

    <!-- Referral Code, Share Link & Commission Center -->
    @php
        $myRefUrl = route('investor.register', ['ref' => $user->referral_code]);
        $refWaShare = urlencode("স্যার, {$settings['brand_name']} এ বিনিয়োগ ও নিয়মিত আয়ের জন্য আমার রেফারেল লিংক দিয়ে রেজিস্ট্রেশন করুন: {$myRefUrl} (কোড: {$user->referral_code})");
    @endphp
    <div id="referral-section" class="space-y-4 scroll-mt-24">
        <div class="relative overflow-hidden bg-gradient-to-br from-indigo-950 via-navy-900 to-purple-950 text-white rounded-3xl p-6 sm:p-7 shadow-xl border border-amber-400/30">
            <div class="absolute -right-12 -top-12 w-48 h-48 rounded-full bg-amber-400/15 blur-3xl pointer-events-none"></div>
            <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
                <div class="lg:col-span-7 space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-0.5 rounded-full bg-amber-400 text-navy-950 text-[11px] font-extrabold">
                            রেফারেল ও টিম আয় সিস্টেম
                        </span>
                        @if($user->referrer)
                            <span class="px-3 py-0.5 rounded-full bg-white/10 text-emerald-300 text-[11px] font-bold">
                                স্পন্সর: {{ $user->referrer->name }} ({{ $user->referrer->referral_code }})
                            </span>
                        @endif
                    </div>
                    <h3 class="text-xl sm:text-2xl font-extrabold">আপনার রেফারেল কোড শেয়ার করে কমিশন আয় করুন</h3>
                    <p class="text-xs sm:text-sm text-slate-300">
                        নতুন ইনভেস্টর আপনার রেফারেল কোড ছাড়া রেজিস্ট্রেশন করতে পারবেন না। অনুমোদিত বিনিয়োগে মূল টাকার উপর <strong>এককালীন</strong> এবং তাদের বিনিয়োগ লাভের উপর <strong>মাসিক</strong> রেফারেল কমিশন পাবেন।
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div class="bg-white/10 border border-white/20 rounded-2xl p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[10px] text-amber-300 font-bold block uppercase">আপনার রেফারেল কোড</span>
                                <span id="my-ref-code" class="font-mono text-base sm:text-lg font-extrabold tracking-wider text-white">{{ $user->referral_code }}</span>
                            </div>
                            <button type="button" onclick="copyTextValue('my-ref-code', this)"
                                    class="px-3 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 text-xs font-extrabold shrink-0">
                                কপি
                            </button>
                        </div>
                        <div class="bg-white/10 border border-white/20 rounded-2xl p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <span class="text-[10px] text-emerald-300 font-bold block uppercase">ডিরেক্ট রেফারেল লিংক</span>
                                <span id="my-ref-link" class="text-[11px] font-semibold text-slate-100 block truncate">{{ $myRefUrl }}</span>
                            </div>
                            <button type="button" onclick="copyTextValue('my-ref-link', this)"
                                    class="px-3 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-extrabold shrink-0">
                                লিংক কপি
                            </button>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-3">
                    <div class="grid grid-cols-3 gap-2.5 text-center">
                        <div class="bg-white/10 rounded-2xl p-3 border border-white/15">
                            <p class="text-[10px] text-slate-300 font-bold">ডিরেক্ট টিম</p>
                            <p class="text-xl font-extrabold text-white mt-0.5">{{ $stats['direct_referrals_count'] ?? 0 }}</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-3 border border-white/15">
                            <p class="text-[10px] text-amber-200 font-bold">এককালীন (বিনিয়োগ)</p>
                            <p class="text-sm sm:text-base font-extrabold text-amber-300 mt-1">{{ $currency }}{{ number_format($stats['team_comm_total'] ?? 0, 2) }}</p>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-3 border border-white/15">
                            <p class="text-[10px] text-emerald-200 font-bold">মাসিক (লাভের উপর)</p>
                            <p class="text-sm sm:text-base font-extrabold text-emerald-300 mt-1">{{ $currency }}{{ number_format($stats['referral_comm_total'] ?? 0, 2) }}</p>
                        </div>
                    </div>
                    <a href="https://wa.me/?text={{ $refWaShare }}" target="_blank" rel="noopener"
                       class="block w-full text-center py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-xs sm:text-sm shadow transition-colors">
                        WhatsApp এ রেফারেল লিংক শেয়ার করুন
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <!-- Direct Referrals -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <h4 class="font-extrabold text-navy-900 text-sm">আমার সরাসরি রেফারেল টিম ({{ $directReferrals->count() }})</h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 uppercase">
                                <th class="py-2.5 px-4 font-bold">মেম্বার</th>
                                <th class="py-2.5 px-4 font-bold">কোড</th>
                                <th class="py-2.5 px-4 font-bold text-right">বিনিয়োগ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($directReferrals as $ref)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-2.5 px-4">
                                        <p class="font-bold text-navy-900">{{ $ref->name }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $ref->created_at->format('d M Y') }}</p>
                                    </td>
                                    <td class="py-2.5 px-4 font-mono font-bold text-indigo-700">{{ $ref->referral_code }}</td>
                                    <td class="py-2.5 px-4 text-right font-extrabold text-emerald-700">{{ $currency }}{{ number_format((float) ($ref->approved_invested ?? 0)) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-slate-500">এখনো কেউ আপনার রেফারেল কোডে জয়েন করেনি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Commission Earnings Ledger -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                    <h4 class="font-extrabold text-navy-900 text-sm">রেফারেল ও টিম কমিশন লগ</h4>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 font-extrabold text-[11px]">
                        মোট: {{ $currency }}{{ number_format($stats['commission_balance'] ?? 0, 2) }}
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 text-slate-600 uppercase">
                                <th class="py-2.5 px-4 font-bold">ধরন / লেভেল</th>
                                <th class="py-2.5 px-4 font-bold">সদস্য</th>
                                <th class="py-2.5 px-4 font-bold text-right">কমিশন</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentCommissions as $comm)
                                <tr class="hover:bg-amber-50/40">
                                    <td class="py-2.5 px-4">
                                        <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $comm->payout_type === 'referral' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                            {{ $comm->payout_type === 'referral' ? 'মাসিক লাভ' : 'এককালীন' }} L{{ $comm->level }} ({{ number_format($comm->percentage, 2) }}%)
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-4">
                                        <p class="font-bold text-navy-900">{{ $comm->sourceUser->name ?? 'Member' }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $comm->created_at->format('d M Y') }}</p>
                                    </td>
                                    <td class="py-2.5 px-4 text-right font-extrabold text-emerald-700">+{{ $currency }}{{ number_format($comm->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-slate-500">এখনো কোনো কমিশন অর্জিত হয়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Profit History Ledger -->
    <div id="profit-history" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden scroll-mt-24">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-lg font-extrabold text-navy-900">দৈনিক লাভের হিসাব (Daily Profit History)</h3>
                <p class="text-xs text-slate-500">আপনার অনুমোদিত প্যাকেজ থেকে প্রতিদিন যুক্ত হওয়া লাভের তালিকা</p>
            </div>
            <span class="px-3.5 py-1.5 rounded-xl bg-emerald-100 text-emerald-800 text-xs font-extrabold">
                মোট লাভ: {{ $currency }}{{ number_format($stats['profit_balance'], 2) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <th class="py-3 px-5 font-bold">তারিখ (Date)</th>
                        <th class="py-3 px-5 font-bold">প্যাকেজ</th>
                        <th class="py-3 px-5 font-bold text-right">দৈনিক হার</th>
                        <th class="py-3 px-5 font-bold text-right">যুক্ত হওয়া লাভ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dailyProfits as $dp)
                        <tr class="hover:bg-emerald-50/40">
                            <td class="py-3 px-5 font-mono text-xs font-semibold text-slate-700">{{ $dp->profit_date->format('d M Y') }}</td>
                            <td class="py-3 px-5 font-bold text-navy-900">{{ $dp->packageRequest->package->name ?? 'Package' }}</td>
                            <td class="py-3 px-5 text-right font-mono text-xs text-slate-600">{{ number_format($dp->daily_rate, 3) }}%</td>
                            <td class="py-3 px-5 text-right font-extrabold text-emerald-700">+{{ $currency }}{{ number_format($dp->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500 text-xs">
                                এখনো কোনো দৈনিক লাভ যুক্ত হয়নি। আপনার বিনিয়োগ অনুমোদিত হওয়ার পর থেকে প্রতিদিন স্বয়ংক্রিয়ভাবে লাভ যুক্ত হবে।
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const portalCurrency = @json($currency);

    function copyTextValue(elId, btn) {
        const text = document.getElementById(elId)?.textContent?.trim() || '';
        if (!text) return;
        navigator.clipboard?.writeText(text);
        if (btn) {
            const orig = btn.textContent;
            btn.textContent = '✓ কপি হয়েছে';
            setTimeout(() => btn.textContent = orig, 1500);
        }
    }
    const earnedLabels = @json($profitChartLabels);
    const earnedDaily = @json($profitChartDaily);
    const earnedCum = @json($profitChartCumulative);
    const forecastLabels = @json($forecastLabels);
    const forecastValues = @json($forecastValues);
    const forecastProfits = @json($forecastProfits);
    let profitChartInstance = null;

    function renderProfitChart(mode) {
        const canvas = document.getElementById('memberProfitChart');
        if (!canvas || typeof Chart === 'undefined') return;
        const ctx = canvas.getContext('2d');

        if (profitChartInstance) profitChartInstance.destroy();

        const emeraldGrad = ctx.createLinearGradient(0, 0, 0, 260);
        emeraldGrad.addColorStop(0, 'rgba(16, 185, 129, 0.55)');
        emeraldGrad.addColorStop(1, 'rgba(16, 185, 129, 0.02)');

        const goldGrad = ctx.createLinearGradient(0, 0, 0, 260);
        goldGrad.addColorStop(0, 'rgba(251, 191, 36, 0.50)');
        goldGrad.addColorStop(1, 'rgba(251, 191, 36, 0.02)');

        if (mode === 'earned' && earnedLabels.length > 0) {
            profitChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: earnedLabels,
                    datasets: [
                        {
                            label: `মোট অর্জিত লাভ (${portalCurrency})`,
                            data: earnedCum,
                            borderColor: '#34d399',
                            backgroundColor: emeraldGrad,
                            borderWidth: 3,
                            tension: 0.38,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#fbbf24',
                            pointBorderColor: '#0b1d3a',
                            pointBorderWidth: 2,
                        },
                        {
                            type: 'bar',
                            label: `দৈনিক লাভ (${portalCurrency})`,
                            data: earnedDaily,
                            backgroundColor: 'rgba(251, 191, 36, 0.65)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: 'easeOutQuart' },
                    plugins: { legend: { labels: { color: '#e2e8f0', font: { size: 11 } } } },
                    scales: {
                        x: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.06)' } },
                        y: { beginAtZero: true, ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.08)' } }
                    }
                }
            });
        } else {
            profitChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: forecastLabels,
                    datasets: [
                        {
                            label: `মোট সম্পদ: মূলধন + লাভ (${portalCurrency})`,
                            data: forecastValues,
                            borderColor: '#fbbf24',
                            backgroundColor: goldGrad,
                            borderWidth: 3,
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#34d399',
                        },
                        {
                            type: 'bar',
                            label: `সম্ভাব্য ক্রমবর্ধমান লাভ (${portalCurrency})`,
                            data: forecastProfits,
                            backgroundColor: 'rgba(52, 211, 153, 0.55)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 1000, easing: 'easeOutQuart' },
                    plugins: { legend: { labels: { color: '#e2e8f0', font: { size: 11 } } } },
                    scales: {
                        x: { ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.06)' } },
                        y: { beginAtZero: true, ticks: { color: '#cbd5e1' }, grid: { color: 'rgba(255,255,255,0.08)' } }
                    }
                }
            });
        }
    }

    function switchProfitChart(mode) {
        const earnedBtn = document.getElementById('tab-earned-chart');
        const forecastBtn = document.getElementById('tab-forecast-chart');
        const subtitle = document.getElementById('chart-subtitle');
        const isEarned = mode === 'earned';

        earnedBtn.classList.toggle('bg-emerald-500', isEarned);
        earnedBtn.classList.toggle('text-white', isEarned);
        earnedBtn.classList.toggle('shadow', isEarned);
        earnedBtn.classList.toggle('text-slate-200', !isEarned);

        forecastBtn.classList.toggle('bg-amber-400', !isEarned);
        forecastBtn.classList.toggle('text-navy-950', !isEarned);
        forecastBtn.classList.toggle('shadow', !isEarned);
        forecastBtn.classList.toggle('text-slate-200', isEarned);

        if (subtitle) {
            subtitle.textContent = isEarned
                ? (earnedLabels.length ? 'আপনার প্রতিদিনের অর্জিত ও মোট লাভের বাস্তব বৃদ্ধি' : 'এখনো দৈনিক লাভ যুক্ত হয়নি — সম্ভাব্য ১২ মাসের গ্রোথ দেখানো হচ্ছে')
                : 'বর্তমান বিনিয়োগের ওপর ভিত্তি করে আগামী ১২ মাসের সম্ভাব্য বৃদ্ধি';
        }
        renderProfitChart(mode);
    }

    // Animated Count-Up Numbers & Smooth Growing Progress Bars
    function animateCountUps() {
        document.querySelectorAll('.count-up').forEach(el => {
            const target = parseFloat(el.dataset.target || 0);
            const decimals = parseInt(el.dataset.decimals || 0, 10);
            if (!target || target <= 0) return;

            const duration = 900;
            const start = performance.now();

            function tick(now) {
                const progress = Math.min(1, (now - start) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const val = target * eased;
                el.textContent = val.toLocaleString('en-IN', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                });
                if (progress < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });

        setTimeout(() => {
            document.querySelectorAll('.grow-progress').forEach(bar => {
                bar.style.width = bar.dataset.width || '0%';
            });
        }, 120);
    }

    switchProfitChart(earnedLabels.length > 0 ? 'earned' : 'forecast');
    animateCountUps();

    function selectUpgradePackage(pkgId, amount) {
        const select = document.getElementById('investment_package_id');
        const amtInput = document.getElementById('amount');
        if (select) select.value = pkgId;
        if (amtInput && amount > 0) amtInput.value = amount;
        updatePortalRoiPreview();
        navigateMemberSection('new-request');
    }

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
        const months = Math.max(6, parseInt(document.getElementById('duration_months')?.value || 6, 10));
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
            yearlyOut.textContent = `${months} মাসে সম্ভাব্য মোট লাভ: ${portalCurrency}${(minMonthly * months).toLocaleString('en-IN')} – ${portalCurrency}${(maxMonthly * months).toLocaleString('en-IN')}`;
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

    function toggleMemberRequest(reqId) {
        const body = document.getElementById(`member-req-body-${reqId}`);
        const chevron = document.getElementById(`member-chevron-${reqId}`);
        if (!body) return;
        const isHidden = body.classList.toggle('hidden');
        if (chevron) chevron.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(180deg)';
    }

    function toggleAllMemberRequests(expand) {
        document.querySelectorAll('.member-req-body').forEach(body => {
            body.classList.toggle('hidden', !expand);
        });
        document.querySelectorAll('.member-chevron').forEach(chev => {
            chev.style.transform = expand ? 'rotate(180deg)' : 'rotate(0deg)';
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

    // Interactive 3D Parallax Tilt + Dynamic Glare for Profit Cards
    document.querySelectorAll('.profit-3d-card').forEach(card => {
        card.addEventListener('pointermove', function (e) {
            if (e.pointerType !== 'mouse') return;
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -9;
            const rotateY = ((x - centerX) / centerX) * 9;

            card.style.transform = `rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) scale3d(1.02, 1.02, 1.02)`;
            card.style.setProperty('--gx', `${((x / rect.width) * 100).toFixed(1)}%`);
            card.style.setProperty('--gy', `${((y / rect.height) * 100).toFixed(1)}%`);
        });

        card.addEventListener('pointerleave', function () {
            card.style.transform = 'rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
        });
    });
</script>
@endpush
