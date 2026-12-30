@extends('layouts.admin')

@section('title', 'Referral Commission Tiers')
@section('heading', 'Manage Referral Commission Tiers (One-Time & Monthly on Profit)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Add Payout Tier</h2>
    <form action="{{ route('admin.payouts.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Type *</label>
            <select name="type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="team">One-Time Referral (on Investment)</option>
                <option value="referral">Monthly Referral (on Investment Profit)</option>
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Level / Generation Label *</label>
            <input name="level_label" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="৬ (6th Layer)">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Percentage (%) *</label>
            <input name="percentage" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="1.00">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Display Label *</label>
            <input name="percentage_label" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="১%">
        </div>
        <div class="flex items-end gap-2">
            <input type="hidden" name="is_active" value="1">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0b1d3a] text-white font-bold text-sm">+ Add</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach(['One-Time Referral (on Investment)' => $teamPayouts, 'Monthly Referral (on Investment Profit)' => $referralPayouts] as $groupTitle => $items)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h2 class="text-lg font-bold text-slate-900">{{ $groupTitle }}</h2>
            @foreach($items as $item)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                    <form action="{{ route('admin.payouts.update', $item) }}" method="POST" class="grid grid-cols-2 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="type" value="{{ $item->type }}">
                        <div class="col-span-2">
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Label</label>
                            <input name="level_label" type="text" required value="{{ $item->level_label }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">%</label>
                            <input name="percentage" type="number" step="0.01" required value="{{ $item->percentage }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Display</label>
                            <input name="percentage_label" type="text" required value="{{ $item->percentage_label }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-500 mb-1">Order</label>
                            <input name="sort_order" type="number" value="{{ $item->sort_order }}" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
                        </div>
                        <div class="pb-1">
                            <label class="inline-flex items-center gap-1.5 text-xs"><input type="checkbox" name="is_active" value="1" {{ $item->is_active ? 'checked' : '' }}> Active</label>
                        </div>
                        <div class="col-span-2 flex justify-end gap-2">
                            <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">Save</button>
                        </div>
                    </form>
                    <form action="{{ route('admin.payouts.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this tier?')" class="text-right">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-[11px] text-rose-600 hover:underline font-semibold">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
@endsection
