@extends('layouts.admin')

@section('title', 'Registered Members')
@section('heading', 'Registered Investors / Members')

@section('content')
@if(!empty($rootAdmin))
    @php
        $rootRefUrl = route('investor.register', ['ref' => $rootAdmin->referral_code]);
    @endphp
    <div class="bg-gradient-to-r from-[#0b1d3a] to-indigo-900 text-white rounded-2xl p-5 mb-5 shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-[#0b1d3a] text-[10px] font-extrabold uppercase">Admin Root Referral Account</span>
            <h3 class="text-lg font-extrabold mt-1">{{ $rootAdmin->name }} &bull; Code: <span id="admin-root-code" class="font-mono text-amber-300">{{ $rootAdmin->referral_code }}</span></h3>
            <p class="text-xs text-slate-300 mt-0.5">
                Direct Referrals: <strong class="text-white">{{ $rootAdmin->referrals_count }}</strong> &bull;
                Total Commission Earned: <strong class="text-emerald-300">৳{{ number_format((float) ($rootAdmin->total_commission ?? 0), 2) }}</strong>
            </p>
        </div>
        <div class="flex flex-wrap gap-2 shrink-0">
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $rootAdmin->referral_code }}'); this.textContent='Copied!'; setTimeout(()=>this.textContent='Copy Code',1500);"
                    class="px-4 py-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-[#0b1d3a] text-xs font-extrabold">Copy Code</button>
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $rootRefUrl }}'); this.textContent='Link Copied!'; setTimeout(()=>this.textContent='Copy Register Link',1500);"
                    class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-extrabold">Copy Register Link</button>
            <a href="{{ route('admin.referrals.index') }}" class="px-4 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-bold">View Network &rarr;</a>
        </div>
    </div>
@endif

