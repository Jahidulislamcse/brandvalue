@extends('layouts.admin')

@section('title', 'Site & WhatsApp Settings')
@section('heading', 'Dynamic Site & WhatsApp Settings')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
    @csrf

    @foreach($settings as $group => $items)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 capitalize mb-4 pb-2 border-b border-slate-100">
                {{ $group }} Settings
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($items as $setting)
                    <div class="{{ $setting->type === 'textarea' ? 'md:col-span-2' : '' }}">
                        <label for="setting_{{ $setting->key }}" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            {{ $setting->label }}
                        </label>
                        @if($setting->type === 'textarea')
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
