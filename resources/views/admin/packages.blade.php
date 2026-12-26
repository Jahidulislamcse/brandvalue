@extends('layouts.admin')

@section('title', 'Investment Packages')
@section('heading', 'Manage Investment Packages & Monthly ROI')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Add Investment Package</h2>
    <form action="{{ route('admin.packages.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Package Name *</label>
            <input name="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="প্যাকেজ ৪ (Package 4)">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Display Range Label *</label>
            <input name="range_label" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="৫ লক্ষ+ টাকা">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Min Amount (Numeric) *</label>
            <input name="min_amount" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="500000">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Max Amount (Blank = Unlimited)</label>
            <input name="max_amount" type="number" step="0.01" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Display ROI Label *</label>
            <input name="roi_label" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="১০% - ১২%">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Min ROI (%) *</label>
            <input name="min_roi" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="10">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Max ROI (%) *</label>
            <input name="max_roi" type="number" step="0.01" min="0" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="12">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sort Order</label>
            <input name="sort_order" type="number" min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Description</label>
            <input name="description" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="flex items-end gap-4 pb-2">
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1"> Featured</label>
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> Active</label>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0b1d3a] text-white font-bold text-sm">+ Add Package</button>
        </div>
    </form>
</div>

<div class="space-y-4">
    @foreach($packages as $pkg)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <form action="{{ route('admin.packages.update', $pkg) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Package Name</label>
                    <input name="name" type="text" required value="{{ $pkg->name }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Display Range</label>
                    <input name="range_label" type="text" required value="{{ $pkg->range_label }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Min Amount</label>
                    <input name="min_amount" type="number" step="0.01" required value="{{ $pkg->min_amount }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Max Amount</label>
                    <input name="max_amount" type="number" step="0.01" value="{{ $pkg->max_amount }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Display ROI</label>
                    <input name="roi_label" type="text" required value="{{ $pkg->roi_label }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Min ROI (%)</label>
                    <input name="min_roi" type="number" step="0.01" required value="{{ $pkg->min_roi }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Max ROI (%)</label>
                    <input name="max_roi" type="number" step="0.01" required value="{{ $pkg->max_roi }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Sort Order</label>
                    <input name="sort_order" type="number" min="0" value="{{ $pkg->sort_order }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Description</label>
                    <input name="description" type="text" value="{{ $pkg->description }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex items-end gap-4 pb-2">
                    <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" {{ $pkg->is_featured ? 'checked' : '' }}> Featured</label>
                    <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" {{ $pkg->is_active ? 'checked' : '' }}> Active</label>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">Save Changes</button>
                </div>
            </form>
            <div class="mt-3 pt-3 border-t border-slate-100 text-right">
                <form action="{{ route('admin.packages.destroy', $pkg) }}" method="POST" onsubmit="return confirm('Delete this package?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Delete Package</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
