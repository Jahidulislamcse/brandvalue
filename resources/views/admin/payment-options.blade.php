@extends('layouts.admin')

@section('title', 'Payment Options')
@section('heading', 'Manage Reusable Payment Options (1-Click Send)')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-slate-900 mb-1">Add New Payment Option</h2>
    <p class="text-xs text-slate-500 mb-4">Create your bKash, Nagad, Rocket, or Bank accounts once — then send them to any member request in 1 click from Package Requests.</p>

    <form action="{{ route('admin.payment-options.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @csrf
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Option Title *</label>
            <input name="name" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="e.g. bKash Personal / DBBL Bank Account">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Type *</label>
            <select name="type" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                <option value="bkash">bKash</option>
                <option value="nagad">Nagad</option>
                <option value="rocket">Rocket</option>
                <option value="bank">Bank Transfer</option>
                <option value="cash">Cash / Office</option>
                <option value="other">Other</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sort Order</label>
            <input name="sort_order" type="number" min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="sm:col-span-2 lg:col-span-3">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Account / Payment Details *</label>
            <textarea name="details" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"
                      placeholder="Account No, Account Name, Branch, Routing No, or Send Money instructions..."></textarea>
        </div>
        <div class="flex flex-col justify-end gap-3">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                <span>Active</span>
            </label>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white font-bold text-sm">
                + Save Option
            </button>
        </div>
    </form>
</div>

<div class="space-y-4">
    @forelse($options as $opt)
        @php
            $typeColors = [
                'bkash' => 'bg-pink-100 text-pink-800',
                'nagad' => 'bg-orange-100 text-orange-800',
                'rocket' => 'bg-purple-100 text-purple-800',
                'bank' => 'bg-sky-100 text-sky-800',
                'cash' => 'bg-emerald-100 text-emerald-800',
                'other' => 'bg-slate-100 text-slate-700',
            ][$opt->type] ?? 'bg-slate-100 text-slate-700';
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <form action="{{ route('admin.payment-options.update', $opt) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                @method('PUT')
                <div class="sm:col-span-2">
                    <div class="flex items-center gap-2 mb-1">
                        <label class="text-xs font-semibold text-slate-500">Option Title</label>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $typeColors }}">{{ $opt->type }}</span>
                    </div>
                    <input name="name" type="text" required value="{{ $opt->name }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Type</label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach(['bkash' => 'bKash', 'nagad' => 'Nagad', 'rocket' => 'Rocket', 'bank' => 'Bank Transfer', 'cash' => 'Cash / Office', 'other' => 'Other'] as $tVal => $tLabel)
                            <option value="{{ $tVal }}" {{ $opt->type === $tVal ? 'selected' : '' }}>{{ $tLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Sort Order</label>
                    <input name="sort_order" type="number" min="0" value="{{ $opt->sort_order }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Account / Payment Details</label>
                    <textarea name="details" rows="3" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">{{ $opt->details }}</textarea>
                </div>
                <div class="flex flex-col justify-end gap-2">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_active" value="1" {{ $opt->is_active ? 'checked' : '' }} class="rounded border-slate-300">
                        <span>Active</span>
                    </label>
                    <button type="submit" class="w-full py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">Save Changes</button>
                </div>
            </form>
            <div class="mt-3 pt-3 border-t border-slate-100 text-right">
                <form action="{{ route('admin.payment-options.destroy', $opt) }}" method="POST" onsubmit="return confirm('Delete this payment option?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Delete Option</button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 text-sm">
            No payment options added yet. Add your bKash, Nagad, Rocket, or Bank details above to send them in 1 click.
        </div>
    @endforelse
</div>
@endsection
