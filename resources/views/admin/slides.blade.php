@extends('layouts.admin')

@section('title', 'Hero Slider Banners')
@section('heading', 'Manage Hero Slider Banners')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-slate-900 mb-4">Add New Hero Slide</h2>
    <form action="{{ route('admin.slides.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Badge Text</label>
            <input name="badge" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="PSP & PSH Project">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Slide Title *</label>
            <input name="title" type="text" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="সহজ ও স্বচ্ছ বিনিয়োগে নিয়মিত মাসিক আয়">
        </div>
        <div class="sm:col-span-2 lg:col-span-3">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Subtitle / Description</label>
            <input name="subtitle" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Short description for this banner...">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Button Text (CTA)</label>
            <input name="cta_text" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="প্যাকেজগুলো দেখুন">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Button Link</label>
            <input name="cta_link" type="text" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="#packages">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Background Gradient</label>
            <select name="bg_gradient" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="from-navy-950 via-navy-900 to-indigo-950">Deep Navy & Indigo</option>
                <option value="from-emerald-950 via-navy-900 to-teal-900">Emerald & Teal</option>
                <option value="from-indigo-950 via-purple-950 to-navy-900">Indigo & Purple</option>
                <option value="from-slate-900 via-amber-950 to-navy-950">Royal Gold & Navy</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Banner Image (Optional)</label>
            <input name="image" type="file" accept="image/*" class="w-full text-xs text-slate-600">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Sort Order</label>
            <input name="sort_order" type="number" min="0" value="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
        </div>
        <div class="flex items-end gap-4">
            <label class="inline-flex items-center gap-2 text-sm pb-2">
                <input type="checkbox" name="is_active" value="1" checked> Active
            </label>
            <button type="submit" class="flex-1 py-2.5 rounded-xl bg-[#0b1d3a] text-white font-bold text-sm">+ Add Slide</button>
        </div>
    </form>
</div>

<div class="space-y-4">
    @foreach($slides as $slide)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <form action="{{ route('admin.slides.update', $slide) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Badge</label>
                    <input name="badge" type="text" value="{{ $slide->badge }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Title</label>
                    <input name="title" type="text" required value="{{ $slide->title }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold">
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Subtitle</label>
                    <input name="subtitle" type="text" value="{{ $slide->subtitle }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Button Text</label>
                    <input name="cta_text" type="text" value="{{ $slide->cta_text }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Button Link</label>
                    <input name="cta_link" type="text" value="{{ $slide->cta_link }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Background Gradient</label>
                    <input name="bg_gradient" type="text" value="{{ $slide->bg_gradient }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Replace Image (Optional)</label>
                    <input name="image" type="file" accept="image/*" class="w-full text-xs text-slate-600">
                    @if($slide->image_path)
                        <img src="{{ route('media.show', $slide->image_path) }}" alt="Slide" class="h-12 mt-2 rounded border">
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Sort Order</label>
                    <input name="sort_order" type="number" min="0" value="{{ $slide->sort_order }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex items-end gap-3">
                    <label class="inline-flex items-center gap-1.5 text-sm pb-2"><input type="checkbox" name="is_active" value="1" {{ $slide->is_active ? 'checked' : '' }}> Active</label>
                    <button type="submit" class="flex-1 py-2 rounded-xl bg-emerald-600 text-white font-bold text-xs">Save</button>
                </div>
            </form>
            <div class="mt-3 pt-3 border-t border-slate-100 text-right">
                <form action="{{ route('admin.slides.destroy', $slide) }}" method="POST" onsubmit="return confirm('Delete this slide?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Delete Slide</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
