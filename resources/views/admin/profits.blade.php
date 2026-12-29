@extends('layouts.admin')

@section('title', 'Daily Profits & Ledger')
@section('heading', 'Daily Profit Distribution & Investor Balance Ledger')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
@endphp

<!-- KPI Summary -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase text-slate-500">Total Profit Credited</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 mt-1">{{ $currency }}{{ number_format($stats['total_profit_credited'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-amber-200 bg-amber-50/40 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase text-amber-800">Today's Profit Credited</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 mt-1">{{ $currency }}{{ number_format($stats['today_profit_credited'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase text-slate-500">Active Approved Capital</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $currency }}{{ number_format($stats['approved_capital'], 2) }}</p>
        <p class="text-xs text-slate-500 mt-1">{{ $stats['active_packages_count'] }} approved package(s)</p>
    </div>
    <div class="bg-white rounded-2xl border border-indigo-200 bg-indigo-50/40 p-5 shadow-sm">
        <p class="text-xs font-bold uppercase text-indigo-800">Estimated Daily Payout</p>
        <p class="text-2xl font-extrabold text-indigo-900 mt-1">{{ $currency }}{{ number_format($stats['estimated_daily_total'], 2) }}</p>
        <p class="text-xs text-indigo-600 mt-1">Based on package avg ROI / 30 days</p>
    </div>
</div>

<!-- 1-Click Run Daily Profit Distribution -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-slate-900">Run Daily Profit Credit</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Credits daily profit to all approved active packages. Safe to click multiple times — each package is credited at most once per date.
                Also scheduled automatically daily at <code>00:05</code> via <code>php artisan profits:credit</code>.
            </p>
        </div>

        <form action="{{ route('admin.profits.run') }}" method="POST" class="flex flex-wrap items-center gap-2.5 shrink-0">
            @csrf
            <input type="date" name="profit_date" value="{{ now()->toDateString() }}"
                   class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-xs font-semibold">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow transition-colors">
                ⚡ Credit Daily Profit Now
            </button>
        </form>
    </div>
</div>

<!-- Daily Profit Ledger -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-[#0b1d3a] text-white">
                    <th class="py-3.5 px-5 font-bold">Date</th>
                    <th class="py-3.5 px-5 font-bold">Investor</th>
                    <th class="py-3.5 px-5 font-bold">Package</th>
                    <th class="py-3.5 px-5 font-bold text-right">Daily Rate</th>
                    <th class="py-3.5 px-5 font-bold text-right">Profit Credited</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($profits as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-slate-700">{{ $p->profit_date->format('d M Y') }}</td>
                        <td class="py-3.5 px-5">
                            <p class="font-bold text-slate-900">{{ $p->user->name ?? 'Member' }}</p>
                            <p class="text-xs text-slate-500">{{ $p->user->phone ?? '' }}</p>
                        </td>
                        <td class="py-3.5 px-5 text-slate-700 font-semibold">{{ $p->packageRequest->package->name ?? 'Package' }}</td>
                        <td class="py-3.5 px-5 text-right font-mono text-xs text-slate-600">{{ number_format($p->daily_rate, 3) }}%</td>
                        <td class="py-3.5 px-5 text-right font-extrabold text-emerald-700">+{{ $currency }}{{ number_format($p->amount, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-500 text-sm">No daily profits credited yet. Click "Credit Daily Profit Now" above after approving a package.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $profits->links() }}
</div>
@endsection
