@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Admin Overview')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase">Companies</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['companies_count'] }}</p>
        <p class="text-xs text-emerald-600 font-semibold mt-1">Avg Growth: {{ $stats['avg_growth'] }}%</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase">Total Shares Sold</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($stats['total_shares_sold']) }}</p>
        <p class="text-xs text-slate-500 mt-1">Value: {{ $currency }}{{ number_format($stats['total_portfolio_value'], 2) }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase">Plan Elements</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['packages_count'] }} / {{ $stats['ranks_count'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Packages / Leadership Ranks</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <p class="text-xs font-semibold text-slate-500 uppercase">Members & Requests</p>
        <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['members_count'] }} / {{ $stats['pending_requests_count'] }}</p>
        <p class="text-xs text-slate-500 mt-1">Registered / Pending Requests &bull; {{ $stats['unread_messages'] }} Unread Msgs</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Companies Summary -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg text-slate-900">Portfolio Companies</h2>
            <a href="{{ route('admin.companies.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">Manage &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($companies as $company)
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50">
                    <div>
                        <p class="font-bold text-sm text-slate-900">{{ $company->name }}</p>
                        <p class="text-xs text-slate-500">Share: {{ $currency }}{{ number_format($company->share_value, 2) }} &bull; Sold: {{ number_format($company->shares_sold) }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $company->growth_percent >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $company->growth_percent >= 0 ? '+' : '' }}{{ $company->growth_percent }}%
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No companies yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-lg text-slate-900">Recent Contact Messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">View All &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($recentMessages as $msg)
                <div class="p-3 rounded-xl bg-slate-50 flex items-start justify-between gap-3">
                    <div>
                        <p class="font-bold text-sm text-slate-900">{{ $msg->subject }}</p>
                        <p class="text-xs text-slate-500">{{ $msg->name }} ({{ $msg->email }}) &bull; {{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[11px] font-bold {{ $msg->is_read ? 'bg-slate-200 text-slate-600' : 'bg-amber-100 text-amber-800' }}">
                        {{ $msg->is_read ? 'Read' : 'New' }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No messages received yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
