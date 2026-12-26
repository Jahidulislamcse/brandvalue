@extends('layouts.admin')

@section('title', 'Site & WhatsApp Settings')
@section('heading', 'Dynamic Site, Branding & WhatsApp Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf

    @foreach($settings as $group => $items)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 capitalize mb-4 pb-2 border-b border-slate-100">
                {{ $group }} Settings
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($items as $setting)
                    <div class="{{ in_array($setting->type, ['textarea', 'image']) ? 'md:col-span-2' : '' }}">
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            {{ $setting->label }}
                        </label>

                        @if($setting->type === 'image')
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200">
                                @if($setting->value)
                                    <div class="shrink-0">
                                        <img src="{{ route('media.show', $setting->value) }}" alt="{{ $setting->label }}" class="h-14 w-auto rounded-lg border border-slate-200 bg-white p-1">
                                    </div>
                                @endif
                                <div class="flex-1 space-y-2">
                                    <input id="setting_{{ $setting->key }}" name="files[{{ $setting->key }}]" type="file" accept=".png,.jpg,.jpeg,.webp,.svg,.ico"
                                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:font-semibold file:bg-[#0b1d3a] file:text-white cursor-pointer">
                                    @if($setting->value)
                                        <label class="inline-flex items-center gap-2 text-xs text-rose-600 font-semibold cursor-pointer">
                                            <input type="checkbox" name="remove_files[]" value="{{ $setting->key }}" class="rounded border-slate-300">
                                            <span>Remove current {{ strtolower($setting->label) }}</span>
                                        </label>
                                    @endif
                                </div>
                            </div>
                        @elseif($setting->type === 'textarea')
                            <textarea id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3"
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0b1d3a] outline-none text-sm">{{ $setting->value }}</textarea>
                        @else
                            <input id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" type="{{ $setting->type }}" value="{{ $setting->value }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-[#0b1d3a] outline-none text-sm">
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="flex justify-end">
        <button type="submit" class="px-8 py-3 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white font-bold text-sm shadow-lg">
            Save All Settings
        </button>
    </div>
</form>
@endsection
