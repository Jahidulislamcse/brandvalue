@extends('layouts.admin')

@section('title', 'Leadership Ranks')
@section('heading', 'Manage Leadership Ranks, Bonuses & Incentives')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Add Leadership Rank</h2>
    <form action="{{ route('admin.ranks.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Rank Code *</label>
            <input name="rank_code" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="৮. C.E.O">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Rank Name *</label>
            <input name="rank_name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Chief Executive">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Target / Legs *</label>
            <input name="target_label" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="১০ কোটি মোট লক্ষ্য">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Monthly Bonus (Numeric) *</label>
            <input name="monthly_bonus" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="200000">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Bonus Display Label *</label>
            <input name="bonus_label" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="২,০০,০০০ টাকা">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Incentive & Reward *</label>
            <input name="incentive" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="বিলাসবহুল বাড়ি">
        </div>
        <div class="flex items-end gap-3">
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0b1d3a] text-white font-bold text-sm">+ Add Rank</button>
        </div>
    </form>
</div>

<div class="space-y-4">
    @foreach($ranks as $rank)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <form action="{{ route('admin.ranks.update', $rank) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Rank Code</label>
                    <input name="rank_code" type="text" required value="{{ $rank->rank_code }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Rank Name</label>
                    <input name="rank_name" type="text" required value="{{ $rank->rank_name }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Target / Legs</label>
                    <input name="target_label" type="text" required value="{{ $rank->target_label }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Monthly Bonus</label>
                    <input name="monthly_bonus" type="number" step="0.01" required value="{{ $rank->monthly_bonus }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Bonus Label</label>
                    <input name="bonus_label" type="text" required value="{{ $rank->bonus_label }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Incentive</label>
                    <input name="incentive" type="text" required value="{{ $rank->incentive }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex items-end gap-3">
                    <label class="inline-flex items-center gap-1.5 text-sm pb-2"><input type="checkbox" name="is_active" value="1" {{ $rank->is_active ? 'checked' : '' }}> Active</label>
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-emerald-600 text-white font-bold text-xs">Save</button>
                </div>
            </form>
            <div class="mt-3 pt-3 border-t border-slate-100 text-right">
                <form action="{{ route('admin.ranks.destroy', $rank) }}" method="POST" onsubmit="return confirm('Delete this rank?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Delete Rank</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
