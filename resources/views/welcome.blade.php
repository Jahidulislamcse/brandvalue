@extends('layouts.public')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
    $waMessage = urlencode($settings['whatsapp_message'] ?? 'Hello!');
    $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : route('contact.index');
@endphp

<!-- Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-navy-800 text-white py-16 sm:py-24">
    <div class="absolute inset-0 opacity-20 pointer-events-none" style="background-image: radial-gradient(circle at 20% 20%, #fbbf24 0%, transparent 40%), radial-gradient(circle at 80% 80%, #3b82f6 0%, transparent 45%);"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/15 border border-gold-400/30 text-gold-400 text-xs sm:text-sm font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>{{ $settings['hero_badge'] ?? 'PSP & PSH Entrepreneur Project' }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $settings['hero_headline'] ?? 'Smart Investment & Share Growth' }}
                </h1>

                <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                    {{ $settings['hero_description'] ?? '' }}
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="#packages" class="px-6 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-bold text-sm sm:text-base shadow-lg shadow-gold-500/20 transition-all">
                        Explore Investment Plan
                    </a>
                    <a href="{{ route('contact.index') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm sm:text-base transition-all">
                        Send Message / Attachment
                    </a>
                    @if($waNumber)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-6 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-semibold text-sm sm:text-base shadow-lg transition-all">
                            WhatsApp Inquiry
                        </a>
                    @endif
                </div>
            </div>

            <!-- Live Portfolio Summary Card -->
            <div class="lg:col-span-5">
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-6 shadow-2xl space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-gold-400 font-semibold">Live Platform Overview</p>
                            <h2 class="text-lg font-bold text-white mt-0.5">{{ $settings['project_title'] ?? 'PSP & PSH' }}</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-500/20 text-emerald-300 text-xs font-semibold">Active</span>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-navy-950/60 rounded-xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">Portfolio Companies</p>
                            <p class="text-2xl font-extrabold text-white mt-1">{{ $companies->count() }}</p>
                        </div>
                        <div class="bg-navy-950/60 rounded-xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">Total Shares Sold</p>
                            <p class="text-2xl font-extrabold text-gold-400 mt-1">{{ number_format($companies->sum('shares_sold')) }}</p>
                        </div>
                        <div class="bg-navy-950/60 rounded-xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">Investment Tiers</p>
                            <p class="text-2xl font-extrabold text-white mt-1">{{ $packages->count() }}</p>
                        </div>
                        <div class="bg-navy-950/60 rounded-xl p-4 border border-white/10">
                            <p class="text-xs text-slate-400">Leadership Ranks</p>
                            <p class="text-2xl font-extrabold text-emerald-400 mt-1">{{ $ranks->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Companies & Share Performance -->
<section id="companies" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">Share Market</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-2">
                {{ $settings['companies_section_title'] ?? 'Portfolio Companies & Share Growth' }}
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
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                @if($company->sector)
                                    <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">{{ $company->sector }}</span>
                                @endif
                                <h3 class="text-xl font-bold text-navy-900 mt-1">{{ $company->name }}</h3>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $company->growth_percent >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $company->growth_percent >= 0 ? '+' : '' }}{{ number_format($company->growth_percent, 2) }}%
                            </span>
                        </div>

                        @if($company->description)
                            <p class="text-sm text-slate-600 mt-3">{{ $company->description }}</p>
                        @endif
                    </div>

                    <div class="mt-6 pt-5 border-t border-slate-100 space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-500">Share Value</p>
                                <p class="text-lg font-extrabold text-navy-900">{{ $currency }}{{ number_format($company->share_value, 2) }}</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3">
                                <p class="text-xs text-slate-500">Shares Sold</p>
                                <p class="text-lg font-extrabold text-navy-900">{{ number_format($company->shares_sold) }}</p>
                            </div>
                        </div>

                        @if($company->total_shares > 0)
                            <div>
                                <div class="flex justify-between text-xs font-semibold text-slate-600 mb-1.5">
                                    <span>Sold Progress</span>
                                    <span>{{ $company->sold_percent }}% ({{ number_format($company->shares_sold) }} / {{ number_format($company->total_shares) }})</span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-navy-900 to-gold-500 rounded-full" style="width: {{ $company->sold_percent }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Section 1: Investment Packages & Monthly ROI -->
<section id="packages" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="mb-8">
        <div class="inline-block bg-navy-900 text-white px-5 py-2.5 rounded-r-full border-l-4 border-gold-400 shadow">
            <h2 class="text-lg sm:text-xl font-bold">{{ $settings['packages_section_title'] ?? '১. ইনভেস্টমেন্ট প্যাকেজ এবং মাসিক আর.ও.আই (Monthly ROI)' }}</h2>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-navy-900 text-white text-sm">
                        <th class="py-4 px-6 font-bold">প্যাকেজ (Package)</th>
                        <th class="py-4 px-6 font-bold">বিনিয়োগ সীমা (Investment Range)</th>
                        <th class="py-4 px-6 font-bold">মাসিক আর.ও.আই (Monthly ROI)</th>
                        <th class="py-4 px-6 font-bold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm sm:text-base">
                    @forelse($packages as $pkg)
                        <tr class="hover:bg-amber-50/50 transition-colors {{ $pkg->is_featured ? 'bg-amber-50/30' : '' }}">
                            <td class="py-4 px-6 font-bold text-navy-900">
                                <div class="flex items-center gap-2">
                                    <span>{{ $pkg->name }}</span>
                                    @if($pkg->is_featured)
                                        <span class="px-2 py-0.5 text-[11px] rounded-full bg-gold-500 text-navy-950 font-bold">Popular</span>
                                    @endif
                                </div>
                                @if($pkg->description)
                                    <p class="text-xs font-normal text-slate-500 mt-1">{{ $pkg->description }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-700">{{ $pkg->range_label }}</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex px-3 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold">
                                    {{ $pkg->roi_label }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="#calculator" onclick="selectPackageAmount({{ (float) $pkg->min_amount }})" class="inline-flex items-center px-3.5 py-1.5 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold transition-colors">
                                    Calculate
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500">No packages configured.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Interactive ROI Calculator -->
<section id="calculator" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
    <div class="bg-gradient-to-br from-navy-900 to-navy-800 rounded-2xl p-6 sm:p-8 text-white shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-5 space-y-2">
                <span class="text-xs uppercase tracking-wider text-gold-400 font-bold">Interactive Estimator</span>
                <h3 class="text-2xl font-extrabold">Monthly ROI Calculator</h3>
                <p class="text-sm text-slate-300">Enter your planned investment amount to automatically match a package and preview estimated monthly and total returns.</p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="calc-amount" class="block text-xs font-semibold text-slate-300 mb-1.5">Investment Amount ({{ $currency }})</label>
                    <input id="calc-amount" type="number" min="0" step="500" value="50000"
                           class="w-full px-4 py-3 rounded-xl bg-navy-950 border border-white/20 text-white font-bold focus:outline-none focus:border-gold-400">
                </div>
                <div>
                    <label for="calc-months" class="block text-xs font-semibold text-slate-300 mb-1.5">Duration (Months)</label>
                    <input id="calc-months" type="number" min="1" max="60" value="6"
                           class="w-full px-4 py-3 rounded-xl bg-navy-950 border border-white/20 text-white font-bold focus:outline-none focus:border-gold-400">
                </div>
                <div class="bg-white/10 rounded-xl p-3.5 border border-white/15">
                    <p class="text-[11px] text-gold-400 font-semibold" id="calc-pkg-name">Matched Package</p>
                    <p class="text-base font-extrabold text-white mt-0.5" id="calc-monthly-roi">—</p>
                    <p class="text-xs text-slate-300 mt-0.5" id="calc-total-roi">—</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Marketing Payout (Team & Referral Commission) -->
<section id="payouts" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="mb-8">
        <div class="inline-block bg-navy-900 text-white px-5 py-2.5 rounded-r-full border-l-4 border-gold-400 shadow">
            <h2 class="text-lg sm:text-xl font-bold">{{ $settings['payouts_section_title'] ?? '২. মার্কেটিং পে-আউট (Marketing Payout)' }}</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Team Commission -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-navy-900 text-white px-6 py-4 font-bold text-center text-base">
                টিম কমিশন (Team Commission)
            </div>
            <table class="w-full text-left border-collapse">
                <tbody class="divide-y divide-slate-200 text-sm sm:text-base">
                    @forelse($teamPayouts as $payout)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-6 font-medium text-slate-800">&bull; {{ $payout->level_label }}</td>
                            <td class="py-3.5 px-6 text-right font-bold text-navy-900">{{ $payout->percentage_label }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-6 text-center text-slate-500">No team commission tiers configured.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Referral Commission -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-navy-900 text-white px-6 py-4 font-bold text-center text-base">
                রেফার কমিশন (Referral Commission)
            </div>
            <table class="w-full text-left border-collapse">
                <tbody class="divide-y divide-slate-200 text-sm sm:text-base">
                    @forelse($referralPayouts as $payout)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-6 font-medium text-slate-800">&bull; {{ $payout->level_label }}</td>
                            <td class="py-3.5 px-6 text-right font-bold text-navy-900">{{ $payout->percentage_label }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-6 text-center text-slate-500">No referral commission tiers configured.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Section 3: Leadership Ranks, Monthly Bonus & Incentives -->
<section id="ranks" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="mb-8">
        <div class="inline-block bg-navy-900 text-white px-5 py-2.5 rounded-r-full border-l-4 border-gold-400 shadow">
            <h2 class="text-lg sm:text-xl font-bold">{{ $settings['ranks_section_title'] ?? '৩. নেতৃত্ব পদমর্যাদা, বোনাস এবং ইনসেন্টিভ (Leadership Ranks)' }}</h2>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-navy-900 text-white text-sm">
                        <th class="py-4 px-6 font-bold">পদমর্যাদা (Rank)</th>
                        <th class="py-4 px-6 font-bold">শর্ত/লক্ষ্য (Target / Legs)</th>
                        <th class="py-4 px-6 font-bold">মাসিক বোনাস (Monthly Bonus)</th>
                        <th class="py-4 px-6 font-bold">ইনসেন্টিভ ও পুরস্কার (Incentives & Rewards)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm sm:text-base">
                    @forelse($ranks as $rank)
                        <tr class="hover:bg-amber-50/40 transition-colors">
                            <td class="py-4 px-6 font-bold text-navy-900">
                                {{ $rank->rank_code }} ({{ $rank->rank_name }})
                            </td>
                            <td class="py-4 px-6 text-slate-700">{{ $rank->target_label }}</td>
                            <td class="py-4 px-6 font-bold text-emerald-700">{{ $rank->bonus_label }}</td>
                            <td class="py-4 px-6 font-semibold text-amber-700">{{ $rank->incentive }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-500">No leadership ranks configured.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const packagesData = @json($packages->values());
    const currencySymbol = @json($currency);

    function selectPackageAmount(amount) {
        const input = document.getElementById('calc-amount');
        if (input) {
            input.value = amount > 0 ? amount : 1000;
            calculateRoi();
        }
    }

    function calculateRoi() {
        const amount = parseFloat(document.getElementById('calc-amount')?.value || 0);
        const months = parseInt(document.getElementById('calc-months')?.value || 1, 10);
        const pkgNameEl = document.getElementById('calc-pkg-name');
        const monthlyEl = document.getElementById('calc-monthly-roi');
        const totalEl = document.getElementById('calc-total-roi');

        if (!packagesData.length || amount <= 0) {
            pkgNameEl.textContent = 'Enter an investment amount';
            monthlyEl.textContent = '—';
            totalEl.textContent = '—';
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
        const totalMin = monthlyMin * months;
        const totalMax = monthlyMax * months;

        pkgNameEl.textContent = `${matched.name} (${matched.roi_label})`;
        monthlyEl.textContent = `${currencySymbol}${monthlyMin.toLocaleString()} - ${currencySymbol}${monthlyMax.toLocaleString()} / mo`;
        totalEl.textContent = `Total (${months} mo): ${currencySymbol}${totalMin.toLocaleString()} - ${currencySymbol}${totalMax.toLocaleString()}`;
    }

    document.getElementById('calc-amount')?.addEventListener('input', calculateRoi);
    document.getElementById('calc-months')?.addEventListener('input', calculateRoi);
    calculateRoi();
</script>
@endpush
