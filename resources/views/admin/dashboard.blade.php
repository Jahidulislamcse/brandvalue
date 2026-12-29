@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Admin Overview')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
@endphp

<!-- Action Required Alert Banner -->
@if($stats['action_needed_requests_count'] > 0 || $stats['unread_messages'] > 0)
    <div class="mb-6 bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-300 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="w-9 h-9 rounded-xl bg-amber-400 text-[#0b1d3a] font-extrabold flex items-center justify-center shrink-0">!</span>
            <div>
                <p class="font-extrabold text-sm text-amber-950">Action Needed</p>
                <p class="text-xs text-amber-900 mt-0.5">
                    @if($stats['action_needed_requests_count'] > 0)
                        <strong>{{ $stats['action_needed_requests_count'] }}</strong> package request(s) waiting for review/payment approval.
                    @endif
                    @if($stats['unread_messages'] > 0)
                        <strong>{{ $stats['unread_messages'] }}</strong> unread contact message(s).
                    @endif
                </p>
            </div>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            @if($stats['action_needed_requests_count'] > 0)
                <a href="{{ route('admin.requests.index') }}" class="px-4 py-2 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white text-xs font-bold transition-colors">
                    Review Requests &rarr;
                </a>
            @endif
            @if($stats['unread_messages'] > 0)
                <a href="{{ route('admin.messages.index') }}" class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-amber-300 text-amber-950 text-xs font-bold transition-colors">
                    View Messages
                </a>
            @endif
        </div>
    </div>
@endif

<!-- Interactive KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <a href="{{ route('admin.requests.index') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-amber-400 p-5 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all">
        <div class="flex items-center justify-between">
            <p class="text-xs font-bold text-slate-500 uppercase">Package Requests</p>
            <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-extrabold">{{ $stats['action_needed_requests_count'] }}</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['approved_requests_count'] }} <span class="text-sm font-semibold text-slate-400">approved</span></p>
        <p class="text-xs text-emerald-600 font-bold mt-1">Confirmed: {{ $currency }}{{ number_format($stats['approved_investment_total']) }}</p>
    </a>

    <a href="{{ route('admin.members.index') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-indigo-400 p-5 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all">
        <div class="flex items-center justify-between">
            <p class="text-xs font-bold text-slate-500 uppercase">Registered Members</p>
            <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-extrabold">NID</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['members_count'] }}</p>
        <p class="text-xs text-indigo-600 font-semibold mt-1">OTP Verified Investors &rarr;</p>
    </a>

    <a href="{{ route('admin.companies.index') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-emerald-400 p-5 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all">
        <div class="flex items-center justify-between">
            <p class="text-xs font-bold text-slate-500 uppercase">Total Shares Sold</p>
            <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-extrabold">{{ $stats['companies_count'] }}</span>
        </div>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ number_format($stats['total_shares_sold']) }}</p>
        <p class="text-xs text-emerald-600 font-bold mt-1">Avg Growth: +{{ $stats['avg_growth'] }}%</p>
    </a>

    <a href="{{ route('admin.packages.index') }}" class="group bg-white rounded-2xl border border-slate-200 hover:border-sky-400 p-5 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all">
        <div class="flex items-center justify-between">
            <p class="text-xs font-bold text-slate-500 uppercase">Portfolio Value</p>
            <span class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center text-xs font-extrabold">{{ $currency }}</span>
        </div>
        <p class="text-2xl font-extrabold text-slate-900 mt-2">{{ $currency }}{{ number_format($stats['total_portfolio_value']) }}</p>
        <p class="text-xs text-slate-500 font-semibold mt-1">{{ $stats['packages_count'] }} Packages &bull; {{ $stats['ranks_count'] }} Ranks</p>
    </a>
</div>

<!-- Quick Actions Bar -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-8">
    <a href="{{ route('admin.requests.index') }}" class="px-4 py-3 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white text-xs font-bold text-center transition-colors shadow-sm">
        + Review Requests
    </a>
    <a href="{{ route('admin.companies.index') }}" class="px-4 py-3 rounded-xl bg-white hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 text-slate-800 text-xs font-bold text-center transition-colors">
        + Add Company
    </a>
    <a href="{{ route('admin.packages.index') }}" class="px-4 py-3 rounded-xl bg-white hover:bg-amber-50 border border-slate-200 hover:border-amber-300 text-slate-800 text-xs font-bold text-center transition-colors">
        Edit Packages
    </a>
    <a href="{{ route('admin.slides.index') }}" class="px-4 py-3 rounded-xl bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-800 text-xs font-bold text-center transition-colors">
        Hero Banners
    </a>
    <a href="{{ route('admin.settings.index') }}" class="col-span-2 sm:col-span-1 px-4 py-3 rounded-xl bg-white hover:bg-sky-50 border border-slate-200 hover:border-sky-300 text-slate-800 text-xs font-bold text-center transition-colors">
        SMS &amp; WhatsApp
    </a>
</div>

