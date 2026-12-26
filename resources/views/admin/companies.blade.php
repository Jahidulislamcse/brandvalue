@extends('layouts.admin')

@section('title', 'Companies & Shares')
@section('heading', 'Manage Companies, Share Value, Shares Sold & Growth')

@section('content')
<!-- Add Company Form -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Add New Company</h2>
    <form action="{{ route('admin.companies.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Company Name *</label>
            <input name="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="e.g. PSP Tech Ltd.">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sector</label>
            <input name="sector" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="e.g. FinTech">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Share Value *</label>
            <input name="share_value" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="1000.00">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Growth (%) *</label>
            <input name="growth_percent" type="number" step="0.01" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="12.50">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Total Shares *</label>
            <input name="total_shares" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="10000">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Shares Sold *</label>
            <input name="shares_sold" type="number" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="4500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sort Order</label>
            <input name="sort_order" type="number" min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="flex items-end gap-4">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 pb-2">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                <span>Active</span>
            </label>
        </div>
        <div class="sm:col-span-2 lg:col-span-3">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
            <input name="description" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Short company overview">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white font-bold text-sm">
                + Add Company
            </button>
        </div>
    </form>
</div>

<!-- Existing Companies -->
<div class="space-y-4">
    @forelse($companies as $company)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <form action="{{ route('admin.companies.update', $company) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Company Name</label>
                    <input name="name" type="text" required value="{{ $company->name }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Sector</label>
                    <input name="sector" type="text" value="{{ $company->sector }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Share Value</label>
                    <input name="share_value" type="number" step="0.01" required value="{{ $company->share_value }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Growth (%)</label>
                    <input name="growth_percent" type="number" step="0.01" required value="{{ $company->growth_percent }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Total Shares</label>
                    <input name="total_shares" type="number" min="0" required value="{{ $company->total_shares }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Shares Sold</label>
                    <input name="shares_sold" type="number" min="0" required value="{{ $company->shares_sold }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Sort Order</label>
                    <input name="sort_order" type="number" min="0" value="{{ $company->sort_order }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ $company->is_active ? 'checked' : '' }} class="rounded border-slate-300">
                        <span>Active</span>
                    </label>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Description</label>
                    <input name="description" type="text" value="{{ $company->description }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">Save</button>
                </div>
            </form>
            <div class="mt-3 pt-3 border-t border-slate-100 flex justify-between items-center text-xs text-slate-500">
                <span>Sold Progress: {{ $company->sold_percent }}%</span>
                <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" onsubmit="return confirm('Delete this company?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-600 hover:underline font-semibold">Delete Company</button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">No companies added yet.</div>
    @endforelse
</div>
@endsection