<!-- Interactive Filter & Search Toolbar -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex flex-wrap gap-1.5">
        @foreach(['all' => 'All', 'active' => 'Active', 'blocked' => 'Blocked', 'verified' => 'OTP Verified'] as $mKey => $mLabel)
            <button type="button" data-member-filter="{{ $mKey }}" onclick="filterMembers('{{ $mKey }}')"
                    class="member-filter-btn px-3 py-1.5 rounded-xl text-xs font-bold transition-colors {{ $mKey === 'all' ? 'bg-[#0b1d3a] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                {{ $mLabel }}
            </button>
        @endforeach
    </div>

    <input id="member-search" type="search" oninput="applyMemberFilters()"
           placeholder="Search name, phone, email, NID..."
           class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-slate-300 text-xs focus:border-[#0b1d3a] outline-none">
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-[#0b1d3a] text-white">
                    <th class="py-3.5 px-5 font-bold">Member</th>
                    <th class="py-3.5 px-5 font-bold">Referral Code &amp; Sponsor</th>
                    <th class="py-3.5 px-5 font-bold">Phone (OTP Verified)</th>
                    <th class="py-3.5 px-5 font-bold">NID Number &amp; Photo</th>
                    <th class="py-3.5 px-5 font-bold">Requests / Team</th>
                    <th class="py-3.5 px-5 font-bold">Status</th>
                    <th class="py-3.5 px-5 font-bold text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($members as $member)
                    @php
                        $mSearch = strtolower(implode(' ', array_filter([
                            $member->name,
                            $member->email ?? '',
                            $member->phone ?? '',
                            $member->nid_number ?? '',
                            $member->referral_code ?? '',
                            $member->referrer->name ?? '',
                            $member->referrer->referral_code ?? '',
                        ])));
                    @endphp
                    <tr data-active="{{ $member->is_active ? '1' : '0' }}"
                        data-verified="{{ $member->phone_verified_at ? '1' : '0' }}"
                        data-search="{{ $mSearch }}"
                        class="member-row hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3">
                                @if($member->profile_photo_path)
                                    <button type="button" onclick="openNidModal('{{ route('media.show', $member->profile_photo_path) }}', 'Profile Photo — {{ addslashes($member->name) }}')"
                                            class="w-10 h-10 rounded-xl overflow-hidden border border-slate-200 shrink-0">
                                        <img src="{{ route('media.show', $member->profile_photo_path) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                    </button>
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-bold text-slate-900">{{ $member->name }}</p>
                                    @if($member->email)
                                        <p class="text-xs text-slate-500">{{ $member->email }}</p>
                                    @endif
                                    <p class="text-[11px] text-slate-400">Joined {{ $member->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="inline-block font-mono text-xs font-extrabold px-2 py-0.5 rounded bg-indigo-50 text-indigo-800 border border-indigo-200">{{ $member->referral_code }}</span>
                            @if($member->referrer)
                                <p class="text-[11px] text-slate-600 mt-1">By: <span class="font-bold">{{ $member->referrer->name }}</span> (<span class="font-mono">{{ $member->referrer->referral_code }}</span>)</p>
                            @else
                                <p class="text-[11px] text-slate-400 mt-1">Root / Direct</p>
                            @endif
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-bold text-slate-800">{{ $member->phone ?? 'N/A' }}</div>
                            @if($member->phone_verified_at)
                                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[11px] font-bold">✓ Verified</span>
                            @else
                                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-[11px] font-bold">Unverified</span>
                            @endif
                        </td>
                        <td class="py-4 px-5">
                            <p class="font-mono font-semibold text-slate-800">{{ $member->nid_number ?? 'Not provided' }}</p>
                            @if($member->nid_image_path)
                                <button type="button" onclick="openNidModal('{{ route('media.show', $member->nid_image_path) }}', 'NID — {{ addslashes($member->name) }}')"
                                        class="inline-block mt-1 text-xs font-bold text-indigo-600 hover:underline">
                                    Preview NID Photo
                                </button>
                            @endif
                        </td>
                        <td class="py-4 px-5">
                            <div class="flex flex-col gap-1">
                                <span class="inline-block w-fit px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-800 font-bold text-[11px]">{{ $member->package_requests_count }} Req</span>
                                <span class="inline-block w-fit px-2.5 py-0.5 rounded-lg bg-amber-50 text-amber-800 font-bold text-[11px]">{{ $member->referrals_count }} Team</span>
                                <span class="text-[10px] font-bold text-emerald-700">৳{{ number_format((float) ($member->total_commission ?? 0), 2) }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $member->is_active ? 'Active' : 'Blocked' }}
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right whitespace-nowrap space-x-2">
                            @if($member->phone)
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $member->phone) }}" target="_blank"
                                   class="inline-block px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">WhatsApp</a>
                            @endif
                            <form action="{{ route('admin.members.toggle', $member) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold">
                                    {{ $member->is_active ? 'Block' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500">No members registered yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $members->links() }}
</div>

<!-- NID Preview Modal -->
<div id="nid-modal" onclick="closeNidModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full p-4 shadow-2xl space-y-3" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <h3 id="nid-modal-title" class="font-bold text-sm text-slate-900">NID Preview</h3>
            <button type="button" onclick="closeNidModal()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">✕</button>
        </div>
        <img id="nid-modal-img" src="" alt="NID" class="max-h-[70vh] mx-auto rounded-xl object-contain">
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentMemberFilter = 'all';

    function filterMembers(filter) {
        currentMemberFilter = filter;
        document.querySelectorAll('.member-filter-btn').forEach(btn => {
            const active = btn.dataset.memberFilter === filter;
            btn.classList.toggle('bg-[#0b1d3a]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-slate-100', !active);
            btn.classList.toggle('text-slate-600', !active);
        });
        applyMemberFilters();
    }

    function applyMemberFilters() {
        const q = (document.getElementById('member-search')?.value || '').trim().toLowerCase();
        document.querySelectorAll('.member-row').forEach(row => {
            let matchFilter = true;
            if (currentMemberFilter === 'active') matchFilter = row.dataset.active === '1';
            if (currentMemberFilter === 'blocked') matchFilter = row.dataset.active === '0';
            if (currentMemberFilter === 'verified') matchFilter = row.dataset.verified === '1';
            const matchSearch = !q || (row.dataset.search || '').includes(q);
            row.classList.toggle('hidden', !(matchFilter && matchSearch));
        });
    }

    function openNidModal(src, title) {
        document.getElementById('nid-modal-img').src = src;
        document.getElementById('nid-modal-title').textContent = title;
        const modal = document.getElementById('nid-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeNidModal() {
        const modal = document.getElementById('nid-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