<!-- Interactive Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-extrabold text-base text-slate-900">Company Share Performance</h2>
                <p class="text-xs text-slate-500">Shares sold vs remaining inventory</p>
            </div>
            <a href="{{ route('admin.companies.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">Manage &rarr;</a>
        </div>
        <div class="h-64">
            <canvas id="sharesChart"></canvas>
        </div>
    </div>

    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-extrabold text-base text-slate-900">Package Request Pipeline</h2>
                <p class="text-xs text-slate-500">Breakdown by current status</p>
            </div>
            <a href="{{ route('admin.requests.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">Open &rarr;</a>
        </div>
        <div class="h-64 flex items-center justify-center">
            <canvas id="requestsChart"></canvas>
        </div>
    </div>
</div>

<!-- Bottom 3-Panel Feed -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Package Requests -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-slate-900">Recent Requests</h2>
            <a href="{{ route('admin.requests.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">View All &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($recentRequests as $req)
                @php
                    $rBadge = [
                        'pending' => 'bg-slate-100 text-slate-700',
                        'contacted' => 'bg-sky-100 text-sky-800',
                        'awaiting_payment' => 'bg-amber-100 text-amber-800',
                        'payment_submitted' => 'bg-indigo-100 text-indigo-800',
                        'approved' => 'bg-emerald-100 text-emerald-800',
                        'rejected' => 'bg-rose-100 text-rose-800',
                    ][$req->status] ?? 'bg-slate-100 text-slate-700';
                @endphp
                <div class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-slate-900 truncate">{{ $req->user->name ?? 'Member' }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $req->package->name ?? 'Package' }} &bull; {{ $currency }}{{ number_format($req->amount) }}</p>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $rBadge }}">
                        {{ str_replace('_', ' ', $req->status) }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-500">No package requests yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Companies Summary -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-slate-900">Portfolio Companies</h2>
            <a href="{{ route('admin.companies.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">Manage &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($companies as $company)
                <div class="p-3 rounded-xl bg-slate-50 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-bold text-sm text-slate-900 truncate">{{ $company->name }}</p>
                        <span class="shrink-0 px-2 py-0.5 rounded-lg text-[11px] font-bold {{ $company->growth_percent >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $company->growth_percent >= 0 ? '+' : '' }}{{ $company->growth_percent }}%
                        </span>
                    </div>
                    <div class="flex justify-between text-[11px] text-slate-500">
                        <span>{{ $currency }}{{ number_format($company->share_value, 2) }}/share</span>
                        <span class="font-bold text-slate-700">{{ $company->sold_percent }}% sold</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-[#0b1d3a] to-emerald-500 rounded-full" style="width: {{ $company->sold_percent }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">No companies yet.</p>
            @endforelse
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-base text-slate-900">Recent Messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-[#0b1d3a] hover:underline">View All &rarr;</a>
        </div>
        <div class="space-y-3">
            @forelse($recentMessages as $msg)
                <div class="p-3 rounded-xl bg-slate-50 flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-sm text-slate-900 truncate">{{ $msg->subject }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $msg->name }} &bull; {{ $msg->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $msg->is_read ? 'bg-slate-200 text-slate-600' : 'bg-rose-100 text-rose-700' }}">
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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const companyLabels = @json($companies->pluck('name')->values());
    const companySold = @json($companies->pluck('shares_sold')->values());
    const companyRemaining = @json($companies->map(fn ($c) => max(0, (int) $c->total_shares - (int) $c->shares_sold))->values());

    const sharesCtx = document.getElementById('sharesChart');
    if (sharesCtx && typeof Chart !== 'undefined') {
        new Chart(sharesCtx, {
            type: 'bar',
            data: {
                labels: companyLabels,
                datasets: [
                    {
                        label: 'Shares Sold',
                        data: companySold,
                        backgroundColor: '#0b1d3a',
                        borderRadius: 6,
                    },
                    {
                        label: 'Remaining Shares',
                        data: companyRemaining,
                        backgroundColor: '#fbbf24',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: {
                    x: { stacked: true, grid: { display: false } },
                    y: { stacked: true, beginAtZero: true }
                }
            }
        });
    }

    const statusData = @json(array_values($requestStatusCounts));
    const hasRequests = statusData.some(v => v > 0);
    const reqCtx = document.getElementById('requestsChart');
    if (reqCtx && typeof Chart !== 'undefined') {
        new Chart(reqCtx, {
            type: 'doughnut',
            data: {
                labels: hasRequests
                    ? ['Pending', 'Contacted', 'Awaiting Payment', 'Proof Submitted', 'Approved', 'Rejected']
                    : ['No Requests Yet'],
                datasets: [{
                    data: hasRequests ? statusData : [1],
                    backgroundColor: hasRequests
                        ? ['#94a3b8', '#0ea5e9', '#f59e0b', '#6366f1', '#10b981', '#f43f5e']
                        : ['#e2e8f0'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                }
            }
        });
    }
</script>
@endpush
