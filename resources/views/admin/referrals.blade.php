@extends('layouts.admin')

@section('title', 'Referrals & Commissions')
@section('heading', 'Referral Network & Commission Ledger')

@section('content')
<div class="space-y-6">
    <!-- Admin Root Sponsor Account Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        @foreach($adminAccounts as $adm)
            @php
                $admLink = route('investor.register', ['ref' => $adm->referral_code]);
            @endphp
            <div class="bg-gradient-to-br from-[#0b1d3a] via-[#102a4e] to-indigo-950 text-white rounded-2xl p-6 shadow-lg border border-amber-400/30 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-[#0b1d3a] text-[10px] font-extrabold uppercase tracking-wider">Admin Root Sponsor Account</span>
                        <h3 class="text-xl font-extrabold mt-2">{{ $adm->name }}</h3>
                        <p class="text-xs text-slate-300">{{ $adm->email }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-amber-300 font-bold block uppercase">Referral Code</span>
                        <span class="font-mono text-xl font-extrabold text-amber-300">{{ $adm->referral_code }}</span>
                    </div>
                </div>

                <div class="bg-white/10 border border-white/15 rounded-xl p-3 flex items-center justify-between gap-2 text-xs">
                    <span class="truncate text-slate-200">{{ $admLink }}</span>
                    <button type="button" onclick="navigator.clipboard?.writeText('{{ $admLink }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='Copy Link',1500);"
                            class="px-3 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white font-bold shrink-0">Copy Link</button>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-white/10 rounded-xl p-3">
                        <p class="text-slate-300 font-semibold">Direct Referrals</p>
                        <p class="text-xl font-extrabold mt-0.5">{{ $adm->referrals_count }}</p>
                    </div>
                    <div class="bg-white/10 rounded-xl p-3">
                        <p class="text-emerald-200 font-semibold">Earned Commissions</p>
                        <p class="text-xl font-extrabold text-emerald-300 mt-0.5">{{ $currency }}{{ number_format((float) ($adm->total_commission ?? 0), 2) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Total Commissions Paid</p>
            <p class="text-2xl font-extrabold text-[#0b1d3a] mt-1">{{ $currency }}{{ number_format($stats['total_commissions'], 2) }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ $stats['total_entries'] }} ledger entries</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-emerald-700">Monthly (On Profit)</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $currency }}{{ number_format($stats['total_referral_comm'], 2) }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Ongoing commission from investment profit</p>
        </div>
        <div class="bg-white rounded-2xl border border-indigo-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-indigo-700">One-Time (On Investment)</p>
            <p class="text-2xl font-extrabold text-indigo-700 mt-1">{{ $currency }}{{ number_format($stats['total_team_comm'], 2) }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Paid once upon package approval</p>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-amber-800">Referred Members</p>
            <p class="text-2xl font-extrabold text-amber-700 mt-1">{{ $stats['total_referred_members'] }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ $stats['active_sponsors'] }} active sponsor(s)</p>
        </div>
    </div>

    <!-- Top Sponsors -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="font-extrabold text-slate-900 text-base">Top Sponsors (Referral Leaders)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <th class="py-3 px-5 font-bold">Sponsor</th>
                        <th class="py-3 px-5 font-bold">Code</th>
                        <th class="py-3 px-5 font-bold">Role</th>
                        <th class="py-3 px-5 font-bold text-right">Direct Referrals</th>
                        <th class="py-3 px-5 font-bold text-right">Commission Earned</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($topSponsors as $sp)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-5 font-bold text-slate-900">{{ $sp->name }}</td>
                            <td class="py-3 px-5 font-mono text-xs font-bold text-indigo-700">{{ $sp->referral_code }}</td>
                            <td class="py-3 px-5">
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $sp->is_admin ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $sp->is_admin ? 'Admin' : 'Member' }}
                                </span>
                            </td>
                            <td class="py-3 px-5 text-right font-extrabold text-slate-900">{{ $sp->referrals_count }}</td>
                            <td class="py-3 px-5 text-right font-extrabold text-emerald-700">{{ $currency }}{{ number_format((float) ($sp->total_commission ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500 text-xs">No referrals yet. Share the Admin referral code above to onboard members.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Full Commission Ledger -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Commission Distribution Ledger</h3>
                <p class="text-xs text-slate-500">Automatically credited whenever a package request is approved, using live rates from Marketing Payouts.</p>
            </div>
            <a href="{{ route('admin.payouts.index') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold">Edit Rates</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#0b1d3a] text-white text-xs uppercase">
                        <th class="py-3 px-5 font-bold">Date</th>
                        <th class="py-3 px-5 font-bold">Beneficiary (Upline)</th>
                        <th class="py-3 px-5 font-bold">Source (Investor)</th>
                        <th class="py-3 px-5 font-bold">Type / Level</th>
                        <th class="py-3 px-5 font-bold text-right">Base Amount</th>
                        <th class="py-3 px-5 font-bold text-right">Rate</th>
                        <th class="py-3 px-5 font-bold text-right">Commission</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($commissions as $comm)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-5 font-mono text-xs text-slate-600">{{ $comm->created_at->format('d M Y, h:i A') }}</td>
                            <td class="py-3 px-5">
                                <p class="font-bold text-slate-900">{{ $comm->beneficiary->name ?? 'N/A' }}</p>
                                <p class="font-mono text-[11px] text-indigo-700">{{ $comm->beneficiary->referral_code ?? '' }}</p>
                            </td>
                            <td class="py-3 px-5">
                                <p class="font-bold text-slate-800">{{ $comm->sourceUser->name ?? 'N/A' }}</p>
                                <p class="text-[11px] text-slate-500">{{ $comm->packageRequest->package->name ?? 'Package' }}</p>
                            </td>
                            <td class="py-3 px-5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $comm->payout_type === 'referral' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800' }}">
                                    {{ $comm->payout_type === 'referral' ? 'Monthly Profit' : 'One-Time' }} L{{ $comm->level }}
                                </span>
                            </td>
                            <td class="py-3 px-5 text-right font-semibold text-slate-700">{{ $currency }}{{ number_format($comm->base_amount, 2) }}</td>
                            <td class="py-3 px-5 text-right font-mono text-xs font-bold text-slate-600">{{ number_format($comm->percentage, 2) }}%</td>
                            <td class="py-3 px-5 text-right font-extrabold text-emerald-700">+{{ $currency }}{{ number_format($comm->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500 text-xs">No commissions distributed yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $commissions->links() }}
    </div>
</div>
@endsection
